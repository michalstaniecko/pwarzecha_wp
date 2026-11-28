import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';

import { TEMPLATE, TEMPLATE_LOCK } from './template.js';

export default function Edit() {
	const blockProps = useBlockProps( { className: 'sp-checklist-pair' } );
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		template: TEMPLATE,
		templateLock: TEMPLATE_LOCK,
		allowedBlocks: [ 'core/heading', 'core/list' ],
	} );

	return <div { ...innerBlocksProps } />;
}
