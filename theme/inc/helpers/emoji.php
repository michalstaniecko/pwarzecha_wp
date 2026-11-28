<?php
/**
 * Turns off core's emoji loader on the front end (#64 follow-up).
 *
 * Browsers render emoji natively; the loader costs a script, an inline style and a DNS
 * prefetch to s.w.org on every page, against the "only facade and navigation JS" rule
 * (ADR 0008). The editor and wp-admin keep core's behaviour.
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
add_filter( 'emoji_svg_url', '__return_false' );
