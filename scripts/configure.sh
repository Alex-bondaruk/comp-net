#!/usr/bin/env bash
# Ідемпотентне налаштування магазину: плагіни та мови.
# Використання: scripts/configure.sh  (після scripts/install.sh)
set -euo pipefail
cd "$(dirname "$0")/.."

wp() { docker compose run --rm -T wpcli wp "$@"; }

wp plugin install polylang --activate
wp eval-file - < scripts/setup-languages.php

# Налаштування магазину: Україна, гривня, оплата при отриманні.
wp option update woocommerce_default_country "UA"
wp option update woocommerce_currency "UAH"
wp option update woocommerce_currency_pos "right_space"
wp option update woocommerce_price_thousand_sep " "
wp option update woocommerce_price_decimal_sep ","
wp option update woocommerce_allowed_countries "specific"
wp option update woocommerce_specific_allowed_countries '["UA"]' --format=json
wp eval '$s = (array) get_option( "woocommerce_cod_settings", array() ); $s["enabled"] = "yes"; $s["title"] = $s["title"] ?? "Оплата при отриманні"; update_option( "woocommerce_cod_settings", $s );'

# Каталог: категорії та атрибути з плагіна comp-net-core.
wp eval 'CompNet\Core\Catalog::seed();'

# Замовлення в окремих таблицях (HPOS) замість wp_posts. Без режиму сумісності.
if [ "$(wp option get woocommerce_custom_orders_table_enabled 2>/dev/null || true)" != "yes" ]; then
	wp wc hpos enable
fi

# Головне меню з категорій (потребує активної теми з місцем `primary`).
wp eval-file - < scripts/setup-menu.php

# Фільтри каталогу (віджети в панелі shop-filters). Додаються один раз.
if [ "$(wp widget list shop-filters --format=count)" = "0" ]; then
	wp widget add woocommerce_price_filter shop-filters --title="Ціна"
	for pair in "brand:Бренд" "cpu:Процесор" "ram:Оперативна пам'ять" "storage:Накопичувач" "screen:Діагональ"; do
		wp widget add woocommerce_layered_nav shop-filters \
			--title="${pair#*:}" --attribute="${pair%%:*}" --display_type=list --query_type=or
	done
fi

# Сторінка магазину: українська назва (WooCommerce створює її як "Shop").
wp post update "$(wp option get woocommerce_shop_page_id)" --post_title="Магазин"

# Доставка: зона «Україна» (самовивіз + Нова пошта). Вартість — тимчасова.
wp eval-file - < scripts/setup-shipping.php

# Класичний чекаут: на ньому працюють фільтри полів плагіна та більшість
# українських плагінів (Нова пошта, еквайринг); блоковий їх ігнорує.
wp post update "$(wp option get woocommerce_checkout_page_id)" \
	--post_content='<!-- wp:shortcode -->[woocommerce_checkout]<!-- /wp:shortcode -->'

# Головна: статична сторінка (виводиться шаблоном front-page.php теми).
if [ -z "$(wp post list --post_type=page --name=home --field=ID)" ]; then
	wp post create --post_type=page --post_status=publish --post_title="Головна" --post_name=home
fi
wp option update show_on_front page
wp option update page_on_front "$(wp post list --post_type=page --name=home --field=ID)"
