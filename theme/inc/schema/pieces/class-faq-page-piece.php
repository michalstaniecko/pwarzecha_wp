<?php
/**
 * `FAQPage` node (#67, docs/design/decyzje-ds-i-layoutow.md §5): one per page, from all pw/faq
 * blocks with `schema` on (Faq_Collector), the same questions as in the content. No promise of
 * rich results. Registered through `pw/schema/pieces` in theme/inc/helpers/faq.php.
 *
 * @package PW
 */

namespace PW\Schema;

defined( 'ABSPATH' ) || exit;

/**
 * Questions and answers of the page's FAQ.
 */
class Faq_Page_Piece extends Piece {

	/**
	 * Identifier for the `wpseo_schema_needs_<id>` and `wpseo_schema_<id>` filters.
	 *
	 * @var string
	 */
	public $identifier = 'pw-faq-page';

	/**
	 * Questions of the post, cached for is_needed() and generate().
	 *
	 * @var array<int, array{pytanie: string, odpowiedz: string}>|null
	 */
	private ?array $items = null;

	/**
	 * Needed when the post has at least one question for the schema.
	 */
	public function is_needed(): bool {
		return array() !== $this->items();
	}

	/**
	 * The FAQPage node.
	 *
	 * @return array<string, mixed>
	 */
	public function generate(): array {
		$questions = array();
		foreach ( $this->items() as $item ) {
			$questions[] = array(
				'@type'          => 'Question',
				'name'           => $item['pytanie'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $item['odpowiedz'],
				),
			);
		}
		return array(
			'@type'      => 'FAQPage',
			'@id'        => (string) get_permalink( $this->post_id() ) . '#/schema/faq',
			'mainEntity' => $questions,
		);
	}

	/**
	 * ID of the post the graph is built for, 0 elsewhere.
	 */
	private function post_id(): int {
		$indexable = $this->context->indexable;
		return 'post' === $indexable->object_type ? (int) $indexable->object_id : 0;
	}

	/**
	 * Questions of the post.
	 *
	 * @return array<int, array{pytanie: string, odpowiedz: string}>
	 */
	private function items(): array {
		if ( null === $this->items ) {
			$id          = $this->post_id();
			$this->items = $id > 0 ? array_values( Faq_Collector::for_post( $id ) ) : array();
		}
		return $this->items;
	}
}
