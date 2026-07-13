<?php
/**
 * Push cleaned (GL-free) content + excerpt to each live product via REST,
 * independent of the theme's bundled products.json. Aligns server products
 * (id ascending) with products.json order, with a title sanity check.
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

function wp_req( $method, $path, $body = null ) {
	global $CFG, $WP_URL;
	$args = ' -s --max-time 90 -K ' . escapeshellarg( $CFG ) . ' -X ' . $method . ' -H "Accept: application/json"';
	$tmp  = null;
	if ( null !== $body ) { $tmp = tempnam( sys_get_temp_dir(), 'wpb' ); file_put_contents( $tmp, json_encode( $body ) ); $args .= ' -H "Content-Type: application/json" --data-binary @' . escapeshellarg( $tmp ); }
	$res = (string) shell_exec( 'curl' . $args . ' ' . escapeshellarg( $WP_URL . $path ) . ' -w "\n%{http_code}"' );
	if ( $tmp ) { @unlink( $tmp ); }
	$pos = strrpos( $res, "\n" );
	return array( 'code' => (int) substr( $res, $pos + 1 ), 'data' => json_decode( substr( $res, 0, $pos ), true ) );
}

$products = json_decode( file_get_contents( $ROOT . '/theme/data/products.json' ), true )['products'];

$server = array();
for ( $page = 1; $page <= 5; $page++ ) {
	$r = wp_req( 'GET', '/wp-json/wp/v2/exoskeleton?per_page=100&page=' . $page . '&orderby=id&order=asc&_fields=id,title' );
	if ( 200 !== $r['code'] || empty( $r['data'] ) ) { break; }
	foreach ( $r['data'] as $row ) { $server[] = $row; }
	if ( count( $r['data'] ) < 100 ) { break; }
}
fwrite( STDERR, count( $server ) . ' server products, ' . count( $products ) . " in data\n" );

$ok = 0; $skip = 0; $mism = 0;
foreach ( $server as $i => $sp ) {
	$pj = $products[ $i ] ?? null;
	if ( ! $pj ) { continue; }
	$stitle = trim( html_entity_decode( $sp['title']['rendered'], ENT_QUOTES, 'UTF-8' ) );
	if ( stripos( $stitle, (string) $pj['model'] ) === false && stripos( (string) $pj['model'], $stitle ) === false ) {
		$mism++; fwrite( STDERR, "  ? idx $i mismatch server='$stitle' data='" . $pj['model'] . "' — skip\n" ); continue;
	}
	$r = wp_req( 'POST', '/wp-json/wp/v2/exoskeleton/' . $sp['id'], array(
		'content' => $pj['content'] ?? '',
		'excerpt' => $pj['summary'] ?? '',
	) );
	if ( in_array( $r['code'], array( 200, 201 ), true ) ) { $ok++; } else { $skip++; fwrite( STDERR, "  #{$sp['id']} HTTP {$r['code']}\n" ); }
	if ( 0 === $i % 10 ) { fwrite( STDERR, "  ...$i\n" ); }
	usleep( 80000 );
}
echo "CONTENT PUSHED: ok=$ok skipped=$skip mismatch=$mism\n";
