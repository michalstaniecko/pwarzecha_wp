<?php
/**
 * Styleguide group „Sekcja” (#55): pw/section in every background, width and neighbour state.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'section',
			'title'     => 'Sekcja',
			'note'      => 'pw/section: .sp-section--base|light|navy, .sp-container(--content). Tokeny: spacing 80/40, base, neutral-100, primary, border-hairline, wide-size, content-size. Ta sama barwa dwa razy z rzędu i jasne Hero bez zdjęcia nad light: bez górnego odstępu, linia hairline. Navy przełącza kontekst --sp-* dzieci. Wiersz z Hero pokazuje samą Sekcję, dopóki pw/hero (#57) nie jest w motywie.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				/**
				 * Sekcja with a pw/section-heading (→ aria-labelledby), a paragraph with a link and a button (navy context check).
				 *
				 * @param array<string, string> $attrs Sekcja attributes.
				 * @param string                $title Heading text.
				 */
				$section = static function ( array $attrs, string $title ): string {
					$button = pw_button(
						array(
							'text' => 'Zapisz się',
							'href' => '#sg-section',
						)
					);
					return serialize_block(
						array(
							'blockName'    => 'pw/section',
							'attrs'        => $attrs,
							'innerBlocks'  => array(),
							'innerHTML'    => '',
							'innerContent' => array(
								serialize_block(
									array(
										'blockName'    => 'pw/section-heading',
										'attrs'        => array( 'tytul' => $title ),
										'innerBlocks'  => array(),
										'innerHTML'    => '',
										'innerContent' => array(),
									)
								)
								. '<!-- wp:paragraph --><p>Treść Sekcji z <a href="#sg-section">linkiem w tekście</a>, tło i odstępy daje kontener.</p><!-- /wp:paragraph -->'
								. '<!-- wp:html -->' . $button . '<!-- /wp:html -->',
							),
						)
					);
				};

				$rows = array(
					'base'          => array( 'Tło base, szerokość wide', $section( array(), 'Sekcja na białym tle' ) ),
					'light'         => array( 'Tło light', $section( array( 'tlo' => 'light' ), 'Sekcja na jasnym tle' ) ),
					'navy'          => array( 'Tło navy (kontekst granatowy)', $section( array( 'tlo' => 'navy' ), 'Sekcja na granacie' ) ),
					'content'       => array(
						'Szerokość content',
						$section(
							array(
								'tlo'       => 'light',
								'szerokosc' => 'content',
							),
							'Sekcja o szerokości tekstu'
						),
					),
					'sasiednie'     => array(
						'Dwie sąsiednie Sekcje light: bez podwójnego odstępu, z linią',
						$section( array( 'tlo' => 'light' ), 'Pierwsza Sekcja light' ) . $section( array( 'tlo' => 'light' ), 'Druga Sekcja light' ),
					),
					'hero-i-sekcja' => array(
						'Jasne Hero bez zdjęcia nad Sekcją light',
						'<!-- wp:pw/hero {"media":"brak","tytul":"Krav Maga dla dorosłych"} /-->' . $section( array( 'tlo' => 'light' ), 'Sekcja light pod Hero' ),
					),
				);

				foreach ( $rows as $slug => $row ) {
					pw_sg_row( $row[0], $slug );
					echo '<div class="sg-demo__full">' . do_blocks( $row[1] ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
					pw_sg_row_end();
				}
			},
		);
		return $groups;
	}
);
