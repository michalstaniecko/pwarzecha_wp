/**
 * Editor of pw/reviews (#66): Opinie picked in the media modal (multiple selection, drag & drop
 * order in gallery mode), thumbnails with the alt under them, a warning for a missing alt
 * (skipped on the front end), move/remove buttons; `widoczne` and `wiecejTekst` in the panel.
 */
import {
	BlockControls,
	InspectorControls,
	MediaPlaceholder,
	MediaUpload,
	MediaUploadCheck,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	Notice,
	PanelBody,
	RangeControl,
	TextControl,
	ToolbarButton,
} from '@wordpress/components';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { __, _n, sprintf } from '@wordpress/i18n';
import { fromSelection, moveItem, removeItem, reviewItems } from './list.js';

const ALLOWED_MEDIA = [ 'image' ];

export default function Edit( { attributes, setAttributes } ) {
	const { obrazy, widoczne, wiecejTekst } = attributes;
	const records = useSelect(
		( select ) =>
			Object.fromEntries(
				obrazy.map( ( id ) => [
					id,
					select( coreStore ).getMedia( id, { context: 'view' } ),
				] )
			),
		[ obrazy ]
	);
	const items = reviewItems( obrazy, ( id ) => records[ id ] );
	const missing = items.filter( ( item ) => item.missingAlt ).length;
	const setObrazy = ( ids ) => setAttributes( { obrazy: ids } );
	const onSelect = ( selection ) => setObrazy( fromSelection( selection ) );
	const blockProps = useBlockProps();

	const inspector = (
		<InspectorControls>
			<PanelBody title={ __( 'Opinie', 'pw-theme' ) }>
				<RangeControl
					__next40pxDefaultSize
					label={ __( 'Widoczne przed „więcej”', 'pw-theme' ) }
					value={ widoczne }
					min={ 1 }
					max={ 12 }
					onChange={ ( value ) =>
						setAttributes( { widoczne: value ?? 6 } )
					}
				/>
				<TextControl
					__next40pxDefaultSize
					label={ __( 'Tekst przycisku', 'pw-theme' ) }
					value={ wiecejTekst }
					onChange={ ( value ) =>
						setAttributes( { wiecejTekst: value } )
					}
				/>
			</PanelBody>
		</InspectorControls>
	);

	if ( obrazy.length === 0 ) {
		return (
			<div { ...blockProps }>
				{ inspector }
				<MediaPlaceholder
					icon="format-quote"
					labels={ {
						title: __( 'Opinie', 'pw-theme' ),
						instructions: __(
							'Wybierz zrzuty Opinii. Alt każdej grafiki musi zawierać pełną treść Opinii.',
							'pw-theme'
						),
					} }
					allowedTypes={ ALLOWED_MEDIA }
					accept="image/*"
					multiple
					gallery
					onSelect={ onSelect }
				/>
			</div>
		);
	}

	return (
		<div { ...blockProps }>
			{ inspector }
			<BlockControls group="other">
				<MediaUploadCheck>
					<MediaUpload
						allowedTypes={ ALLOWED_MEDIA }
						multiple
						gallery
						value={ obrazy }
						onSelect={ onSelect }
						render={ ( { open } ) => (
							<ToolbarButton onClick={ open }>
								{ __( 'Wybierz i sortuj', 'pw-theme' ) }
							</ToolbarButton>
						) }
					/>
				</MediaUploadCheck>
			</BlockControls>
			{ missing > 0 && (
				<Notice status="warning" isDismissible={ false }>
					{ sprintf(
						/* translators: %d: number of Opinie without alt. */
						_n(
							'%d Opinia nie ma tekstu alternatywnego i nie pokaże się na stronie. Uzupełnij alt w Bibliotece mediów.',
							'%d Opinie nie mają tekstu alternatywnego i nie pokażą się na stronie. Uzupełnij alt w Bibliotece mediów.',
							missing,
							'pw-theme'
						),
						missing
					) }
				</Notice>
			) }
			<ol className="pw-reviews-editor">
				{ items.map( ( item, index ) => {
					const media = records[ item.id ];
					const src =
						media?.media_details?.sizes?.medium?.source_url ??
						media?.source_url;
					return (
						<li
							key={ item.id }
							className={
								item.missingAlt
									? 'pw-reviews-editor__item is-missing-alt'
									: 'pw-reviews-editor__item'
							}
						>
							{ src && <img src={ src } alt="" /> }
							<p className="pw-reviews-editor__alt">
								{ item.missingAlt &&
									__( 'Brak alt – pominięta', 'pw-theme' ) }
								{ ! item.missingAlt && item.alt }
								{ ! item.loaded &&
									__( 'Wczytywanie…', 'pw-theme' ) }
							</p>
							<div className="pw-reviews-editor__actions">
								<Button
									size="small"
									icon="arrow-left-alt2"
									label={ __( 'Wcześniej', 'pw-theme' ) }
									disabled={ index === 0 }
									onClick={ () =>
										setObrazy(
											moveItem( obrazy, item.id, -1 )
										)
									}
								/>
								<Button
									size="small"
									icon="arrow-right-alt2"
									label={ __( 'Później', 'pw-theme' ) }
									disabled={ index === obrazy.length - 1 }
									onClick={ () =>
										setObrazy(
											moveItem( obrazy, item.id, 1 )
										)
									}
								/>
								<Button
									size="small"
									icon="no-alt"
									isDestructive
									label={ __( 'Usuń z listy', 'pw-theme' ) }
									onClick={ () =>
										setObrazy(
											removeItem( obrazy, item.id )
										)
									}
								/>
							</div>
						</li>
					);
				} ) }
			</ol>
		</div>
	);
}
