# WordPress site lifecycle: plan and quality gates

The single source of truth for the agents (`.claude/agents`) and skills (`.claude/skills`).
Principle: every phase has an **entry** (what must be ready), **work**, **gates** (what is verified, and how)
and an **owner**. Moving on requires green gates. Automate wherever a command exists; where it does not,
the gap is listed under "Gaps".

Status legend: ✅ done · 🟡 partial · ⬜ missing.

## Phase 0. Definition

| What | Gate | Owner | Status |
|---|---|---|---|
| Store goal, audience, market (UA; uk + en), assortment | Written in `docs/` (this file + `CLAUDE.md`) | human + wp-architect | 🟡 |
| Legal: sole proprietor/company, offer agreement, privacy policy, returns, warranty | Texts supplied by the owner, never invented | human | ⬜ |
| Real data: contacts, company details, shipping tariffs, Nova Poshta and acquirer API keys | Kept in `.env` / WooCommerce, not in code | human | ⬜ |

## Phase 1. Prototype and design

| What | Gate | Owner | Status |
|---|---|---|---|
| Tokens (colors, radii, font), components, the key card idea | Figma file `sAJ1dObDvRmFjV4tomt7aF`; tokens = CSS variables `--cn-*` | wp-designer | ✅ desktop |
| Mobile screens (390): home, catalog, product card, cart, checkout | Mockup in Figma, or verified theme screenshots | wp-designer | ⬜ (Figma MCP limit) |
| Accessibility: contrast >= 4.5:1, focus, touch targets >= 44px | Screenshot/axe checks | wp-designer, wp-qa | 🟡 |
| Real photos and logo | Files from the owner | human | ⬜ |

## Phase 2. Hosting, environments, CI/CD

| What | Gate | Owner | Status |
|---|---|---|---|
| Local: Docker (WP 7, PHP 8.3, MariaDB 11.4) | `docker compose up -d` + `scripts/install.sh` from scratch | wp-devops | ✅ |
| Configuration as code | `scripts/configure.sh` is idempotent (run twice, no changes) | wp-devops | ✅ |
| CI: PHPCS, PHPUnit, ESLint/Stylelint | Green `.github/workflows/ci.yml` on PRs | wp-release | ✅ |
| Hosting choice (PHP 8.3, MariaDB, HTTPS, backups, Redis/object cache) | Owner decision before the release phase; local = Docker is settled in `docs/adr/0003` | human + wp-devops | 🟡 |
| Environments: local -> staging -> production; staging never holds production data | Separate `.env` files, no demo seeds on production | wp-devops | ⬜ |
| Deployment: artifact from git, no manual edits on the server | Deploy script/workflow plus rollback | wp-release | ⬜ |
| Backups of DB and `uploads` + **verified restore** | Restore test on staging every release | wp-devops | ⬜ |
| Secrets | `.env` in `.gitignore`; CI secrets in GitHub Secrets | everyone | ✅ |

## Phase 3. Architecture and skeleton

| What | Gate | Owner | Status |
|---|---|---|---|
| Boundary: **theme = presentation, plugin = logic**; prefixes `CompNet\Theme` / `CompNet\Core`, text domains | Review: no business logic in the theme | wp-architect, wp-code-reviewer | ✅ |
| Data model: standard tables + HPOS; custom tables only with proven need (suppliers/price feeds, warehouses, service requests) | An ADR in `docs/adr/` before the first migration | wp-architect | 🟡 (owner questions open) |
| Catalog: categories, attributes (`cpu`, `ram`, `storage`, `screen`, `warranty`, `brand`) | `Catalog::seed()` idempotent; unit tests | wp-plugin-developer | ✅ |
| WooCommerce compatibility: HPOS declared by the plugin | `Compat::declare_hpos()`; plugin listed as compatible | wp-plugin-developer | ✅ |
| Languages: Polylang uk (default) + en; English source strings with Ukrainian in `.po` | `scripts/i18n.sh`; product translation needs Polylang for WooCommerce; see `docs/adr/0001` | wp-architect | 🟡 |
| Schema migrations (if tables appear) | Versioning + rollback, tested on an empty DB | wp-plugin-developer | ⬜ |

## Phase 4. Development in slices (one feature = one vertical slice)

Every slice goes through: **spec -> test -> code -> lint -> browser check -> commit** (the `wp-feature-flow` skill).

