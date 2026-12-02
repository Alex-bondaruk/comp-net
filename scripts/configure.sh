#!/usr/bin/env bash
# Idempotent store setup: plugins and languages.
# Usage: scripts/configure.sh  (after scripts/install.sh)
set -euo pipefail
cd "$(dirname "$0")/.."
. scripts/plugins.sh
. scripts/lib.sh

wp() { docker compose run --rm -T wpcli wp "$@"; }

retry 3 wp plugin install polylang --version="$POLYLANG_VERSION" --activate
# Secure Custom Fields replaces ACF (see docs/adr/0004). Both cannot run together, so ACF is removed if present.
if wp plugin is-installed advanced-custom-fields; then
	wp plugin deactivate advanced-custom-fields
	wp plugin delete advanced-custom-fields
fi
retry 3 wp plugin install secure-custom-fields --version="$SCF_VERSION" --activate
wp eval-file - < scripts/setup-languages.php

# Store settings: Ukraine, hryvnia, cash on delivery.
wp option update woocommerce_default_country "UA"
wp option update woocommerce_currency "UAH"
wp option update woocommerce_currency_pos "right_space"
wp option update woocommerce_price_thousand_sep " "
wp option update woocommerce_price_decimal_sep ","
wp option update woocommerce_allowed_countries "specific"
wp option update woocommerce_specific_allowed_countries '["UA"]' --format=json
# Fresh WooCommerce stores start in "coming soon" mode, which hides the catalog from visitors (and from E2E).
# This script prepares development and CI stacks only; production launch is a deliberate owner action.
wp option update woocommerce_coming_soon "no"
wp eval '$s = (array) get_option( "woocommerce_cod_settings", array() ); $s["enabled"] = "yes"; $s["title"] = $s["title"] ?? "Оплата при отриманні"; update_option( "woocommerce_cod_settings", $s );'

# Catalog: categories and attributes from the comp-net-core plugin.
wp eval 'CompNet\Core\Catalog::seed();'

# Orders in dedicated tables (HPOS) instead of wp_posts. No compatibility mode.
if [ "$(wp option get woocommerce_custom_orders_table_enabled 2>/dev/null || true)" != "yes" ]; then
	wp wc hpos enable
fi

# Main menu built from categories (needs an active theme with a `primary` location).
wp eval-file - < scripts/setup-menu.php

# Catalog filters (widgets in the shop-filters sidebar). Added only once.
if [ "$(wp widget list shop-filters --format=count)" = "0" ]; then
	wp widget add woocommerce_price_filter shop-filters --title="Ціна"
	for pair in "brand:Бренд" "cpu:Процесор" "ram:Оперативна пам'ять" "storage:Накопичувач" "screen:Діагональ"; do
		wp widget add woocommerce_layered_nav shop-filters \
			--title="${pair#*:}" --attribute="${pair%%:*}" --display_type=list --query_type=or
	done
fi

# Shop page: Ukrainian title (WooCommerce creates it as "Shop").
wp post update "$(wp option get woocommerce_shop_page_id)" --post_title="Магазин"

# Shipping: the "Україна" zone (pickup + Nova Poshta). Costs are placeholders.
wp eval-file - < scripts/setup-shipping.php

# Classic checkout: the plugin's field filters and most Ukrainian plugins
# (Nova Poshta, payment acquirers) work on it; the block checkout ignores them.
wp post update "$(wp option get woocommerce_checkout_page_id)" \
	--post_content='<!-- wp:shortcode -->[woocommerce_checkout]<!-- /wp:shortcode -->'

# Home: a static page (rendered by the theme's front-page.php template).
if [ -z "$(wp post list --post_type=page --name=home --field=ID)" ]; then
	wp post create --post_type=page --post_status=publish --post_title="Головна" --post_name=home
fi
wp option update show_on_front page
wp option update page_on_front "$(wp post list --post_type=page --name=home --field=ID)"
