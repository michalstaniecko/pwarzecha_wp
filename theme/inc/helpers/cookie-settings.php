<?php
/**
 * CookieYes integration of pw/cookie-settings (#76, #5). Front markup:
 * src/blocks/cookie-settings/render.php.
 *
 * Verified against CookieYes 3.5.10 (`wpackagist-plugin/cookie-law-info ^3.5`): the front script
 * (`lite/frontend/js/script.js`, `_ckyWatchBannerElement()`) listens for clicks on
 * `.cky-banner-element` and calls `_revisitCkyConsent()`, the same as the public
 * `window.revisitCkyConsent()`. The plugin defines `CLI_VERSION` (there is no `CKY_APP_VERSION`).
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class on which a click reopens the CookieYes consent preferences.
 */
const PW_COOKIEYES_REVISIT_CLASS = 'cky-banner-element';

/**
 * Whether CookieYes is active (its main file defines `CLI_VERSION`). Filter `pw/cookieyes/active`
 * (tests, styleguide).
 */
function pw_cookieyes_active(): bool {
	return (bool) apply_filters( 'pw/cookieyes/active', defined( 'CLI_VERSION' ) );
}
