<?php
/**
 * Server render of pw/text-media (#58): `sp-split` with the inner blocks in `sp-split__text`
 * and an optional lazy photo in `sp-split__media`. DOM order is always text → media (phone shows
 * the text first); `--media-left` moves the photo only with CSS. `media` = `brak` or no usable
 * photo → `sp-split--text` without the media column. The link URL is computed from
 * `linkStronaId`, so a changed slug does not break it; no published page or no text → no link.
 * No inner content → nothing.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @var string               $content    Rendered inner blocks.
 */

if ( '' === trim( $content ) ) {
	return;
}

$pw_media     = in_array( $attributes['media'] ?? '', array( 'prawo', 'lewo', 'brak' ), true ) ? $attributes['media'] : 'prawo';
$pw_photo     = 'brak' === $pw_media ? '' : pw_photo(
	(int) ( $attributes['zdjecieId'] ?? 0 ),
	array(
		'ratio' => '1:1' === ( $attributes['proporcja'] ?? '' ) ? 'square' : 'photo',
		'sizes' => '(min-width: 1240px) 480px, (min-width: 900px) 40vw, 100vw',
	)
);
$pw_link_page = (int) ( $attributes['linkStronaId'] ?? 0 );
$pw_link_text = trim( (string) ( $attributes['linkTekst'] ?? '' ) );
$pw_link      = $pw_link_page > 0 && '' !== $pw_link_text && 'publish' === get_post_status( $pw_link_page )
	? pw_link(
		array(
			'text' => $pw_link_text,
			'href' => (string) get_permalink( $pw_link_page ),
		)
	)
	: '';
$pw_classes   = pw_classes(
	array(
		'sp-split',
		'sp-split--media-left' => '' !== $pw_photo && 'lewo' === $pw_media,
		'sp-split--text'       => '' === $pw_photo,
	)
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => $pw_classes ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<div class="sp-split__text sp-prose">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks. ?>
		<?php if ( '' !== $pw_link ) : ?>
			<p class="sp-split__action"><?php echo $pw_link; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_link(). ?></p>
		<?php endif; ?>
	</div>
	<?php if ( '' !== $pw_photo ) : ?>
		<div class="sp-split__media"><?php echo $pw_photo; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_photo(). ?></div>
	<?php endif; ?>
</div>
