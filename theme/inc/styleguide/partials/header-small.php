<?php
/**
 * Styleguide group „Pasek kontaktowy i logo” (#77): pw/topbar in its data states and pw/logo
 * in both sizes on navy, plus the two in the header bar of #78 (frame `.sg-header`).
 *
 * The site name and description are fixed for the group (pre_option_*), so the screenshot does
 * not depend on the site's settings.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'header-small',
			'title'     => 'Pasek kontaktowy i logo',
			'note'      => 'Tokeny: primary-dark (pasek), neutral-300, accent (ikony, opis logo), font-size small (pasek, nazwa na wąskim), medium (nazwa), badge (opis logo), size-target-compact (linki 44 px). Od kontenera 760 px pełny e-mail i linijka „Pierwszy trening bezpłatny”, poniżej `kontakt@…` (pełny adres w aria-label). Miasta w logo od 600 px. Pasek nie jest przyklejony; puste dane: nic się nie renderuje. Wyjątki: ikona 18 px, opis logo 11 / 10 px (badge × 0,85 / 0,77), odstęp znaku 10 px jako calc() tokenów.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$name = static fn() => 'Przemek';
				$desc = static fn() => 'Samoobrona · Chorzów · Katowice';
				add_filter( 'pre_option_blogname', $name );
				add_filter( 'pre_option_blogdescription', $desc );

				$full    = array(
					'telefon'     => '+48 600 000 000',
					'email'       => 'kontakt@example.com',
					'topbarTekst' => 'Pierwszy trening bezpłatny',
				);
				$topbar  = '<!-- wp:pw/topbar /-->';
				$logo    = static fn( string $rozmiar = '' ): string => '' === $rozmiar ? '<!-- wp:pw/logo /-->' : '<!-- wp:pw/logo {"rozmiar":"' . $rozmiar . '"} /-->';
				$row     = static function ( string $label, string $state, $kontakt, string $markup, string $bg = '' ): void {
					pw_sg_with_data(
						'kontakt',
						$kontakt,
						static function () use ( $label, $state, $markup, $bg ): void {
							pw_sg_row( $label, $state, $bg );
							echo '<div class="sg-demo__full">' . do_blocks( $markup ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
							pw_sg_row_end();
						}
					);
				};
				$in_bar  = static fn( string $markup ): string => '<div class="sg-header"><div class="sp-header"><div class="sp-header__bar sp-container sp-container--gutter">' . $markup . '</div></div></div>';
				$no_free = array_merge( $full, array( 'topbarTekst' => '' ) );

				$row( 'Pasek: telefon, e-mail i linijka', 'pasek-pelny', $full, $topbar );
				$row( 'Pasek bez linijki (puste pole „Tekst w górnym pasku”)', 'pasek-bez-linijki', $no_free, $topbar );
				$row( 'Pasek bez e-maila', 'pasek-bez-emaila', array_diff_key( $full, array( 'email' => '' ) ), $topbar );
				$row( 'Pasek bez telefonu, długi e-mail', 'pasek-bez-telefonu', array_merge( array_diff_key( $full, array( 'telefon' => '' ) ), array( 'email' => 'zapisy.na.treningi@przyklad-dlugiej-domeny.example.com' ) ), $topbar );
				$row( 'Pasek bez danych (nic się nie renderuje)', 'pasek-pusty', null, $topbar );
				$row( 'Logo: nagłówek', 'logo-naglowek', $full, $logo(), 'navy' );
				$row( 'Logo: stopka (większy znak)', 'logo-stopka', $full, $logo( 'stopka' ), 'navy' );
				$row( 'Nagłówek: pasek, logo i menu (bez wpisu menu)', 'naglowek', $full, $topbar . $in_bar( $logo() . '<!-- wp:pw/site-nav /-->' ) );

				remove_filter( 'pre_option_blogname', $name );
				remove_filter( 'pre_option_blogdescription', $desc );
			},
		);
		return $groups;
	}
);
