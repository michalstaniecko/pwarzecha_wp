<?php
/**
 * Block pw/company-data (#75): rows of company / data controller details from Dane strony (#48).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Rows of pw/company-data in the order of `pola`: empty fields and unknown or repeated keys are
 * skipped. `nazwa` → nazwaFirmy, `nip` → nip (pw_nip_format()), `adres` → adresRejestrowy (lines
 * kept), `email` → mailto: link, `telefon` → tel: link that never wraps.
 *
 * @param array<string, string> $kontakt Dane strony (pw_kontakt()).
 * @param array<mixed>          $pola    Field keys in display order.
 * @return list<array{pole: string, etykieta: string, html: string}> Label and escaped value markup.
 */
function pw_company_data_rows( array $kontakt, array $pola ): array {
	$rows = array();
	foreach ( array_unique( array_filter( $pola, 'is_string' ) ) as $pole ) {
		$html = pw_company_data_value( $pole, $kontakt );
		if ( null === $html ) {
			continue;
		}
		$rows[] = array(
			'pole'     => $pole,
			'etykieta' => pw_company_data_label( $pole ),
			'html'     => $html,
		);
	}
	return $rows;
}

/**
 * Label of a field, with the colon („NIP:”).
 *
 * @param string $pole Field key.
 */
function pw_company_data_label( string $pole ): string {
	$labels = array(
		'nazwa'   => __( 'Nazwa:', 'pw-theme' ),
		'nip'     => __( 'NIP:', 'pw-theme' ),
		'adres'   => __( 'Adres:', 'pw-theme' ),
		'email'   => __( 'E-mail:', 'pw-theme' ),
		'telefon' => __( 'Telefon:', 'pw-theme' ),
	);
	return $labels[ $pole ] ?? '';
}

/**
 * Escaped value markup of a field, null when the field is unknown or empty.
 *
 * @param string                $pole    Field key.
 * @param array<string, string> $kontakt Dane strony.
 */
function pw_company_data_value( string $pole, array $kontakt ): ?string {
	switch ( $pole ) {
		case 'nazwa':
			$value = trim( $kontakt['nazwaFirmy'] ?? '' );
			return '' === $value ? null : esc_html( $value );
		case 'nip':
			$value = pw_nip_format( $kontakt['nip'] ?? '' );
			return '' === $value ? null : esc_html( $value );
		case 'adres':
			$split = preg_split( '/\R/', $kontakt['adresRejestrowy'] ?? '' );
			$lines = array_filter( array_map( 'trim', false === $split ? array() : $split ), static fn( string $line ): bool => '' !== $line );
			return array() === $lines ? null : implode( '<br>', array_map( 'esc_html', $lines ) );
		case 'email':
			$href = pw_mailto_href( $kontakt['email'] ?? '' );
			return '' === $href ? null : sprintf( '<a href="%s">%s</a>', esc_url( $href, array( 'mailto' ) ), esc_html( substr( $href, 7 ) ) );
		case 'telefon':
			$value = trim( $kontakt['telefon'] ?? '' );
			$href  = pw_tel_href( $value );
			return '' === $href ? null : sprintf( '<a class="sp-nowrap" href="%s">%s</a>', esc_url( $href, array( 'tel' ) ), esc_html( $value ) );
	}
	return null;
}
