/**
 * Editor side of pw/contact (#62). The block itself is registered by WordPress
 * (`supports.autoRegister`: server-rendered preview, `pokazMessenger` toggle generated from
 * block.json); this script only adds the „Edytuj Dane strony” link and loads the styles.
 */
import { addFilter } from '@wordpress/hooks';
import { __ } from '@wordpress/i18n';

import { withDaneStronyLink } from '../../shared/dane-strony-link.js';
import './style.css';

addFilter(
	'editor.BlockEdit',
	'pw/contact/dane-strony-link',
	withDaneStronyLink(
		'pw/contact',
		__( 'Dane kontaktowe', 'pw-theme' ),
		__(
			'Telefon, godziny, e-mail i Messenger pochodzą z Danych strony – zmiana tam zmienia wszystkie bloki Kontakt.',
			'pw-theme'
		)
	)
);
