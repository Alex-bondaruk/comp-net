<?php
/**
 * Тести вибору характеристик картки.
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
			'cpu'      => $this->spec( 'Процесор', 'Intel Core i5' ),
			'ram'      => $this->spec( 'Пам\'ять', '16 ГБ' ),
			'storage'  => $this->spec( 'Накопичувач', '512 ГБ SSD' ),
			'screen'   => $this->spec( 'Діагональ', '15.6"' ),
			'warranty' => $this->spec( 'Гарантія', '12 місяців' ),
		);
	}

	private function labels( array $rows ): array {
		return array_column( $rows, 'label' );
	}

	public function test_full_set_keeps_four_rows_with_warranty_last(): void {
		$rows = Specs::loop_rows( $this->laptop() );

		$this->assertSame( array( 'Процесор', 'Пам\'ять', 'Накопичувач', 'Гарантія' ), $this->labels( $rows ) );
	}

	public function test_monitor_shows_screen_and_warranty(): void {
		$rows = Specs::loop_rows(
			array(
				'screen'   => $this->spec( 'Діагональ', '27"' ),
				'warranty' => $this->spec( 'Гарантія', '36 місяців' ),
			)
		);

		$this->assertSame( array( 'Діагональ', 'Гарантія' ), $this->labels( $rows ) );
	}

	public function test_empty_values_are_skipped(): void {
		$specs        = $this->laptop();
		$specs['ram'] = $this->spec( 'Пам\'ять', '' );

		$this->assertSame( array( 'Процесор', 'Накопичувач', 'Діагональ', 'Гарантія' ), $this->labels( Specs::loop_rows( $specs ) ) );
	}

	public function test_without_warranty_uses_all_slots_for_primary(): void {
		$specs = $this->laptop();
		unset( $specs['warranty'] );

		$this->assertCount( 4, Specs::loop_rows( $specs ) );
	}

	public function test_respects_max(): void {
		$this->assertCount( 2, Specs::loop_rows( $this->laptop(), 2 ) );
		$this->assertSame( 'Гарантія', Specs::loop_rows( $this->laptop(), 2 )[1]['label'] );
	}

	public function test_no_specs_gives_no_rows(): void {
		$this->assertSame( array(), Specs::loop_rows( array() ) );
	}

	public function test_slugs_include_warranty_once(): void {
		$this->assertSame( array( 'cpu', 'ram', 'storage', 'screen', 'warranty' ), Specs::slugs() );
	}
}
