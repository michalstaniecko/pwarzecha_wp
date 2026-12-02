<?php
/**
 * Title: Jak zacząć?
 * Slug: pw/sekcja-jak-zaczac
 * Categories: pw-sekcje
 * Keywords: kafelki, ikony, jak zacząć, kroki, jak się zapisać, granat
 * Description: Cztery kafelki z ikoną w czterech kolumnach na granatowym tle, z „Jak się zapisać?”.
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
		'tlo'     => 'navy',
		'tytul'   => 'Jak zacząć?',
		'kolumny' => '4',
		'kafelki' => array(
			pw_sekcja_kafelek_zapisy(),
			array(
				'ikona' => 'gift',
				'tytul' => 'Pierwszy trening jest bezpłatny',
			),
			array(
				'ikona' => 'backpack',
				'tytul' => 'Co zabrać na trening?',
			),
			array(
				'ikona' => 'user-check',
				'tytul' => '[...]',
			),
		),
	)
);
