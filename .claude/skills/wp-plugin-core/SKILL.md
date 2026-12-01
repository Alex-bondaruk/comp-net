---
name: wp-plugin-core
description: Правила розробки плагіна comp-net-core - структура, хуки, життєвий цикл, безпека, дані й cron, сумісність з WooCommerce (HPOS). Використовуй при будь-якій зміні в wp-content/plugins/comp-net-core.
---

# Плагін comp-net-core

Namespace `CompNet\Core`, text domain `comp-net-core`, PHP 8.1+. Тема сюди не потрапляє, і навпаки.

## Структура
- Один bootstrap `comp-net-core.php` із заголовком; важкого коду при завантаженні файлу немає - лише `require` класів і реєстрація хуків.
- Логіка в класах `includes/class-*.php`, реєстрація хуків - у статичному `init()`; адмін-код - під `is_admin()` або адмін-хуками.
- Чиста логіка (вибір, форматування, правила) - окремі класи без залежності від глобального стану WP: так вона тестується Brain Monkey (`tests/Unit`). Нова логіка без тесту не приймається.

## Життєвий цикл
- `register_activation_hook` / `register_deactivation_hook` - лише на верхньому рівні головного файлу, не всередині іншого хука.
- Сидування (`Catalog::seed()`) ідемпотентне: повторний запуск нічого не дублює.
- Видалення плагіна: `uninstall.php` з перевіркою `WP_UNINSTALL_PLUGIN`, прибирає лише власні дані. Товари й замовлення магазину плагін не видаляє ніколи.
- Rewrite-правила скидай тільки після їх реєстрації.

## Безпека (чеклист для кожної форми, AJAX, REST)
1. Вхід: читай явні ключі, не весь `$_POST`; `wp_unslash()` -> санітизація (`sanitize_text_field`, `absint`, `sanitize_email`...).
2. Nonce захищає від CSRF, але **не авторизує**: поруч завжди `current_user_can()`.
3. `wp_ajax_nopriv_*` - трафік ворожий: ніяких приватних даних у відповіді.
4. Вивід - екранування за контекстом: `esc_html`, `esc_attr`, `esc_url`, `esc_textarea`; JSON - `wp_json_encode`.
5. SQL - лише `$wpdb->prepare`, або API WP/WC; прямі запити в циклах заборонені.
6. Після змін у чутливому коді - агент `wp-security-auditor`.

## Дані
- Мала конфігурація - Options API. Власні таблиці - лише за ADR (`docs/adr/`), з версією схеми й шляхом оновлення.
- Cron/Action Scheduler: обробник ідемпотентний (може спрацювати двічі чи із запізненням) і має ручний запуск через WP-CLI.

## WooCommerce
- Плагін працює й без WC (перевіряй `class_exists( 'WooCommerce' )`, не припускай наявність).
- Замовлення - лише через CRUD-API (`wc_get_order()`, `$order->get_*()`), ніколи `get_post_meta` / `wp_posts`: у магазині ввімкнено HPOS.
- Сумісність з HPOS декларується на `before_woocommerce_init`: `\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true )`. **Станом на зараз у плагіні цієї декларації немає** - додати окремим комітом.
- Поля чекауту - тільки класичний шорткод-чекаут (блоковий ігнорує `woocommerce_checkout_fields`).

## Перевірка
`composer lint` · `composer test` · активація без фаталів і notices (`docker compose run --rm wpcli wp plugin deactivate comp-net-core && ... activate comp-net-core`) · `scripts/configure.sh` двічі поспіль.
