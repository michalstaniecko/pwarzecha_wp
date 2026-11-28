/**
 * pw/schedule (#71): dynamic block, markup from render.php (ADR 0001).
 */
import { registerBlockType } from '@wordpress/blocks';
import Edit from './edit.js';
import metadata from './block.json';
import './style.css';
import './editor.css';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
