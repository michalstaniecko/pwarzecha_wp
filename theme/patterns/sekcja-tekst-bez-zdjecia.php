<?php
/**
 * Title: Tekst bez zdjęcia
 * Slug: pw/sekcja-tekst-bez-zdjecia
 * Categories: pw-sekcje
 * Keywords: tekst, opis, SEO, zasady
 * Description: H2 i tekst w szerokości do czytania.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'tekst-zdjecie', array( 'media' => 'brak' ) );
