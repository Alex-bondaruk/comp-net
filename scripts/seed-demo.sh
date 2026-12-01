#!/usr/bin/env bash
# Demo products for local development. Never for the live site!
# Usage: scripts/seed-demo.sh [--clean]
set -euo pipefail
cd "$(dirname "$0")/.."
[ "${1:-}" = "--clean" ] && export DEMO_CLEAN=1
docker compose run --rm -T -e DEMO_CLEAN="${DEMO_CLEAN:-}" wpcli wp eval-file - < scripts/seed-demo.php
