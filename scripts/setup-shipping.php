<?php
// The "Україна" shipping zone and its methods. Idempotent (matched by zone name).
// Zone and method titles are Ukrainian site content (default language).
// WARNING: costs are placeholders; confirm real tariffs with the store owner.

$zone_name = 'Україна';
$zone      = null;
foreach ( WC_Shipping_Zones::get_zones() as $data ) {
	if ( $zone_name === $data['zone_name'] ) {
		$zone = new WC_Shipping_Zone( $data['id'] );
	}
}
if ( $zone ) {
	echo "Shipping zone already exists.\n";
	return;
}

$zone = new WC_Shipping_Zone();
$zone->set_zone_name( $zone_name );
$zone->add_location( 'UA', 'country' );
$zone->save();

$methods = array(
	array( 'local_pickup', array( 'title' => 'Самовивіз із магазину' ) ),
	array( 'flat_rate', array( 'title' => 'Нова пошта — відділення', 'cost' => '80', 'tax_status' => 'none' ) ),
	array( 'flat_rate', array( 'title' => 'Нова пошта — кур\'єр', 'cost' => '150', 'tax_status' => 'none' ) ),
);
foreach ( $methods as list( $type, $settings ) ) {
	$instance_id = $zone->add_shipping_method( $type );
	$option_key  = 'woocommerce_' . $type . '_' . $instance_id . '_settings';
	update_option( $option_key, array_merge( (array) get_option( $option_key, array() ), $settings ) );
}
echo "Shipping zone created.\n";
