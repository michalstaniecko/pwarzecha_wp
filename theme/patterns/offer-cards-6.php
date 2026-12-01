<?php
/**
 * Title: Karty ofert (6 Stron oferty)
 * Slug: pw/offer-cards-6
 * Description: Karty ofert do wszystkich opublikowanych Stron oferty, rozwiązywane po slugach (szablon 404).
 * Inserter: no
 *
 * @package PW
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/inc/patterns/offer-cards-6.php';

echo pw_offer_cards_6_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup escaped in pw_offer_cards_6_markup().
