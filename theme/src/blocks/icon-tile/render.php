<?php
/**
 * Server render of pw/icon-tile (#61): decorative icon, H3, short text and up to 2 actions.
 * Phone and e-mail actions come from Dane strony (pw_kontakt()), never from typed text.
 * Empty title → nothing (H3 is required).
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

$pw_tytul = trim( wp_kses( (string) ( $attributes['tytul'] ?? '' ), array() ) );
if ( '' === $pw_tytul ) {
	return;
}

$pw_tekst = trim(
	wp_kses(
		(string) ( $attributes['tekst'] ?? '' ),
		array(
			'strong' => array(),
			'em'     => array(),
		)
	)
);
$pw_ikona = (string) ( $attributes['ikona'] ?? '' );
$pw_icon  = '' === $pw_ikona ? '' : pw_icon( $pw_ikona );
$pw_links = pw_icon_tile_links( (array) ( $attributes['akcje'] ?? array() ) );
?>
<article <?php echo get_block_wrapper_attributes( array( 'class' => 'sp-icon-tile' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<?php if ( '' !== $pw_icon ) : ?>
		<span class="sp-icon-tile__icon"><?php echo $pw_icon; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_icon(). ?></span>
	<?php endif; ?>
	<h3 class="sp-icon-tile__title"><?php echo $pw_tytul; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses() without tags above. ?></h3>
	<?php if ( '' !== $pw_tekst ) : ?>
		<p><?php echo $pw_tekst; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses() above. ?></p>
	<?php endif; ?>
	<?php echo pw_icon_tile_actions( $pw_links ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_icon_tile_actions(). ?>
</article>
