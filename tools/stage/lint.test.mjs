// hadolint + shellcheck in `npm run lint` (#81): local binary, else Docker, else skipped with a warning.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { LINTERS, lintCommand } from './lint.mjs';

const [ hadolint, shellcheck ] = LINTERS;

test( 'lints the Dockerfile with hadolint and the shell scripts with shellcheck', () => {
	assert.equal( hadolint.name, 'hadolint' );
	assert.deepEqual( hadolint.files, [ 'Dockerfile' ] );
	assert.equal( shellcheck.name, 'shellcheck' );
	assert.deepEqual( shellcheck.files, [
		'docker/coolify/entrypoint.sh',
		'tools/stage/smoke.sh',
	] );
} );

test( 'a local binary wins', () => {
	assert.deepEqual(
		lintCommand( shellcheck, { binary: true, docker: true }, '/repo' ),
		[ 'shellcheck', 'docker/coolify/entrypoint.sh', 'tools/stage/smoke.sh' ]
	);
} );

test( 'without the binary: a throw-away container (--rm, repo mounted read-only, pinned image)', () => {
	const argv = lintCommand(
		hadolint,
		{ binary: false, docker: true },
		'/repo'
	);
	assert.deepEqual( argv.slice( 0, 3 ), [ 'docker', 'run', '--rm' ] );
	assert.ok( argv.includes( '/repo:/mnt:ro' ) );
	assert.deepEqual( argv.slice( -1 ), [ 'Dockerfile' ] );
	assert.match( argv.at( -2 ), /^hadolint\/hadolint:v\d/ );
} );

test( 'neither binary nor Docker: skipped (null)', () => {
	assert.equal(
		lintCommand( hadolint, { binary: false, docker: false }, '/repo' ),
		null
	);
} );
