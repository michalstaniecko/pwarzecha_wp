<?php
/**
 * Title: Wartości: czego unikamy, co robimy
 * Slug: pw/sekcja-wartosci
 * Categories: pw-sekcje
 * Keywords: wartości, checklista, lista, czego unikamy, co robimy
 * Description: Tekst ze zdjęciem z listami ❌/✅.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'wartosci' );
