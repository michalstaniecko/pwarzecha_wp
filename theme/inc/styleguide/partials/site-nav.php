<?php
/**
 * Styleguide group „Menu główne” (#78): pw/site-nav in the header bar, desktop and mobile.
 *
 * Menus are fixture `wp_navigation` posts (pw_sg_fixture_post()); open states are the `open`
 * attribute set on the rendered <details>. The current page is this styleguide URL (`/?pw_styleguide=1`).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'site-nav',
			'title'     => 'Menu główne',
			'note'      => 'Tokeny: primary, primary-light, accent, border-accent (linia bieżącej pozycji), shadow-raised (dropdown), size-target (48 px). Desktop od kontenera 1240 px: grupy <details>, przycisk „Kontakt”; poniżej telefon i hamburger z panelem. Wiersze mobilne mają kontener 375 px. Wyjątki: odstępy 2 / 10 px z DS jako calc() tokenów.',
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
				$menu  = static fn( string $key, string $current_label ): int => pw_sg_fixture_post(
					'wp_navigation',
					'site-nav-' . $key,
					'Menu główne (styleguide, ' . $key . ')',
					$group( 'Treningi grupowe', $link( 'Chorzów', 'Chorzów' === $current_label ? $here : home_url( '/chorzow/' ) ) . $link( 'Katowice', home_url( '/katowice/' ) ) )
					. $group( 'Treningi indywidualne', $link( 'Dla dorosłych', home_url( '/dla-doroslych/' ) ) . $link( 'Dla dzieci', home_url( '/dla-dzieci/' ) ) )
					. $group( 'Dla firm i instytucji', $link( 'Przedszkola', home_url( '/przedszkola/' ) ) . $link( 'Szkoły i instytucje', home_url( '/szkoly/' ) ) )
					. $link( 'Trener', home_url( '/trener/' ) )
					. $link( 'Cennik', 'Cennik' === $current_label ? $here : home_url( '/cennik/' ) )
					. $link( 'Grafik', home_url( '/grafik/' ) )
				);
				$kontakt = pw_sg_fixture_post( 'page', 'kontakt', 'Kontakt (styleguide)', '' );
				$nav     = static fn( int $menu_ref ): string => do_blocks(
					'<!-- wp:pw/site-nav ' . wp_json_encode(
						array_filter(
							array(
								'menuRef'         => $menu_ref,
								'kontaktStronaId' => $kontakt,
							)
						)
					) . ' /-->'
				);
				// Fixture state: `open` on the first <details> with each class, in document order.
				$open = static function ( string $html, string ...$classes ): string {
					$tags = new WP_HTML_Tag_Processor( $html );
					foreach ( $classes as $class_name ) {
						if ( $tags->next_tag(
							array(
								'tag_name'   => 'details',
								'class_name' => $class_name,
							)
						) ) {
							$tags->set_attribute( 'open', true );
						}
					}
					return $tags->get_updated_html();
				};
				$header = static function ( string $html, string $frame = '' ): void {
					printf(
						'<div class="sg-demo__full sg-header %s"><div class="sp-header"><div class="sp-header__bar sp-container sp-container--gutter">%s</div></div></div>',
						esc_attr( $frame ),
						$html // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
					);
				};

				$plain = $menu( 'plain', '' );
				$data  = array(
					'telefon' => '+48 600 000 000',
					'email'   => 'kontakt@example.com',
				);
				pw_sg_with_data(
					'kontakt',
					$data,
					static function () use ( $nav, $menu, $open, $header, $plain ): void {
						$rows  = array(
							array( 'Desktop – zamknięte', 'desktop', $nav( $plain ), '' ),
							array( 'Desktop – grupa otwarta', 'grupa-otwarta', $open( $nav( $plain ), 'sp-nav__group' ), 'sg-header--dropdown' ),
							array( 'Pozycja bieżąca (Cennik)', 'pozycja-biezaca', $nav( $menu( 'current-link', 'Cennik' ) ), '' ),
							array( 'Grupa bieżąca (Treningi grupowe → Chorzów)', 'grupa-biezaca', $nav( $menu( 'current-group', 'Chorzów' ) ), '' ),
							array( 'Bez menu: tylko przyciski', 'bez-menu', $nav( 0 ), '' ),
							array( 'Mobile – zamknięte', 'mobile', $nav( $plain ), 'sg-header--narrow' ),
							array( 'Mobile – panel otwarty, grupa rozwinięta', 'panel-otwarty', $open( $nav( $menu( 'current-group', 'Chorzów' ) ), 'sp-menu', 'sp-menu__group' ), 'sg-header--narrow sg-header--panel' ),
						);
						foreach ( $rows as list( $label, $state, $html, $frame ) ) {
							pw_sg_row( $label, $state );
							$header( $html, $frame );
							pw_sg_row_end();
						}
					}
				);

				pw_sg_with_data(
					'kontakt',
					null,
					static function () use ( $nav, $plain, $header ): void {
						pw_sg_row( 'Mobile bez telefonu i e-maila (puste Dane strony)', 'mobile-bez-danych' );
						$header( $nav( $plain ), 'sg-header--narrow' );
						pw_sg_row_end();
					}
				);
			},
		);
		return $groups;
	}
);
