# ADR 0002: Custom fields with ACF

- Status: **Superseded by [ADR 0004](0004-custom-fields-scf.md)** (was: Accepted by the project owner)
- Date: 2026-12-01
- Owner: wp-architect

## Context

Parts of the site need structured, editor-friendly content beyond the standard editor: home page sections (hero,
trust block), banners, extra product or page content. The owner requires Advanced Custom Fields (ACF).

An earlier draft of this ADR proposed not adding ACF because specs already live in WooCommerce attributes. The owner
overruled it: ACF is required for the work. The attribute-based specs stay as they are (filters and the card depend on
them); ACF is for editor-managed content, not a replacement for attributes.

Vetting (`wp-plugin-vetting`), checked on 2026-12-01:
- The wordpress.org slug `advanced-custom-fields` is the official ACF Free **6.8.12** by WP Engine, updated 2026-11-19,
  about 2 million active installs, tested up to WordPress 7.1.5, requires PHP 7.4+, license GPLv2 or later.
- It is not the Secure Custom Fields fork (separate slug `secure-custom-fields`). Background on the 2024 dispute:
  [WordPress.org announcement](https://wordpress.org/news/2024/10/secure-custom-fields/),
  [WP Tavern](https://wptavern.com/acf-plugin-forked-to-secure-custom-fields-plugin).
- Installed locally: site and shop respond 200, no PHP errors in the log.
- **Not verified:** the exact Free vs Pro feature split (repeaters, flexible content, options pages are Pro in the
  ACF product line; confirm before relying on them) and how ACF field values behave with Polylang (translation and
  syncing). Check both before the first field group that holds user-facing text.

## Decision

Use **ACF Free**, pinned to 6.8.12 in `scripts/plugins.sh`, installed by `scripts/configure.sh`.

Rules:
1. **Field groups live in code**, registered by `comp-net-core` (`acf_add_local_field_group`), so they are versioned,
   reviewed and identical on every environment. Do not build them only in the admin UI. Never commit ACF JSON from
   the UI without review.
2. **Presentation stays in the theme**: the theme reads values with `get_field()` and escapes on output
   (`esc_html`, `esc_url`, `wp_kses_post`); the plugin defines the fields.
3. **Guard against ACF being inactive**: theme code that calls `get_field()` checks `function_exists( 'get_field' )`
   and falls back to the current built-in content, so the site does not break without the plugin.
4. **Do not use Pro-only features** until the owner approves a Pro licence (a paid decision, new ADR).
5. **Languages**: until the Polylang behaviour is verified, field values that are user-facing text are treated as
   per-language content and tested on `/en/` before release.
6. Specs (`cpu`, `ram`, ...) remain WooCommerce attributes.

## Consequences

- Editors can change structured content without a developer; the home page sections can be moved from hardcoded
  gettext to ACF fields one slice at a time (first field group is its own slice with tests).
- One more third-party plugin to keep pinned, updated and audited (WP Engine is the vendor).
- Unit tests for the plugin mock ACF functions through Brain Monkey.

## Revisit

Move to ACF Pro or another approach when a needed feature is Pro-only, or if the vendor's licence or the
wordpress.org distribution changes.
