<?php
/**
 * Seed part `strony` (#93): pages of the site map (#30) with their Sekcje, meta and options,
 * 4 Aktualności, menu links by page ID.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Cli;

use PW\Cli\Seed_Command;
use WP_UnitTestCase;

/**
 * Seed of the pages on a real WordPress.
 */
class SeedPagesTest extends WP_UnitTestCase {

	use \PW\Tests\RegistersThemeMeta;

	/**
	 * Slugs of the site map (#30) besides the 6 Strony oferty (PW_OFFER_PAGE_SLUGS).
	 */
	private const SLUGS = array( 'strona-glowna', 'trener', 'cennik', 'grafik', 'kontakt', 'aktualnosci', 'polityka-prywatnosci' );

	public static function set_up_before_class(): void {
		parent::set_up_before_class();
		require_once get_theme_file_path( 'inc/cli/class-seed-command.php' );
	}

	public function set_up(): void {
		parent::set_up();
		$this->register_theme_meta();
		$GLOBALS['wp_settings_errors'] = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- settings errors are not reset between tests.
	}

	/**
	 * Every slug of the site map (#30).
	 *
	 * @return list<string>
	 */
	private static function all_slugs(): array {
		return array_merge( self::SLUGS, PW_OFFER_PAGE_SLUGS );
	}

	public function test_seed_creates_every_page_of_the_site_map_published(): void {
		( new Seed_Command() )->run( array(), array() );

		foreach ( self::all_slugs() as $slug ) {
			$this->assertGreaterThan( 0, pw_page_id_by_path( $slug ), $slug );
			$this->assertSame( '1', get_post_meta( pw_page_id_by_path( $slug ), '_pw_seed', true ), $slug );
		}
	}

	public function test_seed_sets_the_front_page_the_posts_page_and_the_privacy_page(): void {
		( new Seed_Command() )->run( array(), array() );

		$this->assertSame( 'page', get_option( 'show_on_front' ) );
		$this->assertSame( pw_page_id_by_path( 'strona-glowna' ), (int) get_option( 'page_on_front' ) );
		$this->assertSame( pw_page_id_by_path( 'aktualnosci' ), (int) get_option( 'page_for_posts' ) );
		$this->assertSame( 9, (int) get_option( 'posts_per_page' ) );
		$this->assertSame( pw_page_id_by_path( 'polityka-prywatnosci' ), (int) get_option( 'wp_page_for_privacy_policy' ) );
		$this->assertNotSame( '', get_post_field( 'post_excerpt', pw_page_id_by_path( 'aktualnosci' ) ) );
	}

	public function test_seed_puts_aktualnosci_under_the_posts_page_slug(): void {
		$this->set_permalink_structure( '/%postname%/' );

		( new Seed_Command() )->run( array(), array() );

		$this->assertSame( '/aktualnosci/%postname%/', get_option( 'permalink_structure' ) );
		$post = get_page_by_path( 'nowy-grafik-zajec-chorzow-katowice', OBJECT, 'post' );
		$this->assertNotNull( $post );
		$this->assertSame( home_url( '/aktualnosci/nowy-grafik-zajec-chorzow-katowice/' ), get_permalink( $post ) );
		$this->assertSame( home_url( '/aktualnosci/' ), get_permalink( pw_page_id_by_path( 'aktualnosci' ) ) );
	}

	/**
	 * Rules flushed in the request that changed the structure keep the old front in the taxonomy
	 * rules (ADR 0016), so the seed drops them and the next request rebuilds them.
	 */
	public function test_seed_leaves_the_rewrite_rules_to_the_next_request_after_changing_the_structure(): void {
		$this->set_permalink_structure( '/%postname%/' );
		$this->assertNotEmpty( get_option( 'rewrite_rules' ) );

		( new Seed_Command() )->run( array(), array( 'only' => 'strony' ) );

		$this->assertEmpty( get_option( 'rewrite_rules' ) );
	}

