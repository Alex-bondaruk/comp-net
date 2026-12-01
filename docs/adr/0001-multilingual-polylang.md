# ADR 0001: Multilingual strategy (Polylang)

- Status: **Proposed** (owner decides on the paid add-on)
- Date: 2026-12-01
- Owner: wp-architect

## Context

The store targets Ukraine: Ukrainian is the default language, English is secondary.
Polylang 3.9.2 (free) is installed and configured: `uk` default without a URL prefix, `en` under `/en/`.
Interface strings are already handled by gettext (English source, Ukrainian in `.po`), see the language policy.

What is open is **translating content stored in the database**: products, categories, attributes, pages, menus.
According to the vendor, Polylang alone is not enough for a multilingual WooCommerce shop; the add-on
Polylang for WooCommerce is required for products ([vendor pricing page](https://polylang.pro/pricing/polylang-for-woocommerce/)).
Third-party sources put it at about EUR 99 per year, or EUR 139 per year inside the Business Pack with Polylang Pro.
These figures come from search results and **must be re-checked on the live pricing page before buying**.

Today the English site has no English home page and the catalog (categories, attributes, demo products) exists only in Ukrainian.

## Options

1. **Polylang free + Polylang for WooCommerce** (paid). Products, categories and attributes get translations
   linked to each other; cart, checkout and emails follow the language. Cost: a yearly licence, and every product
   is maintained twice.
2. **Ukrainian catalog only, English limited to interface and static pages** (Polylang free). No licence, no double
   maintenance. Downside: the `/en/` shop would list Ukrainian product names, which is a poor experience, so the
   English switcher should be hidden on shop pages or the English site not launched.
3. **Another plugin** (WPML, TranslatePress). Different data model; switching later means redoing the translations.
   Not evaluated in depth.

## Decision (proposed)

- **Launch with option 2**: Ukrainian-only shop. Keep Polylang installed and the interface strings translatable, so
  the English layer can be added without refactoring. Do not expose a language switcher that leads to a half-translated shop.
- **Move to option 1** when there is a real English-speaking audience, a decision from the owner, and a budget.
  Re-check the price and what the free Polylang does for products at that time.
- Never store translated text in code: user-facing strings stay English-source gettext; content stays in the database.

## Consequences

- No licence cost at launch; English pages (home, delivery, contacts) can still be created with Polylang free.
- `scripts/configure.sh` keeps creating both languages; the switcher visibility becomes a configuration item to settle
  before launch.
- When option 1 is adopted: write a migration plan for existing products, categories and attribute terms, and add an
  E2E test for `/en/` catalog -> cart.

## Open questions for the owner

1. Is an English version required at launch, or later?
2. Budget for a yearly Polylang for WooCommerce licence?
