<?php
/**
 * Title: Aktualności – linki do ofert
 * Slug: pw/aktualnosci-linki-ofert
 * Inserter: no
 * Description: Lista linków do opublikowanych Stron oferty (pusta lista Aktualności, home.html).
 *
 * Links to the published Strony oferty in site-map order (PW_OFFER_PAGE_SLUGS, #30), read on
 * every render; none published → nothing (#86).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

$pw_links = '';
foreach ( PW_OFFER_PAGE_SLUGS as $pw_slug ) {
	$pw_page_id = pw_page_id_by_path( $pw_slug );
	if ( $pw_page_id > 0 ) {
		$pw_links .= '<!-- wp:list-item --><li><a class="sp-link" href="' . esc_url( (string) get_permalink( $pw_page_id ) ) . '">'
			. esc_html( get_the_title( $pw_page_id ) ) . '</a></li><!-- /wp:list-item -->';
	}
}
if ( '' === $pw_links ) {
	return;
}
?>
<!-- wp:list {"className":"sp-empty__links"} -->
<ul class="wp-block-list sp-empty__links"><?php echo $pw_links; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></ul>
<!-- /wp:list -->
