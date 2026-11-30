/**
 * Layout rules (#92): warnings in the document panel and before publishing, registered on every
 * editor screen; they render only for pages.
 */
import { registerPlugin } from '@wordpress/plugins';
import Panel from './Panel.js';

registerPlugin( 'pw-layout-rules', { render: Panel } );
