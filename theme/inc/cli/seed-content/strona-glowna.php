<?php
/**
 * Seed content (#93): Strona główna, texts from #17. Data (phone, e-mail, Grafik, Lokalizacje,
 * Trener bio, Aktualności) comes from the blocks, not from this file.
 *
 * @package PW
 */

namespace PW\Cli\Seed;

defined( 'ABSPATH' ) || exit;

$pw_seed_karty  = array(
	array( 'Samoobrona dla dzieci i młodzieży – Chorzów', 'Stałe grupy dopasowane do wieku. Dziecko uczy się pewnej postawy, mówienia „nie” i uwalniania z chwytów, a przy tym świetnie się bawi.', 'Zobacz zajęcia w Chorzowie' ),
	array( 'Samoobrona dla dzieci i młodzieży – Katowice', 'Treningi dla dzieci i nastolatków w Katowicach: ruch, koordynacja i konkretne sposoby na trudne sytuacje w szkole i na ulicy.', 'Zobacz zajęcia w Katowicach' ),
	array( 'Treningi indywidualne dla dorosłych – [miasto]', 'Zajęcia jeden na jeden w terminie dopasowanym do Ciebie. Bez wymagań kondycyjnych, od podstaw albo z myślą o konkretnych sytuacjach.', 'Zobacz treningi dla dorosłych' ),
	array( 'Treningi indywidualne dla dzieci – [miasto]', 'Spokojna nauka w tempie dziecka. Dobre rozwiązanie dla nieśmiałych, na start przed grupą albo do przećwiczenia konkretnego problemu.', 'Zobacz treningi dla dzieci' ),
	array( 'Zajęcia w przedszkolach – [Chorzów, Katowice i okolice]', 'Zabawowe zajęcia o bezpieczeństwie i pewności siebie dla przedszkolaków. Przyjeżdżam z matami i programem dopasowanym do wieku.', 'Zobacz ofertę dla przedszkoli' ),
	array( 'Zajęcia z samoobrony dla szkół i instytucji – [miasto]', 'Warsztaty bezpieczeństwa dla uczniów, świetlic i placówek. Jednorazowo albo w cyklu, w ramach lekcji WF lub zajęć dodatkowych.', 'Zobacz ofertę dla szkół' ),
);
$pw_seed_oferty = array();
foreach ( PW_OFFER_PAGE_SLUGS as $pw_seed_i => $pw_seed_slug ) {
	$pw_seed_oferty[ $pw_seed_slug ] = array(
		'tytul'         => $pw_seed_karty[ $pw_seed_i ][0],
		'tekst'         => $pw_seed_karty[ $pw_seed_i ][1],
		'przyciskTekst' => $pw_seed_karty[ $pw_seed_i ][2],
	);
}

