/**
 * Inspector of pw/company-data (#75), added through `editor.BlockEdit` (the block itself is
 * registered by WordPress: `supports.autoRegister`, server-rendered preview, `etykiety` toggle
 * generated from block.json). Field list with checkboxes and up/down arrows (`pola`) and the
 * „Edytuj Dane strony” link – values are never typed into the block.
 */
import { InspectorControls } from '@wordpress/block-editor';
import {
	Button,
	CheckboxControl,
	ExternalLink,
	Flex,
	FlexBlock,
	PanelBody,
} from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

import { DANE_STRONY_URL } from '../../shared/dane-strony-link.js';
import { fieldRows, moveField, toggleField } from './fields.js';

/**
 * Panel with the field list and the Dane strony link.
 *
 * @param {Object}                  props               Props.
 * @param {unknown}                 props.pola          `pola` attribute.
 * @param {(attrs: Object) => void} props.setAttributes Block setAttributes.
 */
function CompanyDataPanel( { pola, setAttributes } ) {
	const setPola = ( next ) => setAttributes( { pola: next } );
	return (
		<InspectorControls>
			<PanelBody title={ __( 'Pola', 'pw-theme' ) }>
				{ fieldRows( pola ).map( ( row ) => (
					<Flex key={ row.pole } align="center">
						<FlexBlock>
							<CheckboxControl
								__nextHasNoMarginBottom
								label={ row.etykieta }
								checked={ row.wlaczone }
								onChange={ () =>
									setPola( toggleField( pola, row.pole ) )
								}
							/>
						</FlexBlock>
						<Button
							size="small"
							icon="arrow-up-alt2"
							label={ sprintf(
								/* translators: %s: field name. */
								__( '%s wyżej', 'pw-theme' ),
								row.etykieta
							) }
							disabled={ ! row.wGore }
							accessibleWhenDisabled
							onClick={ () =>
								setPola( moveField( pola, row.pole, -1 ) )
							}
						/>
						<Button
							size="small"
							icon="arrow-down-alt2"
							label={ sprintf(
								/* translators: %s: field name. */
								__( '%s niżej', 'pw-theme' ),
								row.etykieta
							) }
							disabled={ ! row.wDol }
							accessibleWhenDisabled
							onClick={ () =>
								setPola( moveField( pola, row.pole, 1 ) )
							}
						/>
					</Flex>
				) ) }
				<p>
					{ __(
						'Wartości pochodzą z Danych strony; puste pola nie są pokazywane.',
						'pw-theme'
					) }
				</p>
				<ExternalLink href={ DANE_STRONY_URL }>
					{ __( 'Edytuj Dane strony', 'pw-theme' ) }
				</ExternalLink>
			</PanelBody>
		</InspectorControls>
	);
}

/**
 * `editor.BlockEdit` filter: the block's edit plus the panel, for pw/company-data only.
 *
 * @param {import("react").ComponentType<Object>} BlockEdit Original edit component.
 * @return {import("react").ComponentType<Object>} Edit component.
 */
export const withCompanyDataPanel = ( BlockEdit ) => ( props ) => {
	if ( props.name !== 'pw/company-data' ) {
		return <BlockEdit { ...props } />;
	}
	return (
		<>
			<BlockEdit { ...props } />
			<CompanyDataPanel
				pola={ props.attributes.pola }
				setAttributes={ props.setAttributes }
			/>
		</>
	);
};
