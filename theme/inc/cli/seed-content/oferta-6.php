<?php
/**
 * Seed content (#93): Zajęcia z samoobrony dla dzieci (szkoły i instytucje) – Strona oferty 6/6,
 * texts from #31 (comment 6/6).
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
				'nadtytul'     => 'Szkoły i instytucje · Chorzów · Katowice',
				'tytul'        => 'Zajęcia z samoobrony dla dzieci w szkołach i instytucjach',
				'lead'         => 'Prowadzę warsztaty i cykle zajęć z samoobrony dla uczniów klas 1–8, świetlic i placówek pracujących z dziećmi. Uczniowie ćwiczą, jak unikać zagrożeń, stawiać granice i skutecznie prosić o pomoc.',
				'ctaTekst'     => 'Zapytaj o warsztat dla szkoły',
				'linijkaTekst' => 'Pierwsze zajęcia pokazowe są bezpłatne',
			)
		),
		// 2 Kontakt.
		2  => sekcja(
			'light',
			naglowek( 'Porozmawiajmy o zajęciach w Waszej szkole', 'Kontakt dla placówek', 'Zadzwoń lub napisz e-mail – opisz krótko, dla których klas szukasz zajęć i w jakiej formie. Przygotuję propozycję programu i wycenę.' )
				. \pw_pattern_block( 'pw/contact' )
		),
		// 3 Film.
		3  => sekcja(
			'base',
			naglowek( 'Tak wygląda warsztat samoobrony w szkole', 'Zobacz warsztat', 'Fragment zajęć z klasą [4] w szkole podstawowej: postawa, głos, uwolnienie z chwytu.' )
				. \pw_pattern_block(
					'pw/video',
					array(
						'tytul' => 'Warsztat samoobrony dla uczniów – fragment',
						'meta'  => 'YouTube · [czas]',
					)
				)
		),
		// 4 Opis oferty.
		4  => tekst_zdjecie(
			array(
				'nadtytul' => 'Profilaktyka w praktyce',
				'tytul'    => 'Samoobrona w szkole jako lekcja bezpieczeństwa',
				'lead'     => 'Pogadanka o bezpieczeństwie trwa kwadrans i szybko się zaciera. Ćwiczenie, w którym uczeń sam stawia granicę, zostaje w pamięci na długo.',
			),
			akapity(
				'Wiele szkół ma w programie wychowawczo-profilaktycznym tematy takie jak bezpieczna droga do szkoły, przemoc rówieśnicza czy zachowanie wobec obcych. Moje zajęcia pozwalają przejść od rozmowy do działania. Uczniowie nie tylko słyszą, że w trudnej sytuacji trzeba odejść i poszukać pomocy – ćwiczą to w ruchu, w parach i w scenkach, aż reakcja staje się naturalna.',
				'Samoobrona, której uczę, to w 90% świadomość i komunikacja, a w 10% proste techniki fizyczne. Uczniowie poznają zasadę „zauważ – oddal się – powiedz”, ćwiczą pewną postawę i stanowczy głos, a starsze klasy uczą się uwolnień z chwytów i bezpiecznego upadania. Nie ma tu sparingów ani rywalizacji. Jest za to dużo ruchu, który dzieci po prostu lubią.',
				'Prowadzę zajęcia w szkołach i instytucjach w Chorzowie, Katowicach i [okolicznych miastach – do potwierdzenia]. Mogą mieć formę jednorazowego warsztatu dla klasy, cyklu zajęć pozalekcyjnych przez cały semestr albo punktu programu szkolnego dnia bezpieczeństwa. Program każdorazowo uzgadniam z dyrekcją lub pedagogiem, żeby uzupełniał to, co szkoła już robi.'
			)
		),
		// 5 Program (klasy 1–3, 4–6, 7–8).
		5  => array(
			tekst_zdjecie(
				array(
					'tlo'      => 'light',
					'media'    => 'lewo',
					'nadtytul' => 'Program zajęć',
					'tytul'    => 'Zajęcia z samoobrony dla klas 1–3',
					'lead'     => 'Zabawa ruchowa, proste zasady i dużo powtórzeń.',
				),
				akapity(
					'Najmłodsi uczniowie uczą się przez ruch i zabawę. Ćwiczymy bezpieczne upadki w przód i w tył, utrzymywanie równowagi przy popchnięciu oraz pewną postawę z rękami przed sobą. Każde ćwiczenie łączę z sytuacją znaną z codzienności: ktoś zabiera plecak w szatni, ktoś obcy zagaduje przy bramie szkoły, ktoś nie przestaje szarpać za kurtkę.',
					'Uczniowie klas 1–3 ćwiczą też komunikację: głośne „nie”, „zostaw mnie”, „pomocy!” i to, do kogo w szkole i poza nią mogą się zwrócić. Uczymy numeru alarmowego 112 i tego, jak podać dyspozytorowi swoje imię i miejsce, w którym się jest.'
				)
			),
			tekst_zdjecie(
				array(
					'tlo'   => 'base',
					'media' => 'prawo',
					'tytul' => 'Warsztaty samoobrony dla klas 4–6',
					'lead'  => 'Więcej techniki i rozmowy o sytuacjach z życia szkoły.',
				),
				akapity(
					'W klasach 4–6 wprowadzam uwolnienia z najczęstszych chwytów: za nadgarstek, za ubranie, za plecak. Uczniowie ćwiczą w parach, z naciskiem na kontrolę i szacunek do partnera. Dużą część zajęć zajmują scenki: jak zareagować, gdy grupa starszych uczniów zaczepia na korytarzu, jak odejść od konfliktu bez utraty twarzy, jak pomóc koledze, któremu dzieje się krzywda.',
					'To wiek, w którym coraz więcej spraw przenosi się do telefonu, dlatego na życzenie szkoły dodaję krótki moduł o bezpieczeństwie w sieci i o tym, dlaczego nie umawia się z osobą poznaną w internecie. [Moduł do potwierdzenia przez Trenera].'
				)
			),
			tekst_zdjecie(
				array(
					'tlo'   => 'light',
					'media' => 'lewo',
					'tytul' => 'Samoobrona dla uczniów klas 7–8',
					'lead'  => 'Odpowiedzialność, granice i realne scenariusze.',
				),
				akapity(
					'Starsi uczniowie są gotowi na poważniejszą rozmowę. Omawiamy, jak rozpoznać sytuację, która może się źle skończyć, i jak z niej wyjść, zanim dojdzie do konfrontacji: droga powrotna wieczorem, impreza, grupa obcych osób na przystanku. Ćwiczymy uwolnienia z chwytów, obronę przed popchnięciem i przewróceniem oraz utrzymanie dystansu.',
					'Ważnym tematem są granice prawne: kiedy obrona jest konieczna, a kiedy staje się przekroczeniem. Mówimy też o roli świadka – o tym, jak skutecznie zareagować na przemoc wobec innych i jak bezpiecznie wezwać pomoc. Zajęcia dla tej grupy dobrze sprawdzają się jako warsztat w ramach tygodnia profilaktyki przed wakacjami.'
				)
			),
		),
		// 6 CtaBar #1.
		6  => cta( 'Zaplanuj warsztat na ten semestr', 'Terminy w szkołach rezerwuję z wyprzedzeniem – najlepiej zadzwonić kilka tygodni wcześniej.' ),
		// 7 Wartości.
		7  => tekst_zdjecie(
			array(
				'nadtytul' => 'Nasze zasady',
				'tytul'    => 'Samoobrona w szkole bez przemocy i rywalizacji',
				'lead'     => 'Dyrektorzy i rodzice słusznie pytają, czy takie zajęcia nie zachęcą do bójek. Pracuję tak, żeby było odwrotnie.',
			),
			checklista(
				array(
					'sparingów i walk o wygraną',
					'technik uderzeń w głowę',
					'nagradzania siły zamiast rozsądku',
					'scenariuszy, które straszą uczniów',
					'ćwiczeń bez nadzoru i kontroli',
				),
				array(
					'uczymy unikać konfliktu i odchodzić',
					'ćwiczymy w parach z kontrolą siły',
					'rozmawiamy o granicach prawnych obrony',
					'uczymy reagować jako świadek',
					'dopasowujemy program do wieku klasy',
				),
				'Czego unikamy',
				'Co robimy'
			)
		),
		// 8 Teaser ceny – not on this page.
		8  => false,
		// 9 Formy współpracy (variant B).
		9  => sekcja(
			'base',
			naglowek( 'Warsztat, cykl zajęć albo wydarzenie', 'Formy współpracy', 'Dobieramy formę do potrzeb placówki, budżetu i planu lekcji.' )
				. kafelki_ikon(
					array(
						array( 'calendar', 'Cykl zajęć pozalekcyjnych', 'Stałe zajęcia [raz w tygodniu] przez semestr lub cały rok szkolny, dla chętnych uczniów lub wybranej klasy.' ),
						array( 'backpack', 'Warsztat dla klasy', 'Jednorazowe zajęcia [90 minut / 2 godziny lekcyjne] w ramach godziny wychowawczej lub tygodnia profilaktyki.' ),
						array( 'user-check', 'Dzień bezpieczeństwa i pikniki', 'Pokazy i stacje ćwiczeń dla większej grupy dzieci podczas szkolnych wydarzeń, festynów i dni otwartych.' ),
						array(
							'ikona' => 'map-pin',
							'tytul' => 'Świetlice, domy kultury, fundacje',
							'tekst' => 'Zajęcia dla placówek pozaszkolnych, półkolonii i projektów finansowanych z grantów.',
							'akcje' => array( array( 'typ' => 'telefon' ) ),
						),
					),
					'4'
				)
		),
		// 10 Galeria.
		10 => sekcja(
			'light',
			naglowek( 'Zdjęcia z zajęć w szkołach i placówkach', 'Z warsztatów' ) . galeria()
		),
		// 11 Kafelki zalet.
		11 => sekcja(
			'base',
			naglowek( 'Dlaczego szkoły zapraszają zajęcia z samoobrony', 'Korzyści', 'Zajęcia wspierają program wychowawczo-profilaktyczny i dają uczniom umiejętności, których nie da się nauczyć z tablicy.' )
				. kafelki_zdjec(
					array(
						array( 'Profilaktyka przemocy', 'Uczniowie ćwiczą reagowanie na zaczepki i przemoc rówieśniczą – jako osoby zagrożone i jako świadkowie.' ),
						array( 'Asertywność i granice', 'Stanowczy głos i postawa pomagają uczniom mówić „nie” także w sytuacjach bez kontaktu fizycznego.' ),
						array( 'Bezpieczna droga do szkoły', 'Uczniowie wiedzą, jak zachować się wobec obcych, gdzie szukać pomocy i jak wezwać 112.' ),
						array( 'Integracja klasy', 'Ćwiczenia w parach i grupach uczą współpracy i zaufania, a wychowawca widzi klasę w nowej sytuacji.' ),
						array( 'Ruch zamiast ławki', 'Godzina aktywności fizycznej, na której nikt nie siedzi z boku – także uczniowie, którzy nie lubią WF.' ),
						array( 'Gotowy temat na wydarzenie', 'Pokaz samoobrony to atrakcyjny punkt dnia otwartego, pikniku lub tygodnia profilaktyki.' ),
					)
				)
		),
		// 12 CtaBar #2.
		12 => cta( 'Przygotuję program dla Waszej klasy', 'Napisz, z jakim problemem mierzy się szkoła, a dobiorę tematy warsztatu.' ),
		// 13 Trener.
		13 => trener( 'Kto prowadzi warsztaty w szkołach' ),
		// 14 Bezpieczeństwo i formalności (6 tiles, no „Jak się zapisać?” in the ticket).
		14 => sekcja(
			'navy',
			naglowek( 'Bezpieczeństwo i formalności po mojej stronie', 'Dla dyrekcji', 'Wiem, czego wymaga szkoła od osoby prowadzącej zajęcia z dziećmi.' )
				. kafelki_ikon(
					array(
						array( 'shield-check', 'Ubezpieczenie OC', '[Posiadam polisę OC instruktora – potwierdzić]; kopię przekazuję przed zajęciami.' ),
						array( 'file-text', 'Ochrona małoletnich', '[Informacja z KRK i z Rejestru Sprawców – potwierdzić]; stosuję standardy ochrony małoletnich szkoły.' ),
						array( 'receipt', 'Umowa i faktura', '[Umowa z placówką, faktura lub rachunek – potwierdzić formę]. Cena ustalana indywidualnie.' ),
						array( 'user-check', 'Liczebność grupy', 'Warsztat do [jednej klasy, ok. 25 osób]; większe grupy dzielimy. Nauczyciel jest na sali.' ),
						array( 'clock', 'Czas trwania', 'Warsztat [90 minut], zajęcia w cyklu [60 minut]. Dopasuję się do dzwonków.' ),
						array( 'backpack', 'Sala i sprzęt', 'Wystarczy sala gimnastyczna lub większa sala. Maty i sprzęt przywożę ze sobą.' ),
					)
				)
		),
		// 15 FAQ.
		15 => sekcja(
			'base',
			naglowek( 'Pytania o warsztaty samoobrony dla szkół', 'Pytania i odpowiedzi', 'Najczęstsze pytania dyrektorów, pedagogów i organizatorów zajęć dla dzieci.' )
				. faq(
					array(
						'Dla jakich klas prowadzi Pan zajęcia?' => 'Dla uczniów klas 1–8 szkoły podstawowej. Program różni się w zależności od wieku: młodsze klasy uczą się przez zabawę, starsze pracują na scenkach i realnych scenariuszach. [Szkoły średnie – potwierdzić, czy w ofercie].',
						'Czy zajęcia można sfinansować z budżetu profilaktyki albo z rady rodziców?' => 'Tak, szkoły często finansują warsztaty z tych źródeł albo z projektów i grantów. Wystawiam [fakturę / rachunek – potwierdzić] na placówkę lub radę rodziców.',
						'Ile kosztuje warsztat lub cykl zajęć?' => 'Cena zależy od formy (warsztat, cykl, wydarzenie), liczby grup i dojazdu. [Orientacyjna cena warsztatu – uzupełnić lub usunąć]. Wycenę przygotuję po krótkiej rozmowie.',
						'Czy warsztat wpisuje się w program wychowawczo-profilaktyczny szkoły?' => 'Tak. Zajęcia dotyczą bezpieczeństwa, przeciwdziałania przemocy i asertywności. Przed warsztatem ustalam z pedagogiem, które tematy są dla klasy najważniejsze, i [na życzenie przygotowuję krótki opis zajęć do dokumentacji – potwierdzić].',
						'Czy po zajęciach uczniowie nie będą częściej się bić?' => 'Uczymy, że najlepszą obroną jest unikanie konfliktu i odejście. Nie ma sparingów ani technik uderzeń w głowę. Uczniowie, którzy czują się pewniej, rzadziej szukają zaczepki.',
						'Jakie dokumenty przedstawia Trener przed zajęciami?' => '[Do potwierdzenia: informacja z Krajowego Rejestru Karnego, wydruk z Rejestru Sprawców Przestępstw na Tle Seksualnym, polisa OC, uprawnienia instruktorskie]. Zapoznaję się ze standardami ochrony małoletnich szkoły.',
						'Czy nauczyciel musi być obecny na sali?' => 'Tak, proszę o obecność wychowawcy lub nauczyciela. Zna uczniów, pomaga w organizacji i może później wracać do tematów z warsztatu na godzinie wychowawczej.',
						'Co z uczniami z niepełnosprawnościami lub zwolnionymi z WF?' => 'Każde ćwiczenie można dostosować, a część zajęć to rozmowa i scenki bez wysiłku fizycznego. Proszę o wcześniejszą informację od wychowawcy, żebym mógł przygotować wariant zajęć.',
						'Jak uczniowie powinni być przygotowani?' => 'Wystarczy strój na WF. Ćwiczymy na matach, bez butów lub w obuwiu zmiennym. Biżuterię i zegarki zdejmujemy przed zajęciami.',
						'Czy prowadzi Pan zajęcia także poza szkołami?' => 'Tak. Współpracuję z [domami kultury, świetlicami, fundacjami, organizatorami półkolonii – potwierdzić]. Prowadzę też pokazy podczas pikników i festynów.',
						'Na jakim terenie prowadzi Pan warsztaty?' => 'Przede wszystkim w Chorzowie i Katowicach oraz w [lista miast – potwierdzić]. W przypadku dalszych miejscowości ustalamy warunki dojazdu indywidualnie.',
					)
				)
		),
		// 16 CtaBar #3 – not on this page.
		16 => false,
		// 17 Opinie.
		17 => sekcja(
			'light',
			naglowek( 'Opinie szkół i placówek o warsztatach', 'Referencje', 'Co mówią dyrektorzy, pedagodzy i koordynatorzy po zajęciach z uczniami.', true )
				. \pw_pattern_block( 'pw/reviews' )
		),
		// 18 Grafik, 19 Lokalizacja – not on this page.
		18 => false,
		19 => false,
		// 20 Zobacz też.
		20 => sekcja(
			'base',
			naglowek( 'Zobacz też zajęcia dla dzieci poza szkołą', 'Inne oferty' )
				. karty_ofert(
					array(
						PW_OFFER_PAGE_SLUGS[4] => array(
							'tytul'         => 'Zajęcia w przedszkolach – Chorzów i Katowice',
							'tekst'         => 'Bezpieczne zajęcia ruchowe z elementami samoobrony dla dzieci 3–6 lat.',
							'przyciskTekst' => 'Zobacz ofertę dla przedszkoli',
						),
						PW_OFFER_PAGE_SLUGS[0] => array(
							'tytul'         => 'Samoobrona dla dzieci i młodzieży w Chorzowie',
							'tekst'         => 'Treningi grupowe dla uczniów, którzy chcą ćwiczyć regularnie po warsztacie.',
							'przyciskTekst' => 'Zobacz zajęcia w Chorzowie',
						),
						PW_OFFER_PAGE_SLUGS[3] => array(
							'tytul'         => 'Treningi indywidualne dla dzieci – Chorzów i Katowice',
							'tekst'         => 'Indywidualne zajęcia dla dziecka, które potrzebuje więcej uwagi lub pracy nad pewnością siebie.',
							'przyciskTekst' => 'Zobacz treningi indywidualne',
						),
					)
				)
		),
		// 21 CtaBar końcowy.
		21 => cta( 'Zaproś warsztat samoobrony do swojej szkoły', 'Zadzwoń lub napisz – odpowiem i zaproponuję termin oraz program.' ),
	)
);