return implode(
	"\n\n",
	array(
		// 1 Hero (duży, bez okruszków).
		hero(
			array(
				'rozmiar'  => 'duzy',
				'nadtytul' => 'Chorzów · Katowice',
				'tytul'    => 'Samoobrona dla dzieci i dorosłych w Chorzowie i Katowicach',
				'lead'     => 'Treningi w małych grupach dla dzieci i młodzieży, zajęcia indywidualne dla dorosłych i dzieci oraz warsztaty w przedszkolach i szkołach. Uczymy pewności siebie, asertywności i spokojnej, skutecznej reakcji na zagrożenie, bez agresji.',
			)
		),
		// 2 Karty ofert.
		sekcja(
			'base',
			naglowek( 'Zajęcia z samoobrony dla każdego', 'Oferta', 'Wybierz formę zajęć: stała grupa w Twoim mieście, trening jeden na jeden albo zajęcia u Was w przedszkolu czy szkole.' )
				. karty_ofert( $pw_seed_oferty )
		),
		// 3 Tekst SEO.
		tekst_zdjecie(
			array(
				'tlo'      => 'light',
				'nadtytul' => '[nadtytuł, np. „Treningi samoobrony”]',
				'tytul'    => '[H2 z frazą ogólną, np. „Samoobrona dla dzieci w Chorzowie i Katowicach”]',
			),
			akapity( '[czym są zajęcia i dla kogo; czego uczą dzieci i dorośli; gdzie się odbywają (Chorzów, Katowice) i w jakich formach (Grupy, 1:1, placówki); pierwszy trening bezpłatny]' )
		),
		// 4 Trener (synced pattern, local H2).
		trener( 'Poznaj Przemka, trenera samoobrony' ),
		// 5 Jak zacząć?
		sekcja(
			'navy',
			naglowek( 'Jak zacząć treningi samoobrony?', 'Zanim przyjdziesz', 'Cztery rzeczy, które warto wiedzieć przed pierwszymi zajęciami.' )
				. kafelki_ikon(
					array(
						array( 'gift', 'Pierwszy trening bezpłatny', 'Przyjdźcie i sprawdźcie, czy zajęcia Wam odpowiadają. Bez zobowiązań i bez opłat.' ),
						array( 'shield-check', 'Bez doświadczenia', 'Nie trzeba mieć kondycji ani znać sztuk walki. Każdy zaczyna od podstaw, w swoim tempie.' ),
						array( 'backpack', 'Co zabrać?', '[np. wygodny strój sportowy i butelkę wody – do potwierdzenia przez Trenera].' ),
						kafelek_zapisy( 'Zadzwoń albo napisz e-mail. Umówimy dzień pierwszego treningu i dobierzemy Grupę.' ),
					),
					'4'
				)
		),
		// 6 CTA nr 1.
		cta( 'Pierwszy trening jest bezpłatny', 'Przyjdź i sprawdź, jak wyglądają zajęcia w Chorzowie i Katowicach.' ),
		// 7 Opinie.
		sekcja(
			'light',
			naglowek( 'Co mówią rodzice i podopieczni', 'Opinie', 'Prawdziwe opinie z Google i Facebooka. Bez retuszu, tak jak je napisali.', true )
				. \pw_pattern_block( 'pw/reviews' )
		),
		// 8 Grafik (pełny).
		sekcja(
			'base',
			naglowek( 'Gdzie i kiedy trenujemy?', 'Grafik', 'Zajęcia odbywają się w stałych Grupach, dobranych według wieku. Wybierz miasto i godzinę, która Wam pasuje.' )
				. \pw_pattern_block( 'pw/schedule' )
				. \pw_pattern_paragraph( 'Pierwszy trening jest bezpłatny, zadzwoń i zarezerwuj miejsce. <a href="/grafik/">Zobacz grafik</a>', 'is-style-sp-link', true )
		),
		// 9 Lokalizacje (wszystkie).
		sekcja(
			'light',
			naglowek( 'Sale treningowe w Chorzowie i Katowicach', 'Lokalizacje', 'Trenujemy w dwóch miejscach. Sprawdź, jak dojechać.' )
				. \pw_pattern_block( 'pw/locations', array( 'tryb' => 'wszystkie' ) )
		),
		// 10 CTA nr 2.
		cta( 'Zapisz dziecko na trening próbny', 'Wolne miejsca w Grupach sprawdzisz jednym telefonem albo e-mailem.' ),
		// 11 FAQ.
		sekcja(
			'base',
			naglowek( 'Najczęstsze pytania o treningi samoobrony', 'Pytania rodziców', 'Jeśli nie znajdziesz tu odpowiedzi, zadzwoń albo napisz.' )
				. faq(
					array(
						'Co zabrać na pierwszy trening?' => '[Lista od Trenera, np. wygodny strój sportowy, butelka wody.] Ćwiczymy [boso / w obuwiu zmiennym – do potwierdzenia]. Nie trzeba kupować żadnego sprzętu przed pierwszymi zajęciami.',
						'Moje dziecko ma 4 lata. Czy może spróbować?' => '[Odpowiedź Trenera: od jakiego wieku przyjmujemy dzieci i do której Grupy.] Pierwszy trening jest bezpłatny, więc najlepiej po prostu przyjść i zobaczyć, jak dziecko odnajdzie się w grupie.',
						'Czy dziecko nie będzie agresywne po zajęciach?' => 'Nie. Samoobrona, której uczymy, zaczyna się od unikania zagrożeń i spokojnej rozmowy, a technika jest ostatecznością. Dzieci uczą się kontrolować emocje, szanować partnera w parze i stawiać granice słowem. Rodzice częściej mówią nam o większej pewności siebie niż o „bójkach”.',
						'Czy dziecko nauczy się dyscypliny?' => 'Tak, ale bez musztry. Każdy trening ma stały rytm: powitanie, rozgrzewka, ćwiczenia, zabawa i podsumowanie. Dzieci uczą się słuchać poleceń, czekać na swoją kolej i kończyć zadanie, a za postępy dostają konkretną informację zwrotną.',
						'Czy trzeba mieć kondycję albo doświadczenie w sztukach walki?' => 'Nie. Zajęcia zaczynamy od podstaw, a ćwiczenia dopasowuję do wieku i możliwości każdej osoby.',
						'Ile kosztują zajęcia?'          => 'Pierwszy trening jest bezpłatny. Ceny Karnetów dla treningów grupowych znajdziesz w <a href="/cennik/">Cenniku</a>. Koszt treningów indywidualnych i zajęć dla przedszkoli czy szkół ustalamy indywidualnie.',
					)
				)
		),
		// 12 Aktualności (3 najnowsze + „Wszystkie Aktualności”).
		sekcja(
			'light',
			naglowek( 'Co słychać w klubie', 'Aktualności', 'Turnieje, pokazy, nowe Grupy i zdjęcia z treningów.' )
				. \pw_pattern_block( 'pw/news-grid' )
		),
		// 13 Kontakt #kontakt – koniec strony, bez CtaBar.
		sekcja(
			'base',
			naglowek( 'Zadzwoń lub napisz i umów pierwszy trening', 'Zapisy', 'Zapiszę dziecko albo Ciebie na bezpłatny trening próbny i podpowiem, która Grupa będzie najlepsza.' )
				. \pw_pattern_block( 'pw/contact' )
		),
	)
);
