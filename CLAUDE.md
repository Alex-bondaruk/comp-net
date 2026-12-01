# comp-net

Інтернет-магазин комп'ютерної техніки: WordPress + WooCommerce, PHP 8.1+.

## Структура
- `wp-content/themes/comp-net` — тема (тільки вигляд), namespace `CompNet\Theme`, domain `comp-net`
- `wp-content/plugins/comp-net-core` — бізнес-логіка, namespace `CompNet\Core`, domain `comp-net-core`
- `.claude/agents` — субагенти (architect, designer, theme/plugin-developer, code-reviewer, security-auditor, qa, devops, release)
- `.claude/skills` — навички: `wp-feature-flow` (кожна нова функція), `wp-release-check` (реліз), `wp-plugin-core`, `wp-classic-theme`, `wp-rest-api`, `wp-phpstan`, `wp-ops`, `wp-performance`; карта джерел — `docs/skills-map.md`
- `docs/lifecycle.md` — план життєвого циклу сайту й ворота якості; починай нову задачу з нього

## Команди
- `docker compose up -d` — запуск (спершу `cp .env.example .env`)
- `scripts/install.sh` — перше встановлення; `scripts/configure.sh` — плагіни й мови (ідемпотентно)
- `scripts/seed-demo.sh [--clean]` — 10 демо-товарів для розробки (лише локально, не на бойовому сайті)
- `docker compose run --rm wpcli wp <cmd>` — WP-CLI
- `composer lint` / `composer lint:fix` — стиль PHP; `composer test` — PHPUnit (юніт, Brain Monkey)
- `npm install`, `npm run lint` / `npm run format` — стиль JS/CSS

## Правила
- Стиль: WordPress Coding Standards, відступи табами (`.editorconfig`).
- Нова логіка плагіна — з тестами в `tests/Unit` (мокай WP через Brain Monkey).
- Перед комітом лінтери запускає git-хук `.githooks/pre-commit` (вмикається через `npm install` або `npm run prepare`). Обходити `--no-verify` не можна.
- Один коміт = одна мінімальна змістовна зміна; повідомлення — Conventional Commits, пояснює що й навіщо.
- Ніколи не комітити `.env` і секрети.
