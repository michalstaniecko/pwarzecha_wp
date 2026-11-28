<?php
/**
 * Server render of pw/company-data (#75): company / data controller details from Dane strony,
 * never typed in. `<dl>` with labels, or `<address>` with one line per field when `etykiety` is
 * off. Empty fields are hidden; all empty → nothing.
 *
 * @package PW
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

$pw_pola = is_array( $attributes['pola'] ?? null ) ? $attributes['pola'] : array( 'nazwa', 'nip', 'adres', 'email', 'telefon' );
$pw_rows = pw_company_data_rows( pw_kontakt(), $pw_pola );
if ( array() === $pw_rows ) {
	return;
}

$pw_wrapper = get_block_wrapper_attributes( array( 'class' => 'sp-company' ) );

if ( false === ( $attributes['etykiety'] ?? true ) ) {
	$pw_lines = array_map( static fn( array $row ): string => '<span class="sp-company__line">' . $row['html'] . '</span>', $pw_rows );
	printf( '<address %s>%s</address>', $pw_wrapper, implode( '', $pw_lines ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- core escapes wrapper attributes, values escaped in pw_company_data_rows().
	return;
}

$pw_pairs = array_map( static fn( array $row ): string => '<dt>' . esc_html( $row['etykieta'] ) . '</dt><dd>' . $row['html'] . '</dd>', $pw_rows );
printf( '<dl %s>%s</dl>', $pw_wrapper, implode( '', $pw_pairs ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- core escapes wrapper attributes, values escaped in pw_company_data_rows().
