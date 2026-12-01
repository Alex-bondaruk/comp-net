---
name: wp-phpstan
description: Статичний аналіз PHP (PHPStan) для comp-net - налаштування, стуби WordPress/WooCommerce, baseline, виправлення типами. Використовуй при додаванні PHPStan, при його помилках і при зростанні baseline.
---

# PHPStan у comp-net

**Стан: ще не налаштовано** (прогалина №1 у `docs/lifecycle.md`). Ця навичка - порядок налаштування й правила.

## Налаштування (одна зміна = один коміт)
1. Залежності: `composer require --dev phpstan/phpstan szepeviktor/phpstan-wordpress php-stubs/woocommerce-stubs`.
2. `phpstan.neon.dist`:
```neon
includes:
    - vendor/szepeviktor/phpstan-wordpress/extension.neon
parameters:
    level: 5
    paths:
        - wp-content/plugins/comp-net-core
        - wp-content/themes/comp-net
    excludePaths:
        - tests/
    bootstrapFiles:
        - vendor/php-stubs/woocommerce-stubs/woocommerce-stubs.php
```
   Шляхи до стубів **перевір по факту** розкладці `vendor/` - не вгадуй.
3. Composer-скрипт `"phpstan": "phpstan analyse --memory-limit=1G"` і крок у `.github/workflows/ci.yml` та `.githooks/pre-commit` (якщо швидко).
4. Починай з нижчого рівня й піднімай; рівень піднімається окремим комітом.

## Правила
- Виправляй **типами**, а не ігноруванням: `@param`/`@return` з формами масивів, `WP_REST_Request<...>`, `@var` для результатів запитів.
- `ignoreErrors` - вузькі (regex на конкретний клас/повідомлення) з коментарем чому; широкі заборонені.
- Baseline - лише для успадкованих помилок, щоб ратчетити вниз; **нові помилки в baseline не додаються**; `--generate-baseline` - окремий коміт із поясненням.
- Стуби версії відповідають рантайму (WP 7.x, WC 11.x); зміна версій - перегенеруй/перевір.

## Типові проблеми
- «Class/function not found»: стуби не підключені (`bootstrapFiles`/`scanFiles`) - не глуши помилку.
- Дуже багато помилок: звузь `paths`, зменш `level`.
- Брак пам'яті: `--memory-limit`.

## Перевірка
`composer phpstan` зелений локально й у CI; baseline не виріс (`git diff --stat phpstan-baseline.neon`).
