<?php
/**
 * Attach featured images to the live products, client-side: download each image
 * from moj-egzoszkielet.pl here, upload to exoskeletonworld.com media, set as
 * featured image. Server products align with products.json by import order
 * (id ascending). Idempotent: skips products that already have an image.
 */
error_reporting( E_ALL & ~E_DEPRECATED );
$ROOT = dirname( __DIR__ );
$ENV  = 'E:/saad/world/.env.exo';
function envv( $k, $f ) { foreach ( file( $f ) as $l ) { if ( preg_match( '/^' . preg_quote( $k, '/' ) . '=(.*)$/', trim( $l ), $m ) ) { return trim( $m[1] ); } } return ''; }
$WP_URL = rtrim( envv( 'EXO_WP_URL', $ENV ), '/' );
$USR    = envv( 'EXO_WP_USER', $ENV );
$PASS   = preg_replace( '/\s+/', '', envv( 'EXO_WP_APP_PASSWORD', $ENV ) );
$CFG    = sys_get_temp_dir() . '/exo_curl_cfg.txt';
file_put_contents( $CFG, 'user = "' . $USR . ':' . $PASS . "\"\n" );

function slugify( $s ) { $s = preg_replace( '/[^a-z0-9]+/', '-', strtolower( trim( $s ) ) ); return trim( $s, '-' ) ?: 'image'; }

function wp_req( $method, $path, $body = null ) {
	global $CFG, $WP_URL;
	$args = ' -s --max-time 90 -K ' . escapeshellarg( $CFG ) . ' -X ' . $method . ' -H "Accept: application/json"';
	$tmp  = null;
	if ( null !== $body ) { $tmp = tempnam( sys_get_temp_dir(), 'wpb' ); file_put_contents( $tmp, json_encode( $body ) ); $args .= ' -H "Content-Type: application/json" --data-binary @' . escapeshellarg( $tmp ); }
	$res = (string) shell_exec( 'curl' . $args . ' ' . escapeshellarg( $WP_URL . $path ) . ' -w "\n%{http_code}"' );
	if ( $tmp ) { @unlink( $tmp ); }
	$pos = strrpos( $res, "\n" );
	return array( 'code' => (int) substr( $res, $pos + 1 ), 'data' => json_decode( substr( $res, 0, $pos ), true ), 'raw' => substr( $res, 0, $pos ) );
}

function upload_image( $url, $title ) {
	global $CFG, $WP_URL;
	$pu = parse_url( $url ); // URL-encode path so non-ASCII filenames (e.g. π.jpg) resolve
	if ( ! empty( $pu['path'] ) ) {
		$url = $pu['scheme'] . '://' . $pu['host'] . implode( '/', array_map( 'rawurlencode', explode( '/', $pu['path'] ) ) );
	}
	$ext = 'jpg';
	if ( preg_match( '/\.(jpe?g|png|webp|gif)(\?|$)/i', $url, $m ) ) { $ext = strtolower( $m[1] ); }
	$mime = array( 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif' )[ $ext ] ?? 'image/jpeg';
	$tmp  = tempnam( sys_get_temp_dir(), 'img' );
	shell_exec( 'curl -s --max-time 60 -L ' . escapeshellarg( $url ) . ' -o ' . escapeshellarg( $tmp ) );
	if ( ! filesize( $tmp ) ) { @unlink( $tmp ); return 0; }
	$fname = slugify( $title ) . '.' . $ext;
	$ucfg  = sys_get_temp_dir() . '/exo_up_cfg.txt';
	file_put_contents( $ucfg, 'header = "Content-Disposition: attachment; filename=' . $fname . "\"\n" . 'header = "Content-Type: ' . $mime . "\"\n" . 'data-binary = "@' . str_replace( '\\', '/', $tmp ) . "\"\n" );
	$res = (string) shell_exec( 'curl -s --max-time 120 -K ' . escapeshellarg( $CFG ) . ' -K ' . escapeshellarg( $ucfg ) . ' -X POST ' . escapeshellarg( $WP_URL . '/wp-json/wp/v2/media' ) . ' -w "\n%{http_code}"' );
	@unlink( $tmp ); @unlink( $ucfg );
	$pos = strrpos( $res, "\n" );
	$d   = json_decode( substr( $res, 0, $pos ), true );
	return isset( $d['id'] ) ? (int) $d['id'] : 0;
}

$products = json_decode( file_get_contents( $ROOT . '/theme/data/products.json' ), true )['products'];

$server = array();
for ( $page = 1; $page <= 5; $page++ ) {
	$r = wp_req( 'GET', '/wp-json/wp/v2/exoskeleton?per_page=100&page=' . $page . '&orderby=id&order=asc&_fields=id,title,featured_media' );
	if ( 200 !== $r['code'] || empty( $r['data'] ) ) { break; }
	foreach ( $r['data'] as $row ) { $server[] = $row; }
	if ( count( $r['data'] ) < 100 ) { break; }
}
fwrite( STDERR, count( $server ) . ' server products, ' . count( $products ) . " in data\n" );

$done = 0; $skip = 0; $fail = 0; $mism = 0;
foreach ( $server as $i => $sp ) {
	$pj = $products[ $i ] ?? null;
	if ( ! $pj ) { continue; }
	$stitle = trim( html_entity_decode( $sp['title']['rendered'], ENT_QUOTES, 'UTF-8' ) );
	if ( stripos( $stitle, (string) $pj['model'] ) === false && stripos( (string) $pj['model'], $stitle ) === false ) {
		$mism++; fwrite( STDERR, "  ? idx $i mismatch: server='$stitle' data='" . $pj['model'] . "' — skipping for safety\n" ); continue;
	}
	if ( ! empty( $sp['featured_media'] ) ) { $skip++; continue; }
	if ( empty( $pj['image_url'] ) ) { continue; }
	$mid = upload_image( $pj['image_url'], $pj['model'] ?: $stitle );
	if ( $mid ) {
		wp_req( 'POST', '/wp-json/wp/v2/exoskeleton/' . $sp['id'], array( 'featured_media' => $mid ) );
		$done++; fwrite( STDERR, '  [' . ( $i + 1 ) . '] #' . $sp['id'] . ' ' . $stitle . " <- media $mid\n" );
	} else {
		$fail++; fwrite( STDERR, '  [' . ( $i + 1 ) . '] #' . $sp['id'] . ' ' . $stitle . " IMAGE FAILED\n" );
	}
	usleep( 120000 );
}
echo "IMAGES: attached=$done skipped=$skip failed=$fail mismatch=$mism\n";
