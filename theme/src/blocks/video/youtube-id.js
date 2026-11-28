/**
 * Film ID typed or pasted into `pw/video` (#64): a bare ID or a YouTube link.
 */
const ID = /^[A-Za-z0-9_-]{11}$/;
const HOSTS = /(^|\.)(youtube\.com|youtube-nocookie\.com|youtu\.be)$/;

/**
 * Reads the 11-character film ID from a bare ID or a `youtu.be/…`, `watch?v=…`, `shorts/…` or
 * `embed/…` link.
 *
 * @param {string} value Typed value.
 * @return {string} The ID, '' when there is none.
 */
export function parseYoutubeId( value ) {
	const text = String( value ?? '' ).trim();
	if ( ID.test( text ) ) {
		return text;
	}
	let url;
	try {
		url = new URL(
			/^https?:\/\//i.test( text ) ? text : `https://${ text }`
		);
	} catch {
		return '';
	}
	if ( ! HOSTS.test( url.hostname ) ) {
		return '';
	}
	const [ first = '', second = '' ] = url.pathname
		.split( '/' )
		.filter( Boolean );
	let candidate = '';
	if ( url.hostname.endsWith( 'youtu.be' ) ) {
		candidate = first;
	} else if ( first === 'watch' ) {
		candidate = url.searchParams.get( 'v' ) ?? '';
	} else if ( [ 'shorts', 'embed', 'live' ].includes( first ) ) {
		candidate = second;
	}
	return ID.test( candidate ) ? candidate : '';
}
