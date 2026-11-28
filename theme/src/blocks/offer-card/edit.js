/**
 * Editor of pw/offer-card (#68): photo on the canvas, plakietka, H3, text and button text inline
 * (RichText without formatting); sidebar: Strona oferty (ComboboxControl, saved by ID), place mode
 * (RadioControl) with the Lokalizacja picker (REST CPT) or the area text, nadtytuł from the list.
 */
import {
	BlockControls,
	InspectorControls,
	MediaPlaceholder,
	MediaReplaceFlow,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	ComboboxControl,
	Notice,
	PanelBody,
	RadioControl,
	SelectControl,
	TextControl,
	ToolbarButton,
} from '@wordpress/components';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import { lokalizacjaAdres, placeFields, placeMode } from './fields.js';

const ALLOWED_MEDIA = [ 'image' ];

const RECORDS_QUERY = {
	per_page: 100,
	status: 'publish',
	orderby: 'title',
	order: 'asc',
};

const NADTYTUL_OPTIONS = [
	{ value: '', label: __( '– bez nadtytułu –', 'pw-theme' ) },
	{ value: 'Treningi grupowe', label: 'Treningi grupowe' },
	{ value: 'Treningi indywidualne', label: 'Treningi indywidualne' },
	{ value: 'Dla firm i instytucji', label: 'Dla firm i instytucji' },
];

const PLACE_OPTIONS = [
	{ value: 'lokalizacja', label: __( 'Adres Lokalizacji', 'pw-theme' ) },
	{
		value: 'obszar',
		label: __( 'Obszar (np. „Chorzów, Katowice i okolice”)', 'pw-theme' ),
	},
	{ value: 'brak', label: __( 'Bez miejsca', 'pw-theme' ) },
];

const recordOptions = ( records ) =>
	( records ?? [] ).map( ( record ) => ( {
		value: String( record.id ),
		label: record.title?.raw || record.title?.rendered || `#${ record.id }`,
	} ) );

