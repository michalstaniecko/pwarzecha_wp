/**
 * Theme build (#36, ADR 0013).
 *
 * - Blocks: the default wp-scripts config, source from `--webpack-src-dir=theme/src/blocks`
 *   (`npm run build`), output `theme/build/blocks/`, manifest `theme/build/blocks-manifest.php`.
 * - Block `viewScriptModule` files: `--experimental-modules` (in `build`/`start`) adds wp-scripts'
 *   ES-module compiler; its output also goes to `theme/build/blocks/`. With the flag wp-scripts
 *   turns off `output.clean`, so a removed block's build dir survives until `theme/build/` is wiped.
 * - Extra entries: `theme/src/<name>/index.js` → `theme/build/<name>/`; `styles` also builds every
 *   `theme/src/styles/blocks/<name>.css` on its own (loaded only with its block). An entry is built only
 *   once its `index.js` exists, so empty directories don't produce empty bundles.
 *   `MODULE_ENTRIES` (`facade`, #64) are built as ES modules (wp-scripts' module config) and
 *   registered in PHP as script modules (`pw/facade`, theme/inc/blocks.php); the rest are classic.
 *   A module entry without `--experimental-modules` fails the build instead of coming out classic.
 *
 * Output paths live here, not in CLI flags: webpack-cli applies `--output-path` to every
 * compiler, which would put all extra entries into `theme/build/blocks/`.
 */
import { execFileSync } from 'node:child_process';
import { createRequire } from 'node:module';
import { existsSync, globSync, mkdirSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';
import defaultConfig from '@wordpress/scripts/config/webpack.config.js';

const require = createRequire( import.meta.url );
const root = fileURLToPath( new URL( '.', import.meta.url ) );
const BLOCKS_OUTPUT = join( root, 'theme/build/blocks' );
const BLOCKS_MANIFEST = join( root, 'theme/build/blocks-manifest.php' );
const EXTRA_ENTRIES = [ 'facade', 'editor', 'styles', 'admin' ];
const MODULE_ENTRIES = [ 'facade' ];

// Plugins that only make sense for the block build (block.json/render.php copy, manifest).
const BLOCK_ONLY_PLUGINS = [
	'CopyPlugin',
	'PhpFilePathsPlugin',
	'BlocksManifestPlugin',
];

/**
 * Writes the blocks manifest after every emit. wp-scripts' own manifest script exits with an
 * error when there are no blocks yet, so an empty manifest is written in that case.
 */
class ThemeBlocksManifestPlugin {
	apply( compiler ) {
		compiler.hooks.afterEmit.tap( 'ThemeBlocksManifest', () => {
			const hasBlocks =
				existsSync( BLOCKS_OUTPUT ) &&
				globSync( '**/block.json', { cwd: BLOCKS_OUTPUT } ).length > 0;
			if ( ! hasBlocks ) {
				mkdirSync( join( root, 'theme/build' ), { recursive: true } );
				writeFileSync(
					BLOCKS_MANIFEST,
					'<?php\n// This file is generated. Do not modify it manually.\nreturn array();\n'
				);
				return;
			}
			execFileSync( process.execPath, [
				require.resolve( '@wordpress/scripts/scripts/build-blocks-manifest.js' ),
				`--input=${ BLOCKS_OUTPUT }`,
				`--output=${ BLOCKS_MANIFEST }`,
			] );
		} );
	}
}

const [ blocksConfig, ...moduleConfigs ] = Array.isArray( defaultConfig )
	? defaultConfig
	: [ defaultConfig ];

const withoutBlockPlugins = ( plugins ) =>
	plugins.filter(
		( plugin ) =>
			plugin && ! BLOCK_ONLY_PLUGINS.includes( plugin.constructor.name )
	);

const themeBlocksConfig = {
	...blocksConfig,
	output: { ...blocksConfig.output, path: BLOCKS_OUTPUT },
	plugins: [
		...blocksConfig.plugins.filter(
			( plugin ) =>
				plugin && plugin.constructor.name !== 'BlocksManifestPlugin'
		),
		new ThemeBlocksManifestPlugin(),
	],
};

const themeModuleConfigs = moduleConfigs.map( ( config ) => ( {
	...config,
	output: { ...config.output, path: BLOCKS_OUTPUT },
} ) );

/**
 * Per-block stylesheets `theme/src/styles/blocks/<name>.css` → `theme/build/styles/blocks/<name>.css`,
 * enqueued only with their block (`wp_enqueue_block_style()`, e.g. core/gallery in
 * theme/inc/helpers/gallery.php), not part of the shared `styles/index.css`.
 *
 * @return {Object<string, string>} Webpack entries.
 */
const blockStyleEntries = () =>
	Object.fromEntries(
		globSync( 'blocks/*.css', {
			cwd: join( root, 'theme/src/styles' ),
		} ).map( ( file ) => [
			file.replace( /\.css$/, '' ),
			join( root, 'theme/src/styles', file ),
		] )
	);

const presentEntries = EXTRA_ENTRIES.filter( ( name ) =>
	existsSync( join( root, 'theme/src', name, 'index.js' ) )
);

// Without the flag wp-scripts has no module compiler and a module entry would silently come
// out as a classic script, which `wp_register_script_module()` then serves broken.
const missingModules = presentEntries.filter( ( name ) =>
	MODULE_ENTRIES.includes( name )
);
if ( missingModules.length && ! moduleConfigs.length ) {
	throw new Error(
		`webpack.config.js: ${ missingModules.join(
			', '
		) } must be built as ES modules – run wp-scripts with --experimental-modules (npm run build / start).`
	);
}

const extraConfigs = presentEntries.map( ( name ) => {
	const base = MODULE_ENTRIES.includes( name )
		? moduleConfigs[ 0 ]
		: blocksConfig;
	return {
		...base,
		name,
		entry: {
			index: join( root, 'theme/src', name, 'index.js' ),
			...( 'styles' === name ? blockStyleEntries() : {} ),
		},
		output: {
			...base.output,
			path: join( root, 'theme/build', name ),
		},
		plugins: withoutBlockPlugins( base.plugins ),
	};
} );

export default [ themeBlocksConfig, ...themeModuleConfigs, ...extraConfigs ];
