/**
 * Playwright (#37, ADR 0011): e2e against a fresh Playground site started in globalSetup.
 *
 * Tags:
 * - `@plugins` – needs configured third-party plugins (Yoast, Theme Check, GTM4WP); skipped by
 *   `npm run test:e2e`, run by `npm run test:e2e:all` (check:full, full.yml).
 * - `@visual` – screenshot tests, only in the Playwright container (`PW_VISUAL=1`, #42).
 */
import { defineConfig, devices } from '@playwright/test';

const CI = !! process.env.CI;
const GITHUB_ACTIONS = process.env.GITHUB_ACTIONS === 'true';
const PORT = Number( process.env.PW_E2E_PORT ?? 9410 );
const PLUGINS = process.env.PW_E2E_PLUGINS === '1';
const VISUAL = process.env.PW_VISUAL === '1';
// Set by `npm run test:e2e:wp-env` (#38): run against that site instead of booting Playground.
const EXTERNAL_URL = process.env.PW_E2E_BASE_URL;

// Specs that change global state of the shared site (#118, tests/README.md): run alone, one at a
// time, after all the others. Yoast off (schema), reading settings and private Aktualności (news),
// the admin's editor preferences and an extra Lokalizacja (szablon-oferty), and specs that read
// whole lists other specs add to and delete from: every published page and the Lokalizacje (seed),
// the published Aktualności (permalinks).
const SERIAL = [
	'news.spec.ts',
	'permalinks.spec.ts',
	'schema.spec.ts',
	'seed.spec.ts',
	'szablon-oferty.spec.ts',
];
const GREP_INVERT = PLUGINS ? /@visual/ : /@visual|@plugins/;
const PARALLEL = [
	{
		name: 'e2e',
		grepInvert: GREP_INVERT,
		testIgnore: SERIAL,
	},
	...( VISUAL
		? [ { name: 'visual', grep: /@visual/, testIgnore: SERIAL } ]
		: [] ),
];

// Admin login state, written by globalSetup and read by the e2e-test-utils fixtures.
process.env.STORAGE_STATE_PATH ??= '.cache/e2e/storage-states/admin.json';
process.env.WP_BASE_URL = EXTERNAL_URL ?? `http://127.0.0.1:${ PORT }`;

export default defineConfig( {
	testDir: 'tests/e2e',
	outputDir: 'test-results',
	// Baselines in git, one set without a platform suffix: they are only ever taken and compared
	// in the Playwright container (`npm run test:visual`, Linux), locally and in CI (#42, #45).
	snapshotPathTemplate: '{testDir}/__screenshots__/{testFileName}/{arg}{ext}',
	globalSetup: './tests/e2e/global-setup.ts',
	timeout: 60_000,
	// Two files at a time, tests of a file in order (#118). Playground answers with several PHP
	// workers (tools/playground/server.mjs).
	workers: 2,
	fullyParallel: false,
	forbidOnly: CI,
	retries: 0,
	// blob: for `merge-reports` once full.yml shards (#45); github: annotations in the PR; html: the
	// failure artifact (playwright-report/).
	reporter: CI
		? [
				[ 'blob' ],
				...( GITHUB_ACTIONS ? [ [ 'github' ] as [ string ] ] : [] ),
				[ 'html', { open: 'never' } ],
			]
		: [ [ 'list' ] ],
	use: {
		...devices[ 'Desktop Chrome' ],
		baseURL: process.env.WP_BASE_URL,
		// Logged in as admin; front-end tests opt out (see tests/e2e/smoke.spec.ts).
		storageState: process.env.STORAGE_STATE_PATH,
		trace: 'retain-on-first-failure',
	},
	projects: [
		...PARALLEL,
		{
			name: 'serial',
			grepInvert: GREP_INVERT,
			testMatch: SERIAL,
			workers: 1,
			// Starts once the parallel projects are done; if one of them fails, `serial` is skipped.
			dependencies: PARALLEL.map( ( project ) => project.name ),
		},
	],
} );
