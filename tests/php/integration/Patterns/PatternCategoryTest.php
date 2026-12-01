<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Pattern category of the Biblioteka Sekcji (#34, #89): theme/inc/editor/patterns.php.
 *
 * @package PW
 */

namespace PW\Tests\Integration\Patterns;

use WP_Block_Pattern_Categories_Registry;
use WP_UnitTestCase;

/**
 * The inserter groups the theme's Sekcje under one category.
 */
class PatternCategoryTest extends WP_UnitTestCase {

	public function test_sekcje_category_is_registered(): void {
		$category = WP_Block_Pattern_Categories_Registry::get_instance()->get_registered( 'pw-sekcje' );

		$this->assertIsArray( $category );
		$this->assertSame( 'Sekcje', $category['label'] );
	}

	public function test_szablony_category_is_registered(): void {
		$category = WP_Block_Pattern_Categories_Registry::get_instance()->get_registered( 'pw-szablony' );

		$this->assertIsArray( $category );
		$this->assertSame( 'Szablony stron', $category['label'] );
	}
}
