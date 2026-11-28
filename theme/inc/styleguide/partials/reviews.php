<?php
/**
 * Styleguide group „Opinie (pw/reviews)” (#66): 4 Opinie, 9 collapsed and expanded, screenshots
 * of different proportions, captions with the Google and Facebook icon.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'reviews',
			'title'     => 'Opinie (pw/reviews)',
			'note'      => 'Opinie jako grafiki z Biblioteki mediów, alt = treść Opinii (bez alt grafika jest pomijana), podpis z podpisu załącznika, ikona źródła dla „Google”/„Facebook”. Reszta ponad „widoczne” w natywnym <details> (bez JS). Tokeny: shadow-card, radius-medium, radius-small, border-hairline, neutral-300, neutral-600, accent-dark, spacing 20/30/50. Wyjątki: ikona źródła 16 px jak w DS; karta zawsze biała (zrzut to biała grafika).',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				// Captions of the fixture photos = sources of the Opinie (row content only).
				$captions = array(
					pw_sg_fixture_image( 'wide' )   => 'Opinia z Google, Anna K.',
					pw_sg_fixture_image( 'photo' )  => 'Facebook, Marek W.',
					pw_sg_fixture_image( 'square' ) => 'Referencja: Przedszkole nr 5 w Chorzowie',
				);
				$caption  = static fn( string $text, int $id ): string => $captions[ $id ] ?? $text;
				$ids      = static function ( int $n ) use ( $captions ): array {
					$keys = array_keys( $captions );
					$out  = array();
					for ( $i = 0; $i < $n; $i++ ) {
						$out[] = $keys[ $i % count( $keys ) ];
					}
					return $out;
				};
				$reviews  = static function ( array $attrs ): string {
					return '<div class="sg-demo__full">' . do_blocks( '<!-- wp:pw/reviews ' . wp_json_encode( $attrs ) . ' /-->' ) . '</div>';
				};
				add_filter( 'wp_get_attachment_caption', $caption, 10, 2 );

				pw_sg_row( '4 Opinie (bez „więcej”), różne proporcje, ikony Google i Facebook', 'cztery' );
				echo $reviews( array( 'obrazy' => $ids( 4 ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				pw_sg_row( '9 Opinii, zwinięte', 'zwiniete' );
				echo $reviews( array( 'obrazy' => $ids( 9 ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				// Expanded = what the reader sees after clicking the summary (native `open`).
				$open = new WP_HTML_Tag_Processor( $reviews( array( 'obrazy' => $ids( 9 ) ) ) );
				if ( $open->next_tag( array( 'tag_name' => 'details' ) ) ) {
					$open->set_attribute( 'open', true );
				}
				pw_sg_row( '9 Opinii, rozwinięte (open)', 'rozwiniete' );
				echo $open->get_updated_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				pw_sg_row( '3 widoczne, własny tekst przycisku', 'wlasny-tekst' );
				$custom = array(
					'obrazy'      => $ids( 5 ),
					'widoczne'    => 3,
					'wiecejTekst' => 'Zobacz wszystkie referencje',
				);
				echo $reviews( $custom ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				pw_sg_row( 'Na granacie', 'navy', 'navy' );
				echo $reviews( array( 'obrazy' => $ids( 3 ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				remove_filter( 'wp_get_attachment_caption', $caption, 10 );
			},
		);
		return $groups;
	}
);
