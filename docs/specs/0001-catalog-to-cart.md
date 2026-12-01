# Spec 0001: Catalog to cart

- Status: Implemented
- Owner (approver): project owner (retroactive spec: describes behaviour built before this process existed)
- Date: 2026-12-01
- Related: Figma file `sAJ1dObDvRmFjV4tomt7aF` (ProductCard `1:24`, Catalog `2:2`), `docs/lifecycle.md` phase 4

## Context
A visitor browses the shop, sees product cards, and puts a product in the cart. The card shows a short spec
table taken from WooCommerce attributes. The header shows how many items are in the cart.

## Goal
A visitor can go from the catalog to a cart containing the chosen product without a page reload on the add action.

## Non-goals
Checkout, payment and delivery (separate specs); filters behaviour; the product page; wishlist and compare.

## Scenarios
- Visitor opens the shop, picks a product, clicks "Add to cart", sees the header counter change, opens the cart.
- Visitor browses laptops and sees the four most useful specs on each card, with the warranty last.

## Acceptance criteria

| ID | Criterion (Given / When / Then) | Verified by |
|---|---|---|
| S0001-AC1 | Given the demo catalog, when a visitor opens `/shop/`, then product cards are listed, each with a name | `tests/e2e/catalog-cart.spec.js` |
| S0001-AC2 | Given an empty cart, when the visitor clicks "Add to cart" on a card, then the header counter changes from 0 to 1 without a page reload | `tests/e2e/catalog-cart.spec.js` |
| S0001-AC3 | Given a product was added, when the visitor opens `/cart/`, then that product is listed | `tests/e2e/catalog-cart.spec.js` |
| S0001-AC4 | Given a product with all specs, when its card is rendered, then at most four rows show and the warranty is the last | `tests/Unit/SpecsTest.php` |
| S0001-AC5 | Given a product without a warranty, when its card is rendered, then the free slot goes to a primary spec | `tests/Unit/SpecsTest.php` |
| S0001-AC6 | Given a product without specs, when its card is rendered, then no spec table is shown | `tests/Unit/SpecsTest.php` |
| S0001-AC7 | Given a narrow screen (390px), when the shop is opened, then cards are not squeezed and the layout does not scroll horizontally | `manual: screenshots at 1440/700/390; automated visual check is a later slice` |

## Design and behaviour
Card layout from the Figma ProductCard. The counter is refreshed through the WooCommerce cart fragment
(`span.cn-cart__count`), implemented in `inc/woocommerce.php` (`cart_count_fragment`).

## Data, hooks and interfaces
Specs rows are chosen by the plugin (`CompNet\Core\Specs`), the theme prints them. Attributes: `cpu`, `ram`,
`storage`, `screen`, `warranty`, `brand`.

## Security and privacy
No personal data. Output escaped in the theme.

## Languages
English source strings, Ukrainian in `languages/uk.po`. Products on `/en/` stay Ukrainian until
`docs/adr/0001` is resolved.

## Risks and open questions
- The cart page template and styling were not specified in detail; add AC when the cart is redesigned.

## Slices
Done: card, filters, counter fragment, E2E. Tracked in git history.

## Change log
- 2026-12-01: written retroactively; criteria tied to existing tests.
