<?php
/**
 * Selection of specs shown in the product card.
 *
 * @package CompNetCore
 */

namespace CompNet\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Chooses which rows to show in the card's spec table.
 */
class Specs {

	/**
	 * Primary specs by priority (attribute slug).
	 */
	public const PRIMARY = array( 'cpu', 'ram', 'storage', 'screen' );

	/**
	 * Warranty always comes last when it is filled in.
	 */
	public const WARRANTY = 'warranty';

	/**
	 * All slugs whose values the card needs.
	 *
	 * @return string[]
	 */
	public static function slugs(): array {
		return array_merge( self::PRIMARY, array( self::WARRANTY ) );
	}

	/**
	 * Returns at most $max rows: primary specs first, then warranty.
	 * Empty values are skipped; the last slot is reserved for warranty.
	 *
	 * @param array<string, array{label: string, value: string}> $specs Product specs by slug.
	 * @param int                                                $max   Maximum number of rows.
	 * @return array<int, array{label: string, value: string}>
	 */
	public static function loop_rows( array $specs, int $max = 4 ): array {
		$has_warranty = ! empty( $specs[ self::WARRANTY ]['value'] );
		$primary_max  = $has_warranty ? $max - 1 : $max;
		$rows         = array();

		foreach ( self::PRIMARY as $slug ) {
			if ( count( $rows ) >= $primary_max ) {
				break;
			}
			if ( ! empty( $specs[ $slug ]['value'] ) ) {
				$rows[] = $specs[ $slug ];
			}
		}

		if ( $has_warranty && $max > 0 ) {
			$rows[] = $specs[ self::WARRANTY ];
		}

		return $rows;
	}
}
