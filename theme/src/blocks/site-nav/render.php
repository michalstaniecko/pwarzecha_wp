<?php
/**
 * Server render of pw/site-nav (#78, ADR 0014): main menu from a `wp_navigation` post in DS
 * markup (desktop `sp-nav`, mobile `sp-menu`), „Kontakt” button and the phone button.
 * Without a menu only the buttons render.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

$pw_tree    = pw_nav_tree( pw_nav_menu_blocks( pw_nav_menu_id( (int) ( $attributes['menuRef'] ?? 0 ), (string) ( $attributes['menuSlug'] ?? '' ) ) ), pw_nav_current_url() );
$pw_kontakt = pw_kontakt();

$pw_contact_id  = pw_site_nav_contact_id( (int) ( $attributes['kontaktStronaId'] ?? 0 ), (string) ( $attributes['kontaktSciezka'] ?? '' ) );
$pw_contact_url = pw_page_url( $pw_contact_id );
$pw_contact     = '' === $pw_contact_url ? '' : pw_button(
	array(
		'text'  => __( 'Kontakt', 'pw-theme' ),
		'href'  => $pw_contact_url,
		'attrs' => array(
			'class'        => 'sp-header__contact',
			'aria-current' => is_page( $pw_contact_id ) ? 'page' : false,
		),
	)
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'sp-site-nav' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<?php echo pw_site_nav_desktop( $pw_tree ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?>
	<div class="sp-header__actions">
		<?php
		echo $pw_contact . pw_site_nav_call( $pw_kontakt['telefon'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*().
		echo pw_site_nav_mobile( $pw_tree, pw_site_nav_contact( $pw_kontakt['telefon'], $pw_kontakt['email'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*().
		?>
	</div>
</div>
