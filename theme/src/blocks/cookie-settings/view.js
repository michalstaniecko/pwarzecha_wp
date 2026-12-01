/**
 * pw/cookie-settings front (#108). CookieYes comes from GTM, so the server renders the button
 * hidden. Once the CMP is there (`window.revisitCkyConsent`, now or on its `cookieyes_banner_load`
 * event) the buttons appear and a click reopens the preferences. Without the CMP they stay hidden.
 *
 * CookieYes also handles clicks on `.cky-banner-element` itself; calling `revisitCkyConsent()`
 * a second time only reopens the already open preferences.
 */
const BUTTONS = '.wp-block-pw-cookie-settings[hidden]';

const reveal = () => {
	if ( typeof window.revisitCkyConsent !== 'function' ) {
		return;
	}
	for ( const button of document.querySelectorAll( BUTTONS ) ) {
		button.hidden = false;
		button.addEventListener( 'click', () => window.revisitCkyConsent() );
	}
};

reveal();
document.addEventListener( 'cookieyes_banner_load', reveal );
