<?php
/**
 * Preview gate hook (#82): the mu-plugin runs on `plugins_loaded` at priority 0, before the theme
 * (functions.php, styleguide route) is loaded.
 *
 * @package PW
 */

namespace PW\Tests\Unit\Stage;

use Brain\Monkey\Actions;
use PW\Tests\Unit\TestCase;

/**
 * Loading docker/coolify/mu-plugins/pw-preview-mode.php registers the gate. Separate process:
 * the file defines functions and can be loaded only once per process.
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
final class PreviewHookTest extends TestCase {

	public function test_gate_runs_first_on_plugins_loaded(): void {
		Actions\expectAdded( 'plugins_loaded' )->once()->with( 'pw_preview_gate', 0 );

		require dirname( __DIR__, 4 ) . '/docker/coolify/mu-plugins/pw-preview-mode.php';
	}
}
