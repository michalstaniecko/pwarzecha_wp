<?php
/**
 * Title: Kafelki zalet
 * Slug: pw/sekcja-kafelki-zalet
 * Categories: pw-sekcje
 * Keywords: kafelki, zalety, zdjęcia, dlaczego warto
 * Description: Sześć kafelków ze zdjęciem, tytułem i krótkim tekstem.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'kafelki-zdjec' );
