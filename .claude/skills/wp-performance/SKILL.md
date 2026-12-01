---
name: wp-performance
description: Діагностика й покращення продуктивності comp-net - baseline, wp profile/doctor, запити, autoload, object cache, cron, зовнішні HTTP. Використовуй, коли сторінка чи адмінка повільні або перед релізом.
---

# Продуктивність

Принцип: **виміряв -> знайшов одне домінантне вузьке місце -> виправив -> виміряв знову**. Без вимірів «оптимізацій» немає.

## Вимірювання (локально)
1. Фіксований сценарій: URL, гість/залогінений, ті самі дані. Кілька замірів, береш медіану.
2. TTFB: `curl -o /dev/null -s -w "%{time_starttransfer}\n" http://localhost:8088/shop/`.
3. WP-CLI doctor (за потреби `wp package install wp-cli/doctor-command`): `wp doctor check --all --spotlight` - autoload, `WP_DEBUG`, `SAVEQUERIES`.
4. Профіль: `wp profile stage --url=http://localhost` (bootstrap / main_query / template), далі `wp profile hook` для важких хуків. Установка `wp-cli/profile-command` - лише локально.
5. Query Monitor - локальний dev-плагін; на проді не вмикати.

## Де зазвичай болить
- Запити: N+1 у циклах карток (характеристики товару - беремо атрибути пакетно/кешуємо), важкі `meta_query`, відсутні індекси.
- `autoload` опцій: великі блоби в autoload - головна причина повільного старту.
- Object cache: persistent (Redis) на проді; у коді - `wp_cache_*`/transients для дорогих обчислень.
- Зовнішні HTTP (Нова пошта, еквайринг): timeout, кеш відповідей, не з request-шляху рендера.
- Cron/Action Scheduler: спайки, дублі, важке не в запиті користувача.
- Frontend: зображення (розмір, `loading=lazy`, WebP), шрифт (self-host, `font-display`), мінімум JS.

## Правила
- Один вимір «до» й «після» у повідомленні коміту.
- Ризиковане - під перемикачем/поетапно. Прод: без дозволу не ставити плагіни, не вмикати `SAVEQUERIES`, не робити навантажувальних тестів і `cache flush` під трафіком.
- Не жертвуй коректністю: кеш не має віддавати чужі кошики/ціни.

## Реліз-ворота
Lighthouse (мобільний) та кількість запитів на ключових сторінках - у `docs/lifecycle.md` (фаза 5) поки як відкрита прогалина.
