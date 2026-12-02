/**
 * `npm run test:lighthouse` (#94, ADR 0005): the budget of lighthouserc.json and how the runner
 * turns it into an `lhci autorun` against Playground or LHCI_URL_BASE.
 */
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { root } from '../playground/site.mjs';
import { CONFIG, autorunArgs, runs, target, urls } from './lighthouse.mjs';

const rc = JSON.parse(
	readFileSync( join( root, 'lighthouserc.json' ), 'utf8' )
);

test( 'lighthouserc.json: the ticket budget, errors only for performance and SEO', () => {
	const { assertions } = rc.ci.assert;
	assert.deepEqual( assertions[ 'categories:performance' ], [
		'error',
		{ minScore: 0.95 },
	] );
	assert.deepEqual( assertions[ 'categories:seo' ], [
		'error',
		{ minScore: 0.95 },
	] );
	assert.deepEqual( assertions[ 'categories:accessibility' ], [
		'warn',
		{ minScore: 1 },
	] );
	assert.deepEqual( assertions[ 'categories:best-practices' ], [
		'warn',
		{ minScore: 0.95 },
	] );
	assert.deepEqual( assertions[ 'total-blocking-time' ], [
		'warn',
		{ maxNumericValue: 200 },
	] );
	assert.deepEqual( assertions[ 'largest-contentful-paint' ], [
		'warn',
		{ maxNumericValue: 2500 },
	] );
	assert.equal( rc.ci.assert.preset, undefined );
} );

test( 'lighthouserc.json: SEO without is-crawlable – noindex outside production is intended (#83)', () => {
	// Playground and wp-env are `local`: meta robots, X-Robots-Tag and robots.txt say noindex, so
	// is-crawlable always scores 0 and SEO tops out at 0.69 (#119). Skipped, the audit leaves the
	// category score; the noindex itself is covered by the PHPUnit tests of #83.
	assert.deepEqual( rc.ci.collect.settings?.skipAudits, [ 'is-crawlable' ] );
} );

test( 'lighthouserc.json: home, Strona oferty Chorzów, Cennik and Kontakt, mobile, 1 run, reports on disk', () => {
	assert.deepEqual(
		rc.ci.collect.url.map( ( url ) => new URL( url ).pathname ),
		[
			'/',
			'/samoobrona-dla-dzieci-i-mlodziezy-chorzow/',
			'/cennik/',
			'/kontakt/',
		]
	);
	assert.equal( rc.ci.collect.numberOfRuns, 1 );
	// Mobile is Lighthouse's default: no preset, no formFactor override.
	assert.equal( rc.ci.collect.settings?.preset, undefined );
	assert.equal( rc.ci.collect.settings?.formFactor, undefined );
	assert.equal( rc.ci.upload.target, 'filesystem' );
	assert.match( rc.ci.upload.outputDir, /^\.lighthouseci\b/ );
	assert.equal( CONFIG, join( root, 'lighthouserc.json' ) );
} );

test( 'urls: the paths of the config on another origin', () => {
	assert.deepEqual(
		urls(
			[ 'http://127.0.0.1:9400/', 'http://127.0.0.1:9400/cennik/' ],
			'http://localhost:8888'
		),
		[ 'http://localhost:8888/', 'http://localhost:8888/cennik/' ]
	);
	assert.deepEqual(
		urls( [ 'http://127.0.0.1:9400/kontakt/' ], 'http://localhost:8888/' ),
		[ 'http://localhost:8888/kontakt/' ]
	);
} );

test( 'target: Playground on PW_PLAYGROUND_PORT unless LHCI_URL_BASE points elsewhere', () => {
	assert.deepEqual( target( {} ), { port: 9400 } );
	assert.deepEqual( target( { PW_PLAYGROUND_PORT: '9629' } ), {
		port: 9629,
	} );
	assert.deepEqual(
		target( {
			LHCI_URL_BASE: 'http://localhost:8888',
			PW_PLAYGROUND_PORT: '9629',
		} ),
		{ base: 'http://localhost:8888' }
	);
	assert.deepEqual( target( { LHCI_URL_BASE: '' } ), { port: 9400 } );
} );

test( 'runs: LHCI_RUNS overrides the single local run', () => {
	assert.equal( runs( {} ), undefined );
	assert.equal( runs( { LHCI_RUNS: '3' } ), 3 );
	assert.throws( () => runs( { LHCI_RUNS: 'three' } ), /LHCI_RUNS/ );
	assert.throws( () => runs( { LHCI_RUNS: '0' } ), /LHCI_RUNS/ );
} );

test( 'autorunArgs: the config, every URL, the runs and the Chrome flags', () => {
	assert.deepEqual(
		autorunArgs( {
			urls: [ 'http://a.test/', 'http://a.test/cennik/' ],
			runs: 3,
			chromeFlags: '--headless=new --no-sandbox',
		} ),
		[
			'autorun',
			`--config=${ CONFIG }`,
			'--collect.url=http://a.test/',
			'--collect.url=http://a.test/cennik/',
			'--collect.numberOfRuns=3',
			'--collect.settings.chromeFlags=--headless=new --no-sandbox',
		]
	);
	assert.deepEqual(
		autorunArgs( {
			urls: [ 'http://a.test/' ],
			chromeFlags: '--headless=new',
		} ),
		[
			'autorun',
			`--config=${ CONFIG }`,
			'--collect.url=http://a.test/',
			'--collect.settings.chromeFlags=--headless=new',
		]
	);
} );
