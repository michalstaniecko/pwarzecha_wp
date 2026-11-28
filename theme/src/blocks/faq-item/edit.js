/**
 * Editor of pw/faq-item (#67): question inline (H3, no formats or links), answer as inner
 * blocks (paragraphs, lists). Always expanded in the editor – a plain element instead of
 * <details>, so clicking the question edits it instead of folding the answer.
 */
import {
	RichText,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import icons from '../../../build/icons.json';

const ANSWER = [ 'core/paragraph', 'core/list' ];
const TEMPLATE = [ [ 'core/paragraph' ] ];
const chevron = icons.find( ( icon ) => icon.name === 'chevron-down' )?.svg;

export default function Edit( { attributes, setAttributes } ) {
	const answerProps = useInnerBlocksProps(
		{ className: 'sp-faq__answer' },
		{ allowedBlocks: ANSWER, template: TEMPLATE }
	);

	return (
		<div { ...useBlockProps( { className: 'sp-faq__item is-open' } ) }>
			<div className="sp-faq__summary">
				<RichText
					tagName="h3"
					className="sp-faq__q"
					value={ attributes.pytanie }
					onChange={ ( pytanie ) => setAttributes( { pytanie } ) }
					placeholder={ __(
						'Pytanie (bez pytania i odpowiedzi nie wyświetli się)',
						'pw-theme'
					) }
					allowedFormats={ [] }
					disableLineBreaks
				/>
				{ chevron && (
					<span
						className="sp-faq__chev"
						aria-hidden="true"
						// Trusted SVG from the theme's own icon manifest.
						dangerouslySetInnerHTML={ {
							__html: chevron.replace(
								'<svg ',
								'<svg class="sp-icon" aria-hidden="true" focusable="false" '
							),
						} }
					/>
				) }
			</div>
			<div { ...answerProps } />
		</div>
	);
}
