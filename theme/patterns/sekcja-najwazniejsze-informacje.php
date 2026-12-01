<?php
/**
 * Title: Najważniejsze informacje
 * Slug: pw/sekcja-najwazniejsze-informacje
 * Categories: pw-sekcje
 * Keywords: kafelki, ikony, informacje, jak się zapisać, granat
 * Description: Dziewięć kafelków z ikoną na granatowym tle, z „Jak się zapisać?”.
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
		'tytul'   => 'Najważniejsze informacje',
		'kafelki' => pw_sekcja_kafelki_informacje(),
	)
);
