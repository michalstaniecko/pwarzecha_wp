<?php
/**
 * Title: Hero bez zdjęcia
 * Slug: pw/sekcja-hero-bez-zdjecia
 * Categories: pw-sekcje
 * Keywords: hero, nagłówek strony, H1, bez zdjęcia
 * Description: Nagłówek strony z H1 i leadem na jasnym tle.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'hero', array( 'atrybuty' => array( 'media' => 'brak' ) ) );
