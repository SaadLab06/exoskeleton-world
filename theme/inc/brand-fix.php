<?php
/**
 * Brand archive fix.
 *
 * Two things break /brand/{term}/ on this site:
 *  1. WooCommerce 9.6+ registers a native `product_brand` taxonomy that also
 *     claims the /brand/ URL space, hijacking the theme's exoskeleton brand
 *     archives so they 404. No products are sold here, so drop the collision.
 *  2. The theme only flushes rewrite rules on theme *activation* — a plain
 *     version update (re-upload) does not re-flush, so new/changed taxonomy
 *     rules never register. Flush once whenever the theme version changes.
 *
 * @package EXOVIA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 1. Remove WooCommerce's colliding product_brand taxonomy (priority 99 = after
//    both the theme's and WooCommerce's own init registrations).
add_action( 'init', function () {
	if ( taxonomy_exists( 'product_brand' ) ) {
		unregister_taxonomy( 'product_brand' );
	}
}, 99 );

// 2. Flush rewrite rules once per version bump so /brand/ (and any other
//    taxonomy rewrite changes) resolve without a manual Permalinks save.
add_action( 'init', function () {
	if ( get_option( 'exovia_rw_version' ) !== EXOVIA_VERSION ) {
		flush_rewrite_rules();
		update_option( 'exovia_rw_version', EXOVIA_VERSION );
	}
}, 100 );
