/**
 * Pure editor logic of pw/cta-bar (#63), mirroring render.php: which buttons the read-only
 * preview shows and how `umowCel` reads in the panel.
 */

/**
 * @param {{telefon?: string, email?: string}|undefined} kontakt    Dane strony (`window.pwCtaBar`).
 * @param {{umowPokaz?: boolean, umowTekst?: string}}    attributes Block attributes.
 * @return {Array<{variant: string, text: string}>} Buttons in render order.
 */
export function previewButtons( kontakt, { umowPokaz, umowTekst } ) {
	const buttons = [];
	if ( umowPokaz ) {
		buttons.push( { variant: 'primary', text: umowTekst ?? '' } );
	}
	if ( kontakt?.telefon ) {
		buttons.push( { variant: 'phone', text: kontakt.telefon } );
	}
	if ( kontakt?.email ) {
		buttons.push( { variant: 'email', text: kontakt.email } );
	}
	return buttons;
}

/**
 * @param {string|undefined} umowCel Attribute: `auto` (pw_contact_target()) or a URL.
 * @return {{auto: boolean, url: string}} Panel state.
 */
export function umowTarget( umowCel ) {
	const value = ( umowCel ?? '' ).trim();
	return value === '' || value === 'auto'
		? { auto: true, url: '' }
		: { auto: false, url: value };
}
