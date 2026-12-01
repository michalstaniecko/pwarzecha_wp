<?php
/**
 * Seed content (#93): Trener, texts from #18. The page has its own long bio – the synced
 * pattern „Trener” is not inserted here (#18).
 *
 * @package PW
 */

namespace PW\Cli\Seed;

defined( 'ABSPATH' ) || exit;

$pw_seed_karty  = array(
	array( 'Samoobrona dla dzieci i młodzieży w Chorzowie', 'Treningi grupowe w Grupach dobranych do wieku. Ruch, zabawa i nauka bezpiecznych zachowań.' ),
	array( 'Samoobrona dla dzieci i młodzieży w Katowicach', 'Regularne zajęcia dla dzieci i nastolatków w Katowicach, z naciskiem na pewność siebie.' ),
	array( 'Treningi indywidualne dla dorosłych', 'Trening jeden na jeden, w Twoim tempie i z celem, który razem ustalimy.' ),
	array( 'Treningi indywidualne dla dzieci', 'Zajęcia jeden na jeden dla dziecka, które potrzebuje więcej uwagi albo chce szybciej się rozwijać.' ),
	array( 'Zajęcia w przedszkolach na Śląsku', 'Bezpieczne zajęcia ruchowe z elementami samoobrony, dopasowane do przedszkolaków.' ),
	array( 'Zajęcia z samoobrony w szkołach i instytucjach', 'Warsztaty i cykle zajęć dla klas i grup, z naciskiem na bezpieczeństwo i reagowanie.' ),
);
$pw_seed_oferty = array();
foreach ( PW_OFFER_PAGE_SLUGS as $pw_seed_i => $pw_seed_slug ) {
	$pw_seed_oferty[ $pw_seed_slug ] = array(
		'tytul'         => $pw_seed_karty[ $pw_seed_i ][0],
		'tekst'         => $pw_seed_karty[ $pw_seed_i ][1],
		'przyciskTekst' => 'Zobacz ofertę',
	);
}

