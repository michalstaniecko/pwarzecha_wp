<?php
/**
 * Title: Tekst ze zdjęciem po lewej
 * Slug: pw/sekcja-tekst-zdjecie-lewo
 * Categories: pw-sekcje
 * Keywords: tekst, zdjęcie, opis
 * Description: H2 i tekst, zdjęcie 4:3 po lewej.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'tekst-zdjecie', array( 'media' => 'lewo' ) );
