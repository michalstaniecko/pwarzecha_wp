import { InnerBlocks } from '@wordpress/block-editor';

/**
 * Only the inner blocks are saved; the split and the photo come from render.php (ADR 0001).
 */
export default function save() {
	return <InnerBlocks.Content />;
}
