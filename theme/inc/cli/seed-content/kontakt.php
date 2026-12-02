<?php
/**
 * Seed content (#93): Kontakt, texts from #19. Phone, e-mail, Messenger, Lokalizacje, company
 * data and social links come from Dane strony and the CPT `lokalizacja`.
 *
 * @package PW
 */

namespace PW\Cli\Seed;

defined( 'ABSPATH' ) || exit;

return implode(
	"\n\n",
	array(
		// 1 Hero bez zdjęcia, bez przycisków.
		hero(
			array(
				'media'        => 'brak',
				'nadtytul'     => 'Chorzów · Katowice',
				'tytul'        => 'Kontakt i zapisy na treningi samoobrony',
				'lead'         => 'Zadzwoń albo napisz – odpowiem na pytania i pomogę wybrać Grupę dla Twojego dziecka. Poniżej znajdziesz też adresy wszystkich sal i wskazówki dojazdu.',
				'ctaPokaz'     => false,
				'telefonPokaz' => false,
			)
		),
		// 2 Kontakt #kontakt (the first pw/contact gets the anchor).
		sekcja(
			'base',
			naglowek( 'Zadzwoń lub napisz, a umówimy pierwszy trening', 'Zapisy', 'Wybierz sposób, który jest dla Ciebie najwygodniejszy. Telefon i e-mail to równorzędne kanały zapisu.' )
				. \pw_pattern_block( 'pw/contact' )
				. akapity( 'Najszybciej złapiesz mnie telefonicznie. Jeśli nie odbiorę, bo akurat prowadzę trening, oddzwonię lub odpiszę [kiedy – od Trenera]. W wiadomości napisz imię i wiek dziecka oraz to, która sala jest dla Was wygodniejsza.' )
		),
		// 3 Lokalizacje (wszystkie, z mapą po kliknięciu).
		sekcja(
			'light',
			naglowek( 'Gdzie odbywają się treningi samoobrony', 'Lokalizacje', 'Trenujemy w Chorzowie i Katowicach. Sprawdź adres sali i wskazówki dojazdu, zanim przyjdziecie na pierwszy trening.' )
				. \pw_pattern_block(
					'pw/locations',
					array(
						'tryb'      => 'wszystkie',
						'pokazMape' => true,
					)
				)
				. akapity( 'Pełny Grafik zajęć we wszystkich salach znajdziesz na stronie <a href="/grafik/">Grafik</a>.' )
		),
		// 4 Dane firmy i social (bez zdjęcia).
		tekst_zdjecie(
			array(
				'nadtytul' => 'Bądźmy w kontakcie',
				'tytul'    => 'Treningi na co dzień: Facebook, Instagram, TikTok',
				'lead'     => 'Wrzucam zdjęcia i krótkie filmy z treningów, informacje o zmianach w Grafiku i zapowiedzi wydarzeń. Obserwuj, żeby nic Cię nie ominęło.',
				'media'    => 'brak',
			),
			\pw_pattern_block( 'pw/social' ) . \pw_pattern_block( 'pw/company-data' )
		),
	)
);
