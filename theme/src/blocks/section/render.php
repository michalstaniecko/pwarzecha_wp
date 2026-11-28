<?php
/**
 * Server render of pw/section (#55): `<section class="sp-section sp-section--{tlo}" id="{kotwica}"
 * aria-labelledby="{H2 id}">`
 * around a `sp-container(--content)` with the inner blocks. No inner content → nothing.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @var string               $content    Rendered inner blocks.
 * @var WP_Block             $block      Block instance (parsed inner blocks for the heading id).
 */

if ( '' === trim( $content ) ) {
	return;
}

$pw_section = pw_section_attributes( $attributes );
$pw_wrapper = array( 'class' => 'sp-section sp-section--' . $pw_section['tlo'] );
if ( '' !== $pw_section['kotwica'] ) {
	$pw_wrapper['id'] = $pw_section['kotwica'];
}
$pw_heading_id = pw_section_heading_id( $block->parsed_block['innerBlocks'] ?? array() );
if ( '' !== $pw_heading_id ) {
	$pw_wrapper['aria-labelledby'] = $pw_heading_id;
}
$pw_container = 'content' === $pw_section['szerokosc'] ? 'sp-container sp-container--content' : 'sp-container';

?>
<section <?php echo get_block_wrapper_attributes( $pw_wrapper ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>><div class="<?php echo esc_attr( $pw_container ); ?>"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks. ?></div></section>
