<?php
/**
 * Title: Pasek CTA
 * Slug: pw/sekcja-cta-bar
 * Categories: pw-sekcje
 * Keywords: cta, wezwanie, telefon, e-mail, zadzwoń
 * Description: H2, zdanie i przyciski „Zadzwoń” i „Napisz e-mail”.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'cta-bar' );
