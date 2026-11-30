/**
 * На вузьких екранах панель фільтрів згорнута, щоб не закривати товари.
 * Без JS панель лишається відкритою.
 */
( function () {
	const panel = document.querySelector( '.cn-shop__filters' );
	if ( panel && window.matchMedia( '(max-width: 899px)' ).matches ) {
		panel.removeAttribute( 'open' );
	}
} )();
