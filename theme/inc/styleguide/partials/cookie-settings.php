<?php
/**
 * Styleguide group „Ustawienia cookies” (#76, #108): pw/cookie-settings in text (`sp-prose`), in
 * the footer legal bar on navy, focused, and without CookieYes (hidden). The styleguide has no CMP,
 * so the visible demos drop `hidden` the way view.js does once CookieYes loads.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'   => 'cookie-settings',
			'title'  => 'Ustawienia cookies',
			'note'   => 'Przycisk <button> z klasą CookieYes cky-banner-element (stała PW_COOKIEYES_REVISIT_CLASS) – renderowany z atrybutem hidden; moduł view.js odkrywa go, gdy z GTM przyjdzie CookieYes (window.revisitCkyConsent), a kliknięcie obsługuje sam CookieYes (delegacja z <body>) i otwiera panel preferencji. W treści wygląda jak link sp-prose (sp-link, podkreślenie border-hairline, offset-underline), w stopce jak link stopki (base, size-target-compact ≥ 44 px). Focus: border-focus w kolorze --sp-focus (tu wymuszony klasą is-focus). Bez CookieYes przycisk zostaje ukryty. Wyjątki: brak.',
			'order'  => 100,
			'render' => static function (): void {
				$hidden_button = static fn( array $attrs = array() ): string => do_blocks( '<!-- wp:pw/cookie-settings ' . ( array() === $attrs ? '' : wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE ) . ' ' ) . '/-->' );
				$button        = static function ( array $attrs = array() ) use ( $hidden_button ): string {
					$tags = new WP_HTML_Tag_Processor( $hidden_button( $attrs ) );
					if ( $tags->next_tag( array( 'tag_name' => 'button' ) ) ) {
						$tags->remove_attribute( 'hidden' );
					}
					return $tags->get_updated_html();
				};

				pw_sg_row( 'W treści (polityka prywatności)', 'tresc' );
				echo '<div class="sp-prose"><p>Zgodę na pliki cookies możesz w każdej chwili zmienić lub wycofać: ' . $button() . '.</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				pw_sg_row( 'W treści, focus', 'tresc-focus' );
				echo '<div class="sp-prose"><p>' . $button( array( 'className' => 'is-focus' ) ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				pw_sg_row( 'Pasek prawny stopki na granacie', 'stopka' );
				echo '<div class="sg-demo__full sp-footer"><p>© Samoobrona Przemek · ' . $button( array( 'tekst' => 'Ustawienia cookies' ) ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				pw_sg_row( 'Pasek prawny stopki, focus', 'stopka-focus' );
				echo '<div class="sg-demo__full sp-footer"><p>' . $button( // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
					array(
						'tekst'     => 'Ustawienia cookies',
						'className' => 'is-focus',
					)
				) . '</p></div>';
				pw_sg_row_end();

				pw_sg_row( 'Bez CookieYes (przycisk ukryty)', 'bez-cookieyes' );
				echo '<div class="sp-prose"><p>' . $hidden_button() . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();
			},
		);
		return $groups;
	}
);
