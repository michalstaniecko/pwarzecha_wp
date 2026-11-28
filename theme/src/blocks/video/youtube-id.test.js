import { describe, expect, it } from 'vitest';
import { parseYoutubeId } from './youtube-id.js';

const ID = 'dQw4w9WgXcQ';

describe( 'parseYoutubeId', () => {
	it.each( [
		[ 'a bare ID', ID ],
		[ 'a youtu.be link', `https://youtu.be/${ ID }` ],
		[ 'a youtu.be link with a timestamp', `https://youtu.be/${ ID }?t=42` ],
		[ 'a watch?v= link', `https://www.youtube.com/watch?v=${ ID }` ],
		[
			'a watch link with v after other parameters',
			`https://www.youtube.com/watch?feature=share&v=${ ID }&t=1s`,
		],
		[ 'a mobile watch link', `https://m.youtube.com/watch?v=${ ID }` ],
		[ 'a shorts/ link', `https://www.youtube.com/shorts/${ ID }` ],
		[
			'a shorts link with ?feature',
			`https://youtube.com/shorts/${ ID }?feature=share`,
		],
		[ 'an embed link', `https://www.youtube-nocookie.com/embed/${ ID }` ],
		[ 'a link without the scheme', `youtu.be/${ ID }` ],
		[ 'a pasted value with spaces', `  ${ ID }  ` ],
	] )( 'reads the ID from %s', ( _, value ) => {
		expect( parseYoutubeId( value ) ).toBe( ID );
	} );

	it.each( [
		[ 'an empty value', '' ],
		[ 'a too short ID', 'abc' ],
		[ 'an ID with a forbidden character', 'dQw4w9WgX"Q' ],
		[ 'a link to another site', `https://vimeo.com/${ ID }` ],
		[ 'a channel link', 'https://www.youtube.com/@samoobrona' ],
		[
			'a watch link without v',
			'https://www.youtube.com/watch?list=PL123',
		],
	] )( 'returns an empty string for %s', ( _, value ) => {
		expect( parseYoutubeId( value ) ).toBe( '' );
	} );
} );
