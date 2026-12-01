#!/usr/bin/env node
/**
 * `npm run check:overrides` (#85, ADR 0003): templates and template parts live in files
 * (`theme/templates`, `theme/parts`). Saving one in the Site Editor stores a `wp_template` /
 * `wp_template_part` post that silently wins over the file, so theme updates stop showing.
 * Counts those posts in the dev instance (`wp-env run cli wp …`); exit 1 when there are any
 * or when WP-CLI gives no count.
 */
import { spawn } from 'node:child_process';
import { fileURLToPath } from 'node:url';

/** `wp` arguments: overrides of any template or part. */
export const WP_ARGS = [
	'post',
	'list',
	'--post_type=wp_template,wp_template_part',
	'--format=count',
];

/**
 * @param {Object}                                                      options
 * @param {(argv: string[]) => Promise<{code: number, stdout: string}>} options.run     Runs `wp <argv>`.
 * @param {{log: (msg: string) => void, error: (msg: string) => void}}  options.console Output.
 * @return {Promise<number>} Exit code: 0 = no overrides.
 */
export async function checkOverrides( { run, console: out } ) {
	const { code, stdout } = await run( WP_ARGS );
	const count = stdout
		.split( '\n' )
		.map( ( line ) => line.trim() )
		.filter( ( line ) => /^\d+$/.test( line ) )
		.pop();
	if ( code !== 0 || count === undefined ) {
		out.error(
			`check:overrides: WP-CLI gave no count (exit ${ code }). Is the dev instance running (npm run env:start)?`
		);
		return 1;
	}
	if ( Number( count ) > 0 ) {
		out.error(
			`check:overrides: ${ count } template(s)/part(s) overridden in the Site Editor (wp_template, wp_template_part). ` +
				'Copy the change into theme/templates or theme/parts, then reset it in the Site Editor (Templates → … → Reset).'
		);
		return 1;
	}
	out.log( 'check:overrides: no Site Editor overrides.' );
	return 0;
}

/**
 * `wp <argv>` in the dev instance with stdout captured (stderr passes through).
 *
 * @param {string[]} argv `wp` arguments.
 * @return {Promise<{code: number, stdout: string}>} Exit code and output.
 */
function wpEnvRun( argv ) {
	return new Promise( ( resolve, reject ) => {
		const child = spawn( 'npx', [ 'wp-env', 'run', 'cli', 'wp', ...argv ], {
			cwd: fileURLToPath( new URL( '../../', import.meta.url ) ),
			stdio: [ 'ignore', 'pipe', 'inherit' ],
		} );
		let stdout = '';
		child.stdout.on( 'data', ( chunk ) => ( stdout += chunk ) );
		child.on( 'error', reject );
		child.on( 'exit', ( code ) => resolve( { code: code ?? 1, stdout } ) );
	} );
}

if ( process.argv[ 1 ] === fileURLToPath( import.meta.url ) ) {
	process.exitCode = await checkOverrides( { run: wpEnvRun, console } );
}
