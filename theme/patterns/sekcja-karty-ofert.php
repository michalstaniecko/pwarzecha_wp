<?php
/**
 * Title: Karty ofert (6)
 * Slug: pw/sekcja-karty-ofert
 * Categories: pw-sekcje
 * Keywords: oferta, karty, strony oferty, zajęcia
 * Description: Sześć kart Stron oferty w kolejności menu.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'karty-ofert' );
