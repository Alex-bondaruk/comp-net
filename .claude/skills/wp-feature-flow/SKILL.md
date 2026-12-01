---
name: wp-feature-flow
description: Mandatory order for any new feature, theme part or integration in comp-net - from spec to commit. Use at the start of every new task.
---

# New feature in comp-net

Full context: `docs/lifecycle.md` (phase 4). Do the steps in order and do not skip any.

1. **Spec** (5-10 lines): what, for whom, done criterion, what we do NOT do. If the task touches data or architecture, run the `wp-architect` agent first (ADR). If a human decision is needed (prices, legal, hosting, keys), ask - do not invent.
2. **Slices**: split into steps, each one commit.
3. **Test first** for plugin logic (`tests/Unit`, Brain Monkey). For the theme, plan screenshots at 1440/700/390.
4. **Code**: logic -> `wp-content/plugins/comp-net-core` (`wp-plugin-core` skill), presentation -> `wp-content/themes/comp-net` (`wp-classic-theme` skill). Prefixes, text domains, output escaping, `$wpdb->prepare`, nonce/capabilities for forms. Source strings are English; Ukrainian goes into the `.po` files (`scripts/i18n.sh`).
5. **Lint and tests**: `composer lint`, `composer test`, `npm run lint` - all green.
6. **Check on the live site** (`http://localhost:8088`) with the `wp-qa` agent; for anything security-sensitive (forms, AJAX, payments, orders) also `wp-security-auditor`.
7. **Commit**: Conventional Commits in English, explain what and why, no `--no-verify`, no `.env`.
8. Update `docs/lifecycle.md` (phase status) if a status changed.

Stop conditions: a failing test or lint - fix the cause, do not weaken the check; an unknown fact - verify it in the code, do not assume.
