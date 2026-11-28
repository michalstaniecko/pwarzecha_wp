<?php
/**
 * Server render of pw/cta-bar (#63): punkt kontaktu on its own navy band (outside pw/section,
 * ADR 0013) – H2, one sentence, optional „Umów…” and the phone and e-mail buttons from
 * Dane strony (pw_kontakt()).
 *
 * A missing phone or e-mail leaves its button out; no buttons at all → nothing. The section is
 * labelled by its H2 (`naglowekId` from the editor or the pw_heading_id() fallback).
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

$pw_kontakt = pw_kontakt();
$pw_buttons = array();

if ( ! empty( $attributes['umowPokaz'] ) ) {
	$pw_cel       = trim( (string) ( $attributes['umowCel'] ?? 'auto' ) );
	$pw_umow      = trim( (string) ( $attributes['umowTekst'] ?? '' ) );
	$pw_buttons[] = pw_button(
		array(
			'variant' => 'primary',
			'text'    => '' !== $pw_umow ? $pw_umow : __( 'Umów pierwszy trening', 'pw-theme' ),
			'href'    => '' === $pw_cel || 'auto' === $pw_cel ? pw_contact_target() : $pw_cel,
		)
	);
}
if ( '' !== pw_tel_href( $pw_kontakt['telefon'] ) ) {
	$pw_buttons[] = pw_button(
		array(
			'variant' => 'phone',
			'text'    => $pw_kontakt['telefon'],
		)
	);
}
if ( '' !== pw_mailto_href( $pw_kontakt['email'] ) ) {
	$pw_buttons[] = pw_button(
		array(
			'variant' => 'email',
			'text'    => $pw_kontakt['email'],
		)
	);
}
if ( ! $pw_buttons ) {
	return;
}

$pw_tytul   = (string) ( $attributes['tytul'] ?? '' );
$pw_tekst   = (string) ( $attributes['tekst'] ?? '' );
$pw_has_h2  = '' !== trim( wp_strip_all_tags( $pw_tytul ) );
$pw_has_p   = '' !== trim( wp_strip_all_tags( $pw_tekst ) );
$pw_id      = pw_heading_id( $pw_tytul, (string) ( $attributes['naglowekId'] ?? '' ) );
$pw_wrapper = array( 'class' => 'sp-cta-band' );
if ( $pw_has_h2 ) {
	$pw_wrapper['aria-labelledby'] = $pw_id;
}
?>
<section <?php echo get_block_wrapper_attributes( $pw_wrapper ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<div class="sp-cta-band__inner sp-container">
		<?php if ( $pw_has_h2 || $pw_has_p ) : ?>
			<div class="sp-cta-band__text">
				<?php if ( $pw_has_h2 ) : ?>
					<h2 class="sp-h2" id="<?php echo esc_attr( $pw_id ); ?>"><?php echo wp_kses_post( $pw_tytul ); ?></h2>
				<?php endif; ?>
				<?php if ( $pw_has_p ) : ?>
					<p><?php echo wp_kses_post( $pw_tekst ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<div class="sp-btn-row sp-cta-band__actions">
			<?php echo implode( '', $pw_buttons ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?>
		</div>
	</div>
</section>
