<?php
/**
 * Finalize exoskeletonworld.com after v1.0.6 is uploaded:
 *  1. import all 62 products (+meta +terms +images) via the theme's REST endpoint, batched
 *  2. create Contact / About / Privacy / How-we-test / Journal pages
 *  3. set Site Title, static front page + posts page
 *  4. verify
 * Not shipped.
 */
error_reporting( E_ALL & ~E_DEPRECATED );
$ENV = 'E:/saad/world/.env.exo';
function envv( $k, $f ) { foreach ( file( $f ) as $l ) { if ( preg_match( '/^' . preg_quote( $k, '/' ) . '=(.*)$/', trim( $l ), $m ) ) { return trim( $m[1] ); } } return ''; }
$WP_URL = rtrim( envv( 'EXO_WP_URL', $ENV ), '/' );
$USR    = envv( 'EXO_WP_USER', $ENV );
$PASS   = preg_replace( '/\s+/', '', envv( 'EXO_WP_APP_PASSWORD', $ENV ) );
$CFG    = sys_get_temp_dir() . '/exo_curl_cfg.txt';
file_put_contents( $CFG, 'user = "' . $USR . ':' . $PASS . "\"\n" );

function wp_req( $method, $path, $body = null ) {
	global $CFG, $WP_URL;
	$args = ' -s --max-time 300 -K ' . escapeshellarg( $CFG ) . ' -X ' . $method . ' -H "Accept: application/json"';
	$tmp  = null;
	if ( null !== $body ) {
		$tmp   = tempnam( sys_get_temp_dir(), 'wpb' );
		file_put_contents( $tmp, json_encode( $body ) );
		$args .= ' -H "Content-Type: application/json" --data-binary @' . escapeshellarg( $tmp );
	}
	$cmd = 'curl' . $args . ' ' . escapeshellarg( $WP_URL . $path ) . ' -w "\n%{http_code}"';
	$res = (string) shell_exec( $cmd );
	if ( $tmp ) { @unlink( $tmp ); }
	$pos = strrpos( $res, "\n" );
	return array( 'code' => (int) substr( $res, $pos + 1 ), 'data' => json_decode( substr( $res, 0, $pos ), true ), 'raw' => substr( $res, 0, $pos ) );
}

/* ---- 1. Import products via the theme endpoint, batched ---- */
fwrite( STDERR, "Importing products (batched, with images)…\n" );
$probe = wp_req( 'POST', '/wp-json/exovia/v1/import?offset=0&limit=1&images=0' );
if ( 200 !== $probe['code'] || ! isset( $probe['data']['total'] ) ) {
	fwrite( STDERR, "ENDPOINT NOT READY (is v1.0.6 uploaded?): HTTP {$probe['code']} " . substr( $probe['raw'], 0, 200 ) . "\n" );
	exit( 1 );
}
$total = (int) $probe['data']['total'];
$sum   = array( 'created' => 0, 'updated' => 0, 'images' => 0, 'errors' => 0 );
$batch = 6;
for ( $off = 0; $off < $total; $off += $batch ) {
	$r = wp_req( 'POST', "/wp-json/exovia/v1/import?update=1&images=1&offset=$off&limit=$batch" );
	if ( 200 !== $r['code'] ) { fwrite( STDERR, "  batch @$off FAILED: " . substr( $r['raw'], 0, 160 ) . "\n" ); continue; }
	foreach ( array( 'created', 'updated', 'images', 'errors' ) as $k ) { $sum[ $k ] += (int) $r['data'][ $k ]; }
	fwrite( STDERR, "  @$off: +{$r['data']['created']} new, +{$r['data']['updated']} upd, +{$r['data']['images']} img\n" );
}
fwrite( STDERR, 'IMPORT DONE: ' . json_encode( $sum ) . "\n\n" );

/* ---- 2. Pages ---- */
$pages = array(
	'home'           => array( 'Home', '<p>Welcome to Exoskeleton World.</p>' ),
	'journal'        => array( 'Journal', '<p>Reviews, comparisons and guides.</p>' ),
	'contact'        => array( 'Contact', "<h2>Get in touch</h2><p>Questions about a model, a comparison, or a recommendation for your use case? Send us a message using the form below and we'll get back to you.</p><p><em>Tip: drop your WPForms (or Contact Form 7) shortcode here to make this form live.</em></p>" ),
	'about'          => array( 'About', "<h2>Independent, reader-supported</h2><p>Exoskeleton World is an independent catalog and guide. We test, review and compare exoskeletons across every major brand — for work, everyday life, and recovery. We don't sell devices.</p>" ),
	'privacy-policy' => array( 'Privacy Policy', '<p>This page describes how Exoskeleton World handles your data. Replace this with your full privacy policy before launch.</p>' ),
	'how-we-test'    => array( 'How we test', "<h2>Our method</h2><p>Every model is assessed on real-world fit, assistance, comfort over a full session, and value. Ratings are editorial and independent.</p>" ),
);
$ids = array();
foreach ( $pages as $slug => $pg ) {
	$ex = wp_req( 'GET', '/wp-json/wp/v2/pages?slug=' . $slug . '&status=publish,draft&_fields=id' );
	if ( 200 === $ex['code'] && ! empty( $ex['data'] ) ) {
		$ids[ $slug ] = $ex['data'][0]['id'];
		fwrite( STDERR, "  page '$slug' exists (#{$ids[$slug]})\n" );
		continue;
	}
	$r = wp_req( 'POST', '/wp-json/wp/v2/pages', array( 'title' => $pg[0], 'slug' => $slug, 'status' => 'publish', 'content' => $pg[1] ) );
	if ( isset( $r['data']['id'] ) ) { $ids[ $slug ] = $r['data']['id']; fwrite( STDERR, "  page '$slug' created (#{$ids[$slug]})\n" ); }
	else { fwrite( STDERR, "  page '$slug' FAILED: " . substr( $r['raw'], 0, 120 ) . "\n" ); }
}

/* ---- 3. Settings: title, static front + posts page ---- */
$set = array( 'title' => 'Exoskeleton World' );
if ( isset( $ids['home'] ) ) { $set['show_on_front'] = 'page'; $set['page_on_front'] = $ids['home']; }
if ( isset( $ids['journal'] ) ) { $set['page_for_posts'] = $ids['journal']; }
$r = wp_req( 'POST', '/wp-json/wp/v2/settings', $set );
fwrite( STDERR, 'SETTINGS: HTTP ' . $r['code'] . ' title="' . ( $r['data']['title'] ?? '?' ) . '"\n' );

/* ---- 4. Verify ---- */
$v = wp_req( 'GET', '/wp-json/wp/v2/exoskeleton?per_page=1&_fields=id' );
$withImg = wp_req( 'GET', '/wp-json/wp/v2/exoskeleton?per_page=100&_fields=id,featured_media' );
$imgCount = 0; foreach ( $withImg['data'] ?? array() as $row ) { if ( ! empty( $row['featured_media'] ) ) { $imgCount++; } }
fwrite( STDERR, "\nVERIFY: catalog has " . count( $withImg['data'] ?? array() ) . " products, $imgCount with images\n" );
echo "FINALIZE COMPLETE\n";
