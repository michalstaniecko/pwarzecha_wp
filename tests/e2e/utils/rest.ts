/**
 * REST clean-up of the e2e specs: a spec deletes only what it created, never everything of a type
 * (shared site, tests/README.md).
 */
import type { RequestUtils } from '@wordpress/e2e-test-utils-playwright';

/**
 * Deletes the given items for good (`force`, skipping the trash).
 *
 * @param requestUtils REST client of the e2e-test-utils fixtures.
 * @param type         REST base of the post type, e.g. `pages` or `posts`.
 * @param ids          IDs of the items the spec created.
 */
export async function deleteByIds(
	requestUtils: RequestUtils,
	type: string,
	ids: readonly number[]
): Promise< void > {
	for ( const id of ids ) {
		await requestUtils.rest( {
			method: 'DELETE',
			path: `/wp/v2/${ type }/${ id }`,
			params: { force: true },
		} );
	}
}
