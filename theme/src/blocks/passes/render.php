<?php
/**
 * Server render of pw/passes (#69): one PassCard per published Karnet (pw_karnety(), #51) in a
 * `sp-pass-grid`. The polecany Karnet is first in the HTML (screen readers, mobile) with
 * `sp-pass--featured` and the „Polecany” badge; the grid's CSS `order` puts it in the middle
 * on wide screens, no JS. No Karnety → nothing.
 *
 * The price is shown as entered (pw_cena_format() + okresEtykieta), not per month.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

$pw_karnety = pw_passes_order( pw_karnety() );
if ( ! $pw_karnety ) {
	return;
}

$pw_cta_tekst = trim( wp_strip_all_tags( (string) ( $attributes['ctaTekst'] ?? '' ) ) );
$pw_cta_cel   = trim( (string) ( $attributes['ctaCel'] ?? 'auto' ) );
$pw_cta_href  = '' === $pw_cta_cel || 'auto' === $pw_cta_cel ? pw_contact_target() : $pw_cta_cel;
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'sp-pass-grid' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<?php foreach ( $pw_karnety as $pw_karnet ) : ?>
		<?php
		$pw_polecany  = ! empty( $pw_karnet['polecany'] );
		$pw_cena      = (int) $pw_karnet['cena'];
		$pw_okres     = trim( (string) $pw_karnet['okresEtykieta'] );
		$pw_klasy     = array(
			'sp-pass',
			'sp-pass--featured' => $pw_polecany,
		);
		$pw_jednostka = '' === $pw_okres ? '' : ' <span class="sp-pass__unit">' . esc_html( $pw_okres ) . '</span>';
		?>
		<article class="<?php echo esc_attr( pw_classes( $pw_klasy ) ); ?>">
			<h3 class="sp-pass__name"><?php echo esc_html( (string) $pw_karnet['nazwa'] ); ?></h3>
			<?php if ( $pw_polecany ) : ?>
				<p class="sp-pass__badge"><?php echo pw_badge( __( 'Polecany', 'pw-theme' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_badge(). ?></p>
			<?php endif; ?>
			<?php if ( $pw_cena > 0 ) : ?>
				<p class="sp-pass__price"><span class="sp-price"><?php echo esc_html( pw_cena_format( $pw_cena ) ); ?></span><?php echo $pw_jednostka; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></p>
			<?php endif; ?>
			<?php if ( $pw_karnet['obejmuje'] ) : ?>
				<ul class="sp-pass__list">
					<?php foreach ( $pw_karnet['obejmuje'] as $pw_punkt ) : ?>
						<li><?php echo pw_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_icon(). ?><span><?php echo esc_html( (string) $pw_punkt ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( '' !== $pw_cta_tekst ) : ?>
				<?php
				echo pw_button( // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_button().
					array(
						'variant' => $pw_polecany ? 'primary' : 'secondary',
						'text'    => $pw_cta_tekst,
						'href'    => $pw_cta_href,
					)
				);
				?>
			<?php endif; ?>
		</article>
	<?php endforeach; ?>
</div>
