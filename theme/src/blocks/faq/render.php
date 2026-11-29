<?php
/**
 * Server render of pw/faq (#67): `sp-faq` around the rendered questions. Which question is open
 * first is decided in pw_faq_mark_first() (`render_block_data`), the questions render themselves.
 *
 * @package PW
 *
 * @var string $content Rendered pw/faq-item blocks.
 */

if ( '' === trim( $content ) ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'sp-faq' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks. ?>
</div>
