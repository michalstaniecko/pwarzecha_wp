<?php
/**
 * Block pw/checklist-pair and the core/list styles check-yes / check-no (#59).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;
use WP_Block_Styles_Registry;

/**
 * Front render of the pair and of single check lists.
 */
class ChecklistPairTest extends BlockTestCase {

	/**
	 * Both list styles are offered for every core/list (also in post content).
	 */
	public function test_list_styles_are_registered_for_core_list(): void {
		$registry = WP_Block_Styles_Registry::get_instance();

		$this->assertTrue( $registry->is_registered( 'core/list', 'check-yes' ) );
		$this->assertTrue( $registry->is_registered( 'core/list', 'check-no' ) );
	}

	/**
	 * A list with the check-yes style becomes a DS check list, still a <ul>.
	 */
	public function test_check_yes_list_gets_ds_classes(): void {
		$html = do_blocks( self::list_markup( 'yes', array( 'Rozgrzewka', 'Technika' ) ) );

		$this->assertHtmlHasSelector( $html, 'ul.wp-block-list.is-style-check-yes.sp-checklist.sp-checklist--yes' );
	}

	/**
	 * Every item starts with a decorative mark: Lucide check for yes, x for no.
	 *
	 * @dataProvider marks
	 *
	 * @param string $variant yes|no.
	 * @param string $icon    Expected Lucide icon.
	 */
	public function test_items_get_an_aria_hidden_mark( string $variant, string $icon ): void {
		$html = do_blocks( self::list_markup( $variant, array( 'Pierwszy', 'Drugi' ) ) );
		$doc  = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><body>' . $html, LIBXML_NOERROR );

		$items = $doc->querySelectorAll( 'ul.sp-checklist--' . $variant . ' > li' );
		$this->assertSame( 2, $items->length );
		foreach ( $items as $item ) {
			$mark = $item->firstElementChild; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- DOM API.
			$this->assertNotNull( $mark );
			$this->assertSame( 'sp-checklist__mark', $mark->getAttribute( 'class' ) );
			$this->assertSame( 'true', $mark->getAttribute( 'aria-hidden' ) );
			$this->assertNotNull( $mark->querySelector( 'svg.sp-icon[aria-hidden="true"]' ) );
		}
		$this->assertSame( self::icon_markup( $icon ), $doc->querySelector( '.sp-checklist__mark' )->innerHTML );
		$this->assertStringContainsString( 'Pierwszy', $html );
	}

	/**
	 * Mark icon per variant.
	 *
	 * @return array<string, array{0: string, 1: string}>
	 */
	public static function marks(): array {
		return array(
			'yes' => array( 'yes', 'check' ),
			'no'  => array( 'no', 'x' ),
		);
	}

	/**
	 * Items of a nested plain list get no mark.
	 */
	public function test_nested_list_items_get_no_mark(): void {
		$markup = '<!-- wp:list {"className":"is-style-check-yes"} --><ul class="wp-block-list is-style-check-yes"><!-- wp:list-item --><li>Rodzic<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>Dziecko</li><!-- /wp:list-item --><!-- wp:list-item --><li>Dziecko 2</li><!-- /wp:list-item --></ul><!-- /wp:list --></li><!-- /wp:list-item --></ul><!-- /wp:list -->';
		$html   = do_blocks( $markup );

		$this->assertSame( 1, substr_count( $html, 'sp-checklist__mark' ) );
	}

	/**
	 * A plain list is left alone.
	 */
	public function test_plain_list_is_untouched(): void {
		$markup = '<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>Woda</li><!-- /wp:list-item --></ul><!-- /wp:list -->';
		$html   = do_blocks( $markup );

		$this->assertStringNotContainsString( 'sp-checklist', $html );
	}

