<?php
/**
 * Styleguide group „Karty ofert” (#68): pw/offer-cards grids (3 and 6 cards) with pw/offer-card
 * in every place mode and state.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'offer-cards',
			'title'     => 'Karty ofert',
			'note'      => 'pw/offer-cards: sp-grid--3 (1 kolumna, 2 od 640 px, 3 od 960 px), tylko pw/offer-card. pw/offer-card: biała karta (base, hairline neutral-300, radius.medium; na light shadow.card bez ramki), zdjęcie 4:3 bez zaokrąglenia (custom.ratio.photo, lazy), plakietka sp-badge w rogu zdjęcia (bez zdjęcia – na górze treści), nadtytuł sp-eyebrow, H3 (h-4), linijka miejsca z ikoną map-pin (adres Lokalizacji albo obszar; font-size small, neutral-600), tekst, przycisk sp-btn--secondary na dole karty z aria-describedby → H3. Strona oferty nieopublikowana / usunięta – bez przycisku; Lokalizacja usunięta – bez linijki; pusty tytuł – karta się nie renderuje.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$photo_id = pw_sg_fixture_image( 'photo' );
				$pages    = get_posts(
					array(
						'post_type'   => 'page',
						'post_status' => 'publish',
						'numberposts' => 1,
						'fields'      => 'ids',
						'orderby'     => 'ID',
						'order'       => 'ASC',
					)
				);
				$page_id  = (int) ( $pages[0] ?? 0 );
				$lokalizacje = array(
					array(
						'id'     => 9001,
						'nazwa'  => 'Szkoła Podstawowa nr 1',
						'ulica'  => 'ul. Wolności 1',
						'kod'    => '41-500',
						'miasto' => 'Chorzów',
					),
					array(
						'id'     => 9002,
						'nazwa'  => 'Hala sportowa',
						'ulica'  => 'ul. Mikołowska 12',
						'kod'    => '40-066',
						'miasto' => 'Katowice',
					),
				);

				/**
				 * Serialized pw/offer-card block (photo and the Strona oferty by default).
				 *
				 * @param array<string, mixed> $attrs Attributes over the defaults.
				 */
				$card = static function ( array $attrs ) use ( $photo_id, $page_id ): string {
					return serialize_block(
						array(
							'blockName'    => 'pw/offer-card',
							'attrs'        => $attrs + array(
								'zdjecieId' => $photo_id,
								'stronaId'  => $page_id,
							),
							'innerBlocks'  => array(),
							'innerHTML'    => '',
							'innerContent' => array(),
						)
					);
				};

				/**
				 * Prints pw/offer-cards (through do_blocks()) around the given cards, full row width,
				 * with the styleguide Lokalizacje.
				 *
				 * @param string[] $cards Serialized cards.
				 */
				$grid = static function ( array $cards, string $tlo = '' ) use ( $lokalizacje ): void {
					pw_sg_with_data(
						'lokalizacje',
						$lokalizacje,
						static function () use ( $cards, $tlo ): void {
							$markup = '<!-- wp:pw/offer-cards -->' . implode( '', $cards ) . '<!-- /wp:pw/offer-cards -->';
							if ( '' !== $tlo ) {
								$markup = '<!-- wp:pw/section {"tlo":"' . $tlo . '"} -->' . $markup . '<!-- /wp:pw/section -->';
							}
							echo '<div class="sg-demo__full">' . do_blocks( $markup ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
						}
					);
				};

				$grupowe = array(
					'nadtytul'      => 'Treningi grupowe',
					'plakietka'     => 'Pierwszy trening gratis',
					'miejsce'       => 'lokalizacja',
					'przyciskTekst' => 'Zobacz zajęcia',
				);
				$oferty  = array(
					$card(
						$grupowe + array(
							'tytul'         => 'Samoobrona dla dzieci w Chorzowie',
							'lokalizacjaId' => 9001,
							'tekst'         => 'Stałe grupy wiekowe 4–6, 7–10 i 11–14 lat. Zajęcia dwa razy w tygodniu.',
						)
					),
					$card(
						$grupowe + array(
							'tytul'         => 'Samoobrona dla dzieci w Katowicach',
							'lokalizacjaId' => 9002,
							'tekst'         => 'Te same grupy wiekowe, sala blisko centrum, parking pod budynkiem.',
						)
					),
					$card(
						array(
							'nadtytul'    => 'Treningi indywidualne',
							'tytul'       => 'Trening 1:1',
							'miejsce'     => 'obszar',
							'obszarTekst' => 'Chorzów, Katowice i okolice',
							'tekst'       => 'Zajęcia jeden na jeden lub w parze, w terminie dopasowanym do Ciebie.',
						)
					),
				);
				$wiecej  = array(
					$card(
						array(
							'nadtytul'      => 'Treningi grupowe',
							'tytul'         => 'Samoobrona dla młodzieży',
							'miejsce'       => 'lokalizacja',
							'lokalizacjaId' => 9001,
							'tekst'         => 'Grupa 15–18 lat: techniki uwolnień, asertywność, bezpieczna droga do domu.',
						)
					),
					$card(
						array(
							'nadtytul'      => 'Treningi grupowe',
							'tytul'         => 'Samoobrona dla dorosłych',
							'miejsce'       => 'lokalizacja',
							'lokalizacjaId' => 9002,
							'tekst'         => 'Wieczorne zajęcia dla początkujących, bez wymagań kondycyjnych.',
						)
					),
					$card(
						array(
							'nadtytul'    => 'Dla firm i instytucji',
							'tytul'       => 'Warsztaty dla szkół i firm',
							'miejsce'     => 'obszar',
							'obszarTekst' => 'Chorzów, Katowice i okolice',
							'tekst'       => 'Warsztaty bezpieczeństwa na miejscu u Was: dla uczniów, nauczycieli i pracowników.',
						)
					),
				);

				pw_sg_row( 'Siatka 3 kart: adres Lokalizacji z plakietką, obszar bez plakietki', 'siatka-3' );
				$grid( $oferty );
				pw_sg_row_end();

				pw_sg_row( 'Siatka 6 kart (strona główna, Trener, 404)', 'siatka-6' );
				$grid( array_merge( $oferty, $wiecej ) );
				pw_sg_row_end();

				pw_sg_row( 'Bez miejsca, bez nadtytułu i plakietki; bez zdjęcia z plakietką; bez zdjęcia i tekstu', 'stany' );
				$grid(
					array(
						$card(
							array(
								'tytul'   => 'Bez miejsca',
								'miejsce' => 'brak',
								'tekst'   => 'Karta bez linijki miejsca i bez nadtytułu.',
							)
						),
						$card(
							array(
								'zdjecieId'   => 0,
								'nadtytul'    => 'Treningi grupowe',
								'plakietka'   => 'Pierwszy trening gratis',
								'tytul'       => 'Bez zdjęcia',
								'miejsce'     => 'obszar',
								'obszarTekst' => 'Chorzów, Katowice i okolice',
								'tekst'       => 'Plakietka otwiera treść karty, gdy nie ma zdjęcia.',
							)
						),
						$card(
							array(
								'zdjecieId' => 0,
								'tytul'     => 'Sam tytuł i przycisk',
							)
						),
					)
				);
				pw_sg_row_end();

				pw_sg_row( 'Martwa strona (bez przycisku) i usunięta Lokalizacja (bez linijki)', 'martwe' );
				$grid(
					array(
						$card(
							array(
								'nadtytul'    => 'Treningi indywidualne',
								'tytul'       => 'Strona oferty usunięta',
								'stronaId'    => 999999,
								'miejsce'     => 'obszar',
								'obszarTekst' => 'Chorzów, Katowice i okolice',
								'tekst'       => 'Karta renderuje się bez przycisku, żeby nie było martwego linku.',
							)
						),
						$card(
							array(
								'nadtytul'      => 'Treningi grupowe',
								'tytul'         => 'Lokalizacja usunięta',
								'miejsce'       => 'lokalizacja',
								'lokalizacjaId' => 9999,
								'tekst'         => 'Linijka miejsca jest ukryta.',
							)
						),
					)
				);
				pw_sg_row_end();

				pw_sg_row( 'Na jasnym tle sekcji (cień zamiast ramki)', 'light' );
				$grid( $oferty, 'light' );
				pw_sg_row_end();
			},
		);
		return $groups;
	}
);
