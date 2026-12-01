<?php
/**
 * CookieYes integration of pw/cookie-settings (#76, #108, #5). Front markup:
 * src/blocks/cookie-settings/render.php, reveal: src/blocks/cookie-settings/view.js (the click is CookieYes' own).
 *
 * CookieYes is loaded by Google Tag Manager (not the cookie-law-info plugin, #108). Verified
 * against the CookieYes web-app script (cdn-cookieyes.com `client_data/<id>/banner.js`): it
 * defines `window.revisitCkyConsent()`, dispatches `cookieyes_banner_load` on `document` and
 * delegates clicks on `.cky-banner-element` (also elements added later) from `<body>` to the same
 * function, like plugin 3.5.10 did.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class on which a click reopens the CookieYes consent preferences.
 */
const PW_COOKIEYES_REVISIT_CLASS = 'cky-banner-element';
