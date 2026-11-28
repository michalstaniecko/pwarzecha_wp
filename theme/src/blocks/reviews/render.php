<?php
/**
 * Server render of pw/reviews (#66): Opinie as images; the first `widoczne` visible, the rest
 * in a native `<details>` (works without JS). No `Review` schema (#8). Nothing usable → nothing.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$pw_ids = pw_reviews_ids( (array) ( $attributes['obrazy'] ?? array() ) );
if ( array() === $pw_ids ) {
	return;
}

$pw_visible = pw_reviews_visible( $attributes['widoczne'] ?? null );
$pw_more    = array_slice( $pw_ids, $pw_visible );
$pw_ids     = array_slice( $pw_ids, 0, $pw_visible );
$pw_wiecej  = trim( (string) ( $attributes['wiecejTekst'] ?? '' ) );
if ( '' === $pw_wiecej ) {
	$pw_wiecej = __( 'Pokaż więcej opinii', 'pw-theme' );
}
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<div class="sp-reviews">
		<?php foreach ( $pw_ids as $pw_id ) : ?>
			<?php echo pw_review_figure( $pw_id ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?>
		<?php endforeach; ?>
	</div>
	<?php if ( array() !== $pw_more ) : ?>
		<details class="sp-reviews-more">
			<summary class="sp-btn sp-btn--secondary"><?php echo esc_html( $pw_wiecej ); ?></summary>
			<div class="sp-reviews">
				<?php foreach ( $pw_more as $pw_id ) : ?>
					<?php echo pw_review_figure( $pw_id ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?>
				<?php endforeach; ?>
			</div>
		</details>
	<?php endif; ?>
</div>
