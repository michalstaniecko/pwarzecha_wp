<?php
/**
 * Seed content (#93): Cennik, texts from #15. Karnety come from the CPT `karnet` (pw/passes).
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
				'tytul'    => 'Cennik zajęć samoobrony dla dzieci',
				'lead'     => 'Jedna cena za miesiąc regularnych treningów, bez ukrytych kosztów. Zanim wybierzesz Karnet, przyprowadź dziecko na trening próbny – pierwszy jest zawsze bezpłatny.',
				'ctaTekst' => 'Zapisz dziecko na trening próbny',
			)
		),
		// 2 Karnety.
		sekcja(
			'light',
			naglowek( 'Wybierz Karnet dla swojego dziecka', 'Karnety · treningi grupowe', 'Każdy Karnet obejmuje te same zajęcia w Chorzowie i w Katowicach. Różni się tylko okresem – im dłużej, tym niższa cena za miesiąc.', true )
				. \pw_pattern_block( 'pw/passes' )
				. akapity( 'Do pierwszego Karnetu doliczamy jednorazową opłatę startową [kwota opłaty startowej] zł. Szczegóły płatności, zniżki dla rodzeństwa i zasady dla posiadaczy karty Multisport opisuję niżej.' )
		),
		// 3 Zasady i dopłaty (bez zdjęcia).
		tekst_zdjecie(
			array(
				'nadtytul' => 'Zasady',
				'tytul'    => 'Jak działają płatności za zajęcia',
				'lead'     => 'Zasady są proste i takie same w każdej Lokalizacji. Jeśli coś jest niejasne, zadzwoń – wyjaśnię wszystko przed pierwszym treningiem.',
				'media'    => 'brak',
			),
			akapity(
				'<strong>Pierwszy trening jest bezpłatny.</strong> Dziecko przychodzi na zajęcia próbne bez zobowiązań. Płacisz dopiero wtedy, gdy razem zdecydujecie, że chce trenować dalej.',
				'<strong>Opłata startowa.</strong> Przy zapisie pobieram jednorazową opłatę [kwota opłaty startowej] zł. Obejmuje ona [co obejmuje opłata startowa, np. koszulkę klubową i ubezpieczenie na pierwszy rok]. Przy kolejnych Karnetach już jej nie płacisz.',
				'<strong>Płatność.</strong> Karnet opłacasz [sposób płatności, np. przelewem do 10. dnia miesiąca / gotówką na pierwszych zajęciach miesiąca]. Dane do przelewu dostaniesz e-mailem po zapisie.',
				'<strong>Karta Multisport.</strong> [Zasady honorowania karty Multisport, np. czy karta pokrywa cały Karnet, część ceny, czy tylko pojedyncze wejścia – do uzupełnienia.]',
				'<strong>Rodzeństwo.</strong> [Zniżka dla rodzeństwa, np. drugie dziecko [kwota/procent] taniej – do uzupełnienia.]',
				'<strong>Nieobecności.</strong> [Zasady odrabiania lub zwrotu za opuszczone zajęcia, np. możliwość odrobienia treningu w innej Grupie w tym samym miesiącu – do uzupełnienia.]',
				'<strong>Przerwy w zajęciach.</strong> [Co z Karnetem w ferie, wakacje i dni wolne od szkoły – do uzupełnienia.]',
				'<strong>Treningi indywidualne i zajęcia dla placówek.</strong> Karnety dotyczą tylko treningów grupowych. Cenę <a href="/treningi-indywidualne-dla-doroslych/">treningów indywidualnych dla dorosłych</a>, <a href="/treningi-indywidualne-dla-dzieci/">treningów indywidualnych dla dzieci</a>, <a href="/zajecia-w-przedszkolach/">zajęć w przedszkolach</a> i <a href="/zajecia-z-samoobrony-dla-dzieci/">zajęć w szkołach i instytucjach</a> ustalam indywidualnie – zależy od liczby osób, miejsca i częstotliwości spotkań.',
				'Gdzie i kiedy odbywają się zajęcia grupowe, sprawdzisz w <a href="/grafik/">Grafiku</a>. Więcej o zajęciach w poszczególnych miastach: <a href="/samoobrona-dla-dzieci-i-mlodziezy-chorzow/">samoobrona dla dzieci i młodzieży w Chorzowie</a> i <a href="/samoobrona-dla-dzieci-i-mlodziezy-katowice/">w Katowicach</a>.'
			)
		),
		// 4 FAQ.
		sekcja(
			'light',
			naglowek( 'Pytania o Karnety i płatności', 'Płatności', 'Najczęstsze pytania rodziców przed wykupieniem pierwszego Karnetu.' )
				. faq(
					array(
						'Czy muszę od razu kupić Karnet?'  => 'Nie. Pierwszy trening jest zawsze bezpłatny. Karnet wybierasz dopiero wtedy, gdy dziecko chce przychodzić dalej.',
						'Który Karnet wybrać na początek?' => '[Rekomendacja Trenera, np. dla dziecka, które dopiero zaczyna, polecam Karnet [nazwa], bo …].',
						'Czy Karnet obowiązuje w obu Lokalizacjach?' => 'Tak, Karnety są wspólne dla Chorzowa i Katowic. [Czy dziecko może trenować zamiennie w obu miejscach – do potwierdzenia.]',
						'Co, jeśli dziecko zachoruje?'     => '[Zasady odrabiania nieobecności – do uzupełnienia.]',
						'Czy mogę zapłacić kartą Multisport?' => '[Odpowiedź – do uzupełnienia.]',
					)
				)
		),
		// 5 CTA.
		cta( 'Pierwszy trening jest bezpłatny', 'Nie musisz wybierać Karnetu dziś. Zadzwoń, a umówimy dziecko na trening próbny w Chorzowie albo w Katowicach.' ),
	)
);
