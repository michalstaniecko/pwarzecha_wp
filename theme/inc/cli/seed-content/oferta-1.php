<?php
/**
 * Seed content (#93): Samoobrona dla dzieci i młodzieży Chorzów – Strona oferty 1/6, texts from #31 (comment 1/6).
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
				'nadtytul' => 'Treningi grupowe · Chorzów',
				'tytul'    => 'Samoobrona dla dzieci i młodzieży w Chorzowie',
				'lead'     => 'Regularne treningi, na których Twoje dziecko uczy się pewnie stawiać granice, unikać konfliktów i bezpiecznie reagować, gdy ktoś przekracza jego przestrzeń. Ruch, zabawa i konkretne umiejętności w grupach dobranych do wieku, blisko domu.',
			)
		),
		// 2 Kontakt.
		2  => sekcja(
			'light',
			naglowek( 'Zapisz dziecko na bezpłatny trening w Chorzowie', 'Zapisy · Chorzów', 'Zadzwoń albo napisz, a ja dobiorę Grupę do wieku dziecka i podam termin najbliższych zajęć. Odpowiadam tego samego dnia.' )
				. \pw_pattern_block( 'pw/contact' )
		),
		// 3 Film.
		3  => sekcja(
			'base',
			naglowek( 'Tak wyglądają zajęcia samoobrony dla dzieci w Chorzowie', 'Zobacz trening', 'Trzy minuty z prawdziwego treningu: rozgrzewka w formie zabawy, ćwiczenia w parach i chwila na rozmowę o tym, jak zachować się w trudnej sytuacji.' )
				. \pw_pattern_block(
					'pw/video',
					array(
						'tytul' => 'Trening samoobrony dla dzieci, Chorzów',
						'meta'  => 'YouTube · [czas trwania]',
					)
				)
		),
		// 4 Opis oferty.
		4  => tekst_zdjecie(
			array(
				'nadtytul' => 'Samoobrona dla dzieci · Chorzów',
				'tytul'    => 'Zajęcia, po których dziecko czuje się pewniej',
			),
			akapity(
				'Samoobrona dla dzieci to coś więcej niż nauka kilku chwytów. Na treningach w Chorzowie uczymy przede wszystkim tego, jak nie dopuścić do niebezpiecznej sytuacji: jak rozpoznać, że ktoś przekracza granice, jak powiedzieć głośne i stanowcze „nie”, jak odejść i gdzie szukać pomocy. Techniki fizyczne są ostatnim krokiem, a nie pierwszym.',
				'Dzieci przychodzą do nas z różnych powodów. Jedne są nieśmiałe i potrzebują odwagi, żeby zabrać głos na przerwie. Inne mają mnóstwo energii i szukają miejsca, w którym mogą ją dobrze spożytkować. Jeszcze inne mają za sobą przykrą sytuację w szkole albo na podwórku. Na sali każde z nich dostaje to samo: jasne zasady, uważnego Trenera i grupę rówieśników, z którymi łatwo się zaprzyjaźnić.',
				'Treningi prowadzę w Chorzowie w [nazwa obiektu, adres Lokalizacji Chorzów], więc wiele dzieci ma na zajęcia kilka minut z domu lub ze szkoły. To ważne, bo regularność daje największe efekty: dwa treningi w tygodniu przez kilka miesięcy zmieniają postawę, koordynację i sposób, w jaki dziecko mówi o sobie.',
				'Zajęcia odbywają się w Grupach dobranych do wieku: [nazwy i przedziały wiekowe Grup w Chorzowie]. Dzięki temu ćwiczenia, język i tempo pasują do etapu rozwoju dziecka, a starsi nie nudzą się przy zabawach dla maluchów.'
			)
		),
		// 5 Program ×3.
		5  => array(
			tekst_zdjecie(
				array(
					'tlo'      => 'light',
					'media'    => 'lewo',
					'nadtytul' => 'Grupa młodsza · Chorzów',
					'tytul'    => 'Samoobrona dla młodszych dzieci w Chorzowie',
				),
				\pw_pattern_paragraph( '[Grupa, np. dzieci 6–9 lat]', 'is-style-badge-quiet' )
					. akapity(
						'Najmłodsi uczą się przez zabawę. Każdy trening ma swój temat, na przykład „mój bezpieczny dystans” albo „jak wołać o pomoc”, i wraca do niego w grach ruchowych, ćwiczeniach w parach i krótkich scenkach. Dziecko nie musi siedzieć w miejscu i słuchać długich wyjaśnień, bo większość nauki dzieje się w ruchu.',
						'W tej Grupie pracujemy nad:'
					)
					. \pw_pattern_list(
						array(
							'koordynacją, równowagą i bezpiecznym upadaniem na macie,',
							'głośnym, pewnym głosem i postawą „stop”,',
							'prostymi uwolnieniami z chwytu za rękę lub ubranie,',
							'zasadami: kogo prosić o pomoc, kiedy uciekać, czego nie robić,',
							'współpracą w parach i szacunkiem do kolegów.',
						),
						'',
						true
					)
					. akapity( 'Zajęcia trwają [czas treningu] i kończą się krótką rozmową, w której dzieci mówią, czego się nauczyły. Rodzic wie, o co zapytać w domu.' )
			),
			tekst_zdjecie(
				array(
					'tlo'      => 'base',
					'media'    => 'prawo',
					'nadtytul' => 'Grupa starsza · Chorzów',
					'tytul'    => 'Treningi dla starszych dzieci: pewność w szkole',
				),
				\pw_pattern_paragraph( '[Grupa, np. dzieci 10–13 lat]', 'is-style-badge-quiet' )
					. akapity(
						'Starsze dzieci coraz częściej same wracają ze szkoły, jeżdżą na zajęcia dodatkowe i spędzają czas z kolegami bez dorosłych. Na treningach przygotowujemy je na sytuacje, które naprawdę mogą się zdarzyć: zaczepki, przepychanki, presję grupy, nieprzyjemne wiadomości w telefonie.',
						'Program dla tej Grupy obejmuje:'
					)
					. \pw_pattern_list(
						array(
							'uwolnienia z chwytów, obejmowań i przytrzymań,',
							'utrzymanie dystansu i bezpieczne wycofanie się,',
							'asertywną rozmowę i deeskalację konfliktu słowami,',
							'zasady bezpieczeństwa w drodze do szkoły i w sieci,',
							'ćwiczenia siły, szybkości i wytrzymałości dopasowane do wieku.',
						),
						'',
						true
					)
					. akapity( 'Duży nacisk kładę na odpowiedzialność. Dzieci wiedzą, że to, czego uczą się na sali, służy do obrony, a nie do pokazywania się na podwórku. Ta zasada wraca na każdym treningu.' )
			),
			tekst_zdjecie(
				array(
					'tlo'      => 'light',
					'media'    => 'lewo',
					'nadtytul' => 'Młodzież · Chorzów',
					'tytul'    => 'Samoobrona dla młodzieży w Chorzowie',
				),
				\pw_pattern_paragraph( '[Grupa, np. młodzież 14–17 lat]', 'is-style-badge-quiet' )
					. akapity(
						'Nastolatki potrzebują treningu, który traktuje je poważnie. W Grupie młodzieżowej ćwiczymy techniki bardziej złożone, w szybszym tempie i z większą intensywnością, ale zasada zostaje ta sama: najlepsza obrona to uniknięcie zagrożenia.',
						'Młodzież pracuje nad:'
					)
					. \pw_pattern_list(
						array(
							'reakcją pod presją czasu i w stresie,',
							'obroną przed chwytami, popchnięciami i próbą przytrzymania przy ścianie,',
							'świadomością otoczenia w komunikacji miejskiej, na imprezie, po zmroku,',
							'granicami w relacjach i reagowaniem, gdy krzywda dzieje się komuś obok,',
							'kondycją i sprawnością, które przydają się też w innych sportach.',
						),
						'',
						true
					)
					. akapity( 'Dla wielu nastolatków trening to także odskocznia od ekranu i nauki. Wychodzą z sali zmęczeni, ale spokojniejsi i bardziej pewni siebie.' )
			),
		),
		// 6 CtaBar #1.
		6  => cta( 'Pierwszy trening jest bezpłatny', 'Przyjdźcie na zajęcia w Chorzowie i sprawdźcie, czy to miejsce dla Twojego dziecka.' ),
		// 7 Wartości.
		7  => tekst_zdjecie(
			array(
				'nadtytul' => 'Nasze zasady',
				'tytul'    => 'Uczymy bezpieczeństwa, a nie walki',
				'lead'     => 'Rodzice często pytają, czy samoobrona nie zrobi z dziecka zadziory. Oto jasna odpowiedź, czego na treningach unikamy, a co robimy.',
			),
			checklista(
				array(
					'zachęcania do bójek i „sprawdzania się”,',
					'zawstydzania dziecka przy grupie,',
					'ćwiczeń ponad siły i możliwości wieku,',
					'techniki bez wyjaśnienia, po co jest,',
					'rywalizacji, w której liczy się tylko wygrana.',
				),
				array(
					'uczymy unikać konfliktu i prosić o pomoc,',
					'chwalimy wysiłek, nie tylko efekt,',
					'dobieramy ćwiczenia do wieku i kondycji,',
					'tłumaczymy, kiedy i po co użyć techniki,',
					'budujemy grupę, w której wszyscy się wspierają.',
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
					'tytul'        => 'Ile kosztują treningi w Chorzowie?',
					'tekst'        => 'Karnety są wspólne dla wszystkich Lokalizacji, a pierwszy trening jest bezpłatny.',
					'linkStronaId' => \pw_page_id_by_path( 'cennik' ),
				)
			)
		),
		// 9 Jak wyglądają zajęcia (wariant A).
		9  => tekst_zdjecie(
			array(
				'nadtytul' => 'Krok po kroku',
				'tytul'    => 'Jak wygląda trening samoobrony dla dzieci?',
			),
			akapity(
				'Każdy trening ma stały rytm, dzięki któremu dzieci szybko czują się na sali pewnie.',
				'<strong>Powitanie i rozgrzewka.</strong> Zaczynamy od zbiórki i krótkiego przypomnienia zasad. Rozgrzewka to zwykle gra ruchowa: berek, wyścigi, ćwiczenia z piłką. Dzieci się rozruszają i od razu wchodzą w grupę.',
				'<strong>Część główna.</strong> Uczymy jednej lub dwóch umiejętności, na przykład uwolnienia z chwytu albo utrzymania dystansu. Najpierw pokazuję, potem dzieci ćwiczą w parach, a ja podchodzę do każdej pary i poprawiam. Na koniec sprawdzamy umiejętność w krótkiej scence z życia.',
				'<strong>Sprawność.</strong> Kilka minut ćwiczeń siły, skoczności i równowagi, zawsze w formie, która daje dzieciom satysfakcję, a nie zniechęca.',
				'<strong>Podsumowanie.</strong> Siadamy w kole i rozmawiamy: czego się dziś nauczyliśmy, kiedy to może się przydać, co zrobić, jeśli ktoś na nas krzyczy albo nas popycha. Rodzice odbierający dzieci często słyszą tę rozmowę w drodze do szatni.',
				'Na sali obowiązują proste zasady: słuchamy Trenera, dbamy o partnera, nie ćwiczymy technik poza treningiem „na kolegach”. Grupy liczą do [maksymalna liczba dzieci w Grupie] osób, żebym mógł poświęcić uwagę każdemu dziecku.'
			)
		),
		// 10 Galeria.
		10 => sekcja(
			'light',
			naglowek( 'Zdjęcia z treningów w Chorzowie', 'Z naszej sali' ) . galeria()
		),
		// 11 Kafelki zalet.
		11 => sekcja(
			'base',
			naglowek( 'Korzyści z treningów samoobrony dla dzieci', 'Co zyskuje dziecko', 'Efekty widać nie tylko na sali. Rodzice mówią o nich najczęściej po kilku tygodniach regularnych zajęć.' )
				. kafelki_zdjec(
					array(
						array( 'Pewność siebie', 'Dziecko, które wie, jak zareagować, mniej się boi. Łatwiej mu zabrać głos w klasie i postawić granicę rówieśnikom.' ),
						array( 'Bezpieczne zachowania', 'Uczymy rozpoznawać zagrożenie, unikać go i szukać pomocy, zanim dojdzie do konfliktu.' ),
						array( 'Sprawność i koordynacja', 'Siła, równowaga i szybkość budowane w zabawie przydają się w każdym sporcie i na szkolnym WF.' ),
						array( 'Dyscyplina i skupienie', 'Jasne zasady i stały rytm treningu uczą słuchania, cierpliwości i kończenia tego, co się zaczęło.' ),
						array( 'Nowe przyjaźnie', 'W Grupie ćwiczą dzieci z różnych szkół i podwórek. Wspólny wysiłek szybko łączy.' ),
						array( 'Mniej ekranu, więcej ruchu', 'Dwa treningi w tygodniu to regularna dawka ruchu i dobry powód, by odłożyć telefon.' ),
					)
				)
		),
		// 12 CtaBar #2.
		12 => cta( 'Sprawdź zajęcia bez zobowiązań', 'Pierwszy trening w Chorzowie jest bezpłatny: dziecko poznaje Grupę, a Ty widzisz, jak pracujemy.' ),
		// 13 Trener.
		13 => trener( 'Kto prowadzi treningi w Chorzowie?' ),
		// 14 Najważniejsze informacje.
		14 => sekcja(
			'navy',
			naglowek( 'Najważniejsze informacje o zajęciach w Chorzowie', 'W skrócie' )
				. kafelki_ikon(
					array(
						array( 'gift', 'Pierwszy trening bezpłatny', 'Przyjdźcie na zajęcia próbne bez opłat i bez zobowiązań. Wystarczy wcześniej zadzwonić lub napisać.' ),
						kafelek_zapisy( 'Zadzwoń lub napisz e-mail. Dobiorę Grupę i podam termin pierwszego treningu.' ),
						array(
							'ikona' => 'wallet',
							'tytul' => 'Ile to kosztuje?',
							'tekst' => 'Karnety od [X] zł / mies., wspólne dla wszystkich Lokalizacji.',
							'akcje' => array(
								array(
									'typ'   => 'link',
									'tekst' => 'Zobacz Cennik',
									'url'   => '/cennik/',
								),
							),
						),
						array( 'user-check', 'Bez doświadczenia', 'Nie trzeba nic umieć ani mieć kondycji. Zaczynamy od podstaw, w tempie dziecka.' ),
						array( 'calendar', 'Kiedy dołączyć?', 'Do Grupy można dołączyć w każdym momencie roku szkolnego, jeśli są wolne miejsca.' ),
						array(
							'ikona' => 'clock',
							'tytul' => 'Jak często?',
							'tekst' => '[liczba] treningi w tygodniu po [czas treningu].',
							'akcje' => array(
								array(
									'typ'   => 'link',
									'tekst' => 'Sprawdź grafik zajęć',
									'url'   => '#grafik',
								),
							),
						),
						array( 'backpack', 'Co zabrać?', 'Wygodny strój sportowy, butelkę wody i [obuwie / bez obuwia na macie]. Resztę sprzętu zapewniamy.' ),
						array( 'shield-check', 'Ubezpieczenie', '[informacja o ubezpieczeniu NNW: czy jest w cenie / czy wymagane od rodzica].' ),
						array( 'wallet', 'Multisport', '[czy honorujemy kartę Multisport i na jakich zasadach].' ),
					)
				)
		),
		// 15 FAQ.
		15 => sekcja(
			'base',
			naglowek( 'FAQ: samoobrona dla dzieci w Chorzowie', 'Pytania rodziców', 'Zebraliśmy pytania, które najczęściej słyszę od rodziców z Chorzowa. Jeśli Twojego tu nie ma, zadzwoń.' )
				. faq(
					array(
						'Od jakiego wieku dziecko może trenować samoobronę w Chorzowie?' => 'Przyjmujemy dzieci od [minimalny wiek] lat. Najmłodsi ćwiczą w Grupie [nazwa Grupy], gdzie nauka odbywa się głównie przez zabawę. Jeśli nie wiesz, czy dziecko jest gotowe, przyjdźcie na bezpłatny trening próbny, wtedy razem ocenimy.',
						'Czy dziecko nie stanie się bardziej agresywne?' => 'Nie. Od pierwszego treningu uczymy, że technik używamy tylko do obrony, a najlepszym rozwiązaniem jest uniknięcie konfliktu. Rodzice częściej obserwują coś odwrotnego: dziecko jest spokojniejsze, bo nie musi niczego udowadniać.',
						'Moje dziecko jest nieśmiałe. Czy sobie poradzi?' => 'Tak, i właśnie dla takich dzieci zajęcia bywają najcenniejsze. Nikogo nie zmuszam do ćwiczeń przed całą Grupą. Pozwalam najpierw popatrzeć, potem dołączyć w parze z kimś życzliwym.',
						'Ile trwa trening i jak często się odbywa?' => 'Trening trwa [czas treningu], a Grupa ćwiczy [liczba] razy w tygodniu. Aktualne dni i godziny znajdziesz w Grafiku poniżej.',
						'Gdzie dokładnie odbywają się zajęcia w Chorzowie?' => 'W [nazwa obiektu], [adres Lokalizacji Chorzów]. [Krótka informacja o wejściu i parkowaniu.] Dokładny dojazd jest w Sekcji Lokalizacja na dole strony.',
						'Czy rodzic może zostać na treningu?' => '[zasada Trenera: np. na pierwszym treningu tak, później zachęcamy do odbioru po zajęciach, żeby dziecko skupiło się na Grupie].',
						'Co, jeśli dziecko opuści kilka treningów?' => 'Nic się nie stanie. Program wraca do najważniejszych umiejętności co kilka tygodni, więc dziecko szybko nadrobi. [Zasada odrabiania zajęć, jeśli jest.]',
						'Czy dziecko może trenować, jeśli ma problemy zdrowotne?' => 'Przy przeciwwskazaniach do wysiłku poproś o zgodę lekarza. O alergiach, astmie czy innych sprawach zdrowotnych powiedz mi przed pierwszym treningiem, dopasuję ćwiczenia.',
						'Czy rodzeństwo ma zniżkę?' => '[informacja o zniżce dla rodzeństwa lub jej braku; szczegóły w Cenniku].',
						'Czy treningi odbywają się w wakacje i ferie?' => '[informacja o zajęciach w wakacje, ferie i dni wolne od szkoły].',
					)
				)
		),
		// 16 CtaBar #3.
		16 => cta( 'Masz pytanie? Zadzwoń lub napisz', 'Odpowiem i pomogę wybrać Grupę dla Twojego dziecka w Chorzowie.' ),
		// 17 Opinie.
		17 => sekcja(
			'light',
			naglowek( 'Co mówią rodzice z Chorzowa', 'Opinie', 'Prawdziwe opinie rodziców i podopiecznych, przepisane z Google i Facebooka.', true )
				. \pw_pattern_block( 'pw/reviews' )
		),
		// 18 Grafik.
		18 => sekcja(
			'base',
			naglowek( 'Kiedy są treningi w Chorzowie?', 'Grafik', 'Wybierz Grupę według wieku dziecka. Jeśli nie wiesz, która będzie najlepsza, zapytaj przy zapisie.' )
				. \pw_pattern_block( 'pw/schedule', array( 'tryb' => 'jedna' ) ),
			'grafik'
		),
		// 19 Lokalizacja.
		19 => sekcja(
			'light',
			naglowek( 'Gdzie trenujemy w Chorzowie', 'Dojazd' ) . \pw_pattern_block( 'pw/locations' )
		),
		// 20 Zobacz też.
		20 => sekcja(
			'base',
			naglowek( 'Zobacz też inne treningi', 'Inne zajęcia' )
				. karty_ofert(
					array(
						PW_OFFER_PAGE_SLUGS[1] => array(
							'tytul'         => 'Samoobrona dla dzieci i młodzieży Katowice',
							'tekst'         => 'Treningi grupowe dla dzieci i młodzieży w Katowicach, w Grupach według wieku.',
							'przyciskTekst' => 'Zobacz ofertę',
						),
						PW_OFFER_PAGE_SLUGS[3] => array(
							'tytul'         => 'Treningi indywidualne dla dzieci, Chorzów i Katowice',
							'tekst'         => 'Zajęcia jeden na jeden dla dziecka, które potrzebuje więcej uwagi albo szybszych postępów.',
							'przyciskTekst' => 'Zobacz ofertę',
						),
						PW_OFFER_PAGE_SLUGS[5] => array(
							'tytul'         => 'Zajęcia z samoobrony w szkołach, Chorzów',
							'tekst'         => 'Warsztaty i zajęcia dla klas oraz instytucji prowadzone na miejscu.',
							'przyciskTekst' => 'Zobacz ofertę',
						),
					)
				)
		),
		// 21 CtaBar końcowy.
		21 => cta( 'Zacznij od bezpłatnego treningu w Chorzowie', 'Zadzwoń lub napisz, a w najbliższym tygodniu dziecko może być już na macie.' ),
	)
);
