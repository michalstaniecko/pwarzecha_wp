<?php
/**
 * Server render of pw/breadcrumbs (#79): Yoast's trail of the current page in the DS light bar
 * (`neutral-100`) above Hero. Front page, no Yoast or no crumbs → nothing.
 *
 * @package PW
 */

$pw_breadcrumbs = pw_breadcrumbs_html( pw_breadcrumbs_links() );
if ( '' === $pw_breadcrumbs ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'sp-breadcrumbs-bar' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<div class="sp-breadcrumbs-bar__inner sp-container sp-container--gutter"><?php echo $pw_breadcrumbs; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?></div>
</div>
