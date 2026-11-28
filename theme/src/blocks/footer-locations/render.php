<?php
/**
 * Server render of pw/footer-locations (#80): footer column „Lokalizacje” – per Lokalizacja
 * (`menu_order`) the city, linked to its Strona oferty when set, and the address from the same
 * fields as the schema (NAP). No Lokalizacje → nothing.
 *
 * @package PW
 */

$pw_places = array();
foreach ( pw_lokalizacje() as $pw_lokalizacja ) {
	$pw_city    = trim( (string) ( $pw_lokalizacja['miasto'] ?? '' ) );
	$pw_city    = '' !== $pw_city ? $pw_city : trim( (string) ( $pw_lokalizacja['nazwa'] ?? '' ) );
	$pw_address = pw_lokalizacja_adres( $pw_lokalizacja );
	if ( '' === $pw_city && '' === $pw_address ) {
		continue;
	}
	$pw_url = (string) ( $pw_lokalizacja['stronaOfertyUrl'] ?? '' );
	if ( '' !== $pw_city ) {
		$pw_city = '' !== $pw_url ? '<a href="' . esc_url( $pw_url ) . '">' . esc_html( $pw_city ) . '</a>' : '<span>' . esc_html( $pw_city ) . '</span>';
	}
	$pw_places[] = implode( '<br>', array_filter( array( $pw_city, esc_html( $pw_address ) ), static fn( string $part ): bool => '' !== $part ) );
}

if ( array() === $pw_places ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<h2 class="sp-footer__title"><?php esc_html_e( 'Lokalizacje', 'pw-theme' ); ?></h2>
	<ul class="sp-footer__places">
		<?php foreach ( $pw_places as $pw_place ) : ?>
			<li class="sp-footer__row"><?php echo pw_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?><address><?php echo $pw_place; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></address></li>
		<?php endforeach; ?>
	</ul>
</div>
