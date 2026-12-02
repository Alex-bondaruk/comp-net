# ADR 0003: Local environment and hosting

- Status: **Accepted** for the local environment; **Proposed** for staging and production hosting
- Date: 2026-12-02
- Owner: wp-architect, wp-devops

## Context

The project owner asked whether Docker is the right way to develop locally, and has no staging or production server
yet. Staging (a server copy used to verify a release before real customers see it) is needed close to launch, not
for development.

Options considered for the local environment:

| Option | Notes |
|---|---|
| Docker Compose (current) | Full control, the same PHP 8.3 and MariaDB 11.4 locally, in CI and on the future server; already scripted (`install.sh`, `configure.sh`, `seed-demo.sh`) and covered by CI E2E. |
| `wp-env` (official, Docker based) | One command to start, but less flexible for WooCommerce, MariaDB and our scripts. |
| DDEV (Docker wrapper) | Convenient commands, HTTPS, mail catcher, Xdebug; one more tool to learn. A valid alternative if maintaining our compose file becomes a burden. |
| LocalWP (desktop app) | Easiest for beginners, but not Docker: harder to reproduce in CI and to automate. |

## Decision

1. **Local environment: Docker Compose**, as it is today. No change.
2. **Staging and production hosting are not chosen yet.** The decision is postponed until the store is close to a
   public launch, because nothing in development depends on it.
3. Whatever hosting is chosen later must satisfy the requirements below, which are checked in the follow-up ADR.

Hosting requirements (to be compared when the choice is made): PHP 8.3 or newer, MariaDB 11.x or MySQL 8, HTTPS,
SSH or WP-CLI access, automatic off-server backups with a **tested restore**, an object cache option (Redis), cron
that is not tied to page visits, a staging copy (a separate site is enough for a small shop), and data location and
legal fit for Ukraine.

## Consequences

- Development and CI stay unblocked; no hosting spend now.
- Deployment, backup and restore automation (lifecycle phase 2) wait for the hosting decision.
- The environment files stay separate per environment, and demo seeds (`scripts/seed-demo.sh`) never run on
  production.

## Revisit

Choose the staging and production hosting before the release phase, with a new ADR (budget, expected traffic and who
administers the server are the main inputs). Reconsider DDEV if the compose setup becomes costly to maintain.
