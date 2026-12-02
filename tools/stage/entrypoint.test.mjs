// Stage image entrypoint (#81, ADR 0006/0011): docker/coolify/entrypoint.sh sourced in bash with
// fake `wp`/`php` on PATH and temp dirs in place of /opt/pw, /var/www/html and /usr/src/wordpress.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import {
	chmodSync,
	existsSync,
	mkdirSync,
	mkdtempSync,
	readFileSync,
	rmSync,
	writeFileSync,
} from 'node:fs';
import { tmpdir } from 'node:os';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const ENTRYPOINT = fileURLToPath(
	new URL( '../../docker/coolify/entrypoint.sh', import.meta.url )
);

/**
 * Temp sandbox: fake binaries, a call log and the three directories the entrypoint works on.
 *
 * @param {import('node:test').TestContext} t
 */
function sandbox( t ) {
	const dir = mkdtempSync( join( tmpdir(), 'pw-entrypoint-' ) );
	t.after( () => rmSync( dir, { recursive: true, force: true } ) );
	const bin = join( dir, 'bin' );
	mkdirSync( bin );
	const box = {
		dir,
		log: join( dir, 'calls.log' ),
		opt: join( dir, 'opt' ),
		root: join( dir, 'html' ),
		src: join( dir, 'src' ),
		/**
		 * Writes a fake executable. The body gets "$*" in $args; every call is logged as `name args`.
		 *
		 * @param {string} name
		 * @param {string} body Bash run after logging (default: exit 0).
		 */
		fake( name, body = 'exit 0' ) {
			const file = join( bin, name );
			writeFileSync(
				file,
				`#!/usr/bin/env bash\nargs="$*"\necho "${ name } $args" >> "${ box.log }"\n${ body }\n`
			);
			chmodSync( file, 0o755 );
		},
		/** @param {Record<string, string>} files Path relative to the sandbox → content. */
		files( files ) {
			for ( const [ path, content ] of Object.entries( files ) ) {
				const file = join( dir, path );
				mkdirSync( dirname( file ), { recursive: true } );
				writeFileSync( file, content );
			}
		},
		read( path ) {
			return readFileSync( join( dir, path ), 'utf8' );
		},
		exists( path ) {
			return existsSync( join( dir, path ) );
		},
		calls() {
			return existsSync( box.log )
				? readFileSync( box.log, 'utf8' )
						.trim()
						.split( '\n' )
						.filter( Boolean )
				: [];
		},
		/**
		 * Sources the entrypoint (without running main) and runs `script` in the same bash.
		 *
		 * @param {string}                 script
		 * @param {Record<string, string>} env
		 */
		run( script, env = {} ) {
			const r = spawnSync(
				'bash',
				[
					'-c',
					`set -Eeuo pipefail; source "${ ENTRYPOINT }"; ${ script }`,
				],
				{
					encoding: 'utf8',
					env: {
						PATH: `${ bin }:${ process.env.PATH }`,
						HOME: dir,
						PW_OPT: box.opt,
						WP_ROOT: box.root,
						WP_SRC: box.src,
						PW_DB_INTERVAL: '0',
						...env,
					},
				}
			);
			return { code: r.status, out: r.stdout, err: r.stderr };
		},
	};
	mkdirSync( box.opt );
	mkdirSync( box.root );
	mkdirSync( box.src );
	return box;
}

test( 'seed: exit 0 means seeded, start continues', ( t ) => {
	const box = sandbox( t );
	box.fake( 'wp' );
	const r = box.run( 'pw_seed' );
	assert.equal( r.code, 0, r.err );
	assert.match( box.calls()[ 0 ], /^wp .*pw seed$/ );
	assert.doesNotMatch( box.calls()[ 0 ], /--force/ );
} );

test( 'seed: exit 1 (non-empty database) skips the seed without failing the start', ( t ) => {
	const box = sandbox( t );
	box.fake( 'wp', 'exit 1' );
	const r = box.run( 'pw_seed' );
	assert.equal( r.code, 0, r.err );
	assert.match( r.err, /skip/i );
} );

test( 'seed: any other non-zero exit fails the start with that code', ( t ) => {
	const box = sandbox( t );
	box.fake( 'wp', 'exit 255' );
	const r = box.run( 'pw_seed; echo after' );
	assert.equal( r.code, 255 );
	assert.doesNotMatch( r.out, /after/ );
} );

