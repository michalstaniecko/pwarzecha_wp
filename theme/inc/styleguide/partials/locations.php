<?php
/**
 * Styleguide group „Lokalizacja (pw/locations)” (#72): mode `jedna` and `wszystkie`, without a
 * preview, with the map before the click, with the film, without the Grafik link, no Lokalizacja.
 * Lokalizacje and Grafik rows are fixtures (filters `pw/data/lokalizacje`, `pw/data/grafik`).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'locations',
			'title'     => 'Lokalizacja (pw/locations)',
			'note'      => 'Karta sp-map (zawsze jasna, własny kontekst): podgląd 4:3 z CPT (brak = karta bez __visual), H3, adres w <address> z ikoną map-pin, dojazd, „Wyznacz trasę” (nowa karta) i „Grafik tej Lokalizacji” (tylko gdy są wiersze Grafiku). „Pokaż mapę”: przycisk na podglądzie (bez JS ukryty), nota sp-map__note, iframe Google dopiero po kliknięciu (moduł pw/facade). Lista sp-locations: 1 kolumna, 2 od 960 px. Tokeny: ratio-photo, radius-medium, border-hairline, border-focus, shadow-card (w sekcji light), shadow-raised, neutral-100/300/600, accent-dark, spacing 20–60. Wyjątki: brak.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$podglad     = pw_sg_fixture_image( 'photo' );
				$chorzow     = array(
					'id'              => 990001,
					'nazwa'           => 'Szkoła Podstawowa nr 5 w Chorzowie',
					'ulica'           => 'ul. Wolności 1',
					'kod'             => '41-500',
					'miasto'          => 'Chorzów',
					'kotwica'         => 'chorzow',
					'geo'             => null,
					'mapaUrl'         => '',
					'mapaEmbed'       => '',
					'dojazd'          => 'Wejście od podwórza, sala gimnastyczna na parterze. Parking przy szkole.',
					'podgladId'       => $podglad,
					'film'            => null,
					'stronaOfertyUrl' => '',
				);
				$katowice    = array(
					'id'              => 990002,
					'nazwa'           => 'Hala MOSiR Katowice',
					'ulica'           => 'al. Korfantego 35',
					'kod'             => '40-005',
					'miasto'          => 'Katowice',
					'kotwica'         => 'katowice',
					'mapaUrl'         => '',
					'mapaEmbed'       => 'https://www.google.com/maps/embed?pb=!1m18!1m12',
					'dojazd'          => 'Tramwaj 6 i 11, przystanek Rondo. Wejście B, sala na pierwszym piętrze.',
					'podgladId'       => $podglad,
					'film'            => array(
						'youtubeId'   => 'dQw4w9WgXcQ',
						'miniaturaId' => pw_sg_fixture_image( 'wide' ),
					),
					'stronaOfertyUrl' => '',
				) + $chorzow;
				$grafik      = array(
					array(
						'dzien'      => 1,
						'od'         => '17:00',
						'do'         => '18:00',
						'grupa'      => 1,
						'dzienNazwa' => 'Poniedziałek',
						'grupaNazwa' => 'Dzieci',
					),
				);
				$lokalizacje = array( $chorzow, $katowice );

				$block = static function ( array $attrs ): string {
					return '<div class="sg-demo__full">' . do_blocks( '<!-- wp:pw/locations ' . wp_json_encode( $attrs ) . ' /-->' ) . '</div>';
				};
				$row   = static function ( string $label, string $state, array $data, array $attrs, bool $z_grafikiem = true ) use ( $block, $grafik ): void {
					pw_sg_with_data(
						'lokalizacje',
						$data,
						static function () use ( $label, $state, $attrs, $z_grafikiem, $block, $grafik ): void {
							pw_sg_with_data(
								'grafik',
								$z_grafikiem ? $grafik : array(),
								static function () use ( $label, $state, $attrs, $block ): void {
									pw_sg_row( $label, $state );
									echo $block( $attrs ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
									pw_sg_row_end();
								}
							);
						}
					);
				};

				$row( 'Jedna (Strona oferty)', 'jedna', $lokalizacje, array( 'lokalizacjaId' => 990001 ) );
				$row( 'Wszystkie (SG, Kontakt)', 'wszystkie', $lokalizacje, array( 'tryb' => 'wszystkie' ) );
				$row(
					'Bez podglądu',
					'bez-podgladu',
					array( array( 'podgladId' => 0 ) + $chorzow ),
					array( 'lokalizacjaId' => 990001 )
				);
				$row(
					'Z mapą przed kliknięciem (Kontakt: wszystkie)',
					'mapa',
					$lokalizacje,
					array(
						'tryb'      => 'wszystkie',
						'pokazMape' => true,
					)
				);
				$row(
					'Jedna z mapą i filmem',
					'film',
					$lokalizacje,
					array(
						'lokalizacjaId' => 990002,
						'pokazMape'     => true,
						'pokazFilm'     => true,
					)
				);
				$row( 'Bez linku Grafiku (brak wierszy)', 'bez-grafiku', $lokalizacje, array( 'lokalizacjaId' => 990001 ), false );

				pw_sg_with_data(
					'lokalizacje',
					array(),
					static function () use ( $block ): void {
						pw_sg_row( 'Brak Lokalizacji – blok nic nie renderuje', 'brak' );
						echo $block( array( 'tryb' => 'wszystkie' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
						pw_sg_row_end();
					}
				);
			},
		);
		return $groups;
	}
);
