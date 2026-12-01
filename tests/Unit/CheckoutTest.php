<?php
/**
 * Tests for the checkout fields.
 *
 * @package CompNetCore
 */

namespace CompNet\Core\Tests\Unit;

use CompNet\Core\Checkout;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/comp-net-core/includes/class-checkout.php';

final class CheckoutTest extends TestCase {

	private function default_fields(): array {
		return array(
			'first_name' => array( 'label' => 'First name' ),
			'company'    => array( 'label' => 'Company' ),
			'address_1'  => array( 'label' => 'Address' ),
			'address_2'  => array( 'label' => 'Address 2' ),
			'city'       => array( 'label' => 'City' ),
			'state'      => array( 'label' => 'State' ),
			'postcode'   => array( 'label' => 'Postcode' ),
		);
	}

	public function test_removes_unneeded_address_fields(): void {
		$result = Checkout::address_fields( $this->default_fields() );

		foreach ( array( 'company', 'address_2', 'state', 'postcode' ) as $removed ) {
			$this->assertArrayNotHasKey( $removed, $result );
		}
	}

	public function test_keeps_required_address_fields(): void {
		$result = Checkout::address_fields( $this->default_fields() );

		$this->assertArrayHasKey( 'first_name', $result );
		$this->assertArrayHasKey( 'city', $result );
		$this->assertArrayHasKey( 'address_1', $result );
	}

	public function test_address_hint_mentions_nova_poshta(): void {
		$result = Checkout::address_fields( $this->default_fields() );

		$this->assertStringContainsString( 'Nova Poshta', $result['address_1']['placeholder'] );
	}

	public function test_tolerates_missing_fields(): void {
		$this->assertSame( array(), Checkout::address_fields( array() ) );
	}

	public function test_phone_is_required(): void {
		$fields = array( 'billing' => array( 'billing_phone' => array( 'required' => false ) ) );

		$result = Checkout::checkout_fields( $fields );

		$this->assertTrue( $result['billing']['billing_phone']['required'] );
	}

	public function test_checkout_fields_tolerate_missing_phone(): void {
		$this->assertSame( array( 'billing' => array() ), Checkout::checkout_fields( array( 'billing' => array() ) ) );
	}
}
