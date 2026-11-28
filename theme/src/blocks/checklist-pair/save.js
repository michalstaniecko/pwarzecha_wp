import { InnerBlocks } from '@wordpress/block-editor';

/**
 * Only the inner blocks are stored; render.php builds the columns (ADR 0001).
 */
export default function save() {
	return <InnerBlocks.Content />;
}
