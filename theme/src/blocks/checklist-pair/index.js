/**
 * pw/checklist-pair (#59): „Czego unikamy” / „Co robimy” columns. Dynamic block (ADR 0001),
 * save keeps only the inner blocks.
 */
import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit.js';
import save from './save.js';
import './style.css';
import './editor.css';

registerBlockType( metadata.name, { edit: Edit, save } );
