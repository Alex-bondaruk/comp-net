<?php
/**
 * Тести структури каталогу.
 *
 * @package CompNetCore
 */

namespace CompNet\Core\Tests\Unit;

use Brain\Monkey\Functions;
use CompNet\Core\Catalog;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/comp-net-core/includes/class-catalog.php';

final class CatalogTest extends TestCase {

	public function test_categories_have_expected_slugs(): void {
		$this->assertSame(
			array( 'laptops', 'desktops', 'components', 'peripherals', 'networking' ),
			array_keys( Catalog::categories() )
		);
	}

	public function test_attributes_have_expected_slugs(): void {
		$this->assertSame(
			array( 'brand', 'cpu', 'ram', 'storage', 'screen', 'warranty' ),
			array_keys( Catalog::attributes() )
		);
	}

	// Окремий процес: інші тести оголошують wc_create_attribute глобально.
	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_seed_does_nothing_without_woocommerce(): void {
		// wc_create_attribute не оголошена — seed має тихо вийти.
		Functions\expect( 'wp_insert_term' )->never();
		Catalog::seed();
		$this->addToAssertionCount( 1 );
	}

	public function test_seed_creates_missing_items(): void {
		Functions\when( 'term_exists' )->justReturn( null );
		Functions\when( 'wc_attribute_taxonomy_id_by_name' )->justReturn( 0 );
		Functions\expect( 'wp_insert_term' )->times( 5 );
		Functions\expect( 'wc_create_attribute' )->times( 6 );

		Catalog::seed();
		$this->addToAssertionCount( 1 );
	}

	public function test_seed_is_idempotent_when_everything_exists(): void {
		Functions\when( 'term_exists' )->justReturn( array( 'term_id' => 1 ) );
		Functions\when( 'wc_attribute_taxonomy_id_by_name' )->justReturn( 7 );
		Functions\expect( 'wp_insert_term' )->never();
		Functions\expect( 'wc_create_attribute' )->never();

		Catalog::seed();
		$this->addToAssertionCount( 1 );
	}
}
