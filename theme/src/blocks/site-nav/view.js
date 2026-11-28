/**
 * pw/site-nav front (#78, ADR 0008/0014). Without it the menu still works (native <details>);
 * this adds: Escape closes the innermost open <details> and focuses its <summary>; a click
 * outside, opening another group or moving focus out closes a group or the mobile panel; the
 * open mobile panel locks the page scroll. Opening is handled on `click` (Enter and Space on
 * a <summary> click it too), so <details open> in markup is left alone.
 */
const OPEN = '.sp-site-nav details[open]';
const TOP = '.sp-site-nav :is(.sp-nav__group, .sp-menu)[open]';

const lock = ( on ) => {
	document.body.style.overflow = on ? 'hidden' : '';
};

const close = ( details ) => {
	details.open = false;
	if ( details.classList.contains( 'sp-menu' ) ) {
		lock( false );
	}
};

document.addEventListener( 'click', ( { target } ) => {
	const details = target.closest?.( '.sp-site-nav summary' )?.parentElement;
	const opening = !! details && ! details.open;
	for ( const open of document.querySelectorAll( OPEN ) ) {
		if ( ! open.contains( opening ? details : target ) ) {
			close( open );
		}
	}
	if ( details?.classList.contains( 'sp-menu' ) ) {
		lock( opening );
	}
} );

document.addEventListener( 'keydown', ( event ) => {
	const details = event.key === 'Escape' && event.target.closest?.( OPEN );
	if ( details ) {
		event.preventDefault();
		close( details );
		details.querySelector( ':scope > summary' ).focus();
	}
} );

document.addEventListener( 'focusout', ( { target, relatedTarget } ) => {
	const details = relatedTarget && target.closest?.( TOP );
	if ( details && ! details.contains( relatedTarget ) ) {
		close( details );
	}
} );
