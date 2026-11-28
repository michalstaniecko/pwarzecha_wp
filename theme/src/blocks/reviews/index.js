/**
 * pw/reviews (#66): Opinie as images, dynamic (render.php).
 */
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit.js';
import './style.css';
import './editor.css';

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