const INSTALL_ENV = {
	PW_SITE_URL: 'http://localhost:8080',
	PW_SITE_TITLE: 'Stage',
	PW_ADMIN_USER: 'zleceniodawca',
	PW_ADMIN_EMAIL: 'admin@example.com',
	PW_ADMIN_PASSWORD: 'secret',
};

const NOT_INSTALLED =
	'[ "$args" = "--path=$WP_ROOT --allow-root core is-installed" ] && exit 1; exit 0';

/**
 * Calls without the common `--path=… --allow-root` prefix.
 *
 * @param {ReturnType<typeof sandbox>} box
 */
function wpCalls( box ) {
	return box
		.calls()
		.map( ( call ) => call.replace( / --path=\S+ --allow-root/, '' ) );
}

test( 'empty database: installs core with /aktualnosci/%postname%/ permalinks (ADR 0016), activates the theme and every shipped plugin, migrates, seeds', ( t ) => {
	const box = sandbox( t );
	box.files( {
		'opt/plugins/wordpress-seo/wp-seo.php': '<?php',
		'opt/plugins/another-plugin/another-plugin.php': '<?php',
	} );
	box.fake( 'wp', NOT_INSTALLED );
	const r = box.run( 'pw_setup_site', INSTALL_ENV );
	assert.equal( r.code, 0, r.err );
	assert.deepEqual( wpCalls( box ), [
		'wp core is-installed',
		'wp core install --url=http://localhost:8080 --title=Stage --admin_user=zleceniodawca --admin_email=admin@example.com --admin_password=secret --skip-email',
		'wp rewrite structure /aktualnosci/%postname%/',
		'wp theme activate pw-theme',
		'wp plugin activate another-plugin wordpress-seo',
		'wp pw migrate',
		'wp pw seed',
	] );
} );

test( 'empty database without shipped plugins: no plugin activation', ( t ) => {
	const box = sandbox( t );
	box.fake( 'wp', NOT_INSTALLED );
	const r = box.run( 'pw_setup_site', INSTALL_ENV );
	assert.equal( r.code, 0, r.err );
	assert.ok( ! wpCalls( box ).some( ( c ) => c.startsWith( 'wp plugin' ) ) );
} );

test( 'empty database without admin credentials: fails before installing', ( t ) => {
	const box = sandbox( t );
	box.fake( 'wp', NOT_INSTALLED );
	const r = box.run( 'pw_setup_site', {
		...INSTALL_ENV,
		PW_ADMIN_PASSWORD: '',
	} );
	assert.notEqual( r.code, 0 );
	assert.match( r.err, /PW_ADMIN_PASSWORD/ );
	assert.deepEqual( wpCalls( box ), [ 'wp core is-installed' ] );
} );

test( 'installed site: only migrations run, no install, no seed', ( t ) => {
	const box = sandbox( t );
	box.files( { 'opt/plugins/wordpress-seo/wp-seo.php': '<?php' } );
	box.fake( 'wp' );
	const r = box.run( 'pw_setup_site' );
	assert.equal( r.code, 0, r.err );
	assert.deepEqual( wpCalls( box ), [
		'wp core is-installed',
		'wp pw migrate',
	] );
} );

test( 'a failing migration fails the start', ( t ) => {
	const box = sandbox( t );
	box.fake( 'wp', '[[ "$args" == *"pw migrate" ]] && exit 1; exit 0' );
	const r = box.run( 'pw_setup_site; echo after' );
	assert.equal( r.code, 1 );
	assert.doesNotMatch( r.out, /after/ );
} );

