/**
 * Editor of pw/locations (#72): mode, Lokalizacja (mode `jedna` only), map and film toggles; the
 * canvas shows the server render. The facade module does not run in the editor, so the preview
 * never swaps in the Google iframe (ADR 0008).
 */
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	Notice,
	PanelBody,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';
import { useEntityRecords } from '@wordpress/core-data';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

import { recordOptions } from '../../shared/record-options.js';
import { emptyMessage } from './options.js';

const QUERY = {
	per_page: -1,
	status: 'publish',
	orderby: 'menu_order',
	order: 'asc',
	context: 'edit',
	_fields: 'id,title',
};

/**
 * @param {Object}                  props
 * @param {Object}                  props.attributes    Block attributes.
 * @param {(attrs: Object) => void} props.setAttributes Attribute setter.
 * @param {{postId?: number}}       props.context       Block context.
 */
export default function Edit( { attributes, setAttributes, context } ) {
	const { tryb, lokalizacjaId, pokazMape, pokazFilm } = attributes;
	const lokalizacje = useEntityRecords( 'postType', 'lokalizacja', QUERY );
	const jedna = tryb !== 'wszystkie';

	return (
		<div { ...useBlockProps() }>
			<InspectorControls>
				<PanelBody title={ __( 'Lokalizacja', 'pw-theme' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Tryb', 'pw-theme' ) }
						value={ jedna ? 'jedna' : 'wszystkie' }
						options={ [
							{
								label: __( 'Jedna Lokalizacja', 'pw-theme' ),
								value: 'jedna',
							},
							{
								label: __(
									'Wszystkie Lokalizacje',
									'pw-theme'
								),
								value: 'wszystkie',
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
							help={ __(
								'Domyślnie pierwsza z Lokalizacji strony (panel „Lokalizacje i schema”).',
								'pw-theme'
							) }
							value={
								lokalizacjaId ? String( lokalizacjaId ) : ''
							}
							options={ recordOptions( lokalizacje.records, {
								empty: __(
									'— Z Lokalizacji strony —',
									'pw-theme'
								),
							} ) }
							onChange={ ( value ) =>
								setAttributes( {
									lokalizacjaId: Number( value ) || undefined,
								} )
							}
						/>
					) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Pokaż mapę', 'pw-theme' ) }
						help={ __(
							'Przycisk „Pokaż mapę” na podglądzie; mapa Google ładuje się dopiero po kliknięciu.',
							'pw-theme'
						) }
						checked={ !! pokazMape }
						onChange={ ( value ) =>
							setAttributes( { pokazMape: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Pokaż film Lokalizacji', 'pw-theme' ) }
						help={
							jedna
								? undefined
								: __(
										'Film jest dostępny tylko w trybie „Jedna Lokalizacja”.',
										'pw-theme'
									)
						}
						checked={ jedna && !! pokazFilm }
						disabled={ ! jedna }
						onChange={ ( value ) =>
							setAttributes( { pokazFilm: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<ServerSideRender
				block="pw/locations"
				attributes={ attributes }
				urlQueryArgs={
					context?.postId ? { post_id: context.postId } : undefined
				}
				EmptyResponsePlaceholder={ () => (
					<Notice status="warning" isDismissible={ false }>
						{ emptyMessage( tryb, lokalizacjaId ) }
					</Notice>
				) }
			/>
		</div>
	);
}
