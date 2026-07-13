<?php
/**
 * Remove email addresses from live site content (REST).
 *   1. Surgically strip mailto links + bare emails from the Contact page
 *      (preserves any other content the user may have added).
 *   2. Scan every page and post for remaining email addresses and report them.
 *
 * Run:  php .preview/remote-fix-contact.php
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
	$args = ' -s --max-time 90 -K ' . escapeshellarg( $CFG ) . ' -X ' . $method . ' -H "Accept: application/json"';
	$tmp  = null;
	if ( null !== $body ) { $tmp = tempnam( sys_get_temp_dir(), 'wpb' ); file_put_contents( $tmp, json_encode( $body ) ); $args .= ' -H "Content-Type: application/json" --data-binary @' . escapeshellarg( $tmp ); }
	$res = (string) shell_exec( 'curl' . $args . ' ' . escapeshellarg( $WP_URL . $path ) . ' -w "\n%{http_code}"' );
	if ( $tmp ) { @unlink( $tmp ); }
	$pos = strrpos( $res, "\n" );
	return array( 'code' => (int) substr( $res, $pos + 1 ), 'data' => json_decode( substr( $res, 0, $pos ), true ) );
}

/** Remove mailto anchors, bare emails, and resulting orphan punctuation. */
function strip_emails( $html ) {
	// <a ... href="mailto:...">label</a>  ->  remove entirely
	$html = preg_replace( '/<a\b[^>]*href="mailto:[^"]*"[^>]*>.*?<\/a>/is', '', $html );
	// bare email addresses
	$html = preg_replace( '/[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}/i', '', $html );
	// "Email ." / "Email." / "Email  ." leftovers, and doubled spaces
	$html = preg_replace( '/\bEmail\s*\.?/i', '', $html );
	$html = preg_replace( '/[ \t]{2,}/', ' ', $html );
	$html = preg_replace( '/\s+<\/p>/', '</p>', $html );
	return $html;
}

$EMAIL_RE = '/[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}/i';

/* ---- 1. Contact page ---- */
$cp = wp_req( 'GET', '/wp-json/wp/v2/pages?slug=contact&context=edit&_fields=id,content' );
if ( 200 === $cp['code'] && ! empty( $cp['data'][0]['id'] ) ) {
	$id  = $cp['data'][0]['id'];
	$raw = $cp['data'][0]['content']['raw'] ?? '';
	if ( preg_match( $EMAIL_RE, $raw ) || stripos( $raw, 'mailto:' ) !== false ) {
		$new = trim( strip_emails( $raw ) );
		// If stripping emptied the body, fall back to clean default copy.
		if ( strlen( strip_tags( $new ) ) < 20 ) {
			$new = "<h2>Get in touch</h2>\n<p>Questions about a model, a comparison, or a recommendation for your use case? Send us a message using the form below and we'll get back to you.</p>\n<p><em>Tip: drop your WPForms (or Contact Form 7) shortcode here to make this form live.</em></p>";
		}
		$up = wp_req( 'POST', '/wp-json/wp/v2/pages/' . $id, array( 'content' => $new ) );
		echo in_array( $up['code'], array( 200, 201 ), true )
			? "Contact page #$id: email removed OK\n"
			: "Contact page #$id: UPDATE FAILED HTTP {$up['code']}\n";
	} else {
		echo "Contact page #$id: no email present — nothing to do\n";
	}
} else {
	echo "Contact page: not found (HTTP {$cp['code']})\n";
}

/* ---- 2. Scan all pages + posts for remaining emails ---- */
echo "\n-- scanning pages & posts for remaining emails --\n";
$found = 0;
foreach ( array( 'pages', 'posts' ) as $type ) {
	for ( $page = 1; $page <= 5; $page++ ) {
		$r = wp_req( 'GET', "/wp-json/wp/v2/$type?per_page=100&page=$page&context=edit&_fields=id,title,content" );
		if ( 200 !== $r['code'] || empty( $r['data'] ) ) { break; }
		foreach ( $r['data'] as $row ) {
			$raw = $row['content']['raw'] ?? '';
			if ( preg_match_all( $EMAIL_RE, $raw, $m ) ) {
				$found++;
				$t = html_entity_decode( $row['title']['raw'] ?? $row['title']['rendered'] ?? '', ENT_QUOTES, 'UTF-8' );
				echo "  $type #{$row['id']} \"$t\": " . implode( ', ', array_unique( $m[0] ) ) . "\n";
			}
		}
		if ( count( $r['data'] ) < 100 ) { break; }
	}
}
echo $found ? "\n$found item(s) still contain an email (listed above).\n" : "\nNo emails remain in any page or post.\n";
