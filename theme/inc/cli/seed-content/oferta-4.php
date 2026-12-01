<?php
/**
 * Seed content (#93): Treningi indywidualne dla dzieci – Strona oferty 4/6, texts from #31 (comment 4/6).
 *
 * @package PW
 */

namespace PW\Cli\Seed;

defined( 'ABSPATH' ) || exit;

return oferta(
	array(
		1  => hero(
			array(
				'nadtytul' => 'Trening 1:1 dla dziecka · Chorzów · Katowice',
				'tytul'    => 'Treningi indywidualne samoobrony dla dzieci w Chorzowie i Katowicach',
				'lead'     => 'Twoje dziecko uczy się mówić „nie”, unikać zagrożeń i reagować spokojnie, sam na sam z trenerem i we własnym tempie. Bez presji grupy, za to z dużą dawką ruchu i zabawy.',
				'ctaTekst' => 'Zapisz dziecko na trening próbny',
			)
		),
		2  => sekcja(
			'light',
			naglowek( 'Zapisz dziecko na bezpłatny trening próbny', 'Zapisy dla rodziców', 'Zadzwoń albo napisz e-mail. Odpowiadam tego samego dnia, opowiem, jak wygląda pierwszy trening, i wspólnie wybierzemy termin po lekcjach.' )
				. \pw_pattern_block( 'pw/contact' )
		),
		3  => sekcja(
			'base',
			naglowek( 'Tak wygląda trening 1:1 z dzieckiem', 'Zobaczcie trening', 'Fragment prawdziwego treningu indywidualnego: zabawa na rozgrzewkę, ćwiczenie „stop” i uwolnienie z chwytu.' )
				. \pw_pattern_block(
					'pw/video',
					array(
						'tytul' => 'Trening indywidualny samoobrony dla dziecka',
						'meta'  => 'YouTube · [czas filmu]',
					)
				)
		),
		4  => tekst_zdjecie(
			array(
				'tytul' => 'Trening indywidualny – gdy dziecko potrzebuje więcej uwagi',
				'lead'  => 'Nie każde dziecko od razu odnajduje się w kilkunastoosobowej Grupie. Na treningu 1:1 ma trenera tylko dla siebie.',
			),
			akapity(
				'Na sali pełnej dzieci łatwo się schować, zgubić instrukcję albo zrezygnować po pierwszym niepowodzeniu. Na treningu indywidualnym to się nie zdarza: widzę każdą minę i każdy ruch Waszego dziecka, więc od razu wiem, kiedy przyspieszyć, a kiedy zwolnić.',
				'Na treningach uczę dzieci samoobrony rozumianej szeroko. Najpierw: jak rozpoznać sytuację, która nie jest w porządku, jak głośno i stanowczo powiedzieć „nie”, kiedy uciec i do kogo pobiec po pomoc. Dopiero potem proste ruchy: jak uwolnić rękę z chwytu, jak bezpiecznie upaść, jak utrzymać równowagę, gdy ktoś popchnie. Wszystko w formie ćwiczeń i zabaw, które dzieci po prostu lubią.',
				'Trening indywidualny wybierają rodzice dzieci nieśmiałych, dzieci, które mają za sobą przykre sytuacje w szkole, a także tych, które chcą dołączyć do Grupy, ale najpierw wolą poznać trenera i podstawy. Dla wielu dzieci to pierwszy krok, po którym z uśmiechem wchodzą na zajęcia grupowe.',
				'Treningi prowadzę w [Lokalizacja: nazwa sali, miasto].'
			)
		),
		5  => array(
			tekst_zdjecie(
				array(
					'tlo'      => 'light',
					'media'    => 'lewo',
					'nadtytul' => 'Dla jakiego dziecka',
					'tytul'    => 'Dla dziecka nieśmiałego, które nie lubi być w centrum uwagi',
					'lead'     => 'Dla dzieci, które w grupie milkną, stoją z boku albo boją się, że coś im nie wyjdzie.',
				),
				akapity( 'Nieśmiałe dziecko często wie, co powinno zrobić, ale przy innych po prostu się blokuje. Na treningu 1:1 nie ma widowni, więc może próbować tak długo, aż się uda. Zaczynamy od zabaw ruchowych, które budują zaufanie, a dopiero potem przechodzimy do ćwiczeń samoobrony. Bardzo dużo czasu poświęcam na głos: dziecko uczy się mówić głośno, patrzeć w oczy i stawiać granice słowem. Rodzice często zauważają, że ta odwaga przenosi się potem do szkoły, na podwórko i do rozmów z rówieśnikami.' )
			),
			tekst_zdjecie(
				array(
					'tlo'      => 'base',
					'media'    => 'prawo',
					'nadtytul' => 'Dla jakiego dziecka',
					'tytul'    => 'Gdy dziecku dokuczają w szkole lub na podwórku',
					'lead'     => 'Dla dzieci, które doświadczają przezywania, popychania albo wykluczania i potrzebują poczuć się pewniej.',
				),
				akapity( 'Przemoc rówieśnicza rzadko zaczyna się od bójki. Zwykle to słowa, zabieranie rzeczy, popychanie na korytarzu. Na treningu uczymy się reagować na każdym z tych etapów: jak odpowiedzieć spokojnie i stanowczo, jak odejść, kiedy i komu powiedzieć o problemie. Ćwiczymy też proste techniki fizyczne, które pozwalają się uwolnić i oddalić, bez zadawania krzywdy. Dziecko nie uczy się „oddawać”, tylko chronić siebie i szukać pomocy dorosłych. Jeśli sytuacja jest poważna, warto równolegle porozmawiać z wychowawcą lub psychologiem szkolnym; trening jest wsparciem, nie zastępuje tej rozmowy.' )
			),
			tekst_zdjecie(
				array(
					'tlo'      => 'light',
					'media'    => 'lewo',
					'nadtytul' => 'Dla jakiego dziecka',
					'tytul'    => 'Łagodny start przed zajęciami w Grupie',
					'lead'     => 'Dla dzieci, które chcą trenować z rówieśnikami, ale najpierw wolą poznać trenera i podstawy.',
				),
				akapity( 'Kilka spotkań 1:1 przed dołączeniem do Grupy to dobry sposób, żeby dziecko weszło na salę pewne siebie, znając trenera, zasady i podstawowe ćwiczenia. Trening indywidualny sprawdza się też jako uzupełnienie zajęć grupowych: nadrabiamy materiał po chorobie, dopracowujemy technikę, która sprawia trudność, albo przygotowujemy się do [przykładowy cel, np. pokazu lub egzaminu – do potwierdzenia przez Zleceniodawcę]. O tym, czy i kiedy dziecko przejdzie do Grupy, decydujemy razem z Wami, gdy będzie na to gotowe.' )
			),
			tekst_zdjecie(
				array(
					'tlo'      => 'base',
					'media'    => 'prawo',
					'nadtytul' => 'Program',
					'tytul'    => 'Program dopasowany do wieku dziecka',
					'lead'     => 'Treningi indywidualne prowadzę dla dzieci w wieku [wiek od–do] lat. Inaczej pracuję z przedszkolakiem, inaczej z nastolatkiem.',
				),
				akapity( 'U młodszych dzieci [przedział, np. 4–7 lat] trening to głównie zabawa: ćwiczymy równowagę, bezpieczne upadki, reagowanie na sygnał i proste zasady bezpieczeństwa, na przykład co zrobić, gdy zgubią się w sklepie. Starsze dzieci [przedział, np. 8–12 lat] uczą się już konkretnych technik uwalniania się z chwytów i rozwiązywania konfliktów słowem. Z nastolatkami [przedział – do potwierdzenia] rozmawiamy też o bezpieczeństwie w drodze do szkoły, w internecie i w nowych miejscach. W każdym wieku dbam o to, żeby trening był krótki w formie, intensywny w ruchu i dał dziecku poczucie sukcesu.' )
			),
		),
		6  => cta( 'Pierwszy trening jest bezpłatny', 'Przyjdźcie razem, poznajcie trenera i zobaczcie, czy dziecku spodoba się taka forma zajęć.' ),
		7  => tekst_zdjecie(
			array(
				'nadtytul' => 'Jak pracuję z dziećmi',
				'tytul'    => 'Samoobrona bez agresji – czego dziecko się uczy',
				'lead'     => 'Dziecko po treningach ma być spokojniejsze i pewniejsze siebie, a nie bardziej skore do bójek.',
			),
			checklista(
				array(
					'Zachęcania do bicia i „oddawania”',
					'Krzyku, zawstydzania i porównywania',
					'Ćwiczeń ponad możliwości dziecka',
					'Straszenia światem i obcymi',
					'Nudnych powtórzeń bez zabawy',
				),
				array(
					'Uczymy unikać konfliktu i szukać pomocy',
					'Chwalimy za odwagę, nie tylko za wynik',
					'Dobieramy ćwiczenia do wieku i siły dziecka',
					'Mówimy o zagrożeniach spokojnie i konkretnie',
					'Uczymy przez zabawę, ruch i rywalizację z sobą',
				)
			)
		),
		8  => false,
		9  => sekcja(
			'base',
			naglowek( 'Jak wygląda pierwszy trening Waszego dziecka', 'Krok po kroku', 'Pierwszy trening trwa [czas trwania, np. 45 minut], jest bezpłatny, a Ty możesz zostać na sali przez cały czas.' )
				. kafelki_ikon(
					array(
						array( 'message-circle', 'Krótka rozmowa z rodzicem', 'Pytam o wiek, zdrowie, charakter dziecka i powód, dla którego przychodzicie. To zostaje między nami.' ),
						array( 'heart-pulse', 'Zabawa na rozgrzewkę', 'Dziecko oswaja się z salą i ze mną przez gry ruchowe. Nikt go nie pogania.' ),
						array( 'shield-check', 'Pierwsze „stop” i pierwsza technika', 'Ćwiczymy głośne „nie” i jedno proste uwolnienie. Dziecko wychodzi z poczuciem, że coś już umie.' ),
						array( 'calendar', 'Rozmowa o dalszych krokach', 'Opowiadam, co zauważyłem, i proponuję plan. Razem decydujecie, czy kontynuować.' ),
					),
					'4'
				)
		),
		10 => sekcja( 'light', naglowek( 'Treningi indywidualne dzieci na zdjęciach' ) . galeria() ),
		11 => sekcja(
			'base',
			naglowek( 'Co dziecko zyskuje na treningu indywidualnym', 'Korzyści', 'Sześć zmian, o których najczęściej opowiadają rodzice po kilku tygodniach treningów.' )
				. kafelki_zdjec(
					array(
						array( 'Odwaga, żeby powiedzieć „nie”', 'Dziecko uczy się mówić głośno i stanowczo, także do dorosłych, gdy coś jest nie w porządku.' ),
						array( 'Trener tylko dla niego', 'Każde ćwiczenie jest poprawiane od razu, więc postępy przychodzą szybciej niż w dużej Grupie.' ),
						array( 'Spokój zamiast paniki', 'Ćwiczymy, co zrobić w trudnej sytuacji, więc dziecko wie, jak zareagować, zamiast zastygnąć.' ),
						array( 'Lepsza koordynacja', 'Ćwiczenia równowagi, upadki i praca nóg poprawiają sprawność, która przydaje się też na WF-ie.' ),
						array( 'Koncentracja bez rozpraszaczy', 'Bez hałasu Grupy łatwiej skupić się na zadaniu, co pomaga dzieciom z trudnością w koncentracji.' ),
						array( 'Radość z ruchu', 'Trening ma być fajny. Dzieci wychodzą zmęczone, uśmiechnięte i pytają o następny raz.' ),
					)
				)
		),
		12 => cta( 'Dajcie dziecku szansę spróbować', 'Jedno bezpłatne spotkanie wystarczy, żeby zobaczyć, czy trening 1:1 to dobry kierunek.' ),
		13 => trener( 'Kto będzie trenował z Waszym dzieckiem' ),
		14 => sekcja(
			'navy',
			naglowek( 'Najważniejsze informacje dla rodziców', 'Dla rodziców', 'Krótko o tym, o co rodzice pytają najczęściej przed zapisem.' )
				. kafelki_ikon(
					array(
						array( 'gift', 'Pierwszy trening bezpłatny', 'Pierwsze spotkanie nic nie kosztuje. Dziecko sprawdza, czy mu się podoba.' ),
						array( 'tytul' => 'Jak zapisać dziecko?' ) + kafelek_zapisy( 'Zadzwoń lub napisz e-mail, a ustalimy termin.' ),
						array( 'user-check', 'Od ilu lat?', 'Treningi 1:1 prowadzę dla dzieci w wieku [wiek od–do] lat.' ),
						array( 'wallet', 'Ile kosztuje?', '[cena treningu indywidualnego dla dziecka / „do ustalenia”], zależnie od liczby spotkań.' ),
						array( 'clock', 'Kiedy?', 'Termin ustalamy razem, najczęściej po lekcjach: [dni i godziny dostępnych terminów].' ),
						array( 'heart-pulse', 'Czy rodzic może zostać?', 'Tak. Możesz obserwować cały trening z sali [do potwierdzenia przez Zleceniodawcę].' ),
						array( 'backpack', 'Co zabrać?', 'Wygodny strój, wodę i [obuwie / boso na macie]. Sprzęt ochronny zapewniam.' ),
						array( 'shield-check', 'Ubezpieczenie', '[informacja o ubezpieczeniu NNW dziecka – do potwierdzenia].' ),
						array( 'ticket', 'Multisport', '[czy karta Multisport Kids obowiązuje na treningach 1:1 – do potwierdzenia].' ),
					)
				)
		),
		15 => sekcja(
			'base',
			naglowek( 'Pytania o treningi indywidualne dla dzieci', 'Pytania rodziców', 'Nie ma głupich pytań. Jeśli czegoś tu brakuje, zadzwoń lub napisz.' )
				. faq(
					array(
						'Od ilu lat dziecko może trenować indywidualnie?' => 'Treningi 1:1 prowadzę dla dzieci w wieku [wiek od–do] lat. Jeśli Twoje dziecko jest młodsze, zadzwoń, porozmawiamy o możliwościach.',
						'Czy dziecko nie stanie się agresywne po treningach?' => 'Nie. Od pierwszych zajęć uczę, że najlepsza obrona to uniknięcie konfliktu, a technik używa się tylko po to, żeby się uwolnić i uciec. Rodzice zwykle mówią, że dziecko jest po treningach spokojniejsze.',
						'Czy mogę być obecny na treningu?' => 'Tak, [zasada obecności rodzica – do potwierdzenia]. Szczególnie na pierwszych spotkaniach obecność rodzica pomaga dziecku poczuć się bezpiecznie.',
						'Moje dziecko jest bardzo nieśmiałe. Czy sobie poradzi?' => 'Właśnie dla takich dzieci trening indywidualny jest najlepszym startem. Nie ma widowni, a tempo dopasowuję do dziecka.',
						'Czym trening indywidualny różni się od zajęć w Grupie?' => 'Na treningu 1:1 dziecko ma trenera tylko dla siebie i termin dopasowany do Waszego tygodnia. Grupa daje kontakt z rówieśnikami i niższą cenę. Wiele dzieci zaczyna od 1:1, a potem dołącza do Grupy.',
						'Ile kosztuje trening indywidualny dziecka?' => '[cena – do uzupełnienia]. Pierwszy trening jest bezpłatny.',
						'Jak często dziecko powinno trenować?' => 'Zwykle [częstotliwość, np. raz w tygodniu]. Ważniejsza od liczby treningów jest regularność.',
						'Co jeśli dziecko ma ADHD, autyzm lub inne potrzeby?' => 'Powiedz mi o tym przed pierwszym treningiem. [Doświadczenie Trenera w pracy z dziećmi o specjalnych potrzebach – do potwierdzenia przez Zleceniodawcę]. Nie zastępuję terapii, ale dopasuję formę zajęć.',
						'Co zabrać na pierwszy trening?'   => 'Wygodny strój sportowy, wodę i [obuwie / boso na macie]. Długie włosy warto związać, a biżuterię zostawić w domu.',
						'Jak odwołać trening, gdy dziecko zachoruje?' => 'Daj znać telefonicznie lub e-mailem [termin odwołania]; przełożymy spotkanie na inny dzień.',
					)
				)
		),
		16 => false,
		17 => sekcja(
			'light',
			naglowek( 'Co mówią rodzice dzieci trenujących indywidualnie', 'Opinie', 'Zrzuty prawdziwych opinii z Google i Facebooka.', true )
				. \pw_pattern_block( 'pw/reviews' )
		),
		18 => false,
		19 => sekcja(
			'light',
			naglowek( 'Gdzie odbywają się treningi indywidualne dzieci', 'Gdzie', 'Trenujemy w [nazwa Lokalizacji]. Rodzic może poczekać na sali lub [w poczekalni – do potwierdzenia].' )
				. \pw_pattern_block( 'pw/locations', array( 'tryb' => 'wszystkie' ) )
		),
		20 => sekcja(
			'base',
			naglowek( 'Zobacz też zajęcia w Grupach' )
				. karty_ofert(
					array(
						PW_OFFER_PAGE_SLUGS[0] => array(
							'tytul'         => 'Samoobrona dla dzieci i młodzieży Chorzów',
							'tekst'         => 'Zajęcia w Grupach wiekowych, idealne po kilku treningach 1:1.',
							'przyciskTekst' => 'Zobacz ofertę',
						),
						PW_OFFER_PAGE_SLUGS[1] => array(
							'tytul'         => 'Samoobrona dla dzieci i młodzieży Katowice',
							'tekst'         => 'Treningi z rówieśnikami pod okiem tego samego trenera.',
							'przyciskTekst' => 'Zobacz ofertę',
						),
						PW_OFFER_PAGE_SLUGS[2] => array(
							'tytul'         => 'Treningi indywidualne dla dorosłych w [mieście]',
							'tekst'         => 'Trening 1:1 dla rodzica, który też chce czuć się pewniej.',
							'przyciskTekst' => 'Zobacz ofertę',
						),
					)
				)
		),
		21 => cta( 'Zapisz dziecko na bezpłatny trening 1:1', 'Zadzwoń lub napisz, a znajdziemy termin, który pasuje do planu lekcji.' ),
	)
);
