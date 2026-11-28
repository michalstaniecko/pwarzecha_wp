import { InnerBlocks } from '@wordpress/block-editor';

/**
 * Only the questions are saved; the accordion wrapper comes from render.php (ADR 0001).
 */
export default function save() {
	return <InnerBlocks.Content />;
}
