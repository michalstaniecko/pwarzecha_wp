/**
 * pw/news-card (#73): Karta Aktualności of the post in `core/post-template`, dynamic (render.php).
 */
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit.js';
import './style.css';

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
