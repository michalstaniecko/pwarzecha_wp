<?php
/**
 * Seed content (#93): Grafik, texts from #16. Rows come from the Lokalizacje (pw/schedule).
 *
 * @package PW
 */

namespace PW\Cli\Seed;

defined( 'ABSPATH' ) || exit;

return implode(
	"\n\n",
	array(
		// 1 Hero bez zdjęcia.
		hero(
			array(
				'media'    => 'brak',
				'nadtytul' => 'Treningi grupowe · Chorzów · Katowice',
				'tytul'    => 'Grafik zajęć samoobrony w Chorzowie i Katowicach',
				'lead'     => 'Sprawdź, w które dni i o której godzinie trenuje Grupa Twojego dziecka. Wybierz termin, zadzwoń lub napisz – i przyjdźcie na pierwszy, bezpłatny trening.',
			)
		),
		// 2 Grafik (pełny).
		sekcja(
			'base',
			naglowek( 'Dni i godziny treningów w każdej Lokalizacji', 'Grafik zajęć', 'Grupy dobieramy według wieku, żeby każde dziecko ćwiczyło z rówieśnikami i w swoim tempie. Nie wiesz, która Grupa pasuje? Zadzwoń – doradzę.' )
				. \pw_pattern_block( 'pw/schedule' )
				. akapity( 'Pierwszy trening jest bezpłatny – zadzwoń lub napisz i zarezerwuj miejsce w wybranej Grupie.' )
		),
		// 3 CTA.
		cta( 'Wybierz termin i przyjdź na trening próbny', 'Pierwszy trening jest bezpłatny. Zadzwoń, a zarezerwuję dziecku miejsce w odpowiedniej Grupie.' ),
	)
);
