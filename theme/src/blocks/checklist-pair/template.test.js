import { describe, expect, it } from 'vitest';
import { TEMPLATE, TEMPLATE_LOCK } from './template.js';

describe( 'pw/checklist-pair template', () => {
	it( 'is a fixed `--no` then `--yes` column, each an H3 and a check list with a placeholder item', () => {
		expect( TEMPLATE ).toEqual( [
			[ 'core/heading', { level: 3, content: 'Czego unikamy' } ],
			[
				'core/list',
				{ className: 'is-style-check-no' },
				[
					[
						'core/list-item',
						{ placeholder: 'Czego unikamy na zajęciach…' },
					],
				],
			],
			[ 'core/heading', { level: 3, content: 'Co robimy' } ],
			[
				'core/list',
				{ className: 'is-style-check-yes' },
				[
					[
						'core/list-item',
						{ placeholder: 'Co robimy na zajęciach…' },
					],
				],
			],
		] );
	} );

	it( 'locks inserting and removing blocks', () => {
		expect( TEMPLATE_LOCK ).toBe( 'insert' );
	} );
} );
