# Plugin registry

Every plugin that runs on the site is listed here with the reason it exists. A plugin that is not in this table
must not be installed. Adding one follows the `wp-plugin-vetting` skill; the decision is recorded here (and in an ADR
when it is a real trade-off). Pinned versions live in `scripts/plugins.sh`; update both together.

| Plugin | Why | Version | License | Source | Notes |
|---|---|---|---|---|---|
| WooCommerce | Store engine: catalog, cart, checkout, orders (HPOS) | 11.3.1 | GPLv3 | wordpress.org | Required. Our plugin declares HPOS compatibility. |
| Polylang | Languages uk (default) + en | 3.9.2 | GPLv3 or later | wordpress.org | Free edition. Translating products needs the paid add-on, see `docs/adr/0001`. |
| Secure Custom Fields (SCF) | Editable structured fields: repeaters, flexible content, options pages, blocks (home sections, banners, site settings) | 6.9.10 | GPLv2 or later | wordpress.org (`secure-custom-fields`, by WordPress.org) | Replaces ACF, see `docs/adr/0004`. Field groups are registered in code by `comp-net-core`. Not tested yet with Polylang. |
| comp-net-core | Our business logic: catalog, checkout fields, specs, HPOS declaration | 0.1.0 | proprietary (private) | this repo | Not published; `wp-plugin-core` skill applies. |

Removed on purpose: Akismet and Hello Dolly (bundled samples, unused; deleted by `scripts/install.sh`), and ACF (replaced by SCF, `docs/adr/0004`).

## Needs that are open (no plugin chosen yet)

Decide each with the vetting checklist, in the slice where it is needed. Prefer WooCommerce built-ins or our own
code when they are enough.

| Need | Notes |
|---|---|
| Delivery (Nova Poshta cities/branches) | Slice "checkout"; compare an existing integration with our own using the API key |
| Payment acquirer | Depends on the owner's acquirer; must support HPOS |
| SEO and schema (sitemaps, meta, Product schema) | WooCommerce emits basic Product schema; check what is missing before adding a plugin |
| Page cache / object cache | Depends on the hosting choice (ADR pending) |
| Backups | Depends on the hosting choice; restore must be tested |
| Security hardening / firewall | Depends on the hosting choice |
| Transactional email (SMTP) | Needed before production orders |

## Rules

- Source: wordpress.org or the vendor's official site only. No "nulled" or unofficial copies.
- Production and staging run the pinned versions; updates go through staging first.
- Removing a plugin: deactivate, check the site, delete the files and its leftovers (options, tables), then update this table.