	public function test_seed_keeps_the_rewrite_rules_when_the_structure_is_already_set(): void {
		$this->set_permalink_structure( '/aktualnosci/%postname%/' );

		( new Seed_Command() )->run( array(), array( 'only' => 'strony' ) );

		$this->assertSame( '/aktualnosci/%postname%/', get_option( 'permalink_structure' ) );
		$this->assertNotEmpty( get_option( 'rewrite_rules' ) );
	}

	public function test_each_lokalizacja_links_the_group_offer_page_of_its_city(): void {
		( new Seed_Command() )->run( array(), array() );

		$strona_oferty = static fn( string $lokalizacja ): int => (int) get_post_meta(
			get_page_by_path( $lokalizacja, OBJECT, \PW\Data\Lokalizacja\POST_TYPE )->ID,
			\PW\Data\Lokalizacja\STRONA_OFERTY,
			true
		);
		$this->assertSame( pw_page_id_by_path( 'samoobrona-dla-dzieci-i-mlodziezy-chorzow' ), $strona_oferty( 'chorzow' ) );
		$this->assertSame( pw_page_id_by_path( 'samoobrona-dla-dzieci-i-mlodziezy-katowice' ), $strona_oferty( 'katowice' ) );
	}

	public function test_every_page_but_the_posts_page_renders_exactly_one_h1(): void {
		( new Seed_Command() )->run( array(), array() );

		foreach ( array_diff( self::all_slugs(), array( 'aktualnosci' ) ) as $slug ) {
			$this->assertSame( 1, substr_count( $this->render( $slug ), '<h1' ), $slug );
		}
		$this->assertSame( '', trim( get_post_field( 'post_content', pw_page_id_by_path( 'aktualnosci' ) ) ) );
	}

	public function test_pages_use_only_blocks_allowed_on_pages(): void {
		( new Seed_Command() )->run( array(), array() );

		$allowed = array_merge( \PW\Editor\pw_block_names(), \PW\Editor\PAGE_CORE_BLOCKS );
		foreach ( self::all_slugs() as $slug ) {
			$names = $this->block_names( parse_blocks( get_post_field( 'post_content', pw_page_id_by_path( $slug ) ) ) );
			$this->assertSame( array(), array_values( array_diff( $names, $allowed ) ), $slug );
		}
	}

	public function test_strony_oferty_get_their_lokalizacje(): void {
		( new Seed_Command() )->run( array(), array() );

		$expected = array(
			array( 'Chorzów' ),
			array( 'Katowice' ),
			array( 'Chorzów', 'Katowice' ),
			array( 'Chorzów', 'Katowice' ),
			array(),
			array(),
		);
		foreach ( PW_OFFER_PAGE_SLUGS as $i => $slug ) {
			$this->assertSame( $expected[ $i ], array_column( pw_strona_lokalizacje( pw_page_id_by_path( $slug ) ), 'miasto' ), $slug );
		}
		$this->assertSame( array(), pw_strona_lokalizacje( pw_page_id_by_path( 'grafik' ) ) );
	}

	public function test_pages_get_their_schema_type_and_layout_rules(): void {
		( new Seed_Command() )->run( array(), array() );

		$typy = array_combine( PW_OFFER_PAGE_SLUGS, array( 'oferta', 'oferta', 'service', 'service', 'service', 'service' ) ) + array(
			'kontakt'              => 'kontakt',
			'trener'               => 'trener',
			'grafik'               => 'brak',
			'cennik'               => 'brak',
			'strona-glowna'        => 'brak',
			'polityka-prywatnosci' => 'brak',
		);
		foreach ( $typy as $slug => $typ ) {
			$this->assertSame( $typ, \PW\Schema\typ( pw_page_id_by_path( $slug ) ), $slug );
		}
		foreach ( self::all_slugs() as $slug ) {
			$wylaczone = in_array( $slug, array( 'kontakt', 'polityka-prywatnosci' ), true ) ? 'wylaczone' : '';
			$this->assertSame( $wylaczone, get_post_meta( pw_page_id_by_path( $slug ), 'pw_reguly_uklad', true ), $slug );
		}
	}

