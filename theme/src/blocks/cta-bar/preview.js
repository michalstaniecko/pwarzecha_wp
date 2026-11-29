/**
 * Pure editor logic of pw/cta-bar (#63), mirroring render.php: which buttons the read-only
 * preview shows (`umowCel` in the panel: shared/cta-target.js).
 */

/**
 * @param {{telefon?: string, email?: string}|undefined} kontakt    Dane strony (`window.pwDaneStrony`).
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
