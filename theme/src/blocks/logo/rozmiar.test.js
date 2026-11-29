import { describe, expect, it, vi } from 'vitest';
// The editor packages don't load in Node (JSON imports); the panel only needs placeholders.
vi.mock( '@wordpress/block-editor', () => ( {
	InspectorControls: () => null,
} ) );
vi.mock( '@wordpress/components', () => ( {
	PanelBody: () => null,
	SelectControl: () => null,
} ) );

import { ROZMIAR_OPTIONS, withRozmiarControl } from './rozmiar.js';

describe( 'pw/logo Rozmiar', () => {
	it( 'names both pw/logo sizes in Polish, in block.json enum order', () => {
		expect( ROZMIAR_OPTIONS ).toEqual( [
			{ value: 'naglowek', label: 'Nagłówek' },
			{ value: 'stopka', label: 'Stopka' },
		] );
	} );

	it( 'adds the select to pw/logo only', () => {
		const BlockEdit = () => null;
		expect(
			withRozmiarControl( BlockEdit )( { name: 'pw/social' } ).type
		).toBe( BlockEdit );
		const children = withRozmiarControl( BlockEdit )( {
			name: 'pw/logo',
			attributes: { rozmiar: 'stopka' },
		} ).props.children;
		const select = children[ 1 ].props.children.props.children;
		expect( select.props.value ).toBe( 'stopka' );
		expect( select.props.options ).toBe( ROZMIAR_OPTIONS );
	} );
} );
