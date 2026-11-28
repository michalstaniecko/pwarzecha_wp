import { describe, expect, it, vi } from 'vitest';
// The editor packages don't load in Node (JSON imports); the panel only needs placeholders.
vi.mock( '@wordpress/block-editor', () => ( {
	InspectorControls: () => null,
} ) );
vi.mock( '@wordpress/components', () => ( {
	ExternalLink: () => null,
	PanelBody: () => null,
} ) );

import { DANE_STRONY_URL, withDaneStronyLink } from './dane-strony-link.js';

const BlockEdit = () => null;

describe( 'withDaneStronyLink', () => {
	it( 'links to the Dane strony screen (#48) next to the editor screen', () => {
		expect( DANE_STRONY_URL ).toBe( 'admin.php?page=pw-dane-strony' );
	} );

	it( 'leaves other blocks untouched', () => {
		const element = withDaneStronyLink( BlockEdit )( {
			name: 'core/paragraph',
		} );
		expect( element.type ).toBe( BlockEdit );
	} );

	it( 'adds the inspector panel to pw/contact, after its edit', () => {
		const props = { name: 'pw/contact', isSelected: true };
		const children =
			withDaneStronyLink( BlockEdit )( props ).props.children;
		expect( children ).toHaveLength( 2 );
		expect( children[ 0 ].type ).toBe( BlockEdit );
		expect( children[ 0 ].props ).toEqual( props );
	} );
} );
