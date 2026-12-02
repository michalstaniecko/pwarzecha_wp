<?php
/**
 * Title: Jak wygląda pierwszy trening
 * Slug: pw/sekcja-pierwszy-trening
 * Categories: pw-sekcje
 * Keywords: kafelki, ikony, kroki, pierwszy trening, współpraca
 * Description: Cztery kafelki z ikoną (kroki) w czterech kolumnach.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja(
	'kafelki-ikon',
	array(
		'tytul'   => 'Jak wygląda pierwszy trening',
		'kolumny' => '4',
		'kafelki' => array(
			array( 'tytul' => '[Krok 1]' ),
			array( 'tytul' => '[Krok 2]' ),
			array( 'tytul' => '[Krok 3]' ),
			array( 'tytul' => '[Krok 4]' ),
		),
	)
);
