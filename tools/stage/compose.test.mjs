// Stage Compose contract (#81, ADR 0006/0011): secrets only from Coolify variables, staging
// constants, persistent data limited to the database and uploads.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { parse } from 'yaml';

const root = fileURLToPath( new URL( '../../', import.meta.url ) );
const read = ( path ) => readFileSync( `${ root }${ path }`, 'utf8' );
const compose = parse( read( 'compose.yml' ) );
const wordpress = compose.services.wordpress;
const env = wordpress.environment;

test( 'wordpress is built from the Dockerfile, db is MariaDB 11.8 with a connect healthcheck', () => {
	assert.equal( wordpress.build.dockerfile ?? 'Dockerfile', 'Dockerfile' );
	assert.equal( compose.services.db.image, 'mariadb:11.8' );
	assert.ok( compose.services.db.healthcheck.test.includes( '--connect' ) );
	assert.equal( wordpress.depends_on.db.condition, 'service_healthy' );
} );

test( 'only the database and uploads are persistent (named volumes)', () => {
	assert.deepEqual( Object.keys( compose.volumes ).sort(), [
		'db-data',
		'uploads',
	] );
	assert.deepEqual( wordpress.volumes, [
		'uploads:/var/www/html/wp-content/uploads',
	] );
	assert.deepEqual( compose.services.db.volumes, [
		'db-data:/var/lib/mysql',
	] );
} );

test( 'WORDPRESS_CONFIG_EXTRA: staging, no file edits or mods, no core auto-updates', () => {
	const extra = env.WORDPRESS_CONFIG_EXTRA.replace( /\s+/g, ' ' );
	for ( const define of [
		"define( 'WP_ENVIRONMENT_TYPE', 'staging' );",
		"define( 'DISALLOW_FILE_EDIT', true );",
		"define( 'DISALLOW_FILE_MODS', true );",
		"define( 'WP_AUTO_UPDATE_CORE', false );",
	] ) {
		assert.ok( extra.includes( define ), define );
	}
} );

test( 'secrets come only from variables (no literal and no default value in the repo)', () => {
	const secret = /PASSWORD|_KEY|_SALT|TOKEN/;
	const all = {
		...env,
		...compose.services.db.environment,
	};
	// MARIADB_RANDOM_ROOT_PASSWORD is a flag: the root password is generated and never used.
	const names = Object.keys( all ).filter(
		( name ) =>
			secret.test( name ) && name !== 'MARIADB_RANDOM_ROOT_PASSWORD'
	);
	assert.ok( names.includes( 'WORDPRESS_AUTH_KEY' ) );
	assert.ok( names.includes( 'PW_PREVIEW_TOKEN' ) );
	for ( const name of names ) {
		assert.match(
			String( all[ name ] ),
			/^\$\{[A-Z0-9_]+(:\?[^}]*|:-)?\}$/,
			`${ name } must be \${VAR}, \${VAR:?…} or \${VAR:-}`
		);
	}
	const salts = [ 'AUTH', 'SECURE_AUTH', 'LOGGED_IN', 'NONCE' ].flatMap(
		( k ) => [ `WORDPRESS_${ k }_KEY`, `WORDPRESS_${ k }_SALT` ]
	);
	for ( const salt of salts ) {
		assert.ok( salt in env, salt );
	}
} );

test( 'compose.yml publishes no ports (Coolify proxies); compose.local.yml does', () => {
	assert.equal( wordpress.ports, undefined );
	const local = parse( read( 'compose.local.yml' ) );
	assert.ok( local.services.wordpress.ports.length > 0 );
} );

test( '.env.example names every variable the Compose files read, with no values', () => {
	const used = new Set(
		[ 'compose.yml', 'compose.local.yml' ].flatMap( ( file ) =>
			[ ...read( file ).matchAll( /\$\{([A-Z0-9_]+)/g ) ].map(
				( m ) => m[ 1 ]
			)
		)
	);
	const example = read( '.env.example' )
		.split( '\n' )
		.filter( ( line ) => /^[A-Z0-9_]+=/.test( line ) );
	const listed = new Set( example.map( ( line ) => line.split( '=' )[ 0 ] ) );
	for ( const name of used ) {
		assert.ok( listed.has( name ), `${ name } missing in .env.example` );
	}
	for ( const line of example ) {
		if ( /PASSWORD|_KEY|_SALT|TOKEN/.test( line ) ) {
			assert.match( line, /=$/, `${ line } must have no value` );
		}
	}
} );
