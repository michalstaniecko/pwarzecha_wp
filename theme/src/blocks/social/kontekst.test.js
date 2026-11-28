import { describe, expect, it, vi } from 'vitest';
// The editor packages don't load in Node (JSON imports); the panel only needs placeholders.
vi.mock( '@wordpress/block-editor', () => ( {
	InspectorControls: () => null,
} ) );
vi.mock( '@wordpress/components', () => ( {
	PanelBody: () => null,
	SelectControl: () => null,
} ) );

import { KONTEKST_OPTIONS, withKontekstControl } from './kontekst.js';

describe( 'pw/social Kontekst', () => {
	it( 'names both pw/social contexts in Polish, in block.json enum order', () => {
		expect( KONTEKST_OPTIONS ).toEqual( [
			{ value: 'sekcja', label: 'Sekcja strony' },
			{ value: 'stopka', label: 'Stopka' },
		] );
	} );

	it( 'adds the select to pw/social only', () => {
		const BlockEdit = () => null;
		expect(
			withKontekstControl( BlockEdit )( { name: 'pw/contact' } ).type
		).toBe( BlockEdit );
		const children = withKontekstControl( BlockEdit )( {
			name: 'pw/social',
			attributes: { kontekst: 'stopka' },
		} ).props.children;
		const select = children[ 1 ].props.children.props.children;
		expect( select.props.value ).toBe( 'stopka' );
		expect( select.props.options ).toBe( KONTEKST_OPTIONS );
	} );
} );
