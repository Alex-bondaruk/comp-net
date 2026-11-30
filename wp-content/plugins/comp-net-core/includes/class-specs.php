<?php
/**
 * Вибір характеристик для відображення в картці товару.
 *
 * @package CompNetCore
 */

namespace CompNet\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Обирає, які рядки показувати в таблиці характеристик картки.
 */
class Specs {

	/**
	 * Основні характеристики за пріоритетом (slug атрибута).
	 */
	public const PRIMARY = array( 'cpu', 'ram', 'storage', 'screen' );

	/**
	 * Гарантія завжди йде останньою, якщо вона заповнена.
	 */
	public const WARRANTY = 'warranty';

	/**
	 * Усі slug-и, значення яких потрібні для картки.
	 *
	 * @return string[]
	 */
	public static function slugs(): array {
		return array_merge( self::PRIMARY, array( self::WARRANTY ) );
	}

	/**
	 * Повертає не більше $max рядків: спершу основні, потім гарантія.
	 * Порожні значення пропускаються; для гарантії резервується останнє місце.
	 *
	 * @param array<string, array{label: string, value: string}> $specs Характеристики товару за slug.
	 * @param int                                                $max   Максимум рядків.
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
