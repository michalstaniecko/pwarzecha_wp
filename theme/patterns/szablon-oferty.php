<?php
/**
 * Title: Szablon oferty
 * Slug: pw/szablon-oferty
 * Categories: pw-szablony
 * Block Types: core/post-content
 * Post Types: page
 * Description: 21 Sekcji Strony oferty (#31): skopiuj, przesuń albo usuń te, których strona nie potrzebuje.
 * Inserter: yes
 *
 * „Inserter: yes” although only the „Choose a pattern” modal of a new page needs it: WordPress
 * 7.1.5 builds that modal from inserter patterns only, so `Inserter: no` hides it there too.
 * The category „Szablony stron” keeps it out of „Uncategorized” in the inserter.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/szablon-oferty.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_szablon_oferty( pw_pattern_trener_id() );
