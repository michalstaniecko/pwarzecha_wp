<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Aktualności without Kategorie and Tagi in the admin UI (#86): theme/inc/helpers/news-taxonomies.php.
 *
 * @package PW
 */

namespace PW\Tests\Integration;

use WP_REST_Request;
use WP_UnitTestCase;

/**
 * The taxonomies stay registered (core's default category keeps working), only their UI goes.
 */
class NewsTaxonomiesTest extends WP_UnitTestCase {

	public function test_categories_and_tags_have_no_admin_ui(): void {
		foreach ( array( 'category', 'post_tag' ) as $taxonomy ) {
			$object = get_taxonomy( $taxonomy );

			$this->assertNotFalse( $object, $taxonomy . ' stays registered' );
			$this->assertFalse( $object->show_ui, $taxonomy . ': no editor panel, no admin menu' );
			$this->assertFalse( $object->show_in_menu, $taxonomy );
			$this->assertFalse( $object->show_admin_column, $taxonomy . ': no list-table column' );
			$this->assertFalse( $object->show_in_quick_edit, $taxonomy );
			$this->assertFalse( $object->show_in_nav_menus, $taxonomy );
			$this->assertTrue( $object->show_in_rest, $taxonomy . ': REST keeps working' );
		}
	}

	public function test_post_list_table_has_no_category_or_tag_column(): void {
		$this->assertSame( array(), array_intersect( array( 'category', 'post_tag' ), get_taxonomies( array( 'show_admin_column' => true ) ) ) );
	}

	public function test_block_editor_hides_the_taxonomy_panels(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );

		$request = new WP_REST_Request( 'GET', '/wp/v2/taxonomies/category' );
		$request->set_param( 'context', 'edit' );
		$data = rest_get_server()->dispatch( $request )->get_data();

		$this->assertFalse( $data['visibility']['show_ui'] );
	}

	public function test_a_new_post_still_gets_the_default_category(): void {
		$post_id = self::factory()->post->create();

		$this->assertSame( array( (int) get_option( 'default_category' ) ), wp_get_post_categories( $post_id ) );
	}
}
