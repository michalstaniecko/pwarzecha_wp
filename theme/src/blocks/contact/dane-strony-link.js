/**
 * „Edytuj Dane strony” in the pw/contact inspector (#62): the block shows only site data, so the
 * editor is pointed at the screen where it is changed (#48) instead of a text field.
 */
import { InspectorControls } from '@wordpress/block-editor';
import { ExternalLink, PanelBody } from '@wordpress/components';
import { createElement, Fragment } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

/**
 * Dane strony screen, relative to wp-admin (post and site editor live there).
 */
export const DANE_STRONY_URL = 'admin.php?page=pw-dane-strony';

/**
 * `editor.BlockEdit` filter: the block's edit plus a panel with the link, for pw/contact only.
 *
 * @param {import("react").ComponentType<Object>} BlockEdit Original edit component.
 * @return {import("react").ComponentType<Object>} Edit component.
 */
export const withDaneStronyLink = ( BlockEdit ) => ( props ) => {
	if ( props.name !== 'pw/contact' ) {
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
						'Telefon, godziny, e-mail i Messenger pochodzą z Danych strony – zmiana tam zmienia wszystkie bloki Kontakt.',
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
