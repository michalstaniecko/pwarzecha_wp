<?php
/**
 * Markup of pw/menu-list (#80, ADR 0014): a pw_nav_tree() as footer link lists.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * One menu link; `aria-current="page"` on the link to the current page (not on a group label).
 *
 * @param array<string, mixed> $item pw_nav_tree() item.
 * @return string Escaped `<a>`.
 */
function pw_menu_list_link( array $item ): string {
	return sprintf(
		'<a href="%s"%s>%s</a>',
		esc_url( (string) $item['url'] ),
		$item['current'] && array() === $item['children'] ? ' aria-current="page"' : '',
		esc_html( (string) $item['label'] )
	);
}

/**
 * `ul.sp-footer__links` of the given links.
 *
 * @param array<int, array<string, mixed>> $items pw_nav_tree() items without children.
 * @return string Escaped markup.
 */
function pw_menu_list_links( array $items ): string {
	$html = '';
	foreach ( $items as $item ) {
		$html .= '<li>' . pw_menu_list_link( $item ) . '</li>';
	}
	return '<ul class="sp-footer__links">' . $html . '</ul>';
}

/**
 * Body of the column in menu order: consecutive links form one list; a group becomes a subtitle
 * (`h3.sp-footer__subtitle`, a link when the group has a URL) followed by its links.
 *
 * @param array<int, array<string, mixed>> $tree pw_nav_tree().
 * @return string Escaped markup, '' for an empty tree.
 */
function pw_menu_list_body( array $tree ): string {
	$html = '';
	$run  = array();
	foreach ( $tree as $item ) {
		if ( array() === $item['children'] ) {
			$run[] = $item;
			continue;
		}
		if ( array() !== $run ) {
			$html .= pw_menu_list_links( $run );
			$run   = array();
		}
		$html .= '<h3 class="sp-footer__subtitle">' . ( '' !== $item['url'] ? pw_menu_list_link( $item ) : esc_html( (string) $item['label'] ) ) . '</h3>'
			. pw_menu_list_links( $item['children'] );
	}
	return array() !== $run ? $html . pw_menu_list_links( $run ) : $html;
}
