<?php
/**
 * Title: Hero duży
 * Slug: pw/sekcja-hero-duzy
 * Categories: pw-sekcje
 * Keywords: hero, strona główna, duży, zdjęcie, H1
 * Description: Wysoki nagłówek strony głównej ze zdjęciem w tle.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'hero', array( 'atrybuty' => array( 'rozmiar' => 'duzy' ) ) );
