<?php
/**
 * Security hardening: hide software versions and add baseline response headers.
 *
 * Addresses the audit's Minor #15 (exposed versions) and #17 (missing headers).
 * CSP is intentionally left out — it needs per-site tuning and is not a quick win.
 *
 * @package EXOVIA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * 1. Strip <meta name="generator"> (WordPress + WooCommerce + Elementor).
 * ---------------------------------------------------------------------- */

// Belt: remove the WordPress core generator and blank its filter output.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// Suspenders: buffer ONLY the wp_head section and drop any generator meta a
// plugin still injects (Woo/Elementor add theirs through their own hooks).
// ponytail: scoped buffer, not whole-page — names the ceiling (head only).
add_action( 'wp_head', function () {
	ob_start();
}, 0 );
add_action( 'wp_head', function () {
	$head = ob_get_clean();
	echo preg_replace( '#<meta[^>]+name=["\']generator["\'][^>]*>\s*#i', '', (string) $head );
}, PHP_INT_MAX );

/* -------------------------------------------------------------------------
 * 2. Baseline security headers (front end only — the three quick wins).
 * ---------------------------------------------------------------------- */

add_action( 'send_headers', function () {
	if ( is_admin() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
} );
