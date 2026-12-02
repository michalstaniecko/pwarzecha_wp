<?php
/**
 * Seed content (#93): 4 Aktualności, texts from #20 and #21 (placeholders kept). The fourth has
 * no featured image on purpose: it shows the default image of #87.
 *
 * @package PW
 */

namespace PW\Cli\Seed;

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'slug'    => 'pierwszy-trening-samoobrony-jak-przygotowac-dziecko',
		'tytul'   => 'Pierwszy trening samoobrony: jak przygotować dziecko?',
		'zajawka' => 'Co zabrać, jak się ubrać i co powiedzieć dziecku przed pierwszymi zajęciami. Krótki poradnik dla rodziców, którzy dopiero zaczynają.',
		'zdjecie' => true,
		'tresc'   => akapity( 'Pierwszy trening to dla dziecka nowa sala, nowa grupa i nowy dorosły, który mówi, co robić. Dla rodzica to pytanie, czy to w ogóle dobry pomysł. Dobra wiadomość: pierwszy trening jest zawsze bezpłatny, więc nic nie ryzykujecie. Poniżej zebrałem wszystko, o co rodzice pytają mnie najczęściej przed pierwszymi zajęciami w Chorzowie i Katowicach.' )
			. naglowek_tresci( 'Co zabrać na pierwszy trening?' )
			. akapity( 'Nie trzeba kupować specjalnego stroju ani sprzętu. Na początek wystarczy:' )
			. \pw_pattern_list(
				array(
					'wygodny strój sportowy: koszulka i spodenki albo dresy bez zamków i guzików,',
					'butelka wody podpisana imieniem dziecka,',
					'gumka do włosów, jeśli dziecko ma długie włosy,',
					'[obuwie: boso na macie / obuwie zmienne – do potwierdzenia przez Trenera].',
				),
				'',
				true
			)
			. akapity( 'Biżuterię, zegarki i spinki zostawcie w domu. Na macie mogą przeszkadzać i łatwo je zgubić.' )
			. naglowek_tresci( 'Jak wygląda pierwsze spotkanie?' )
			. akapity( 'Zajęcia zaczynają się od rozgrzewki w formie zabawy, dzięki czemu nowe dziecko szybko wchodzi w grupę. Potem ćwiczymy proste elementy: jak bezpiecznie upaść, jak stanąć pewnie, jak głośno i wyraźnie powiedzieć „nie”. Nikt nie musi niczego umieć na start.' )
			. naglowek_tresci( 'Czy rodzic może zostać na sali?', 3 )
			. akapity( '[Zasada obecności rodziców na pierwszym treningu – do uzupełnienia przez Trenera.] Jeśli dziecko jest nieśmiałe, napiszcie mi o tym przed zajęciami, a ustalimy, jak mu pomóc.' )
			. naglowek_tresci( 'Co, jeśli dziecko się wstydzi?', 3 )
			. akapity( 'To zupełnie normalne. Pozwalam najpierw popatrzeć i dołączyć, kiedy dziecko będzie gotowe. Na pierwszym treningu nikt nie jest oceniany.' )
			. naglowek_tresci( 'Jak się zapisać?' )
			. akapity( 'Zadzwoń albo napisz e-mail, a ustalimy dzień pierwszego treningu w Grupie dopasowanej do wieku dziecka. Godziny zajęć w obu miastach znajdziesz w <a href="/grafik/">Grafiku</a>, a ceny Karnetów w <a href="/cennik/">Cenniku</a>.' ),
	),
	array(
		'slug'    => 'pokazowy-trening-samoobrony-w-przedszkolu',
		'tytul'   => 'Pokazowy trening samoobrony w przedszkolu [nazwa przedszkola]',
		'zajawka' => 'Odwiedziliśmy przedszkolaków z [miasto]. Zobacz, jak wyglądają zajęcia samoobrony dla 4–6-latków i czego uczymy najmłodszych.',
		'zdjecie' => true,
		'tresc'   => akapity( '[Data wydarzenia] odwiedziłem przedszkole [nazwa przedszkola] w [miasto]. Na sali spotkało się [liczba] przedszkolaków z [nazwa grupy], a zajęcia trwały [czas trwania].' )
			. naglowek_tresci( 'Czego uczyliśmy przedszkolaki?' )
			. akapity( 'U najmłodszych samoobrona to przede wszystkim zabawa ruchowa z jasną zasadą: dbamy o siebie i o innych. W czasie zajęć dzieci:' )
			. \pw_pattern_list(
				array(
					'ćwiczyły bezpieczne upadanie na miękkiej macie,',
					'uczyły się stawać pewnie i mówić głośno „stop” i „nie”,',
					'grały w zabawy na refleks i koordynację,',
					'poznały zasadę, że w razie kłopotu szukamy zaufanego dorosłego.',
				),
				'',
				true
			)
			. naglowek_tresci( 'Zajęcia w Twoim przedszkolu' )
			. akapity( 'Prowadzę zajęcia samoobrony w przedszkolach jako zajęcia dodatkowe. Jeśli chcesz, żeby trening pokazowy odbył się w Waszej placówce, zobacz <a href="/zajecia-w-przedszkolach/">Zajęcia w przedszkolach</a> albo zadzwoń.' ),
	),
	array(
		'slug'    => 'nowy-grafik-zajec-chorzow-katowice',
		'tytul'   => 'Nowy Grafik zajęć w Chorzowie i Katowicach od [data]',
		'zajawka' => 'Od [data] zmieniają się godziny części Grup. Sprawdź, kiedy trenuje grupa Twojego dziecka i gdzie są jeszcze wolne miejsca.',
		'zdjecie' => true,
		'tresc'   => akapity( 'Od [data] obowiązuje nowy Grafik zajęć. Zmiany dotyczą [opis zmian, np. Grupy i godziny]. Pozostałe Grupy trenują bez zmian.' )
			. naglowek_tresci( 'Co się zmienia?' )
			. \pw_pattern_list(
				array(
					'[Lokalizacja Chorzów]: [Grupa] – [dzień], [godzina od–do],',
					'[Lokalizacja Katowice]: [Grupa] – [dzień], [godzina od–do].',
				),
				'',
				true
			)
			. akapity( 'Aktualne godziny wszystkich Grup są zawsze w <a href="/grafik/">Grafiku</a>. Ten wpis to tylko zapowiedź zmian, Grafik aktualizuję na bieżąco.' )
			. naglowek_tresci( 'Wolne miejsca i pierwszy trening' )
			. akapity( '[Informacja o wolnych miejscach w Grupach – do uzupełnienia.] Pierwszy trening jest zawsze bezpłatny. Zadzwoń albo napisz e-mail, a zarezerwuję miejsce dla Twojego dziecka.' ),
	),
	array(
		'slug'    => 'aktualnosc-bez-zdjecia',
		'tytul'   => '[Tytuł Aktualności bez zdjęcia wyróżniającego]',
		'zajawka' => '[Zajawka Aktualności.]',
		'zdjecie' => false,
		'tresc'   => akapity( '[Treść Aktualności – wpis testowy bez zdjęcia wyróżniającego: na liście i we wpisie pokazuje się domyślne zdjęcie motywu.]' ),
	),
);
