<?php
/**
 * Styleguide group: pw/passes (#69) – 3 Karnety with and without a polecany one, 4 Karnety,
 * 2 Karnety, 1 Karnet with an empty „co obejmuje” list, no Karnety (renders nothing).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'passes',
			'title'     => 'Karnety',
			'note'      => 'Tokeny: style tekstu h3 (krój nazwy), h2 (.sp-price), body-strong; spacing 20/30/40/50/60, radius medium, border hairline i accent (polecany), shadow card i raised (polecany), kolory base, contrast, primary, accent, accent-dark, neutral-300/600, success. Polecany pierwszy w HTML, od 900 px kontenera w środku (CSS order). Wyjątki: brak.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$karnet = static fn( string $nazwa, int $cena, string $okres, array $obejmuje = array(), bool $polecany = false ): array => array(
					'id'            => 0,
					'nazwa'         => $nazwa,
					'cena'          => $cena,
					'okresMiesiace' => 1,
					'okresEtykieta' => $okres,
					'obejmuje'      => $obejmuje,
					'polecany'      => $polecany,
				);
				$lista  = array( '1 trening w tygodniu', 'Grupa do 8 dzieci', 'Opieka trenera z uprawnieniami' );
				$wiecej = array( '2 treningi w tygodniu', 'Grupa do 8 dzieci', 'Opieka trenera z uprawnieniami', 'Odrabianie nieobecności' );
				$trzy   = static fn( bool $polecany ): array => array(
					$karnet( 'Raz w tygodniu', 180, '/ mies.', $lista ),
					$karnet( 'Dwa razy w tygodniu', 300, '/ mies.', $wiecej, $polecany ),
					$karnet( 'Semestr', 1200, '/ 5 mies.', $wiecej ),
				);
				$rows   = array(
					array( 'Trzy Karnety, polecany (w HTML pierwszy, na ekranie w środku)', 'trzy-polecany', $trzy( true ) ),
					array( 'Trzy Karnety bez polecanego', 'trzy', $trzy( false ) ),
					array(
						'Cztery Karnety z polecanym',
						'cztery',
						array_merge( $trzy( true ), array( $karnet( 'Rok', 2200, '/ 10 mies.', $lista ) ) ),
					),
					array( 'Dwa Karnety', 'dwa', array_slice( $trzy( false ), 0, 2 ) ),
					array( 'Jeden Karnet, pusta lista „co obejmuje”', 'jeden', array( $karnet( 'Karnet miesięczny', 180, '/ mies.' ) ) ),
					array( 'Brak Karnetów (nic się nie renderuje)', 'brak-karnetow', array() ),
				);
				foreach ( $rows as $row ) {
					pw_sg_with_data(
						'karnety',
						$row[2],
						static function () use ( $row ): void {
							pw_sg_row( $row[0], $row[1] );
							echo do_blocks( '<!-- wp:pw/passes {"ctaCel":"#kontakt"} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
							pw_sg_row_end();
						}
					);
				}
			},
		);
		return $groups;
	}
);
