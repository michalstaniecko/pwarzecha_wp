<?php
/**
 * Server render of pw/checklist-pair (#59): heading + check list per column, `--no` first,
 * a column with an empty list is left out, both empty → nothing.
 *
 * @package PW
 *
 * @var WP_Block $block Block instance.
 */

$pw_columns = pw_checklist_pair_columns( $block->inner_blocks );
if ( array() === $pw_columns ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'sp-checklist-pair' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<?php foreach ( $pw_columns as $pw_variant => $pw_column ) : ?>
		<div class="sp-checklist-col sp-checklist-col--<?php echo esc_attr( $pw_variant ); ?>">
			<?php echo $pw_column; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered inner blocks. ?>
		</div>
	<?php endforeach; ?>
</div>
