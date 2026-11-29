/**
 * Editor side of pw/topbar (#77). The block itself is registered by WordPress
 * (`supports.autoRegister`: server-rendered preview); this script only adds the
 * „Edytuj Dane strony” link and loads the styles.
 */
import { addFilter } from '@wordpress/hooks';
import { __ } from '@wordpress/i18n';

import { withDaneStronyLink } from '../../shared/dane-strony-link.js';
import './style.css';

addFilter(
	'editor.BlockEdit',
	'pw/topbar/dane-strony-link',
	withDaneStronyLink(
		'pw/topbar',
		__( 'Dane kontaktowe', 'pw-theme' ),
		__(
			'Telefon, e-mail i linijka „Pierwszy trening bezpłatny” pochodzą z Danych strony. Puste pole ukrywa pozycję.',
			'pw-theme'
		)
	)
);
