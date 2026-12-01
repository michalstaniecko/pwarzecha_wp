<?php
/**
 * Title: Lokalizacja (jedna)
 * Slug: pw/sekcja-lokalizacja
 * Categories: pw-sekcje
 * Keywords: lokalizacja, sala, adres, mapa, dojazd
 * Description: Karta Lokalizacji zaznaczonej w panelu strony.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja(
	'lokalizacje',
	array(
		'tryb'  => 'jedna',
		'tytul' => 'Gdzie trenujemy',
	)
);
