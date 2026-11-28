import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { test } from 'node:test';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath( new URL( '../..', import.meta.url ) );

/**
 * Loads webpack.config.js in a child process (wp-scripts reads the env once, at import).
 *
 * @param {Object} env Extra environment.
 * @return {string} Names of the configs, or throws with stderr.
 */
function loadConfig( env ) {
	return execFileSync(
		process.execPath,
		[
			'--input-type=module',
			'-e',
			"const { default: c } = await import( './webpack.config.js' ); console.log( c.map( ( x ) => x.name ?? '' ).join( ',' ) );",
		],
		{
			cwd: root,
			env: { ...process.env, WP_EXPERIMENTAL_MODULES: '', ...env },
			encoding: 'utf8',
			stdio: [ 'ignore', 'pipe', 'pipe' ],
		}
	);
}

test( 'webpack config refuses to build the facade as a classic script without --experimental-modules', () => {
	assert.throws(
		() => loadConfig( {} ),
		( error ) =>
			/facade.*--experimental-modules/s.test( String( error.stderr ) )
	);
} );

test( 'webpack config builds the facade with the module compiler', () => {
	assert.match( loadConfig( { WP_EXPERIMENTAL_MODULES: 'true' } ), /facade/ );
} );
