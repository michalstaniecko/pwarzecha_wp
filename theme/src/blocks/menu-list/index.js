/**
 * Editor registration of pw/menu-list (#80): server-rendered preview, settings in edit.js.
 */
import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit.js';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
