# ADR 0004: Custom fields with Secure Custom Fields

- Status: **Accepted** (decided by the project owner on 2026-12-02)
- Date: 2026-12-02
- Supersedes: [ADR 0002](0002-custom-fields-acf.md)

## Context

ACF Free has no Repeater, Flexible Content, Options Pages or ACF Blocks (those are ACF Pro, a paid licence).
A hands-on test on 2026-12-02 (WordPress 7.1.5, WooCommerce 11.3.1, Polylang 3.9.2) showed that Secure Custom
Fields 6.9.10 (WordPress.org fork, GPLv2 or later) provides all of them for free: 37 field types including
repeater, flexible content, gallery and clone, `acf_add_options_page`, `acf_register_block_type`, and a repeater
saved and read back correctly. Details: `wp-store-themes`, ADR 0003.

## Decision

Use **Secure Custom Fields**, pinned to 6.9.10 in `scripts/plugins.sh`, installed by `scripts/configure.sh`.
ACF is removed from the project; `configure.sh` deletes it when present because the two cannot run together.

The rules of ADR 0002 stay: field groups live in code (the ACF-compatible API, so they stay portable to ACF if a
client already owns ACF Pro); the theme reads values with `get_field()` guarded by `function_exists`; escape on
output; user-facing text fields are tested on `/en/`.

## Consequences

- No paid licence for repeaters, options pages or blocks.
- Dependency on the SCF maintainer (WordPress.org); the long-term direction of the fork is a risk to watch.
- Not yet verified: SCF with Polylang (copying and translating field values) and with content-only patterns. Check
  before the first translatable field.

## Revisit

Move back to ACF (Pro) if SCF diverges incompatibly, loses maintenance, or a client requires ACF Pro.
