# comp-net

Online store for computer equipment on WordPress + WooCommerce.

## Structure

- `wp-content/themes/comp-net` - custom theme (presentation only)
- `wp-content/plugins/comp-net-core` - store business logic
- `.claude/agents`, `.claude/skills` - Claude Code subagents and skills
- `docs/lifecycle.md` - site lifecycle plan and quality gates
- `docs/specs/` - feature specifications (spec-driven development)
- `docs/boilerplate.md` - plan for reusing this repository as a base for new stores
- `docs/skills-map.md` - which external WordPress skills were adapted and why

## Quick start

```bash
cp .env.example .env
docker compose up -d
scripts/install.sh
scripts/configure.sh
```

See `CLAUDE.md` for commands, conventions and rules.

> This document grows together with the project.
