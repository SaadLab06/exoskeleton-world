<?php
/**
 * remote-cleanup.php — one-shot LIVE finalization for exoskeletonworld.com.
 *
 * Closes Gauthier's remaining live-DB items in one idempotent pass:
 *   #13  rename French segment terms  Particulier -> Personal, Santé -> Medical
 *   #13  delete the Polish "Narciarstwo" brand once it is empty
 *   #10  re-import products (clean brand-model slugs + dash-free copy) and trash
 *        the broken "2385" Plum orphan if a clean Plum now exists
 *   #9   trash duplicate WooCommerce pages (shop-2 / cart-2 / checkout-2-2 /
 *        my-account-2) and junk (sample page, French privacy draft)
 *
 * SAFETY: dry-run by default — prints what it WOULD do. Pass --apply to mutate.
 *         Pass --import to also re-run the product import (needs theme 1.5.6
 *         already deployed, since the import reads the server-side products.json).
 *         Pages are TRASHED (reversible), never permanently deleted.
 *
 * Usage:  php .preview/remote-cleanup.php            # dry run, no import
 *         php .preview/remote-cleanup.php --apply     # cleanup only
 *         php .preview/remote-cleanup.php --apply --import
 *
 * @package EXOVIA
 */

$ENV = 'E:/saad/world/.env.exo';
function envv( $k, $f ) { foreach ( file( $f ) as $l ) { if ( preg_match( '/^' . preg_quote( $k, '/' ) . '=(.*)$/', trim( $l ), $m ) ) { return trim( $m[1] ); } } return ''; }
$WP_URL = rtrim( envv( 'EXO_WP_URL', $ENV ), '/' );
$USR    = envv( 'EXO_WP_USER', $ENV );
$PASS   = preg_replace( '/\s+/', '', envv( 'EXO_WP_APP_PASSWORD', $ENV ) );
$CFG    = sys_get_temp_dir() . '/exo_curl_cfg.txt';
file_put_contents( $CFG, 'user = "' . $USR . ':' . $PASS . "\"\n" );

$APPLY  = in_array( '--apply', $argv, true );
$IMPORT = in_array( '--import', $argv, true );

function wp_req( $method, $path, $body = null ) {
	global $CFG, $WP_URL;
	$args = ' -s --max-time 300 -K ' . escapeshellarg( $CFG ) . ' -X ' . $method . ' -H "Accept: application/json"';
	if ( null !== $body ) {
		$tmp = tempnam( sys_get_temp_dir(), 'exo' );
		file_put_contents( $tmp, wp_json_encode_compat( $body ) );
		$args .= ' -H "Content-Type: application/json" --data-binary @' . escapeshellarg( $tmp );
	}
	$cmd = 'curl' . $args . ' ' . escapeshellarg( $WP_URL . $path ) . ' -w "\n%{http_code}"';
	$res = (string) shell_exec( $cmd );
	$nl  = strrpos( $res, "\n" );
	$code = (int) substr( $res, $nl + 1 );
	$raw  = substr( $res, 0, $nl );
	return array( 'code' => $code, 'data' => json_decode( $raw, true ), 'raw' => $raw );
}
function wp_json_encode_compat( $v ) { return function_exists( 'wp_json_encode' ) ? wp_json_encode( $v ) : json_encode( $v ); }
function say( $s ) { fwrite( STDOUT, $s . "\n" ); }

say( ( $APPLY ? '== APPLY ==' : '== DRY RUN (no changes; pass --apply) ==' ) . "  $WP_URL" );

/* ---- 0. Optional: re-import products (clean slugs/titles/content) ---- */
if ( $IMPORT ) {
	if ( $APPLY ) {
		say( "\n[import] re-importing products (update=1, images=0, batched)…" );
		$probe = wp_req( 'POST', '/wp-json/exovia/v1/import?offset=0&limit=1&images=0&update=1' );
		$total = (int) ( $probe['data']['total'] ?? 0 );
		if ( $total < 1 ) { say( "  ! import probe failed (HTTP {$probe['code']}): " . substr( $probe['raw'], 0, 160 ) ); }
		$batch = 10;
		for ( $off = 0; $off < $total; $off += $batch ) {
			$r = wp_req( 'POST', "/wp-json/exovia/v1/import?update=1&images=0&offset=$off&limit=$batch" );
			say( "  imported $off.." . min( $off + $batch, $total ) . " / $total (HTTP {$r['code']})" );
		}
	} else {
		say( "\n[import] would re-import all products (update=1) — requires theme 1.5.6 deployed first." );
	}
}

