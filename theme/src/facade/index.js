/**
 * Script module `pw/facade` (#64, ADR 0008): swaps a facade for its iframe on click.
 *
 * Contract (shared by pw/video and the map in pw/locations, #72):
 * - container `[data-pw-facade="<kind>"]` with `data-pw-src` (https URL of the iframe),
 *   `data-pw-title` (iframe title) and optional `data-pw-allow` (iframe `allow`);
 * - a `<button type="button">` inside it triggers the swap (click, Enter, Space); a button or a
 *   container rendered `hidden` (useless without JS, e.g. the map in pw/locations, also without
 *   a preview) is shown by this module;
 * - the container's content becomes the iframe, the container gets `data-pw-facade-loaded`
 *   and focus moves to the iframe.
 *
 * Vanilla, no dependencies; nothing is requested from third parties before the click.
 */
for ( const element of document.querySelectorAll(
	'[data-pw-facade][hidden], [data-pw-facade] button[hidden]'
) ) {
	element.hidden = false;
}

document.addEventListener( 'click', ( event ) => {
	const button = event.target.closest?.( 'button' );
	const facade = button?.closest( '[data-pw-facade]' );
	if ( ! facade || facade.hasAttribute( 'data-pw-facade-loaded' ) ) {
		return;
	}
	const src = new URL( facade.dataset.pwSrc || '', window.location.href );
	if ( src.protocol !== 'https:' ) {
		return;
	}
	event.preventDefault();

	const iframe = document.createElement( 'iframe' );
	iframe.src = src.href;
	iframe.title = facade.dataset.pwTitle || '';
	if ( facade.dataset.pwAllow ) {
		iframe.allow = facade.dataset.pwAllow;
	}
	iframe.allowFullscreen = true;
	iframe.referrerPolicy = 'strict-origin-when-cross-origin';
	facade.replaceChildren( iframe );
	facade.setAttribute( 'data-pw-facade-loaded', '' );
	iframe.focus();
} );
