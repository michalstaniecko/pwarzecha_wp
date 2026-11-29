/**
 * Editor of pw/schedule (#71): server preview (ServerSideRender, same render.php, for the edited
 * page), or a Notice when it is empty: no Lokalizacja (mode `jedna`) or no Grafik rows
 * (`emptyMessage()`). Sidebar: mode, Lokalizacja (mode `jedna` only), offer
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
import { emptyMessage, grafikEditUrl } from './panel.js';

const LOKALIZACJE_QUERY = {
	per_page: 100,
	orderby: 'menu_order',
	order: 'asc',
	_fields: 'id,title',
};

/**
 * @param {Object}                  props
 * @param {Object}                  props.attributes    Block attributes.
 * @param {(attrs: Object) => void} props.setAttributes Attribute setter.
 * @param {{postId?: number}}       props.context       Block context.
 */
export default function Edit( { attributes, setAttributes, context } ) {
	const { tryb, lokalizacjaId, pokazLinkOferty } = attributes;
	const jedna = tryb === 'jedna';
	const postId = context?.postId;
	// Page Lokalizacje (panel „Lokalizacje i schema”), the fallback of mode `jedna`.
	const stronaLokalizacje = useSelect(
		( select ) =>
			jedna && postId
				? select( coreStore ).getEditedEntityRecord(
						'postType',
						'page',
						postId
					)?.meta?.pw_lokalizacja
				: undefined,
		[ jedna, postId ]
	);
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
				urlQueryArgs={ postId ? { post_id: postId } : undefined }
				EmptyResponsePlaceholder={ () => (
					<Notice status="warning" isDismissible={ false }>
						{ emptyMessage(
							tryb,
							lokalizacjaId,
							stronaLokalizacje
						) }
					</Notice>
				) }
			/>
		</div>
	);
}
