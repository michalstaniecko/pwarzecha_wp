<?php // phpcs:disable WordPress.Files.FileName -- PHPUnit naming (*Test.php).
/**
 * Blocks pw/faq + pw/faq-item: native <details>/<summary> accordion (#67).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Blocks;

use PW\Tests\BlockTestCase;

/**
 * Rendered from block markup, the way the front end does.
 */
class FaqTest extends BlockTestCase {

	/**
	 * Serialized pw/faq-item with a paragraph answer.
	 *
	 * @param string $pytanie    Question.
	 * @param string $odpowiedz  Answer paragraph text ('' = empty paragraph).
	 */
	private static function item( string $pytanie, string $odpowiedz = 'Tak, wystarczy wygodny strój.' ): string {
		return '<!-- wp:pw/faq-item ' . wp_json_encode( array( 'pytanie' => $pytanie ) ) . ' -->'
			. '<!-- wp:paragraph --><p>' . $odpowiedz . '</p><!-- /wp:paragraph -->'
			. '<!-- /wp:pw/faq-item -->';
	}

	public function test_question_is_an_h3_in_the_summary_of_a_details(): void {
		$html = $this->render_block_markup( 'pw/faq', array(), self::item( 'Co zabrać na trening?' ) );

		$this->assertHtmlHasSelector( $html, 'div.sp-faq > details.sp-faq__item > summary > h3.sp-faq__q' );
		$this->assertStringContainsString( 'Co zabrać na trening?</h3>', $html );
		$this->assertHtmlHasSelector( $html, 'details.sp-faq__item > summary > span.sp-faq__chev[aria-hidden="true"] svg' );
		$this->assertHtmlHasSelector( $html, 'details.sp-faq__item > div.sp-faq__answer > p' );
	}

	public function test_only_the_first_question_is_open_by_default(): void {
		$html = $this->render_block_markup( 'pw/faq', array(), self::item( 'Pierwsze?' ) . self::item( 'Drugie?' ) );

		$this->assertHtmlHasSelector( $html, 'div.sp-faq > details.sp-faq__item:first-child[open]' );
		$this->assertHtmlHasSelector( $html, 'div.sp-faq > details.sp-faq__item:nth-child(2):not([open])' );
		$this->assertSame( 1, substr_count( $html, ' open' ) );
	}

	public function test_all_questions_are_closed_without_pierwsze_otwarte(): void {
		$html = $this->render_block_markup( 'pw/faq', array( 'pierwszeOtwarte' => false ), self::item( 'Pierwsze?' ) . self::item( 'Drugie?' ) );

		$this->assertHtmlHasSelector( $html, 'details.sp-faq__item' );
		$this->assertStringNotContainsString( ' open', $html );
	}

	public function test_questions_without_question_or_answer_are_skipped_and_the_first_rendered_one_opens(): void {
		$html = $this->render_block_markup(
			'pw/faq',
			array(),
			self::item( '' ) . self::item( 'Bez odpowiedzi?', '' ) . self::item( 'Pełne?' ) . self::item( 'Kolejne?' )
		);

		$this->assertSame( 2, substr_count( $html, '<details' ) );
		$this->assertStringNotContainsString( 'Bez odpowiedzi?', $html );
		$this->assertHtmlHasSelector( $html, 'div.sp-faq > details.sp-faq__item:first-child[open]' );
		$this->assertStringContainsString( 'Pełne?</h3>', $html );
		$this->assertSame( 1, substr_count( $html, ' open' ) );
	}

	public function test_each_faq_block_opens_its_own_first_question(): void {
		$faq  = '<!-- wp:pw/faq -->' . self::item( 'A?' ) . self::item( 'B?' ) . '<!-- /wp:pw/faq -->';
		$html = do_blocks( $faq . $faq );

		$this->assertSame( 2, substr_count( $html, ' open' ) );
	}

	public function test_faq_without_renderable_questions_renders_nothing(): void {
		$this->assertSame( '', trim( $this->render_block_markup( 'pw/faq' ) ) );
		$this->assertSame( '', trim( $this->render_block_markup( 'pw/faq', array(), self::item( '' ) ) ) );
	}

	public function test_no_script_and_question_is_escaped(): void {
		$html = $this->render_block_markup( 'pw/faq', array(), self::item( self::XSS ) );

		$this->assertHtmlHasSelector( $html, 'h3.sp-faq__q' );
		$this->assertNoUnescaped( $html );
		$this->assertSame( 0, substr_count( strtolower( $html ), '<script' ) );
	}

	public function test_answer_keeps_lists(): void {
		$item = '<!-- wp:pw/faq-item {"pytanie":"Co zabrać?"} -->'
			. '<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>Wodę</li><!-- /wp:list-item --></ul><!-- /wp:list -->'
			. '<!-- /wp:pw/faq-item -->';

		$html = $this->render_block_markup( 'pw/faq', array(), $item );

		$this->assertHtmlHasSelector( $html, 'div.sp-faq__answer > ul > li' );
	}
}
