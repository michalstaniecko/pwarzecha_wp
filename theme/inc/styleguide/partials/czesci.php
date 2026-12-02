<?php
/**
 * Styleguide group „Części szablonu” (#85): the header, breadcrumbs and footer parts exactly as
 * the templates include them (`core/template-part` → `theme/parts/*.html`), so the part markup,
 * the footer grid and the legal bar are covered by axe and screenshots (epic #34: no full-page
 * template screenshots).
 *
 * Menus come by slug from the seed (`wp pw seed`: menu-glowne, stopka-oferta, stopka-na-skroty),
 * as on the site. Fixed for the group: Dane strony, Lokalizacje, the breadcrumb trail, site name
 * and description, the privacy policy URL and the copyright year (the screenshot must not change
 * on New Year's Day).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'czesci',
			'title'     => 'Części szablonu',
			'note'      => 'Nagłówek (pw/topbar + przyklejony pasek .sp-header z pw/logo i pw/site-nav), okruszki (pw/breadcrumbs), stopka (siatka .sp-footer__grid: marka, Oferta, Na skróty, Zapisy i kontakt, Lokalizacje; pasek prawny: © z Block Binding pw/kontakt → copyright, „Polityka prywatności” z pw/strona, pw/cookie-settings). Tokeny: primary / primary-dark, accent, neutral-300, spacing-40…70, border-hairline, size-target-compact, width-column („o nas”). Siatka: 2 kolumny, od 720 px 3, od 1100 px 5. Menu z seeda (po slugu). Bez opublikowanej polityki prywatności nie ma linku, bez CookieYes – przycisku cookies.',
			'order'     => 100,
			'viewports' => array( 375, 768 ),
			'render'    => static function (): void {
				$name      = static fn() => 'Przemek';
				$desc      = static fn() => 'Samoobrona · Chorzów · Katowice';
				$privacy   = static fn() => home_url( '/polityka-prywatnosci/' );
				$copyright = static fn( $value, string $source, array $args ) => 'pw/kontakt' === $source && 'copyright' === ( $args['key'] ?? '' ) ? '© 2026 [...]' : $value;
				add_filter( 'pre_option_blogname', $name );
				add_filter( 'pre_option_blogdescription', $desc );
				add_filter( 'privacy_policy_url', $privacy );
				add_filter( 'block_bindings_source_value', $copyright, 10, 3 );

				$kontakt = array(
					'telefon'     => '+48 600 000 000',
					'email'       => 'kontakt@example.com',
					'messenger'   => 'https://m.me/example',
					'facebook'    => 'https://www.facebook.com/example',
					'instagram'   => 'https://www.instagram.com/example',
					'topbarTekst' => 'Pierwszy trening bezpłatny',
					'nazwaFirmy'  => '[...]',
				);
				$places  = array(
					array(
						'nazwa'           => 'Sala Chorzów',
						'miasto'          => 'Chorzów',
						'ulica'           => 'ul. Wolności 1',
						'kod'             => '41-500',
						'stronaOfertyUrl' => home_url( '/chorzow/' ),
					),
					array(
						'nazwa'           => 'Sala Katowice',
						'miasto'          => 'Katowice',
						'ulica'           => 'ul. Mickiewicza 5',
						'kod'             => '40-001',
						'stronaOfertyUrl' => '',
					),
				);
				$trail   = array(
					array(
						'url'  => home_url( '/' ),
						'text' => 'Strona główna',
					),
					array( 'text' => 'Cennik' ),
				);
				$part    = static fn( string $slug ): string => do_blocks( '<!-- wp:template-part ' . wp_json_encode( array( 'slug' => $slug, 'theme' => get_stylesheet(), 'tagName' => 'div' ) ) . ' /-->' ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound -- one-line markup.

				pw_sg_with_data(
					'kontakt',
					$kontakt,
					static function () use ( $part, $places, $trail ): void {
						pw_sg_with_data(
							'lokalizacje',
							$places,
							static function () use ( $part, $trail ): void {
								pw_sg_with_data(
									'breadcrumbs',
									$trail,
									static function () use ( $part ): void {
										pw_sg_row( 'Nagłówek i okruszki (podstrona)', 'naglowek' );
										echo '<div class="sg-demo__full sg-parts sg-header">' . $part( 'header' ) . $part( 'breadcrumbs' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
										pw_sg_row_end();

										pw_sg_row( 'Stopka', 'stopka' );
										echo '<div class="sg-demo__full sg-parts">' . $part( 'footer' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
										pw_sg_row_end();
									}
								);
							}
						);
					}
				);

				remove_filter( 'pre_option_blogname', $name );
				remove_filter( 'pre_option_blogdescription', $desc );
				remove_filter( 'privacy_policy_url', $privacy );
				remove_filter( 'block_bindings_source_value', $copyright, 10 );
			},
		);
		return $groups;
	}
);