	/**
	 * The pair wraps each heading + list in its own column, `--no` first.
	 */
	public function test_pair_renders_two_columns(): void {
		$html = do_blocks( self::pair_markup( array( 'Krzyk' ), array( 'Cierpliwość' ) ) );
		$doc  = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><body>' . $html, LIBXML_NOERROR );

		$this->assertHtmlHasSelector( $html, 'div.wp-block-pw-checklist-pair.sp-checklist-pair' );
		$cols = $doc->querySelectorAll( '.sp-checklist-pair > .sp-checklist-col' );
		$this->assertSame( 2, $cols->length );
		$this->assertSame( 'sp-checklist-col sp-checklist-col--no', $cols[0]->getAttribute( 'class' ) );
		$this->assertSame( 'sp-checklist-col sp-checklist-col--yes', $cols[1]->getAttribute( 'class' ) );
		$this->assertSame( 'Czego unikamy', $cols[0]->querySelector( 'h3' )->textContent );
		$this->assertNotNull( $cols[0]->querySelector( 'h3 + ul.sp-checklist--no' ) );
		$this->assertSame( 'Co robimy', $cols[1]->querySelector( 'h3' )->textContent );
		$this->assertNotNull( $cols[1]->querySelector( 'h3 + ul.sp-checklist--yes' ) );
	}

	/**
	 * Moved inner blocks (templateLock "insert" allows moving) still give `--no` first.
	 */
	public function test_pair_puts_the_no_column_first(): void {
		$html = do_blocks( self::pair_markup( array( 'Krzyk' ), array( 'Cierpliwość' ), true ) );
		$doc  = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><body>' . $html, LIBXML_NOERROR );

		$cols = $doc->querySelectorAll( '.sp-checklist-col' );
		$this->assertStringContainsString( '--no', $cols[0]->getAttribute( 'class' ) );
		$this->assertSame( 'Czego unikamy', $cols[0]->querySelector( 'h3' )->textContent );
	}

	/**
	 * A column with an empty list is not rendered.
	 */
	public function test_empty_column_is_hidden(): void {
		$html = do_blocks( self::pair_markup( array(), array( 'Cierpliwość' ) ) );
		$doc  = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><body>' . $html, LIBXML_NOERROR );

		$this->assertSame( 1, $doc->querySelectorAll( '.sp-checklist-col' )->length );
		$this->assertHtmlHasSelector( $html, '.sp-checklist-col--yes' );
		$this->assertStringNotContainsString( 'Czego unikamy', $html );
	}

	/**
	 * Both lists empty → nothing.
	 */
	public function test_pair_with_both_lists_empty_renders_nothing(): void {
		$this->assertSame( '', trim( do_blocks( self::pair_markup( array(), array() ) ) ) );
	}

	/**
	 * Item text is escaped (core list-item output passes through untouched).
	 */
	public function test_pair_output_has_no_unescaped_markup(): void {
		$html = do_blocks( self::pair_markup( array( self::XSS ), array( self::XSS ) ) );

		$this->assertNoUnescaped( $html );
	}

	/**
	 * Serialized pw/checklist-pair as the editor template saves it.
	 *
	 * @param array<int, string> $no       Items of the `--no` list.
	 * @param array<int, string> $yes      Items of the `--yes` list.
	 * @param bool               $reversed Yes column first in the markup.
	 */
	private static function pair_markup( array $no, array $yes, bool $reversed = false ): string {
		$no_col  = self::heading( 'Czego unikamy' ) . self::list_markup( 'no', $no );
		$yes_col = self::heading( 'Co robimy' ) . self::list_markup( 'yes', $yes );
		$inner   = $reversed ? $yes_col . $no_col : $no_col . $yes_col;
		return '<!-- wp:pw/checklist-pair -->' . $inner . '<!-- /wp:pw/checklist-pair -->';
	}

	/**
	 * Serialized H3.
	 *
	 * @param string $text Heading text.
	 */
	private static function heading( string $text ): string {
		return '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html( $text ) . '</h3><!-- /wp:heading -->';
	}

	/**
	 * Serialized core/list with the check style.
	 *
	 * @param string             $variant yes|no.
	 * @param array<int, string> $items   Item texts.
	 */
	private static function list_markup( string $variant, array $items ): string {
		$class = 'is-style-check-' . $variant;
		$html  = '<!-- wp:list {"className":"' . $class . '"} --><ul class="wp-block-list ' . $class . '">';
		foreach ( $items as $item ) {
			$html .= '<!-- wp:list-item --><li>' . esc_html( $item ) . '</li><!-- /wp:list-item -->';
		}
		return $html . '</ul><!-- /wp:list -->';
	}

	/**
	 * The icon as pw_icon() renders it, normalised by the HTML parser.
	 *
	 * @param string $name Icon name.
	 */
	private static function icon_markup( string $name ): string {
		$doc = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><body><span>' . pw_icon( $name ) . '</span>', LIBXML_NOERROR );
		return $doc->querySelector( 'span' )->innerHTML;
	}
}
