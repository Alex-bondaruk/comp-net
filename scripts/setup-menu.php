<?php
// Main menu: catalog categories. Idempotent (skips if the menu already exists).
// The menu name is Ukrainian site content (default language).

$name = 'Головне меню';
$menu = wp_get_nav_menu_object( $name );
if ( $menu ) {
	echo "Menu already exists.\n";
} else {
	$menu_id = wp_create_nav_menu( $name );
	foreach ( array( 'laptops', 'desktops', 'components', 'peripherals', 'networking' ) as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			continue;
		}
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => $term->name,
				'menu-item-object'    => 'product_cat',
				'menu-item-object-id' => $term->term_id,
				'menu-item-type'      => 'taxonomy',
				'menu-item-status'    => 'publish',
			)
		);
	}
	$menu = wp_get_nav_menu_object( $menu_id );
	echo "Menu created.\n";
}

$locations            = get_theme_mod( 'nav_menu_locations', array() );
$locations['primary'] = $menu->term_id;
set_theme_mod( 'nav_menu_locations', $locations );
