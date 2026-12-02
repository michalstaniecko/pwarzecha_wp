/**
 * Playwright reporters per environment (#45): annotations + blob in GitHub Actions (blob for a later
 * `merge-reports` of shards), HTML for the failure artifact, `list` locally. Workers and the
 * `serial` project (#118).
 */
import { test } from 'node:test';
import assert from 'node:assert/strict';
import path from 'node:path';

/**
 * @param {Record<string, string|undefined>} env Variables set while the config loads.
 * @return {Promise<Object>} The Playwright config.
 */
async function loadConfig( env ) {
	const saved = { ...process.env };
	Object.assign( process.env, env );
	for ( const [ key, value ] of Object.entries( env ) ) {
		if ( value === undefined ) {
			delete process.env[ key ];
		}
	}
	try {
		const { default: config } = await import(
			`../../playwright.config.ts?${ JSON.stringify( env ) }`
		);
		return config;
	} finally {
		process.env = saved;
	}
}

/**
 * @param {Record<string, string|undefined>} env Variables set while the config loads.
 * @return {Promise<string[]>} Reporter names.
 */
async function reporters( env ) {
	const config = await loadConfig( env );
	return config.reporter.map( ( [ name ] ) => name );
}

test( 'playwright.config: GitHub Actions gets annotations, blob and HTML', async () => {
	assert.deepEqual(
		await reporters( { CI: 'true', GITHUB_ACTIONS: 'true' } ),
		[ 'blob', 'github', 'html' ]
	);
} );

test( 'playwright.config: other CI (Playwright container locally) and the host', async () => {
	assert.deepEqual(
		await reporters( { CI: 'true', GITHUB_ACTIONS: undefined } ),
		[ 'blob', 'html' ]
	);
	assert.deepEqual(
		await reporters( { CI: undefined, GITHUB_ACTIONS: undefined } ),
		[ 'list' ]
	);
} );

/** Specs that change global state of the shared site (#118). */
const SERIAL = [
	'news.spec.ts',
	'permalinks.spec.ts',
	'schema.spec.ts',
	'seed.spec.ts',
	'szablon-oferty.spec.ts',
];

/**
 * @param {Object} project Playwright project.
 * @param {string} file    Spec path relative to tests/e2e/.
 * @return {boolean} Whether the project picks the file (testMatch / testIgnore as globs).
 */
function projectRunsFile( project, file ) {
	const globs = ( value ) => [ value ?? [] ].flat();
	const match = ( glob ) => path.matchesGlob( file, glob );
	const included =
		project.testMatch === undefined ||
		globs( project.testMatch ).some( match );
	return included && ! globs( project.testIgnore ).some( match );
}

test( 'playwright.config: 2 workers, specs of the shared state in `serial` after the rest', async () => {
	for ( const env of [
		{ CI: 'true', PW_VISUAL: '1' },
		{ CI: undefined, PW_VISUAL: undefined },
	] ) {
		const config = await loadConfig( env );
		assert.equal( config.workers, 2 );
		assert.equal( config.fullyParallel, false );

		const serial = config.projects.find( ( p ) => p.name === 'serial' );
		const others = config.projects.filter( ( p ) => p !== serial );
		assert.equal( serial.workers, 1 );
		assert.deepEqual(
			serial.dependencies,
			others.map( ( p ) => p.name )
		);
		for ( const file of SERIAL ) {
			assert.ok( projectRunsFile( serial, file ), file );
			for ( const project of others ) {
				assert.ok(
					! projectRunsFile( project, file ),
					`${ project.name }: ${ file }`
				);
			}
		}
		for ( const file of [ 'smoke.spec.ts', 'front/site-nav.spec.ts' ] ) {
			assert.ok( ! projectRunsFile( serial, file ), file );
			assert.ok( projectRunsFile( config.projects[ 0 ], file ), file );
		}
	}
} );
