/**
 * pw/cookie-settings front (#108, ADR 0008 „Zmiany”). CookieYes comes from GTM, so the server
 * renders the button hidden. Once the CMP is there (`window.revisitCkyConsent`, now or on its
 * `cookieyes_banner_load` event) the buttons appear. Without the CMP they stay hidden: no dead
 * button.
 *
 * Clicks are not handled here: CookieYes reopens the preferences itself on a click on
 * `.cky-banner-element` (delegated from `<body>`).
 */
const BUTTONS = '.wp-block-pw-cookie-settings[hidden]';

const reveal = () => {
	if ( typeof window.revisitCkyConsent !== 'function' ) {
		return;
	}
	for ( const button of document.querySelectorAll( BUTTONS ) ) {
		button.hidden = false;
	}
};

reveal();
document.addEventListener( 'cookieyes_banner_load', reveal );
