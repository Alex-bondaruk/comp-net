#!/usr/bin/env bash
# Regenerates the .pot templates and compiles the .po files into .mo.
# Source strings are English; Ukrainian lives in the .po files, which are edited by hand.
# Usage: scripts/i18n.sh
set -euo pipefail
cd "$(dirname "$0")/.."

wp() {
	docker compose run --rm -T --user "$(id -u):$(id -g)" wpcli wp "$@"
}

wp i18n make-pot wp-content/plugins/comp-net-core wp-content/plugins/comp-net-core/languages/comp-net-core.pot --domain=comp-net-core
wp i18n make-pot wp-content/themes/comp-net wp-content/themes/comp-net/languages/comp-net.pot --domain=comp-net
wp i18n make-mo wp-content/plugins/comp-net-core/languages
wp i18n make-mo wp-content/themes/comp-net/languages
