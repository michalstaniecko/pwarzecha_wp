<?php
/**
 * Title: Program z plakietką wieku
 * Slug: pw/sekcja-program
 * Categories: pw-sekcje
 * Keywords: program, grupa, wiek, plakietka, tekst, zdjęcie
 * Description: Program jednej Grupy: H2, plakietka wieku, tekst i zdjęcie.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'program' );
