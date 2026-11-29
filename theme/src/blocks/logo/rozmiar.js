/**
 * „Rozmiar” control of pw/logo (#77). WordPress would generate it from block.json, but the
 * generated select shows the raw enum values (`naglowek`, `stopka`), so the theme turns the
 * generated control off (pw_logo_without_generated_control()) and adds this one instead.
 */
import { InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';
import { createElement, Fragment } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

/**
 * Select options in block.json enum order.
 */
export const ROZMIAR_OPTIONS = [
	{ value: 'naglowek', label: __( 'Nagłówek', 'pw-theme' ) },
	{ value: 'stopka', label: __( 'Stopka', 'pw-theme' ) },
];

/**
 * `editor.BlockEdit` filter: the „Rozmiar” select in the pw/logo inspector.
 *
 * @param {import("react").ComponentType<Object>} BlockEdit Original edit component.
 * @return {import("react").ComponentType<Object>} Edit component.
 */
export const withRozmiarControl = ( BlockEdit ) => ( props ) => {
	if ( props.name !== 'pw/logo' ) {
		return createElement( BlockEdit, props );
	}
	const { attributes, setAttributes } = props;
	return createElement(
		Fragment,
		null,
		createElement( BlockEdit, { key: 'edit', ...props } ),
		createElement(
			InspectorControls,
			{ key: 'rozmiar' },
			createElement(
				PanelBody,
				{ title: __( 'Ustawienia', 'pw-theme' ) },
				createElement( SelectControl, {
					label: __( 'Rozmiar', 'pw-theme' ),
					value: attributes.rozmiar,
					options: ROZMIAR_OPTIONS,
					onChange: ( rozmiar ) => setAttributes( { rozmiar } ),
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} )
			)
		)
	);
};
