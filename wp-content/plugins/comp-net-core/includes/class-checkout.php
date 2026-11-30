<?php
/**
 * Поля оформлення замовлення під українські реалії.
 *
 * @package CompNetCore
 */

namespace CompNet\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Прибирає зайві поля адреси та підлаштовує обов'язковість.
 */
class Checkout {

	/**
	 * Підписує фільтри.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_filter( 'woocommerce_default_address_fields', array( self::class, 'address_fields' ) );
		add_filter( 'woocommerce_checkout_fields', array( self::class, 'checkout_fields' ) );
	}

	/**
	 * Спільні поля адреси: без компанії, другого рядка адреси, області та індексу.
	 *
	 * @param array<string, array<string, mixed>> $fields Поля адреси.
	 * @return array<string, array<string, mixed>>
	 */
	public static function address_fields( array $fields ): array {
		unset( $fields['company'], $fields['address_2'], $fields['state'], $fields['postcode'] );

		if ( isset( $fields['city'] ) ) {
			$fields['city']['label'] = __( 'Місто / населений пункт', 'comp-net-core' );
		}
		if ( isset( $fields['address_1'] ) ) {
			$fields['address_1']['label']       = __( 'Адреса або відділення', 'comp-net-core' );
			$fields['address_1']['placeholder'] = __( 'Вулиця, будинок або № відділення Нової пошти', 'comp-net-core' );
		}

		return $fields;
	}

	/**
	 * Поля чекауту: телефон обов'язковий, нотатки замовлення лишаються.
	 *
	 * @param array<string, array<string, array<string, mixed>>> $fields Поля чекауту.
	 * @return array<string, array<string, array<string, mixed>>>
	 */
	public static function checkout_fields( array $fields ): array {
		if ( isset( $fields['billing']['billing_phone'] ) ) {
			$fields['billing']['billing_phone']['required'] = true;
		}

		return $fields;
	}
}
