<?php
/**
 * Title: Tekst ze zdjęciem po prawej
 * Slug: pw/sekcja-tekst-zdjecie-prawo
 * Categories: pw-sekcje
 * Keywords: tekst, zdjęcie, opis, intro
 * Description: H2 i tekst, zdjęcie 4:3 po prawej.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'tekst-zdjecie' );
