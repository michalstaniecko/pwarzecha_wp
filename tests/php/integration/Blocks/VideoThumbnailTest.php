<?php
/**
 * REST `pw/v1/youtube-thumbnail` (#64, Q10): the editor imports the film thumbnail into the media
 * library, so the front never requests i.ytimg.com.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use WP_REST_Request;
use WP_REST_Response;

/**
 * The endpoint, with YouTube answered by a `pre_http_request` mock.
 */
class VideoThumbnailTest extends \WP_UnitTestCase {

	private const ID    = 'dQw4w9WgXcQ';
	private const ROUTE = '/pw/v1/youtube-thumbnail';

	/**
	 * URLs requested from YouTube in the current test.
	 *
	 * @var list<string>
	 */
	private array $requested = array();

	/**
	 * Paths answered with 404 (e.g. `maxresdefault.jpg`).
	 *
	 * @var list<string>
	 */
	private array $missing = array();

	public function set_up(): void {
		parent::set_up();
		$this->requested = array();
		$this->missing   = array();
		add_filter( 'pre_http_request', array( $this, 'fake_youtube' ), 10, 3 );
	}

	/**
	 * Answers i.ytimg.com with a JPEG (written to the stream file like WP_Http does), 404 for
	 * `$this->missing`.
	 *
	 * @param false|array<string, mixed> $response Short-circuit response.
	 * @param array<string, mixed>       $args     Request arguments.
	 * @param string                     $url      Request URL.
	 * @return false|array<string, mixed>
	 */
	public function fake_youtube( $response, array $args, string $url ) {
		if ( 'i.ytimg.com' !== wp_parse_url( $url, PHP_URL_HOST ) ) {
			return $response;
		}
		$this->requested[] = $url;
		foreach ( $this->missing as $missing ) {
			if ( str_ends_with( $url, $missing ) ) {
				return array(
					'headers'  => array(),
					'body'     => '',
					'response' => array(
						'code'    => 404,
						'message' => 'Not Found',
					),
					'cookies'  => array(),
					'filename' => null,
				);
			}
		}
		$body = (string) file_get_contents( DIR_TESTDATA . '/images/canola.jpg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- test fixture.
		if ( ! empty( $args['stream'] ) ) {
			file_put_contents( (string) $args['filename'], $body ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- emulates WP_Http streaming.
			$body = '';
		}
		return array(
			'headers'  => array( 'content-type' => 'image/jpeg' ),
			'body'     => $body,
			'response' => array(
				'code'    => 200,
				'message' => 'OK',
			),
			'cookies'  => array(),
			'filename' => $args['filename'] ?? null,
		);
	}

	/**
	 * POSTs to the endpoint.
	 *
	 * @param array<string, mixed> $body JSON body.
	 */
	private function post( array $body ): WP_REST_Response {
		$request = new WP_REST_Request( 'POST', self::ROUTE );
		$request->set_header( 'content-type', 'application/json' );
		$request->set_body( (string) wp_json_encode( $body ) );
		return rest_do_request( $request );
	}

	private function log_in( string $role ): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => $role ) ) );
	}

	public function test_refuses_users_who_cannot_upload_files(): void {
		$this->log_in( 'contributor' );

		$response = $this->post( array( 'youtubeId' => self::ID ) );

		$this->assertSame( 403, $response->get_status() );
		$this->assertSame( array(), $this->requested );
	}

	public function test_imports_the_maxres_thumbnail_with_the_title_as_alt(): void {
		$this->log_in( 'author' );

		$response = $this->post(
			array(
				'youtubeId' => self::ID,
				'tytul'     => 'Trening w parach',
			)
		);

		$this->assertSame( 200, $response->get_status() );
		$id = (int) $response->get_data()['id'];
		$this->assertSame( 'attachment', get_post_type( $id ) );
		$this->assertSame( 'Trening w parach', get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		$this->assertSame( array( 'https://i.ytimg.com/vi/' . self::ID . '/maxresdefault.jpg' ), $this->requested );
	}

	public function test_falls_back_to_hqdefault_when_there_is_no_maxres(): void {
		$this->log_in( 'author' );
		$this->missing = array( 'maxresdefault.jpg' );

		$response = $this->post( array( 'youtubeId' => self::ID ) );

		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( 'attachment', get_post_type( (int) $response->get_data()['id'] ) );
		$this->assertSame( 'https://i.ytimg.com/vi/' . self::ID . '/hqdefault.jpg', end( $this->requested ) );
	}

	public function test_returns_the_same_attachment_for_the_same_film(): void {
		$this->log_in( 'author' );

		$first  = (int) $this->post( array( 'youtubeId' => self::ID ) )->get_data()['id'];
		$second = (int) $this->post( array( 'youtubeId' => self::ID ) )->get_data()['id'];

		$this->assertSame( $first, $second );
		$this->assertCount( 1, $this->requested );
	}

	public function test_rejects_an_invalid_film_id(): void {
		$this->log_in( 'author' );

		$response = $this->post( array( 'youtubeId' => 'https://youtu.be/' . self::ID ) );

		$this->assertSame( 400, $response->get_status() );
		$this->assertSame( array(), $this->requested );
	}

	public function test_reports_an_error_when_youtube_has_no_thumbnail(): void {
		$this->log_in( 'author' );
		$this->missing = array( 'maxresdefault.jpg', 'hqdefault.jpg' );

		$response = $this->post( array( 'youtubeId' => self::ID ) );

		$this->assertSame( 502, $response->get_status() );
	}
}
