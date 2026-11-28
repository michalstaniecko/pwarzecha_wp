<?php
/**
 * Server render of pw/hero (#57): the page's only H1 on a photo background (`sp-hero__media`,
 * the LCP image: eager, fetchpriority high, srcset) or on the light background (`sp-hero--plain`,
 * also when the photo is missing). Buttons from global data (pw_hero_buttons()).
 * No title → nothing (no empty H1).
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

$pw_texts = pw_hero_texts( $attributes );
if ( '' === trim( wp_strip_all_tags( $pw_texts['tytul'] ) ) ) {
	return;
}

$pw_photo    = 'brak' === ( $attributes['media'] ?? 'zdjecie' ) ? '' : pw_photo(
	(int) ( $attributes['zdjecieId'] ?? 0 ),
	array(
		'ratio'    => 'wide',
		'size'     => 'pw-hero',
		'sizes'    => '100vw',
		'priority' => true,
		'class'    => 'sp-photo--bleed sp-hero__media',
	)
);
$pw_classes  = pw_classes(
	array(
		'sp-hero',
		'sp-hero--plain' => '' === $pw_photo,
		'sp-hero--large' => 'duzy' === ( $attributes['rozmiar'] ?? 'standard' ),
	)
);
$pw_nadtytul = trim( wp_kses( (string) ( $attributes['nadtytul'] ?? '' ), array() ) );
$pw_meta     = trim( wp_kses( (string) ( $attributes['meta'] ?? '' ), array() ) );
$pw_free     = false === ( $attributes['linijkaPokaz'] ?? true ) ? '' : trim( wp_kses( (string) ( $attributes['linijkaTekst'] ?? '' ), array() ) );
$pw_ikona    = (string) ( $attributes['linijkaIkona'] ?? '' );
$pw_icon     = isset( pw_icon_names()[ $pw_ikona ] ) ? pw_icon( $pw_ikona ) : '';
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => $pw_classes ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<?php echo $pw_photo; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_photo(). ?>
	<div class="sp-hero__inner sp-container sp-container--gutter">
		<div class="sp-hero__content">
			<?php if ( '' !== $pw_nadtytul ) : ?>
				<p class="sp-eyebrow"><?php echo $pw_nadtytul; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses() without tags above. ?></p>
			<?php endif; ?>
			<h1><?php echo $pw_texts['tytul']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in pw_hero_texts(). ?></h1>
			<?php if ( '' !== $pw_texts['lead'] ) : ?>
				<p class="sp-lead"><?php echo $pw_texts['lead']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in pw_hero_texts(). ?></p>
			<?php endif; ?>
			<?php if ( '' !== $pw_meta ) : ?>
				<p class="sp-hero__meta"><?php echo $pw_meta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses() without tags above. ?></p>
			<?php endif; ?>
			<?php echo pw_hero_buttons( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?>
			<?php if ( '' !== $pw_free ) : ?>
				<p class="sp-hero__free"><?php echo $pw_icon . $pw_free; // phpcs:ignore WordPress.Security.EscapeOutput -- pw_icon() and wp_kses() above. ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
