/**
 * pw/faq-item (#67): one question of pw/faq, dynamic (render.php) with the answer saved as
 * inner blocks. Styles live in pw/faq (style.css).
 */
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit.js';
import save from './save.js';

registerBlockType( metadata.name, { edit: Edit, save } );
