<?php
/**
 * Page meta `pw_lokalizacja`, `pw_strona_lokalizacje()` and page excerpts (#52).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Data;

use WP_REST_Request;
use WP_UnitTestCase;

/**
 * Lokalizacje of a page as the document panel, the blocks and the schema see them.
 */
class PageMetaTest extends WP_UnitTestCase {

	use \PW\Tests\RegistersThemeMeta;

	public function set_up(): void {
		parent::set_up();
		$this->register_theme_meta();
	}

	public function test_editor_saves_lokalizacje_through_rest_in_order_of_selection(): void {
		$chorzow  = $this->lokalizacja( 'Chorzów' );
		$katowice = $this->lokalizacja( 'Katowice' );
		$page     = self::factory()->post->create( array( 'post_type' => 'page' ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$response = $this->save_rest( $page, array( $katowice, $chorzow ) );

		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( array( $katowice, $chorzow ), $response->get_data()['meta']['pw_lokalizacja'] );
		$this->assertSame( array( $katowice, $chorzow ), get_post_meta( $page, 'pw_lokalizacja', true ) );
	}

	public function test_only_unique_published_lokalizacje_are_stored(): void {
		$chorzow  = $this->lokalizacja( 'Chorzów' );
		$katowice = $this->lokalizacja( 'Katowice' );
		$szkic    = $this->lokalizacja( 'Gliwice', 'draft' );
		$strona   = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$page     = self::factory()->post->create( array( 'post_type' => 'page' ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$response = $this->save_rest( $page, array( $katowice, 999999, $szkic, $strona, $katowice, $chorzow ) );

		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( array( $katowice, $chorzow ), get_post_meta( $page, 'pw_lokalizacja', true ) );

		update_post_meta( $page, 'pw_lokalizacja', 'nie lista' );
		$this->assertSame( array(), get_post_meta( $page, 'pw_lokalizacja', true ), 'code path is sanitised too' );
	}

	public function test_page_without_lokalizacje_reads_an_empty_list(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$response = rest_do_request( new WP_REST_Request( 'GET', '/wp/v2/pages/' . $page ) );

		$this->assertSame( array(), $response->get_data()['meta']['pw_lokalizacja'] );
	}

	public function test_strona_lokalizacje_are_normalised_in_order_of_selection(): void {
		$chorzow  = $this->lokalizacja( 'Chorzów', 'publish', 1 );
		$katowice = $this->lokalizacja( 'Katowice', 'publish', 2 );
		$usuniety = $this->lokalizacja( 'Gliwice' );
		$page     = self::factory()->post->create( array( 'post_type' => 'page' ) );
		update_post_meta( $page, 'pw_lokalizacja', array( $katowice, $usuniety, $chorzow ) );
		wp_delete_post( $usuniety, true );

		$lokalizacje = pw_strona_lokalizacje( $page );

		$this->assertSame( array( $katowice, $chorzow ), array_column( $lokalizacje, 'id' ), 'selection order, not menu_order; deleted skipped' );
		$this->assertSame( 'Katowice', $lokalizacje[0]['miasto'] );
		$this->assertSame( 'katowice', $lokalizacje[0]['kotwica'], 'normalised by the repository' );
	}

	public function test_strona_lokalizacje_skip_lokalizacje_unpublished_after_selection(): void {
		$chorzow = $this->lokalizacja( 'Chorzów' );
		$page    = self::factory()->post->create( array( 'post_type' => 'page' ) );
		update_post_meta( $page, 'pw_lokalizacja', array( $chorzow ) );
		wp_update_post(
			array(
				'ID'          => $chorzow,
				'post_status' => 'draft',
			)
		);

		$this->assertSame( array(), pw_strona_lokalizacje( $page ) );
		$this->assertSame( array(), pw_strona_lokalizacje( self::factory()->post->create( array( 'post_type' => 'page' ) ) ), 'page without meta' );
	}

	public function test_strona_lokalizacje_go_through_the_repository_filter(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$id   = $this->lokalizacja( 'Chorzów' );
		update_post_meta( $page, 'pw_lokalizacja', array( $id ) );
		add_filter(
			'pw/data/lokalizacje',
			static fn(): array => array(
				array(
					'id'     => $id,
					'miasto' => 'Z filtra',
				),
			)
		);

		$this->assertSame( 'Z filtra', pw_strona_lokalizacje( $page )[0]['miasto'] );
	}

	public function test_strona_lokalizacje_pass_through_their_own_filter(): void {
		$page     = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$chorzow  = $this->lokalizacja( 'Chorzów' );
		$katowice = $this->lokalizacja( 'Katowice' );
		update_post_meta( $page, 'pw_lokalizacja', array( $chorzow ) );
		$seen = array();
		add_filter(
			'pw/data/strona_lokalizacje',
			static function ( array $lokalizacje, int $post_id ) use ( &$seen, $katowice ): array {
				$seen = array( array_column( $lokalizacje, 'id' ), $post_id );
				return array( pw_lokalizacja( $katowice ) );
			},
			10,
			2
		);

		$this->assertSame( array( 'Katowice' ), array_column( pw_strona_lokalizacje( $page ), 'nazwa' ) );
		$this->assertSame( array( array( $chorzow ), $page ), $seen );
	}

	public function test_pages_have_an_excerpt_for_the_hero_lead(): void {
		$this->assertTrue( post_type_supports( 'page', 'excerpt' ) );

		$page = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_excerpt' => 'Lead listy Aktualności.',
			)
		);
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$request = new WP_REST_Request( 'GET', '/wp/v2/pages/' . $page );
		$request->set_param( 'context', 'edit' );

		$this->assertSame( 'Lead listy Aktualności.', rest_do_request( $request )->get_data()['excerpt']['raw'] );
	}

	public function test_editor_turns_off_layout_rhythm_rules_through_rest(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );

		$request = new WP_REST_Request( 'GET', '/wp/v2/pages/' . $page );
		$this->assertSame( '', rest_do_request( $request )->get_data()['meta']['pw_reguly_uklad'], 'rules on by default' );

		$request = new WP_REST_Request( 'POST', '/wp/v2/pages/' . $page );
		$request->set_body_params( array( 'meta' => array( 'pw_reguly_uklad' => 'wylaczone' ) ) );
		$response = rest_do_request( $request );

		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( 'wylaczone', get_post_meta( $page, 'pw_reguly_uklad', true ) );
	}

	public function test_layout_rules_meta_keeps_only_known_values(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );

		update_post_meta( $page, 'pw_reguly_uklad', '<b>cokolwiek</b>' );

		$this->assertSame( '', get_post_meta( $page, 'pw_reguly_uklad', true ) );
	}

