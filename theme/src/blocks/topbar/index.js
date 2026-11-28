/**
 * Editor side of pw/topbar (#77). The block itself is registered by WordPress
 * (`supports.autoRegister`: server-rendered preview); this script only adds the
 * „Edytuj Dane strony” link and loads the styles.
 */
import { addFilter } from '@wordpress/hooks';

import { withDaneStronyLink } from './dane-strony-link.js';
import './style.css';

addFilter(
	'editor.BlockEdit',
	'pw/topbar/dane-strony-link',
	withDaneStronyLink
);
