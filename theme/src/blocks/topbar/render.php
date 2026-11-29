<?php
/**
 * Server render of pw/topbar (#77, DS bundle B:441–458): contact bar above the header – phone,
 * e-mail (full on wide screens, `kontakt@…` on narrow ones, both in the HTML) and the
 * „free first training” line, all from Dane strony. Empty fields are hidden, all empty → nothing.
 * Only the free line (hidden on narrow screens) → `sp-topbar--free-only`: no empty strip there.
 *
 * @package PW
 */

$pw_kontakt = pw_kontakt();
$pw_tel     = pw_tel_href( $pw_kontakt['telefon'] );
$pw_mailto  = pw_mailto_href( $pw_kontakt['email'] );
$pw_free    = trim( $pw_kontakt['topbarTekst'] );

if ( '' === $pw_tel && '' === $pw_mailto && '' === $pw_free ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => '' === $pw_tel && '' === $pw_mailto ? 'sp-topbar sp-topbar--free-only' : 'sp-topbar' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<div class="sp-topbar__inner sp-container sp-container--gutter">
		<div class="sp-topbar__contacts">
			<?php if ( '' !== $pw_tel ) : ?>
				<a class="sp-topbar__phone" href="<?php echo esc_url( $pw_tel ); ?>"><?php echo pw_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?><span><?php echo esc_html( $pw_kontakt['telefon'] ); ?></span></a>
			<?php endif; ?>
			<?php if ( '' !== $pw_mailto ) : ?>
				<a class="sp-topbar__email" href="<?php echo esc_url( $pw_mailto ); ?>" aria-label="<?php echo esc_attr( $pw_kontakt['email'] ); ?>"><?php echo pw_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?><span class="sp-topbar__email-full"><?php echo esc_html( $pw_kontakt['email'] ); ?></span><span class="sp-topbar__email-short"><?php echo esc_html( pw_email_short( $pw_kontakt['email'] ) ); ?></span></a>
			<?php endif; ?>
		</div>
		<?php if ( '' !== $pw_free ) : ?>
			<p class="sp-topbar__free"><?php echo pw_icon( 'gift' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?><span><?php echo esc_html( $pw_free ); ?></span></p>
		<?php endif; ?>
	</div>
</div>
