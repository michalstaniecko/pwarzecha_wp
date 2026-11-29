/**
 * pw/hero (#57): the page's only H1, dynamic (render.php).
 */
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit.js';
import './style.css';

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