	public function test_every_page_gets_the_yoast_meta_description_of_its_ticket(): void {
		( new Seed_Command() )->run( array(), array() );

		foreach ( self::all_slugs() as $slug ) {
			$opis = get_post_meta( pw_page_id_by_path( $slug ), '_yoast_wpseo_metadesc', true );
			$this->assertNotSame( '', $opis, $slug );
			$this->assertLessThanOrEqual( 155, mb_strlen( $opis ), $slug );
		}
		$this->assertSame(
			'Karnety na grupowe treningi samoobrony dla dzieci i młodzieży w Chorzowie i Katowicach: ceny, co obejmują i zasady. Pierwszy trening jest bezpłatny.',
			get_post_meta( pw_page_id_by_path( 'cennik' ), '_yoast_wpseo_metadesc', true )
		);
		$this->assertSame(
			'Samoobrona dla dzieci i młodzieży w Katowicach: czujność, pewność siebie i bezpieczna samodzielność w mieście. Pierwszy trening jest bezpłatny.',
			get_post_meta( pw_page_id_by_path( PW_OFFER_PAGE_SLUGS[1] ), '_yoast_wpseo_metadesc', true )
		);
	}

	public function test_lokalizacje_point_to_their_strona_oferty(): void {
		( new Seed_Command() )->run( array(), array() );

		$this->assertSame(
			array( get_permalink( pw_page_id_by_path( PW_OFFER_PAGE_SLUGS[0] ) ), get_permalink( pw_page_id_by_path( PW_OFFER_PAGE_SLUGS[1] ) ) ),
			array_column( pw_lokalizacje(), 'stronaOfertyUrl' )
		);
	}

	public function test_strony_oferty_keep_the_szablon_order_without_their_disabled_sekcje(): void {
		( new Seed_Command() )->run( array(), array() );

		$grupowe = array_slice( PW_OFFER_PAGE_SLUGS, 0, 2 );
		foreach ( PW_OFFER_PAGE_SLUGS as $i => $slug ) {
			$names = $this->block_names( parse_blocks( get_post_field( 'post_content', pw_page_id_by_path( $slug ) ) ) );
			$this->assertSame( 'pw/hero', $this->top_level( $slug )[0], $slug );
			$this->assertSame( 'pw/cta-bar', array_slice( $this->top_level( $slug ), -1 )[0], $slug );
			$this->assertContains( 'core/block', $names, $slug );
			$this->assertSame( in_array( $slug, $grupowe, true ), in_array( 'pw/price-teaser', $names, true ), $slug );
			$this->assertSame( in_array( $slug, $grupowe, true ), in_array( 'pw/schedule', $names, true ), $slug );
			$this->assertSame( $i < 4, in_array( 'pw/locations', $names, true ), $slug );
		}
	}

	public function test_home_page_offer_cards_link_all_strony_oferty_by_id(): void {
		( new Seed_Command() )->run( array(), array() );

		$ids = array();
		foreach ( $this->blocks_named( 'strona-glowna', 'pw/offer-card' ) as $card ) {
			$ids[] = (int) $card['attrs']['stronaId'];
		}
		$this->assertSame( array_map( 'pw_page_id_by_path', PW_OFFER_PAGE_SLUGS ), $ids );
	}

	public function test_trener_pattern_links_to_the_trener_page(): void {
		( new Seed_Command() )->run( array(), array() );

		$blocks = parse_blocks( get_post_field( 'post_content', pw_pattern_trener_id() ) );
		$this->assertStringContainsString( '"linkStronaId":' . pw_page_id_by_path( 'trener' ), serialize_blocks( $blocks ) );
	}

	public function test_seed_creates_four_aktualnosci_one_without_a_featured_image(): void {
		( new Seed_Command() )->run( array(), array() );

		$posts = get_posts(
			array(
				'post_type'      => 'post',
				'posts_per_page' => -1,
			)
		);
		$this->assertCount( 4, $posts );
		$this->assertSame( 3, count( array_filter( array_map( 'has_post_thumbnail', $posts ) ) ) );
		foreach ( $posts as $post ) {
			$this->assertNotSame( '', $post->post_excerpt, $post->post_name );
		}
	}

	public function test_second_run_does_not_duplicate_pages_or_posts(): void {
		$seed = new Seed_Command();
		$seed->run( array(), array() );
		$before = $this->counts();

		$report = $seed->run( array(), array( 'force' => true ) );

		$this->assertSame( $before, $this->counts() );
		$this->assertSame( 13, $report['strony'] );
	}

