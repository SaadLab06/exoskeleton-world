<?php
/**
 * Build a real English products.json from the 62 products on
 * moj-egzoszkielet.pl (the user's own WP site, via authorised REST API),
 * translating the French editorial content to English with DeepL Pro.
 * Not shipped — a one-off catalog builder.
 */
error_reporting( E_ALL & ~E_DEPRECATED );
$ROOT = dirname( __DIR__ );
$P    = __DIR__;
$ENV  = 'E:/Saad/wordpress/.env';

function envv( $k, $ENV ) {
	foreach ( file( $ENV ) as $l ) {
		if ( preg_match( '/^' . preg_quote( $k, '/' ) . '=(.*)$/', trim( $l ), $m ) ) {
			return trim( $m[1] );
		}
	}
	return '';
}
$DKEY = envv( 'DEEPL_API_KEY', $ENV );

$all = json_decode( file_get_contents( "$P/_all.json" ), true );
if ( ! is_array( $all ) ) {
	fwrite( STDERR, "no _all.json\n" );
	exit( 1 );
}

// Needle (lowercase, matched anywhere in the title) => canonical brand.
// Order matters: most specific / multi-word first.
$BRAND_MAP = array(
	'german bionic' => 'German Bionic', 'apogee' => 'German Bionic', 'cray x' => 'German Bionic',
	'c- brace' => 'Ottobock', 'c-brace' => 'Ottobock', 'paexo' => 'Ottobock', 'ottobock' => 'Ottobock',
	'exo-01' => 'Hilti', 'exo- 01' => 'Hilti', 'exo-s' => 'Hilti', 'exo- s' => 'Hilti', 'hilti' => 'Hilti',
	'mate- xt' => 'Comau', 'mate-xt' => 'Comau', 'comau' => 'Comau',
	'angel legs' => 'Angel Robotics', 'angel robotics' => 'Angel Robotics',
	'max suitx' => 'SuitX', 'phoenix' => 'SuitX', 'shoulderx' => 'SuitX', 'suitx' => 'SuitX', 'suit x' => 'SuitX',
	'przechodzenie osobiste' => 'ReWalk', 'rewalk' => 'ReWalk',
	'atalante' => 'Wandercraft', 'wandercraft' => 'Wandercraft',
	'eksonr' => 'Ekso Bionics', 'ekso' => 'Ekso Bionics',
	'keeogo' => 'B-Temia', 'hank' => 'Gogoa', 'gogoa' => 'Gogoa', 'agilik' => 'Gobio', 'gobio' => 'Gobio',
	'hal ' => 'Cyberdyne', 'cyberdyne' => 'Cyberdyne', 'hulc' => 'Lockheed Martin',
	'axossuit' => 'Axosuits', 'axosuit' => 'Axosuits', 'able' => 'Able Human Motion',
	'dnsys' => 'Dnsys', 'hypershell' => 'Hypershell', 'vigx' => 'Vigx', 'japet' => 'Japet',
	'skelex' => 'Skelex', 'hunic' => 'Hunic', 'archelis' => 'Archelis', 'omnisuit' => 'Omnisuit',
	'mafell' => 'MAFELL', 'abilitech' => 'Abilitech', 'bisko' => 'Bisko', 'altuo' => 'ALTUO',
	'biolift' => 'Biolift', 'laevo' => 'Laevo', 'auxivo' => 'Auxivo',
);
$CAT_SEG = array( 126 => 'pro', 128 => 'pro', 198 => 'pro', 127 => 'particulier', 199 => 'particulier', 125 => 'sante' );

/** Split rendered HTML into ordered clean text blocks. */
function parse_blocks( $html ) {
	$blocks = array();
	if ( preg_match_all( '#<(h2|h3|h4|p|li)\b[^>]*>(.*?)</\1>#is', $html, $m, PREG_SET_ORDER ) ) {
		foreach ( $m as $mm ) {
			$text = trim( html_entity_decode( strip_tags( $mm[2] ), ENT_QUOTES, 'UTF-8' ) );
			$text = trim( preg_replace( '/\s+/u', ' ', $text ) );
			if ( '' === $text || '&nbsp;' === $text ) {
				continue;
			}
			$tag = strtolower( $mm[1] );
			if ( 'li' === $tag || 'h4' === $tag ) {
				$tag = 'p';
			}
			$blocks[] = array( 'tag' => $tag, 'text' => $text );
		}
	}
	return $blocks;
}

