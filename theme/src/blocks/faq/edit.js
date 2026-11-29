/**
 * Editor of pw/faq (#67): questions as inner blocks (only pw/faq-item, 3 to start with), the
 * panel switches „Pierwsze pytanie otwarte” and „Dodaj do danych strukturalnych (FAQPage)”,
 * „Dodaj pytanie” below the list. All questions are expanded in the editor.
 */
import {
	InspectorControls,
	store as blockEditorStore,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { createBlock } from '@wordpress/blocks';
import { Button, PanelBody, ToggleControl } from '@wordpress/components';
import { useDispatch } from '@wordpress/data';
import { __ } from '@wordpress/i18n';

const ITEM = 'pw/faq-item';
const TEMPLATE = [ [ ITEM ], [ ITEM ], [ ITEM ] ];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { pierwszeOtwarte, schema } = attributes;
	const { insertBlock } = useDispatch( blockEditorStore );
	const innerBlocksProps = useInnerBlocksProps(
		useBlockProps( { className: 'sp-faq' } ),
		{
			allowedBlocks: [ ITEM ],
			template: TEMPLATE,
			renderAppender: false,
		}
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'FAQ', 'pw-theme' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Pierwsze pytanie otwarte', 'pw-theme' ) }
						checked={ pierwszeOtwarte !== false }
						onChange={ ( value ) =>
							setAttributes( { pierwszeOtwarte: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Dodaj do danych strukturalnych (FAQPage)',
							'pw-theme'
						) }
						checked={ schema !== false }
						onChange={ ( value ) =>
							setAttributes( { schema: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...innerBlocksProps } />
			<Button
				variant="secondary"
				onClick={ () =>
					insertBlock( createBlock( ITEM ), undefined, clientId )
				}
			>
				{ __( 'Dodaj pytanie', 'pw-theme' ) }
			</Button>
		</>
	);
}
