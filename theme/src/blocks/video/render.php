<?php
/**
 * Server render of `pw/video` (#64, ADR 0008): YouTube facade. Before the click only our own
 * thumbnail and a button; the `pw/facade` script module swaps in the youtube-nocookie.com iframe.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$pw_video = pw_video_facade( $attributes );
if ( null === $pw_video ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<figure class="sp-video" data-pw-facade="youtube" data-pw-src="<?php echo esc_url( $pw_video['src'] ); ?>" data-pw-title="<?php echo esc_attr( $pw_video['iframeTitle'] ); ?>" data-pw-allow="autoplay; encrypted-media; picture-in-picture; fullscreen">
		<button type="button" class="sp-video__play" aria-label="<?php echo esc_attr( $pw_video['label'] ); ?>">
			<?php echo pw_photo( $pw_video['miniaturaId'], array( 'ratio' => 'wide' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?>
			<span class="sp-video__icon"><?php echo pw_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?></span>
		</button>
		<?php if ( '' !== $pw_video['tytul'] || '' !== $pw_video['meta'] ) : ?>
			<figcaption class="sp-video__caption">
				<?php if ( '' !== $pw_video['tytul'] ) : ?>
					<span class="sp-video__title"><?php echo esc_html( $pw_video['tytul'] ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $pw_video['meta'] ) : ?>
					<span class="sp-video__meta"><?php echo esc_html( $pw_video['meta'] ); ?></span>
				<?php endif; ?>
			</figcaption>
		<?php endif; ?>
	</figure>
	<p class="sp-video-note"><?php echo esc_html( PW_VIDEO_NOTE ); ?></p>
</div>
