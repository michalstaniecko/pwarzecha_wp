/**
 * Editor registration of pw/cookie-settings (#76): inline label, server render on the front.
 */
import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit.js';
import './style.css';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
