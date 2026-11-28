/**
 * „Edytuj Dane strony” in the pw/social inspector (#74): the profile addresses are site data
 * (#48), so the editor is pointed at the screen where they are changed.
 */
import { InspectorControls } from '@wordpress/block-editor';
import { ExternalLink, PanelBody } from '@wordpress/components';
import { createElement, Fragment } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

import { DANE_STRONY_URL } from '../contact/dane-strony-link.js';

/**
 * `editor.BlockEdit` filter: the block's edit plus a panel with the link, for pw/social only.
 *
 * @param {import("react").ComponentType<Object>} BlockEdit Original edit component.
 * @return {import("react").ComponentType<Object>} Edit component.
 */
export const withSocialDaneStronyLink = ( BlockEdit ) => ( props ) => {
	if ( props.name !== 'pw/social' ) {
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
				{ title: __( 'Profile społecznościowe', 'pw-theme' ) },
				createElement(
					'p',
					null,
					__(
						'Adresy Facebooka, Instagrama, YouTube i TikToka pochodzą z Danych strony. Puste serwisy się nie pokazują.',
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
