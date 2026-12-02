/**
 * Options of the Playground server for e2e (#118): Playwright runs 2 files at a time, so the site
 * answers with 6 PHP workers – the count Playground CLI recommends against file-lock deadlocks,
 * and more than its default on a 4-vCPU runner (cpus - 1 = 3).
 */
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { serverOptions } from './server.mjs';

test( 'server: 6 PHP workers whatever the CPU count, on the given port', () => {
	const options = serverOptions( { port: 9700 } );
	assert.equal( options.workers, 6 );
	assert.equal( options.port, 9700 );
	assert.equal( options.command, 'server' );
} );
