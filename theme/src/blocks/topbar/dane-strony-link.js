/**
 * „Edytuj Dane strony” in the pw/topbar inspector (#77): the bar shows only site data, so the
 * editor is pointed at the screen where it is changed (#48).
 */
import { InspectorControls } from '@wordpress/block-editor';
import { ExternalLink, PanelBody } from '@wordpress/components';
import { createElement, Fragment } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

import { DANE_STRONY_URL } from '../contact/dane-strony-link.js';

/**
 * `editor.BlockEdit` filter: the block's edit plus a panel with the link, for pw/topbar only.
 *
 * @param {import("react").ComponentType<Object>} BlockEdit Original edit component.
 * @return {import("react").ComponentType<Object>} Edit component.
 */
export const withDaneStronyLink = ( BlockEdit ) => ( props ) => {
	if ( props.name !== 'pw/topbar' ) {
		return createElement( BlockEdit, props );
	}
	return createElement(
		Fragment,
		null,
		createElement( BlockEdit, { key: 'edit', ...props } ),
		createElement(
			InspectorControls,
			{ key: 'dane-strony' },
			createElement(
				PanelBody,
				{ title: __( 'Dane kontaktowe', 'pw-theme' ) },
				createElement(
					'p',
					null,
					__(
						'Telefon, e-mail i linijka „Pierwszy trening bezpłatny” pochodzą z Danych strony. Puste pole ukrywa pozycję.',
						'pw-theme'
					)
				),
				createElement(
					ExternalLink,
					{ href: DANE_STRONY_URL },
					__( 'Edytuj Dane strony', 'pw-theme' )
				)
			)
		)
	);
};
