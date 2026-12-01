<?php
/**
 * Tests for the card spec selection.
 *
 * @package CompNetCore
 */

namespace CompNet\Core\Tests\Unit;

use CompNet\Core\Specs;

require_once dirname( __DIR__, 2 ) . '/wp-content/plugins/comp-net-core/includes/class-specs.php';

final class SpecsTest extends TestCase {

	private function spec( string $label, string $value ): array {
		return array(
			'label' => $label,
			'value' => $value,
		);
	}

	private function laptop(): array {
		return array(
			'cpu'      => $this->spec( 'Processor', 'Intel Core i5' ),
			'ram'      => $this->spec( 'Memory', '16 GB' ),
			'storage'  => $this->spec( 'Storage', '512 GB SSD' ),
			'screen'   => $this->spec( 'Screen', '15.6"' ),
			'warranty' => $this->spec( 'Warranty', '12 months' ),
		);
	}

	private function labels( array $rows ): array {
		return array_column( $rows, 'label' );
	}

	/**
	 * Spec S0001-AC4: At most four rows, warranty last.
	 */
	public function test_full_set_keeps_four_rows_with_warranty_last(): void {
		$rows = Specs::loop_rows( $this->laptop() );

		$this->assertSame( array( 'Processor', 'Memory', 'Storage', 'Warranty' ), $this->labels( $rows ) );
	}

	public function test_monitor_shows_screen_and_warranty(): void {
		$rows = Specs::loop_rows(
			array(
				'screen'   => $this->spec( 'Screen', '27"' ),
				'warranty' => $this->spec( 'Warranty', '36 months' ),
			)
		);

		$this->assertSame( array( 'Screen', 'Warranty' ), $this->labels( $rows ) );
	}

	public function test_empty_values_are_skipped(): void {
		$specs        = $this->laptop();
		$specs['ram'] = $this->spec( 'Memory', '' );

		$this->assertSame( array( 'Processor', 'Storage', 'Screen', 'Warranty' ), $this->labels( Specs::loop_rows( $specs ) ) );
	}

	/**
	 * Spec S0001-AC5: No warranty frees the slot for a primary spec.
	 */
	public function test_without_warranty_uses_all_slots_for_primary(): void {
		$specs = $this->laptop();
		unset( $specs['warranty'] );

		$this->assertCount( 4, Specs::loop_rows( $specs ) );
	}

	public function test_respects_max(): void {
		$this->assertCount( 2, Specs::loop_rows( $this->laptop(), 2 ) );
		$this->assertSame( 'Warranty', Specs::loop_rows( $this->laptop(), 2 )[1]['label'] );
	}

	/**
	 * Spec S0001-AC6: No specs gives no rows.
	 */
	public function test_no_specs_gives_no_rows(): void {
		$this->assertSame( array(), Specs::loop_rows( array() ) );
	}

	public function test_slugs_include_warranty_once(): void {
		$this->assertSame( array( 'cpu', 'ram', 'storage', 'screen', 'warranty' ), Specs::slugs() );
	}
}
