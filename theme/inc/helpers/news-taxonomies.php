<?php
/**
 * Aktualności without Kategorie and Tagi in the admin UI (#86): no editor panels, no admin menu
 * entries, no list-table columns, no quick edit, no menu items. The taxonomies stay registered –
 * core keeps the default category of every post and REST keeps working; their archives are
 * switched off by the Yoast seed.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * `register_taxonomy_args`: `category` and `post_tag` without any admin UI. Core registers both
 * again on `init` (priority 0), after the theme is loaded, so the filter applies.
 *
 * @param array<string, mixed> $args     Taxonomy arguments.
 * @param string               $taxonomy Taxonomy name.
 * @return array<string, mixed>
 */
function pw_news_taxonomy_args( array $args, string $taxonomy ): array {
	if ( ! in_array( $taxonomy, array( 'category', 'post_tag' ), true ) ) {
		return $args;
	}
	return array(
		'show_ui'            => false,
		'show_in_menu'       => false,
		'show_admin_column'  => false,
		'show_in_quick_edit' => false,
		'show_in_nav_menus'  => false,
		'show_tagcloud'      => false,
	) + $args;
}
add_filter( 'register_taxonomy_args', 'pw_news_taxonomy_args', 10, 2 );
