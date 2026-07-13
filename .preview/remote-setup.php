<?php
/**
 * Populate exoskeletonworld.com via the WP REST API (admin Application Password).
 * Idempotent: matches existing products by `_exovia_import_key` meta, so it
 * updates rather than duplicates. Not shipped.
 *
 *   LIMIT=2 php remote-setup.php   → only first 2 products (test run)
 *   NOIMG=1 php remote-setup.php   → skip image upload
 *   php remote-setup.php           → all products + images
 */
error_reporting( E_ALL & ~E_DEPRECATED );
$ROOT = dirname( __DIR__ );
$ENV  = 'E:/saad/world/.env.exo';

function envv( $k, $f ) {
	foreach ( file( $f ) as $l ) {
		if ( preg_match( '/^' . preg_quote( $k, '/' ) . '=(.*)$/', trim( $l ), $m ) ) { return trim( $m[1] ); }
	}
	return '';
}
$WP_URL = rtrim( envv( 'EXO_WP_URL', $ENV ), '/' );
$USR    = envv( 'EXO_WP_USER', $ENV );
$PASS   = preg_replace( '/\s+/', '', envv( 'EXO_WP_APP_PASSWORD', $ENV ) );
$CFG    = sys_get_temp_dir() . '/exo_curl_cfg.txt';
file_put_contents( $CFG, 'user = "' . $USR . ':' . $PASS . "\"\n" );

$LIMIT     = (int) getenv( 'LIMIT' );          // 0 = all
$DO_IMAGES = getenv( 'NOIMG' ) !== '1';

function wp_req( $method, $path, $body = null ) {
	global $CFG, $WP_URL;
	$args = ' -s --max-time 90 -K ' . escapeshellarg( $CFG ) . ' -X ' . $method . ' -H "Accept: application/json"';
	$tmp  = null;
	if ( null !== $body ) {
		$tmp   = tempnam( sys_get_temp_dir(), 'wpb' );
		file_put_contents( $tmp, json_encode( $body ) );
		$args .= ' -H "Content-Type: application/json" --data-binary @' . escapeshellarg( $tmp );
	}
	$cmd = 'curl' . $args . ' ' . escapeshellarg( $WP_URL . $path ) . ' -w "\n%{http_code}"';
	$res = (string) shell_exec( $cmd );
	if ( $tmp ) { @unlink( $tmp ); }
	$pos  = strrpos( $res, "\n" );
	$code = (int) substr( $res, $pos + 1 );
	return array( 'code' => $code, 'data' => json_decode( substr( $res, 0, $pos ), true ), 'raw' => substr( $res, 0, $pos ) );
}

function slugify( $s ) {
	$s = preg_replace( '/[^a-z0-9]+/', '-', strtolower( trim( $s ) ) );
	return trim( $s, '-' );
}

function ensure_brand( $name ) {
	static $cache = array();
	$slug = slugify( $name );
	if ( isset( $cache[ $slug ] ) ) { return $cache[ $slug ]; }
	$r = wp_req( 'GET', '/wp-json/wp/v2/brand?slug=' . urlencode( $slug ) . '&_fields=id' );
	if ( 200 === $r['code'] && ! empty( $r['data'] ) ) { return $cache[ $slug ] = $r['data'][0]['id']; }
	$r = wp_req( 'POST', '/wp-json/wp/v2/brand', array( 'name' => $name, 'slug' => $slug ) );
	if ( isset( $r['data']['id'] ) ) { return $cache[ $slug ] = $r['data']['id']; }
	if ( isset( $r['data']['data']['term_id'] ) ) { return $cache[ $slug ] = $r['data']['data']['term_id']; }
	fwrite( STDERR, "  ! brand '$name' failed: " . substr( $r['raw'], 0, 120 ) . "\n" );
	return 0;
}

