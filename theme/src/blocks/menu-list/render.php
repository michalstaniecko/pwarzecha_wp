<?php
/**
 * Server render of pw/menu-list (#80, ADR 0014): footer column with a title (H2) and the links
 * of a `wp_navigation` post (parser pw_nav_tree(), shared with pw/site-nav). Consecutive links
 * form one list; a group (`core/navigation-submenu`) becomes a subtitle followed by its links
 * (pw_menu_list_body()).
 * No menu or an empty one → nothing. Zero JS.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

$pw_menu_ref = pw_nav_menu_id( (int) ( $attributes['menuRef'] ?? 0 ), (string) ( $attributes['menuSlug'] ?? '' ) );
$pw_tree     = pw_nav_tree( pw_nav_menu_blocks( $pw_menu_ref ), pw_nav_current_url() );
if ( array() === $pw_tree ) {
	return;
}

$pw_title = trim( (string) ( $attributes['tytul'] ?? '' ) );
$pw_label = '' !== $pw_title ? $pw_title : trim( wp_strip_all_tags( (string) get_post_field( 'post_title', $pw_menu_ref ) ) );

?>
<nav <?php echo get_block_wrapper_attributes( array( 'aria-label' => $pw_label ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<?php if ( '' !== $pw_title ) : ?>
		<h2 class="sp-footer__title"><?php echo esc_html( $pw_title ); ?></h2>
	<?php endif; ?>
	<?php echo pw_menu_list_body( $pw_tree ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?>
</nav>
