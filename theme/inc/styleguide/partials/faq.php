<?php
/**
 * Styleguide group „FAQ” (#67): pw/faq with pw/faq-item – first question open, all closed,
 * an answer with a list, on light and on navy; an empty question is not rendered.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'faq',
			'title'     => 'FAQ',
			'note'      => 'Natywne <details>/<summary>, zero JS. Pytanie H3 (typografia h-4, font-size large) w <summary>, chevron w kółku (radius.full, --sp-icon-bg; otwarte: accent/primary, obrót 180°), separatory border.hairline --sp-line, szerokość content-size, odpowiedź do 64ch. Focus: border.focus --sp-focus (:focus-visible). Pytanie bez treści albo bez odpowiedzi – pominięte (także w FAQPage).',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				/**
				 * Serialized pw/faq-item.
				 *
				 * @param string $pytanie Question.
				 * @param string $answer  Serialized answer blocks.
				 */
				$item = static function ( string $pytanie, string $answer ): string {
					return '<!-- wp:pw/faq-item ' . serialize_block_attributes( array( 'pytanie' => $pytanie ) ) . ' -->' . $answer . '<!-- /wp:pw/faq-item -->';
				};
				$p    = static fn( string $text ): string => '<!-- wp:paragraph --><p>' . $text . '</p><!-- /wp:paragraph -->';

				/**
				 * Prints a pw/faq block through do_blocks().
				 *
				 * @param string[]             $items Serialized questions.
				 * @param array<string, mixed> $attrs pw/faq attributes.
				 */
				$faq = static function ( array $items, array $attrs = array() ): void {
					$json = array() === $attrs ? '' : serialize_block_attributes( $attrs ) . ' ';
					echo '<div class="sg-demo__full">' . do_blocks( '<!-- wp:pw/faq ' . $json . '-->' . implode( '', $items ) . '<!-- /wp:pw/faq -->' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				};

				$items = array(
					$item( 'Moje dziecko ma 4 lata – czy może spróbować?', $p( 'Tak. Pierwsze zajęcia są próbne i bezpłatne; trener dobierze ćwiczenia do wieku i zobaczy, czy dziecko czuje się w grupie dobrze.' ) ),
					$item(
						'Co zabrać na pierwszy trening?',
						$p( 'Wystarczy:' ) . '<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>wygodny strój sportowy,</li><!-- /wp:list-item --><!-- wp:list-item --><li>butelka wody,</li><!-- /wp:list-item --><!-- wp:list-item --><li>skarpetki antypoślizgowe albo bose stopy.</li><!-- /wp:list-item --></ul><!-- /wp:list -->'
					),
					$item( 'Czy dziecko nie będzie agresywne po zajęciach?', $p( 'Nie. Uczymy, kiedy siły używać nie wolno – samoobrona to przede wszystkim unikanie konfliktu i spokój.' ) ),
				);

				pw_sg_row( 'Pierwsze pytanie otwarte (domyślnie)', 'pierwsze-otwarte' );
				$faq( $items );
				pw_sg_row_end();

				pw_sg_row( 'Wszystkie zwinięte (pierwszeOtwarte: false)', 'zwiniete' );
				$faq( $items, array( 'pierwszeOtwarte' => false ) );
				pw_sg_row_end();

				pw_sg_row( 'Odpowiedź z listą, otwarta; puste pytanie pominięte', 'lista' );
				$faq( array( $item( '', $p( 'Odpowiedź bez pytania – nie wyświetla się.' ) ), $items[1], $items[2] ) );
				pw_sg_row_end();

				pw_sg_row( 'Na jasnej Sekcji (sp-section--light)', 'light' );
				// Stand-in for pw/section light (#55): only the context class and its background.
				echo '<div class="sg-demo__full sp-section sp-section--light" style="padding: var(--wp--preset--spacing--40); background: var(--wp--preset--color--neutral-100);">';
				$faq( $items );
				echo '</div>';
				pw_sg_row_end();

				pw_sg_row( 'Na granacie', 'navy', 'navy' );
				$faq( $items );
				pw_sg_row_end();
			},
		);
		return $groups;
	}
);
