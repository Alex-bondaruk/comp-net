---
name: wp-classic-theme
description: Правила класичної (не блокової) теми comp-net - ієрархія шаблонів, підключення assets, екранування, WooCommerce-шаблони, адаптивність, доступність. Використовуй при будь-якій зміні в wp-content/themes/comp-net.
---

# Тема comp-net (класична, PHP)

Зовнішні WordPress-навички описують блокові теми (`theme.json`, `templates/*.html`) - до нас це **не стосується**. Тут правила саме для класичної теми.

## Межі
- Тема = вигляд. Бізнес-логіка, дані, інтеграції - у плагіні `comp-net-core`. Звертання до плагіна завжди з перевіркою `class_exists()`/`function_exists()`: сайт має не падати без плагіна.
- Namespace `CompNet\Theme`, text domain `comp-net`, функції - у `inc/*.php`, шаблони (`front-page.php`, `header.php`...) тонкі: розмітка + виклики функцій.

## Шаблони
- Ієрархія: `front-page.php` (головна), `woocommerce/*.php` лише для справжніх перевизначень шаблонів WC (мінімум, бо їх треба супроводжувати при оновленнях WC); основне - через хуки (`woocommerce_after_shop_loop_item_title` тощо) у `inc/woocommerce.php`.
- Глобальні змінні в шаблонах-файлах заборонені PHPCS: виносити в функції з `inc/`.

## Assets
- Лише `wp_enqueue_style/script` із версією `filemtime`; шрифт Onest - власний (`assets/fonts`, OFL), без CDN; стилі - CSS-змінні `--cn-*`.
- JS - мінімум, без jQuery, якщо без нього можна.

## Безпека й i18n
- Увесь вивід екранується (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`); рядки - `__()`/`esc_html__()` з `comp-net`; `printf` з `/* translators: */`.

## Вигляд і якість
- Токени з Figma (`docs/` + пам'ять `reference-figma-design`); ключова ідея: характеристики в картці - вирівняна таблиця.
- Скриншоти **1440 / 700 / 390** headless Chrome після кожної зміни стилів; перевіряй і сторінку з фільтром, і порожній стан.
- Доступність: контраст >= 4.5:1, `:focus-visible`, цілі >= 44px, семантика, `alt`.
- Специфічність: стилі WooCommerce (`.woocommerce ul.products li.product`) і мобільні `width:48%` перебиваються селекторами не слабшими за них.
- Дані на сторінках - реальні або явно демо; вигаданих контактів/юридичних текстів не пиши.

## Перевірка
`composer lint` · `npm run lint` · скриншоти · `curl` код 200 на змінених URL без PHP notices у відповіді.
