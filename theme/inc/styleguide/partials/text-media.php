<?php
/**
 * Styleguide group „Tekst ze zdjęciem” (#58): pw/text-media – photo right / left 4:3, no photo,
 * 1:1 with a link (Trener), with CheckList (#59), with the age badge, with Social (#74), on navy.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'text-media',
			'title'     => 'Tekst ze zdjęciem',
			'note'      => 'pw/text-media: sp-split (1 kolumna, od 900 px 7fr/5fr, --media-left 5fr/7fr), gap spacing 60/70, tekst w sp-prose, zdjęcie pw_photo() lazy 4:3 albo 1:1 (sp-photo--square), sp-link w sp-split__action (spacing 50). Bez zdjęcia albo media = brak – sp-split--text w content-size. Kolejność w DOM: tekst, zdjęcie (na telefonie tekst pierwszy). Z CheckList (#59) obok zdjęcia kolumny listy zawsze jedna pod drugą; bez zdjęcia – dwie od 720 px.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$photo_id  = pw_sg_fixture_image( 'photo' );
				$square_id = pw_sg_fixture_image( 'square' );
				$link_page = get_posts(
					array(
						'post_type'   => 'page',
						'post_status' => 'publish',
						'numberposts' => 1,
						'fields'      => 'ids',
						'orderby'     => 'ID',
						'order'       => 'ASC',
					)
				);

				/**
				 * Prints pw/text-media (through do_blocks()) with a Sekcja heading and the given inner blocks.
				 *
				 * @param array<string, mixed> $attrs Block attributes.
				 * @param string               $id    naglowekId of the heading (unique on the page).
				 * @param string               $title H2 text.
				 * @param string               $inner Serialized inner blocks after the heading.
				 */
				$block = static function ( array $attrs, string $id, string $title, string $inner ): void {
					$heading = '<!-- wp:pw/section-heading ' . wp_json_encode(
						array(
							'tytul'      => $title,
							'naglowekId' => $id,
						)
					) . ' /-->';
					$markup  = '<!-- wp:pw/text-media ' . wp_json_encode( $attrs ) . ' -->' . $heading . $inner . '<!-- /wp:pw/text-media -->';
					echo '<div class="sg-demo__full">' . do_blocks( $markup ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				};

				$paragraphs = static fn( string ...$texts ): string => implode(
					'',
					array_map( static fn( string $t ): string => '<!-- wp:paragraph --><p>' . esc_html( $t ) . '</p><!-- /wp:paragraph -->', $texts )
				);

				$intro = $paragraphs(
					'Na zajęciach uczysz się, jak rozpoznać zagrożenie, zachować spokój i bezpiecznie wyjść z trudnej sytuacji. Ćwiczymy w parach, w kontrolowanych warunkach, z rozgrzewką i asekuracją.',
					'Nie potrzebujesz doświadczenia ani kondycji – zaczynasz od podstaw, a trener dopasowuje tempo do grupy.'
				);

				$list      = static fn( string $kind, array $items ): string => '<!-- wp:list {"className":"is-style-check-' . $kind . '"} --><ul class="wp-block-list is-style-check-' . $kind . '">'
					. implode( '', array_map( static fn( string $i ): string => '<!-- wp:list-item --><li>' . esc_html( $i ) . '</li><!-- /wp:list-item -->', $items ) )
					. '</ul><!-- /wp:list -->';
				$h3        = static fn( string $text ): string => '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html( $text ) . '</h3><!-- /wp:heading -->';
				$checklist = '<!-- wp:pw/checklist-pair -->'
					. $h3( 'Czego unikamy' ) . $list( 'no', array( 'Sparingów bez przygotowania', 'Ćwiczeń „na siłę”' ) )
					. $h3( 'Co robimy' ) . $list( 'yes', array( 'Zaczynamy od techniki', 'Pracujemy w dobranych parach' ) )
					. '<!-- /wp:pw/checklist-pair -->';

				pw_sg_row( 'Zdjęcie po prawej, 4:3', 'prawo' );
				$block( array( 'zdjecieId' => $photo_id ), 'pw-h-sg5801', 'Samoobrona dla dorosłych', $intro );
				pw_sg_row_end();

				pw_sg_row( 'Zdjęcie po lewej, 4:3, z listą i H3', 'lewo' );
				$block(
					array(
						'media'     => 'lewo',
						'zdjecieId' => $photo_id,
					),
					'pw-h-sg5802',
					'Program zajęć',
					'<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Pierwszy miesiąc</h3><!-- /wp:heading -->'
						. $paragraphs( 'Zaczynamy od postawy, poruszania się i uwalniania z chwytów.' )
						. '<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>uwolnienia z chwytów za nadgarstek i ubranie</li><!-- /wp:list-item --><!-- wp:list-item --><li>bezpieczne padanie</li><!-- /wp:list-item --><!-- wp:list-item --><li>praca z dystansem i głosem</li><!-- /wp:list-item --></ul><!-- /wp:list -->'
				);
				pw_sg_row_end();

				pw_sg_row( 'Bez zdjęcia (sp-split--text, szerokość do czytania)', 'brak' );
				$block(
					array( 'media' => 'brak' ),
					'pw-h-sg5803',
					'Jak liczymy cenę',
					$paragraphs(
						'Karnet obejmuje wszystkie zajęcia Twojej grupy w danym miesiącu. Nieobecności nie przechodzą na kolejny miesiąc, ale możesz odrobić zajęcia w innej grupie.',
						'Pierwszy trening jest zawsze bezpłatny.'
					)
				);
				pw_sg_row_end();

				pw_sg_row( 'Trener: zdjęcie 1:1 z linkiem „Więcej o trenerze”', 'trener' );
				$block(
					array(
						'zdjecieId'    => $square_id,
						'proporcja'    => '1:1',
						'linkTekst'    => 'Więcej o trenerze',
						'linkStronaId' => (int) ( $link_page[0] ?? 0 ),
					),
					'pw-h-sg5804',
					'Trener',
					$paragraphs( 'Instruktor samoobrony z kilkunastoletnim doświadczeniem w pracy z dziećmi, młodzieżą i dorosłymi. Prowadzi zajęcia w Chorzowie i Katowicach.' )
				);
				pw_sg_row_end();

				pw_sg_row( 'Z CheckList ❌/✅ (pw/checklist-pair, #59)', 'checklist' );
				$block(
					array( 'zdjecieId' => $photo_id ),
					'pw-h-sg5805',
					'Czego uczymy, a czego nie',
					$paragraphs( 'Uczymy reagowania, nie walki dla sportu.' ) . $checklist
				);
				pw_sg_row_end();

				pw_sg_row( 'Bez zdjęcia z CheckList (dwie kolumny)', 'checklist-brak' );
				$block( array( 'media' => 'brak' ), 'pw-h-sg5808', 'Nasze zasady', $checklist );
				pw_sg_row_end();

				pw_sg_row( 'Z plakietką wieku (akapit, styl „Plakietka”)', 'plakietka' );
				$block(
					array(
						'media'     => 'lewo',
						'zdjecieId' => $photo_id,
					),
					'pw-h-sg5806',
					'Zajęcia dla dzieci',
					'<!-- wp:paragraph {"className":"is-style-badge-quiet"} --><p class="is-style-badge-quiet">7–12 lat</p><!-- /wp:paragraph -->'
						. $paragraphs( 'Zabawa ruchowa, koordynacja i zasady bezpiecznego zachowania w szkole i na podwórku.' )
				);
				pw_sg_row_end();

				pw_sg_with_data(
					'kontakt',
					array(
						'facebook'  => 'https://www.facebook.com/example',
						'instagram' => 'https://www.instagram.com/example',
						'youtube'   => 'https://www.youtube.com/@example',
					),
					static function () use ( $block, $paragraphs ): void {
						pw_sg_row( 'Bez zdjęcia z Social (pw/social, #74; Kontakt)', 'social' );
						$block(
							array( 'media' => 'brak' ),
							'pw-h-sg5809',
							'Znajdziesz nas też tutaj',
							$paragraphs( 'Zdjęcia z treningów i krótkie filmy z ćwiczeń publikujemy w mediach społecznościowych.' ) . '<!-- wp:pw/social /-->'
						);
						pw_sg_row_end();
					}
				);

				pw_sg_row( 'Na granacie', 'navy', 'navy' );
				$block(
					array(
						'zdjecieId'    => $square_id,
						'proporcja'    => '1:1',
						'linkTekst'    => 'Więcej o trenerze',
						'linkStronaId' => (int) ( $link_page[0] ?? 0 ),
					),
					'pw-h-sg5807',
					'Trener na granacie',
					$intro
				);
				pw_sg_row_end();

				pw_sg_with_data(
					'kontakt',
					array(
						'nazwaFirmy'      => 'Szkoła Samoobrony Piotr Warzecha',
						'nip'             => '1234567890',
						'adresRejestrowy' => "ul. Przykładowa 1\n41-500 Chorzów",
						'email'           => 'kontakt@pwarzecha.pl',
						'telefon'         => '+48 600 100 200',
					),
					static function () use ( $block ): void {
						pw_sg_row( 'Kontakt: bez zdjęcia z danymi firmy (pw/company-data, #75)', 'company-data' );
						$block( array( 'media' => 'brak' ), 'pw-h-sg5875', 'Dane firmy', '<!-- wp:pw/company-data /-->' );
						pw_sg_row_end();
					}
				);
			},
		);
		return $groups;
	}
);
