#!/usr/bin/env node
// hadolint (Dockerfile) and shellcheck (stage shell scripts) for `npm run lint` (#81).
// Local binary first, else a pinned image in a throw-away container (ADR 0015), else a warning.
import { spawnSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';

export const LINTERS = [
	{
		name: 'hadolint',
		image: 'hadolint/hadolint:v2.15.1',
		files: [ 'Dockerfile' ],
	},
	{
		name: 'shellcheck',
		image: 'koalaman/shellcheck:v0.11.0',
		files: [ 'docker/coolify/entrypoint.sh', 'tools/stage/smoke.sh' ],
	},
];

/**
 * @param {{name: string, image: string, files: string[]}} linter
 * @param {{binary: boolean, docker: boolean}}             available What is installed / running.
 * @param {string}                                         root      Repository root.
 * @return {string[]|null} argv to run, null when the linter has to be skipped.
 */
export function lintCommand( linter, available, root ) {
	if ( available.binary ) {
		return [ linter.name, ...linter.files ];
	}
	if ( available.docker ) {
		return [
			'docker',
			'run',
			'--rm',
			'--quiet',
			'-v',
			`${ root }:/mnt:ro`,
			'-w',
			'/mnt',
			'--entrypoint',
			linter.name,
			linter.image,
			...linter.files,
		];
	}
	return null;
}

function succeeds( cmd, args ) {
	const r = spawnSync( cmd, args, { stdio: 'ignore' } );
	return ! r.error && r.status === 0;
}

function main() {
	const root = fileURLToPath( new URL( '../../', import.meta.url ) );
	const docker = succeeds( 'docker', [ 'info' ] );
	let failed = false;
	for ( const linter of LINTERS ) {
		const binary = succeeds( linter.name, [ '--version' ] );
		const argv = lintCommand( linter, { binary, docker }, root );
		if ( ! argv ) {
			console.warn(
				`WARNING: ${ linter.name } skipped (no local binary, Docker not running).`
			);
			continue;
		}
		const r = spawnSync( argv[ 0 ], argv.slice( 1 ), {
			cwd: root,
			stdio: 'inherit',
		} );
		if ( r.status !== 0 ) {
			failed = true;
		} else {
			console.log(
				`${ linter.name }: OK (${ linter.files.join( ', ' ) })`
			);
		}
	}
	process.exit( failed ? 1 : 0 );
}

if ( process.argv[ 1 ] === fileURLToPath( import.meta.url ) ) {
	main();
}
