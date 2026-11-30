<?php
/**
 * Структура каталогу: категорії та атрибути товарів.
 *
 * @package CompNetCore
 */

namespace CompNet\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Створює категорії й атрибути WooCommerce. Усі методи ідемпотентні.
 */
class Catalog {

	/**
	 * Категорії верхнього рівня: slug => назва.
	 *
	 * @return array<string, string>
	 */
	public static function categories(): array {
		return array(
			'laptops'     => __( 'Ноутбуки', 'comp-net-core' ),
			'desktops'    => __( 'Комп\'ютери', 'comp-net-core' ),
			'components'  => __( 'Комплектуючі', 'comp-net-core' ),
			'peripherals' => __( 'Периферія', 'comp-net-core' ),
			'networking'  => __( 'Мережеве обладнання', 'comp-net-core' ),
		);
	}

	/**
	 * Атрибути для фільтрів каталогу: slug => назва.
	 *
	 * @return array<string, string>
	 */
	public static function attributes(): array {
		return array(
			'brand'    => __( 'Бренд', 'comp-net-core' ),
			'cpu'      => __( 'Процесор', 'comp-net-core' ),
			'ram'      => __( 'Оперативна пам\'ять', 'comp-net-core' ),
			'storage'  => __( 'Накопичувач', 'comp-net-core' ),
			'screen'   => __( 'Діагональ екрана', 'comp-net-core' ),
			'warranty' => __( 'Гарантія', 'comp-net-core' ),
		);
	}

	/**
	 * Створює відсутні категорії та атрибути.
	 *
	 * @return void
	 */
	public static function seed(): void {
		if ( ! function_exists( 'wc_create_attribute' ) ) {
			return; // WooCommerce не активний.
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
