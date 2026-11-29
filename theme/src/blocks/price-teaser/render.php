<?php
/**
 * Server render of pw/price-teaser (#70): H2 + optional sentence and „od X zł / mies.” with a
 * `sp-link` to the Cennik. X = pw_karnet_min_cena_miesieczna() (#51); no priced Karnet → nothing.
 *
 * The H2 id is `naglowekId` (set by the editor) or the fallback of pw_heading_id() – the same
 * rule `pw/section` (#55) uses for `aria-labelledby`.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

$pw_cena = pw_karnet_min_cena_miesieczna();
if ( null === $pw_cena ) {
	return;
}

$pw_tytul = (string) ( $attributes['tytul'] ?? '' );
$pw_tekst = (string) ( $attributes['tekst'] ?? '' );
$pw_link  = trim( wp_strip_all_tags( (string) ( $attributes['linkTekst'] ?? '' ) ) );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'sp-price-teaser' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<div class="sp-price-teaser__text">
		<h2 class="sp-h2" id="<?php echo esc_attr( pw_heading_id( $pw_tytul, (string) ( $attributes['naglowekId'] ?? '' ) ) ); ?>"><?php echo wp_kses_post( $pw_tytul ); ?></h2>
		<?php if ( '' !== trim( wp_strip_all_tags( $pw_tekst ) ) ) : ?>
			<p class="sp-lead"><?php echo wp_kses_post( $pw_tekst ); ?></p>
		<?php endif; ?>
	</div>
	<div class="sp-price-teaser__offer">
		<p class="sp-price-teaser__amount"><span class="sp-price-teaser__from"><?php echo esc_html_x( 'od', 'price teaser', 'pw-theme' ); ?></span> <span class="sp-price"><?php echo esc_html( number_format_i18n( $pw_cena ) ); ?></span> <span class="sp-price-teaser__unit"><?php echo esc_html__( 'zł / mies.', 'pw-theme' ); ?></span></p>
		<?php if ( '' !== $pw_link ) : ?>
			<?php
			echo pw_link( // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_link().
				array(
					'text' => $pw_link,
					'href' => pw_price_teaser_cennik_url( (int) ( $attributes['linkStronaId'] ?? 0 ) ),
				)
			);
			?>
		<?php endif; ?>
	</div>
</div>
