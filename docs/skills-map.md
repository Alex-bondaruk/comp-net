# Карта навичок: що взято з WordPress/agent-skills

Джерело: [WordPress/agent-skills](https://github.com/WordPress/agent-skills) (GPL-2.0-or-later), прочитано 19 навичок
у грудні 2026. Зовнішні навички **не встановлено**: наші власні переписані українською, адаптовані до стека
(класична тема + плагін WooCommerce, Docker без wp-env) і доповнені тим, чого там немає. Їхній зміст
складено за переказом SKILL.md/references; скрипти `*.mjs` та частину references не читали - перед
спиранням на конкретну деталь звіряйся з першоджерелом.

## Взято й адаптовано (власна навичка)

| Зовнішня | Наша | Що змінено |
|---|---|---|
| wp-plugin-development | `wp-plugin-core` | + WooCommerce/HPOS, тести Brain Monkey, межа тема/плагін |
| wp-rest-api | `wp-rest-api` | + розмежування з WC REST/Store API, наш namespace |
| wp-phpstan | `wp-phpstan` | + наш розклад, стуби WC; чесно: ще не налаштовано |
| wp-wpcli-and-ops | `wp-ops` | + docker compose wpcli, протокол search-replace, WC-особливості |
| wp-performance | `wp-performance` | + локальні команди, правила для прод, кеш не віддає чуже |
| (немає аналога) | `wp-classic-theme` | зовнішні - лише блокові теми; правила класичної написали самі |
| wp-project-triage, wordpress-router | `CLAUDE.md` + `wp-feature-flow` | наш проєкт один і відомий - детектор типу репо не потрібен |

## Свідомо пропущено (коли повернутися)

| Зовнішня | Чому не зараз | Тригер повернення |
|---|---|---|
| wp-block-themes, wp-patterns | Тема класична, не блокова | Міграція на блокову тему |
| wp-block-development, wp-interactivity-api | Власних блоків немає | Перший власний блок / інтерактив на Interactivity API |
| wp-abilities-api, wp-ability-development, wp-abilities-audit, wp-abilities-verify | Немає агентного/MCP-сценарію; спершу перевірити, що вже дає WooCommerce | Потреба віддати магазин агентам |
| wp-env | Маємо власний Docker-стек | Ніколи, якщо не змінимо оточення; ідея: порт Xdebug 9003 + pathMappings |
| wp-playground, blueprint | Немає MySQL/WC-даних - для магазину не підходить | Одноразові демо/відтворення багів |
| wp-plugin-directory-guidelines | Плагін приватний, у каталог WordPress.org не йде | Рішення публікувати плагін; тоді ще й правила назв (`X for WooCommerce`, slug без `woo-`) |
| wpds | Лише React/блоки на @wordpress/ui | Власний UI на React |

## Прогалини, яких не закриває жодна зовнішня навичка (і ми їх відзначили)

- Специфіка WooCommerce (HPOS, `wc_*`, Store API) - беремо з документації WooCommerce, фіксуємо у своїх навичках.
- Класична тема - наша `wp-classic-theme`.
- Знахідка під час читання: плагін `comp-net-core` не декларує сумісність з HPOS (див. `wp-plugin-core`).
