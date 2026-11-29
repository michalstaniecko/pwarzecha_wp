<?php
/**
 * Styleguide group „Kolumny stopki” (#80): pw/footer-contact, pw/footer-locations and
 * pw/menu-list on the navy footer surface (`.sp-footer`).
 *
 * Menus are fixture `wp_navigation` posts (pw_sg_fixture_post()); Dane strony and Lokalizacje
 * per row through pw_sg_with_data(). „Cennik” in „Na skróty” points to this styleguide URL, so
 * it shows the current-page state.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'footer-columns',
			'title'     => 'Kolumny stopki',
			'note'      => 'Tokeny: primary-dark (tło stopki), accent (tytuły, ikony, bieżąca strona), neutral-300, typografia meta / badge / eyebrow, size-target-compact (linki ≥ 44 px), border-focus. Telefon się nie łamie, długi e-mail i adres się zawijają. Siatka kolumn, logo i social należą do części stopki. Puste dane i brak menu: blok nic nie renderuje.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$here  = home_url( '/?pw_styleguide=1' );
				$link  = static fn( string $label, string $url ): string => '<!-- wp:navigation-link ' . wp_json_encode(
					array(
						'label' => $label,
						'url'   => $url,
						'kind'  => 'custom',
					)
				) . ' /-->';
				$group = static fn( string $label, string $links ): string => '<!-- wp:navigation-submenu ' . wp_json_encode( array( 'label' => $label ) ) . ' -->' . $links . '<!-- /wp:navigation-submenu -->';
				$offer = pw_sg_fixture_post(
					'wp_navigation',
					'footer-oferta',
					'Stopka – Oferta (styleguide)',
					$group( 'Treningi grupowe', $link( 'Chorzów', home_url( '/chorzow/' ) ) . $link( 'Katowice', home_url( '/katowice/' ) ) )
					. $group( 'Treningi indywidualne', $link( 'Dla dorosłych', home_url( '/dla-doroslych/' ) ) . $link( 'Dla dzieci', home_url( '/dla-dzieci/' ) ) )
					. $group( 'Dla firm i instytucji', $link( 'Przedszkola', home_url( '/przedszkola/' ) ) . $link( 'Szkoły i instytucje', home_url( '/szkoly/' ) ) )
				);
				$links = pw_sg_fixture_post(
					'wp_navigation',
					'footer-na-skroty',
					'Stopka – Na skróty (styleguide)',
					$link( 'Trener', home_url( '/trener/' ) )
					. $link( 'Cennik', $here )
					. $link( 'Grafik', home_url( '/grafik/' ) )
					. $link( 'Aktualności', home_url( '/aktualnosci/' ) )
					. $link( 'Kontakt', home_url( '/kontakt/' ) )
				);
				$menu  = static fn( int $menu_ref, string $tytul ): string => '<!-- wp:pw/menu-list ' . wp_json_encode(
					array_filter(
						array(
							'menuRef' => $menu_ref,
							'tytul'   => $tytul,
						)
					)
				) . ' /-->';
				$place = static fn( string $miasto, string $ulica, string $kod, string $url ): array => array(
					'nazwa'           => 'Sala ' . $miasto,
					'miasto'          => $miasto,
					'ulica'           => $ulica,
					'kod'             => $kod,
					'stronaOfertyUrl' => $url,
				);
				$kontakt = array(
					'telefon'   => '+48 600 000 000',
					'email'     => 'kontakt@example.com',
					'messenger' => 'https://m.me/example',
				);
				$places  = array(
					$place( 'Chorzów', 'ul. Wolności 1', '41-500', home_url( '/chorzow/' ) ),
					$place( 'Katowice', 'ul. Mickiewicza 5', '40-001', '' ),
				);

				// One row: Dane strony and Lokalizacje for the row, the columns side by side on the footer surface.
				$row = static function ( string $label, string $state, $kontakt_data, $places_data, string $markup ): void {
					pw_sg_with_data(
						'kontakt',
						$kontakt_data,
						static function () use ( $label, $state, $places_data, $markup ): void {
							pw_sg_with_data(
								'lokalizacje',
								$places_data,
								static function () use ( $label, $state, $markup ): void {
									pw_sg_row( $label, $state );
									echo '<div class="sg-demo__full sp-footer sg-footer">' . do_blocks( $markup ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
									pw_sg_row_end();
								}
							);
						}
					);
				};

				$columns = '<!-- wp:pw/footer-contact /--><!-- wp:pw/footer-locations /-->';
				$row( 'Wszystkie kolumny: kontakt pełny, Lokalizacje z linkiem (Chorzów) i bez (Katowice), „Oferta” z grupami, „Na skróty” z bieżącą stroną', 'pelne', $kontakt, $places, $menu( $offer, 'Oferta' ) . $menu( $links, 'Na skróty' ) . $columns );
				$row( 'Kontakt bez Messengera', 'bez-messengera', array_diff_key( $kontakt, array( 'messenger' => '' ) ), array(), '<!-- wp:pw/footer-contact /-->' );
				$row(
					'Długie wartości: e-mail i adres się zawijają',
					'dlugie',
					array(
						'telefon' => '+48 600 000 000',
						'email'   => 'zapisy.na.treningi.samoobrony@przyklad-bardzo-dlugiej-domeny.example.com',
					),
					array( $place( 'Siemianowice Śląskie', 'ul. Generała Józefa Bema, wejście od podwórza', '41-100', home_url( '/siemianowice/' ) ) ),
					$columns
				);
				$row( 'Puste stany: brak Danych strony, brak Lokalizacji, brak menu (nic się nie renderuje)', 'puste', null, array(), $columns . $menu( 0, 'Oferta' ) );
			},
		);
		return $groups;
	}
);
