<?php
/**
 * Server render of pw/footer-contact (#80): footer column „Zapisy i kontakt” – phone and e-mail
 * enlarged (ways to sign up), Messenger. Empty fields are hidden, all empty → nothing.
 *
 * @package PW
 */

$pw_kontakt = pw_kontakt();
$pw_rows    = array();

$pw_tel = pw_tel_href( $pw_kontakt['telefon'] );
if ( '' !== $pw_tel ) {
	$pw_rows[] = array( 'phone', 'sp-footer__row--big', $pw_tel, $pw_kontakt['telefon'] );
}
$pw_mailto = pw_mailto_href( $pw_kontakt['email'] );
if ( '' !== $pw_mailto ) {
	$pw_rows[] = array( 'mail', 'sp-footer__row--big', $pw_mailto, $pw_kontakt['email'] );
}
if ( '' !== $pw_kontakt['messenger'] ) {
	$pw_rows[] = array( 'message-circle', '', $pw_kontakt['messenger'], __( 'Messenger', 'pw-theme' ) );
}

if ( array() === $pw_rows ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'sp-footer__contact' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<h2 class="sp-footer__title"><?php esc_html_e( 'Zapisy i kontakt', 'pw-theme' ); ?></h2>
	<ul>
		<?php foreach ( $pw_rows as list( $pw_icon, $pw_modifier, $pw_href, $pw_text ) ) : ?>
			<li class="<?php echo esc_attr( trim( 'sp-footer__row ' . $pw_modifier ) ); ?>"><?php echo pw_icon( $pw_icon ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?><a href="<?php echo esc_url( $pw_href ); ?>"><?php echo esc_html( $pw_text ); ?></a></li>
		<?php endforeach; ?>
	</ul>
</div>
