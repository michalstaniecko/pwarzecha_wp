<?php
/**
 * Server render of pw/news-card (#73): the card of the post from the `postId` context
 * (`core/post-template`); no post → nothing. Markup only in pw_news_card().
 *
 * @package PW
 *
 * @var WP_Block $block Block instance.
 */

defined( 'ABSPATH' ) || exit;

$pw_post = isset( $block->context['postId'] ) ? get_post( (int) $block->context['postId'] ) : null;
if ( ! $pw_post instanceof WP_Post ) {
	return;
}

echo pw_news_card( $pw_post ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in pw_*().
