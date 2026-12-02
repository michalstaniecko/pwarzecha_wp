<?php
/**
 * Seed content (#93): Zajęcia w przedszkolach – Strona oferty 5/6, texts from #31 (comment 5/6).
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
				'nadtytul'     => 'Przedszkola · Chorzów · Katowice',
				'tytul'        => 'Zajęcia z samoobrony w przedszkolach w Chorzowie i Katowicach',
				'lead'         => 'Przyjeżdżam do Waszego przedszkola i prowadzę bezpieczne zajęcia ruchowe z elementami samoobrony dla dzieci w wieku 3–6 lat. Przez zabawę uczymy koordynacji, bezpiecznego upadania, mówienia „nie” i proszenia o pomoc.',
				'ctaTekst'     => 'Umów zajęcia pokazowe',
				'linijkaTekst' => 'Pierwsze zajęcia pokazowe są bezpłatne',
			)
		),
		// 2 Kontakt.
		2  => sekcja(
			'light',
			naglowek( 'Umów zajęcia pokazowe w swoim przedszkolu', 'Zajęcia pokazowe', 'Zadzwoń lub napisz – ustalimy termin, liczbę grup i godzinę, która nie koliduje z leżakowaniem ani posiłkami. Odpowiadam [tego samego dnia – potwierdzić].' )
				. \pw_pattern_block( 'pw/contact' )
		),
		// 3 Film.
		3  => sekcja(
			'base',
			naglowek( 'Jak wyglądają zajęcia w przedszkolu', 'Zobacz zajęcia', 'Dwuminutowy fragment zajęć z grupą starszaków: rozgrzewka, upadki i ćwiczenie „bezpieczny dorosły”.' )
				. \pw_pattern_block(
					'pw/video',
					array(
						'tytul' => 'Samoobrona w przedszkolu – fragment zajęć',
						'meta'  => 'YouTube · [czas]',
					)
				)
		),
		// 4 Opis oferty.
		4  => tekst_zdjecie(
			array(
				'nadtytul' => 'Zajęcia dodatkowe w przedszkolu',
				'tytul'    => 'Samoobrona dla przedszkolaków bez wychodzenia z placówki',
				'lead'     => 'Wy zapewniacie salę i dzieci, ja przywożę program, sprzęt i doświadczenie w pracy z najmłodszymi.',
			),
			akapity(
				'Szukacie zajęć dodatkowych, które będą czymś więcej niż kolejną godziną gimnastyki? Zajęcia z samoobrony dla przedszkolaków to połączenie zabaw ruchowych, ćwiczeń koordynacyjnych i prostych zasad bezpieczeństwa, które dzieci zapamiętują, bo same je przećwiczyły. Nie uczymy walki. Uczymy, jak bezpiecznie upaść na placu zabaw, jak zachować się, gdy ktoś obcy zagaduje przy furtce, i jak głośno, wyraźnie powiedzieć „nie, nie chcę”.',
				'Zajęcia prowadzę w przedszkolach w Chorzowie, Katowicach i [okolicznych miastach – zasięg dojazdu do potwierdzenia]. Przyjeżdżam w ustalonym dniu i godzinie, rozkładam maty i prowadzę zajęcia w Waszej sali, tak żeby rytm dnia grupy zmienił się jak najmniej. Nauczyciel może być obecny na sali przez cały czas – wręcz do tego zachęcam, bo wtedy wspólne zasady łatwiej przenieść na codzienne sytuacje w grupie.',
				'Program układam pod wiek dzieci i możliwości placówki: inne ćwiczenia wybieram dla 3-latków, które dopiero uczą się słuchać poleceń w grupie, a inne dla starszaków przygotowujących się do szkoły. Na każdych zajęciach jest rozgrzewka w formie zabawy, część główna z jednym konkretnym tematem i spokojne wyciszenie przed powrotem do sali.'
			)
		),
		// 5 Program (3–4 lata, 5–6 lat).
		5  => array(
			tekst_zdjecie(
				array(
					'tlo'      => 'light',
					'media'    => 'lewo',
					'nadtytul' => 'Program zajęć',
					'tytul'    => 'Program samoobrony dla dzieci w wieku 3–4 lata',
					'lead'     => 'Krótkie zadania, dużo ruchu i powtarzalne rytuały, które maluchy szybko rozpoznają.',
				),
				akapity(
					'Najmłodsze grupy ćwiczą przez [30 minut – potwierdzić]. Każde zajęcia zaczynamy tak samo: przywitanie w kole, wspólny okrzyk i zabawa w „zatrzymaj się na sygnał”. Dzięki temu dzieci wiedzą, czego się spodziewać, i szybciej czują się bezpiecznie z nową osobą na sali.',
					'W tej grupie skupiamy się na podstawach: równowaga, skoki, czworakowanie, przetaczanie się po macie i pierwsze bezpieczne upadki z pozycji siedzącej. Uczymy też dzieci rozpoznawać, kto jest „bezpiecznym dorosłym” w przedszkolu i na spacerze oraz jak głośno zawołać o pomoc. Wszystko w formie zabaw z rekwizytami: kolorowymi pachołkami, piankowymi tarczami i [inne rekwizyty – uzupełnić].'
				)
			),
			tekst_zdjecie(
				array(
					'tlo'   => 'base',
					'media' => 'prawo',
					'tytul' => 'Zajęcia z samoobrony dla starszaków w wieku 5–6 lat',
					'lead'  => 'Więcej techniki, więcej rozmowy i przygotowanie do samodzielności w szkole.',
				),
				akapity(
					'Starszaki ćwiczą [45 minut – potwierdzić] i potrafią już skupić się na dłuższym zadaniu. Wprowadzamy proste uwolnienia z chwytu za rękę i za ubranie, pewną postawę z rękami przed sobą oraz upadki w przód i w tył. Każdą technikę łączymy z krótką historią: „ktoś ciągnie Cię za rękaw na placu zabaw – co robisz?”.',
					'Dużo czasu poświęcamy asertywności i granicom: dzieci ćwiczą stanowcze „nie”, odsuwanie się na bezpieczną odległość i szukanie pomocy u dorosłego. Rozmawiamy o tym, co zrobić, gdy zgubią się w sklepie, i dlaczego nie odchodzi się z obcą osobą, nawet jeśli obiecuje coś miłego. To dobre przygotowanie do pierwszej klasy, w której dzieci będą miały więcej samodzielności.'
				)
			),
		),
		// 6 CtaBar #1.
		6  => cta( 'Zobaczcie zajęcia na żywo w swojej sali', 'Umów zajęcia pokazowe dla jednej lub kilku grup – przyjadę z matami i sprzętem.' ),
		// 7 Wartości.
		7  => tekst_zdjecie(
			array(
				'nadtytul' => 'Bezpieczeństwo na sali',
				'tytul'    => 'Samoobrona dla przedszkolaków bez agresji i rywalizacji',
				'lead'     => 'Rodzice i nauczyciele często pytają, czy dzieci nie staną się po zajęciach bardziej pobudzone. Oto zasady, których się trzymam.',
			),
			checklista(
				array(
					'uderzania w głowę i twarz, nawet na niby',
					'walki dziecko kontra dziecko i wygranych',
					'straszenia historiami o przemocy',
					'ćwiczeń na twardej podłodze bez mat',
					'zawstydzania dzieci, które się boją',
				),
				array(
					'uczymy uciekać i wołać o pomoc',
					'ćwiczymy upadki na miękkich matach',
					'rozmawiamy językiem dostosowanym do wieku',
					'chwalimy za wysiłek, nie tylko za efekt',
					'pozwalamy dziecku obserwować, zanim dołączy',
				),
				'Czego unikamy',
				'Co robimy'
			)
		),
		// 8 Teaser ceny – not on this page.
		8  => false,
		// 9 Jak wygląda współpraca (variant B).
		9  => sekcja(
			'base',
			naglowek( 'Jak zacząć zajęcia w Waszym przedszkolu', 'Współpraca krok po kroku', 'Cztery kroki od pierwszego telefonu do stałych zajęć w grafiku przedszkola.' )
				. kafelki_ikon(
					array(
						array(
							'ikona' => 'phone',
							'tytul' => 'Rozmowa i termin',
							'tekst' => 'Dzwonisz lub piszesz, ustalamy liczbę grup, wiek dzieci i dogodny dzień tygodnia.',
							'akcje' => array( array( 'typ' => 'telefon' ) ),
						),
						array( 'gift', 'Zajęcia pokazowe', 'Prowadzę [bezpłatne – potwierdzić] zajęcia pokazowe, na których możecie zobaczyć, jak pracuję z dziećmi.' ),
						array( 'shield-check', 'Umowa i formalności', 'Przekazuję dokumenty wymagane przez placówkę i ustalamy formę rozliczenia.' ),
						array( 'calendar', 'Stałe zajęcia', 'Przyjeżdżam w stałym terminie przez cały [semestr / rok przedszkolny].' ),
					),
					'4'
				)
		),
		// 10 Galeria.
		10 => sekcja(
			'light',
			naglowek( 'Zdjęcia z zajęć w przedszkolach na Śląsku', 'Z naszych zajęć' ) . galeria()
		),
		// 11 Kafelki zalet.
		11 => sekcja(
			'base',
			naglowek( 'Co dają zajęcia z samoobrony w przedszkolu', 'Korzyści', 'Dzieci zyskują sprawność i pewność siebie, a przedszkole – atrakcyjne zajęcia dodatkowe bez organizowania wyjść.' )
				. kafelki_zdjec(
					array(
						array( 'Bezpieczne upadki', 'Dzieci uczą się upadać tak, żeby chronić głowę i nadgarstki – na placu zabaw to przydaje się codziennie.' ),
						array( 'Koordynacja i równowaga', 'Skoki, przetoczenia i tory przeszkód rozwijają motorykę dużą, której dzieciom dziś często brakuje.' ),
						array( 'Pewność siebie', 'Dziecko, które ćwiczyło głośne „nie”, łatwiej powie je też w grupie rówieśników.' ),
						array( 'Słuchanie poleceń', 'Zabawy na sygnał uczą skupienia i reagowania na polecenie dorosłego, co nauczyciele doceniają w grupie.' ),
						array( 'Zasady bezpieczeństwa', 'Dzieci wiedzą, do kogo zwrócić się o pomoc i czego nie robić, gdy zagaduje obca osoba.' ),
						array( 'Wyróżnik przedszkola', 'Samoobrona to oferta, którą rodzice zauważają przy wyborze placówki i chętnie o niej opowiadają.' ),
					)
				)
		),
		// 12 CtaBar #2.
		12 => cta( 'Zapytaj o termin dla swojego przedszkola', 'Wolne terminy na [rok przedszkolny 2026/2027] ustalamy w kolejności zgłoszeń.' ),
		// 13 Trener.
		13 => trener( 'Kto poprowadzi zajęcia w Waszym przedszkolu' ),
		// 14 Najważniejsze informacje.
		14 => sekcja(
			'navy',
			naglowek( 'Bezpieczeństwo, formalności i organizacja zajęć', 'Dla dyrektora przedszkola', 'Najczęstsze pytania dyrekcji w jednym miejscu. Jeśli czegoś brakuje, zadzwoń lub napisz.' )
				. kafelki_ikon(
					array(
						array( 'clock', 'Czas trwania zajęć', '[30 minut] dla 3–4-latków i [45 minut] dla 5–6-latków, [raz w tygodniu] o stałej porze.' ),
						array( 'user-check', 'Wielkość grupy', 'Najlepiej pracuje się z grupą do [15] dzieci. Większe grupy dzielimy na dwie tury.' ),
						array( 'map-pin', 'Sala i miejsce', 'Wystarczy sala, w której można odsunąć stoliki. Maty i sprzęt przywożę ze sobą.' ),
						array( 'shield-check', 'Ubezpieczenie', '[Posiadam ubezpieczenie OC instruktora – potwierdzić zakres]. Kopię polisy przekazuję na prośbę placówki.' ),
						array( 'file-text', 'Zaświadczenia i standardy', '[Przedstawiam informację z KRK i z Rejestru Sprawców Przestępstw na Tle Seksualnym – potwierdzić] i stosuję się do standardów ochrony małoletnich obowiązujących w placówce.' ),
						array( 'receipt', 'Rozliczenie', 'Cena do ustalenia, zależna od liczby grup i częstotliwości. [Umowa z przedszkolem z fakturą lub płatność rodziców – potwierdzić].' ),
						array( 'calendar', 'Start w ciągu roku', 'Zajęcia można zacząć w dowolnym miesiącu roku przedszkolnego, także w drugim półroczu.' ),
						array( 'gift', 'Zajęcia pokazowe', '[Pierwsze zajęcia pokazowe są bezpłatne – potwierdzić]. Mogą w nich uczestniczyć nauczyciele i dyrekcja.' ),
						array( 'tytul' => 'Jak się umówić' ) + kafelek_zapisy( 'Zadzwoń lub napisz – w rozmowie ustalimy wszystko, czego potrzebujecie do decyzji.' ),
					)
				)
		),
		// 15 FAQ.
		15 => sekcja(
			'base',
			naglowek( 'Pytania o zajęcia z samoobrony w przedszkolu', 'Pytania i odpowiedzi', 'Odpowiedzi na pytania, które najczęściej słyszę od dyrektorów, nauczycieli i rodziców przedszkolaków.' )
				. faq(
					array(
						'Od jakiego wieku dzieci mogą uczestniczyć w zajęciach?' => 'Prowadzę zajęcia dla dzieci od [3] do 6 lat. Dla najmłodszych program składa się prawie wyłącznie z zabaw ruchowych i prostych zasad bezpieczeństwa, a techniki uwolnień wprowadzam dopiero u starszaków.',
						'Czy po zajęciach dzieci nie będą bardziej agresywne?' => 'Nie. Na zajęciach nie ma walki dziecko kontra dziecko ani uderzeń w głowę. Uczymy, że najlepsza samoobrona to oddalenie się i wezwanie pomocy, a siła jest ostatecznością. Nauczyciele zwykle zauważają raczej lepsze słuchanie poleceń niż wzrost pobudzenia.',
						'Ile kosztują zajęcia w przedszkolu?' => 'Cena jest ustalana indywidualnie i zależy od liczby grup, czasu trwania i częstotliwości zajęć oraz odległości dojazdu. [Orientacyjna cena za zajęcia lub za dziecko miesięcznie – uzupełnić lub usunąć]. Konkretną wycenę przygotuję po krótkiej rozmowie.',
						'Kto płaci za zajęcia: przedszkole czy rodzice?' => '[Możliwe są oba modele: umowa z przedszkolem i faktura albo zajęcia dodatkowe płatne przez rodziców – potwierdzić, który model jest oferowany i jak wygląda zbieranie opłat].',
						'Czy trzeba mieć specjalną salę lub sprzęt?' => 'Nie. Wystarczy sala, w której da się odsunąć stoliki i krzesła na ok. [20 m²] wolnej powierzchni. Maty, pachołki i tarcze przywożę ze sobą i zabieram po zajęciach.',
						'Jakie dokumenty przedstawia Trener?' => '[Lista do potwierdzenia: informacja z Krajowego Rejestru Karnego, wydruk z Rejestru Sprawców Przestępstw na Tle Seksualnym, polisa OC, uprawnienia instruktorskie]. Zapoznaję się ze standardami ochrony małoletnich obowiązującymi w Waszej placówce i podpisuję wymagane oświadczenia.',
						'Czy nauczyciel musi być na sali w czasie zajęć?' => 'Zależy to od zasad przedszkola. Ja zachęcam, żeby nauczyciel był obecny – zna dzieci najlepiej i może później wracać do ćwiczonych zasad w codziennych sytuacjach.',
						'Co jeśli dziecko nie chce ćwiczyć?' => 'Nikogo nie zmuszam. Dziecko może najpierw obserwować z boku i dołączyć, kiedy poczuje się pewnie. Większość maluchów włącza się po kilku minutach, gdy widzi, że reszta grupy dobrze się bawi.',
						'W co dzieci powinny być ubrane?' => 'W wygodny strój sportowy, w którym mogą się swobodnie turlać, i skarpetki z antypoślizgową podeszwą albo boso – ćwiczymy na matach, bez obuwia. Długie włosy warto związać, a biżuterię zdjąć.',
						'Czy zajęcia mogą się zakończyć pokazem dla rodziców?' => 'Tak. Na koniec [semestru / roku przedszkolnego] możemy przygotować krótki pokaz, na którym dzieci pokazują rodzicom, czego się nauczyły. [Dyplomy dla dzieci – potwierdzić].',
						'W jakich miastach prowadzi Pan zajęcia w przedszkolach?' => 'Głównie w Chorzowie i Katowicach. Dojeżdżam także do [Świętochłowic, Siemianowic Śląskich, Rudy Śląskiej – potwierdzić listę miast]. Jeśli Wasze przedszkole jest dalej, zadzwoń – sprawdzimy możliwości.',
					)
				)
		),
		// 16 CtaBar #3 – not on this page.
		16 => false,
		// 17 Opinie.
		17 => sekcja(
			'light',
			naglowek( 'Co mówią dyrektorzy i nauczyciele przedszkoli', 'Opinie', 'Referencje i opinie placówek, w których prowadzę zajęcia.', true )
				. \pw_pattern_block( 'pw/reviews' )
		),
		// 18 Grafik, 19 Lokalizacja – not on this page.
		18 => false,
		19 => false,
		// 20 Zobacz też.
		20 => sekcja(
			'base',
			naglowek( 'Zobacz też inne zajęcia dla dzieci', 'Inne zajęcia' )
				. karty_ofert(
					array(
						PW_OFFER_PAGE_SLUGS[5] => array(
							'tytul'         => 'Zajęcia z samoobrony w szkołach – Chorzów i Katowice',
							'tekst'         => 'Warsztaty i cykle zajęć dla klas 1–8, świetlic i instytucji.',
							'przyciskTekst' => 'Zobacz ofertę dla szkół',
						),
						PW_OFFER_PAGE_SLUGS[0] => array(
							'tytul'         => 'Samoobrona dla dzieci w Chorzowie',
							'tekst'         => 'Treningi grupowe dla dzieci i młodzieży, na które rodzice mogą zapisać dziecko po przedszkolu.',
							'przyciskTekst' => 'Zobacz zajęcia w Chorzowie',
						),
						PW_OFFER_PAGE_SLUGS[1] => array(
							'tytul'         => 'Samoobrona dla dzieci w Katowicach',
							'tekst'         => 'Treningi grupowe w Katowicach dla dzieci od [wiek] lat.',
							'przyciskTekst' => 'Zobacz zajęcia w Katowicach',
						),
					)
				)
		),
		// 21 CtaBar końcowy.
		21 => cta( 'Zaproś samoobronę do swojego przedszkola', 'Zadzwoń lub napisz, a przygotuję propozycję zajęć dla Waszych grup.' ),
	)
);
