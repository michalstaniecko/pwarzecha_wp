/**
 * Editor of pw/section (#55): the canvas uses the front-end classes, the sidebar sets the
 * background, the anchor and the width.
 */
import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { store as blocksStore } from '@wordpress/blocks';
import {
	ColorIndicator,
	Flex,
	FlexItem,
	PanelBody,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';

import {
	SECTION_BACKGROUNDS,
	normalizeAnchor,
	sectionAllowedBlocks,
} from './section-settings.js';

const LABELS = {
	base: __( 'Białe (base)', 'pw-theme' ),
	light: __( 'Jasnoszare (light)', 'pw-theme' ),
	navy: __( 'Granatowe (navy)', 'pw-theme' ),
};

export default function Edit( { attributes, setAttributes } ) {
	const { tlo, kotwica, szerokosc } = attributes;
	const background =
		SECTION_BACKGROUNDS.find( ( item ) => item.value === tlo ) ??
		SECTION_BACKGROUNDS[ 0 ];

	const allowedBlocks = useSelect(
		( select ) =>
			sectionAllowedBlocks(
				select( blocksStore )
					.getBlockTypes()
					.map( ( type ) => type.name )
			),
		[]
	);

	const blockProps = useBlockProps( {
		className: `sp-section sp-section--${ background.value }`,
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{
			className:
				szerokosc === 'content'
					? 'sp-container sp-container--content'
					: 'sp-container',
		},
		{ allowedBlocks }
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Sekcja', 'pw-theme' ) }>
					<Flex align="flex-end">
						<FlexItem isBlock>
							<SelectControl
								__next40pxDefaultSize
								label={ __( 'Tło', 'pw-theme' ) }
								value={ background.value }
								options={ SECTION_BACKGROUNDS.map(
									( item ) => ( {
										value: item.value,
										label: LABELS[ item.value ],
									} )
								) }
								onChange={ ( value ) =>
									setAttributes( { tlo: value } )
								}
							/>
						</FlexItem>
						<FlexItem>
							<ColorIndicator
								colorValue={ `var(--wp--preset--color--${ background.color })` }
							/>
						</FlexItem>
					</Flex>
					<TextControl
						__next40pxDefaultSize
						label={ __( 'Kotwica', 'pw-theme' ) }
						help={ __(
							'Adres sekcji po #, np. grafik. Tylko małe litery, cyfry i myślniki.',
							'pw-theme'
						) }
						value={ kotwica }
						onChange={ ( value ) =>
							setAttributes( {
								kotwica: normalizeAnchor( value ),
							} )
						}
					/>
					<ToggleControl
						label={ __( 'Wąska treść', 'pw-theme' ) }
						help={ __(
							'Szerokość tekstu zamiast pełnej szerokości strony.',
							'pw-theme'
						) }
						checked={ szerokosc === 'content' }
						onChange={ ( checked ) =>
							setAttributes( {
								szerokosc: checked ? 'content' : 'wide',
							} )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<section { ...blockProps }>
				<div { ...innerBlocksProps } />
			</section>
		</>
	);
}
