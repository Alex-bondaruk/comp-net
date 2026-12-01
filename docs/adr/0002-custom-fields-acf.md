# ADR 0002: Custom fields (ACF or not)

- Status: **Proposed**
- Date: 2026-12-01
- Owner: wp-architect

## Context

Some content needs structure beyond the standard editor: product specs, home page blocks (hero, trust block),
banners. Advanced Custom Fields (ACF) is the usual tool for editable structured fields.

What we already have:
- Product specs (`cpu`, `ram`, `storage`, `screen`, `warranty`, `brand`) are **WooCommerce attributes**, created by
  `Catalog::seed()`. They drive filters, the product card and the specs table, so ACF would duplicate them.
- The home page sections are rendered by theme code (`inc/home.php`); the text is in gettext, not editable per page.

About ACF itself: in October 2024 WordPress.org forked the free ACF into "Secure Custom Fields" and moved sites with
auto-updates to it; the owner of ACF (WP Engine) objected publicly
([WordPress.org announcement](https://wordpress.org/news/2024/10/secure-custom-fields/),
[WP Tavern](https://wptavern.com/acf-plugin-forked-to-secure-custom-fields-plugin)). Opinions on trusting the
fork differ. The search did **not** confirm the Free/Pro feature split or how ACF behaves with Polylang; both
must be checked in the vendor documentation before any adoption.

## Options

1. **No ACF; native WordPress/WooCommerce data.** Attributes for specs, theme/plugin code and gettext for fixed
   sections, native meta fields registered by `comp-net-core` for anything small.
2. **ACF (Free or Pro).** Fast editor UI for structured content; adds a third-party dependency, a licence question
   for Pro features, a fork/branding risk, and an untested interaction with Polylang.
3. **Block-based editing (patterns or custom blocks).** Editors change content in the block editor; fits a classic
   theme only partly and needs build tooling.

## Decision (proposed)

**Do not add ACF now (option 1).** There is no editor-facing structured content yet, and specs already live in
WooCommerce attributes. Adding a dependency with a licence and fork question before there is a need is premature.

**Revisit trigger:** editors must change structured content (hero, banners, landing pages) without a developer.
At that point compare option 2 and 3 with a small spike, including Polylang behaviour and licence terms, and record
the outcome as a new ADR.

## Consequences

- No new plugin to update, audit or license.
- Home page text changes require a code change and a translation update until the trigger is reached.
- Any field that is added later by code must be registered in `comp-net-core` (with sanitization and escaping),
  keeping the "plugin = logic" boundary.
