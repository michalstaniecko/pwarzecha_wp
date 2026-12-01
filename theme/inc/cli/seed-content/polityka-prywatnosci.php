<?php
/**
 * Seed content (#93): Polityka prywatności, skeleton from #22 – headings and the parts proposed
 * in the ticket; the legal text stays `[Treść prawna od Zleceniodawcy.]`. No CtaBar (#29).
 *
 * @package PW
 */

namespace PW\Cli\Seed;

defined( 'ABSPATH' ) || exit;

$pw_seed_zl = '[Treść prawna od Zleceniodawcy.]';

return implode(
	"\n\n",
	array(
		hero(
			array(
				'media'        => 'brak',
				'tytul'        => 'Polityka prywatności i plików cookies',
				'lead'         => 'Tu wyjaśniam, jakie dane przetwarzam, gdy kontaktujesz się w sprawie zajęć, i jakich plików cookies używa ta strona.',
				'meta'         => 'Ostatnia aktualizacja: [data]',
				'ctaPokaz'     => false,
				'telefonPokaz' => false,
				'linijkaPokaz' => false,
			)
		),
		sekcja(
			'base',
			naglowek_tresci( 'Kto jest administratorem danych?' )
				. akapity( $pw_seed_zl . ' Administratorem danych jest [nazwa firmy / imię i nazwisko Trenera], [adres], NIP [NIP]. W sprawach danych osobowych możesz pisać na [e-mail] lub dzwonić pod [telefon].' )
				. naglowek_tresci( 'Jakie dane przetwarzam i skąd je mam?' )
				. naglowek_tresci( 'Kontakt telefoniczny, e-mail i Messenger', 3 )
				. akapity( $pw_seed_zl )
				. naglowek_tresci( 'Zapis dziecka na zajęcia', 3 )
				. akapity( '[Treść prawna od Zleceniodawcy: dane rodzica/opiekuna i dziecka podawane przy zapisie, np. imię, nazwisko, wiek, Grupa, Lokalizacja.]' )
				. naglowek_tresci( 'Zdjęcia i filmy z treningów', 3 )
				. akapity( '[Treść prawna od Zleceniodawcy: wizerunek dzieci publikowany wyłącznie za zgodą rodziców; gdzie (strona, Facebook, Instagram, TikTok, YouTube); jak wycofać zgodę.]' )
				. naglowek_tresci( 'Opinie', 3 )
				. akapity( '[Treść prawna od Zleceniodawcy: Opinie publikowane jako zrzuty z Google i Facebooka.]' )
				. naglowek_tresci( 'W jakim celu i na jakiej podstawie?' )
				. akapity( '[Treść prawna od Zleceniodawcy: cele (odpowiedź na zapytanie, organizacja zajęć, rozliczenia, statystyki strony, publikacja wizerunku) i podstawy z art. 6 RODO dla każdego celu.]' )
				. naglowek_tresci( 'Pliki cookies i baner zgód (CookieYes)' )
				. naglowek_tresci( 'Czym są pliki cookies', 3 )
				. akapity( $pw_seed_zl )
				. naglowek_tresci( 'Jakie kategorie cookies stosuję', 3 )
				. akapity( '[Treść prawna od Zleceniodawcy: niezbędne, analityczne; ewentualnie funkcjonalne/marketingowe – zgodnie z kategoriami skonfigurowanymi w CookieYes.]' )
				. naglowek_tresci( 'Lista plików cookies', 3 )
				. akapity( '[Tabela cookies z audytu cookies CookieYes: nazwa, dostawca, cel, czas przechowywania.]' )
				. naglowek_tresci( 'Jak zmienić lub wycofać zgodę', 3 )
				. akapity( 'W każdej chwili możesz zmienić swoje wybory. Ten sam link jest w stopce każdej strony jako „Ustawienia cookies”.' )
				. \pw_pattern_block( 'pw/cookie-settings' )
				. naglowek_tresci( 'Google Analytics 4 i Google Consent Mode' )
				. akapity( '[Treść prawna od Zleceniodawcy: dostawca Google Ireland Ltd., cel (statystyki odwiedzin), podstawa (zgoda), przekazywanie danych poza EOG, okres przechowywania danych w GA4, link do polityki Google.]' )
				. naglowek_tresci( 'Filmy YouTube i Mapy Google' )
				. akapity( '[Treść prawna od Zleceniodawcy: YouTube (Google, tryb nocookie) przy odtwarzaniu filmów; Mapy Google przy kliknięciu „Wyznacz trasę” lub „Pokaż mapę”. W obu przypadkach dane trafiają do Google dopiero po kliknięciu.]' )
				. naglowek_tresci( 'Media społecznościowe' )
				. akapity( '[Treść prawna od Zleceniodawcy: profile na Facebooku, Instagramie, TikToku, YouTube i Messenger; współadministrowanie danymi z Meta/TikTok/Google na profilach.]' )
				. naglowek_tresci( 'Komu przekazuję dane?' )
				. akapity( '[Treść prawna od Zleceniodawcy: podmioty przetwarzające, np. hosting [nazwa dostawcy hostingu produkcyjnego], poczta e-mail [dostawca skrzynki], CookieYes, Google; księgowość – jeśli dotyczy.]' )
				. naglowek_tresci( 'Jak długo przechowuję dane?' )
				. akapity( $pw_seed_zl )
				. naglowek_tresci( 'Twoje prawa' )
				. akapity( '[Treść prawna od Zleceniodawcy: dostęp, sprostowanie, usunięcie, ograniczenie, przenoszenie, sprzeciw, cofnięcie zgody w dowolnym momencie (w tym zgód cookies – link do banera).]' )
				. naglowek_tresci( 'Skarga do Prezesa UODO' )
				. akapity( $pw_seed_zl )
				. naglowek_tresci( 'Zmiany polityki prywatności' )
				. akapity( $pw_seed_zl . ' Data ostatniej aktualizacji jest podana na górze strony.' ),
			'',
			'content'
		),
	)
);
