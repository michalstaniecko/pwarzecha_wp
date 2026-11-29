<?php
/**
 * Styleguide group „Kontakt” (#62): pw/contact in every data state (filter `pw/data/kontakt`).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'contact',
			'title'     => 'Kontakt',
			'note'      => 'pw/contact: .sp-contact, __item, __item--phone (accent), __icon, __label, __value, __hint. Tokeny: accent, accent-light, primary, radius-medium, radius-full, border-control, shadow card (na light), spacing 40/50. Dane tylko z Danych strony; pusta pozycja znika, bez danych blok nic nie renderuje. id="kontakt" ma tylko pierwszy blok na stronie. Kółko ikony 52 px i ikona 26 px jak w DS (tokeny contact-icon / contact-glyph). E-mail łamie się po „@” (<wbr>). Wyjątek: podpowiedź 16 px (DS 14).',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$pelne = array(
					'telefon'         => '+48 600 100 200',
					'email'           => 'kontakt@pwarzecha.pl',
					'messenger'       => 'https://m.me/pwarzecha',
					'godzinyTelefonu' => 'Odbieram pon.–pt. 9:00–17:00',
				);
				$rows  = array(
					array( 'Pełne dane', 'pelne', $pelne, '<!-- wp:pw/contact /-->' ),
					array( 'Bez Messengera (pokazMessenger: false)', 'bez-messengera', $pelne, '<!-- wp:pw/contact {"pokazMessenger":false} /-->' ),
					array( 'Bez godzin telefonu', 'bez-godzin', array( 'godzinyTelefonu' => '' ) + $pelne, '<!-- wp:pw/contact /-->' ),
					array( 'Tylko telefon (brak e-maila i Messengera w danych)', 'tylko-telefon', array( 'telefon' => $pelne['telefon'] ), '<!-- wp:pw/contact /-->' ),
					array( 'Długi e-mail', 'dlugi-email', array( 'email' => 'zapisy.na.treningi.dla.dzieci@pwarzecha-sztuki-walki.pl' ) + $pelne, '<!-- wp:pw/contact /-->' ),
					array( 'Brak danych (na froncie nic)', 'brak-danych', array(), '<!-- wp:pw/contact /-->' ),
					array( 'W Sekcji light', 'light', $pelne, '<!-- wp:pw/section {"tlo":"light"} --><!-- wp:pw/contact /--><!-- /wp:pw/section -->' ),
					array( 'W Sekcji navy', 'navy', $pelne, '<!-- wp:pw/section {"tlo":"navy"} --><!-- wp:pw/contact /--><!-- /wp:pw/section -->' ),
				);
				foreach ( $rows as $row ) {
					pw_sg_with_data(
						'kontakt',
						$row[2],
						static function () use ( $row ): void {
							pw_sg_row( $row[0], $row[1] );
							echo do_blocks( $row[3] ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
							pw_sg_row_end();
						}
					);
				}
			},
		);
		return $groups;
	}
);