1. A spec in `docs/specs/` (template and rules there): goal, non-goals, acceptance criteria with IDs; approved by a human before code.
2. Test first for plugin logic (Brain Monkey, `tests/Unit`). For the theme, screenshots at 1440/700/390.
3. Code: logic -> plugin, presentation -> theme; no duplication, no raw SQL where a WP/WC API exists.
4. `composer lint`, `composer test`, `npm run lint` are green.
5. Check manually on the live local site (not only unit tests: the block checkout once showed that tests can be green while the site did not change).
6. One commit = one minimal meaningful change, Conventional Commits in English, explaining what and why.

Slice queue: product page -> cart -> checkout (Nova Poshta: cities/branches) -> payment acquirer ->
order emails -> customer account -> search/compare -> SEO/Schema -> analytics.

## Phase 5. Quality: what is checked automatically

| Layer | Tool | Status |
|---|---|---|
| PHP style | PHPCS + WPCS + PHPCompatibilityWP | ✅ |
| JS/CSS style | @wordpress/scripts (ESLint, Stylelint, Prettier) | ✅ |
| Unit tests | PHPUnit 11 + Brain Monkey | ✅ (21 tests) |
| Static analysis | PHPStan level 5 + `szepeviktor/phpstan-wordpress` + WooCommerce stubs (`wp-phpstan` skill), CI job `PHPStan` | ✅ |
| Integration tests with real WP/WC | WP test suite in Docker | ⬜ |
| E2E: catalog -> cart -> checkout | Playwright, `npm run test:e2e`, CI job `E2E (Playwright)`; catalog -> cart covered, checkout pending | 🟡 |
| Security | wp-security-auditor manually; CI job `Dependency audit` (`composer audit`, `npm audit --omit=dev` block; full `npm audit` informational: 10 dev-tooling findings via `@wordpress/scripts`, fix needs v35) | ✅ |
| Accessibility | axe through Playwright | ⬜ |
| Performance | Lighthouse CI, queries per page, Query Monitor locally (`wp-performance` skill) | ⬜ |
| Pre-commit hook | `.githooks/pre-commit` (lint) | ✅ |
| Spec traceability | `scripts/check-specs.sh`, CI job `Spec traceability`: criteria of Implemented specs are referenced by tests | ✅ |

## Phase 6. Release

Checklist (run by the `wp-release-check` skill):
1. CI is green on `main`; no uncommitted changes.
2. Theme/plugin versions bumped; changes described (changelog).
3. Production DB and `uploads` backed up **before** the deploy.
4. Deploy to staging -> smoke test (home, catalog, product, cart, checkout, order email, payment in test mode).
5. Deploy to production in a low-traffic window; `wp cache flush`; `wp rewrite flush` if needed.
6. Smoke test on production; watch errors for 30 minutes; rollback plan ready.

## Phase 7. Operations

Core/plugin updates on staging first, then production; monthly `composer audit` / `npm audit`; verify
restore from backup; monitoring (uptime, PHP errors, response time); personal-data compliance
(policy, deletion on request); off-server backups.

## Gaps we close one by one (each its own commit)

1. Extend E2E to checkout (after the Nova Poshta/payment slices) and add axe accessibility checks.
2. Mobile mockup (after the Figma limit resets) or committed mobile screenshots.
3. ADRs: custom tables, production hosting (done: `docs/adr/0001` Polylang, Proposed; `0002` ACF, superseded by `0004` Secure Custom Fields; `0003` local Docker Accepted, hosting postponed to before release).
4. Deployment + backup/restore (after the hosting choice).
5. Upgrade `@wordpress/scripts` to 35 to clear dev-tooling advisories.
6. Raise PHPStan above level 5, one level per commit.

## What agents do NOT do without a human

- Destructive commands (`down -v`, `db reset`, deleting volumes/files), `git push --force`, production changes.
- Made-up contacts, company details, legal texts, prices, tariffs.
- Installing third-party plugins/skills without the `wp-plugin-vetting` checks and a row in `docs/plugins.md`.
- Committing `.env` or any secrets; `--no-verify`.

## Language policy

Repository files (code, comments, docs, agents, skills, commit messages) are English. User-facing strings use
English source text with Ukrainian in `.po` files. Site content written to the database (menu, categories,
demo products) is Ukrainian because the default site language is Ukrainian. Chat with the project owner is Ukrainian.
