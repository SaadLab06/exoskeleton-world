<?php
/** Create a clean "Reviews" category and reassign the test article (2642) to it. */
error_reporting( E_ALL & ~E_DEPRECATED );
$ENV = 'E:/saad/world/.env.exo';
function envv( $k, $f ) { foreach ( file( $f ) as $l ) { if ( preg_match( '/^' . preg_quote( $k, '/' ) . '=(.*)$/', trim( $l ), $m ) ) { return trim( $m[1] ); } } return ''; }
$WP_URL = rtrim( envv( 'EXO_WP_URL', $ENV ), '/' );
$USR = envv( 'EXO_WP_USER', $ENV ); $PASS = preg_replace( '/\s+/', '', envv( 'EXO_WP_APP_PASSWORD', $ENV ) );
$CFG = sys_get_temp_dir() . '/exo_curl_cfg.txt'; file_put_contents( $CFG, 'user = "' . $USR . ':' . $PASS . "\"\n" );
$UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36';
function send( $path, $payload, $method = 'POST' ) {
	global $CFG, $WP_URL, $UA;
	$tmp = sys_get_temp_dir() . '/exo_c_' . md5( $path . microtime() ) . '.json'; file_put_contents( $tmp, json_encode( $payload ) );
	for ( $i = 0; $i < 4; $i++ ) {
		$res = (string) shell_exec( 'curl -s --max-time 60 -K ' . escapeshellarg( $CFG ) . ' -X ' . $method . ' -A ' . escapeshellarg( $UA ) . ' -H "Content-Type: application/json" --data-binary @' . escapeshellarg( $tmp ) . ' ' . escapeshellarg( $WP_URL . $path ) . ' -w "\n%{http_code}"' );
		$pos = strrpos( $res, "\n" ); $code = (int) substr( $res, $pos + 1 );
		if ( 0 !== $code ) { @unlink( $tmp ); return array( $code, json_decode( substr( $res, 0, $pos ), true ) ); }
		usleep( 800000 );
	}
	@unlink( $tmp ); return array( 0, null );
}
// 1. Create "Reviews" (idempotent: if it exists, the API returns the existing term id in the error data).
list( $code, $cat ) = send( '/wp-json/wp/v2/categories', array( 'name' => 'Reviews', 'slug' => 'reviews', 'description' => 'Independent exoskeleton reviews and field tests.' ) );
$cat_id = 0;
if ( is_array( $cat ) ) {
	if ( ! empty( $cat['id'] ) ) { $cat_id = (int) $cat['id']; }
	elseif ( ! empty( $cat['data']['term_id'] ) ) { $cat_id = (int) $cat['data']['term_id']; } // term_exists
	elseif ( ! empty( $cat['additional_data'][0]['term_id'] ) ) { $cat_id = (int) $cat['additional_data'][0]['term_id']; }
}
echo "Reviews category HTTP $code id=$cat_id\n";
if ( ! $cat_id ) { echo "could not resolve category id; aborting\n"; exit( 1 ); }
// 2. Reassign the test article.
list( $c2, $p ) = send( '/wp-json/wp/v2/posts/2642', array( 'categories' => array( $cat_id ) ) );
echo "Reassign post 2642 HTTP $c2 cats=" . ( is_array( $p ) ? json_encode( $p['categories'] ) : '?' ) . "\n";
