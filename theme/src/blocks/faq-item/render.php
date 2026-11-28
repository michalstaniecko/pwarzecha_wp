<?php
/**
 * Server render of pw/faq-item (#67): native <details> with the question as H3 in <summary> and
 * the answer (inner blocks) below. No question or no answer text → nothing.
 * `open` only on the first rendered question of a pw/faq with `pierwszeOtwarte`.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @var string               $content    Rendered answer.
 * @var WP_Block             $block      Block instance.
 */

$pw_pytanie = trim( wp_kses( (string) ( $attributes['pytanie'] ?? '' ), array() ) );
if ( '' === $pw_pytanie || '' === trim( wp_strip_all_tags( $content ) ) ) {
	return;
}

$pw_open = ! empty( $block->context['pw/faqFirstOpen'] ) && 0 === ( $attributes[ PW_FAQ_INDEX ] ?? null );
?>
<details <?php echo get_block_wrapper_attributes( array( 'class' => 'sp-faq__item' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?><?php echo $pw_open ? ' open' : ''; ?>>
	<summary>
		<h3 class="sp-faq__q"><?php echo $pw_pytanie; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses() without tags above. ?></h3>
		<span class="sp-faq__chev" aria-hidden="true"><?php echo pw_icon( 'chevron-down' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_icon(). ?></span>
	</summary>
	<div class="sp-faq__answer">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks. ?>
	</div>
</details>
