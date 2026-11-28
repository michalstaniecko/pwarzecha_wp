<?php
/**
 * Helpers of pw/passes (#69): pure, no WordPress calls.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Karnety in PassCard HTML order: the polecany one first (the DS grid moves it to the middle
 * with CSS `order`), the rest in their own order (`menu_order` from pw_karnety()).
 *
 * @param array $karnety Karnety in the pw_karnety() shape.
 * @phpstan-param list<array<string, mixed>> $karnety
 * @return list<array<string, mixed>>
 */
function pw_passes_order( array $karnety ): array {
	$polecane = array();
	$reszta   = array();
	foreach ( $karnety as $karnet ) {
		if ( ! empty( $karnet['polecany'] ) ) {
			$polecane[] = $karnet;
		} else {
			$reszta[] = $karnet;
		}
	}

	return array_merge( $polecane, $reszta );
}
