<?php
/**
 * Derive starter pros/cons for each product from its real attributes
 * (type, weight, body area, assistance, segment, price). Editorial drafts,
 * not invented numbers. Writes `pros` and `cons` (newline-joined) into
 * products.json. Re-runnable. Not shipped.
 */
$root = dirname( __DIR__ );
$path = $root . '/theme/data/products.json';
$d    = json_decode( file_get_contents( $path ), true );

function lcfirst_u( $s ) {
	$s = trim( $s );
	if ( '' === $s ) { return $s; }
	return mb_strtolower( mb_substr( $s, 0, 1 ) ) . mb_substr( $s, 1 );
}
function weight_kg( $w ) {
	return preg_match( '/([0-9]+(?:[.,][0-9]+)?)/', (string) $w, $m ) ? (float) str_replace( ',', '.', $m[1] ) : null;
}

foreach ( $d['products'] as &$p ) {
	$type = $p['type'] ?? '';
	$body = $p['body_area'] ?? '';
	$wgt  = $p['weight'] ?? '';
	$asst = $p['assist'] ?? '';
	$seg  = $p['segment'] ?? '';
	$pn   = (int) ( $p['price_num'] ?? 0 );
	$kg   = weight_kg( $wgt );

	$pros = array();
	if ( 'passive' === $type ) { $pros[] = 'Passive design, nothing to charge or boot up'; }
	elseif ( 'active' === $type ) { $pros[] = 'Powered assistance that adapts as you move'; }
	if ( null !== $kg && $kg <= 2.0 && $wgt ) { $pros[] = 'Very light to wear at ' . $wgt; }
	elseif ( null !== $kg && $kg <= 3.5 && $wgt ) { $pros[] = 'Light to wear at ' . $wgt; }
	if ( $body ) { $pros[] = 'Focused support for the ' . lcfirst_u( $body ); }
	if ( $asst ) { $pros[] = 'Real-world assistance: ' . lcfirst_u( $asst ); }
	if ( 'pro' === $seg ) { $pros[] = 'Built for repeated, full-shift use'; }
	elseif ( 'sante' === $seg ) { $pros[] = 'Designed for rehabilitation and recovery'; }
	elseif ( 'particulier' === $seg ) { $pros[] = 'Made for everyday and outdoor use'; }
	$pros = array_slice( array_values( array_unique( $pros ) ), 0, 4 );

	$cons = array();
	if ( 0 === $pn ) { $cons[] = 'Price is on request only'; }
	if ( 'active' === $type ) { $cons[] = 'Battery to charge and keep topped up'; }
	elseif ( 'passive' === $type ) { $cons[] = 'Fixed assistance, no adaptive boost'; }
	if ( null !== $kg && $kg >= 10 && $wgt ) { $cons[] = 'Heavier to handle at ' . $wgt; }
	if ( 'sante' === $seg ) { $cons[] = 'Typically a clinical, supervised device'; }
	if ( count( $cons ) < 2 ) { $cons[] = 'Independent hands-on rating still to come'; }
	if ( count( $cons ) < 2 ) { $cons[] = 'Some maker specifications not yet published'; }
	$cons = array_slice( array_values( array_unique( $cons ) ), 0, 3 );

	$p['pros'] = implode( "\n", $pros );
	$p['cons'] = implode( "\n", $cons );
}
unset( $p );

$json = json_encode( $d, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
file_put_contents( $path, $json );
file_put_contents( $root . '/data/products.json', $json );

// Report + sample.
$np = 0; $nc = 0;
foreach ( $d['products'] as $p ) { $np += (bool) $p['pros']; $nc += (bool) $p['cons']; }
echo "products with pros: $np / " . count( $d['products'] ) . ", with cons: $nc\n\n";
foreach ( $d['products'] as $p ) {
	if ( stripos( $p['model'], 'Lift Care' ) !== false ) {
		echo "SAMPLE (" . $p['model'] . "):\nPROS:\n  " . str_replace( "\n", "\n  ", $p['pros'] ) . "\nCONS:\n  " . str_replace( "\n", "\n  ", $p['cons'] ) . "\n";
		break;
	}
}
