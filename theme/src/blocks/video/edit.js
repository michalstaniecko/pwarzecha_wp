/**
 * Editor of `pw/video` (#64): film ID or link, title and meta inline, thumbnail fetched
 * automatically into the media library (`pw/v1/youtube-thumbnail`) and replaceable. The preview
 * shows only our own thumbnail – the editor never loads YouTube either (ADR 0008).
 */
import apiFetch from '@wordpress/api-fetch';
import {
	BlockControls,
	InspectorControls,
	MediaReplaceFlow,
	PlainText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Dashicon,
	Notice,
	PanelBody,
	Placeholder,
	Spinner,
	TextControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { useEffect, useRef, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { mediaRecord } from '../../shared/media-record.js';
import { parseYoutubeId } from './youtube-id.js';

// Same text as PW_VIDEO_NOTE (theme/inc/helpers/video.php).
const NOTE =
	'Po kliknięciu film załaduje się z YouTube (Google), który może zapisać pliki cookie.';

/**
 * Fetches the thumbnail once per film while `miniaturaId` is 0.
 *
 * @param {string}                       youtubeId     Valid film ID or ''.
 * @param {number}                       miniaturaId   Current thumbnail.
 * @param {string}                       tytul         Film title (alt text).
 * @param {(attributes: Object) => void} setAttributes Block attribute setter.
 * @return {string} `idle` | `loading` | `fetched` | `error`.
 */
function useThumbnail( youtubeId, miniaturaId, tytul, setAttributes ) {
	const [ status, setStatus ] = useState( 'idle' );
	const requested = useRef( '' );

	useEffect( () => {
		if ( ! youtubeId || miniaturaId || requested.current === youtubeId ) {
			return;
		}
		requested.current = youtubeId;
		setStatus( 'loading' );
		apiFetch( {
			path: '/pw/v1/youtube-thumbnail',
			method: 'POST',
			data: { youtubeId, tytul },
		} )
			.then( ( { id } ) => {
				setAttributes( { miniaturaId: id } );
				setStatus( 'fetched' );
			} )
			.catch( () => setStatus( 'error' ) );
	}, [ youtubeId, miniaturaId, tytul, setAttributes ] );

	return status;
}

const STATUS_NOTICES = {
	loading: [ 'info', __( 'Pobieram miniaturę z YouTube…', 'pw-theme' ) ],
	fetched: [
		'success',
		__(
			'Miniatura pobrana z YouTube do Biblioteki mediów. Możesz ją podmienić przyciskiem „Zmień miniaturę”.',
			'pw-theme'
		),
	],
	error: [
		'warning',
		__(
			'Nie udało się pobrać miniatury. Wybierz własną przyciskiem „Zmień miniaturę”.',
			'pw-theme'
		),
	],
};

export default function Edit( { attributes, setAttributes } ) {
	const { youtubeId, tytul, meta, miniaturaId } = attributes;
	const [ typed, setTyped ] = useState( youtubeId );
	const blockProps = useBlockProps();
	const status = useThumbnail( youtubeId, miniaturaId, tytul, setAttributes );
	const image = useSelect(
		( select ) => mediaRecord( select, miniaturaId ),
		[ miniaturaId ]
	);

	const setFilm = ( value ) => {
		setTyped( value );
		const id = parseYoutubeId( value );
		if ( id && id !== youtubeId ) {
			// A new film gets its own thumbnail.
			setAttributes( { youtubeId: id, miniaturaId: 0 } );
		}
	};

	const idField = (
		<TextControl
			__next40pxDefaultSize
			label={ __( 'Link do filmu lub ID YouTube', 'pw-theme' ) }
			value={ typed }
			onChange={ setFilm }
			help={
				typed && ! parseYoutubeId( typed )
					? __(
							'To nie jest link do filmu YouTube ani 11-znakowe ID.',
							'pw-theme'
						)
					: undefined
			}
		/>
	);

	if ( ! youtubeId ) {
		return (
			<div { ...blockProps }>
				<Placeholder
					icon="video-alt3"
					label={ __( 'Film YouTube', 'pw-theme' ) }
					instructions={ __(
						'Wklej link do filmu (youtu.be, watch?v=, shorts/) lub jego ID. Na stronie film załaduje się dopiero po kliknięciu.',
						'pw-theme'
					) }
				>
					{ idField }
				</Placeholder>
			</div>
		);
	}

	const notice = STATUS_NOTICES[ status ];

	return (
		<div { ...blockProps }>
			<InspectorControls>
				<PanelBody title={ __( 'Film', 'pw-theme' ) }>
					{ idField }
				</PanelBody>
			</InspectorControls>
			<BlockControls group="other">
				<MediaReplaceFlow
					mediaId={ miniaturaId }
					allowedTypes={ [ 'image' ] }
					accept="image/*"
					name={ __( 'Zmień miniaturę', 'pw-theme' ) }
					onSelect={ ( media ) =>
						setAttributes( { miniaturaId: media.id } )
					}
				/>
			</BlockControls>
			{ notice && (
				<Notice
					key={ status }
					status={ notice[ 0 ] }
					isDismissible={ false }
				>
					{ status === 'loading' && <Spinner /> }
					{ notice[ 1 ] }
				</Notice>
			) }
			<figure className="sp-video">
				<div className="sp-video__play">
					{ image?.source_url && (
						<div className="sp-photo sp-photo--wide">
							<img src={ image.source_url } alt="" />
						</div>
					) }
					<span className="sp-video__icon">
						<Dashicon icon="controls-play" />
					</span>
				</div>
				<figcaption className="sp-video__caption">
					<PlainText
						className="sp-video__title"
						value={ tytul }
						onChange={ ( value ) =>
							setAttributes( { tytul: value } )
						}
						placeholder={ __( 'Tytuł filmu', 'pw-theme' ) }
						aria-label={ __( 'Tytuł filmu', 'pw-theme' ) }
					/>
					<PlainText
						className="sp-video__meta"
						value={ meta }
						onChange={ ( value ) =>
							setAttributes( { meta: value } )
						}
						placeholder={ __( 'np. 2:30', 'pw-theme' ) }
						aria-label={ __( 'Czas trwania', 'pw-theme' ) }
					/>
				</figcaption>
			</figure>
			<p className="sp-video-note">{ NOTE }</p>
		</div>
	);
}
