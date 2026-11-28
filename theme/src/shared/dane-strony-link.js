/**
 * „Edytuj Dane strony” in the inspector of blocks that show only site data (#48): pw/contact
 * (#62), pw/social (#74), pw/topbar (#77). The editor is pointed at the screen where the data
 * is changed instead of getting a text field.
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
 * `editor.BlockEdit` filter for one block: its edit plus a panel with a hint and the link.
 *
 * @param {string} blockName Block that gets the panel, e.g. `pw/contact`.
 * @param {string} title     Panel title.
 * @param {string} help      Which fields come from Dane strony.
 * @return {(BlockEdit: import("react").ComponentType<Object>) => import("react").ComponentType<Object>} Filter.
 */
export const withDaneStronyLink =
	( blockName, title, help ) => ( BlockEdit ) => ( props ) => {
		if ( props.name !== blockName ) {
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
					{ title },
					createElement( 'p', null, help ),
					createElement(
						ExternalLink,
						{ href: DANE_STRONY_URL },
						__( 'Edytuj Dane strony', 'pw-theme' )
					)
				)
			)
		);
	};
