<?php
/**
 * Migration 0002: the synced pattern „Trener” (#90, ADR 0013).
 *
 * The same function as the seed part `trener`: creates the `wp_block` with the slug `trener`
 * when missing, restores it from the trash, never overwrites its content.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

return static function (): void {
	pw_ensure_pattern_trener();
};
