/**
 * Editor of pw/hero (#57): eyebrow, H1 and lead inline; photo, size, CTA, phone, „linijka”, meta
 * and the text source in the sidebar. Phone number and CTA target come from global data on the
 * page (pw_kontakt(), pw_contact_target()), so the canvas only names them. Warns when the page
 * has a second Hero (second H1).
 */
import {
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
	RichText,
	store as blockEditorStore,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	Notice,
	PanelBody,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import icons from '../../../build/icons.json';
import IconPicker from '../../editor/components/IconPicker.js';
import { IKONY } from '../icon-tile/ikony.js';
import { ctaTarget } from '../../shared/cta-target.js';
import { countHeroes } from './hero.js';
import './editor.css';

const ZRODLA = [
	{ value: 'wlasne', label: __( 'Własne teksty', 'pw-theme' ) },
	{
		value: 'strona-wpisow',
		label: __( 'Strona wpisów (tytuł i zajawka)', 'pw-theme' ),
	},
	{
		value: 'wyszukiwanie',
		label: __( 'Wyszukiwanie („Wyniki dla: …”)', 'pw-theme' ),
	},
];

function Icon( { name } ) {
	const svg = icons.find( ( icon ) => icon.name === name )?.svg;
	return svg ? (
		<span
			// Trusted SVG from the theme's own icon manifest.
			dangerouslySetInnerHTML={ {
				__html: svg.replace(
					'<svg ',
					'<svg class="sp-icon" aria-hidden="true" focusable="false" '
				),
			} }
		/>
	) : null;
}

function PhotoPicker( { zdjecieId, onChange } ) {
	return (
		<MediaUploadCheck>
			<MediaUpload
				allowedTypes={ [ 'image' ] }
				value={ zdjecieId }
				onSelect={ ( item ) => onChange( item.id ) }
				render={ ( { open } ) => (
					<p>
						<Button variant="secondary" onClick={ open }>
							{ zdjecieId > 0
								? __( 'Zmień zdjęcie', 'pw-theme' )
								: __( 'Wybierz zdjęcie (16:9)', 'pw-theme' ) }
						</Button>{ ' ' }
						{ zdjecieId > 0 && (
							<Button
								variant="link"
								isDestructive
								onClick={ () => onChange( 0 ) }
							>
								{ __( 'Usuń', 'pw-theme' ) }
							</Button>
						) }
					</p>
				) }
			/>
		</MediaUploadCheck>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const {
		media,
		zdjecieId,
		rozmiar,
		nadtytul,
		tytul,
		lead,
		ctaPokaz,
		ctaTekst,
		ctaCel,
		telefonPokaz,
		linijkaPokaz,
		linijkaTekst,
		linijkaIkona,
		meta,
		zrodlo,
	} = attributes;

	const { heroes, image } = useSelect(
		( select ) => ( {
			heroes: countHeroes( select( blockEditorStore ).getBlocks() ),
			image:
				zdjecieId > 0
					? select( coreStore ).getMedia( zdjecieId, {
							context: 'view',
						} )
					: null,
		} ),
		[ zdjecieId ]
	);

	const imageUrl =
		image?.media_details?.sizes?.[ 'pw-hero' ]?.source_url ??
		image?.source_url;
	const hasPhoto = media === 'zdjecie' && zdjecieId > 0;
	const auto = ctaTarget( ctaCel ).auto;
	const set = ( key ) => ( value ) => setAttributes( { [ key ]: value } );

	const blockProps = useBlockProps( {
		className:
			'sp-hero' +
			( hasPhoto ? '' : ' sp-hero--plain' ) +
			( rozmiar === 'duzy' ? ' sp-hero--large' : '' ),
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Tło i rozmiar', 'pw-theme' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Tło', 'pw-theme' ) }
						value={ media }
						options={ [
							{
								value: 'zdjecie',
								label: __( 'Zdjęcie', 'pw-theme' ),
							},
							{
								value: 'brak',
								label: __( 'Jasne, bez zdjęcia', 'pw-theme' ),
							},
						] }
						onChange={ set( 'media' ) }
					/>
					{ media === 'zdjecie' && (
						<PhotoPicker
							zdjecieId={ zdjecieId }
							onChange={ set( 'zdjecieId' ) }
						/>
					) }
					{ media === 'zdjecie' && zdjecieId === 0 && (
						<Notice status="info" isDismissible={ false }>
							{ __(
								'Bez zdjęcia Hero wyświetli się na jasnym tle.',
								'pw-theme'
							) }
						</Notice>
					) }
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Rozmiar', 'pw-theme' ) }
						value={ rozmiar }
						options={ [
							{
								value: 'standard',
								label: __( 'Standardowy', 'pw-theme' ),
							},
							{
								value: 'duzy',
								label: __( 'Duży (strona główna)', 'pw-theme' ),
							},
						] }
						onChange={ set( 'rozmiar' ) }
					/>
				</PanelBody>
				<PanelBody title={ __( 'Przyciski', 'pw-theme' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Przycisk główny', 'pw-theme' ) }
						checked={ ctaPokaz }
						onChange={ set( 'ctaPokaz' ) }
					/>
					{ ctaPokaz && (
						<>
							<TextControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __( 'Tekst przycisku', 'pw-theme' ) }
								value={ ctaTekst }
								onChange={ set( 'ctaTekst' ) }
							/>
							<SelectControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __( 'Cel przycisku', 'pw-theme' ) }
								help={
									auto
										? __(
												'#kontakt, gdy na stronie jest blok Kontakt, inaczej strona Kontakt.',
												'pw-theme'
											)
										: undefined
								}
								value={ auto ? 'auto' : 'wlasny' }
								options={ [
									{
										value: 'auto',
										label: __(
											'Automatycznie',
											'pw-theme'
										),
									},
									{
										value: 'wlasny',
										label: __( 'Własny adres', 'pw-theme' ),
									},
								] }
								onChange={ ( value ) =>
									setAttributes( {
										ctaCel: value === 'auto' ? 'auto' : '/',
									} )
								}
							/>
							{ ! auto && (
								<TextControl
									__next40pxDefaultSize
									__nextHasNoMarginBottom
									type="url"
									label={ __( 'Adres', 'pw-theme' ) }
									value={ ctaCel }
									onChange={ set( 'ctaCel' ) }
								/>
							) }
						</>
					) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Telefon (z Danych strony)', 'pw-theme' ) }
						help={ __(
							'Bez numeru w Danych strony przycisk się nie wyświetli.',
							'pw-theme'
						) }
						checked={ telefonPokaz }
						onChange={ set( 'telefonPokaz' ) }
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Linijka pod przyciskami', 'pw-theme' ) }
				>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Pokaż linijkę', 'pw-theme' ) }
						checked={ linijkaPokaz }
						onChange={ set( 'linijkaPokaz' ) }
					/>
					{ linijkaPokaz && (
						<>
							<TextControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __( 'Tekst linijki', 'pw-theme' ) }
								value={ linijkaTekst }
								onChange={ set( 'linijkaTekst' ) }
							/>
							<IconPicker
								value={ linijkaIkona }
								names={ IKONY }
								onChange={ set( 'linijkaIkona' ) }
							/>
						</>
					) }
				</PanelBody>
				<PanelBody title={ __( 'Meta i źródło', 'pw-theme' ) }>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Meta (np. data aktualizacji)',
							'pw-theme'
						) }
						value={ meta }
						onChange={ set( 'meta' ) }
					/>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Źródło tytułu i leadu', 'pw-theme' ) }
						value={ zrodlo }
						options={ ZRODLA }
						onChange={ set( 'zrodlo' ) }
					/>
				</PanelBody>
			</InspectorControls>
			<section { ...blockProps }>
				{ heroes > 1 && (
					<Notice
						className="pw-hero__warning"
						status="warning"
						isDismissible={ false }
					>
						{ __(
							'Na stronie jest więcej niż jeden Hero. Strona powinna mieć tylko jeden nagłówek H1 – usuń dodatkowy Hero.',
							'pw-theme'
						) }
					</Notice>
				) }
				{ hasPhoto && imageUrl && (
					<div className="sp-photo sp-photo--wide sp-photo--bleed sp-hero__media">
						<img src={ imageUrl } alt="" />
					</div>
				) }
				<div className="sp-hero__inner">
					<div className="sp-hero__content">
						<RichText
							tagName="p"
							className="sp-eyebrow"
							value={ nadtytul }
							allowedFormats={ [] }
							placeholder={ __(
								'Nadtytuł (opcjonalnie)',
								'pw-theme'
							) }
							onChange={ set( 'nadtytul' ) }
						/>
						{ zrodlo === 'wlasne' ? (
							<RichText
								tagName="h1"
								value={ tytul }
								allowedFormats={ [
									'core/bold',
									'core/italic',
								] }
								placeholder={ __(
									'Tytuł strony (H1; bez tytułu Hero się nie wyświetli)',
									'pw-theme'
								) }
								onChange={ set( 'tytul' ) }
							/>
						) : (
							<h1>
								{ zrodlo === 'wyszukiwanie'
									? __( 'Wyniki dla: …', 'pw-theme' )
									: __( 'Tytuł strony wpisów', 'pw-theme' ) }
							</h1>
						) }
						<RichText
							tagName="p"
							className="sp-lead"
							value={ lead }
							allowedFormats={ [
								'core/bold',
								'core/italic',
								'core/link',
							] }
							placeholder={
								zrodlo === 'strona-wpisow'
									? __(
											'Lead, gdy strona wpisów nie ma zajawki',
											'pw-theme'
										)
									: __( 'Lead (opcjonalnie)', 'pw-theme' )
							}
							onChange={ set( 'lead' ) }
						/>
						{ meta && <p className="sp-hero__meta">{ meta }</p> }
						{ ( ( ctaPokaz && ctaTekst ) || telefonPokaz ) && (
							<div className="sp-btn-row">
								{ ctaPokaz && ctaTekst && (
									<span className="sp-btn sp-btn--primary">
										{ ctaTekst }
									</span>
								) }
								{ telefonPokaz && (
									<span className="sp-btn sp-btn--phone">
										<Icon name="phone" />
										{ __(
											'Telefon z Danych strony',
											'pw-theme'
										) }
									</span>
								) }
							</div>
						) }
						{ linijkaPokaz && linijkaTekst && (
							<p className="sp-hero__free">
								<Icon name={ linijkaIkona } />
								{ linijkaTekst }
							</p>
						) }
					</div>
				</div>
			</section>
		</>
	);
}
