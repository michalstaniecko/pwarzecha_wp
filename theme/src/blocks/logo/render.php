<?php
/**
 * Server render of pw/logo (#77, DS bundle B:463–477, B:615–617): mascot (WebP with a PNG
 * fallback, 1× and 2×, `alt=""` – the name next to it is the link text), site name and
 * description, linked to the home page (also on the home page, without `aria-current`).
 *
 * The description „Samoobrona · Chorzów · Katowice” is split at the first „ · ”: the cities are
 * shown from 600 px only. `rozmiar`: `naglowek` (mark 48 px) or `stopka` (mark 64 px).
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

$pw_footer = 'stopka' === ( $attributes['rozmiar'] ?? '' );
$pw_height = $pw_footer ? 64 : 48;
$pw_width  = (int) round( 69 * $pw_height / 64 ); // Asset logo.png is 69 × 64 (logo@2x 138 × 128).
$pw_image  = static fn( string $file ): string => get_theme_file_uri( 'assets/images/' . $file );

$pw_name = (string) get_bloginfo( 'name' );
$pw_desc = trim( (string) get_bloginfo( 'description' ) );
$pw_tag  = explode( ' · ', $pw_desc, 2 );
$pw_tag  = '' === $pw_desc ? '' : sprintf(
	'<span class="sp-logo__tag">%s%s</span>',
	esc_html( $pw_tag[0] ),
	isset( $pw_tag[1] ) ? '<span class="sp-logo__cities"> · ' . esc_html( $pw_tag[1] ) . '</span>' : ''
);
?>
<a <?php echo get_block_wrapper_attributes( array( 'class' => $pw_footer ? 'sp-logo sp-logo--stopka' : 'sp-logo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes wrapper attributes. ?> href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><picture><source type="image/webp" srcset="<?php echo esc_attr( $pw_image( 'logo.webp' ) . ' 1x, ' . $pw_image( 'logo@2x.webp' ) . ' 2x' ); ?>"><img class="sp-logo__mark" src="<?php echo esc_url( $pw_image( 'logo.png' ) ); ?>" srcset="<?php echo esc_attr( $pw_image( 'logo.png' ) . ' 1x, ' . $pw_image( 'logo@2x.png' ) . ' 2x' ); ?>" alt="" width="<?php echo (int) $pw_width; ?>" height="<?php echo (int) $pw_height; ?>"></picture><span class="sp-logo__text"><span class="sp-logo__name"><?php echo esc_html( $pw_name ); ?></span><?php echo $pw_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></span></a>
