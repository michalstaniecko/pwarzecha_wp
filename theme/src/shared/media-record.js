/**
 * Media Library record for block editors: the `postType` / `attachment` entity of
 * `@wordpress/core-data` (replaces the `getMedia` selector, deprecated since WP 6.9). The REST
 * shape is the same (`/wp/v2/media`): `source_url`, `alt_text`, `media_details.sizes`.
 * Pure (Vitest, no DOM).
 */

/**
 * @param {(store: string) => Object} select `select` from `useSelect`.
 * @param {number}                    id     Attachment ID (0 = none).
 * @param {Object|undefined}          query  REST query, e.g. `{ context: 'view' }`.
 * @return {Object|null} Record, or null when there is no ID or it is not resolved yet.
 */
export function mediaRecord( select, id, query ) {
	if ( ! Number.isInteger( id ) || id <= 0 ) {
		return null;
	}
	return (
		select( 'core' ).getEntityRecord(
			'postType',
			'attachment',
			id,
			query
		) ?? null
	);
}
