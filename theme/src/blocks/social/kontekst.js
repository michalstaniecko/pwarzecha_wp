/**
 * „Kontekst” control of pw/social (#74). WordPress would generate it from block.json, but the
 * generated select shows the raw enum values (`sekcja`, `stopka`), so the theme turns the
 * generated control off (pw_social_without_generated_control()) and adds this one instead.
 */
import { InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';
import { createElement, Fragment } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

/**
 * Select options in block.json enum order.
 */
export const KONTEKST_OPTIONS = [
	{ value: 'sekcja', label: __( 'Sekcja strony', 'pw-theme' ) },
	{ value: 'stopka', label: __( 'Stopka', 'pw-theme' ) },
];

/**
 * `editor.BlockEdit` filter: the „Kontekst” select in the pw/social inspector.
 *
 * @param {import("react").ComponentType<Object>} BlockEdit Original edit component.
 * @return {import("react").ComponentType<Object>} Edit component.
 */
export const withKontekstControl = ( BlockEdit ) => ( props ) => {
	if ( props.name !== 'pw/social' ) {
		return createElement( BlockEdit, props );
	}
	const { attributes, setAttributes } = props;
	return createElement(
		Fragment,
		null,
		createElement( BlockEdit, { key: 'edit', ...props } ),
		createElement(
			InspectorControls,
			{ key: 'kontekst' },
			createElement(
				PanelBody,
				{ title: __( 'Ustawienia', 'pw-theme' ) },
				createElement( SelectControl, {
					label: __( 'Kontekst', 'pw-theme' ),
					value: attributes.kontekst,
					options: KONTEKST_OPTIONS,
					onChange: ( kontekst ) => setAttributes( { kontekst } ),
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} )
			)
		)
	);
};
