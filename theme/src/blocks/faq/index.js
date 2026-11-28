/**
 * pw/faq (#67): accordion of pw/faq-item, dynamic (render.php) with saved inner blocks.
 */
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit.js';
import save from './save.js';
import './style.css';

registerBlockType( metadata.name, { edit: Edit, save } );
