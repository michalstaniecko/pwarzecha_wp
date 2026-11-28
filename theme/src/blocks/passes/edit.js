/**
 * Editor of pw/passes (#69): server preview of the PassCards (ServerSideRender, same
 * render.php), button text and target in the sidebar with a link to the Karnety list.
 * No Karnety → a Notice instead of the (empty) preview.
 */
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	ExternalLink,
	Notice,
	PanelBody,
	RadioControl,
	TextControl,
} from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';
import { ctaCelFromUrl, ctaTarget } from '../../shared/cta-target.js';

const KARNETY_URL = 'edit.php?post_type=karnet';

function NoKarnety() {
	return (
		<Notice status="warning" isDismissible={ false }>
			{ __( 'Dodaj Karnet w panelu Karnety.', 'pw-theme' ) }
		</Notice>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const { ctaTekst, ctaCel } = attributes;
	const target = ctaTarget( ctaCel );
	const [ mode, setMode ] = useState( target.auto ? 'auto' : 'url' );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Karnety', 'pw-theme' ) }>
					<p>
						{ __(
							'Karty pokazują wszystkie opublikowane Karnety w ich kolejności.',
							'pw-theme'
						) }
					</p>
					<ExternalLink href={ KARNETY_URL }>
						{ __( 'Edytuj Karnety', 'pw-theme' ) }
					</ExternalLink>
				</PanelBody>
				<PanelBody title={ __( 'Przycisk w karcie', 'pw-theme' ) }>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Tekst przycisku', 'pw-theme' ) }
						help={ __(
							'Puste = karty bez przycisku.',
							'pw-theme'
						) }
						value={ ctaTekst ?? '' }
						onChange={ ( value ) =>
							setAttributes( { ctaTekst: value } )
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
								label: __( 'Automatycznie', 'pw-theme' ),
								value: 'auto',
							},
							{ label: __( 'URL', 'pw-theme' ), value: 'url' },
						] }
						onChange={ ( value ) => {
							setMode( value );
							if ( value === 'auto' ) {
								setAttributes( { ctaCel: 'auto' } );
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
									ctaCel: ctaCelFromUrl( value ),
								} )
							}
						/>
					) }
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<ServerSideRender
					block="pw/passes"
					attributes={ attributes }
					skipBlockSupportAttributes
					EmptyResponsePlaceholder={ NoKarnety }
				/>
			</div>
		</>
	);
}
