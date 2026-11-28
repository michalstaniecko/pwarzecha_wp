/**
 * Editor warning for a core/image without alternative text (#65, `editor.BlockEdit` filter):
 * a notice above the image settings in the block inspector.
 */
import { InspectorControls } from '@wordpress/block-editor';
import { Notice } from '@wordpress/components';
import { createHigherOrderComponent } from '@wordpress/compose';
import { __ } from '@wordpress/i18n';
import { needsAltWarning } from './image-alt.js';

export const withImageAltWarning = createHigherOrderComponent(
	( BlockEdit ) => ( props ) => {
		if ( ! needsAltWarning( props.name, props.attributes ) ) {
			return <BlockEdit { ...props } />;
		}
		return (
			<>
				<InspectorControls>
					<Notice status="warning" isDismissible={ false }>
						{ __(
							'Zdjęcie nie ma tekstu alternatywnego. Opisz w polu „Tekst alternatywny”, co na nim widać.',
							'pw-theme'
						) }
					</Notice>
				</InspectorControls>
				<BlockEdit { ...props } />
			</>
		);
	},
	'withImageAltWarning'
);
