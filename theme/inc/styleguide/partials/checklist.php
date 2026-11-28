<?php
/**
 * Styleguide group „Lista ✓/✗” (#59): pw/checklist-pair and single core/list check lists.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$list    = static function ( string $variant, array $items ): string {
			$class = 'is-style-check-' . $variant;
			$html  = '<!-- wp:list {"className":"' . $class . '"} --><ul class="wp-block-list ' . $class . '">';
			foreach ( $items as $item ) {
				$html .= '<!-- wp:list-item --><li>' . $item . '</li><!-- /wp:list-item -->';
			}
			return $html . '</ul><!-- /wp:list -->';
		};
		$heading = static fn( string $text ): string => '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . $text . '</h3><!-- /wp:heading -->';

		$no   = array(
			'Krzyku i zawstydzania przy grupie',
			'Ćwiczeń „na siłę”, gdy dziecko nie jest gotowe',
			'Porównywania dzieci między sobą',
			'Sparingów bez przygotowania technicznego',
			'Kar za błędy – błąd to część nauki',
		);
		$yes  = array(
			'Uczymy przez zabawę i krótkie zadania',
			'Pracujemy w parach dobranych <strong>wiekiem i wagą</strong>',
			'Chwalimy postęp, nie tylko wynik',
			'Każde ćwiczenie zaczynamy od techniki',
			'Rozmawiamy z rodzicami po zajęciach',
		);
		$pair = static fn( array $no_items, array $yes_items ): string => '<!-- wp:pw/checklist-pair -->'
			. $heading( 'Czego unikamy' ) . $list( 'no', $no_items )
			. $heading( 'Co robimy' ) . $list( 'yes', $yes_items )
			. '<!-- /wp:pw/checklist-pair -->';

		$groups[] = array(
			'slug'      => 'checklist',
			'title'     => 'Lista ✓/✗',
			'note'      => 'pw/checklist-pair: kolumny sp-checklist-col (karta --sp-card, linia --sp-line, na jasnej sekcji shadow.card), od 720 px dwie, na telefonie --no pierwsza; pusta lista → kolumna ukryta. Style core/list check-yes / check-no (także w treści wpisu): znacznik __mark w success / danger, ikona aria-hidden. Wyjątek: element listy nie jest flexem (znacznik w paddingu), żeby tekst z pogrubieniem i linkami płynął.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function () use ( $pair, $list, $no, $yes ): void {
				pw_sg_row( 'Para 5 + 5', 'para' );
				echo do_blocks( $pair( $no, $yes ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				pw_sg_row( 'Para na jasnej sekcji', 'para-light' );
				echo do_blocks( '<!-- wp:group {"className":"sp-section sp-section--light","backgroundColor":"neutral-100"} --><div class="wp-block-group sp-section sp-section--light has-neutral-100-background-color has-background">' . $pair( $no, $yes ) . '</div><!-- /wp:group -->' ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				pw_sg_row( 'Para z pustą kolumną (✗ ukryta)', 'pusta-kolumna' );
				echo do_blocks( $pair( array(), $yes ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				pw_sg_row( 'Na granacie', 'navy', 'navy' );
				echo do_blocks( $pair( $no, $yes ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				pw_sg_row( 'Pojedyncze listy w sp-prose (✓ i ✗)', 'prose' );
				echo do_blocks( // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
					'<!-- wp:group {"className":"sp-prose"} --><div class="wp-block-group sp-prose">'
					. '<!-- wp:paragraph --><p>Na pierwszych zajęciach dziecko:</p><!-- /wp:paragraph -->'
					. $list( 'yes', array_slice( $yes, 0, 3 ) )
					. '<!-- wp:paragraph --><p>Czego nie robimy nigdy:</p><!-- /wp:paragraph -->'
					. $list( 'no', array_slice( $no, 0, 3 ) )
					. '</div><!-- /wp:group -->'
				);
				pw_sg_row_end();
			},
		);
		return $groups;
	}
);
