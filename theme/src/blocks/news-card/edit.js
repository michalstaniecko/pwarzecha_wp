/**
 * Editor of pw/news-card (#73): server preview of the card for the post from the loop context.
 */
import { useBlockProps } from '@wordpress/block-editor';
import ServerSideRender from '@wordpress/server-side-render';

/**
 * @param {Object}            props
 * @param {{postId?: number}} props.context Block context from `core/post-template`.
 */
export default function Edit( { context } ) {
	return (
		<div { ...useBlockProps() }>
			<ServerSideRender
				block="pw/news-card"
				urlQueryArgs={ { post_id: context.postId } }
			/>
		</div>
	);
}
