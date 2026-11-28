<?php
/**
 * Styleguide group: pw/price-teaser (#70) – with and without the sentence, one Karnet, on navy,
 * no Karnety (renders nothing).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'price-teaser',
			'title'     => 'Teaser ceny',
			'note'      => 'Tokeny: style tekstu h2 (też .sp-price), lead, body-strong; spacing 20/30/50/60, content-size, radius medium, border hairline, shadow card (w Sekcji light), kolory z kontekstu (--sp-card, --sp-line, --sp-heading, --sp-muted, --sp-link). Kwota = minimum floor( cena / okresMiesiace ) po Karnetach z ceną. Wyjątki: brak.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$karnet  = static fn( int $cena, int $okres ): array => array(
					'id'            => 0,
					'nazwa'         => 'Karnet',
					'cena'          => $cena,
					'okresMiesiace' => $okres,
					'okresEtykieta' => '',
					'obejmuje'      => array(),
					'polecany'      => false,
				);
				$wiele   = array( $karnet( 160, 1 ), $karnet( 1110, 10 ), $karnet( 400, 3 ) );
				$tekst   = 'Płatność miesięczna, za semestr albo za cały rok – pierwszy trening jest bezpłatny.';
				$block   = static function ( array $attrs ): void {
					// phpcs:ignore WordPress.Security.EscapeOutput -- block output.
					echo do_blocks(
						serialize_block(
							array(
								'blockName'    => 'pw/price-teaser',
								'attrs'        => $attrs,
								'innerBlocks'  => array(),
								'innerHTML'    => '',
								'innerContent' => array(),
							)
						)
					);
				};
				$rows    = array(
					array(
						'Z tekstem, wiele Karnetów (minimum 111 zł)',
						'z-tekstem',
						'',
						$wiele,
						array(
							'tekst'      => $tekst,
							'naglowekId' => 'pw-h-sg7001',
						),
					),
					array( 'Bez tekstu, jeden Karnet', 'bez-tekstu', '', array( $karnet( 150, 1 ) ), array( 'naglowekId' => 'pw-h-sg7002' ) ),
					array(
						'Na granacie',
						'navy',
						'navy',
						$wiele,
						array(
							'tekst'      => $tekst,
							'naglowekId' => 'pw-h-sg7003',
						),
					),
					array( 'Brak Karnetów z ceną (nic się nie renderuje)', 'brak-karnetow', '', array(), array( 'naglowekId' => 'pw-h-sg7004' ) ),
				);
				foreach ( $rows as $row ) {
					pw_sg_with_data(
						'karnety',
						$row[3],
						static function () use ( $row, $block ): void {
							pw_sg_row( $row[0], $row[1], $row[2] );
							$block( $row[4] );
							pw_sg_row_end();
						}
					);
				}
			},
		);
		return $groups;
	}
);
