<?php
/**
 * Styleguide group „Aktualności (pw/news-grid, pw/news-card)” (#73): grid „najnowsze” and
 * „inne”, cards with and without a photo, with a manual excerpt, a long title, below the minimum.
 * Posts are in-memory WP_Post objects (filter `pw/data/aktualnosci`), nothing is stored.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'news',
			'title'     => 'Aktualności (pw/news-grid, pw/news-card)',
			'note'      => 'Jedna karta (pw_news_card()) w siatce, w core/post-template i pod wpisem. Zdjęcie 16:9 z wyróżniającego (lazy, srcset), bez niego zdjęcie domyślne z motywu (#87, alt="", tymczasowe [ZL]). Lead z zajawki albo pierwszych słów treści, CSS obcina do 3 linii. „Czytaj dalej” z ukrytym tytułem. Za mało wpisów niż minimum → nic. Tokeny: ratio-wide, meta, h-4 (wygląd DS sp-h4 na H3), spacing 20/30/50/60, sp-muted, sp-icon. Wyjątki: ikona daty 16 px jak w DS.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$posts  = array();
				$photos = array();
				$post   = static function ( int $id, string $title, string $date, string $excerpt = '' ): WP_Post {
					return new WP_Post(
						(object) array(
							'ID'           => $id,
							'post_type'    => 'post',
							'post_status'  => 'publish',
							'post_name'    => 'aktualnosc-' . $id,
							'post_title'   => $title,
							'post_date'    => $date . ' 10:00:00',
							'post_excerpt' => $excerpt,
							'post_content' => '<!-- wp:paragraph --><p>Od poniedziałku ruszają zapisy do nowej grupy dla dzieci w wieku 6–9 lat. Zajęcia odbywają się dwa razy w tygodniu, a pierwszy trening jest bezpłatny. Zabierz wygodny strój, wodę i dobry humor – resztą zajmie się Trener. Liczba miejsc jest ograniczona, dlatego warto zapisać się wcześniej.</p><!-- /wp:paragraph -->',
							'filter'       => 'raw',
						)
					);
				};

				$posts['nowa']    = $post( 990001, 'Nowa grupa w Chorzowie', '2026-11-20' );
				$posts['zajawka'] = $post( 990002, 'Zawody w Katowicach', '2026-11-12', 'Krótka zajawka wpisana ręcznie w polu „Zajawka”.' );
				$posts['dlugi']   = $post( 990003, 'Podsumowanie sezonu: wyjazd na obóz, nowe pasy, medale z mistrzostw województwa i plany na kolejny rok treningów', '2026-10-30' );
				$posts['bez']     = $post( 990004, 'Zmiana godzin treningów w grudniu', '2026-10-15' );

				$photos[990001] = pw_sg_photo( 'wide' );
				$photos[990002] = pw_sg_photo( 'wide' );
				$photos[990003] = pw_sg_photo( 'wide' );
				$thumbnail      = static fn( string $html, int $id ): string => $photos[ $id ] ?? $html;
				$list_url       = static fn(): string => home_url( '/aktualnosci/' );
				add_filter( 'pw/news/thumbnail', $thumbnail, 10, 2 );
				add_filter( 'pw/news/list_url', $list_url );
				wp_enqueue_style( 'pw-news-card-style' );

				$grid = static function ( array $items, array $attrs = array() ): void {
					pw_sg_with_data(
						'aktualnosci',
						$items,
						static function () use ( $attrs ): void {
							echo '<div class="sg-demo__full">' . do_blocks( '<!-- wp:pw/news-grid ' . wp_json_encode( (object) $attrs ) . ' /-->' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
						}
					);
				};
				$card = static function ( WP_Post $item ): void {
					echo '<div class="sg-demo__full"><div class="sp-grid sp-grid--3">' . pw_news_card( $item ) . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*().
				};

				pw_sg_row( 'Siatka „najnowsze” (3 karty, przycisk „Wszystkie Aktualności”)', 'najnowsze' );
				$grid( array( $posts['nowa'], $posts['zajawka'], $posts['bez'] ) );
				pw_sg_row_end();

				pw_sg_row( 'Siatka „inne” pod wpisem (link „Wszystkie Aktualności →”)', 'inne' );
				$grid( array( $posts['zajawka'], $posts['dlugi'], $posts['bez'] ), array( 'tryb' => 'inne' ) );
				pw_sg_row_end();

				pw_sg_row( 'Karta ze zdjęciem, lead z treści', 'ze-zdjeciem' );
				$card( $posts['nowa'] );
				pw_sg_row_end();

				pw_sg_row( 'Karta bez zdjęcia wyróżniającego – zdjęcie domyślne', 'bez-zdjecia' );
				$card( $posts['bez'] );
				pw_sg_row_end();

				pw_sg_row( 'Karta z zajawką', 'z-zajawka' );
				$card( $posts['zajawka'] );
				pw_sg_row_end();

				pw_sg_row( 'Karta z długim tytułem', 'dlugi-tytul' );
				$card( $posts['dlugi'] );
				pw_sg_row_end();

				pw_sg_row( 'Poniżej minimum (1 wpis, minimum 2) – blok się nie renderuje', 'ponizej-minimum' );
				$grid( array( $posts['nowa'] ) );
				pw_sg_row_end();

				remove_filter( 'pw/news/thumbnail', $thumbnail, 10 );
				remove_filter( 'pw/news/list_url', $list_url );
			},
		);
		return $groups;
	}
);
