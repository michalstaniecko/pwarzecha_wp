/**
 * Editor of pw/site-nav (#78): pick the `wp_navigation` menu and the Kontakt page; the canvas
 * shows the server render (the menu JS does not run in the editor).
 */
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	ExternalLink,
	Notice,
	PanelBody,
	SelectControl,
} from '@wordpress/components';
import { useEntityRecords } from '@wordpress/core-data';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

import { menuEditUrl } from '../../shared/menu-edit-url.js';
import { recordOptions } from '../../shared/record-options.js';

const QUERY = {
	per_page: -1,
	status: 'publish',
	context: 'edit',
	_fields: 'id,title',
};

/**
 * @param {Object}                                                          props
 * @param {{menuRef?: number, menuSlug?: string, kontaktStronaId?: number}} props.attributes    Block attributes.
 * @param {(attrs: Object) => void}                                         props.setAttributes Attribute setter.
 */
export default function Edit( { attributes, setAttributes } ) {
	const { menuRef, menuSlug, kontaktStronaId } = attributes;
	const menus = useEntityRecords( 'postType', 'wp_navigation', QUERY );
	const pages = useEntityRecords( 'postType', 'page', QUERY );
	const toId = ( value ) => Number( value ) || undefined;

	return (
		<div { ...useBlockProps() }>
			<InspectorControls>
				<PanelBody title={ __( 'Menu', 'pw-theme' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Menu główne', 'pw-theme' ) }
						value={ menuRef ? String( menuRef ) : '' }
						options={ recordOptions( menus.records, {
							empty: __( '— Wybierz menu —', 'pw-theme' ),
						} ) }
						onChange={ ( value ) =>
							setAttributes( { menuRef: toId( value ) } )
						}
					/>
					{ menuRef ? (
						<p>
							<ExternalLink href={ menuEditUrl( menuRef ) }>
								{ __(
									'Edytuj menu w Edytorze witryny',
									'pw-theme'
								) }
							</ExternalLink>
						</p>
					) : null }
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Strona Kontakt', 'pw-theme' ) }
						help={ __(
							'Cel przycisku „Kontakt” na komputerze.',
							'pw-theme'
						) }
						value={
							kontaktStronaId ? String( kontaktStronaId ) : ''
						}
						options={ recordOptions( pages.records, {
							empty: __( '— Bez przycisku —', 'pw-theme' ),
						} ) }
						onChange={ ( value ) =>
							setAttributes( { kontaktStronaId: toId( value ) } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			{ ! menuRef && ! menuSlug && (
				<Notice status="warning" isDismissible={ false }>
					{ __(
						'Wybierz menu w ustawieniach bloku – bez niego widać tylko przyciski kontaktu.',
						'pw-theme'
					) }
				</Notice>
			) }
			<ServerSideRender block="pw/site-nav" attributes={ attributes } />
		</div>
	);
}
