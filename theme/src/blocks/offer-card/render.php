<?php
/**
 * Server render of pw/offer-card (#68): `sp-offer` = optional 4:3 photo (lazy) with the plakietka
 * over it (`sp-offer__tag`), then `sp-offer__body`: nadtytuł (`sp-eyebrow`), H3, place line
 * (`map-pin` + Lokalizacja address or area text), text and a secondary button to the Strona oferty.
 * Without a photo the plakietka opens the body. The URL is computed from `stronaId`, so a changed
 * slug does not break it; a missing or unpublished page → no button (no dead link). The button is
 * the only link of the card and is described by the H3, so six „Zobacz zajęcia” stay
 * distinguishable. Empty title → nothing.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

$pw_tytul = trim( wp_kses( (string) ( $attributes['tytul'] ?? '' ), array() ) );
if ( '' === $pw_tytul ) {
	return;
}

$pw_photo     = pw_photo(
	(int) ( $attributes['zdjecieId'] ?? 0 ),
	array(
		'ratio' => 'photo',
		'sizes' => '(min-width: 1240px) 370px, (min-width: 960px) 33vw, (min-width: 640px) 50vw, 100vw',
	)
);
$pw_plakietka = trim( wp_strip_all_tags( (string) ( $attributes['plakietka'] ?? '' ) ) );
$pw_badge     = '' === $pw_plakietka ? '' : pw_badge( $pw_plakietka );
$pw_nadtytul  = in_array( $attributes['nadtytul'] ?? '', PW_OFFER_CARD_NADTYTULY, true ) ? (string) $attributes['nadtytul'] : '';
$pw_tekst     = trim( wp_kses( (string) ( $attributes['tekst'] ?? '' ), array() ) );
$pw_place     = pw_offer_card_place_line( pw_offer_card_place( $attributes ) );
$pw_title_id  = wp_unique_id( 'pw-offer-' );
$pw_strona    = (int) ( $attributes['stronaId'] ?? 0 );
$pw_przycisk  = trim( wp_strip_all_tags( (string) ( $attributes['przyciskTekst'] ?? '' ) ) );
$pw_button    = $pw_strona > 0 && 'publish' === get_post_status( $pw_strona ) && 'page' === get_post_type( $pw_strona )
	? pw_button(
		array(
			'variant' => 'secondary',
			'text'    => '' === $pw_przycisk ? __( 'Zobacz zajęcia', 'pw-theme' ) : $pw_przycisk,
			'href'    => (string) get_permalink( $pw_strona ),
			'attrs'   => array( 'aria-describedby' => $pw_title_id ),
		)
	)
	: '';
?>
<article <?php echo get_block_wrapper_attributes( array( 'class' => 'sp-offer' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<?php if ( '' !== $pw_photo ) : ?>
		<?php echo $pw_photo; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_photo(). ?>
		<?php if ( '' !== $pw_badge ) : ?>
			<div class="sp-offer__tag"><?php echo $pw_badge; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_badge(). ?></div>
		<?php endif; ?>
	<?php endif; ?>
	<div class="sp-offer__body">
		<?php if ( '' === $pw_photo ) : ?>
			<?php echo $pw_badge; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_badge(). ?>
		<?php endif; ?>
		<?php if ( '' !== $pw_nadtytul ) : ?>
			<p class="sp-eyebrow"><?php echo esc_html( $pw_nadtytul ); ?></p>
		<?php endif; ?>
		<h3 class="sp-offer__title" id="<?php echo esc_attr( $pw_title_id ); ?>"><?php echo $pw_tytul; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses() without tags above. ?></h3>
		<?php echo $pw_place; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_offer_card_place_line(). ?>
		<?php if ( '' !== $pw_tekst ) : ?>
			<p class="sp-offer__text"><?php echo $pw_tekst; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses() without tags above. ?></p>
		<?php endif; ?>
		<?php if ( '' !== $pw_button ) : ?>
			<div class="sp-btn-row"><?php echo $pw_button; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_button(). ?></div>
		<?php endif; ?>
	</div>
</article>
