<?php
/**
 * Styleguide group „Kafelki” (#60): pw/tiles grids (3 and 4 columns) with pw/photo-tile.
 * #61 (pw/icon-tile) adds its own tile closure and rows at the end of `render`; $grid() takes any
 * serialized tiles.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'tiles',
			'title'     => 'Kafelki',
			'note'      => 'pw/tiles: sp-grid--3 (1 kolumna, 2 od 640 px, 3 od 960 px) i sp-grid--4 (1, 2×2 od 640 px, 4 od 1100 px), jeden rodzaj kafelka na siatkę. pw/photo-tile: zdjęcie 4:3 (custom.ratio.photo, radius.medium, lazy), akcent nad H3 (custom.size.rule × custom.border.accent, accent), tekst do 160 znaków. Bez zdjęcia – sam tytuł i tekst; pusty tytuł – kafelek się nie renderuje. pw/icon-tile: karta (radius.medium, --sp-card, hairline --sp-line; na light shadow.card bez ramki), ikona w polu custom.size.icon-box (--sp-icon-bg, --sp-icon), akcje sp-link (font-size small) jedna pod drugą na dole kafelka; telefon i e-mail tylko z Danych strony, puste – akcja pominięta; długi e-mail zawija się.',
			'order'     => 100,
			'viewports' => array( 375, 768 ),
			'render'    => static function (): void {
				$photo_id = pw_sg_fixture_image( 'photo' );

				/**
				 * Prints a pw/tiles block (through do_blocks()) around the given tiles, full row width.
				 *
				 * @param string   $kolumny `3` | `4`.
				 * @param string[] $tiles   Serialized inner blocks.
				 */
				$grid = static function ( string $kolumny, array $tiles, string $tlo = '' ): void {
					$markup = '<!-- wp:pw/tiles {"kolumny":"' . $kolumny . '"} -->' . implode( '', $tiles ) . '<!-- /wp:pw/tiles -->';
					if ( '' !== $tlo ) {
						$markup = '<!-- wp:pw/section {"tlo":"' . $tlo . '"} -->' . $markup . '<!-- /wp:pw/section -->';
					}
					echo '<div class="sg-demo__full">' . do_blocks( $markup ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				};

				/**
				 * Serialized pw/photo-tile block.
				 *
				 * @param string $tytul     Title.
				 * @param string $tekst     Text.
				 * @param int    $zdjecie_id Attachment ID, 0 = no photo.
				 */
				$photo_tile = static function ( string $tytul, string $tekst, int $zdjecie_id ): string {
					return serialize_block(
						array(
							'blockName'    => 'pw/photo-tile',
							'attrs'        => array(
								'zdjecieId' => $zdjecie_id,
								'tytul'     => $tytul,
								'tekst'     => $tekst,
							),
							'innerBlocks'  => array(),
							'innerHTML'    => '',
							'innerContent' => array(),
						)
					);
				};

				$zalety = array(
					array( 'Bezpieczeństwo', 'Ćwiczymy w kontrolowanych warunkach, z rozgrzewką i asekuracją partnera.' ),
					array( 'Pewność siebie', 'Uczysz się reagować spokojnie, zanim sytuacja zrobi się groźna.' ),
					array( 'Kondycja', 'Trening angażuje całe ciało i poprawia wytrzymałość bez siłowni.' ),
					array( 'Dla każdego', 'Nie potrzebujesz doświadczenia ani formy – zaczynasz od podstaw.' ),
					array( 'Praktyka', 'Techniki sprawdzone w realnych sytuacjach, bez pokazowych akrobacji.' ),
					array( 'Grupa', 'Ćwiczysz z ludźmi o podobnym celu, w życzliwej atmosferze.' ),
				);
				$tiles = array_map( static fn( array $z ): string => $photo_tile( $z[0], $z[1], $photo_id ), $zalety );

				pw_sg_row( 'Kafelki ze zdjęciem ×6, sp-grid--3 (jasne tło)', 'photo-3' );
				$grid( '3', $tiles );
				pw_sg_row_end();

				pw_sg_row( 'Kafelek bez zdjęcia (i bez tekstu) obok pełnego', 'bez-zdjecia' );
				$grid(
					'3',
					array(
						$photo_tile( 'Bez zdjęcia', 'Kafelek bez obrazu: sam akcent, tytuł i tekst.', 0 ),
						$photo_tile( 'Sam tytuł', '', 0 ),
						$tiles[0],
					)
				);
				pw_sg_row_end();

				pw_sg_row( 'sp-grid--4, cztery kafelki', 'photo-4' );
				$grid( '4', array_slice( $tiles, 0, 4 ) );
				pw_sg_row_end();

				pw_sg_row( 'Na jasnej Sekcji (pw/section light), sp-grid--3', 'photo-light' );
				$grid( '3', array_slice( $tiles, 0, 3 ), 'light' );
				pw_sg_row_end();

				pw_sg_row( 'Na granacie, sp-grid--3', 'navy', 'navy' );
				$grid( '3', array_slice( $tiles, 0, 3 ) );
				pw_sg_row_end();

				/**
				 * Serialized pw/icon-tile block (#61).
				 *
				 * @param string                            $ikona Icon name.
				 * @param string                            $tytul Title.
				 * @param string                            $tekst Text.
				 * @param array<int, array<string, string>> $akcje Actions.
				 */
				$icon_tile = static function ( string $ikona, string $tytul, string $tekst, array $akcje = array() ): string {
					return serialize_block(
						array(
							'blockName'    => 'pw/icon-tile',
							'attrs'        => array(
								'ikona' => $ikona,
								'tytul' => $tytul,
								'tekst' => $tekst,
								'akcje' => $akcje,
							),
							'innerBlocks'  => array(),
							'innerHTML'    => '',
							'innerContent' => array(),
						)
					);
				};

				$kontakt = array(
					'telefon' => '+48 600 100 200',
					'email'   => 'kontakt@pwarzecha.pl',
				);
				$zapis   = $icon_tile(
					'phone',
					'Jak się zapisać?',
					'Zadzwoń albo napisz – odpowiemy i zaproponujemy termin.',
					array( array( 'typ' => 'telefon' ), array( 'typ' => 'email' ) )
				);
				$info    = array(
					$icon_tile( 'gift', 'Pierwszy trening', 'Pierwsze zajęcia są bezpłatne i do niczego nie zobowiązują.' ),
					$icon_tile(
						'file-text',
						'Regulamin',
						'Zasady zajęć, płatności i odwoływania treningów.',
						array(
							array(
								'typ'   => 'link',
								'tekst' => 'Przeczytaj regulamin',
								'url'   => home_url( '/regulamin/' ),
							),
						)
					),
					$zapis,
				);

				pw_sg_with_data(
					'kontakt',
					$kontakt,
					static function () use ( $grid, $info, $icon_tile, $zapis ): void {
						pw_sg_row( 'Kafelki z ikoną: bez akcji, 1 link, 2 akcje (telefon + e-mail), sp-grid--3', 'icon-3' );
						$grid( '3', $info );
						pw_sg_row_end();

						pw_sg_row( 'sp-grid--4, kafelki z ikoną', 'icon-4' );
						$grid(
							'4',
							array(
								$info[0],
								$icon_tile( 'shield-check', 'Bezpieczeństwo', 'Ćwiczymy z asekuracją i pod okiem trenera.' ),
								$icon_tile( 'backpack', 'Co zabrać', 'Wygodny strój sportowy, wodę i ręcznik.' ),
								$zapis,
							)
						);
						pw_sg_row_end();

						pw_sg_row( 'Na jasnej Sekcji (pw/section light): cień, bez ramki', 'icon-light' );
						$grid( '3', $info, 'light' );
						pw_sg_row_end();

						pw_sg_row( 'Kafelki z ikoną na granacie', 'icon-navy', 'navy' );
						$grid( '3', $info );
						pw_sg_row_end();
					}
				);

				pw_sg_with_data(
					'kontakt',
					array(
						'telefon' => '',
						'email'   => '',
					),
					static function () use ( $grid, $info, $zapis ): void {
						pw_sg_row( 'Puste dane kontaktowe: akcje telefon i e-mail pominięte', 'icon-puste' );
						$grid( '3', array( $zapis, $info[0] ) );
						pw_sg_row_end();
					}
				);

				pw_sg_with_data(
					'kontakt',
					array(
						'telefon' => '+48 600 100 200',
						'email'   => 'zapisy.na.zajecia.samoobrony@pwarzecha-szkolenia.pl',
					),
					static function () use ( $grid, $zapis ): void {
						pw_sg_row( 'Długi e-mail (zawija się, zobacz zrzut 375 px)', 'icon-dlugi-email' );
						$grid( '3', array( $zapis ) );
						pw_sg_row_end();
					}
				);
			},
		);
		return $groups;
	}
);
