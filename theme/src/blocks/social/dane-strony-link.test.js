import { describe, expect, it, vi } from 'vitest';
// The editor packages don't load in Node (JSON imports); the panel only needs placeholders.
vi.mock( '@wordpress/block-editor', () => ( {
	InspectorControls: () => null,
} ) );
vi.mock( '@wordpress/components', () => ( {
	ExternalLink: () => null,
	PanelBody: () => null,
} ) );

import { withSocialDaneStronyLink } from './dane-strony-link.js';

const BlockEdit = () => null;

describe( 'withSocialDaneStronyLink', () => {
	it( 'leaves other blocks untouched', () => {
		const element = withSocialDaneStronyLink( BlockEdit )( {
			name: 'pw/contact',
		} );
		expect( element.type ).toBe( BlockEdit );
	} );

	it( 'adds the panel with the Dane strony link to pw/social, after its edit', () => {
		const props = { name: 'pw/social', isSelected: true };
		const children =
			withSocialDaneStronyLink( BlockEdit )( props ).props.children;
		expect( children ).toHaveLength( 2 );
		expect( children[ 0 ].type ).toBe( BlockEdit );
		expect( children[ 0 ].props ).toEqual( props );
		const link = children[ 1 ].props.children.props.children[ 1 ];
		expect( link.props.href ).toBe( 'admin.php?page=pw-dane-strony' );
	} );
} );
