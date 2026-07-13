<?php
/** Create a test journal article on the live site (title, body, excerpt, category, featured image, FAQ meta). */
error_reporting( E_ALL & ~E_DEPRECATED );
$ENV = 'E:/saad/world/.env.exo';
function envv( $k, $f ) { foreach ( file( $f ) as $l ) { if ( preg_match( '/^' . preg_quote( $k, '/' ) . '=(.*)$/', trim( $l ), $m ) ) { return trim( $m[1] ); } } return ''; }
$WP_URL = rtrim( envv( 'EXO_WP_URL', $ENV ), '/' );
$USR    = envv( 'EXO_WP_USER', $ENV );
$PASS   = preg_replace( '/\s+/', '', envv( 'EXO_WP_APP_PASSWORD', $ENV ) );
$CFG    = sys_get_temp_dir() . '/exo_curl_cfg.txt';
file_put_contents( $CFG, 'user = "' . $USR . ':' . $PASS . "\"\n" );
$UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36';

function wp_get( $path ) {
	global $CFG, $WP_URL, $UA;
	for ( $i = 0; $i < 4; $i++ ) {
		$r = shell_exec( 'curl -s --max-time 50 -K ' . escapeshellarg( $CFG ) . ' -A ' . escapeshellarg( $UA ) . ' -H "Accept: application/json" ' . escapeshellarg( $WP_URL . $path ) );
		$d = json_decode( $r, true );
		if ( is_array( $d ) ) { return $d; }
		usleep( 700000 );
	}
	return null;
}
function wp_send( $path, $payload, $method = 'POST' ) {
	global $CFG, $WP_URL, $UA;
	$tmp = sys_get_temp_dir() . '/exo_art_' . md5( $path . microtime() ) . '.json';
	file_put_contents( $tmp, json_encode( $payload ) );
	for ( $i = 0; $i < 4; $i++ ) {
		$res = (string) shell_exec( 'curl -s --max-time 90 -K ' . escapeshellarg( $CFG ) . ' -X ' . $method . ' -A ' . escapeshellarg( $UA ) . ' -H "Content-Type: application/json" --data-binary @' . escapeshellarg( $tmp ) . ' ' . escapeshellarg( $WP_URL . $path ) . ' -w "\n%{http_code}"' );
		$pos = strrpos( $res, "\n" );
		$code = (int) substr( $res, $pos + 1 );
		if ( 0 !== $code ) { @unlink( $tmp ); return array( $code, json_decode( substr( $res, 0, $pos ), true ) ); }
		usleep( 800000 );
	}
	@unlink( $tmp );
	return array( 0, null );
}

// 1. Pick a category (prefer a content category; else first non-Uncategorized; else first).
$cats = wp_get( '/wp-json/wp/v2/categories?per_page=100&_fields=id,slug,name' );
$cat_id = 0;
if ( is_array( $cats ) ) {
	foreach ( $cats as $c ) {
		if ( in_array( $c['slug'], array( 'reviews', 'guides', 'news', 'journal', 'tests' ), true ) ) { $cat_id = $c['id']; break; }
	}
	if ( ! $cat_id ) { foreach ( $cats as $c ) { if ( 'uncategorized' !== $c['slug'] ) { $cat_id = $c['id']; break; } } }
	if ( ! $cat_id && $cats ) { $cat_id = $cats[0]['id']; }
}
echo "category id = $cat_id\n";

// 2. Pick a featured image from existing media (an exoskeleton image).
$media = wp_get( '/wp-json/wp/v2/media?per_page=20&media_type=image&_fields=id,mime_type,media_details' );
$feat = 0;
if ( is_array( $media ) ) {
	foreach ( $media as $m ) {
		$w = $m['media_details']['width'] ?? 0;
		if ( strpos( $m['mime_type'], 'image' ) === 0 && $w >= 800 ) { $feat = $m['id']; break; }
	}
	if ( ! $feat && $media ) { $feat = $media[0]['id']; }
}
echo "featured_media id = $feat\n";

// 3. The article.
$content = <<<HTML
<p>Hands free, weight on. The promise of an active shoulder exoskeleton is simple: take the load off your arms when you work overhead, and give it back to your body without you noticing. We spent two weeks with one to see how that promise holds up on a real site.</p>
<h2>What it actually does</h2>
<p>An overhead-support exoskeleton stores energy when you raise your arms and releases it to hold the position, so your shoulders are not carrying the full static load of a drill or a paint roller for minutes at a time. The effect is most obvious on the third hour, not the first.</p>
<h2>Where it shines</h2>
<p>Repetitive overhead tasks are the clear win: installing ductwork, sanding ceilings, fastening panels above shoulder height. The support is consistent and quiet, and the unit disappears under a jacket.</p>
<h2>Where it gets in the way</h2>
<p>Anything that mixes overhead work with frequent bending or load carrying is where the trade-offs show. The support that helps you up top can fight you when you crouch. Plan the task, not just the tool.</p>
<h2>Verdict</h2>
<p>For a narrow, repetitive overhead job, the comfort gain across a full shift is real and measurable. For mixed work, the case is weaker. Either way, a half-day trial on your own tasks tells you more than any spec sheet.</p>
HTML;

$faq = "Is an exoskeleton tiring to wear? | A well-fitted passive unit adds little felt weight and reduces shoulder fatigue over a shift. The straps need correct adjustment to avoid pressure points.\n"
	. "Does it need a battery? | Passive overhead-support models store and release mechanical energy and need no battery. Active models do, with run times that vary by manufacturer.\n"
	. "Can anyone wear one? | Most adults can, within the size range, but anyone with a shoulder or back condition should check with a healthcare professional first.";

list( $code, $post ) = wp_send( '/wp-json/wp/v2/posts', array(
	'title'      => 'Field test: living a full shift in an overhead-support exoskeleton',
	'slug'       => 'field-test-overhead-support-exoskeleton',
	'status'     => 'publish',
	'excerpt'    => 'Two weeks, one active shoulder exoskeleton, real overhead work. Where the support pays off, where it fights you, and whether it is worth a trial.',
	'content'    => $content,
	'categories' => $cat_id ? array( $cat_id ) : array(),
	'comment_status' => 'open',
	'featured_media' => $feat ?: null,
	'meta'       => array( '_exovia_faq' => $faq ),
) );
echo "CREATE post HTTP $code\n";
if ( is_array( $post ) && ! empty( $post['id'] ) ) {
	echo "  id={$post['id']}  link={$post['link']}\n";
	echo "  featured_media set = " . ( $post['featured_media'] ?? '?' ) . "\n";
	$got_faq = $post['meta']['_exovia_faq'] ?? '';
	echo "  _exovia_faq stored = " . ( $got_faq ? 'YES (' . strlen( $got_faq ) . ' chars)' : 'NO — meta not registered live yet (set after theme v1.5.1 upload)' ) . "\n";
} else {
	echo "  FAILED: " . substr( json_encode( $post ), 0, 300 ) . "\n";
}
