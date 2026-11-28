<?php
/**
 * Styleguide group „Social” (#74): pw/social – four services, two services, none, kontekst
 * „sekcja” on base / light / navy, kontekst „stopka” on the footer surface.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'   => 'social',
			'title'  => 'Social',
			'note'   => 'pw/social: sp-social, linki 44 × 44 px (size-target-compact), radius-full, ikony Simple Icons (pw_icon() brand-*) 20 px, focus border-focus w kolorze kontekstu. Tło ikony: --sp-icon-bg (base), --sp-card (light, granat, stopka); hover accent. Kolejność: Facebook, Instagram, YouTube, TikTok; puste serwisy ukryte, brak profili – blok nic nie renderuje. Wyjątek: kontekst „stopka” ma odstęp spacing 20 zamiast 30.',
			'order'  => 100,
			'render' => static function (): void {
				$full = array(
					'facebook'  => 'https://www.facebook.com/example',
					'instagram' => 'https://www.instagram.com/example',
					'youtube'   => 'https://www.youtube.com/@example',
					'tiktok'    => 'https://www.tiktok.com/@example',
				);
				$two  = array_intersect_key( $full, array_flip( array( 'instagram', 'tiktok' ) ) );

				// One row: Dane strony for the row, the block markup (optionally in a wrapper) through do_blocks().
				$row = static function ( string $label, string $state, array $kontakt, string $markup, string $bg = '', ?string $wrapper = null ): void {
					pw_sg_with_data(
						'kontakt',
						$kontakt,
						static function () use ( $label, $state, $markup, $bg, $wrapper ): void {
							pw_sg_row( $label, $state, $bg );
							$html = do_blocks( $markup );
							echo null === $wrapper ? $html : '<div class="' . esc_attr( trim( 'sg-demo__full ' . $wrapper ) ) . '">' . $html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
							pw_sg_row_end();
						}
					);
				};

				$social = '<!-- wp:pw/social /-->';
				$row( 'Cztery serwisy, kontekst „sekcja” (białe tło)', 'pelne', $full, $social );
				$row( 'Dwa serwisy (Instagram, TikTok), pozostałe puste', 'dwa', $two, $social );
				$row( 'Kontekst „sekcja” w sekcji light', 'sekcja-light', $full, '<!-- wp:pw/section {"tlo":"light"} -->' . $social . '<!-- /wp:pw/section -->', '', '' );
				$row( 'Kontekst „sekcja” na granacie', 'navy', $full, $social, 'navy' );
				$row( 'Kontekst „stopka” na powierzchni stopki', 'stopka', $full, '<!-- wp:pw/social {"kontekst":"stopka"} /-->', '', 'sp-footer sg-footer' );
				$row( 'Brak profili w Danych strony (nic się nie renderuje)', 'brak', array(), $social );
			},
		);
		return $groups;
	}
);
