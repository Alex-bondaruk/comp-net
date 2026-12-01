# Reusing this repository as a base for new WordPress + WooCommerce stores

Status: **In progress.** The owner chose a separate private template repository `wp-store-base` with an empty minimal skeleton; it was built locally at `../wp-store-base` and verified (init script, static checks, full install and E2E on a renamed copy). Publishing it to GitHub is pending (owner creates the empty private repository). Goal: start the next store from the process, agents,
skills, specs, tooling and CI built here, and change only what is store-specific (design, plugins, structure, content).

## Layers

| Layer | What | Reuse |
|---|---|---|
| **A. Process** | `docs/lifecycle.md`, `docs/specs/` (README, TEMPLATE), `docs/adr/` rules, `docs/plugins.md` structure, `docs/skills-map.md` | Copy as is; the *content* of specs, ADRs and the registry rows is per project |
| **B. AI tooling** | `.claude/agents/*` (9), `.claude/skills/*` (9), `CLAUDE.md` rules | Reuse nearly as is; replace project names, paths, ports, namespaces |
| **C. Quality tooling** | `composer.json` dev deps, `phpcs.xml.dist`, `phpunit.xml.dist`, `phpstan.neon.dist`, `package.json`, `playwright.config.js`, `.githooks/`, `.editorconfig`, `.github/workflows/ci.yml` | Reuse; rename paths/prefixes in the configs |
| **D. Environment** | `docker-compose.yml`, `.env.example`, `scripts/install.sh`, `configure.sh`, `plugins.sh`, `i18n.sh`, `check-specs.sh` | Reuse; the store-specific parts are marked below |
| **E. Skeleton code** | Plugin structure (`Compat` HPOS declaration, `Catalog`, `Checkout`, `Specs` patterns), theme structure (header/footer/WooCommerce wrappers, tokens `--cn-*`) | Reuse the *patterns*; the code itself is Ukraine/IT-hardware specific |
| **F. Store-specific** | Design and Figma file, categories and attributes, checkout fields (Nova Poshta), shipping zone, demo products, home sections, Ukrainian `.po`, content in the DB | Replace per project |

## What is hard-coded to comp-net today (audit, 2026-12-01)

| Where | Hard-coded | Becomes a parameter |
|---|---|---|
| `.claude/agents`, `.claude/skills` | `comp-net`, `CompNet\Core`/`CompNet\Theme`, text domains, `localhost:8088`, the Figma file key in `wp-designer` | `PROJECT_SLUG`, `PHP_NAMESPACE`, `WP_URL`, `FIGMA_FILE_KEY` |
| `composer.json`, `package.json`, `phpcs.xml.dist`, `phpunit.xml.dist`, `phpstan.neon.dist` | package names, plugin/theme paths, text domain and prefix lists | `PROJECT_SLUG`, prefixes |
| `docker-compose.yml`, `.env.example`, `playwright.config.js`, CI | project name, ports (8080/8088) | `PROJECT_SLUG`, `WP_PORT` |
| `scripts/configure.sh`, `setup-*.php`, `seed-demo.*` | `CompNet\Core\Catalog::seed()`, Ukrainian names "Україна", "Магазин", "Головна", "Головне меню", meta `_compnet_demo` | store config file: country, currency, language, names |
| `docs/specs`, `docs/adr`, `docs/plugins.md` | the comp-net content | start empty from templates |
| `wp-content/*` | the plugin and theme themselves | rename, or generate from a skeleton |

Every `.claude` agent and skill mentions the project name or a path, so a rename step (or placeholders) is required.
Most mentions are paths and URLs, not logic.

## Proposed mechanics (in order, each its own commit)

1. **Separate base from content.** Mark each file as base or project in this document; keep project content out of
   base files (no store specifics in agents/skills, only in `docs/` and `wp-content`).
2. **One config file** `project.conf` (slug, display name, PHP namespace, text domains, port, default and second language,
   currency, country, Figma key) read by scripts and docs generation; replaces hard-coded values.
3. **`scripts/init-project.sh`**: given `project.conf`, renames plugin/theme folders, namespaces, text domains, CSS
   variable prefix and Docker/CI names, empties `docs/specs`, `docs/adr`, `docs/plugins.md` rows and demo content, and prints
   what still needs a human (design, owner data, legal texts). Idempotent and safe by default (dry run first).
4. **Self-test of the base**: CI creates a throwaway project from the base (`init-project.sh` with a test config), runs
   lint, unit tests, PHPStan, spec check and the E2E on a fresh Docker stack. This guarantees the base keeps working
   after every improvement.
5. **Distribution**: make the repository a GitHub **template repository** (decision for the owner), versioned with tags.
6. **Improvements flow back**: lessons from a project go into the base first (agents, skills, CI), then are pulled into
   running projects (`git remote add base ...; git merge`, or a small sync script that copies layer A-D files). Document the
   process to avoid divergence.
7. **Per-project start checklist** (`docs/new-project.md`): owner questions (market, languages, currency, legal, hosting, payments,
   delivery), first ADRs, first specs, plugin vetting, design phase.

## Decisions needed from the owner

1. **Distribution model.** Recommendation: a GitHub template repository plus `init-project.sh`; later, if several
   projects need synchronized updates, extract layers A-D into a separate base repository (or a Claude Code plugin
   for agents/skills). Alternative from the start: base repo + per-project repos that pull from it.
2. **Scope of the skeleton.** Keep the comp-net plugin/theme as a working example inside the base (fast start, but
   Ukraine-specific code to strip), or ship an empty minimal skeleton plus patterns documented in skills (cleaner, more work).
3. **Name and home** of the base repository (for example `wp-store-base`) and whether it is public or private.

## Honest limits

- Specs, designs, legal texts and owner data cannot be templated; the base gives the process and the questions to ask.
- Every project that diverges from the base needs a conscious merge; the self-test (step 4) and tags keep that manageable.
- WordPress and WooCommerce versions, plugin versions (`scripts/plugins.sh`) and stub versions must be re-checked per project.
