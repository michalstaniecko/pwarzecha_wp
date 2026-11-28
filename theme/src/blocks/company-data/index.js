/**
 * Editor side of pw/company-data (#75): the inspector panel (field list, Dane strony link) and
 * the styles. Registration and the preview come from WordPress (`supports.autoRegister`).
 */
import { addFilter } from '@wordpress/hooks';

import { withCompanyDataPanel } from './panel.js';
import './style.css';

addFilter( 'editor.BlockEdit', 'pw/company-data/panel', withCompanyDataPanel );
