/**
 * Editor side of pw/social (#74). The block itself is registered by WordPress
 * (`supports.autoRegister`: server-rendered preview, `kontekst` control generated from
 * block.json); this script only adds the „Edytuj Dane strony” link and loads the styles.
 */
import { addFilter } from '@wordpress/hooks';

import { withSocialDaneStronyLink } from './dane-strony-link.js';
import './style.css';

addFilter(
	'editor.BlockEdit',
	'pw/social/dane-strony-link',
	withSocialDaneStronyLink
);
