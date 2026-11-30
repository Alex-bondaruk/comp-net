#!/usr/bin/env bash
# Ідемпотентне налаштування магазину: плагіни та мови.
# Використання: scripts/configure.sh  (після scripts/install.sh)
set -euo pipefail
cd "$(dirname "$0")/.."

wp() { docker compose run --rm -T wpcli wp "$@"; }

wp plugin install polylang --activate
wp eval-file - < scripts/setup-languages.php
