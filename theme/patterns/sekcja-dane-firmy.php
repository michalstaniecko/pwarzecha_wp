<?php
/**
 * Title: Dane firmy i Social
 * Slug: pw/sekcja-dane-firmy
 * Categories: pw-sekcje
 * Keywords: dane firmy, NIP, adres, social, facebook, instagram
 * Description: Dane firmy z Danych strony i linki do mediów społecznościowych.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'dane-firmy' );
