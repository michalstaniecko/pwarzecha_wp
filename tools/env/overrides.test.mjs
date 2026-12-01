import { test } from 'node:test';
import assert from 'node:assert/strict';
import { checkOverrides, WP_ARGS } from './overrides.mjs';

/**
 * Fake `wp` runner: records the argv and answers with the given result.
 *
 * @param {{code?: number, stdout?: string}} result
 */
function fakeRun( result ) {
	const calls = [];
	const run = async ( argv ) => {
		calls.push( argv );
		return { code: 0, stdout: '', ...result };
	};
	return { run, calls };
}

const quiet = { log: () => {}, error: () => {} };

test( 'counts the templates and parts saved from the Site Editor with WP-CLI', async () => {
	const { run, calls } = fakeRun( { stdout: '0\n' } );
	await checkOverrides( { run, console: quiet } );
	assert.deepEqual( calls, [
		[
			'post',
			'list',
			'--post_type=wp_template,wp_template_part',
			'--format=count',
		],
	] );
	assert.deepEqual( calls[ 0 ], WP_ARGS );
} );

test( 'passes (0) when nothing is overridden', async () => {
	const { run } = fakeRun( { stdout: '0\n' } );
	assert.equal( await checkOverrides( { run, console: quiet } ), 0 );
} );

test( 'fails (1) and says how many when the Site Editor overrides a file', async () => {
	const errors = [];
	const { run } = fakeRun( { stdout: '2\n' } );
	const code = await checkOverrides( {
		run,
		console: { log: () => {}, error: ( msg ) => errors.push( msg ) },
	} );
	assert.equal( code, 1 );
	assert.match( errors.join( '\n' ), /2/ );
} );

test( 'reads the count from the last line (wp-env prints its own lines first)', async () => {
	const { run } = fakeRun( {
		stdout: "ℹ Starting 'wp post list' on the cli container.\n\n3\n✔ Ran `wp post list` in 'cli'. (in 1s 2ms)\n",
	} );
	assert.equal( await checkOverrides( { run, console: quiet } ), 1 );
} );

test( 'fails (1) when WP-CLI fails or prints no number', async () => {
	assert.equal(
		await checkOverrides( {
			run: fakeRun( { code: 1, stdout: '' } ).run,
			console: quiet,
		} ),
		1
	);
	assert.equal(
		await checkOverrides( {
			run: fakeRun( { stdout: 'Error: no database\n' } ).run,
			console: quiet,
		} ),
		1
	);
} );
