import { describe, expect, it } from 'vitest';
import { findIconSvg } from './icon-svg.js';

const icons = [
	{ name: 'phone', svg: '<svg data-i="phone"></svg>' },
	{ name: 'gift', svg: '<svg data-i="gift"></svg>' },
];

describe( 'findIconSvg', () => {
	it( 'returns the SVG markup of the named manifest icon', () => {
		expect( findIconSvg( icons, 'gift' ) ).toBe(
			'<svg data-i="gift"></svg>'
		);
	} );

	it( 'is empty for an unknown or missing name', () => {
		expect( findIconSvg( icons, 'nope' ) ).toBe( '' );
		expect( findIconSvg( icons, '' ) ).toBe( '' );
		expect( findIconSvg( icons, undefined ) ).toBe( '' );
	} );
} );
