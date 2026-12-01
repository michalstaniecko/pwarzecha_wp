<?php
/**
 * Seed content (#93): Samoobrona dla dzieci i młodzieży Katowice – Strona oferty 2/6, texts from #31 (comment 2/6).
 *
 * @package PW
 */

namespace PW\Cli\Seed;

defined( 'ABSPATH' ) || exit;

return oferta(
	array(
		// 1 Hero.
		1  => hero(
			array(
				'nadtytul' => 'Treningi grupowe · Katowice',
				'tytul'    => 'Samoobrona dla dzieci i młodzieży w Katowicach',
				'lead'     => 'Uczymy dzieci i nastolatki, jak bezpiecznie poruszać się po mieście, zauważać zagrożenie i spokojnie z niego wychodzić. Konkretne umiejętności, dużo ruchu i zero uczenia agresji.',
			)
		),
		// 2 Kontakt.
		2  => sekcja(
			'light',
			naglowek( 'Umów dziecko na pierwszy trening w Katowicach', 'Zapisy · Katowice', 'Napisz lub zadzwoń. Zapytam o wiek i doświadczenie dziecka, wskażę Grupę i dzień, w którym możecie przyjść bez opłat.' )
				. \pw_pattern_block( 'pw/contact' )
		),
		// 3 Film.
		3  => sekcja(
			'base',
			naglowek( 'Zobacz trening samoobrony dla młodzieży w Katowicach', 'Trening na żywo', 'Fragmenty zajęć Grupy [nazwa Grupy] w Katowicach: ćwiczenia czujności, praca w parach i krótkie scenki z życia w mieście.' )
				. \pw_pattern_block(
					'pw/video',
					array(
						'tytul' => 'Samoobrona dla dzieci i młodzieży, Katowice',
						'meta'  => 'YouTube · [czas trwania]',
					)
				)
		),
		// 4 Opis oferty.
		4  => tekst_zdjecie(
			array(
				'nadtytul' => 'Samoobrona dla dzieci · Katowice',
				'tytul'    => 'Bezpieczna samodzielność w dużym mieście',
			),
			akapity(
				'Przychodzi moment, w którym dziecko pierwszy raz samo jedzie tramwajem do szkoły, wraca z treningu po zmroku albo umawia się z kolegami w centrum. Rodzic nie może być wtedy obok. Może za to sprawić, że dziecko będzie wiedziało, jak się zachować. Właśnie temu służą treningi samoobrony dla dzieci i młodzieży w Katowicach.',
				'Na zajęciach uczymy trzech rzeczy w tej kolejności: zauważyć, uniknąć, obronić się. Najpierw czujność, czyli patrzenie wokół siebie zamiast w telefon i rozpoznawanie sytuacji, które warto ominąć. Potem asertywność i deeskalacja: jak odmówić, jak odejść, jak poprosić o pomoc dorosłego lub zadzwonić pod numer alarmowy. Dopiero na końcu techniki fizyczne, proste i skuteczne, dopasowane do siły dziecka.',
				'Treningi odbywają się w [nazwa obiektu, adres Lokalizacji Katowice], [krótka informacja o dojeździe komunikacją miejską]. Ćwiczymy w Grupach według wieku: [nazwy i przedziały wiekowe Grup w Katowicach]. Każda Grupa ma własny program i tempo, a ja pilnuję, żeby nikt nie został w tyle.',
				'Dla wielu dzieci z Katowic, które mają w tygodniu szkołę, korepetycje i kilka zajęć dodatkowych, trening jest też miejscem na odreagowanie. Ruch, wysiłek i grupa życzliwych rówieśników robią swoje: dzieci wracają do domu zmęczone, ale spokojniejsze.'
			)
		),
		// 5 Program ×3.
		5  => array(
			tekst_zdjecie(
				array(
					'tlo'      => 'light',
					'media'    => 'lewo',
					'nadtytul' => 'Grupa młodsza · Katowice',
					'tytul'    => 'Zajęcia dla młodszych dzieci w Katowicach',
				),
				\pw_pattern_paragraph( '[Grupa, np. dzieci 6–9 lat]', 'is-style-badge-quiet' )
					. akapity(
						'Młodsze dzieci najlepiej uczą się przez ruch i powtarzalne zabawy. Na treningu ćwiczymy proste reguły, które łatwo zapamiętać i zastosować: „stop, cofnij się, zawołaj”. Ćwiczymy je w grach, wyścigach i scenkach tak długo, aż staną się odruchem.',
						'Program obejmuje:'
					)
					. \pw_pattern_list(
						array(
							'rozpoznawanie, kto jest „bezpiecznym dorosłym” w sklepie, w autobusie, na placu zabaw,',
							'zgubienie się w tłumie: co zrobić, gdzie stanąć, do kogo podejść,',
							'uwolnienia z chwytu za rękę, kaptur lub plecak,',
							'bezpieczne upadki i przetaczanie się po macie,',
							'zasady pracy w parze i dbania o kolegę.',
						),
						'',
						true
					)
					. akapity( 'Treningi trwają [czas treningu]. Na koniec dzieci dostają jedno „zadanie domowe”, na przykład nauczyć się na pamięć numeru telefonu rodzica.' )
			),
			tekst_zdjecie(
				array(
					'tlo'      => 'base',
					'media'    => 'prawo',
					'nadtytul' => 'Grupa starsza · Katowice',
					'tytul'    => 'Samoobrona dla starszych dzieci: droga do szkoły',
				),
				\pw_pattern_paragraph( '[Grupa, np. dzieci 10–13 lat]', 'is-style-badge-quiet' )
					. akapity(
						'W tym wieku dzieci zaczynają być samodzielne: same chodzą do szkoły, jeżdżą komunikacją miejską, dostają pierwszy telefon. Na treningach przerabiamy sytuacje, które znają z codzienności, i szukamy najprostszego bezpiecznego rozwiązania.',
						'Starsze dzieci uczą się:'
					)
					. \pw_pattern_list(
						array(
							'zachowania w tramwaju, autobusie i na przystanku, gdy ktoś się narzuca,',
							'reagowania na zaczepki i wyśmiewanie bez wchodzenia w bójkę,',
							'uwolnień z chwytów za ubranie, plecak i obejmowań od tyłu,',
							'podstaw bezpieczeństwa w internecie: co robić z nieprzyjemną wiadomością, komu ją pokazać,',
							'ćwiczeń sprawnościowych, które budują siłę i zwinność.',
						),
						'',
						true
					)
					. akapity( 'Rozmawiamy też o tym, jak pomóc koledze, któremu dzieje się krzywda, nie narażając siebie. To często najważniejsza lekcja całego semestru.' )
			),
			tekst_zdjecie(
				array(
					'tlo'      => 'light',
					'media'    => 'lewo',
					'nadtytul' => 'Młodzież · Katowice',
					'tytul'    => 'Treningi samoobrony dla nastolatków w Katowicach',
				),
				\pw_pattern_paragraph( '[Grupa, np. młodzież 14–17 lat]', 'is-style-badge-quiet' )
					. akapity(
						'Nastolatki w Katowicach spędzają sporo czasu poza domem: w centrum, na koncertach, w drodze ze szkoły średniej. W Grupie młodzieżowej trenujemy intensywniej i w bardziej realistycznych warunkach, a rozmowa o bezpieczeństwie jest partnerska, bez moralizowania.',
						'Młodzież ćwiczy:'
					)
					. \pw_pattern_list(
						array(
							'ocenę ryzyka: kiedy odpuścić, kiedy wyjść, kiedy wezwać pomoc,',
							'obronę przed chwytami, popchnięciami i atakiem z zaskoczenia,',
							'działanie w stresie i przy zmęczeniu, kiedy myśli się wolniej,',
							'bezpieczne zachowania wieczorem, na imprezie i w grupie znajomych,',
							'kondycję, siłę i szybkość na poziomie, który daje satysfakcję.',
						),
						'',
						true
					)
					. akapity( 'Dla wielu nastolatków to także trening głowy: uczą się, że spokój i pewna postawa często wystarczą, żeby nic złego się nie wydarzyło.' )
			),
		),
		// 6 CtaBar #1.
		6  => cta( 'Pierwszy trening w Katowicach za darmo', 'Dziecko poznaje Trenera i Grupę, a Ty bez zobowiązań sprawdzasz, czy to dobre miejsce.' ),
		// 7 Wartości.
		7  => tekst_zdjecie(
			array(
				'nadtytul' => 'Nasze podejście',
				'tytul'    => 'Czujność i spokój zamiast siły',
				'lead'     => 'Samoobrona w naszym wydaniu to przede wszystkim rozsądek. Tak wygląda różnica, którą rodzice zauważają już na pierwszym treningu.',
			),
			checklista(
				array(
					'straszenia dzieci czarnymi scenariuszami,',
					'uczenia, że siła rozwiązuje problemy,',
					'sparingów „na wygraną” bez kontroli,',
					'porównywania dzieci między sobą,',
					'technik zbyt trudnych na dany wiek.',
				),
				array(
					'ćwiczymy czujność i ocenę sytuacji,',
					'uczymy odmawiać, odchodzić i wzywać pomoc,',
					'trenujemy proste i skuteczne techniki,',
					'doceniamy postęp każdego dziecka,',
					'rozmawiamy o realnych sytuacjach z miasta.',
				),
				'Czego unikamy',
				'Co robimy'
			)
		),
		// 8 Teaser ceny.
		8  => sekcja(
			'light',
			\pw_pattern_block(
				'pw/price-teaser',
				array(
					'tytul'        => 'Cena treningów samoobrony w Katowicach',
					'tekst'        => 'Ten sam Karnet obowiązuje we wszystkich Lokalizacjach. Na pierwszy trening przychodzicie bez opłat.',
					'linkStronaId' => \pw_page_id_by_path( 'cennik' ),
				)
			)
		),
		// 9 Jak wyglądają zajęcia (wariant A).
		9  => tekst_zdjecie(
			array(
				'nadtytul' => 'Na sali',
				'tytul'    => 'Jak przebiega trening w Katowicach?',
			),
			akapity(
				'Trening jest zaplanowany tak, żeby dziecko się zmęczyło, nauczyło czegoś konkretnego i wyszło z dobrym nastrojem.',
				'<strong>Start.</strong> Krótka zbiórka i przypomnienie tematu dnia, na przykład „bezpieczny przystanek” albo „gdy ktoś łapie za plecak”. Potem rozgrzewka z elementami zabawy i ćwiczeń reakcji.',
				'<strong>Technika.</strong> Pokazuję jedną umiejętność krok po kroku. Dzieci ćwiczą w parach, zmieniając się rolami, a ja poprawiam ustawienie, dystans i oddech. Starsze Grupy ćwiczą też w ruchu i ze zmęczeniem.',
				'<strong>Scenka.</strong> Przenosimy umiejętność do sytuacji z życia: przystanek, korytarz szkolny, ławka w parku. Dzieci uczą się, że pierwszym krokiem jest zawsze głos i dystans, a dopiero potem technika.',
				'<strong>Sprawność i wyciszenie.</strong> Kilka minut ćwiczeń siły i gibkości, a na koniec rozciąganie i krótka rozmowa. Dzieci mówią, co zapamiętały, a ja podpowiadam, o czym warto porozmawiać w domu.',
				'W Grupie ćwiczy maksymalnie [maksymalna liczba dzieci w Grupie] osób. Sprzęt treningowy, maty i ochraniacze są na miejscu.'
			)
		),
		// 10 Galeria.
		10 => sekcja(
			'light',
			naglowek( 'Zdjęcia z zajęć w Katowicach', 'Z treningów' ) . galeria()
		),
		// 11 Kafelki zalet.
		11 => sekcja(
			'base',
			naglowek( 'Co daje dziecku samoobrona w Katowicach', 'Efekty treningów', 'Umiejętności z sali przydają się w drodze do szkoły, na przerwie i w internecie.' )
				. kafelki_zdjec(
					array(
						array( 'Czujność w mieście', 'Dziecko uczy się podnosić wzrok znad telefonu i zauważać, co dzieje się wokół, na ulicy i w komunikacji.' ),
						array( 'Asertywność', 'Pewne „nie” i spokojne odejście to umiejętności, które ćwiczymy tak samo jak technikę.' ),
						array( 'Spokój w stresie', 'Ćwiczenia pod presją czasu uczą, jak oddychać i myśleć, gdy serce bije szybciej.' ),
						array( 'Siła i zwinność', 'Regularny trening poprawia kondycję, gibkość i koordynację, także na szkolnym WF.' ),
						array( 'Pewność siebie', 'Kiedy dziecko wie, co zrobić, łatwiej mu odezwać się w klasie i obronić swoje zdanie.' ),
						array( 'Odskocznia od nauki', 'Godzina ruchu w grupie rówieśników to dobra przerwa od lekcji, ekranów i presji ocen.' ),
					)
				)
		),
		// 12 CtaBar #2.
		12 => cta( 'Zapisz dziecko na trening próbny', 'W Katowicach są jeszcze wolne miejsca w Grupach: [informacja o wolnych miejscach lub usunąć zdanie].' ),
		// 13 Trener.
		13 => trener( 'Poznaj Trenera z Katowic' ),
		// 14 Najważniejsze informacje.
		14 => sekcja(
			'navy',
			naglowek( 'Treningi w Katowicach w pigułce', 'W pigułce' )
				. kafelki_ikon(
					array(
						array( 'gift', 'Pierwszy trening za darmo', 'Przyjdźcie na zajęcia próbne bez opłat. Uprzedź mnie tylko wcześniej, żebym przygotował miejsce w Grupie.' ),
						array( 'tytul' => 'Zapisy telefonicznie i mailowo' ) + kafelek_zapisy( 'Zadzwoń albo napisz e-mail z imieniem i wiekiem dziecka.' ),
						array(
							'ikona' => 'wallet',
							'tytul' => 'Cena',
							'tekst' => 'Karnety od [X] zł / mies., te same we wszystkich Lokalizacjach.',
							'akcje' => array(
								array(
									'typ'   => 'link',
									'tekst' => 'Zobacz Cennik',
									'url'   => '/cennik/',
								),
							),
						),
						array( 'user-check', 'Dla początkujących', 'Większość dzieci zaczyna od zera. Program prowadzi od podstaw, bez presji wyników.' ),
						array( 'calendar', 'Start w dowolnym momencie', 'Nie trzeba czekać na wrzesień. Dołączyć można w ciągu całego roku szkolnego.' ),
						array(
							'ikona' => 'clock',
							'tytul' => 'Częstotliwość',
							'tekst' => '[liczba] treningi w tygodniu po [czas treningu].',
							'akcje' => array(
								array(
									'typ'   => 'link',
									'tekst' => 'Sprawdź grafik zajęć',
									'url'   => '#grafik',
								),
							),
						),
						array( 'backpack', 'Co spakować?', 'Strój sportowy, wodę i [obuwie / bez obuwia na macie]. Ochraniacze i sprzęt są na sali.' ),
						array( 'shield-check', 'Ubezpieczenie', '[informacja o ubezpieczeniu NNW].' ),
						array( 'wallet', 'Multisport', '[czy honorujemy kartę Multisport i na jakich zasadach].' ),
					)
				)
		),
		// 15 FAQ.
		15 => sekcja(
			'base',
			naglowek( 'FAQ: samoobrona dla dzieci w Katowicach', 'Pytania i odpowiedzi', 'Odpowiedzi na pytania, które zadają rodzice z Katowic przed pierwszym treningiem.' )
				. faq(
					array(
						'Czy samoobrona pomoże dziecku, które samo wraca ze szkoły?' => 'Tak, to jeden z głównych celów zajęć. Ćwiczymy zachowanie na przystanku, w tramwaju i na ulicy: jak zachować dystans, kogo poprosić o pomoc i jak się uwolnić, gdy ktoś złapie za rękę lub plecak.',
						'Czy na zajęciach dzieci się biją?' => 'Nie. Ćwiczymy techniki w parach, w kontrolowanym tempie i z pełnym szacunkiem do partnera. Starsze Grupy mają elementy ćwiczeń z oporem, zawsze pod moim nadzorem i z ochraniaczami.',
						'Czy dziecko z niewielką kondycją da radę?' => 'Tak. Ćwiczenia dopasowuję do możliwości dziecka, a kondycja rośnie z treningu na trening. Nikt nie jest porównywany z innymi.',
						'Jak dojechać na zajęcia w Katowicach komunikacją miejską?' => '[linie i przystanki najbliżej Lokalizacji Katowice]. Pełny opis dojazdu i mapa są w Sekcji Lokalizacja na dole strony.',
						'Czy nastolatek może zacząć bez wcześniejszego sportu?' => 'Oczywiście. W Grupie młodzieżowej są osoby po kilku latach treningów i takie, które przyszły pierwszy raz. Początkujący dostają łatwiejsze warianty ćwiczeń.',
						'Czy uczycie bezpieczeństwa w internecie?' => 'Tak, w starszych Grupach rozmawiamy o nieprzyjemnych wiadomościach, presji w grupie i o tym, komu pokazać niepokojące treści. To krótkie rozmowy w ramach treningu, nie wykład.',
						'Moje dziecko ma ADHD lub trudność ze skupieniem. Czy to problem?' => '[stanowisko Trenera; propozycja: „Nie. Stały rytm zajęć i dużo ruchu często pomagają. Powiedz mi o tym przed pierwszym treningiem, żebym wiedział, jak najlepiej wesprzeć dziecko.”].',
						'Czy można odrobić opuszczony trening w innej Grupie lub Lokalizacji?' => '[zasada odrabiania zajęć, np. w innej Grupie w Katowicach lub w Chorzowie, jeśli są wolne miejsca].',
						'Czy zajęcia trwają przez cały rok?' => '[informacja o przerwie wakacyjnej, feriach zimowych w województwie śląskim i dniach wolnych].',
						'Jak szybko widać efekty?' => 'Pierwsze zmiany rodzice zauważają zwykle po kilku tygodniach: dziecko chętniej opowiada o zajęciach, pewniej się trzyma, lepiej śpi po treningu. Umiejętności techniczne utrwalają się po kilku miesiącach regularnych zajęć.',
					)
				)
		),
		// 16 CtaBar #3.
		16 => cta( 'Zostało Ci pytanie? Odpowiem', 'Zadzwoń lub napisz w sprawie zajęć w Katowicach.' ),
		// 17 Opinie.
		17 => sekcja(
			'light',
			naglowek( 'Opinie rodziców i młodzieży z Katowic', 'Opinie', 'Zrzuty prawdziwych opinii z Google i Facebooka, bez poprawek.', true )
				. \pw_pattern_block( 'pw/reviews' )
		),
		// 18 Grafik.
		18 => sekcja(
			'base',
			naglowek( 'Grafik zajęć dla dzieci w Katowicach', 'Grafik', 'Dni i godziny treningów w Katowicach według Grup. Pomogę dobrać Grupę przy zapisie.' )
				. \pw_pattern_block( 'pw/schedule', array( 'tryb' => 'jedna' ) ),
			'grafik'
		),
		// 19 Lokalizacja.
		19 => sekcja(
			'light',
			naglowek( 'Lokalizacja: sala treningowa w Katowicach', 'Jak dojechać' ) . \pw_pattern_block( 'pw/locations' )
		),
		// 20 Zobacz też.
		20 => sekcja(
			'base',
			naglowek( 'Sprawdź też inne zajęcia', 'Inne zajęcia' )
				. karty_ofert(
					array(
						PW_OFFER_PAGE_SLUGS[0] => array(
							'tytul'         => 'Samoobrona dla dzieci i młodzieży Chorzów',
							'tekst'         => 'Treningi grupowe w Chorzowie, w Grupach dobranych do wieku dziecka.',
							'przyciskTekst' => 'Zobacz ofertę',
						),
						PW_OFFER_PAGE_SLUGS[3] => array(
							'tytul'         => 'Treningi indywidualne dla dzieci, Katowice i Chorzów',
							'tekst'         => 'Zajęcia jeden na jeden w tempie dopasowanym do dziecka.',
							'przyciskTekst' => 'Zobacz ofertę',
						),
						PW_OFFER_PAGE_SLUGS[4] => array(
							'tytul'         => 'Zajęcia w przedszkolach, Katowice',
							'tekst'         => 'Zajęcia ruchowe z elementami bezpieczeństwa dla przedszkolaków, prowadzone na miejscu.',
							'przyciskTekst' => 'Zobacz ofertę',
						),
					)
				)
		),
		// 21 CtaBar końcowy.
		21 => cta( 'Przyjdźcie na bezpłatny trening w Katowicach', 'Jeden telefon lub e-mail i dziecko może zacząć jeszcze w tym tygodniu.' ),
	)
);
