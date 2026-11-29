/**
 * Editor side of pw/logo (#77). The block itself is registered by WordPress
 * (`supports.autoRegister`: server-rendered preview); this script adds the „Rozmiar” select
 * with Polish labels (rozmiar.js) and loads the styles.
 */
import { addFilter } from '@wordpress/hooks';

import { withRozmiarControl } from './rozmiar.js';
import './style.css';

addFilter( 'editor.BlockEdit', 'pw/logo/rozmiar', withRozmiarControl );
