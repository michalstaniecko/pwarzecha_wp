/**
 * The e2e blueprint seeds the site with the same command as `npm run seed` (#54, ADR 0011).
 */
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { test } from 'node:test';
import { BLUEPRINT } from './server.mjs';

const steps = JSON.parse( readFileSync( BLUEPRINT, 'utf8' ) ).steps;

test( 'blueprint runs `wp pw seed --force` once', () => {
	const seeds = steps.filter(
		( step ) => step.step === 'wp-cli' && /\bpw seed\b/.test( step.command )
	);
	assert.deepEqual(
		seeds.map( ( step ) => step.command ),
		[ 'wp pw seed --force' ]
	);
} );

test( 'seed runs after the theme and every plugin are active', () => {
	const seed = steps.findIndex( ( step ) => step.step === 'wp-cli' );
	const activations = steps
		.map( ( step, index ) =>
			step.step.startsWith( 'activate' ) ? index : -1
		)
		.filter( ( index ) => index >= 0 );
	assert.ok( activations.length > 0 );
	assert.ok( activations.every( ( index ) => index < seed ) );
} );

test( 'blueprint activates GTM4WP like every other environment (#83)', () => {
	const plugins = steps
		.filter( ( step ) => step.step === 'activatePlugin' )
		.map( ( step ) => step.pluginPath );
	assert.ok(
		plugins.includes(
			'duracelltomi-google-tag-manager/duracelltomi-google-tag-manager-for-wordpress.php'
		)
	);
} );

test( 'blueprint leaves WP Mail SMTP out: stage-only, its setup wizard redirect would hijack wp-admin', () => {
	// Activation sets a transient that redirects the next wp-admin request to the wizard.
	const plugins = steps
		.filter( ( step ) => step.step === 'activatePlugin' )
		.map( ( step ) => step.pluginPath );
	assert.ok(
		plugins.every( ( path ) => ! path.startsWith( 'wp-mail-smtp/' ) )
	);
} );

test( 'blueprint sets PHP_SELF to /index.php for front-end requests, as Apache does (#117)', () => {
	const write = steps.find(
		( step ) =>
			step.step === 'writeFile' &&
			step.path.startsWith( '/wordpress/wp-content/mu-plugins/' )
	);
	assert.ok( write, 'a mu-plugin written by the blueprint' );
	assert.match( write.data, /\$_SERVER\[ 'PHP_SELF' \] = '\/index\.php'/ );
} );
