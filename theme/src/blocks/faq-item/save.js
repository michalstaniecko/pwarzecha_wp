import { InnerBlocks } from '@wordpress/block-editor';

/**
 * Only the answer is saved; <details>/<summary> come from render.php (ADR 0001).
 */
export default function save() {
	return <InnerBlocks.Content />;
}