/* ---- 1. Rename French segment terms (#13) ---- */
say( "\n[segment] English term names" );
$seg_map = array( 'particulier' => 'Personal', 'sante' => 'Medical' );
$segs = wp_req( 'GET', '/wp-json/wp/v2/segment?per_page=100&_fields=id,slug,name' );
foreach ( (array) $segs['data'] as $t ) {
	if ( isset( $seg_map[ $t['slug'] ] ) && $t['name'] !== $seg_map[ $t['slug'] ] ) {
		$new = $seg_map[ $t['slug'] ];
		if ( $APPLY ) {
			$r = wp_req( 'POST', '/wp-json/wp/v2/segment/' . $t['id'], array( 'name' => $new ) );
			say( "  {$t['slug']}: '{$t['name']}' -> '$new' (HTTP {$r['code']})" );
		} else {
			say( "  would rename {$t['slug']}: '{$t['name']}' -> '$new'" );
		}
	}
}

/* ---- 2. Delete the Polish 'narciarstwo' brand once empty (#13) ---- */
say( "\n[brand] remove Polish 'narciarstwo' residue" );
$brands = wp_req( 'GET', '/wp-json/wp/v2/brand?per_page=100&_fields=id,slug,name,count' );
foreach ( (array) $brands['data'] as $b ) {
	if ( 'narciarstwo' === $b['slug'] ) {
		if ( (int) $b['count'] > 0 ) {
			say( "  ! 'narciarstwo' still has {$b['count']} product(s) — run --import first so it empties, then re-run." );
		} elseif ( $APPLY ) {
			$r = wp_req( 'DELETE', '/wp-json/wp/v2/brand/' . $b['id'] . '?force=true' );
			say( "  deleted brand 'narciarstwo' (#{$b['id']}, HTTP {$r['code']})" );
		} else {
			say( "  would delete empty brand 'narciarstwo' (#{$b['id']})" );
		}
	}
}

/* ---- 3. Trash the broken '2385' Plum orphan (#10) ---- */
say( "\n[product] broken 2385 orphan" );
$byslug = wp_req( 'GET', '/wp-json/wp/v2/exoskeleton?slug=2385&_fields=id,slug,title&status=publish,draft' );
$plum   = wp_req( 'GET', '/wp-json/wp/v2/exoskeleton?search=plum&per_page=20&_fields=id,slug,title&status=publish,draft' );
$has_clean_plum = false;
foreach ( (array) $plum['data'] as $pp ) { if ( '2385' !== $pp['slug'] && false !== stripos( (string) $pp['slug'], 'plum' ) ) { $has_clean_plum = true; } }
foreach ( (array) $byslug['data'] as $pp ) {
	if ( '2385' === $pp['slug'] ) {
		if ( $has_clean_plum ) {
			if ( $APPLY ) {
				$r = wp_req( 'DELETE', '/wp-json/wp/v2/exoskeleton/' . $pp['id'] );
				say( "  trashed broken orphan #{$pp['id']} (slug 2385) — clean Plum exists (HTTP {$r['code']})" );
			} else {
				say( "  would trash broken orphan #{$pp['id']} (slug 2385) — clean Plum exists" );
			}
		} else {
			say( "  ! #{$pp['id']} slug=2385 still broken and NO clean Plum found — run --import first." );
		}
	}
}

/* ---- 4. Trash duplicate WooCommerce pages + junk (#9) ---- */
say( "\n[pages] trash duplicates + junk (reversible)" );
// Canonical WooCommerce pages are the low-id originals (7=shop,8=cart,9=checkout,10=my-account).
// These '-2' duplicates + sample/French-privacy junk are safe to trash.
$trash = array(
	328 => 'shop-2', 554 => 'cart-2', 552 => 'checkout-2-2', 553 => 'my-account-2',
	2   => 'page-d-exemple (WP sample)', 3 => 'politique-de-confidentialite (FR privacy draft)',
);
foreach ( $trash as $id => $label ) {
	$pg = wp_req( 'GET', '/wp-json/wp/v2/pages/' . $id . '?_fields=id,slug,status' );
	if ( 200 !== $pg['code'] || empty( $pg['data']['id'] ) ) { say( "  skip #$id ($label) — not found" ); continue; }
	if ( $APPLY ) {
		$r = wp_req( 'DELETE', '/wp-json/wp/v2/pages/' . $id ); // no force => moves to Trash
		say( "  trashed #$id ($label) (HTTP {$r['code']})" );
	} else {
		say( "  would trash #$id ($label)" );
	}
}

say( "\nDone." . ( $APPLY ? '' : '  (dry run — nothing changed)' ) );