// ---- 1. Parse products + collect text to translate ----
$items    = array();
$segments = array();
foreach ( $all as $p ) {
	$title = trim( html_entity_decode( $p['title']['rendered'] ?? '', ENT_QUOTES, 'UTF-8' ) );
	if ( '' === $title ) {
		continue;
	}
	$slug    = $p['slug'] ?? '';
	$content = $p['content']['rendered'] ?? '';
	$lc      = mb_strtolower( strip_tags( $content ), 'UTF-8' );

	// segment from category
	$seg = '';
	foreach ( (array) ( $p['product_cat'] ?? array() ) as $cid ) {
		if ( isset( $CAT_SEG[ $cid ] ) ) { $seg = $CAT_SEG[ $cid ]; break; }
	}

	// brand: curated map first, then first word of a multi-word title, else blank.
	$brand = '';
	$tl    = mb_strtolower( $title, 'UTF-8' );
	foreach ( $BRAND_MAP as $needle => $canon ) {
		if ( mb_strpos( $tl, $needle ) !== false ) { $brand = $canon; break; }
	}
	$words = preg_split( '/\s+/', trim( $title ) );
	if ( '' === $brand && count( $words ) > 1 && preg_match( '/^[A-Za-z][A-Za-z\-]{1,}$/', $words[0] ) ) {
		$brand = $words[0];
	}
	// model: strip a leading brand token to avoid "Dnsys Dnsys X1" repetition.
	$model = $title;
	if ( '' !== $brand && stripos( $title, $brand ) === 0 ) {
		$m = trim( substr( $title, strlen( $brand ) ) );
		if ( '' !== $m ) { $model = $m; }
	}

	// type (FR heuristic, active markers win on tie)
	$type = '';
	$active  = preg_match( '/motoris|moteur|batterie|électr|electr|actif|active/u', $lc );
	$passive = preg_match( '/passif|passive|sans moteur|ressort|mécanique|mecanique/u', $lc );
	if ( $active && ! $passive ) { $type = 'active'; }
	elseif ( $passive && ! $active ) { $type = 'passive'; }
	elseif ( $active && $passive ) { $type = preg_match( '/motoris|moteur|batterie/u', $lc ) ? 'active' : 'passive'; }

	// body area (FR heuristic)
	$body = '';
	$bm = array( 'lombaire' => 'Lower back', 'le dos' => 'Lower back', 'du dos' => 'Lower back', 'épaule' => 'Shoulders', 'epaule' => 'Shoulders', 'hanche' => 'Hips & legs', 'jambe' => 'Hips & legs', 'genou' => 'Knees', 'membre inférieur' => 'Lower limbs', 'corps entier' => 'Full body', 'tout le corps' => 'Full body' );
	foreach ( $bm as $fr => $en ) {
		if ( mb_strpos( $lc, $fr ) !== false ) { $body = $en; break; }
	}

	// weight — only plausible device weights (0 < w <= 30 kg); larger numbers are payloads.
	$weight = '';
	if ( preg_match( '/(\d{1,2}(?:[.,]\d)?)\s*kg/u', $lc, $wm ) ) {
		$wv = (float) str_replace( ',', '.', $wm[1] );
		if ( $wv > 0 && $wv <= 30 ) { $weight = str_replace( ',', '.', $wm[1] ) . ' kg'; }
	}

	// image (reference only)
	$img = $p['_embedded']['wp:featuredmedia'][0]['source_url'] ?? '';

	$blocks = parse_blocks( $content );
	$start  = count( $segments );
	foreach ( $blocks as $b ) { $segments[] = $b['text']; }

	$items[] = array(
		'title' => $title, 'slug' => $slug, 'model' => $model, 'brand' => $brand,
		'segment' => $seg, 'type' => $type, 'body_area' => $body, 'weight' => $weight,
		'image_url' => $img, 'start' => $start, 'count' => count( $blocks ),
		'tags' => array_column( $blocks, 'tag' ),
	);
}

$char_total = array_sum( array_map( 'mb_strlen', $segments ) );
fwrite( STDERR, count( $items ) . ' products, ' . count( $segments ) . " text blocks, ~$char_total chars to translate\n" );

// Dry run: inspect the mapping without spending any DeepL credits.
if ( '1' === getenv( 'DRY' ) ) {
	foreach ( $items as $it ) {
		fwrite( STDERR, sprintf( "%-15s | %-22s | %-12s | %-8s | %-7s | %s\n",
			mb_substr( $it['brand'], 0, 15 ), mb_substr( $it['model'], 0, 22 ),
			$it['segment'] ?: '— NONE', $it['type'] ?: '—', $it['weight'] ?: '', $it['count'] . ' blk' ) );
	}
	fwrite( STDERR, "\nsegments: " . json_encode( array_count_values( array_filter( array_column( $items, 'segment' ) ) ) ) . "\n" );
	fwrite( STDERR, 'types: ' . json_encode( array_count_values( array_filter( array_column( $items, 'type' ) ) ) ) . "\n" );
	fwrite( STDERR, 'missing segment: ' . count( array_filter( $items, function ( $x ) { return '' === $x['segment']; } ) ) . "\n" );
	exit( 0 );
}

