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
const filter = withDaneStronyLink( 'pw/contact', 'Dane kontaktowe', 'Pomoc' );

describe( 'withDaneStronyLink', () => {
	it( 'links to the Dane strony screen (#48) next to the editor screen', () => {
		expect( DANE_STRONY_URL ).toBe( 'admin.php?page=pw-dane-strony' );
	} );

	it( 'leaves other blocks untouched', () => {
		const element = filter( BlockEdit )( { name: 'pw/social' } );
		expect( element.type ).toBe( BlockEdit );
	} );

	it( 'adds the panel with the hint and the link after the edit of its block', () => {
		const props = { name: 'pw/contact', isSelected: true };
		const children = filter( BlockEdit )( props ).props.children;
		expect( children ).toHaveLength( 2 );
		expect( children[ 0 ].type ).toBe( BlockEdit );
		expect( children[ 0 ].props ).toEqual( props );
		const panel = children[ 1 ].props.children;
		expect( panel.props.title ).toBe( 'Dane kontaktowe' );
		const [ hint, link ] = panel.props.children;
		expect( hint.props.children ).toBe( 'Pomoc' );
		expect( link.props.href ).toBe( 'admin.php?page=pw-dane-strony' );
	} );
} );
