import { describe, expect, it } from 'vitest';
import { menuEditUrl } from './menu-edit-url.js';

describe( 'menuEditUrl', () => {
	it( 'opens the menu in the Site Editor', () => {
		expect( menuEditUrl( 12 ) ).toBe(
			'site-editor.php?p=%2Fwp_navigation%2F12&canvas=edit'
		);
	} );

	it( 'is empty without a menu', () => {
		expect( menuEditUrl( 0 ) ).toBe( '' );
		expect( menuEditUrl( undefined ) ).toBe( '' );
	} );
} );
