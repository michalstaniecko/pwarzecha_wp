<?php
/**
 * Markup of pw/site-nav (#78, ADR 0014): the same pw_nav_tree() rendered as the desktop menu
 * (`sp-nav`) and the mobile panel (`sp-menu`). Classes 1:1 with tools/ds/fixtures/ds-bundle.css.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Desktop menu `nav.sp-nav`: links and groups (`<details>`, label in `<summary>`).
 *
 * @param array<int, array<string, mixed>> $tree pw_nav_tree().
 * @return string Escaped markup, '' for an empty tree.
 */
function pw_site_nav_desktop( array $tree ): string {
	if ( array() === $tree ) {
		return '';
	}
	$html = '';
	foreach ( $tree as $item ) {
		if ( array() === $item['children'] ) {
			$html .= '<li>' . pw_anchor( array( 'sp-nav__link' ), (string) $item['url'], pw_site_nav_current_attr( $item ) ) . esc_html( (string) $item['label'] ) . '</a></li>';
			continue;
		}
		$links = '';
		foreach ( $item['children'] as $child ) {
			$description = '' === $child['description'] ? '' : '<small>' . esc_html( (string) $child['description'] ) . '</small>';
			$links      .= '<li>' . pw_anchor( array(), (string) $child['url'], pw_site_nav_current_attr( $child ) )
				. '<span><b>' . esc_html( (string) $child['label'] ) . '</b>' . $description . '</span>' . pw_icon( 'arrow-right' ) . '</a></li>';
		}
		$html .= '<li>' . pw_site_nav_group( 'sp-nav__group', $item, 'sp-nav__sub', $links ) . '</li>';
	}
	return '<nav class="sp-nav" aria-label="' . esc_attr__( 'Menu główne', 'pw-theme' ) . '"><ul>' . $html . '</ul></nav>';
}

/**
 * Mobile menu: hamburger `details.sp-menu` with the full-height panel (links, groups, contact).
 *
 * @param array<int, array<string, mixed>> $tree    pw_nav_tree().
 * @param string                           $contact Contact block of the panel (pw_site_nav_contact()).
 * @return string Escaped markup, '' for an empty tree.
 */
function pw_site_nav_mobile( array $tree, string $contact ): string {
	if ( array() === $tree ) {
		return '';
	}
	$html = '';
	foreach ( $tree as $item ) {
		if ( array() === $item['children'] ) {
			$html .= '<li>' . pw_anchor( array( 'sp-menu__link' ), (string) $item['url'], pw_site_nav_current_attr( $item ) ) . esc_html( (string) $item['label'] ) . '</a></li>';
			continue;
		}
		$links = '';
		foreach ( $item['children'] as $child ) {
			$links .= '<li>' . pw_anchor( array(), (string) $child['url'], pw_site_nav_current_attr( $child ) ) . esc_html( (string) $child['label'] ) . '</a></li>';
		}
		$html .= '<li>' . pw_site_nav_group( 'sp-menu__group', $item, 'sp-menu__sub', $links ) . '</li>';
	}
	return '<details class="sp-menu"><summary aria-label="' . esc_attr__( 'Otwórz menu', 'pw-theme' ) . '">'
		. pw_icon( 'menu', array( 'class' => 'sp-menu__open' ) ) . pw_icon( 'x', array( 'class' => 'sp-menu__close' ) ) . '</summary>'
		. '<div class="sp-menu__panel"><nav aria-label="' . esc_attr__( 'Menu główne', 'pw-theme' ) . '"><ul>' . $html . '</ul></nav>' . $contact . '</div></details>';
}

/**
 * Contact block of the mobile panel: phone and e-mail buttons from Dane strony.
 *
 * @param string $phone Phone number (pw_kontakt() `telefon`).
 * @param string $email E-mail address (pw_kontakt() `email`).
 * @return string Escaped markup, '' when both are empty or invalid.
 */
function pw_site_nav_contact( string $phone, string $email ): string {
	$buttons = '';
	$number  = pw_phone_format( $phone );
	if ( '' !== $number ) {
		$buttons .= pw_button(
			array(
				'variant' => 'phone',
				'text'    => $number,
				'href'    => pw_tel_href( $phone ),
			)
		);
	}
	if ( '' !== pw_mailto_href( $email ) ) {
		$buttons .= pw_button(
			array(
				'variant' => 'email',
				'text'    => $email,
			)
		);
	}
	if ( '' === $buttons ) {
		return '';
	}
	return '<div class="sp-menu__contact"><p class="sp-menu__contact-title">' . esc_html__( 'Kontakt', 'pw-theme' ) . '</p>' . $buttons . '</div>';
}

/**
 * Phone button of the bar below 1240 px (`sp-header__call`): icon with an accessible name.
 *
 * @param string $phone Phone number (pw_kontakt() `telefon`).
 * @return string Escaped markup, '' for an empty or invalid number.
 */
function pw_site_nav_call( string $phone ): string {
	$number = pw_phone_format( $phone );
	if ( '' === $number ) {
		return '';
	}
	/* translators: %s: phone number. */
	$label = sprintf( __( 'Zadzwoń: %s', 'pw-theme' ), $number );
	return pw_anchor( array( 'sp-btn', 'sp-btn--phone', 'sp-header__call' ), pw_tel_href( $phone ) )
		. pw_icon( 'phone' ) . '<span class="sp-visually-hidden">' . esc_html( $label ) . '</span></a>';
}

/**
 * Group `<details>` with the label in `<summary>` (not a link, ADR 0014) and its links.
 *
 * @param string               $group_class Group class.
 * @param array<string, mixed> $item        Group item of pw_nav_tree().
 * @param string               $sub_class   List class.
 * @param string               $links       Escaped `<li>` markup.
 */
function pw_site_nav_group( string $group_class, array $item, string $sub_class, string $links ): string {
	$classes = array(
		$group_class,
		'is-current' => (bool) $item['current'],
	);
	return '<details class="' . esc_attr( pw_classes( $classes ) ) . '"><summary>'
		. esc_html( (string) $item['label'] ) . pw_icon( 'chevron-down' ) . '</summary>'
		. '<ul class="' . esc_attr( $sub_class ) . '">' . $links . '</ul></details>';
}

/**
 * `aria-current="page"` for the link to the current page (pw_anchor() attributes).
 *
 * @param array<string, mixed> $item Item of pw_nav_tree().
 * @return array<string, string|false>
 */
function pw_site_nav_current_attr( array $item ): array {
	return array( 'aria-current' => $item['current'] && array() === $item['children'] ? 'page' : false );
}

/**
 * Page of the „Kontakt” button: `kontaktStronaId` (chosen in the editor) wins; otherwise the
 * page at `kontaktSciezka` (e.g. `kontakt`), which the header part uses because a file cannot
 * hold a page ID (#85). pw_page_url() still links published pages only.
 *
 * @param int    $page_id Block attribute `kontaktStronaId`.
 * @param string $path    Block attribute `kontaktSciezka` (page path).
 * @return int Page ID or 0.
 */
function pw_site_nav_contact_id( int $page_id, string $path ): int {
	if ( $page_id > 0 || '' === trim( $path, '/ ' ) ) {
		return max( 0, $page_id );
	}
	$page = get_page_by_path( trim( $path, '/ ' ) );
	return $page instanceof WP_Post ? $page->ID : 0;
}
