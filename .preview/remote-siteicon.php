<?php
/**
 * Set the live site's favicon (Site Icon) and switch the site language to
 * English (en_US) via the REST API. Independent of the theme upload.
 *
 *   DRY=1 php remote-siteicon.php   → inspect current settings only
 *   php remote-siteicon.php         → upload icon + set site_icon + language
 *
 * Not shipped.
 */
error_reporting( E_ALL & ~E_DEPRECATED );
$ENV = 'E:/saad/world/.env.exo';
function envv( $k, $f ) { foreach ( file( $f ) as $l ) { if ( preg_match( '/^' . preg_quote( $k, '/' ) . '=(.*)$/', trim( $l ), $m ) ) { return trim( $m[1] ); } } return ''; }
$WP_URL = rtrim( envv( 'EXO_WP_URL', $ENV ), '/' );
$USR    = envv( 'EXO_WP_USER', $ENV );
$PASS   = preg_replace( '/\s+/', '', envv( 'EXO_WP_APP_PASSWORD', $ENV ) );
$CFG    = sys_get_temp_dir() . '/exo_icon_cfg.txt';
file_put_contents( $CFG, 'user = "' . $USR . ':' . $PASS . "\"\n" );
$DRY = getenv( 'DRY' ) === '1';

function wp_req( $method, $path, $body = null ) {
	global $CFG, $WP_URL;
	$args = ' -s --max-time 120 -K ' . escapeshellarg( $CFG ) . ' -X ' . $method . ' -H "Accept: application/json"';
	$tmp  = null;
	if ( null !== $body ) {
		$tmp   = tempnam( sys_get_temp_dir(), 'wpb' );
		file_put_contents( $tmp, json_encode( $body ) );
		$args .= ' -H "Content-Type: application/json" --data-binary @' . escapeshellarg( $tmp );
	}
	$res = (string) shell_exec( 'curl' . $args . ' ' . escapeshellarg( $WP_URL . $path ) . ' -w "\n%{http_code}"' );
	if ( $tmp ) { @unlink( $tmp ); }
	$pos = strrpos( $res, "\n" );
	return array( 'code' => (int) substr( $res, $pos + 1 ), 'data' => json_decode( substr( $res, 0, $pos ), true ) );
}

// 1. Inspect current settings.
$s = wp_req( 'GET', '/wp-json/wp/v2/settings' );
echo "Current language : " . var_export( $s['data']['language'] ?? '(?)', true ) . "\n";
echo "Current site_icon: " . var_export( $s['data']['site_icon'] ?? '(?)', true ) . "\n";

if ( $DRY ) { echo "[DRY] stopping.\n"; exit; }

// 2. Upload favicon.png as a media attachment.
$png = 'E:/saad/world/theme/assets/favicon.png';
$cmd = 'curl -s --max-time 120 -K ' . escapeshellarg( $CFG )
	. ' -X POST -H "Content-Type: image/png" -H "Content-Disposition: attachment; filename=exoskeleton-world-icon.png"'
	. ' --data-binary @' . escapeshellarg( $png )
	. ' ' . escapeshellarg( $WP_URL . '/wp-json/wp/v2/media' ) . ' -w "\n%{http_code}"';
$res = (string) shell_exec( $cmd );
$pos = strrpos( $res, "\n" );
$code = (int) substr( $res, $pos + 1 );
$media = json_decode( substr( $res, 0, $pos ), true );
$icon_id = (int) ( $media['id'] ?? 0 );
echo "Uploaded icon    : id=$icon_id (code $code)\n";
if ( ! $icon_id ) { echo "!! upload failed\n"; exit( 1 ); }

// 3. Set site_icon + language=en_US ('' = site default English).
$w = wp_req( 'POST', '/wp-json/wp/v2/settings', array( 'site_icon' => $icon_id, 'language' => '' ) );
echo "Set settings code: {$w['code']}\n";
echo "New language : " . var_export( $w['data']['language'] ?? '(?)', true ) . "\n";
echo "New site_icon: " . var_export( $w['data']['site_icon'] ?? '(?)', true ) . "\n";
echo ( $w['code'] >= 200 && $w['code'] < 300 ) ? "OK\n" : "PROBLEM\n";
