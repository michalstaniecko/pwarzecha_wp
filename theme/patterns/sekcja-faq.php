<?php
/**
 * Title: FAQ
 * Slug: pw/sekcja-faq
 * Categories: pw-sekcje
 * Keywords: faq, pytania, odpowiedzi
 * Description: Pytania i odpowiedzi, pierwsze otwarte.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'faq' );
