// @ts-check
const { test, expect } = require( '@playwright/test' );

// Needs the demo catalog: run scripts/seed-demo.sh on a local or CI stack first.
test( 'catalog -> add to cart -> cart page', async ( { page } ) => {
	await page.goto( '/shop/' );

	const card = page.locator( 'li.product' ).first();
	await expect( card ).toBeVisible();

	const name = ( await card.locator( '.woocommerce-loop-product__title' ).innerText() ).trim();
	expect( name ).not.toBe( '' );

	const counter = page.locator( '.cn-cart__count' );
	await expect( counter ).toHaveText( '0' );

	await card.locator( 'a.add_to_cart_button' ).click();
	// The header counter is refreshed by the cart fragment after the AJAX add.
	await expect( counter ).toHaveText( '1' );

	await page.goto( '/cart/' );
	await expect( page.locator( 'body' ) ).toContainText( name );
} );
