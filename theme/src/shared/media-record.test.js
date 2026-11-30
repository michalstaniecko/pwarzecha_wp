import { describe, expect, it, vi } from 'vitest';
import { mediaRecord } from './media-record.js';

const fakeSelect = ( record ) => {
	const getEntityRecord = vi.fn( () => record );
	const select = vi.fn( () => ( { getEntityRecord } ) );
	return { select, getEntityRecord };
};

describe( 'mediaRecord', () => {
	it( 'reads the attachment entity from the core store by ID', () => {
		const record = { id: 5, source_url: 'https://example.test/a.jpg' };
		const { select, getEntityRecord } = fakeSelect( record );

		expect( mediaRecord( select, 5 ) ).toBe( record );
		expect( select ).toHaveBeenCalledWith( 'core' );
		expect( getEntityRecord ).toHaveBeenCalledWith(
			'postType',
			'attachment',
			5,
			undefined
		);
	} );

	it( 'passes the query through (e.g. `context: view`)', () => {
		const { select, getEntityRecord } = fakeSelect( { id: 9 } );

		mediaRecord( select, 9, { context: 'view' } );

		expect( getEntityRecord ).toHaveBeenCalledWith(
			'postType',
			'attachment',
			9,
			{ context: 'view' }
		);
	} );

	it( 'returns null while the record is not resolved yet', () => {
		const { select } = fakeSelect( undefined );

		expect( mediaRecord( select, 5 ) ).toBeNull();
	} );

	it.each( [ 0, -1, undefined, null, NaN, 1.5 ] )(
		'returns null without selecting for an empty ID (%s)',
		( id ) => {
			const { select } = fakeSelect( { id: 1 } );

			expect( mediaRecord( select, id ) ).toBeNull();
			expect( select ).not.toHaveBeenCalled();
		}
	);
} );
