<?php
/**
 * Push SEO metadata (_exovia_meta_title / _exovia_meta_desc) to the live site
 * via the REST API. Requires the EXOVIA theme (inc/seo.php) to be ACTIVE first,
 * since it registers the meta for REST.
 *
 *   DRY=1 php remote-meta.php     → print what would be pushed, write nothing
 *   LIMIT=3 php remote-meta.php   → only first 3 products
 *   php remote-meta.php           → push pages + all products
 *
 * Not shipped.
 */
error_reporting( E_ALL & ~E_DEPRECATED );
$ENV = 'E:/saad/world/.env.exo';
function envv( $k, $f ) { foreach ( file( $f ) as $l ) { if ( preg_match( '/^' . preg_quote( $k, '/' ) . '=(.*)$/', trim( $l ), $m ) ) { return trim( $m[1] ); } } return ''; }
$WP_URL = rtrim( envv( 'EXO_WP_URL', $ENV ), '/' );
$USR    = envv( 'EXO_WP_USER', $ENV );
$PASS   = preg_replace( '/\s+/', '', envv( 'EXO_WP_APP_PASSWORD', $ENV ) );
$CFG    = sys_get_temp_dir() . '/exo_meta_cfg.txt';
file_put_contents( $CFG, 'user = "' . $USR . ':' . $PASS . "\"\n" );

$DRY   = getenv( 'DRY' ) === '1';
$LIMIT = (int) getenv( 'LIMIT' );

function wp_req( $method, $path, $body = null ) {
	global $CFG, $WP_URL;
	$args = ' -s --max-time 90 -K ' . escapeshellarg( $CFG ) . ' -X ' . $method . ' -H "Accept: application/json"';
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

/* ---- text helpers ---- */
function clean_text( $s ) {
	$s = (string) $s;
	$s = strtr( $s, array( "\xE2\x80\x98" => "'", "\xE2\x80\x99" => "'", "\xE2\x80\x9C" => '"', "\xE2\x80\x9D" => '"', "\xE2\x80\x93" => '-', "\xE2\x80\x94" => '-', "\xEF\xBF\xBD" => '' ) );
	$s = preg_replace( '/\s+/u', ' ', wp_strip_all_tags_lite( $s ) );
	return trim( $s );
}
function wp_strip_all_tags_lite( $s ) { return trim( preg_replace( '/<[^>]*>/', '', $s ) ); }
function clip( $s, $max = 160 ) {
	$s = clean_text( $s );
	if ( strlen( $s ) <= $max ) { return $s; }
	$cut = substr( $s, 0, $max );
	$sp  = strrpos( $cut, ' ' );
	return rtrim( $sp ? substr( $cut, 0, $sp ) : $cut, " ,.;:" ) . '…';
}
function norm( $s ) { return preg_replace( '/[^a-z0-9]/', '', strtolower( clean_text( $s ) ) ); }

$BRAND = 'Exoskeleton World';
$pushed = 0; $skipped = 0;

/* =========================================================================
 * 1. MAIN PAGES — EN metadata adapted/translated from exosquelette.fr.
 * ====================================================================== */
$pages = array(
	'home'           => array( 'Exoskeleton World — Reviews, Comparisons & Buying Guides', 'Independent exoskeleton reviews and side-by-side comparisons for work, everyday life and rehabilitation. Find the exoskeleton that fits your life — no sales pitch.' ),
	'about'          => array( 'About Exoskeleton World — Independent Exoskeleton Reviews', 'Who we are and why we test exoskeletons independently. Our mission: help you choose the right exoskeleton for industry, everyday life and rehabilitation.' ),
	'contact'        => array( 'Contact Us | Exoskeleton World', 'Questions about exoskeletons or need a recommendation? Get in touch with the Exoskeleton World team for independent, no-pressure advice.' ),
	'how-we-test'    => array( 'How We Test Exoskeletons | Exoskeleton World', 'Our independent testing methodology — the criteria, real-world trials and scoring behind every exoskeleton review and comparison we publish.' ),
	'journal'        => array( 'Exoskeleton Journal — News, Guides & Reviews', 'The latest exoskeleton news, buying guides and in-depth reviews across industrial, everyday and medical use.' ),
	'privacy-policy' => array( 'Privacy Policy | Exoskeleton World', 'How Exoskeleton World collects, uses and protects your personal data.' ),
);

echo "== PAGES ==\n";
foreach ( $pages as $slug => $meta ) {
	$r = wp_req( 'GET', '/wp-json/wp/v2/pages?slug=' . rawurlencode( $slug ) . '&_fields=id,slug' );
	if ( 200 !== $r['code'] || empty( $r['data'][0]['id'] ) ) { echo "  ?? $slug — not found (code {$r['code']})\n"; $skipped++; continue; }
	$id = (int) $r['data'][0]['id'];
	$title = clean_text( $meta[0] ); $desc = clip( $meta[1], 165 );
	printf( "  #%d %-16s  T:%s\n%44sD:%s\n", $id, $slug, $title, '', $desc );
	if ( ! $DRY ) {
		$w = wp_req( 'POST', '/wp-json/wp/v2/pages/' . $id, array( 'meta' => array( '_exovia_meta_title' => $title, '_exovia_meta_desc' => $desc ) ) );
		if ( $w['code'] >= 200 && $w['code'] < 300 ) { $pushed++; } else { echo "    !! write failed code {$w['code']}\n"; }
	}
}

/* =========================================================================
 * 2. PRODUCTS — auto-generated EN metadata from products.json.
 * ====================================================================== */
$pj = json_decode( file_get_contents( 'E:/saad/world/theme/data/products.json' ), true )['products'];
$by_norm = array();
$by_slug = array();
foreach ( $pj as $p ) {
	$by_norm[ norm( $p['model'] ) ] = $p;
	// Match the importer's post_name: brand + model (deduped), slugified — this
	// disambiguates products that share a model name (e.g. Ski Mojo / Marine Mojo).
	$ev_model = (string) $p['model'];
	$ev_brand = (string) ( isset( $p['brand'] ) ? $p['brand'] : '' );
	$ev_src   = ( '' !== $ev_brand && stripos( $ev_model, $ev_brand ) === false ) ? $ev_brand . ' ' . $ev_model : $ev_model;
	$by_slug[ trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $ev_src ) ), '-' ) ] = $p;
}

