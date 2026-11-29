<?php
/**
 * Server render of pw/contact (#62): phone (accent, with the phone hours), e-mail and Messenger,
 * all from Dane strony (pw_kontakt()), never typed in. Each item is one card link with the full
 * number / address as its text; the e-mail may break after the "@" (`<wbr>`). Only the first block on a page gets `id="kontakt"`
 * (pw_contact_anchor_claim()). No data → nothing on the front end, a hint in the editor preview.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

$pw_items = pw_contact_items( pw_kontakt(), false !== ( $attributes['pokazMessenger'] ?? true ) );
if ( ! $pw_items ) {
	if ( pw_in_editor_preview() ) {
		printf(
			'<p %s>%s</p>',
			get_block_wrapper_attributes( array( 'class' => 'sp-contact-empty' ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes.
			esc_html__( 'Kontakt: uzupełnij Dane strony (telefon, e-mail lub Messenger), żeby blok pojawił się na stronie.', 'pw-theme' )
		);
	}
	return;
}

$pw_wrapper = array( 'class' => 'sp-contact' );
if ( pw_contact_anchor_claim() ) {
	$pw_wrapper['id'] = 'kontakt';
}
?>
<div <?php echo get_block_wrapper_attributes( $pw_wrapper ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<?php
	foreach ( $pw_items as $pw_item ) :
		$pw_class = 'phone' === $pw_item['typ'] ? 'sp-contact__item sp-contact__item--phone' : 'sp-contact__item';
		$pw_hint  = '' === $pw_item['wskazowka'] ? '' : '<span class="sp-contact__hint">' . esc_html( $pw_item['wskazowka'] ) . '</span>';
		$pw_value = esc_html( $pw_item['wartosc'] );
		if ( 'email' === $pw_item['typ'] ) {
			$pw_value = preg_replace( '/@/', '@<wbr>', $pw_value, 1 );
		}
		?>
		<a class="<?php echo esc_attr( $pw_class ); ?>" href="<?php echo esc_url( $pw_item['href'], array( 'tel', 'mailto', 'https' ) ); ?>">
			<span class="sp-contact__icon" aria-hidden="true"><?php echo pw_icon( $pw_item['ikona'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_icon(). ?></span>
			<span class="sp-contact__text"><span class="sp-contact__label"><?php echo esc_html( $pw_item['etykieta'] ); ?></span><span class="sp-contact__value"><?php echo $pw_value; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_html() above, only <wbr> added. ?></span><?php echo $pw_hint; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_html() above. ?></span>
		</a>
	<?php endforeach; ?>
</div>
