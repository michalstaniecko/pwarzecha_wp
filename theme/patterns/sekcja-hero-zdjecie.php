<?php
/**
 * Title: Hero ze zdjęciem
 * Slug: pw/sekcja-hero-zdjecie
 * Categories: pw-sekcje
 * Keywords: hero, nagłówek strony, zdjęcie, H1
 * Description: Nagłówek strony z H1, leadem, przyciskiem, telefonem i zdjęciem w tle.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'hero' );
