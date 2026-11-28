<?php
/**
 * Server render of `pw/locations` (#72, ADR 0008): one Lokalizacja card (`jedna`) or all of them
 * (`wszystkie`), film only in `jedna`. Nothing when there is no Lokalizacja to show.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @var WP_Block             $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$pw_tryb  = 'wszystkie' === ( $attributes['tryb'] ?? '' ) ? 'wszystkie' : 'jedna';
$pw_lista = pw_locations_lista( $attributes, (int) ( $block->context['postId'] ?? get_the_ID() ) );
if ( array() === $pw_lista ) {
	return;
}
$pw_mapa = ! empty( $attributes['pokazMape'] );
if ( $pw_mapa ) {
	// Shared facade of #64; only here, not in block.json, so cards without a map or film load no JS.
	wp_enqueue_script_module( 'pw/facade' );
}
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<?php if ( 'wszystkie' === $pw_tryb ) : ?>
		<div class="sp-locations">
			<?php foreach ( $pw_lista as $pw_lokalizacja ) : ?>
				<?php echo pw_location_card( $pw_lokalizacja, $pw_mapa ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<?php echo pw_location_card( $pw_lista[0], $pw_mapa ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?>
		<?php if ( ! empty( $attributes['pokazFilm'] ) ) : ?>
			<?php echo pw_location_film( $pw_lista[0] ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output, escaped in pw/video. ?>
		<?php endif; ?>
	<?php endif; ?>
</div>
