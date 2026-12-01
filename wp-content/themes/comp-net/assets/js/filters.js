/**
 * On narrow screens the filters panel is collapsed so it does not cover the products.
 * Without JS the panel stays open.
 */
( function () {
	const panel = document.querySelector( '.cn-shop__filters' );
	if ( panel && window.matchMedia( '(max-width: 899px)' ).matches ) {
		panel.removeAttribute( 'open' );
	}
} )();