$live = array();
for ( $pg = 1; $pg <= 5; $pg++ ) {
	$d = wp_req( 'GET', '/wp-json/wp/v2/exoskeleton?per_page=100&page=' . $pg . '&orderby=id&order=asc&_fields=id,title,slug' );
	if ( 200 !== $d['code'] || empty( $d['data'] ) ) { break; }
	foreach ( $d['data'] as $row ) { $live[] = $row; }
	if ( count( $d['data'] ) < 100 ) { break; }
}

echo "\n== PRODUCTS (" . count( $live ) . " live) ==\n";
$n = 0;
foreach ( $live as $row ) {
	$id    = (int) $row['id'];
	$title_live = clean_text( $row['title']['rendered'] );
	$slug_live = isset( $row['slug'] ) ? (string) $row['slug'] : '';
	if ( '' !== $slug_live && isset( $by_slug[ $slug_live ] ) ) { $p = $by_slug[ $slug_live ]; }
	elseif ( isset( $by_norm[ norm( $title_live ) ] ) ) { $p = $by_norm[ norm( $title_live ) ]; }
	else { $p = null; }
	if ( ! $p ) { echo "  ?? #$id $title_live — no products.json match\n"; $skipped++; continue; }

	// Title: use the clean model name; prepend brand only if not already present.
	$model = clean_text( $p['model'] );
	$brand = clean_text( $p['brand'] );
	$name  = ( $brand && strpos( norm( $model ), norm( $brand ) ) === false ) ? "$brand $model" : $model;
	$meta_title = "$name Review | $BRAND";

	// Description: the cleaned product summary, clipped; fall back to a built line.
	// First strip leftover GL/scrape artifacts: "LGL 0 ", "GL 1 ", and a stray
	// "L" glued to the brand ("Lottobock"→"Ottobock", "LHypershell"→"Hypershell").
	$raw = preg_replace( '/\b(?:L?GL)\s*\d+\s*/i', '', (string) $p['summary'] );
	if ( '' !== $brand ) {
		$raw = preg_replace( '/\bL' . preg_quote( $brand, '/' ) . '\b/i', $brand, $raw );
	}
	$desc = ucfirst( clip( $raw, 162 ) );
	if ( strlen( $desc ) < 40 ) {
		$bits = array_filter( array( $brand, $model, $p['type'] ? $p['type'] . ' exoskeleton' : 'exoskeleton', $p['body_area'] ) );
		$desc = clip( 'Independent review of the ' . implode( ' ', $bits ) . ' — specs, pros and cons, price and our verdict.', 162 );
	}

	if ( $LIMIT && $n >= $LIMIT ) { break; }
	$n++;
	printf( "  #%d %-26s  T:%s\n", $id, $title_live, $meta_title );
	printf( "%34sD:%s\n", '', $desc );
	if ( ! $DRY ) {
		$w = wp_req( 'POST', '/wp-json/wp/v2/exoskeleton/' . $id, array( 'meta' => array( '_exovia_meta_title' => $meta_title, '_exovia_meta_desc' => $desc ) ) );
		if ( $w['code'] >= 200 && $w['code'] < 300 ) { $pushed++; } else { echo "    !! write failed code {$w['code']}\n"; }
	}
}

echo "\n" . ( $DRY ? '[DRY RUN] ' : '' ) . "pushed=$pushed skipped=$skipped\n";