	public function test_subscriber_cannot_turn_off_layout_rules(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );

		$request = new WP_REST_Request( 'POST', '/wp/v2/pages/' . $page );
		$request->set_body_params( array( 'meta' => array( 'pw_reguly_uklad' => 'wylaczone' ) ) );

		$this->assertGreaterThanOrEqual( 400, rest_do_request( $request )->get_status() );
		$this->assertSame( '', get_post_meta( $page, 'pw_reguly_uklad', true ) );
	}

	/**
	 * Updates the page meta like the editor does (POST /wp/v2/pages/<id>).
	 *
	 * @param int   $page Page ID.
	 * @param mixed $ids  Meta value.
	 */
	private function save_rest( int $page, $ids ): \WP_REST_Response {
		$request = new WP_REST_Request( 'POST', '/wp/v2/pages/' . $page );
		$request->set_body_params( array( 'meta' => array( 'pw_lokalizacja' => $ids ) ) );
		return rest_do_request( $request );
	}

	/**
	 * Lokalizacja post (published by default).
	 *
	 * @param string $title      Title.
	 * @param string $status     Post status.
	 * @param int    $menu_order Order in the Lokalizacje list.
	 */
	private function lokalizacja( string $title, string $status = 'publish', int $menu_order = 0 ): int {
		$id = self::factory()->post->create(
			array(
				'post_type'   => 'lokalizacja',
				'post_status' => $status,
				'post_title'  => $title,
				'menu_order'  => $menu_order,
			)
		);
		update_post_meta( $id, 'pw_miasto', $title );
		return $id;
	}
}
