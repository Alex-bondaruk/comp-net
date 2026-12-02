#!/usr/bin/env bash
# One-time WordPress + WooCommerce installation into a running Docker stack.
# Usage: scripts/install.sh   (after `docker compose up -d`)
set -euo pipefail
cd "$(dirname "$0")/.."
set -a; . ./.env; set +a
. scripts/plugins.sh
. scripts/lib.sh

wp() { docker compose run --rm -T wpcli wp "$@"; }

if wp core is-installed 2>/dev/null; then
	echo "WordPress is already installed - skipping."
	exit 0
fi

ADMIN_PASS="$(openssl rand -base64 18)"

wp core install --url="$WP_URL" --title="Comp-Net" \
	--admin_user=admin --admin_password="$ADMIN_PASS" \
	--admin_email=admin@example.com --skip-email
wp language core install uk --activate
wp option update timezone_string "Europe/Kyiv"
wp rewrite structure '/%postname%/' --hard
retry 3 wp plugin install woocommerce --version="$WOOCOMMERCE_VERSION" --activate
wp language plugin install woocommerce uk
# Bundled sample plugins we do not use: unused code is attack surface.
wp plugin delete akismet hello
wp theme activate comp-net
wp plugin activate comp-net-core

scripts/configure.sh

echo "Done: $WP_URL/wp-admin  login: admin  password: $ADMIN_PASS"
