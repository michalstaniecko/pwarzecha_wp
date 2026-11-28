<?php
/**
 * Server render of pw/social (#74): icon links to the social profiles of Dane strony in a fixed
 * order (pw_social_items()). Empty services are hidden, all empty → nothing on the front end and
 * a hint in the editor preview. Colours come from the surrounding context (`--sp-*`).
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

$pw_items = pw_social_items( pw_kontakt() );
if ( ! $pw_items ) {
	if ( pw_contact_in_preview() ) {
		printf(
			'<p %s>%s</p>',
			get_block_wrapper_attributes( array( 'class' => 'sp-social-empty' ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes.
			esc_html__( 'Social: uzupełnij Dane strony (Facebook, Instagram, YouTube lub TikTok), żeby blok pojawił się na stronie.', 'pw-theme' )
		);
	}
	return;
}

$pw_class = 'stopka' === ( $attributes['kontekst'] ?? '' ) ? 'sp-social sp-social--stopka' : 'sp-social';
?>
<ul <?php echo get_block_wrapper_attributes( array( 'class' => $pw_class ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<?php foreach ( $pw_items as $pw_item ) : ?>
		<li><a href="<?php echo esc_url( $pw_item['url'], array( 'https' ) ); ?>" aria-label="<?php echo esc_attr( $pw_item['etykieta'] ); ?>" rel="noopener" target="_blank"><?php echo pw_icon( $pw_item['ikona'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_icon(). ?></a></li>
	<?php endforeach; ?>
</ul>
