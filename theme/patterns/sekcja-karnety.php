<?php
/**
 * Title: Karnety
 * Slug: pw/sekcja-karnety
 * Categories: pw-sekcje
 * Keywords: karnety, cennik, ceny
 * Description: Karty Karnetów z ceną i listą „co obejmuje”.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'karnety' );
