<?php
/**
 * Server render of pw/menu-list (#80, ADR 0014): footer column with a title (H2) and the links
 * of a `wp_navigation` post (parser pw_nav_tree(), shared with pw/site-nav). Consecutive links
 * form one list; a group (`core/navigation-submenu`) becomes a subtitle followed by its links.
 * No menu or an empty one → nothing. Zero JS.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

$pw_menu_ref = (int) ( $attributes['menuRef'] ?? 0 );
$pw_tree     = pw_nav_tree( pw_nav_menu_blocks( $pw_menu_ref ), pw_nav_current_url() );
if ( array() === $pw_tree ) {
	return;
}

$pw_title = trim( (string) ( $attributes['tytul'] ?? '' ) );
$pw_label = '' !== $pw_title ? $pw_title : trim( wp_strip_all_tags( (string) get_post_field( 'post_title', $pw_menu_ref ) ) );

$pw_link = static fn( array $item ): string => sprintf(
	'<a href="%s"%s>%s</a>',
	esc_url( $item['url'] ),
	$item['current'] && array() === $item['children'] ? ' aria-current="page"' : '',
	esc_html( $item['label'] )
);
$pw_list = static fn( array $items ): string => '<ul class="sp-footer__links">' . implode( '', array_map( static fn( array $item ): string => '<li>' . $pw_link( $item ) . '</li>', $items ) ) . '</ul>';

// Runs of plain links and groups, in menu order.
$pw_parts = array();
$pw_run   = array();
foreach ( $pw_tree as $pw_item ) {
	if ( array() === $pw_item['children'] ) {
		$pw_run[] = $pw_item;
		continue;
	}
	if ( array() !== $pw_run ) {
		$pw_parts[] = $pw_list( $pw_run );
		$pw_run     = array();
	}
	$pw_parts[] = '<h3 class="sp-footer__subtitle">' . ( '' !== $pw_item['url'] ? $pw_link( $pw_item ) : esc_html( $pw_item['label'] ) ) . '</h3>' . $pw_list( $pw_item['children'] );
}
if ( array() !== $pw_run ) {
	$pw_parts[] = $pw_list( $pw_run );
}
?>
<nav <?php echo get_block_wrapper_attributes( array( 'aria-label' => $pw_label ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<?php if ( '' !== $pw_title ) : ?>
		<h2 class="sp-footer__title"><?php echo esc_html( $pw_title ); ?></h2>
	<?php endif; ?>
	<?php echo implode( '', $pw_parts ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?>
</nav>
