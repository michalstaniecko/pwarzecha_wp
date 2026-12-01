/**
 * Whether the pre-publish panel warns about a missing featured image (#87): only Aktualności
 * (`post`), and only when no featured image is set – the site then shows the default photo.
 *
 * @param {Object}  props
 * @param {string}  props.postType      Post type of the edited post.
 * @param {?number} props.featuredMedia Featured image attachment ID (0 / empty = none).
 * @return {boolean} True when the warning is shown.
 */
export function shouldWarn( { postType, featuredMedia } ) {
	return postType === 'post' && ! featuredMedia;
}