	public function test_force_does_not_overwrite_a_page_added_by_hand(): void {
		$id = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => 'cennik',
				'post_title'   => 'Cennik Zleceniodawcy',
				'post_content' => '<!-- wp:paragraph --><p>Treść Zleceniodawcy</p><!-- /wp:paragraph -->',
			)
		);

		$report = ( new Seed_Command() )->run( array(), array( 'force' => true ) );

		$this->assertSame( 'Cennik Zleceniodawcy', get_the_title( $id ) );
		$this->assertStringContainsString( 'Treść Zleceniodawcy', get_post_field( 'post_content', $id ) );
		$this->assertSame( '', get_post_meta( $id, '_pw_seed', true ) );
		$this->assertSame( $id, pw_page_id_by_path( 'cennik' ) );
		$this->assertSame( 12, $report['strony'] );
	}

	public function test_force_overwrites_a_seeded_page(): void {
		$seed = new Seed_Command();
		$seed->run( array(), array() );
		$id = pw_page_id_by_path( 'grafik' );
		wp_update_post(
			array(
				'ID'           => $id,
				'post_content' => 'zmienione',
			)
		);

		$seed->run( array(), array( 'force' => true ) );

		$this->assertStringContainsString( 'wp:pw/schedule', get_post_field( 'post_content', $id ) );
	}

	/**
	 * Front-end HTML of a page's content.
	 *
	 * @param string $slug Page slug.
	 */
	private function render( string $slug ): string {
		$id = pw_page_id_by_path( $slug );
		$this->go_to( get_permalink( $id ) );
		$GLOBALS['post'] = get_post( $id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- the loop of the rendered page.
		setup_postdata( $GLOBALS['post'] );
		return do_blocks( get_post_field( 'post_content', $id ) );
	}

	/**
	 * Names of all blocks in the tree, unique.
	 *
	 * @param array<int, array<string, mixed>> $blocks Parsed blocks.
	 * @return list<string>
	 */
	private function block_names( array $blocks ): array {
		$names = array();
		foreach ( $blocks as $block ) {
			if ( null !== $block['blockName'] ) {
				$names[] = $block['blockName'];
			}
			$names = array_merge( $names, $this->block_names( $block['innerBlocks'] ) );
		}
		return array_values( array_unique( $names ) );
	}

	/**
	 * Top-level block names of a page.
	 *
	 * @param string $slug Page slug.
	 * @return list<string>
	 */
	private function top_level( string $slug ): array {
		$blocks = parse_blocks( get_post_field( 'post_content', pw_page_id_by_path( $slug ) ) );
		return array_values( array_filter( array_column( $blocks, 'blockName' ) ) );
	}

	/**
	 * Every block with the name on a page, in document order.
	 *
	 * @param string $slug Page slug.
	 * @param string $name Block name.
	 * @return list<array<string, mixed>>
	 */
	private function blocks_named( string $slug, string $name ): array {
		$found = array();
		$walk  = static function ( array $blocks ) use ( &$walk, &$found, $name ): void {
			foreach ( $blocks as $block ) {
				if ( $name === $block['blockName'] ) {
					$found[] = $block;
				}
				$walk( $block['innerBlocks'] );
			}
		};
		$walk( parse_blocks( get_post_field( 'post_content', pw_page_id_by_path( $slug ) ) ) );
		return $found;
	}

	/**
	 * Numbers of pages, posts and attachments.
	 *
	 * @return array<string, int>
	 */
	private function counts(): array {
		$count = static fn( string $type, string $status ): int => count(
			get_posts(
				array(
					'post_type'      => $type,
					'post_status'    => $status,
					'posts_per_page' => -1,
					'fields'         => 'ids',
				)
			)
		);
		return array(
			'page'       => $count( 'page', 'any' ),
			'post'       => $count( 'post', 'any' ),
			'attachment' => $count( 'attachment', 'inherit' ),
			'wp_block'   => $count( 'wp_block', 'any' ),
		);
	}
}
