<?php
/**
 * Catalog structure: product categories and attributes.
 *
 * @package CompNetCore
 */

namespace CompNet\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Creates WooCommerce categories and attributes. All methods are idempotent.
 */
class Catalog {

	/**
	 * Top-level categories: slug => name.
	 *
	 * @return array<string, string>
	 */
	public static function categories(): array {
		return array(
			'laptops'     => __( 'Laptops', 'comp-net-core' ),
			'desktops'    => __( 'Desktops', 'comp-net-core' ),
			'components'  => __( 'Components', 'comp-net-core' ),
			'peripherals' => __( 'Peripherals', 'comp-net-core' ),
			'networking'  => __( 'Networking equipment', 'comp-net-core' ),
		);
	}

	/**
	 * Attributes used by catalog filters: slug => label.
	 *
	 * @return array<string, string>
	 */
	public static function attributes(): array {
		return array(
			'brand'    => __( 'Brand', 'comp-net-core' ),
			'cpu'      => __( 'Processor', 'comp-net-core' ),
			'ram'      => __( 'RAM', 'comp-net-core' ),
			'storage'  => __( 'Storage', 'comp-net-core' ),
			'screen'   => __( 'Screen size', 'comp-net-core' ),
			'warranty' => __( 'Warranty', 'comp-net-core' ),
		);
	}

	/**
	 * Creates the missing categories and attributes.
	 *
	 * @return void
	 */
	public static function seed(): void {
		if ( ! function_exists( 'wc_create_attribute' ) ) {
			return; // WooCommerce is not active.
		}

		foreach ( self::categories() as $slug => $name ) {
			if ( ! term_exists( $slug, 'product_cat' ) ) {
				wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
			}
		}

		foreach ( self::attributes() as $slug => $label ) {
			if ( ! wc_attribute_taxonomy_id_by_name( $slug ) ) {
				wc_create_attribute(
					array(
						'name'         => $label,
						'slug'         => $slug,
						'type'         => 'select',
						'order_by'     => 'name',
						'has_archives' => false,
					)
				);
			}
		}
	}
}
