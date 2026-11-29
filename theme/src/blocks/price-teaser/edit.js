/**
 * Editor of pw/price-teaser (#70): H2, sentence and link text inline (RichText without
 * formatting), Cennik page in the sidebar. The amount is previewed from the server
 * (ServerSideRender, same render.php), or a Notice when no Karnet has a price.
 */
import {
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import { Notice, PanelBody, SelectControl } from '@wordpress/components';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';
import { useHeadingId } from '../../shared/use-heading-id.js';
import { recordOptions } from '../../shared/record-options.js';
import './editor.css';

const PAGES_QUERY = {
	per_page: 100,
	status: 'publish',
	orderby: 'title',
	order: 'asc',
	_fields: 'id,title',
};

function NoKarnety() {
	return (
		<Notice status="warning" isDismissible={ false }>
			{ __(
				'Brak Karnetów z ceną – Teaser ceny nie pokaże się na stronie. Dodaj Karnety w „Karnety”.',
				'pw-theme'
			) }
		</Notice>
	);
}

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { tytul, tekst, linkTekst, linkStronaId, naglowekId } = attributes;
	useHeadingId( clientId, naglowekId, setAttributes );

	const pages = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords(
				'postType',
				'page',
				PAGES_QUERY
			),
		[]
	);
	const blockProps = useBlockProps( { className: 'sp-price-teaser' } );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Link do Cennika', 'pw-theme' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Strona Cennika', 'pw-theme' ) }
						value={ linkStronaId ? String( linkStronaId ) : '' }
						options={ recordOptions( pages, {
							empty: __(
								'Domyślnie: strona /cennik/',
								'pw-theme'
							),
							chosen: linkStronaId,
							/* translators: %d: page ID. */
							missing: __( 'Strona #%d', 'pw-theme' ),
						} ) }
						onChange={ ( value ) =>
							setAttributes( {
								linkStronaId: value
									? Number( value )
									: undefined,
							} )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<div className="sp-price-teaser__text">
					<RichText
						tagName="h2"
						className="sp-h2"
						id={ naglowekId || undefined }
						value={ tytul }
						allowedFormats={ [] }
						withoutInteractiveFormatting
						placeholder={ __( 'Tytuł (H2)', 'pw-theme' ) }
						onChange={ ( value ) =>
							setAttributes( { tytul: value } )
						}
					/>
					<RichText
						tagName="p"
						className="sp-lead"
						value={ tekst }
						allowedFormats={ [] }
						withoutInteractiveFormatting
						placeholder={ __(
							'Zdanie pod tytułem (opcjonalnie)',
							'pw-theme'
						) }
						onChange={ ( value ) =>
							setAttributes( { tekst: value } )
						}
					/>
				</div>
				<div className="sp-price-teaser__offer">
					<div className="pw-price-teaser__preview">
						<ServerSideRender
							block="pw/price-teaser"
							attributes={ { linkTekst: '' } }
							skipBlockSupportAttributes
							EmptyResponsePlaceholder={ NoKarnety }
						/>
					</div>
					<RichText
						tagName="span"
						className="sp-link"
						value={ linkTekst }
						allowedFormats={ [] }
						withoutInteractiveFormatting
						placeholder={ __( 'Tekst linku', 'pw-theme' ) }
						onChange={ ( value ) =>
							setAttributes( { linkTekst: value } )
						}
					/>
				</div>
			</div>
		</>
	);
}