test( 'sync: theme, shipped plugins and mu-plugins from the image replace what is in wp-content', ( t ) => {
	const box = sandbox( t );
	box.files( {
		'opt/theme/style.css': 'v2',
		'opt/plugins/wordpress-seo/wp-seo.php': 'yoast v2',
		'opt/mu-plugins/pw-health.php': 'mu',
		'opt/mu-plugins/.gitkeep': '',
		'html/wp-content/themes/pw-theme/style.css': 'v1',
		'html/wp-content/themes/pw-theme/removed.php': 'stale',
		'html/wp-content/plugins/wordpress-seo/old.php': 'stale',
		'html/wp-content/plugins/akismet/akismet.php': 'not ours',
		'html/wp-content/mu-plugins/stale.php': 'stale',
		'html/wp-content/uploads/2026/11/photo.jpg': 'upload',
	} );
	const r = box.run( 'pw_sync_wp_content' );
	assert.equal( r.code, 0, r.err );
	const html = ( path ) => `html/wp-content/${ path }`;
	assert.equal( box.read( html( 'themes/pw-theme/style.css' ) ), 'v2' );
	assert.equal( box.exists( html( 'themes/pw-theme/removed.php' ) ), false );
	assert.equal(
		box.read( html( 'plugins/wordpress-seo/wp-seo.php' ) ),
		'yoast v2'
	);
	assert.equal(
		box.exists( html( 'plugins/wordpress-seo/old.php' ) ),
		false
	);
	assert.equal( box.exists( html( 'plugins/akismet/akismet.php' ) ), true );
	assert.equal( box.read( html( 'mu-plugins/pw-health.php' ) ), 'mu' );
	assert.equal( box.exists( html( 'mu-plugins/stale.php' ) ), false );
	assert.equal( box.exists( html( 'mu-plugins/.gitkeep' ) ), false );
	assert.equal( box.read( html( 'uploads/2026/11/photo.jpg' ) ), 'upload' );
} );

const version = ( v ) =>
	`<?php\n$wp_version = '${ v }';\n$wp_db_version = 1;\n`;

test( 'core: a different image version replaces core files but keeps wp-content and wp-config.php', ( t ) => {
	const box = sandbox( t );
	box.files( {
		'src/wp-includes/version.php': version( '7.1.6' ),
		'src/wp-login.php': 'new login',
		'src/wp-content/index.php': 'image wp-content',
		'html/wp-includes/version.php': version( '7.1.5' ),
		'html/wp-login.php': 'old login',
		'html/wp-includes/removed-in-new.php': 'old',
		'html/wp-config.php': 'config',
		'html/wp-content/index.php': 'site wp-content',
		'html/wp-content/uploads/a.jpg': 'upload',
	} );
	const r = box.run( 'pw_sync_core' );
	assert.equal( r.code, 0, r.err );
	assert.match( r.err, /7\.1\.5.*7\.1\.6/ );
	assert.equal(
		box.read( 'html/wp-includes/version.php' ),
		version( '7.1.6' )
	);
	assert.equal( box.read( 'html/wp-login.php' ), 'new login' );
	assert.equal( box.exists( 'html/wp-includes/removed-in-new.php' ), false );
	assert.equal( box.read( 'html/wp-config.php' ), 'config' );
	assert.equal( box.read( 'html/wp-content/index.php' ), 'site wp-content' );
	assert.equal( box.read( 'html/wp-content/uploads/a.jpg' ), 'upload' );
} );

test( 'database: waits until it accepts connections', ( t ) => {
	const box = sandbox( t );
	box.fake(
		'php',
		`[ "$(grep -c '^php' "${ box.log }")" -ge 3 ] && exit 0; exit 1`
	);
	const r = box.run( 'pw_wait_for_db', { PW_DB_TIMEOUT: '30' } );
	assert.equal( r.code, 0, r.err );
	assert.equal( box.calls().length, 3 );
	assert.match( box.calls()[ 0 ], /db-ready\.php$/ );
} );

test( 'database: gives up after PW_DB_TIMEOUT seconds and fails the start', ( t ) => {
	const box = sandbox( t );
	box.fake( 'php', 'exit 1' );
	const r = box.run( 'pw_wait_for_db; echo after', { PW_DB_TIMEOUT: '0' } );
	assert.notEqual( r.code, 0 );
	assert.match( r.err, /database/i );
	assert.doesNotMatch( r.out, /after/ );
} );

test( 'core: the same version leaves core files alone', ( t ) => {
	const box = sandbox( t );
	box.files( {
		'src/wp-includes/version.php': version( '7.1.5' ),
		'src/wp-login.php': 'image login',
		'html/wp-includes/version.php': version( '7.1.5' ),
		'html/wp-login.php': 'site login',
	} );
	const r = box.run( 'pw_sync_core' );
	assert.equal( r.code, 0, r.err );
	assert.equal( box.read( 'html/wp-login.php' ), 'site login' );
} );
