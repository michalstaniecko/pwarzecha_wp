/**
 * Pre-publish warning for an Aktualność without a featured image (#87). Informational only:
 * publishing is not blocked, the site shows the default photo instead.
 */
import { Notice } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { PluginPrePublishPanel, store as editorStore } from '@wordpress/editor';
import { __ } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';
import { shouldWarn } from './should-warn.js';

function NewsThumbnailWarning() {
	const warn = useSelect( ( select ) => {
		const editor = select( editorStore );
		return shouldWarn( {
			postType: editor.getCurrentPostType(),
			featuredMedia: editor.getEditedPostAttribute( 'featured_media' ),
		} );
	}, [] );
	if ( ! warn ) {
		return null;
	}

	return (
		<PluginPrePublishPanel
			name="pw-news-thumbnail"
			title={ __( 'Zdjęcie wyróżniające', 'pw-theme' ) }
			initialOpen
		>
			<Notice status="warning" isDismissible={ false }>
				{ __(
					'Wpis użyje domyślnego zdjęcia. Dodaj własne, żeby Aktualność była rozpoznawalna.',
					'pw-theme'
				) }
			</Notice>
		</PluginPrePublishPanel>
	);
}

registerPlugin( 'pw-news-thumbnail-warning', { render: NewsThumbnailWarning } );
