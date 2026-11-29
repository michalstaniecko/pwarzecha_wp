<?php
/**
 * Styleguide group „Dane firmy” (#75): pw/company-data in every variant and data state
 * (filter `pw/data/kontakt`), inside sp-prose like on Kontakt and the privacy policy.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'company-data',
			'title'     => 'Dane firmy',
			'note'      => 'pw/company-data: dl.sp-company (dt w body-strong, siatka etykieta/wartość, gap spacing 20/40) albo address.sp-company z liniami sp-company__line (etykiety: false). Dane tylko z Danych strony (nazwaFirmy, nip przez pw_nip_format(), adresRejestrowy, email → mailto:, telefon → tel: sp-nowrap); puste pole = brak wiersza, wszystkie puste = nic. Typografia z sp-prose.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$pelne = array(
					'nazwaFirmy'      => 'Szkoła Samoobrony Piotr Warzecha',
					'nip'             => '1234567890',
					'adresRejestrowy' => "ul. Przykładowa 1\n41-500 Chorzów",
					'email'           => 'kontakt@pwarzecha.pl',
					'telefon'         => '+48 600 100 200',
				);
				$rows  = array(
					array( 'Pełny zestaw z etykietami', 'pelny', $pelne, '<!-- wp:pw/company-data /-->', '' ),
					array( 'Podzbiór Polityki prywatności (nazwa, adres, e-mail)', 'polityka', $pelne, '<!-- wp:pw/company-data {"pola":["nazwa","adres","email"]} /-->', '' ),
					array( 'Bez etykiet (address z liniami)', 'bez-etykiet', $pelne, '<!-- wp:pw/company-data {"etykiety":false} /-->', '' ),
					array( 'Bez adresu rejestrowego w danych', 'bez-adresu', array( 'adresRejestrowy' => '' ) + $pelne, '<!-- wp:pw/company-data /-->', '' ),
					array( 'Wszystkie pola puste (na froncie nic)', 'puste', array(), '<!-- wp:pw/company-data /-->', '' ),
					array( 'Na granacie', 'navy', $pelne, '<!-- wp:pw/company-data /-->', 'navy' ),
				);
				foreach ( $rows as $row ) {
					pw_sg_with_data(
						'kontakt',
						$row[2],
						static function () use ( $row ): void {
							pw_sg_row( $row[0], $row[1], $row[4] );
							echo '<div class="sp-prose">' . do_blocks( $row[3] ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
							pw_sg_row_end();
						}
					);
				}
			},
		);
		return $groups;
	}
);
