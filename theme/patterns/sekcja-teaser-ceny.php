<?php
/**
 * Title: Teaser ceny
 * Slug: pw/sekcja-teaser-ceny
 * Categories: pw-sekcje
 * Keywords: cena, ile kosztuje, cennik, od
 * Description: „Od X zł / mies.” z najtańszego Karnetu i link do Cennika.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'teaser-ceny' );
