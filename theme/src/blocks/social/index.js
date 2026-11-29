/**
 * Editor side of pw/social (#74). The block itself is registered by WordPress
 * (`supports.autoRegister`: server-rendered preview); this script adds the „Kontekst” select
 * with Polish labels (kontekst.js), the „Edytuj Dane strony” link and loads the styles.
 */
import { addFilter } from '@wordpress/hooks';
import { __ } from '@wordpress/i18n';

import { withDaneStronyLink } from '../../shared/dane-strony-link.js';
import { withKontekstControl } from './kontekst.js';
import './style.css';

addFilter( 'editor.BlockEdit', 'pw/social/kontekst', withKontekstControl );
addFilter(
	'editor.BlockEdit',
	'pw/social/dane-strony-link',
	withDaneStronyLink(
		'pw/social',
		__( 'Profile społecznościowe', 'pw-theme' ),
		__(
			'Adresy Facebooka, Instagrama, YouTube i TikToka pochodzą z Danych strony. Puste serwisy się nie pokazują.',
			'pw-theme'
		)
	)
);
