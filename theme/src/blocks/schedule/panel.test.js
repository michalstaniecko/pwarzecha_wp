import { describe, expect, it } from 'vitest';
import { grafikEditUrl } from './panel.js';

describe( 'grafikEditUrl', () => {
	it( 'opens the chosen Lokalizacja in the one-Lokalizacja mode', () => {
		expect( grafikEditUrl( 'jedna', 7 ) ).toBe(
			'post.php?post=7&action=edit'
		);
	} );

	it( 'opens the Lokalizacje list otherwise', () => {
		expect( grafikEditUrl( 'pelny', 7 ) ).toBe(
			'edit.php?post_type=lokalizacja'
		);
		expect( grafikEditUrl( 'jedna' ) ).toBe(
			'edit.php?post_type=lokalizacja'
		);
	} );
} );
