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
		'kafelki' => array(
			array(
				'ikona' => 'gift',
				'tytul' => 'Pierwszy trening jest bezpłatny',
			),
			pw_sekcja_kafelek_zapisy(),
			array(
				'ikona' => 'wallet',
				'tytul' => 'Ile kosztują zajęcia?',
			),
			array(
				'ikona' => 'user-check',
				'tytul' => 'Czy trzeba mieć doświadczenie?',
			),
			array(
				'ikona' => 'shield-check',
				'tytul' => 'Kiedy można dołączyć?',
			),
			array(
				'ikona' => 'shield-check',
				'tytul' => 'Jak często są treningi?',
			),
			array(
				'ikona' => 'backpack',
				'tytul' => 'Co zabrać na trening?',
			),
			array(
				'ikona' => 'file-text',
				'tytul' => 'Ubezpieczenie',
			),
			array(
				'ikona' => 'ticket',
				'tytul' => 'Multisport',
			),
		),
	)
);
