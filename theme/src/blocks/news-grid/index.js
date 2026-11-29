/**
 * pw/news-grid (#73): NewsCards of the newest / other Aktualności, dynamic (render.php).
 */
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit.js';

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
