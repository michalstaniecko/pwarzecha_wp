<?php
/**
 * Server render of pw/news-grid (#73): „3 najnowsze” or „Inne Aktualności” (without the current
 * post) as NewsCards in `sp-grid--3`, footer link to the Aktualności list. Fewer posts than
 * `minimum` → nothing.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @var WP_Block             $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$pw_tryb    = in_array( $attributes['tryb'] ?? '', PW_NEWS_GRID_TRYBY, true ) ? (string) $attributes['tryb'] : 'najnowsze';
$pw_liczba  = max( 1, (int) ( $attributes['liczba'] ?? 3 ) );
$pw_minimum = max( 1, (int) ( $attributes['minimum'] ?? 2 ) );
$pw_exclude = 'inne' === $pw_tryb ? (int) ( $block->context['postId'] ?? get_queried_object_id() ) : 0;
$pw_posts   = pw_news_posts( $pw_liczba, $pw_exclude );
if ( count( $pw_posts ) < $pw_minimum ) {
	return;
}

$pw_url  = ! empty( $attributes['linkPokaz'] ) ? pw_news_list_url() : '';
$pw_link = array(
	'variant' => 'inne' === $pw_tryb ? 'link' : 'secondary',
	'text'    => __( 'Wszystkie Aktualności', 'pw-theme' ),
	'href'    => $pw_url,
);
$pw_foot = '' !== $pw_url ? pw_button( $pw_link ) : '';
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<div class="sp-grid sp-grid--3">
		<?php foreach ( $pw_posts as $pw_post ) : ?>
			<?php echo pw_news_card( $pw_post ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?>
		<?php endforeach; ?>
	</div>
	<?php if ( '' !== $pw_foot ) : ?>
		<div class="sp-section-foot">
			<?php echo $pw_foot; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?>
		</div>
	<?php endif; ?>
</div>
