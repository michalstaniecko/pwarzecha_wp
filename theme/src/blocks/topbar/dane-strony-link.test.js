import { describe, expect, it, vi } from 'vitest';
// The editor packages don't load in Node (JSON imports); the panel only needs placeholders.
vi.mock( '@wordpress/block-editor', () => ( {
	InspectorControls: () => null,
} ) );
vi.mock( '@wordpress/components', () => ( {
	ExternalLink: () => null,
	PanelBody: () => null,
} ) );

import { withDaneStronyLink } from './dane-strony-link.js';

const BlockEdit = () => null;

describe( 'withDaneStronyLink (pw/topbar)', () => {
	it( 'leaves other blocks untouched', () => {
		const element = withDaneStronyLink( BlockEdit )( {
			name: 'pw/contact',
		} );
		expect( element.type ).toBe( BlockEdit );
	} );

	it( 'adds a panel linking to the Dane strony screen after the edit of pw/topbar', () => {
		const props = { name: 'pw/topbar', isSelected: true };
		const children =
			withDaneStronyLink( BlockEdit )( props ).props.children;
		expect( children ).toHaveLength( 2 );
		expect( children[ 0 ].type ).toBe( BlockEdit );
		expect( children[ 0 ].props ).toEqual( props );
		const link = children[ 1 ].props.children.props.children[ 1 ];
		expect( link.props.href ).toBe( 'admin.php?page=pw-dane-strony' );
	} );
} );
