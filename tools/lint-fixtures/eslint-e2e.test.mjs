// Smoke test of the repo ESLint config for e2e specs (#114): e2e tests share one database
// (2 workers, #118), so a spec must delete only what it created. requestUtils.deleteAllPages()
// once removed the only published page and broke the styleguide screenshots that run later.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { fileURLToPath } from 'node:url';
import { ESLint } from 'eslint';

const cwd = fileURLToPath( new URL( '../../', import.meta.url ) );
const eslint = new ESLint( { cwd } );

async function ruleIds( code, filePath ) {
	const [ result ] = await eslint.lintText( code, { filePath } );
	return result.messages.map( ( m ) => m.ruleId );
}

for ( const method of [ 'deleteAllPages', 'deleteAllPosts' ] ) {
	test( `e2e spec: requestUtils.${ method }() is rejected`, async () => {
		const ids = await ruleIds(
			`export async function cleanup( requestUtils ) {\n\tawait requestUtils.${ method }();\n}\n`,
			'tests/e2e/lint-fixture.spec.ts'
		);
		assert.ok(
			ids.includes( 'no-restricted-properties' ),
			`expected no-restricted-properties, got ${ JSON.stringify( ids ) }`
		);
	} );
}

test( 'e2e spec: deleting one page by id passes', async () => {
	const ids = await ruleIds(
		"export async function cleanup( requestUtils, id ) {\n\tawait requestUtils.rest( { method: 'DELETE', path: `/wp/v2/pages/${ id }` } );\n}\n",
		'tests/e2e/lint-fixture.spec.ts'
	);
	assert.ok( ! ids.includes( 'no-restricted-properties' ) );
} );
