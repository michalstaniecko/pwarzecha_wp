<?php
/**
 * Styleguide group: pw/schedule (#71) – full (2 Lokalizacje), one Lokalizacja, a Lokalizacja
 * without rows (skipped), without the offer link, on navy, empty Grafik (renders nothing).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'schedule',
			'title'     => 'Grafik',
			'note'      => 'Tokeny: spacing 20/30/40/60/80, font-size small, badge (nagłówki kolumn), radius medium/full, border hairline/accent, kolory base, contrast, primary, accent, neutral-100/300/600; nagłówek z kontekstu (--sp-heading, --sp-muted, --sp-icon). Kontener < 600 px: wiersz jako karta „dzień · godzina” + Grupa. Wyjątki: kropka Grupy 10 px, tabela zawsze jasna (także na granacie).',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$lokalizacja = static fn( int $id, string $miasto, string $miejscownik, string $kotwica, string $oferta ): array => array(
					'id'                => $id,
					'nazwa'             => $miasto,
					'ulica'             => 'ul. Przykładowa 12',
					'kod'               => '41-500',
					'miasto'            => $miasto,
					'miastoMiejscownik' => $miejscownik,
					'kotwica'           => $kotwica,
					'stronaOfertyUrl'   => $oferta,
				);
				$wiersz      = static fn( int $dzien, string $od, string $koniec, string $grupa ): array => array(
					'dzien'      => $dzien,
					'od'         => $od,
					'do'         => $koniec,
					'grupa'      => 0,
					'dzienNazwa' => pw_grafik_dzien_nazwa( $dzien ),
					'grupaNazwa' => $grupa,
				);
				$grafik      = array(
					9101 => array(
						$wiersz( 1, '17:00', '18:00', 'Dzieci 6–9 lat' ),
						$wiersz( 3, '18:00', '19:00', 'Dzieci 10–13 lat' ),
						$wiersz( 5, '19:00', '20:30', 'Młodzież 14+' ),
					),
					9102 => array(
						$wiersz( 2, '17:00', '18:00', 'Dzieci 6–9 lat' ),
						$wiersz( 4, '18:00', '19:30', 'Młodzież 14+' ),
					),
				);
				$chorzow     = $lokalizacja( 9101, 'Chorzów', 'Chorzowie', 'chorzow', home_url( '/treningi-chorzow/' ) );
				$katowice    = $lokalizacja( 9102, 'Katowice', 'Katowicach', 'katowice', home_url( '/treningi-katowice/' ) );
				$bez_wierszy = $lokalizacja( 9103, 'Gliwice', '', 'gliwice', home_url( '/treningi-gliwice/' ) );
				$bez_oferty  = array( 'stronaOfertyUrl' => '' ) + $katowice;

				$rows = array(
					array( 'Pełny: 2 Lokalizacje, link do Strony oferty', 'pelny', '', array( $chorzow, $katowice ), array() ),
					array(
						'Jedna Lokalizacja (bez linku)',
						'jedna',
						'',
						array( $katowice ),
						array(
							'tryb'          => 'jedna',
							'lokalizacjaId' => 9102,
						),
					),
					array( 'Lokalizacja bez wierszy pominięta (Gliwice)', 'bez-wierszy', '', array( $bez_wierszy, $chorzow ), array() ),
					array( 'Lokalizacja bez Strony oferty (link ukryty)', 'bez-oferty', '', array( $bez_oferty ), array() ),
					array( 'Na granacie', 'navy', 'navy', array( $katowice ), array() ),
					array( 'Pusty Grafik (nic się nie renderuje)', 'pusty', '', array( $bez_wierszy ), array() ),
				);
				$rows_of = static fn( $wiersze, int $id ): array => $grafik[ $id ] ?? array();
				add_filter( 'pw/data/grafik', $rows_of, PHP_INT_MAX, 2 );
				try {
					foreach ( $rows as $row ) {
						// Anchors unique on the styleguide page: `sg-<state>-<kotwica>`.
						$lokalizacje = array_map(
							static fn( array $l ): array => array( 'kotwica' => 'sg-' . $row[1] . '-' . $l['kotwica'] ) + $l,
							$row[3]
						);
						pw_sg_with_data(
							'lokalizacje',
							$lokalizacje,
							static function () use ( $row ): void {
								pw_sg_row( $row[0], $row[1], $row[2] );
								// phpcs:ignore WordPress.Security.EscapeOutput -- block output.
								echo do_blocks(
									serialize_block(
										array(
											'blockName'    => 'pw/schedule',
											'attrs'        => $row[4],
											'innerBlocks'  => array(),
											'innerHTML'    => '',
											'innerContent' => array(),
										)
									)
								);
								pw_sg_row_end();
							}
						);
					}
				} finally {
					remove_filter( 'pw/data/grafik', $rows_of, PHP_INT_MAX );
				}
			},
		);
		return $groups;
	}
);
