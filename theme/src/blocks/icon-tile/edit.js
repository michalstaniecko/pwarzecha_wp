/**
 * Editor of pw/icon-tile (#61): icon from the DS meaning map (IconPicker), H3 and text inline,
 * actions in the sidebar (max. 2). Phone and e-mail are previewed from Dane strony
 * (`window.pwIconTile`, pw_icon_tile_editor_data()), never typed.
 */
import {
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	Notice,
	PanelBody,
	SelectControl,
	TextControl,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import icons from '../../../build/icons.json';
import IconPicker from '../../editor/components/IconPicker.js';
import {
	MAX_AKCJE,
	addAkcja,
	akcjaPreview,
	canAddAkcja,
	removeAkcja,
	updateAkcja,
} from './akcje.js';
import { IKONY } from './ikony.js';

const TYPY = [
	{ value: 'telefon', label: __( 'Telefon (z Danych strony)', 'pw-theme' ) },
	{ value: 'email', label: __( 'E-mail (z Danych strony)', 'pw-theme' ) },
	{ value: 'link', label: __( 'Link', 'pw-theme' ) },
];

const kontakt = () => window.pwIconTile?.kontakt;

function AkcjaFields( { akcja, index, onChange, onRemove } ) {
	const preview = akcjaPreview( akcja, kontakt() );
	return (
		<fieldset className="pw-icon-tile__akcja">
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ sprintf(
					/* translators: %d: action number. */
					__( 'Akcja %d', 'pw-theme' ),
					index + 1
				) }
				value={ akcja.typ }
				options={ TYPY }
				onChange={ ( typ ) => onChange( { typ } ) }
			/>
			{ akcja.typ === 'link' ? (
				<>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Tekst linku', 'pw-theme' ) }
						value={ akcja.tekst ?? '' }
						onChange={ ( tekst ) => onChange( { tekst } ) }
					/>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						type="url"
						label={ __( 'Adres', 'pw-theme' ) }
						value={ akcja.url ?? '' }
						onChange={ ( url ) => onChange( { url } ) }
					/>
				</>
			) : (
				<p>
					{ preview.hidden
						? __(
								'Brak w Danych strony – akcja nie pojawi się na stronie.',
								'pw-theme'
							)
						: preview.text }
				</p>
			) }
			<Button variant="link" isDestructive onClick={ onRemove }>
				{ __( 'Usuń akcję', 'pw-theme' ) }
			</Button>
		</fieldset>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const { ikona, tytul, tekst } = attributes;
	const akcje = Array.isArray( attributes.akcje ) ? attributes.akcje : [];
	const svg = icons.find( ( icon ) => icon.name === ikona )?.svg;
	const setAkcje = ( next ) => setAttributes( { akcje: next } );
	const previews = akcje
		.slice( 0, MAX_AKCJE )
		.map( ( akcja ) => akcjaPreview( akcja, kontakt() ) )
		.filter( ( preview ) => ! preview.hidden )
		.map( ( preview ) => preview.text );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Ikona', 'pw-theme' ) }>
					<IconPicker
						value={ ikona }
						names={ IKONY }
						onChange={ ( name ) =>
							setAttributes( { ikona: name } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ sprintf(
						/* translators: 1: actions used, 2: limit. */
						__( 'Akcje (%1$d / %2$d)', 'pw-theme' ),
						akcje.length,
						MAX_AKCJE
					) }
				>
					{ akcje.map( ( akcja, index ) => (
						<AkcjaFields
							key={ index }
							akcja={ akcja }
							index={ index }
							onChange={ ( patch ) =>
								setAkcje( updateAkcja( akcje, index, patch ) )
							}
							onRemove={ () =>
								setAkcje( removeAkcja( akcje, index ) )
							}
						/>
					) ) }
					{ canAddAkcja( akcje ) ? (
						<Button
							variant="secondary"
							onClick={ () =>
								setAkcje(
									addAkcja(
										akcje,
										akcje.length === 0 ? 'telefon' : 'email'
									)
								)
							}
						>
							{ __( 'Dodaj akcję', 'pw-theme' ) }
						</Button>
					) : (
						<Notice status="info" isDismissible={ false }>
							{ __( 'Maksymalnie 2 akcje.', 'pw-theme' ) }
						</Notice>
					) }
				</PanelBody>
			</InspectorControls>
			<article { ...useBlockProps( { className: 'sp-icon-tile' } ) }>
				{ svg && (
					<span
						className="sp-icon-tile__icon"
						// Trusted SVG from the theme's own icon manifest.
						dangerouslySetInnerHTML={ {
							__html: svg.replace(
								'<svg ',
								'<svg class="sp-icon" aria-hidden="true" focusable="false" '
							),
						} }
					/>
				) }
				<RichText
					tagName="h3"
					className="sp-icon-tile__title"
					value={ tytul }
					onChange={ ( value ) => setAttributes( { tytul: value } ) }
					placeholder={ __(
						'Tytuł kafelka (bez tytułu kafelek się nie wyświetli)',
						'pw-theme'
					) }
					allowedFormats={ [] }
					disableLineBreaks
				/>
				<RichText
					tagName="p"
					value={ tekst }
					onChange={ ( value ) => setAttributes( { tekst: value } ) }
					placeholder={ __( '1–3 zdania', 'pw-theme' ) }
					allowedFormats={ [ 'core/bold', 'core/italic' ] }
					disableLineBreaks
				/>
				{ previews.length > 0 && (
					<p className="sp-icon-tile__action">
						{ previews.map( ( text, index ) => (
							<span key={ index } className="sp-link">
								<span>{ text }</span>
							</span>
						) ) }
					</p>
				) }
			</article>
		</>
	);
}
