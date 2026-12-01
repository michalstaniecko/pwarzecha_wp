<?php
/**
 * Title: Lokalizacje (wszystkie)
 * Slug: pw/sekcja-lokalizacje
 * Categories: pw-sekcje
 * Keywords: lokalizacje, sale, adres, mapa, dojazd
 * Description: Karty wszystkich Lokalizacji z adresem i dojazdem.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'lokalizacje' );
