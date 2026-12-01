---
name: wp-rest-api
description: Власні REST-ендпоінти плагіна comp-net-core - маршрути, схеми, права, автентифікація, відповіді; а також розмежування з WooCommerce REST. Використовуй, коли плагін відкриває або споживає REST API.
---

# REST API у comp-net-core

Зараз власних маршрутів немає. Навичка потрібна, коли з'являться (напр. Нова пошта: міста/відділення, пошук, порівняння).

## Реєстрація
- Namespace `comp-net/v1` (не `wp/*`, не `wc/*`). `register_rest_route()` на `rest_api_init`; нетривіальне - клас-контролер.
- `permission_callback` **обов'язковий**: публічний - явно `__return_true` (і подумай, чи справді публічний); приватний - `current_user_can()` з конкретною можливістю, а не «залогінений».
- Методи - `WP_REST_Server::READABLE/CREATABLE/EDITABLE/DELETABLE`. Відповідь - `rest_ensure_response()`/`WP_REST_Response`; помилки - `WP_Error` зі `status`; не `wp_send_json()`.

## Аргументи
- `args`: `type`, `default`, `required`, `validate_callback`, `sanitize_callback`; читай лише з `WP_REST_Request`, не з `$_GET/$_POST`.
- Якщо перевизначаєш `sanitize_callback`, вбудована валідація схеми не спрацює - викликай `rest_validate_request_arg`.
- Описуй `schema` (`get_item_schema`) - вона стає документацією через OPTIONS.

## Автентифікація
- Фронтенд сайту: cookie + заголовок `X-WP-Nonce` (дія `wp_rest`).
- Зовнішні клієнти: Application Passwords через HTTPS. Авторизація - через capability, не лише факт входу.

## Відповіді й дані
- Не видаляй поля ядра, лише додавай (`register_rest_field`). Meta - `register_post_meta` з `show_in_rest` (для object/array - схема).
- Пагінація: `per_page` <= 100, заголовки `X-WP-Total`, `X-WP-TotalPages`.
- Не віддавай приватних даних (замовлення, адреси) без перевірки прав.

## WooCommerce
WC має власний REST (`wc/v3`) і Store API (`wc/store/v1`) - навичка їх не покриває; дивись документацію WooCommerce. Не дублюй те, що вже дає WC.

## Діагностика
- 404: `rest_api_init` не виконався / помилка в маршруті / вимкнені постійні посилання (тимчасово `?rest_route=`).
- 401/403: немає nonce/автентифікації або надто суворий `permission_callback`.
- Перевірка: `curl http://localhost:8088/wp-json/comp-net/v1/...`, `OPTIONS` дає схему; тести правил доступу в `tests/Unit` (Brain Monkey) і ручна перевірка анонім/покупець/адмін.
