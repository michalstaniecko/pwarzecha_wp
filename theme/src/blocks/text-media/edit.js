/**
 * Editor of pw/text-media (#58): photo picked on the canvas (MediaPlaceholder), content inline
 * in InnerBlocks, panel with photo position, ratio and the link (text + page from core-data).
 * Warns about a missing alt text and about a core/heading H2 outside the Trener pattern.
 */
import {
	BlockControls,
	InspectorControls,
	MediaPlaceholder,
	MediaReplaceFlow,
	store as blockEditorStore,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import {
	ComboboxControl,
	Notice,
	PanelBody,
	SelectControl,
	TextControl,
	ToolbarButton,
} from '@wordpress/components';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import { hasSectionH2, photoRatio, splitClassName } from './layout.js';

const ALLOWED_MEDIA = [ 'image' ];
const TEMPLATE = [ [ 'pw/section-heading' ], [ 'core/paragraph' ] ];
const DEFAULT_LINK_TEXT = __( 'Więcej o trenerze', 'pw-theme' );

const MEDIA_OPTIONS = [
	{ value: 'prawo', label: __( 'Zdjęcie po prawej', 'pw-theme' ) },
	{ value: 'lewo', label: __( 'Zdjęcie po lewej', 'pw-theme' ) },
	{ value: 'brak', label: __( 'Bez zdjęcia', 'pw-theme' ) },
];

const RATIO_OPTIONS = [
	{ value: '4:3', label: __( '4:3 (zdjęcie)', 'pw-theme' ) },
	{ value: '1:1', label: __( '1:1 (kwadrat, np. Trener)', 'pw-theme' ) },
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { media, zdjecieId, proporcja, linkTekst, linkStronaId } = attributes;
	const showMedia = media !== 'brak';

	const { photo, pages, innerBlocks } = useSelect(
		( select ) => ( {
			photo:
				showMedia && zdjecieId
					? select( coreStore ).getMedia( zdjecieId )
					: null,
			pages: select( coreStore ).getEntityRecords( 'postType', 'page', {
				per_page: -1,
				status: 'publish',
				orderby: 'title',
				order: 'asc',
				_fields: 'id,title',
			} ),
			innerBlocks: select( blockEditorStore ).getBlocks( clientId ),
		} ),
		[ showMedia, zdjecieId, clientId ]
	);

	const ratio = photoRatio( proporcja );
	const src =
		photo?.media_details?.sizes?.[ `pw-${ ratio }` ]?.source_url ??
		photo?.source_url;
	const onSelect = ( item ) => setAttributes( { zdjecieId: item?.id ?? 0 } );
	const onPage = ( value ) => {
		const id = Number( value ) || 0;
		setAttributes( {
			linkStronaId: id,
			linkTekst: id && ! linkTekst.trim() ? DEFAULT_LINK_TEXT : linkTekst,
		} );
	};

	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'sp-split__text sp-prose' },
		{ template: TEMPLATE }
	);

	return (
		<div { ...useBlockProps() }>
			<InspectorControls>
				<PanelBody title={ __( 'Zdjęcie', 'pw-theme' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Położenie zdjęcia', 'pw-theme' ) }
						value={ media }
						options={ MEDIA_OPTIONS }
						onChange={ ( value ) =>
							setAttributes( { media: value } )
						}
					/>
					{ showMedia && (
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Proporcja', 'pw-theme' ) }
							value={ proporcja }
							options={ RATIO_OPTIONS }
							onChange={ ( value ) =>
								setAttributes( { proporcja: value } )
							}
						/>
					) }
				</PanelBody>
				<PanelBody title={ __( 'Link pod tekstem', 'pw-theme' ) }>
					<ComboboxControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Strona', 'pw-theme' ) }
						help={ __(
							'Adres liczony z ID strony, zmiana sluga nie psuje linku. Bez strony – bez linku.',
							'pw-theme'
						) }
						value={ linkStronaId ? String( linkStronaId ) : null }
						options={ ( pages ?? [] ).map( ( page ) => ( {
							value: String( page.id ),
							label:
								page.title?.raw ||
								page.title?.rendered ||
								`#${ page.id }`,
						} ) ) }
						onChange={ onPage }
					/>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Tekst linku', 'pw-theme' ) }
						help={ __(
							'Opisowy, np. „Więcej o trenerze”.',
							'pw-theme'
						) }
						value={ linkTekst }
						onChange={ ( value ) =>
							setAttributes( { linkTekst: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			{ showMedia && zdjecieId > 0 && (
				<BlockControls group="other">
					<MediaReplaceFlow
						mediaId={ zdjecieId }
						allowedTypes={ ALLOWED_MEDIA }
						accept="image/*"
						onSelect={ onSelect }
						name={ __( 'Zamień zdjęcie', 'pw-theme' ) }
					/>
					<ToolbarButton
						onClick={ () => setAttributes( { zdjecieId: 0 } ) }
					>
						{ __( 'Usuń zdjęcie', 'pw-theme' ) }
					</ToolbarButton>
				</BlockControls>
			) }
			{ photo && ! photo.alt_text?.trim() && (
				<Notice status="warning" isDismissible={ false }>
					{ __(
						'Zdjęcie nie ma tekstu alternatywnego. Opisz w bibliotece mediów sytuację i miejsce (np. „Trening samoobrony w sali w Chorzowie”).',
						'pw-theme'
					) }
				</Notice>
			) }
			{ hasSectionH2( innerBlocks ) && (
				<Notice status="warning" isDismissible={ false }>
					{ __(
						'Tytuł Sekcji (H2) dodaj blokiem „Nagłówek Sekcji”. W treści używaj nagłówków H3.',
						'pw-theme'
					) }
				</Notice>
			) }
			<div className={ splitClassName( media ) }>
				<div { ...innerBlocksProps }>
					{ innerBlocksProps.children }
					{ linkStronaId > 0 && linkTekst.trim() && (
						<p className="sp-split__action">
							<span className="sp-link">{ linkTekst }</span>
						</p>
					) }
				</div>
				{ showMedia && (
					<div className="sp-split__media">
						{ zdjecieId > 0 ? (
							<div className={ `sp-photo sp-photo--${ ratio }` }>
								{ src && (
									<img
										src={ src }
										alt={ photo?.alt_text ?? '' }
									/>
								) }
							</div>
						) : (
							<MediaPlaceholder
								icon="format-image"
								labels={ {
									title: __( 'Zdjęcie Sekcji', 'pw-theme' ),
									instructions: __(
										'Bez zdjęcia Sekcja pokaże sam tekst w szerokości do czytania.',
										'pw-theme'
									),
								} }
								allowedTypes={ ALLOWED_MEDIA }
								accept="image/*"
								onSelect={ onSelect }
							/>
						) }
					</div>
				) }
			</div>
		</div>
	);
}
