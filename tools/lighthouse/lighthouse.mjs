#!/usr/bin/env node
/**
 * Lighthouse CI (#94, ADR 0005): `npm run test:lighthouse` = build → Playground with the e2e
 * blueprint and the full seed → `lhci autorun` with lighthouserc.json → stop.
 *
 *   LHCI_RUNS=3          runs per URL (median; CI), default 1 from lighthouserc.json
 *   LHCI_URL_BASE=…      measure another running site instead (e.g. wp-env dev,
 *                        http://localhost:8888, MariaDB); no Playground is started
 *   PW_PLAYGROUND_PORT   Playground port (default 9400)
 *
 * Chrome is Playwright's Chromium unless CHROME_PATH is set. Reports: .lighthouseci/ (not in git).
 * Playground (PHP-wasm, SQLite) answers slower than production, so the score is a regression
 * budget, not a production measurement.
 */
import { spawn } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { root } from '../playground/site.mjs';

export const CONFIG = join( root, 'lighthouserc.json' );

/**
 * @param {string[]} configured URLs of lighthouserc.json.
 * @param {string}   base       Origin (and optional trailing slash) of the measured site.
 * @return {string[]} The same paths on `base`.
 */
export function urls( configured, base ) {
	return configured.map( ( url ) => {
		const { pathname, search } = new URL( url );
		return new URL( pathname + search, base ).href;
	} );
}

/**
 * @param {Object} env Environment.
 * @return {{base: string}|{port: number}} Site to measure: LHCI_URL_BASE or a Playground port.
 */
export function target( env ) {
	if ( env.LHCI_URL_BASE ) {
		return { base: env.LHCI_URL_BASE };
	}
	return { port: Number( env.PW_PLAYGROUND_PORT || 9400 ) };
}

/**
 * @param {Object} env Environment.
 * @return {number|undefined} LHCI_RUNS, undefined = lighthouserc.json.
 */
export function runs( env ) {
	if ( env.LHCI_RUNS === undefined || env.LHCI_RUNS === '' ) {
		return undefined;
	}
	const value = Number( env.LHCI_RUNS );
	if ( ! Number.isInteger( value ) || value < 1 ) {
		throw new Error(
			`LHCI_RUNS must be a positive integer, got "${ env.LHCI_RUNS }".`
		);
	}
	return value;
}

/**
 * @param {Object}   options
 * @param {string[]} options.urls        URLs to measure.
 * @param {number}   [options.runs]      Runs per URL.
 * @param {string}   options.chromeFlags Chrome flags.
 * @return {string[]} Arguments of `lhci`.
 */
export function autorunArgs( { urls: list, runs: count, chromeFlags } ) {
	return [
		'autorun',
		`--config=${ CONFIG }`,
		...list.map( ( url ) => `--collect.url=${ url }` ),
		...( count ? [ `--collect.numberOfRuns=${ count }` ] : [] ),
		`--collect.settings.chromeFlags=${ chromeFlags }`,
	];
}

if ( process.argv[ 1 ] === import.meta.filename ) {
	const site = target( process.env );
	const count = runs( process.env );
	let stop = async () => {};
	let base = site.base;
	if ( ! base ) {
		const { startServer } = await import( '../playground/server.mjs' );
		const server = await startServer( { port: site.port } );
		base = server.url;
		stop = server.stop;
	}
	let status = 1;
	try {
		const env = { ...process.env };
		if ( ! env.CHROME_PATH ) {
			const { chromium } = await import( '@playwright/test' );
			env.CHROME_PATH = chromium.executablePath();
		}
		const rc = JSON.parse( readFileSync( CONFIG, 'utf8' ) );
		// Root in the CI container: Chrome refuses to start sandboxed.
		const chromeFlags = [
			'--headless=new',
			...( process.getuid?.() === 0 ? [ '--no-sandbox' ] : [] ),
		].join( ' ' );
		console.log( `Lighthouse on ${ base }` );
		// Async: the Playground server lives in this process and must keep answering.
		const lhci = spawn(
			join( root, 'node_modules/.bin/lhci' ),
			autorunArgs( {
				urls: urls( rc.ci.collect.url, base ),
				runs: count,
				chromeFlags,
			} ),
			{ cwd: root, env, stdio: 'inherit' }
		);
		status = await new Promise( ( resolve ) =>
			lhci.on( 'close', ( code ) => resolve( code ?? 1 ) )
		);
	} finally {
		await stop();
	}
	process.exit( status );
}
