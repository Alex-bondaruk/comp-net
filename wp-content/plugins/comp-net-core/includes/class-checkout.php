<?php
/**
 * Checkout fields adapted for Ukraine.
 *
 * @package CompNetCore
 */

namespace CompNet\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Removes unneeded address fields and adjusts which fields are required.
 */
class Checkout {

	/**
	 * Registers the filters.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_filter( 'woocommerce_default_address_fields', array( self::class, 'address_fields' ) );
		add_filter( 'woocommerce_checkout_fields', array( self::class, 'checkout_fields' ) );
	}

	/**
	 * Shared address fields: no company, second address line, state or postcode.
	 *
	 * @param array<string, array<string, mixed>> $fields Address fields.
	 * @return array<string, array<string, mixed>>
	 */
	public static function address_fields( array $fields ): array {
		unset( $fields['company'], $fields['address_2'], $fields['state'], $fields['postcode'] );

		if ( isset( $fields['city'] ) ) {
			$fields['city']['label'] = __( 'City / town', 'comp-net-core' );
		}
		if ( isset( $fields['address_1'] ) ) {
			$fields['address_1']['label']       = __( 'Address or branch', 'comp-net-core' );
			$fields['address_1']['placeholder'] = __( 'Street, building or Nova Poshta branch number', 'comp-net-core' );
		}

		return $fields;
	}

	/**
	 * Checkout fields: phone is required, order notes are kept.
	 *
	 * @param array<string, array<string, array<string, mixed>>> $fields Checkout fields.
	 * @return array<string, array<string, array<string, mixed>>>
	 */
	public static function checkout_fields( array $fields ): array {
		if ( isset( $fields['billing']['billing_phone'] ) ) {
			$fields['billing']['billing_phone']['required'] = true;
		}

		return $fields;
	}
}
