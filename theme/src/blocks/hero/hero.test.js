import { describe, expect, it } from 'vitest';
import { countHeroes, isAutoTarget } from './hero.js';

const block = ( name, innerBlocks = [] ) => ( { name, innerBlocks } );

describe( 'countHeroes', () => {
	it( 'counts pw/hero blocks also nested in other blocks', () => {
		expect(
			countHeroes( [
				block( 'pw/hero' ),
				block( 'core/group', [
					block( 'core/paragraph' ),
					block( 'pw/hero' ),
				] ),
			] )
		).toBe( 2 );
	} );

	it( 'is 0 for an empty page or missing children', () => {
		expect( countHeroes( [] ) ).toBe( 0 );
		expect( countHeroes( [ { name: 'core/paragraph' } ] ) ).toBe( 0 );
		expect( countHeroes( undefined ) ).toBe( 0 );
	} );
} );

describe( 'isAutoTarget', () => {
	it( '`auto` and an empty value mean the automatic contact target', () => {
		expect( isAutoTarget( 'auto' ) ).toBe( true );
		expect( isAutoTarget( '' ) ).toBe( true );
		expect( isAutoTarget( '  ' ) ).toBe( true );
		expect( isAutoTarget( undefined ) ).toBe( true );
	} );

	it( 'a typed URL is the own target', () => {
		expect( isAutoTarget( '/zapisy/' ) ).toBe( false );
	} );
} );
