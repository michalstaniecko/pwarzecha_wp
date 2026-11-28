<?php
/**
 * Server render of pw/offer-cards (#68): `sp-grid--3` around the rendered Karty ofert.
 * No rendered card → nothing.
 *
 * @package PW
 *
 * @var string $content Rendered inner cards.
 */

if ( '' === trim( $content ) ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'sp-grid sp-grid--3' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks. ?>
</div>
