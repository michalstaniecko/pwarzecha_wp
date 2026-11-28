/**
 * pw/icon-tile (#61): tile with an icon and actions, dynamic (render.php).
 */
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit.js';
import './style.css';

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
