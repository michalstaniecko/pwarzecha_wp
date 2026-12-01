<?php
/**
 * Title: Grafik jednej Lokalizacji
 * Slug: pw/sekcja-grafik-lokalizacji
 * Categories: pw-sekcje
 * Keywords: grafik, plan zajęć, godziny, lokalizacja
 * Description: Grafik Lokalizacji zaznaczonej w panelu strony; kotwica #grafik.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'grafik', array( 'tryb' => 'jedna' ) );