return implode(
	"\n\n",
	array(
		// 1 Hero.
		hero(
			array(
				'nadtytul' => 'O mnie',
				'tytul'    => 'Przemek – trener samoobrony dla dzieci i dorosłych',
				'lead'     => 'Uczę dzieci, młodzież i dorosłych, jak zachować spokój i zadbać o swoje bezpieczeństwo. Na moich treningach jest dużo ruchu i zabawy, a przy tym jasne zasady i szacunek do drugiej osoby.',
			)
		),
		// 2 Bio: kim jestem.
		tekst_zdjecie(
			array(
				'nadtytul'  => 'Kim jestem',
				'tytul'     => 'Kim jestem i dlaczego uczę dzieci samoobrony',
				'lead'      => 'Cześć, jestem Przemek. Prowadzę treningi samoobrony w Chorzowie i Katowicach, a moim celem jest, żeby każde dziecko wychodziło z sali pewniejsze siebie niż na nią weszło.',
				'proporcja' => '1:1',
			),
			akapity(
				'Moja przygoda ze sportami walki zaczęła się [w wieku / w roku: …], kiedy [krótka historia początków: co skłoniło Przemka do treningów]. Od tamtej pory trenuję [dyscypliny, np. …] i zdobyłem [stopnie / uprawnienia instruktorskie: …].',
				'Dzieci uczę od [rok / liczba lat]. Zaczynałem [gdzie i jak: np. jako asystent w klubie …, zajęcia w szkole …]. Szybko zobaczyłem, że dla dziecka samoobrona to dużo więcej niż techniki. To umiejętność powiedzenia „nie”, spokojnego wyjścia z trudnej sytuacji i poproszenia dorosłego o pomoc. Tego właśnie uczę najpierw.',
				'Dziś prowadzę treningi grupowe dla dzieci i młodzieży w Chorzowie i Katowicach, treningi indywidualne dla dzieci i dorosłych oraz zajęcia w przedszkolach i szkołach. [Opcjonalnie: liczba podopiecznych, liczba placówek, z którymi współpracuje – tylko jeśli Trener poda.]',
				'Na treningu stawiam na bezpieczeństwo i dobrą atmosferę. Dzieci ćwiczą w grupach dobranych do wieku, każde ćwiczenie zaczynam od wyjaśnienia „po co”, a technikę dopasowuję do możliwości dziecka. Nie ma u mnie krzyku ani zawstydzania; jest za to dużo pochwał, jasne zasady i konsekwencja.',
				'Prywatnie [1–2 zdania od Trenera: np. rodzina, pasje, co go motywuje – opcjonalnie].',
				'Jeśli zastanawiasz się, czy zajęcia są dla Twojego dziecka, przyjdźcie na pierwszy trening. Jest bezpłatny, a ja chętnie odpowiem na wszystkie pytania po zajęciach.'
			)
		),
		// 3 Doświadczenie i uprawnienia.
		sekcja(
			'light',
			naglowek( 'Doświadczenie i uprawnienia Trenera', 'Doświadczenie', 'Rodzic powinien wiedzieć, komu powierza dziecko. Oto, czym mogę się pochwalić jako trener.' )
				. kafelki_ikon(
					array(
						array( 'award', 'Uprawnienia instruktorskie', '[Nazwa uprawnień / kursu instruktora, organizacja wydająca, rok].' ),
						array( 'award', 'Stopnie i szkolenia', '[Stopnie w dyscyplinach, np. …; najważniejsze szkolenia i seminaria].' ),
						array( 'medal', '[X] lat pracy z dziećmi', 'Prowadzę zajęcia dla dzieci od [rok]. [1 zdanie o tym, z jakimi grupami wiekowymi pracuje].' ),
						array( 'user-check', 'Treningi grupowe i indywidualne', 'Prowadzę Grupy dzieci i młodzieży w Chorzowie i Katowicach oraz treningi indywidualne dla dzieci i dorosłych.' ),
						array( 'shield-check', 'Zajęcia w przedszkolach i szkołach', '[Liczba / przykłady placówek, z którymi współpracuje – tylko za zgodą placówek].' ),
						array( 'heart-pulse', '[Kurs pierwszej pomocy / inne]', '[Np. aktualny kurs pierwszej pomocy, niekaralność, ubezpieczenie OC – tylko jeśli dotyczy].' ),
					)
				)
		),
		// 4 Jak pracuję z dziećmi.
		tekst_zdjecie(
			array(
				'nadtytul' => 'Moje podejście',
				'tytul'    => 'Jak pracuję z dziećmi na treningu',
				'lead'     => 'Samoobrona to dla mnie przede wszystkim spokój, pewność siebie i dobre decyzje. Tak wygląda to w praktyce.',
			),
			checklista(
				array(
					'Krzyku i zawstydzania dziecka przy grupie',
					'Uczenia agresji i „bicia się dla zabawy”',
					'Ćwiczeń ponad możliwości wieku',
					'Rywalizacji za wszelką cenę',
					'Zostawiania dziecka samego z trudnym ćwiczeniem',
				),
				array(
					'Uczymy unikać konfliktu i wołać o pomoc',
					'Ćwiczymy w grupach dobranych do wieku',
					'Tłumaczymy każde ćwiczenie i jego cel',
					'Chwalimy postępy, nie tylko wygrane',
					'Dbamy o zasady i szacunek na sali',
				)
			)
		),
		// 5 Film.
		sekcja(
			'navy',
			naglowek( 'Zobacz, jak prowadzę trening', 'Na sali', 'Kilka minut z prawdziwych zajęć: rozgrzewka, ćwiczenia w parach i zabawy ruchowe.' )
				. \pw_pattern_block(
					'pw/video',
					array(
						'tytul' => '[tytuł filmu]',
						'meta'  => 'YouTube · [czas trwania]',
					)
				)
		),
		// 6 CTA.
		cta( 'Przyjdź z dzieckiem i poznajmy się na sali', 'Pierwszy trening jest zawsze bezpłatny. Zadzwoń albo napisz, a powiem, która Grupa będzie najlepsza dla Twojego dziecka.' ),
		// 7 Galeria.
		sekcja(
			'base',
			naglowek( 'Treningi, pokazy i zajęcia w szkołach', 'Galeria', 'Zdjęcia z naszych treningów w Chorzowie i Katowicach oraz z zajęć w przedszkolach i szkołach.' )
				. galeria()
		),
		// 8 Opinie.
		sekcja(
			'light',
			naglowek( 'Co mówią rodzice o treningach z Przemkiem', 'Opinie rodziców', 'Prawdziwe opinie rodziców i podopiecznych z Google i Facebooka.', true )
				. \pw_pattern_block( 'pw/reviews' )
		),
		// 9 Gdzie trenujemy.
		sekcja(
			'base',
			naglowek( 'Gdzie i jak możesz trenować ze mną', 'Oferta', 'Wybierz zajęcia dla siebie albo dla dziecka. Każdy pierwszy trening jest bezpłatny.' )
				. karty_ofert( $pw_seed_oferty )
		),
		// 10 FAQ.
		sekcja(
			'base',
			naglowek( 'Pytania o Trenera i treningi', 'Pytania rodziców', 'Odpowiedzi na pytania, które rodzice zadają mi najczęściej przed pierwszym treningiem.' )
				. faq(
					array(
						'Jakie uprawnienia ma Trener?' => '[Lista uprawnień i stopni od Trenera, 2–3 zdania; ta sama treść co w Sekcji z uprawnieniami, ale słowami].',
						'Czy prowadzisz zajęcia osobiście?' => '[Potwierdzenie od Trenera, np. czy wszystkie treningi prowadzi sam, czy z asystentem].',
						'Czy mogę zostać na sali podczas pierwszego treningu?' => '[Zasada od Trenera].',
						'Czy dziecko nie stanie się agresywne po zajęciach?' => 'Uczę, że najlepsza samoobrona to unikanie konfliktu. Dzieci ćwiczą techniki tylko w kontrolowanych warunkach i według jasnych zasad, a na każdym treningu rozmawiamy o tym, kiedy i jak z nich korzystać. [Do potwierdzenia przez Trenera.]',
						'Jak mogę się z Tobą skontaktować przed zapisem?' => 'Zadzwoń albo napisz e-mail lub wiadomość na Messengerze. Wszystkie dane znajdziesz na stronie <a href="/kontakt/">Kontakt</a>. [Opcjonalnie: kiedy Trener odpowiada.]',
					)
				)
		),
		// 11 CTA przed stopką.
		cta( 'Pierwszy trening jest bezpłatny', 'Wybierz dzień z Grafiku i daj znać, że przyjdziecie. Resztę omówimy na sali.' ),
	)
);
