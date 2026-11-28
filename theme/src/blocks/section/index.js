/**
 * Editor registration of pw/section (#55). Dynamic block: the front end comes from render.php,
 * save() stores only the inner blocks.
 */
import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';

import metadata from './block.json';
import Edit from './edit.js';
import './style.css';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => <InnerBlocks.Content />,
} );
