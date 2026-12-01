<?php
/**
 * Title: Aktualności
 * Slug: pw/sekcja-aktualnosci
 * Categories: pw-sekcje
 * Keywords: aktualności, wpisy, blog, newsy
 * Description: Trzy najnowsze Aktualności z linkiem do listy.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'aktualnosci' );
