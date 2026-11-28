<?php
/**
 * Styleguide group „Film (pw/video)” (#64): YouTube facade in a Section and in `sp-prose`,
 * without a thumbnail, focused, on navy.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'pw/styleguide/groups',
	static function ( array $groups ): array {
		$groups[] = array(
			'slug'      => 'video',
			'title'     => 'Film (pw/video)',
			'note'      => 'Fasada YouTube (ADR 0008): miniatura z Biblioteki mediów, iframe youtube-nocookie.com dopiero po kliknięciu (moduł pw/facade). Tokeny: ratio-wide, radius-medium, primary-dark, overlay, overlay-soft, accent, shadow-raised, border-focus, sp-muted. Wyjątki: koło play 76 px i ikona 32 px jak w DS.',
			'order'     => 100,
			'viewports' => array( 375 ),
			'render'    => static function (): void {
				// Full row width (`sg-demo` is a flex row); the block itself takes its container's width.
				$film = static function ( array $attrs ): string {
					return '<div class="sg-demo__full">'
						. do_blocks( '<!-- wp:pw/video ' . wp_json_encode( $attrs + array( 'youtubeId' => 'dQw4w9WgXcQ' ) ) . ' /-->' )
						. '</div>';
				};
				$full = array(
					'tytul'       => 'Jak wygląda pierwszy trening',
					'meta'        => '2:30',
					'miniaturaId' => pw_sg_fixture_image( 'wide' ),
				);

				pw_sg_row( 'W Sekcji (szerokość wide)', 'sekcja' );
				echo '<div class="sp-container sg-demo__full">' . $film( $full ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				pw_sg_row( 'W sp-prose (szerokość treści)', 'prose' );
				echo do_blocks( // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
					'<!-- wp:group {"className":"sp-prose"} --><div class="wp-block-group sp-prose">'
					. '<!-- wp:paragraph --><p>Akapit przed filmem w treści Aktualności.</p><!-- /wp:paragraph -->'
					. '<!-- wp:pw/video ' . wp_json_encode( $full + array( 'youtubeId' => 'dQw4w9WgXcQ' ) ) . ' /-->'
					. '<!-- wp:paragraph --><p>Akapit po filmie.</p><!-- /wp:paragraph -->'
					. '</div><!-- /wp:group -->'
				);
				pw_sg_row_end();

				pw_sg_row( 'Bez miniatury, bez meta', 'bez-miniatury' );
				echo $film( array( 'tytul' => 'Samoobrona dla dzieci – zajęcia pokazowe' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				pw_sg_row( 'Bez tytułu i miniatury', 'bez-tytulu' );
				echo $film( array() ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				pw_sg_row( 'Focus na przycisku', 'focus' );
				echo $film( $full + array( 'className' => 'is-focus' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();

				pw_sg_row( 'Długi tytuł', 'dlugi' );
				echo $film( // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
					array(
						'tytul' => 'Bardzo długi tytuł filmu o treningu samoobrony dla kobiet w Chorzowie i Katowicach',
						'meta'  => '12:45',
					) + $full
				);
				pw_sg_row_end();

				pw_sg_row( 'Na granacie, focus', 'navy', 'navy' );
				echo $film( $full + array( 'className' => 'is-focus' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- block output.
				pw_sg_row_end();
			},
		);
		return $groups;
	}
);
