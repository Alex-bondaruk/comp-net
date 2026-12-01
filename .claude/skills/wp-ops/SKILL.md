---
name: wp-ops
description: Безпечна робота з WP-CLI та операційні задачі comp-net у Docker - плагіни, cron, кеш, експорт/імпорт БД, search-replace, міграції. Використовуй для будь-яких команд wp та змін даних сайту.
---

# WP-CLI і операції

Команди локально: `docker compose run --rm wpcli wp <cmd>` (профіль `tools`). Прод-хостинг ще не обрано - на проді нічого не виконуй без підтвердження людини.

## Перед будь-якою зміною
1. Яке середовище? (local / staging / production). Невідомо - зупинись і спитай.
2. Таргет: `--path` (в контейнері WP у `/var/www/html`), для multisite `--url`.
3. Бекап: `wp db export /tmp/backup-$(date +%F-%H%M).sql` **перед** ризикованим.
4. `wp --info`, `wp core version`, `wp plugin list` - орієнтація.

## Високий ризик (лише з явним підтвердженням)
`wp db reset`, `wp db import`, `wp search-replace`, масові `wp post delete --force --all`, `wp user delete --reassign`, масове оновлення плагінів/тем, `docker compose down -v`.

## Search-replace (міграція домену)
1. `wp db export` -> 2. `wp search-replace OLD NEW --dry-run --all-tables-with-prefix --report-changed-only` -> 3. перегляд звіту -> 4. реальний запуск без `--dry-run` -> 5. `wp cache flush && wp rewrite flush` -> 6. димовий тест.
Для WooCommerce особливо обережно: серіалізовані налаштування, сесії, дані замовлень; `--precise`, не чіпай blob-колонки.

## Типові задачі
- Плагіни/теми: `wp plugin list`, `wp plugin activate <slug>`, `wp theme activate comp-net`.
- Cron: `wp cron event list`; `wp cron event run <hook>` (не запускай «все» на проді). WooCommerce використовує Action Scheduler: `wp action-scheduler` / WooCommerce > Status > Scheduled Actions.
- Кеш: `wp cache flush`, `wp rewrite flush` (після зміни постійних посилань).
- HPOS: `wp option get woocommerce_custom_orders_table_enabled`.

## Скрипти й автоматизація
Скрипти з `set -euo pipefail`; деструктивні дії лише з явним прапором (`--apply`); ідемпотентність (як `scripts/configure.sh`); у CI - лише читання.

## Типові помилки
«This does not seem to be a WordPress installation» - не той `--path`/контейнер. `--allow-root` без потреби не використовуй.
