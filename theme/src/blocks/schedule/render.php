<?php
/**
 * Server render of pw/schedule (#71): Grafik per Lokalizacja (H3 = city, address, table, link to
 * the Strona oferty in the full variant). Lokalizacje without rows are skipped; none left → nothing.
 * No schema (the Grafik page is a plain `WebPage`).
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @var WP_Block             $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$pw_post_id = (int) ( $block->context['postId'] ?? get_the_ID() );
$pw_link    = 'jedna' !== ( $attributes['tryb'] ?? 'pelny' ) && false !== ( $attributes['pokazLinkOferty'] ?? true );
$pw_places  = array();
foreach ( pw_schedule_lokalizacje( $attributes, $pw_post_id ) as $pw_lokalizacja ) {
	$pw_table = pw_schedule_table( $pw_lokalizacja, pw_grafik( (int) ( $pw_lokalizacja['id'] ?? 0 ) ) );
	if ( '' !== $pw_table ) {
		$pw_places[] = array( $pw_lokalizacja, $pw_table );
	}
}
if ( array() === $pw_places ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'sp-schedule' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?>>
	<?php foreach ( $pw_places as list( $pw_lokalizacja, $pw_table ) ) : ?>
		<?php
		$pw_kotwica = (string) ( $pw_lokalizacja['kotwica'] ?? '' );
		$pw_miasto  = (string) ( $pw_lokalizacja['miasto'] ?? '' );
		$pw_adres   = pw_lokalizacja_adres( $pw_lokalizacja );
		$pw_oferta  = (string) ( $pw_lokalizacja['stronaOfertyUrl'] ?? '' );
		?>
		<div class="sp-schedule__place"<?php echo '' !== $pw_kotwica ? ' id="' . esc_attr( $pw_kotwica ) . '"' : ''; ?>>
			<div class="sp-schedule__head">
				<h3><?php echo esc_html( $pw_miasto ); ?></h3>
				<?php if ( '' !== $pw_adres ) : ?>
					<p class="sp-schedule__addr"><?php echo pw_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?><?php echo esc_html( $pw_adres ); ?></p>
				<?php endif; ?>
			</div>
			<?php echo $pw_table; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?>
			<?php if ( $pw_link && '' !== $pw_oferta && '' !== esc_url( $pw_oferta ) ) : ?>
				<?php
				$pw_more = pw_link(
					array(
						'text' => pw_schedule_link_tekst( $pw_lokalizacja ),
						'href' => $pw_oferta,
					)
				);
				?>
				<p class="sp-schedule__more"><?php echo $pw_more; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*(). ?></p>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</div>
