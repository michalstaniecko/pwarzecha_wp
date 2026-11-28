<?php
/**
 * Styleguide group: pw/hero (#57) – photo standard and large, light with and without buttons,
 * with meta, without the line, B2B line, no phone in Dane strony.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'hero',
			'title'     => 'Hero',
			'note'      => 'Tokeny: primary-dark, overlay, overlay-soft (nakładka, gradient od 900 px), neutral-100 (wariant bez zdjęcia z jasnym kontekstem --sp-*), hero-min-height-large (rozmiar duży od 900 px), wide-size + spacing 40 (szerokość), content-size (treść wariantu bez zdjęcia), spacing 20–80, styl h1, eyebrow, lead. Zdjęcie przez pw_photo() z priority (eager, fetchpriority="high", srcset, sizes 100vw). Telefon i cel CTA z danych globalnych. Wyjątki: max-width treści 680 px jak w DS.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$photo = pw_sg_fixture_image( 'wide' );
				$base  = array(
					'tytul' => 'Samoobrona dla dzieci i dorosłych',
					'lead'  => 'Treningi w małych grupach dla dzieci od 4 lat, młodzieży i dorosłych. Uczymy pewności siebie i skutecznej reakcji na zagrożenie, bez agresji.',
				);
				$plain = array(
					'media' => 'brak',
					'tytul' => 'Cennik',
					'lead'  => 'Karnety miesięczne i zasady płatności za treningi grupowe.',
				);
				$rows  = array(
					array( 'Zdjęcie, standard', 'zdjecie', array( 'zdjecieId' => $photo ) + $base ),
					array(
						'Zdjęcie, duży (strona główna)',
						'zdjecie-duzy',
						array(
							'zdjecieId' => $photo,
							'rozmiar'   => 'duzy',
							'nadtytul'  => 'Chorzów · Katowice',
						) + $base,
					),
					array( 'Bez zdjęcia, z CTA', 'bez-zdjecia', $plain ),
					array(
						'Bez zdjęcia, bez przycisków (Kontakt)',
						'bez-przyciskow',
						array(
							'tytul'        => 'Kontakt',
							'lead'         => 'Zadzwoń albo napisz – odpowiem na pytania o zajęcia.',
							'ctaPokaz'     => false,
							'telefonPokaz' => false,
							'linijkaPokaz' => false,
						) + $plain,
					),
					array(
						'Z meta (Polityka prywatności)',
						'meta',
						array(
							'tytul'        => 'Polityka prywatności',
							'lead'         => '',
							'meta'         => 'Ostatnia aktualizacja: 28 listopada 2026',
							'ctaPokaz'     => false,
							'telefonPokaz' => false,
							'linijkaPokaz' => false,
						) + $plain,
					),
					array(
						'Bez linijki',
						'bez-linijki',
						array(
							'zdjecieId'    => $photo,
							'nadtytul'     => 'O mnie',
							'tytul'        => 'Trener',
							'linijkaPokaz' => false,
						) + $base,
					),
					array(
						'Linijka B2B (placówki)',
						'linijka-b2b',
						array(
							'zdjecieId'    => $photo,
							'tytul'        => 'Zajęcia z samoobrony w szkołach',
							'ctaTekst'     => 'Umów zajęcia pokazowe',
							'linijkaTekst' => 'Pierwsze zajęcia pokazowe są bezpłatne',
						) + $base,
					),
				);
				$render = static function ( array $row ): void {
					pw_sg_row( $row[0], $row[1] );
					echo '<div class="sg-demo__full">';
					// phpcs:ignore WordPress.Security.EscapeOutput -- block output.
					echo do_blocks(
						serialize_block(
							array(
								'blockName'    => 'pw/hero',
								'attrs'        => $row[2],
								'innerBlocks'  => array(),
								'innerHTML'    => '',
								'innerContent' => array(),
							)
						)
					);
					echo '</div>';
					pw_sg_row_end();
				};
				$kontakt = array( 'telefon' => '+48 600 000 000' ) + pw_kontakt();
				foreach ( $rows as $row ) {
					pw_sg_with_data( 'kontakt', $kontakt, static fn() => $render( $row ) );
				}
				pw_sg_with_data(
					'kontakt',
					array( 'telefon' => '' ) + pw_kontakt(),
					static fn() => $render( array( 'Brak telefonu w Danych strony', 'brak-telefonu', array( 'zdjecieId' => $photo ) + $base ) )
				);
			},
		);
		return $groups;
	}
);
