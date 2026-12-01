/**
 * Editor of pw/menu-list (#80): pick the `wp_navigation` menu and the column title; the canvas
 * shows the server render.
 */
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	ExternalLink,
	Notice,
	PanelBody,
	SelectControl,
	TextControl,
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
 * @param {Object}                                                props
 * @param {{menuRef?: number, menuSlug?: string, tytul?: string}} props.attributes    Block attributes.
 * @param {(attrs: Object) => void}                               props.setAttributes Attribute setter.
 */
export default function Edit( { attributes, setAttributes } ) {
	const { menuRef, menuSlug, tytul } = attributes;
	const menus = useEntityRecords( 'postType', 'wp_navigation', QUERY );

	return (
		<div { ...useBlockProps() }>
			<InspectorControls>
				<PanelBody title={ __( 'Menu', 'pw-theme' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Menu', 'pw-theme' ) }
						value={ menuRef ? String( menuRef ) : '' }
						options={ recordOptions( menus.records, {
							empty: __( '— Wybierz menu —', 'pw-theme' ),
						} ) }
						onChange={ ( value ) =>
							setAttributes( {
								menuRef: Number( value ) || undefined,
							} )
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
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Tytuł kolumny', 'pw-theme' ) }
						value={ tytul ?? '' }
						onChange={ ( value ) =>
							setAttributes( { tytul: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			{ ! menuRef && ! menuSlug && (
				<Notice status="warning" isDismissible={ false }>
					{ __(
						'Wybierz menu w ustawieniach bloku – bez niego kolumna jest pusta.',
						'pw-theme'
					) }
				</Notice>
			) }
			<ServerSideRender block="pw/menu-list" attributes={ attributes } />
		</div>
	);
}
