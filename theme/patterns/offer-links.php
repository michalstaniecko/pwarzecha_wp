<?php
/**
 * Title: Linki do Stron oferty
 * Slug: pw/offer-links
 * Description: Lista linków do opublikowanych Stron oferty, rozwiązywanych po slugach (pusta lista wyników wyszukiwania).
 * Inserter: no
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/inc/patterns/offer-cards-6.php';

echo pw_offer_links_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup escaped in pw_offer_links_markup().
