/**
 * Editor of pw/cta-bar (#63): H2 and sentence inline, „Umów…” in the side panel, phone and
 * e-mail buttons as a read-only preview of Dane strony (`window.pwDaneStrony`, inc/helpers/editor-data.php).
 */
import {
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	PanelBody,
	RadioControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { useHeadingId } from '../../shared/use-heading-id.js';
import { ctaCelFromUrl, ctaTarget } from '../../shared/cta-target.js';
import { previewButtons } from './preview.js';

const LABEL_CLASS = {
	phone: 'sp-btn__number sp-nowrap',
	email: 'sp-btn__email',
};

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { tytul, tekst, umowPokaz, umowTekst, umowCel, naglowekId } =
		attributes;
	useHeadingId( clientId, naglowekId, setAttributes );

	const target = ctaTarget( umowCel );
	const [ mode, setMode ] = useState( target.auto ? 'auto' : 'url' );
	const buttons = previewButtons( window.pwDaneStrony, attributes );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Przycisk „Umów…”', 'pw-theme' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Pokaż przycisk', 'pw-theme' ) }
						checked={ !! umowPokaz }
						onChange={ ( value ) =>
							setAttributes( { umowPokaz: value } )
						}
					/>
					{ umowPokaz && (
						<>
							<TextControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __( 'Tekst przycisku', 'pw-theme' ) }
								value={ umowTekst }
								onChange={ ( value ) =>
									setAttributes( { umowTekst: value } )
								}
							/>
							<RadioControl
								label={ __( 'Cel', 'pw-theme' ) }
								help={ __(
									'Automatycznie: #kontakt, gdy strona ma blok Kontakt, inaczej strona Kontakt.',
									'pw-theme'
								) }
								selected={ mode }
								options={ [
									{
										label: __(
											'Automatycznie',
											'pw-theme'
										),
										value: 'auto',
									},
									{
										label: __( 'URL', 'pw-theme' ),
										value: 'url',
									},
								] }
								onChange={ ( value ) => {
									setMode( value );
									if ( value === 'auto' ) {
										setAttributes( { umowCel: 'auto' } );
									}
								} }
							/>
							{ mode === 'url' && (
								<TextControl
									__next40pxDefaultSize
									__nextHasNoMarginBottom
									type="url"
									label={ __( 'Adres URL', 'pw-theme' ) }
									value={ target.url }
									onChange={ ( value ) =>
										setAttributes( {
											umowCel: ctaCelFromUrl( value ),
										} )
									}
								/>
							) }
						</>
					) }
				</PanelBody>
			</InspectorControls>
			<section { ...useBlockProps( { className: 'sp-cta-band' } ) }>
				<div className="sp-cta-band__inner sp-container">
					<div className="sp-cta-band__text">
						<RichText
							tagName="h2"
							className="sp-h2"
							id={ naglowekId || undefined }
							value={ tytul }
							allowedFormats={ [ 'core/bold' ] }
							placeholder={ __( 'Tytuł (H2)', 'pw-theme' ) }
							onChange={ ( value ) =>
								setAttributes( { tytul: value } )
							}
						/>
						<RichText
							tagName="p"
							value={ tekst }
							allowedFormats={ [ 'core/bold', 'core/italic' ] }
							placeholder={ __( 'Jedno zdanie', 'pw-theme' ) }
							onChange={ ( value ) =>
								setAttributes( { tekst: value } )
							}
						/>
					</div>
					<div
						className="sp-btn-row sp-cta-band__actions"
						title={ __(
							'Telefon i e-mail z Danych strony',
							'pw-theme'
						) }
					>
						{ buttons.map( ( { variant, text } ) => (
							<span
								key={ variant }
								className={ `sp-btn sp-btn--${ variant }` }
							>
								{ LABEL_CLASS[ variant ] ? (
									<span className={ LABEL_CLASS[ variant ] }>
										{ text }
									</span>
								) : (
									text
								) }
							</span>
						) ) }
						{ ! buttons.length && (
							<p>
								{ __(
									'Uzupełnij telefon lub e-mail w Danych strony – bez nich blok się nie wyświetli.',
									'pw-theme'
								) }
							</p>
						) }
					</div>
				</div>
			</section>
		</>
	);
}
