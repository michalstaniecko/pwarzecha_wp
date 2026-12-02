<?php
/**
 * Seed content (#93): Treningi indywidualne dla dorosłych – Strona oferty 3/6, texts from #31 (comment 3/6).
 *
 * @package PW
 */

namespace PW\Cli\Seed;

defined( 'ABSPATH' ) || exit;

return oferta(
	array(
		1  => hero(
			array(
				'nadtytul' => 'Trening 1:1 · Chorzów · Katowice',
				'tytul'    => 'Treningi indywidualne samoobrony dla dorosłych w Chorzowie i Katowicach',
				'lead'     => 'Uczysz się samoobrony sam na sam z trenerem, w tempie dopasowanym do Ciebie. Bez oceniania, bez rywalizacji, z planem ułożonym pod Twój cel.',
			)
		),
		2  => sekcja(
			'light',
			naglowek( 'Umów bezpłatny trening indywidualny', 'Zapisy', 'Zadzwoń albo napisz e-mail. Odpowiadam tego samego dnia i razem wybieramy termin, który pasuje do Twojego kalendarza.' )
				. \pw_pattern_block( 'pw/contact' )
		),
		3  => sekcja(
			'base',
			naglowek( 'Tak wygląda trening samoobrony 1:1', 'Zobacz trening', 'Krótki fragment prawdziwego treningu indywidualnego: rozgrzewka, technika i ćwiczenie w parze.' )
				. \pw_pattern_block(
					'pw/video',
					array(
						'tytul' => 'Trening indywidualny samoobrony dla dorosłych',
						'meta'  => 'YouTube · [czas filmu]',
					)
				)
		),
		4  => tekst_zdjecie(
			array(
				'tytul' => 'Samoobrona 1:1 – trening ułożony pod Ciebie',
				'lead'  => 'Na treningu indywidualnym cała uwaga trenera jest skupiona na Tobie: na Twoich ruchach, pytaniach i celu, z którym przychodzisz.',
			),
			akapity(
				'Na zajęciach grupowych trener dzieli czas między kilkanaście osób. Na treningu indywidualnym jesteśmy tylko my dwaj (albo my dwoje). Dzięki temu od pierwszych minut pracujemy nad tym, co jest ważne dla Ciebie, a nie nad średnią całej sali.',
				'Zaczynamy od rozmowy. Pytam, dlaczego przyszedłeś lub przyszłaś, czy masz za sobą jakiś sport, czy coś Cię boli i czego się obawiasz. Na tej podstawie układam plan na kilka pierwszych spotkań. Uczę prostych, sprawdzonych technik: jak ustawić się w sytuacji zagrożenia, jak spokojnie postawić granicę słowem, jak uwolnić się z chwytu i jak bezpiecznie oddalić się od osoby, która przekracza Twoją przestrzeń.',
				'Nie musisz mieć kondycji ani doświadczenia w sztukach walki. Tempo i intensywność dobieramy na bieżąco, a każdą technikę powtarzamy tyle razy, ile potrzebujesz, żeby działała odruchowo. To dobry wybór, jeśli wolisz zacząć bez publiczności, masz nieregularne godziny pracy albo chcesz szybko przygotować się do konkretnej sytuacji.',
				'Treningi prowadzę w [Lokalizacja: nazwa sali, miasto]. [Opcjonalnie: możliwość treningu w innym miejscu – do potwierdzenia przez Zleceniodawcę].'
			)
		),
		5  => array(
			tekst_zdjecie(
				array(
					'tlo'      => 'light',
					'media'    => 'lewo',
					'nadtytul' => 'Dla kogo',
					'tytul'    => 'Pewność siebie w drodze do pracy i do domu',
					'lead'     => 'Dla osób, które chcą czuć się spokojniej na ulicy, w komunikacji miejskiej i na parkingu po zmroku.',
				),
				akapity( 'Większość trudnych sytuacji zaczyna się od słów, spojrzenia albo naruszenia przestrzeni, a nie od ataku. Dlatego zaczynamy od tego, co dzieje się na długo przed kontaktem: jak zauważyć zagrożenie, jak ustawić ciało, jak mówić stanowczo i jak wyjść z sytuacji bez eskalacji. Dopiero potem dokładamy proste techniki fizyczne: uwolnienia z chwytów za rękę, ubranie czy torbę oraz reakcję, gdy ktoś Cię popchnie. Ćwiczymy je w realistycznych, ale bezpiecznych scenariuszach, ułożonych pod miejsca, w których naprawdę bywasz. Tę ścieżkę często wybierają kobiety, które chcą trenować indywidualnie, zanim dołączą do jakiejkolwiek grupy.' )
			),
			tekst_zdjecie(
				array(
					'tlo'      => 'base',
					'media'    => 'prawo',
					'nadtytul' => 'Dla kogo',
					'tytul'    => 'Zaczynasz od zera albo wracasz po przerwie',
					'lead'     => 'Dla osób bez doświadczenia, po długiej przerwie od sportu albo tych, które nie czują się dobrze na zatłoczonej sali.',
				),
				akapity( 'Jeśli ostatni raz ćwiczyłeś na WF-ie w szkole, to w porządku. Trening indywidualny jest najlepszym miejscem, żeby zacząć bez stresu. Nikt nie patrzy, nikt nie porównuje, a ja dopasowuję ćwiczenia do Twojej kondycji, wieku i ewentualnych ograniczeń. W pierwszych tygodniach budujemy podstawy: koordynację, postawę, pracę nóg i oddech pod presją. Samoobrona jest tu też sposobem na powrót do regularnego ruchu: po kilku spotkaniach łatwiej utrzymać rytm, bo widzisz konkretne postępy. Jeśli masz kontuzję lub chorobę przewlekłą, powiedz o tym na początku, a plan treningu uwzględni zalecenia lekarza.' )
			),
			tekst_zdjecie(
				array(
					'tlo'      => 'light',
					'media'    => 'lewo',
					'nadtytul' => 'Dla kogo',
					'tytul'    => 'Masz konkretny cel? Przygotujemy się do niego',
					'lead'     => 'Dla osób, które chcą w krótkim czasie przygotować się do określonej sytuacji albo uzupełnić treningi w Grupie.',
				),
				akapity( 'Czasem powód jest bardzo konkretny: wyjazd do dużego miasta, nowa praca na nocnej zmianie, praca z klientami, przygotowanie do [przykładowy cel – do uzupełnienia przez Zleceniodawcę]. Wtedy ustalamy cel na pierwszym spotkaniu i rozpisujemy kilka treningów, które do niego prowadzą. Trening indywidualny sprawdza się też jako uzupełnienie zajęć w Grupie: dopracowujemy technikę, która sprawia Ci trudność, albo nadrabiamy materiał po nieobecności. Liczbę i częstotliwość spotkań ustalamy razem, bez długich zobowiązań.' )
			),
		),
		6  => cta( 'Pierwszy trening jest bezpłatny', 'Przyjdź, porozmawiajmy o Twoim celu i sprawdź, czy taka forma treningu Ci odpowiada.' ),
		7  => tekst_zdjecie(
			array(
				'nadtytul' => 'Jak pracuję',
				'tytul'    => 'Spokojnie, bezpiecznie i bez udowadniania czegokolwiek',
				'lead'     => 'Samoobrona to przede wszystkim unikanie konfliktu. Tego uczę na każdym treningu.',
			),
			checklista(
				array(
					'Szukania konfrontacji i „wygrywania” bójek',
					'Technik, które działają tylko na filmach',
					'Forsowania ponad Twoje możliwości',
					'Ośmieszania błędów i porównywania z innymi',
					'Długich wykładów bez praktyki',
				),
				array(
					'Uczymy rozpoznawać zagrożenie i odchodzić',
					'Ćwiczymy proste techniki, które da się zapamiętać',
					'Dobieramy tempo do Twojej kondycji i zdrowia',
					'Każdy błąd poprawiamy spokojnie, krok po kroku',
					'Większość czasu spędzasz w ruchu, nie słuchając',
				)
			)
		),
		8  => false,
		9  => sekcja(
			'base',
			naglowek( 'Jak wygląda pierwszy trening indywidualny', 'Krok po kroku', 'Pierwsze spotkanie trwa [czas trwania, np. 60 minut] i jest bezpłatne. Nie musisz niczego umieć ani kupować.' )
				. kafelki_ikon(
					array(
						array( 'message-circle', 'Rozmowa o celu', 'Opowiadasz, po co przychodzisz, co już trenowałeś i czy coś Ci dolega. Na tej podstawie wybieram ćwiczenia.' ),
						array( 'heart-pulse', 'Rozgrzewka dopasowana do Ciebie', 'Krótka, spokojna rozgrzewka, w trakcie której widzę, jak się ruszasz i ile możemy zrobić.' ),
						array( 'shield-check', 'Pierwsze techniki', 'Uczysz się postawy, stawiania granicy słowem i jednego uwolnienia z chwytu. Wychodzisz z czymś, co już działa.' ),
						array( 'calendar', 'Plan na kolejne spotkania', 'Na koniec proponuję plan i częstotliwość treningów. Ty decydujesz, czy i kiedy kontynuujemy.' ),
					),
					'4'
				)
		),
		10 => sekcja( 'light', naglowek( 'Treningi indywidualne na zdjęciach' ) . galeria() ),
		11 => sekcja(
			'base',
			naglowek( 'Co zyskujesz na treningu indywidualnym', 'Dlaczego indywidualnie', 'Sześć powodów, dla których dorośli wybierają trening sam na sam z trenerem.' )
				. kafelki_zdjec(
					array(
						array( 'Pełna uwaga trenera', 'Każde powtórzenie jest obserwowane i poprawiane od razu, więc uczysz się szybciej i bez złych nawyków.' ),
						array( 'Termin pod Twój kalendarz', 'Godzinę ustalamy razem, także przy zmianowej pracy i nieregularnym tygodniu.' ),
						array( 'Bez publiczności', 'Ćwiczysz bez krępowania się innymi, co ułatwia start osobom nieśmiałym i początkującym.' ),
						array( 'Plan pod Twój cel', 'Nie przerabiamy wszystkiego. Skupiamy się na sytuacjach, które naprawdę Cię dotyczą.' ),
						array( 'Bezpieczne tempo', 'Intensywność dopasowana do kondycji, wieku i zdrowia. Bez forsowania i bez kontuzji.' ),
						array( 'Lepsza kondycja przy okazji', 'Regularny ruch poprawia formę, koordynację i samopoczucie, nie tylko umiejętności obrony.' ),
					)
				)
		),
		12 => cta( 'Zrób pierwszy krok jeszcze w tym tygodniu', 'Jeden telefon wystarczy, żeby umówić bezpłatny trening w dogodnym terminie.' ),
		13 => trener( 'Trenujesz sam na sam z Przemkiem' ),
		14 => sekcja(
			'navy',
			naglowek( 'Najważniejsze informacje o treningach 1:1', 'W skrócie', 'Wszystko, co warto wiedzieć przed pierwszym spotkaniem.' )
				. kafelki_ikon(
					array(
						array( 'gift', 'Pierwszy trening bezpłatny', 'Pierwsze spotkanie nic nie kosztuje i do niczego nie zobowiązuje.' ),
						kafelek_zapisy( 'Zadzwoń lub napisz e-mail, a umówimy termin.' ),
						array( 'wallet', 'Ile kosztuje?', 'Cenę ustalamy indywidualnie, zależnie od liczby i częstotliwości spotkań: [cena treningu indywidualnego / „do ustalenia”].' ),
						array( 'user-check', 'Bez doświadczenia?', 'Tak. Większość osób zaczyna od zera, a plan dopasowuję do Twojego poziomu.' ),
						array( 'clock', 'Kiedy trenujemy?', 'Termin ustalamy wspólnie: [dni i przedział godzin dostępnych terminów].' ),
						array( 'calendar', 'Jak często?', 'Zwykle [częstotliwość, np. raz w tygodniu]; przed konkretnym celem możemy trenować częściej.' ),
						array( 'backpack', 'Co zabrać?', 'Wygodny strój sportowy, wodę i [obuwie / boso na macie – do potwierdzenia].' ),
						array( 'shield-check', 'Ubezpieczenie', '[informacja o ubezpieczeniu NNW – do potwierdzenia przez Zleceniodawcę].' ),
						array( 'ticket', 'Multisport', '[czy karta Multisport obowiązuje na treningach indywidualnych – do potwierdzenia].' ),
					)
				)
		),
		15 => sekcja(
			'base',
			naglowek( 'Pytania o treningi indywidualne dla dorosłych', 'Pytania', 'Jeśli nie znajdziesz tu odpowiedzi, zadzwoń lub napisz. Odpowiadam tego samego dnia.' )
				. faq(
					array(
						'Czy muszę mieć kondycję, żeby zacząć?' => 'Nie. Pierwsze treningi układam tak, żeby dało się je wykonać bez przygotowania. Kondycja rośnie razem z umiejętnościami, a tempo zawsze dopasowujemy do Ciebie.',
						'Mam ponad 40 (50, 60) lat. Czy to dla mnie?' => 'Tak. Trening indywidualny jest szczególnie dobry dla osób, które wolą spokojne tempo. Dobieram techniki do Twoich możliwości i omijam ćwiczenia obciążające stawy, jeśli tego potrzebujesz.',
						'Czym trening indywidualny różni się od zajęć w Grupie?' => 'Na treningu 1:1 cały czas trenera należy do Ciebie. Szybciej poprawiamy błędy, możemy skupić się na jednym celu i ustalić termin poza stałym Grafikiem. Grupa daje z kolei więcej partnerów do ćwiczeń i niższą cenę.',
						'Ile kosztuje trening indywidualny?' => 'Cenę ustalamy indywidualnie: [cena pojedynczego treningu / pakietu – do uzupełnienia]. Pierwszy trening jest bezpłatny.',
						'Jak szybko nauczę się bronić?'  => 'Pierwszą użyteczną technikę poznasz już na pierwszym spotkaniu. Żeby reagować odruchowo, potrzeba regularnych powtórzeń, zwykle [orientacyjna liczba spotkań – do potwierdzenia].',
						'Czy mogę przyjść z partnerem, partnerką lub koleżanką?' => '[Czy możliwy trening w parze / mini-grupie – do potwierdzenia przez Zleceniodawcę].',
						'Czy trening jest bezpieczny?'   => 'Tak. Ćwiczymy kontrolowanie i z ochraniaczami tam, gdzie to potrzebne. Przed treningiem pytam o zdrowie, a każde nowe ćwiczenie pokazuję najpierw powoli.',
						'Co zabrać na pierwszy trening?' => 'Wygodny strój sportowy, wodę i [obuwie / ćwiczymy boso – do potwierdzenia]. Rękawice i tarcze zapewniam ja.',
						'Gdzie odbywają się treningi?'   => 'W [nazwa i adres Lokalizacji]. [Opcjonalnie: możliwość dojazdu do klienta – do potwierdzenia].',
						'Jak odwołać lub przełożyć trening?' => 'Napisz lub zadzwoń najpóźniej [termin odwołania, np. 24 godziny] przed spotkaniem, a znajdziemy nowy termin.',
					)
				)
		),
		16 => false,
		17 => sekcja(
			'light',
			naglowek( 'Co mówią dorośli, którzy trenują ze mną', 'Opinie', 'Prawdziwe opinie z Google i Facebooka, bez poprawek.', true )
				. \pw_pattern_block( 'pw/reviews' )
		),
		18 => false,
		19 => sekcja(
			'light',
			naglowek( 'Gdzie odbywają się treningi indywidualne', 'Gdzie trenujemy', 'Treningi 1:1 prowadzę w [nazwa Lokalizacji]. Dojazd i parking opisuję poniżej.' )
				. \pw_pattern_block( 'pw/locations', array( 'tryb' => 'wszystkie' ) )
		),
		20 => sekcja(
			'base',
			naglowek( 'Zobacz też inne treningi' )
				. karty_ofert(
					array(
						PW_OFFER_PAGE_SLUGS[3] => array(
							'tytul'         => 'Treningi indywidualne dla dzieci w [mieście]',
							'tekst'         => 'Trening 1:1 dla dziecka, które chce nabrać pewności siebie we własnym tempie.',
							'przyciskTekst' => 'Zobacz ofertę',
						),
						PW_OFFER_PAGE_SLUGS[0] => array(
							'tytul'         => 'Samoobrona dla dzieci i młodzieży Chorzów',
							'tekst'         => 'Treningi w Grupach wiekowych dla dzieci i nastolatków.',
							'przyciskTekst' => 'Zobacz ofertę',
						),
						PW_OFFER_PAGE_SLUGS[1] => array(
							'tytul'         => 'Samoobrona dla dzieci i młodzieży Katowice',
							'tekst'         => 'Treningi w Grupach wiekowych dla dzieci i nastolatków.',
							'przyciskTekst' => 'Zobacz ofertę',
						),
					)
				)
		),
		21 => cta( 'Umów bezpłatny trening 1:1', 'Zadzwoń lub napisz, a w ciągu kilku dni spotkamy się na sali.' ),
	)
);
