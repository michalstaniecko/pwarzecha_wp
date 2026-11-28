/**
 * Editor of pw/schedule (#71): server preview (ServerSideRender, same render.php), or a Notice
 * when no Lokalizacja has Grafik rows. Sidebar: mode, Lokalizacja (mode `jedna` only), offer
 * link switch (mode `pelny` only) and a link to edit the Grafik in the Lokalizacja.
 */
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	ExternalLink,
	Notice,
	PanelBody,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';
import { recordOptions } from '../../shared/record-options.js';
import { grafikEditUrl } from './panel.js';

const LOKALIZACJE_QUERY = {
	per_page: 100,
	orderby: 'menu_order',
	order: 'asc',
	_fields: 'id,title',
};

function EmptyGrafik() {
	return (
		<Notice status="warning" isDismissible={ false }>
			{ __(
				'Brak wierszy Grafiku – blok nie pokaże się na stronie. Uzupełnij Grafik w „Lokalizacje”.',
				'pw-theme'
			) }
		</Notice>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const { tryb, lokalizacjaId, pokazLinkOferty } = attributes;
	const jedna = tryb === 'jedna';
	const lokalizacje = useSelect(
		( select ) =>
			jedna
				? select( coreStore ).getEntityRecords(
						'postType',
						'lokalizacja',
						LOKALIZACJE_QUERY
					)
				: null,
		[ jedna ]
	);

	return (
		<div { ...useBlockProps() }>
			<InspectorControls>
				<PanelBody title={ __( 'Grafik', 'pw-theme' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Tryb', 'pw-theme' ) }
						value={ tryb }
						options={ [
							{
								value: 'pelny',
								label: __(
									'Wszystkie Lokalizacje',
									'pw-theme'
								),
							},
							{
								value: 'jedna',
								label: __( 'Jedna Lokalizacja', 'pw-theme' ),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { tryb: value } )
						}
					/>
					{ jedna && (
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Lokalizacja', 'pw-theme' ) }
							value={
								lokalizacjaId ? String( lokalizacjaId ) : ''
							}
							options={ recordOptions( lokalizacje, {
								empty: __(
									'Domyślnie: Lokalizacja strony',
									'pw-theme'
								),
								chosen: lokalizacjaId,
								/* translators: %d: Lokalizacja ID. */
								missing: __( 'Lokalizacja #%d', 'pw-theme' ),
							} ) }
							onChange={ ( value ) =>
								setAttributes( {
									lokalizacjaId: value
										? Number( value )
										: undefined,
								} )
							}
						/>
					) }
					{ ! jedna && (
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Link „Więcej o zajęciach” do Strony oferty',
								'pw-theme'
							) }
							checked={ pokazLinkOferty }
							onChange={ ( value ) =>
								setAttributes( { pokazLinkOferty: value } )
							}
						/>
					) }
					<p>
						<ExternalLink
							href={ grafikEditUrl( tryb, lokalizacjaId ) }
						>
							{ __( 'Edytuj Grafik w Lokalizacji', 'pw-theme' ) }
						</ExternalLink>
					</p>
				</PanelBody>
			</InspectorControls>
			<ServerSideRender
				block="pw/schedule"
				attributes={ attributes }
				skipBlockSupportAttributes
				EmptyResponsePlaceholder={ EmptyGrafik }
			/>
		</div>
	);
}
