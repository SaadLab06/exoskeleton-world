<?php
/**
 * Remove the "GL <n>" placeholder artifacts (broken tokens from the spun source
 * content) across products.json content + summary, and tidy the punctuation
 * they leave behind. Re-runnable. Not shipped.
 */
$root = dirname( __DIR__ );
$path = $root . '/theme/data/products.json';
$d    = json_decode( file_get_contents( $path ), true );

function clean_gl( $s ) {
	if ( '' === $s ) { return $s; }
	// Drop the token plus any single preceding space: "Hunic GL 5 weighs" -> "Hunic weighs".
	$s = preg_replace( '/\s?\bGL\s?\d+\b/u', '', $s );
	// Tidy the gaps it leaves.
	$s = preg_replace( '/\s+([,.;:!?])/u', '$1', $s );   // " ," -> ","
	$s = preg_replace( '/\(\s+/u', '(', $s );            // "( " -> "("
	$s = preg_replace( '/\s+\)/u', ')', $s );            // " )" -> ")"
	$s = preg_replace( '/[ \t]{2,}/u', ' ', $s );        // collapse double spaces
	$s = preg_replace( '/\s+<\/(p|h2|h3|h4)>/u', '</$1>', $s );
	$s = preg_replace( '/(<(?:p|h2|h3|h4)>)\s+/u', '$1', $s );
	$s = str_replace( array( ' ,', ' .', ',,', ' ”', '“ ' ), array( ',', '.', ',', '”', '“' ), $s );
	return trim( $s );
}

$before = 0; $after = 0;
foreach ( $d['products'] as &$p ) {
	foreach ( array( 'content', 'summary', 'verdict' ) as $f ) {
		if ( ! empty( $p[ $f ] ) ) {
			$before += preg_match_all( '/\bGL\s?\d+\b/u', $p[ $f ] );
			$p[ $f ] = clean_gl( $p[ $f ] );
			$after  += preg_match_all( '/\bGL\s?\d+\b/u', $p[ $f ] );
		}
	}
}
unset( $p );

$json = json_encode( $d, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
file_put_contents( $path, $json );
file_put_contents( $root . '/data/products.json', $json );

echo "GL tokens before: $before, after: $after\n";
// Show a cleaned sample.
foreach ( $d['products'] as $p ) {
	if ( stripos( $p['model'], 'Lift Care' ) !== false ) {
		echo "\nSAMPLE (" . $p['model'] . "):\n" . substr( strip_tags( $p['content'] ), 0, 360 ) . "\n";
		break;
	}
}
