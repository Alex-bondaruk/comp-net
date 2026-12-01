<?php
// Demo products for development. Do NOT run on the live site.
// Run via scripts/seed-demo.sh [--clean]. Idempotent (keyed by SKU).

$clean = in_array( 'clean', $args ?? array(), true ) || getenv( 'DEMO_CLEAN' );

$ids = wc_get_products(
	array(
		'limit'      => -1,
		'return'     => 'ids',
		'meta_key'   => '_compnet_demo', // phpcs:ignore
		'meta_value' => '1', // phpcs:ignore
	)
);
if ( $clean ) {
	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
	}
	echo 'Demo products removed: ' . count( $ids ) . "\n";
	return;
}

// [sku, name, category, price UAH, [attribute slug => value]].
// Names and attribute values are Ukrainian sample content for the default-language site.
$items = array(
	array( 'DEMO-LT-001', 'Lenovo IdeaPad 3 15IAU7', 'laptops', 24999, array( 'brand' => 'Lenovo', 'cpu' => 'Intel Core i5-1235U', 'ram' => '16 ГБ', 'storage' => '512 ГБ SSD', 'screen' => '15.6"', 'warranty' => '12 місяців' ) ),
	array( 'DEMO-LT-002', 'ASUS Vivobook 16 X1605', 'laptops', 31999, array( 'brand' => 'ASUS', 'cpu' => 'AMD Ryzen 7 7730U', 'ram' => '16 ГБ', 'storage' => '1 ТБ SSD', 'screen' => '16"', 'warranty' => '24 місяці' ) ),
	array( 'DEMO-DT-001', 'Системний блок Comp-Net Office', 'desktops', 18499, array( 'brand' => 'Comp-Net', 'cpu' => 'Intel Core i3-12100', 'ram' => '8 ГБ', 'storage' => '256 ГБ SSD', 'warranty' => '24 місяці' ) ),
	array( 'DEMO-DT-002', 'Системний блок Comp-Net Gamer', 'desktops', 49999, array( 'brand' => 'Comp-Net', 'cpu' => 'AMD Ryzen 5 7600', 'ram' => '32 ГБ', 'storage' => '1 ТБ SSD', 'warranty' => '24 місяці' ) ),
	array( 'DEMO-CP-001', 'Процесор AMD Ryzen 5 7600', 'components', 9299, array( 'brand' => 'AMD', 'cpu' => 'AMD Ryzen 5 7600', 'warranty' => '36 місяців' ) ),
	array( 'DEMO-CP-002', 'SSD Samsung 990 PRO 1 ТБ', 'components', 5999, array( 'brand' => 'Samsung', 'storage' => '1 ТБ SSD', 'warranty' => '60 місяців' ) ),
	array( 'DEMO-PR-001', 'Монітор Dell S2722DC 27"', 'peripherals', 12499, array( 'brand' => 'Dell', 'screen' => '27"', 'warranty' => '36 місяців' ) ),
	array( 'DEMO-PR-002', 'Клавіатура Logitech MX Keys', 'peripherals', 4599, array( 'brand' => 'Logitech', 'warranty' => '12 місяців' ) ),
	array( 'DEMO-NW-001', 'Роутер TP-Link Archer AX55', 'networking', 3299, array( 'brand' => 'TP-Link', 'warranty' => '36 місяців' ) ),
	array( 'DEMO-NW-002', 'Комутатор Ubiquiti USW-Lite-8-PoE', 'networking', 7999, array( 'brand' => 'Ubiquiti', 'warranty' => '12 місяців' ) ),
);

$created = 0;
foreach ( $items as list( $sku, $name, $cat, $price, $attrs ) ) {
	if ( wc_get_product_id_by_sku( $sku ) ) {
		continue;
	}
	$product = new WC_Product_Simple();
	$product->set_name( $name );
	$product->set_sku( $sku );
	$product->set_regular_price( (string) $price );
	$product->set_manage_stock( true );
	$product->set_stock_quantity( 10 );
	$term = get_term_by( 'slug', $cat, 'product_cat' );
	$product->set_category_ids( array( $term->term_id ) );

	$position = 0;
	$objects  = array();
	foreach ( $attrs as $slug => $value ) {
		$taxonomy = wc_attribute_taxonomy_name( $slug );
		$term_id  = term_exists( $value, $taxonomy );
		$term_id  = $term_id ? (int) $term_id['term_id'] : (int) wp_insert_term( $value, $taxonomy )['term_id'];
		$attr     = new WC_Product_Attribute();
		$attr->set_id( wc_attribute_taxonomy_id_by_name( $slug ) );
		$attr->set_name( $taxonomy );
		$attr->set_options( array( $term_id ) );
		$attr->set_position( $position++ );
		$attr->set_visible( true );
		$attr->set_variation( false );
		$objects[] = $attr;
	}
	$product->set_attributes( $objects );
	$product->set_status( 'publish' );
	$product->save();
	$product->update_meta_data( '_compnet_demo', '1' );
	$product->save();
	++$created;
}
echo "Demo products created: $created, total demo products: " . count( wc_get_products( array( 'limit' => -1, 'return' => 'ids', 'meta_key' => '_compnet_demo', 'meta_value' => '1' ) ) ) . "\n"; // phpcs:ignore
