<?php
/**
 * Title: Kontakt
 * Slug: pw/sekcja-kontakt
 * Categories: pw-sekcje
 * Keywords: kontakt, telefon, e-mail, messenger, zapisy
 * Description: Telefon, e-mail i Messenger z Danych strony; kotwica #kontakt.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja( 'kontakt' );
