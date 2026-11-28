<?php
/**
 * `FAQPage` node from the pw/faq blocks of a page (#67, docs/design/decyzje-ds-i-layoutow.md §5).
 *
 * @package PW
 */

namespace PW\Tests\Integration\Schema;

/**
 * One node per page, the same questions as the content, with the per-block switch.
 *
 * @group yoast
 */
class FaqPageTest extends SchemaTestCase {

	/**
	 * Serialized pw/faq block.
	 *
	 * @param array<int, array{0: string, 1: string}> $items Question and answer markup.
	 * @param array<string, mixed>                    $attrs pw/faq attributes.
	 */
	private static function faq( array $items, array $attrs = array() ): string {
		$markup = '';
		foreach ( $items as [ $pytanie, $odpowiedz ] ) {
			$markup .= '<!-- wp:pw/faq-item ' . serialize_block_attributes( array( 'pytanie' => $pytanie ) ) . ' -->'
				. '<!-- wp:paragraph --><p>' . $odpowiedz . '</p><!-- /wp:paragraph -->'
				. '<!-- /wp:pw/faq-item -->';
		}
		$json = array() === $attrs ? '' : serialize_block_attributes( $attrs ) . ' ';
		return '<!-- wp:pw/faq ' . $json . '-->' . $markup . '<!-- /wp:pw/faq -->';
	}

	/**
	 * Published page with the given content.
	 *
	 * @param string $content Block markup.
	 */
	private function page_with( string $content ): int {
		return self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_title'   => 'Samoobrona dla dzieci',
				'post_content' => wp_slash( $content ), // wp_insert_post() unslashes, like a form post.
			)
		);
	}

	/**
	 * Names of the Questions of the only FAQPage node of a page.
	 *
	 * @param int $page Page ID.
	 * @return array<int, array<string, mixed>> FAQPage nodes.
	 */
	private function faq_nodes( int $page ): array {
		return self::nodes( $this->graph( get_permalink( $page ) ), 'FAQPage' );
	}

	public function test_two_faq_blocks_give_one_node_with_all_questions(): void {
		$page = $this->page_with(
			self::faq( array( array( 'Co zabrać?', 'Strój i wodę.' ), array( 'Od ilu lat?', 'Od 4 lat.' ) ) )
			. '<!-- wp:paragraph --><p>Między</p><!-- /wp:paragraph -->'
			. self::faq( array( array( 'Ile kosztuje?', 'Zobacz cennik.' ) ) )
		);

		$nodes = $this->faq_nodes( $page );

		$this->assertCount( 1, $nodes );
		$this->assertSame( get_permalink( $page ) . '#/schema/faq', $nodes[0]['@id'] );
		$this->assertSame(
			array( 'Co zabrać?', 'Od ilu lat?', 'Ile kosztuje?' ),
			array_column( $nodes[0]['mainEntity'], 'name' )
		);
		$this->assertSame(
			array(
				'@type'          => 'Question',
				'name'           => 'Co zabrać?',
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => '<p>Strój i wodę.</p>',
				),
			),
			$nodes[0]['mainEntity'][0]
		);
	}

	public function test_faq_block_with_schema_off_is_left_out(): void {
		$page = $this->page_with(
			self::faq( array( array( 'Do schemy?', 'Tak.' ) ) )
			. self::faq( array( array( 'Poza schemą?', 'Tak.' ) ), array( 'schema' => false ) )
		);

		$nodes = $this->faq_nodes( $page );

		$this->assertSame( array( 'Do schemy?' ), array_column( $nodes[0]['mainEntity'], 'name' ) );
	}

	public function test_page_with_only_schema_off_or_empty_questions_has_no_node(): void {
		$page = $this->page_with(
			self::faq( array( array( 'Poza schemą?', 'Tak.' ) ), array( 'schema' => false ) )
			. self::faq( array( array( '', 'Odpowiedź bez pytania.' ), array( 'Pytanie bez odpowiedzi?', '' ) ) )
		);

		$this->assertSame( array(), $this->faq_nodes( $page ) );
	}

	public function test_page_without_faq_has_no_node(): void {
		$page = $this->page_with( '<!-- wp:paragraph --><p>Treść</p><!-- /wp:paragraph -->' );

		$this->assertSame( array(), $this->faq_nodes( $page ) );
	}

	public function test_questions_in_a_synced_pattern_are_collected(): void {
		$pattern = self::factory()->post->create(
			array(
				'post_type'    => 'wp_block',
				'post_status'  => 'publish',
				'post_title'   => 'FAQ płatności',
				'post_content' => wp_slash( self::faq( array( array( 'Jak zapłacić?', 'Przelewem.' ) ) ) ),
			)
		);
		$page    = $this->page_with(
			self::faq( array( array( 'Co zabrać?', 'Strój.' ) ) )
			. '<!-- wp:group --><div class="wp-block-group"><!-- wp:block {"ref":' . $pattern . '} /--></div><!-- /wp:group -->'
		);

		$nodes = $this->faq_nodes( $page );

		$this->assertCount( 1, $nodes );
		$this->assertSame( array( 'Co zabrać?', 'Jak zapłacić?' ), array_column( $nodes[0]['mainEntity'], 'name' ) );
	}

	public function test_answer_text_keeps_only_allowed_html(): void {
		$answer = '<strong>Tak</strong>, zobacz <a href="https://example.com/cennik" target="_blank" onclick="x()">cennik</a>.'
			. '<img src="x.png" alt="">';
		$list   = '<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>Wodę</li><!-- /wp:list-item --></ul><!-- /wp:list -->';
		$markup = '<!-- wp:pw/faq --><!-- wp:pw/faq-item {"pytanie":"Czy \\u003cb\\u003etrzeba\\u003c/b\\u003e płacić?"} -->'
			. '<!-- wp:paragraph --><p class="has-text-color">' . $answer . '</p><!-- /wp:paragraph -->' . $list
			. '<!-- /wp:pw/faq-item --><!-- /wp:pw/faq -->';
		$page   = $this->page_with( $markup );

		$question = $this->faq_nodes( $page )[0]['mainEntity'][0];

		$this->assertSame( 'Czy trzeba płacić?', $question['name'] );
		$this->assertSame(
			'<p>Tak, zobacz <a href="https://example.com/cennik">cennik</a>.</p><ul><li>Wodę</li></ul>',
			$question['acceptedAnswer']['text']
		);
	}
}
