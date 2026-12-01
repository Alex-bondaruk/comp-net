# comp-net

Online store for computer equipment: WordPress + WooCommerce, PHP 8.1+.

## Structure
- `wp-content/themes/comp-net` - theme (presentation only), namespace `CompNet\Theme`, domain `comp-net`
- `wp-content/plugins/comp-net-core` - business logic, namespace `CompNet\Core`, domain `comp-net-core`
- `.claude/agents` - subagents (architect, designer, theme/plugin-developer, code-reviewer, security-auditor, qa, devops, release)
- `.claude/skills` - skills: `wp-feature-flow` (every new feature), `wp-release-check` (release), `wp-plugin-core`, `wp-classic-theme`, `wp-rest-api`, `wp-phpstan`, `wp-ops`, `wp-performance`, `wp-plugin-vetting` (before any third-party plugin); source map in `docs/skills-map.md`
- `docs/plugins.md` - plugin registry (only listed plugins may be installed); versions pinned in `scripts/plugins.sh`
- `docs/specs/` - feature specs (spec-driven development): no feature without an approved spec; acceptance criteria `S<NNNN>-AC<n>` are referenced by tests; `scripts/check-specs.sh` enforces it
- `docs/lifecycle.md` - site lifecycle plan and quality gates; start every new task there

## Commands
- `docker compose up -d` - start (first `cp .env.example .env`)
- `scripts/install.sh` - first install; `scripts/configure.sh` - plugins and languages (idempotent)
- `scripts/seed-demo.sh [--clean]` - 10 demo products for development (local only, never on the live site)
- `scripts/i18n.sh` - regenerate `.pot` files and compile `.mo` for the theme and plugin
- `docker compose run --rm wpcli wp <cmd>` - WP-CLI
- `composer lint` / `composer lint:fix` - PHP style; `composer test` - PHPUnit (unit, Brain Monkey); `composer phpstan` - static analysis (level 5)
- `npm install`, `npm run lint` / `npm run format` - JS/CSS style
- `scripts/check-specs.sh` - every criterion of an Implemented spec is referenced by a test (or marked `manual:`)
- `npm run test:e2e` - Playwright E2E against the running local site (needs demo products; `E2E_BASE_URL` overrides the URL; first `npx playwright install chromium`)

## Rules
- Language: everything in the repository is English - code, comments, docs, agents, skills, commit messages. User-facing strings have English source text; Ukrainian lives in `languages/*.po` (theme: `uk.po`, plugin: `comp-net-core-uk.po`). Site content written to the database (menus, categories, demo products) is Ukrainian because the default site language is Ukrainian. Only the chat with the project owner is in Ukrainian.
- Style: WordPress Coding Standards, tab indentation (`.editorconfig`).
- New plugin logic comes with tests in `tests/Unit` (mock WP through Brain Monkey).
- The `.githooks/pre-commit` git hook runs the linters before a commit (enabled by `npm install` or `npm run prepare`). Never bypass it with `--no-verify`.
- One commit = one minimal meaningful change; Conventional Commits, explaining what and why.
- Never commit `.env` or secrets.
