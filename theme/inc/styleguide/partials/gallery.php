<?php
/**
 * Styleguide group „Galeria” (#65): core/gallery with the theme look in a Sekcja and in sp-prose.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'gallery',
			'title'     => 'Galeria',
			'note'      => 'core/gallery + .sp-gallery (bez własnego bloku). Tokeny: custom.ratio.photo (4:3, object-fit cover), spacing 30 / 40 od 760 px, custom.radius.small. Wyjątek od sp-grid: 2 kolumny, 3 od kontenera 760 px – niezależnie od zapisanych kolumn, przycięcia i proporcji. Bez lightboxa i linków. Podpisy ukryte w Sekcji, pod zdjęciem w sp-prose.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$ratios = array( 'photo', 'wide', 'square' );

				/**
				 * Serialized core/gallery with `$count` fixture photos (all three source ratios).
				 *
				 * @param int                  $count    Number of photos.
				 * @param array<string, mixed> $attrs    Gallery attributes.
				 * @param bool                 $captions Whether every photo has a caption.
				 */
				$gallery = static function ( int $count, array $attrs = array(), bool $captions = false ) use ( $ratios ): string {
					$images = '';
					for ( $i = 0; $i < $count; $i++ ) {
						$id   = pw_sg_fixture_image( $ratios[ $i % 3 ] );
						$alt  = sprintf( 'Trening Krav Maga, zdjęcie %d', $i + 1 );
						$cap  = $captions ? '<figcaption class="wp-element-caption">' . esc_html( sprintf( 'Podpis zdjęcia %d', $i + 1 ) ) . '</figcaption>' : '';
						$img  = '<img src="' . esc_url( (string) wp_get_attachment_image_url( $id, 'large' ) ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '"/>';
						$json = wp_json_encode(
							array(
								'id'              => $id,
								'sizeSlug'        => 'large',
								'linkDestination' => 'none',
							)
						);

						$images .= '<!-- wp:image ' . $json . ' --><figure class="wp-block-image size-large">' . $img . $cap . '</figure><!-- /wp:image -->';
					}
					$class = pw_classes(
						array(
							'wp-block-gallery has-nested-images',
							'columns-' . ( $attrs['columns'] ?? 'default' ),
							'is-cropped' => $attrs['imageCrop'] ?? true,
						)
					);
					return '<!-- wp:gallery ' . wp_json_encode( $attrs + array( 'linkTo' => 'none' ) ) . ' -->'
						. '<figure class="' . esc_attr( $class ) . '">' . $images . '</figure>'
						. '<!-- /wp:gallery -->';
				};

				/**
				 * Gallery inside a pw/section with a heading.
				 *
				 * @param string $title Heading text.
				 * @param string $inner Serialized gallery.
				 */
				$section = static function ( string $title, string $inner ): string {
					return serialize_block(
						array(
							'blockName'    => 'pw/section',
							'attrs'        => array( 'tlo' => 'light' ),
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
								) . $inner,
							),
						)
					);
				};

				$prose = '<!-- wp:group {"className":"sp-prose"} --><div class="wp-block-group sp-prose">'
					. '<!-- wp:paragraph --><p>Galeria w treści Aktualności: podpisy pod zdjęciami.</p><!-- /wp:paragraph -->'
					. $gallery( 3, array(), true )
					. '</div><!-- /wp:group -->';

				$rows = array(
					'sekcja'      => array( '6 zdjęć w Sekcji (podpisy ukryte)', $section( 'Zobacz nasze treningi', $gallery( 6, array(), true ) ) ),
					'nieparzyste' => array(
						'5 zdjęć: ostatni rząd do lewej; zapisane 5 kolumn i bez przycięcia – bez wpływu',
						$section(
							'Galeria z nieparzystą liczbą zdjęć',
							$gallery(
								5,
								array(
									'columns'   => 5,
									'imageCrop' => false,
								)
							)
						),
					),
					'prose'       => array( 'W sp-prose, z podpisami', $prose ),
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
