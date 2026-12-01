<?php
/**
 * Title: Opinie
 * Slug: pw/sekcja-opinie
 * Categories: pw-sekcje
 * Keywords: opinie, referencje, recenzje
 * Description: Opinie z Biblioteki mediów, 6 widocznych.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'opinie' );
