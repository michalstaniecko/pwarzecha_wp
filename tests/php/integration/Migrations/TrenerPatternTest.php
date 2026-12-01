<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Synced pattern „Trener” (#90, ADR 0013): theme/inc/helpers/pattern-trener.php, migration
 * 0002-wzorzec-trener and the seed part `trener`.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Migrations;

use PW\Cli\Seed_Command;
use WP_Block_Patterns_Registry;
use WP_UnitTestCase;

/**
 * One `wp_block` „Trener” for the whole site, created by the migration and by the seed.
 */
class TrenerPatternTest extends WP_UnitTestCase {

	use \PW\Tests\RegistersThemeMeta;

	public static function set_up_before_class(): void {
		parent::set_up_before_class();
		require_once get_theme_file_path( 'inc/cli/class-seed-command.php' );
	}

	public function set_up(): void {
		parent::set_up();
		$this->register_theme_meta();
		// The suite may have run the migrations when it activated the theme: start without the pattern.
		foreach ( $this->trener_ids() as $id ) {
			wp_delete_post( $id, true );
		}
	}

	public function tear_down(): void {
		WP_Block_Patterns_Registry::get_instance()->is_registered( 'pw/sekcja-trener' )
			&& unregister_block_pattern( 'pw/sekcja-trener' );
		parent::tear_down();
	}

	public function test_first_call_creates_a_synced_wp_block_trener(): void {
		$id = pw_ensure_pattern_trener();

		$post = get_post( $id );
		$this->assertSame( 'wp_block', $post->post_type );
		$this->assertSame( 'trener', $post->post_name );
		$this->assertSame( 'Trener', $post->post_title );
		$this->assertSame( 'publish', $post->post_status );
		$this->assertFalse( metadata_exists( 'post', $id, 'wp_pattern_sync_status' ), 'synced = no sync status meta' );
		$this->assertSame( array( $id ), $this->trener_ids() );
	}

	public function test_second_call_returns_the_same_id_and_keeps_edited_content(): void {
		$id = pw_ensure_pattern_trener();
		wp_update_post(
			array(
				'ID'           => $id,
				'post_content' => '<!-- wp:paragraph --><p>Bio od Zleceniodawcy</p><!-- /wp:paragraph -->',
			)
		);

		$this->assertSame( $id, pw_ensure_pattern_trener() );
		$this->assertStringContainsString( 'Bio od Zleceniodawcy', get_post( $id )->post_content );
		$this->assertSame( array( $id ), $this->trener_ids() );
	}

	public function test_a_trashed_pattern_is_restored(): void {
		$id = pw_ensure_pattern_trener();
		wp_trash_post( $id );

		$this->assertSame( $id, pw_ensure_pattern_trener() );
		$this->assertSame( 'publish', get_post_status( $id ) );
		$this->assertSame( 'trener', get_post( $id )->post_name );
	}

	public function test_content_is_a_base_sekcja_with_a_square_text_media_and_an_overridable_h2(): void {
		$blocks = parse_blocks( get_post( pw_ensure_pattern_trener() )->post_content );
		$blocks = array_values( array_filter( $blocks, static fn( array $b ): bool => null !== $b['blockName'] ) );

		$this->assertCount( 1, $blocks );
		$this->assertSame( 'pw/section', $blocks[0]['blockName'] );
		$this->assertSame( 'base', $blocks[0]['attrs']['tlo'] );

		$text_media = $blocks[0]['innerBlocks'][0];
		$this->assertSame( 'pw/text-media', $text_media['blockName'] );
		$this->assertSame( 'prawo', $text_media['attrs']['media'] );
		$this->assertSame( '1:1', $text_media['attrs']['proporcja'] );
		$this->assertSame( 'Więcej o trenerze', $text_media['attrs']['linkTekst'] );

		$heading = $text_media['innerBlocks'][0];
		$this->assertSame( 'core/heading', $heading['blockName'] );
		$this->assertStringContainsString( '<h2', $heading['innerHTML'] );
		$this->assertSame( 'Nagłówek Sekcji', $heading['attrs']['metadata']['name'] );
		$this->assertSame( 'core/pattern-overrides', $heading['attrs']['metadata']['bindings']['__default']['source'] );

		$paragraphs = array_slice( $text_media['innerBlocks'], 1 );
		$this->assertNotEmpty( $paragraphs );
		foreach ( $paragraphs as $paragraph ) {
			$this->assertSame( 'core/paragraph', $paragraph['blockName'] );
			$this->assertSame( '<p>[...]</p>', trim( $paragraph['innerHTML'] ) );
		}
	}

	public function test_link_points_to_the_trener_page_by_id_when_it_exists(): void {
		$page = $this->trener_page();

		$this->assertSame( $page, $this->link_page_id( pw_ensure_pattern_trener() ) );
	}

	public function test_without_the_trener_page_there_is_no_link_target(): void {
		$this->assertSame( 0, $this->link_page_id( pw_ensure_pattern_trener() ) );
	}

	/**
	 * Decision §5.2: the pattern exists before the page (`trener` runs before `strony`), so a later
	 * call fills the link while it is still empty.
	 */
	public function test_a_later_call_fills_the_empty_link_once_the_trener_page_exists(): void {
		$id   = pw_ensure_pattern_trener();
		$page = $this->trener_page();

		$this->assertSame( $id, pw_ensure_pattern_trener() );
		$this->assertSame( $page, $this->link_page_id( $id ) );
	}

	public function test_a_link_chosen_by_the_zleceniodawca_is_not_overwritten(): void {
		$id    = pw_ensure_pattern_trener();
		$other = self::factory()->post->create( array( 'post_type' => 'page' ) );
		wp_update_post(
			array(
				'ID'           => $id,
				'post_content' => str_replace( '"linkTekst"', '"linkStronaId":' . $other . ',"linkTekst"', get_post( $id )->post_content ),
			)
		);
		$this->trener_page();

		pw_ensure_pattern_trener();

		$this->assertSame( $other, $this->link_page_id( $id ) );
	}

	public function test_pattern_id_is_null_without_the_pattern_and_the_id_with_it(): void {
		$this->assertNull( pw_pattern_trener_id() );

		$id = pw_ensure_pattern_trener();
		$this->assertSame( $id, pw_pattern_trener_id() );

		wp_trash_post( $id );
		$this->assertNull( pw_pattern_trener_id() );
	}

	public function test_synced_pattern_renders_a_local_h2_through_the_content_override(): void {
		$id   = pw_ensure_pattern_trener();
		$html = do_blocks(
			'<!-- wp:block ' . wp_json_encode(
				array(
					'ref'     => $id,
					'content' => array( 'Nagłówek Sekcji' => array( 'content' => 'Lokalny nagłówek' ) ),
				)
			) . ' /-->'
		);

		$this->assertMatchesRegularExpression( '#<h2[^>]*>Lokalny nagłówek</h2>#', $html );
		$this->assertStringContainsString( 'sp-split', $html );
		$this->assertStringContainsString( '[...]', $html );
	}

	public function test_block_builder_inserts_the_synced_pattern_with_an_optional_local_h2(): void {
		$id = pw_ensure_pattern_trener();

		$z_naglowkiem = parse_blocks( pw_pattern_trener_block( $id, 'Lokalny nagłówek' ) )[0];
		$bez          = parse_blocks( pw_pattern_trener_block( $id ) )[0];

		$this->assertSame( 'core/block', $z_naglowkiem['blockName'] );
		$this->assertSame(
			array(
				'ref'     => $id,
				'content' => array( PW_PATTERN_TRENER_HEADING => array( 'content' => 'Lokalny nagłówek' ) ),
			),
			$z_naglowkiem['attrs']
		);
		$this->assertSame( array( 'ref' => $id ), $bez['attrs'], 'no override: the pattern\'s own H2' );
		$this->assertMatchesRegularExpression( '#<h2[^>]*>Lokalny nagłówek</h2>#', do_blocks( pw_pattern_trener_block( $id, 'Lokalny nagłówek' ) ) );
	}

	public function test_migration_runs_once_on_theme_activation(): void {
		delete_option( 'pw_migrations' );
		delete_option( 'pw_theme_version' );

		$this->activate_theme();
		$this->assertContains( '0002-wzorzec-trener', get_option( 'pw_migrations' ) );
		$this->assertCount( 1, $this->trener_ids() );

		wp_delete_post( $this->trener_ids()[0], true );
		$this->activate_theme();
		$this->assertSame( array(), $this->trener_ids(), 'an executed migration does not run again' );
	}

	public function test_seed_part_trener_creates_exactly_one_pattern(): void {
		$seed = new Seed_Command();

		$this->assertSame( array( 'trener' => 1 ), $seed->run( array(), array( 'only' => 'trener' ) ) );
		$seed->run( array(), array( 'only' => 'trener' ) );
		$seed->run( array(), array( 'force' => true ) );

		$this->assertCount( 1, $this->trener_ids() );
	}

	public function test_seed_runs_trener_after_karnety_and_before_menu(): void {
		$parts = Seed_Command::PARTS;

		$this->assertSame( array_search( 'karnety', $parts, true ) + 1, array_search( 'trener', $parts, true ) );
		$this->assertLessThan( array_search( 'menu', $parts, true ), array_search( 'trener', $parts, true ) );
	}

	public function test_sekcja_pattern_inserts_the_synced_pattern_when_it_exists(): void {
		$id = pw_ensure_pattern_trener();

		pw_register_pattern_trener();

		$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'pw/sekcja-trener' );
		$this->assertIsArray( $pattern );
		$this->assertSame( array( 'pw-sekcje' ), $pattern['categories'] );
		$this->assertSame( array( $id ), array_column( array_column( parse_blocks( $pattern['content'] ), 'attrs' ), 'ref' ) );
		$this->assertSame( 'core/block', parse_blocks( $pattern['content'] )[0]['blockName'] );
	}

	public function test_sekcja_pattern_is_not_registered_without_the_synced_pattern(): void {
		pw_register_pattern_trener();

		$this->assertFalse( WP_Block_Patterns_Registry::get_instance()->is_registered( 'pw/sekcja-trener' ) );
	}

	/**
	 * IDs of every `wp_block` with the slug `trener` (any status, also trash).
	 *
	 * @return array<int, int>
	 */
	private function trener_ids(): array {
		return array_map(
			'intval',
			get_posts(
				array(
					'post_type'        => 'wp_block',
					'name'             => 'trener',
					'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
					'posts_per_page'   => -1,
					'fields'           => 'ids',
					'suppress_filters' => true,
				)
			)
		);
	}

	/**
	 * Published page `/trener/`.
	 */
	private function trener_page(): int {
		return self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_name'  => 'trener',
				'post_title' => 'Trener',
			)
		);
	}

	/**
	 * `linkStronaId` of the pw/text-media in the pattern (0 = none).
	 *
	 * @param int $id Pattern ID.
	 */
	private function link_page_id( int $id ): int {
		foreach ( parse_blocks( get_post( $id )->post_content ) as $block ) {
			foreach ( $block['innerBlocks'] as $inner ) {
				if ( 'pw/text-media' === $inner['blockName'] ) {
					return (int) ( $inner['attrs']['linkStronaId'] ?? 0 );
				}
			}
		}
		return -1;
	}

	/**
	 * What WordPress does on the first request after the theme was switched to.
	 */
	private function activate_theme(): void {
		update_option( 'theme_switched', 'twentytwentyfive' );
		check_theme_switched();
	}
}
