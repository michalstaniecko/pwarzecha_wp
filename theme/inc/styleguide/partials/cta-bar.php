<?php
/**
 * Styleguide group: pw/cta-bar (#63) – 2 buttons, 3 buttons, long e-mail (375 px), no e-mail.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'cta-bar',
			'title'     => 'Pasek CTA',
			'note'      => 'Tokeny: tło primary-dark, krawędzie border accent × accent, spacing 20/30/40/60/70, wide-size (sp-container), zdanie neutral-300, styl tekstu h2, kontekst navy (--sp-*); przyciski sp-btn--primary, sp-btn--phone, sp-btn--email (na pasku e-mail wypełniony jak telefon). Dane: telefon i e-mail z Danych strony. Wyjątki: max-width zdania 640 px (DS B:392).',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$kontakt = array(
					'telefon' => '+48 600 000 000',
					'email'   => 'kontakt@example.com',
				);
				$rows    = array(
					array(
						'2 przyciski (telefon, e-mail)',
						'dwa',
						$kontakt,
						array(
							'tytul'      => 'Zapisz dziecko na zajęcia',
							'tekst'      => 'Zadzwoń albo napisz – odpowiemy i umówimy pierwszy trening.',
							'naglowekId' => 'pw-h-sgcta1',
						),
					),
					array(
						'3 przyciski (z „Umów…”)',
						'trzy',
						$kontakt,
						array(
							'tytul'      => 'Pierwszy trening jest bezpłatny',
							'tekst'      => 'Przyjdź na próbne zajęcia i zobacz, jak pracujemy.',
							'umowPokaz'  => true,
							'umowCel'    => '#kontakt',
							'naglowekId' => 'pw-h-sgcta2',
						),
					),
					array(
						'Długi e-mail',
						'dlugi-email',
						array(
							'telefon' => '+48 600 000 000',
							'email'   => 'zapisy.na.zajecia.dla.dzieci@pilkarskie-przedszkole.example.com',
						),
						array(
							'tytul'      => 'Masz pytania o zajęcia?',
							'tekst'      => 'Napisz e-mail – odpowiemy w ciągu jednego dnia.',
							'naglowekId' => 'pw-h-sgcta3',
						),
					),
					array(
						'Brak e-maila w danych',
						'bez-emaila',
						array( 'telefon' => '+48 600 000 000' ),
						array(
							'tytul'      => 'Zadzwoń i zapisz dziecko',
							'tekst'      => 'Odbieramy w dni powszednie.',
							'naglowekId' => 'pw-h-sgcta4',
						),
					),
				);
				foreach ( $rows as $row ) {
					pw_sg_with_data(
						'kontakt',
						$row[2],
						static function () use ( $row ): void {
							pw_sg_row( $row[0], $row[1] );
							// phpcs:ignore WordPress.Security.EscapeOutput -- block output.
							echo do_blocks(
								serialize_block(
									array(
										'blockName'    => 'pw/cta-bar',
										// Full row width, as in the page flow (.sg-demo is a flex row).
										'attrs'        => $row[3] + array( 'className' => 'sg-demo__full' ),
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
			},
		);
		return $groups;
	}
);
