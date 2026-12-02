<?php
/**
 * Title: Film
 * Slug: pw/sekcja-film
 * Categories: pw-sekcje
 * Keywords: film, wideo, youtube
 * Description: Jeden film YouTube (fasada) z H2 i leadem.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'film' );
