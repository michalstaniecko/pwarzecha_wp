/**
 * Editor registration of pw/site-nav (#78): server-rendered preview, settings in edit.js.
 */
import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit.js';
import './style.css';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
