/**
 * Editor of pw/offer-cards (#68): three-column grid that accepts only pw/offer-card.
 */
import {
	InnerBlocks,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';

const ALLOWED = [ 'pw/offer-card' ];
const TEMPLATE = [
	[ 'pw/offer-card' ],
	[ 'pw/offer-card' ],
	[ 'pw/offer-card' ],
];

export default function Edit() {
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'sp-grid sp-grid--3' },
		{
			allowedBlocks: ALLOWED,
			template: TEMPLATE,
			orientation: 'horizontal',
			renderAppender: InnerBlocks.ButtonBlockAppender,
		}
	);

	return (
		<div { ...useBlockProps() }>
			<div { ...innerBlocksProps } />
		</div>
	);
}