export default function Edit( { attributes, setAttributes } ) {
	const {
		zdjecieId,
		nadtytul,
		plakietka,
		tytul,
		miejsce,
		lokalizacjaId,
		obszarTekst,
		tekst,
		przyciskTekst,
		stronaId,
	} = attributes;
	const mode = placeMode( miejsce );
	const fields = placeFields( mode );

	const { media, pages, lokalizacje } = useSelect(
		( select ) => {
			const core = select( coreStore );
			return {
				media: zdjecieId ? core.getMedia( zdjecieId ) : null,
				pages: core.getEntityRecords( 'postType', 'page', {
					...RECORDS_QUERY,
					_fields: 'id,title',
				} ),
				lokalizacje: fields.lokalizacja
					? core.getEntityRecords( 'postType', 'lokalizacja', {
							...RECORDS_QUERY,
							context: 'edit',
						} )
					: null,
			};
		},
		[ zdjecieId, fields.lokalizacja ]
	);

	const lokalizacja = ( lokalizacje ?? [] ).find(
		( record ) => record.id === lokalizacjaId
	);
	const place =
		( fields.obszar && ( obszarTekst ?? '' ).trim() ) ||
		( fields.lokalizacja && lokalizacjaAdres( lokalizacja ) ) ||
		'';
	const onSelect = ( item ) => setAttributes( { zdjecieId: item?.id ?? 0 } );
	const src =
		media?.media_details?.sizes?.[ 'pw-photo' ]?.source_url ??
		media?.source_url;

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Strona oferty', 'pw-theme' ) }>
					<ComboboxControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Strona', 'pw-theme' ) }
						help={ __(
							'Adres liczony z ID strony, zmiana sluga nie psuje linku. Bez opublikowanej strony karta nie ma przycisku.',
							'pw-theme'
						) }
						value={ stronaId ? String( stronaId ) : null }
						options={ recordOptions( pages ) }
						onChange={ ( value ) =>
							setAttributes( {
								stronaId: value ? Number( value ) : 0,
							} )
						}
					/>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Nadtytuł (grupa oferty)', 'pw-theme' ) }
						value={ nadtytul }
						options={ NADTYTUL_OPTIONS }
						onChange={ ( value ) =>
							setAttributes( { nadtytul: value } )
						}
					/>
					{ ! zdjecieId && (
						<Notice status="warning" isDismissible={ false }>
							{ __(
								'Karta bez zdjęcia. Dodaj zdjęcie 4:3 z Biblioteki mediów.',
								'pw-theme'
							) }
						</Notice>
					) }
				</PanelBody>
				<PanelBody title={ __( 'Miejsce', 'pw-theme' ) }>
					<RadioControl
						label={ __( 'Linijka miejsca', 'pw-theme' ) }
						selected={ mode }
						options={ PLACE_OPTIONS }
						onChange={ ( value ) =>
							setAttributes( { miejsce: value } )
						}
					/>
					{ fields.lokalizacja && (
						<ComboboxControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Lokalizacja', 'pw-theme' ) }
							help={ __(
								'Adres z danych Lokalizacji. Usunięta Lokalizacja – linijka znika.',
								'pw-theme'
							) }
							value={
								lokalizacjaId ? String( lokalizacjaId ) : null
							}
							options={ recordOptions( lokalizacje ) }
							onChange={ ( value ) =>
								setAttributes( {
									lokalizacjaId: value ? Number( value ) : 0,
								} )
							}
						/>
					) }
					{ fields.obszar && (
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Obszar', 'pw-theme' ) }
							placeholder="Chorzów, Katowice i okolice"
							value={ obszarTekst }
							onChange={ ( value ) =>
								setAttributes( { obszarTekst: value } )
							}
						/>
					) }
				</PanelBody>
			</InspectorControls>
			{ zdjecieId > 0 && (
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
			<article { ...useBlockProps( { className: 'sp-offer' } ) }>
				{ zdjecieId > 0 ? (
					<div className="sp-photo sp-photo--photo">
						{ src && (
							<img src={ src } alt={ media?.alt_text ?? '' } />
						) }
					</div>
				) : (
					<MediaPlaceholder
						icon="format-image"
						labels={ {
							title: __( 'Zdjęcie karty (4:3)', 'pw-theme' ),
							instructions: __(
								'Bez zdjęcia karta pokaże tylko treść.',
								'pw-theme'
							),
						} }
						allowedTypes={ ALLOWED_MEDIA }
						accept="image/*"
						onSelect={ onSelect }
					/>
				) }
				<div className="sp-offer__body">
					<RichText
						tagName="span"
						className="sp-badge"
						value={ plakietka }
						allowedFormats={ [] }
						withoutInteractiveFormatting
						disableLineBreaks
						placeholder={ __(
							'Plakietka (opcjonalnie)',
							'pw-theme'
						) }
						onChange={ ( value ) =>
							setAttributes( { plakietka: value } )
						}
					/>
					{ nadtytul && <p className="sp-eyebrow">{ nadtytul }</p> }
					<RichText
						tagName="h3"
						className="sp-offer__title"
						value={ tytul }
						allowedFormats={ [] }
						withoutInteractiveFormatting
						disableLineBreaks
						placeholder={ __(
							'Tytuł karty (bez tytułu karta się nie wyświetli)',
							'pw-theme'
						) }
						onChange={ ( value ) =>
							setAttributes( { tytul: value } )
						}
					/>
					{ place && (
						<p className="sp-offer__place">
							<span>{ place }</span>
						</p>
					) }
					<RichText
						tagName="p"
						className="sp-offer__text"
						value={ tekst }
						allowedFormats={ [] }
						withoutInteractiveFormatting
						placeholder={ __( '1–2 zdania o ofercie', 'pw-theme' ) }
						onChange={ ( value ) =>
							setAttributes( { tekst: value } )
						}
					/>
					<div className="sp-btn-row">
						<RichText
							tagName="span"
							className="sp-btn sp-btn--secondary"
							value={ przyciskTekst }
							allowedFormats={ [] }
							withoutInteractiveFormatting
							disableLineBreaks
							placeholder={ __( 'Zobacz zajęcia', 'pw-theme' ) }
							onChange={ ( value ) =>
								setAttributes( { przyciskTekst: value } )
							}
						/>
					</div>
				</div>
			</article>
		</>
	);
}
