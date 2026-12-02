<?php
/**
 * Title: Zobacz też (3 karty ofert)
 * Slug: pw/sekcja-zobacz-tez
 * Categories: pw-sekcje
 * Keywords: zobacz też, oferta, karty, powiązane
 * Description: Trzy karty powiązanych Stron oferty.
 * Inserter: yes
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( 'inc/patterns/sekcje.php' );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup, escaped in inc/patterns/.
echo pw_sekcja(
	'karty-ofert',
	array(
		'tytul' => 'Zobacz też',
		'slugi' => array_slice( PW_OFFER_PAGE_SLUGS, 0, 3 ),
	)
);