// ---- 2. Translate via DeepL Pro, batched ----
function deepl_batch( $texts, $key ) {
	$out  = array();
	$n    = count( $texts );
	$tmp  = sys_get_temp_dir();
	$cfg  = $tmp . '/dl_cfg.txt';
	$body = $tmp . '/dl_body.txt';
	// Key lives only in the config file (kept off the command line / transcript).
	file_put_contents( $cfg, 'header = "Authorization: DeepL-Auth-Key ' . $key . "\"\n" );

	for ( $i = 0; $i < $n; $i += 40 ) {
		$batch  = array_slice( $texts, $i, 40 );
		$fields = 'target_lang=EN-US'; // omit source_lang → DeepL auto-detects (FR / stray PL)
		foreach ( $batch as $t ) { $fields .= '&text=' . rawurlencode( $t ); }
		file_put_contents( $body, $fields );

		$cmd = 'curl -s --max-time 90 -K ' . escapeshellarg( $cfg )
			. ' -X POST --data @' . escapeshellarg( $body )
			. ' ' . escapeshellarg( 'https://api.deepl.com/v2/translate' );
		$res = shell_exec( $cmd );
		$d   = json_decode( (string) $res, true );
		if ( ! isset( $d['translations'] ) ) {
			fwrite( STDERR, 'DeepL failed: ' . substr( (string) $res, 0, 300 ) . "\n" );
			@unlink( $cfg ); @unlink( $body );
			exit( 1 );
		}
		foreach ( $d['translations'] as $tr ) { $out[] = $tr['text']; }
		fwrite( STDERR, '  translated ' . count( $out ) . "/$n\n" );
		usleep( 300000 );
	}
	@unlink( $cfg );
	@unlink( $body );
	return $out;
}
$translated = deepl_batch( $segments, $DKEY );

// ---- 3. Reassemble + emit products.json ----
$products = array();
foreach ( $items as $it ) {
	$html  = '';
	$first = '';
	for ( $i = 0; $i < $it['count']; $i++ ) {
		$t = trim( $translated[ $it['start'] + $i ] ?? '' );
		if ( '' === $t ) { continue; }
		$tag   = $it['tags'][ $i ];
		$html .= "<$tag>" . htmlspecialchars( $t, ENT_QUOTES, 'UTF-8' ) . "</$tag>\n";
		if ( '' === $first && 'p' === $tag ) { $first = $t; }
	}
	$summary = $first ? mb_substr( $first, 0, 220 ) : '';

	$products[] = array(
		'import_key' => $it['slug'],
		'model'      => $it['model'],
		'brand'      => $it['brand'],
		'segment'    => $it['segment'],
		'type'       => $it['type'],
		'body_area'  => $it['body_area'],
		'weight'     => $it['weight'],
		'assist'     => '',
		'rating'     => '',
		'price'      => 'On quote',
		'price_num'  => 0,
		'source_url' => '',
		'image_url'  => $it['image_url'],
		'summary'    => $summary,
		'verdict'    => '',
		'specs'      => '',
		'content'    => trim( $html ),
	);
}

$payload = array(
	'_meta' => array(
		'version'    => 2,
		'source'     => 'Translated FR->EN (DeepL Pro) from the owner\'s own WordPress site moj-egzoszkielet.pl via authorised REST API. Not scraped from any third party.',
		'generated'  => count( $products ) . ' products',
		'disclaimer' => 'Brand derived from title; segment from category; type/body/weight inferred from content (verify in admin). Prices show "On quote" — set real prices per product. Images are NOT bundled (image_url kept for reference only); add licensed Featured images. See IMAGE-LICENSING.md.',
	),
	'products' => $products,
);

$json = json_encode( $payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
file_put_contents( "$ROOT/theme/data/products.json", $json );
file_put_contents( "$ROOT/data/products.json", $json );

// segment distribution
$dist = array_count_values( array_filter( array_column( $products, 'segment' ) ) );
fwrite( STDERR, 'DONE: ' . count( $products ) . " products written. segments: " . json_encode( $dist ) . "\n" );
echo "ok\n";
