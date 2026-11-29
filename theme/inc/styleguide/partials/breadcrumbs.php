<?php
/**
 * Styleguide: Okruszki pw/breadcrumbs (#79) – page, post, long wrapping title; also at 375 px.
 * The trail comes from Yoast on real pages; here every row sets it through `pw/data/breadcrumbs`.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'breadcrumbs',
			'title'     => 'Okruszki',
			'note'      => 'Tokeny: neutral-100 (pasek), contrast / --sp-muted (tekst), meta (rozmiar), spacing-30/40, wide-size. Separator – szewron z CSS (mask), poza treścią. Wyjątki: jeden wariant (bez granatu); strona główna i brak Yoasta – nic.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				$home  = array(
					'url'  => home_url( '/' ),
					'text' => 'Strona główna',
				);
				$posts = array(
					'url'  => home_url( '/aktualnosci/' ),
					'text' => 'Aktualności',
				);
				$rows  = array(
					array( 'Strona', 'strona', array( $home, array( 'text' => 'Cennik' ) ) ),
					array( 'Wpis', 'wpis', array( $home, $posts, array( 'text' => 'Nowa grupa w Chorzowie' ) ) ),
					array( 'Długi tytuł (zawijany)', 'dlugi-tytul', array( $home, $posts, array( 'text' => 'Zapisy na nowy semestr zajęć ogólnorozwojowych dla dzieci w wieku przedszkolnym i szkolnym w Chorzowie i Katowicach' ) ) ),
				);
				foreach ( $rows as $row ) {
					pw_sg_with_data(
						'breadcrumbs',
						$row[2],
						static function () use ( $row ): void {
							pw_sg_row( $row[0], $row[1] );
							echo '<div class="sg-demo__full">' . do_blocks( '<!-- wp:pw/breadcrumbs /-->' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
							pw_sg_row_end();
						}
					);
				}
			},
		);
		return $groups;
	}
);
