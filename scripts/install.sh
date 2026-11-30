#!/usr/bin/env bash
# Одноразове встановлення WordPress + WooCommerce у запущений Docker-стек.
# Використання: scripts/install.sh   (після `docker compose up -d`)
set -euo pipefail
cd "$(dirname "$0")/.."
set -a; . ./.env; set +a

wp() { docker compose run --rm -T wpcli wp "$@"; }

if wp core is-installed 2>/dev/null; then
	echo "WordPress уже встановлено — пропускаю."
	exit 0
fi

ADMIN_PASS="$(openssl rand -base64 18)"

wp core install --url="$WP_URL" --title="Comp-Net" \
	--admin_user=admin --admin_password="$ADMIN_PASS" \
	--admin_email=admin@example.com --skip-email
wp language core install uk --activate
wp option update timezone_string "Europe/Kyiv"
wp rewrite structure '/%postname%/' --hard
wp plugin install woocommerce --activate
wp language plugin install woocommerce uk
wp theme activate comp-net
wp plugin activate comp-net-core

scripts/configure.sh

echo "Готово: $WP_URL/wp-admin  логін: admin  пароль: $ADMIN_PASS"