function upload_image( $url, $title ) {
	global $CFG, $WP_URL;
	$ext = 'jpg';
	if ( preg_match( '/\.(jpe?g|png|webp|gif)(\?|$)/i', $url, $m ) ) { $ext = strtolower( $m[1] ); }
	$mimes = array( 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif' );
	$mime  = $mimes[ $ext ] ?? 'image/jpeg';
	$tmp   = tempnam( sys_get_temp_dir(), 'img' );
	shell_exec( 'curl -s --max-time 60 -L ' . escapeshellarg( $url ) . ' -o ' . escapeshellarg( $tmp ) );
	if ( ! filesize( $tmp ) ) { @unlink( $tmp ); return 0; }
	$fname = slugify( $title ) . '.' . $ext;
	$ucfg  = sys_get_temp_dir() . '/exo_up_cfg.txt';
	file_put_contents( $ucfg,
		'header = "Content-Disposition: attachment; filename=' . $fname . "\"\n" .
		'header = "Content-Type: ' . $mime . "\"\n" .
		'data-binary = "@' . str_replace( '\\', '/', $tmp ) . "\"\n" );
	$cmd = 'curl -s --max-time 120 -K ' . escapeshellarg( $CFG ) . ' -K ' . escapeshellarg( $ucfg )
		. ' -X POST ' . escapeshellarg( $WP_URL . '/wp-json/wp/v2/media' ) . ' -w "\n%{http_code}"';
	$res = (string) shell_exec( $cmd );
	@unlink( $tmp ); @unlink( $ucfg );
	$pos = strrpos( $res, "\n" );
	$d   = json_decode( substr( $res, 0, $pos ), true );
	return isset( $d['id'] ) ? (int) $d['id'] : 0;
}

/* --- segment slug → id --- */
$segMap = array();
$r = wp_req( 'GET', '/wp-json/wp/v2/segment?per_page=20&_fields=id,slug' );
foreach ( $r['data'] ?? array() as $t ) { $segMap[ $t['slug'] ] = $t['id']; }

/* --- prefetch existing products by import_key (avoid duplicates) --- */
$existing = array();
for ( $page = 1; $page <= 5; $page++ ) {
	$r = wp_req( 'GET', '/wp-json/wp/v2/exoskeleton?per_page=100&page=' . $page . '&status=publish,draft,pending,private&_fields=id,featured_media,meta' );
	if ( 200 !== $r['code'] || empty( $r['data'] ) ) { break; }
	foreach ( $r['data'] as $row ) {
		$k = $row['meta']['_exovia_import_key'] ?? '';
		if ( $k ) { $existing[ $k ] = $row; }
	}
	if ( count( $r['data'] ) < 100 ) { break; }
}
fwrite( STDERR, count( $existing ) . " existing products found, " . count( $segMap ) . " segments\n" );

/* --- upsert products --- */
$data     = json_decode( file_get_contents( $ROOT . '/theme/data/products.json' ), true );
$products = $data['products'];
if ( $LIMIT > 0 ) { $products = array_slice( $products, 0, $LIMIT ); }

$created = 0; $updated = 0; $imgs = 0; $errors = 0;
foreach ( $products as $i => $p ) {
	$slug = slugify( $p['import_key'] );
	$ex   = $existing[ $slug ] ?? null;

	$meta = array( '_exovia_import_key' => $slug );
	foreach ( array( 'model', 'type', 'body_area', 'weight', 'assist', 'price', 'source_url', 'specs', 'verdict' ) as $k ) {
		if ( ( $p[ $k ] ?? '' ) !== '' ) { $meta[ '_exovia_' . $k ] = $p[ $k ]; }
	}
	if ( ( $p['rating'] ?? '' ) !== '' ) { $meta['_exovia_rating'] = $p['rating']; }
	$meta['_exovia_price_num'] = $p['price_num'] ?? 0;

	$payload = array(
		'title'   => $p['model'] ?: $p['import_key'],
		'slug'    => $slug,
		'status'  => 'publish',
		'content' => $p['content'] ?? '',
		'excerpt' => $p['summary'] ?? '',
		'meta'    => $meta,
	);
	if ( ! empty( $segMap[ $p['segment'] ] ) ) { $payload['segment'] = array( $segMap[ $p['segment'] ] ); }
	if ( ! empty( $p['brand'] ) ) { $bid = ensure_brand( $p['brand'] ); if ( $bid ) { $payload['brand'] = array( $bid ); } }

	if ( $ex ) {
		$r   = wp_req( 'POST', '/wp-json/wp/v2/exoskeleton/' . $ex['id'], $payload );
		$pid = $ex['id'];
	} else {
		$r   = wp_req( 'POST', '/wp-json/wp/v2/exoskeleton', $payload );
		$pid = $r['data']['id'] ?? 0;
	}
	if ( ! $pid || ! in_array( $r['code'], array( 200, 201 ), true ) ) {
		$errors++;
		fwrite( STDERR, '  [' . ( $i + 1 ) . '] FAIL ' . $p['model'] . ': ' . substr( $r['raw'], 0, 160 ) . "\n" );
		continue;
	}
	$ex ? $updated++ : $created++;

	$did_img = '';
	if ( $DO_IMAGES && ! empty( $p['image_url'] ) && empty( $ex['featured_media'] ) ) {
		$mid = upload_image( $p['image_url'], $p['model'] ?: $slug );
		if ( $mid ) {
			wp_req( 'POST', '/wp-json/wp/v2/exoskeleton/' . $pid, array( 'featured_media' => $mid ) );
			$imgs++; $did_img = ' +img';
		}
	}
	fwrite( STDERR, '  [' . ( $i + 1 ) . '/' . count( $products ) . '] ' . ( $ex ? 'upd' : 'NEW' ) . " #$pid " . $p['model'] . ' (' . $p['segment'] . ', ' . ( $p['brand'] ?: '-' ) . ")$did_img\n" );
	usleep( 120000 );
}

echo "PRODUCTS: created=$created updated=$updated images=$imgs errors=$errors\n";
