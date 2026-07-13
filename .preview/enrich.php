<?php
/**
 * Post-process products.json: fill blank type / body_area by scanning the
 * already-translated English content. No DeepL calls. Re-runnable.
 */
$root = dirname( __DIR__ );
$path = $root . '/theme/data/products.json';
$d    = json_decode( file_get_contents( $path ), true );

$tf = 0;
$bf = 0;
foreach ( $d['products'] as &$p ) {
	$txt = strtolower( strip_tags( $p['content'] ?? '' ) );

	if ( empty( $p['type'] ) && $txt ) {
		$active  = preg_match( '/\b(active|powered|motor|motorized|motorised|battery|electric|actuator|robotic)\b/', $txt );
		$passive = preg_match( '/\b(passive|spring|unpowered|without a motor|no motor|purely mechanical|mechanical support)\b/', $txt );
		if ( $active && ! $passive ) { $p['type'] = 'active'; $tf++; }
		elseif ( $passive && ! $active ) { $p['type'] = 'passive'; $tf++; }
		elseif ( $active && $passive ) {
			$p['type'] = preg_match( '/\b(motor|battery|motorized|motorised|actuator)\b/', $txt ) ? 'active' : 'passive';
			$tf++;
		}
	}

	if ( empty( $p['body_area'] ) && $txt ) {
		$bm = array(
			'lower back' => 'Lower back', 'lumbar' => 'Lower back', 'shoulder' => 'Shoulders',
			'hip' => 'Hips & legs', 'knee' => 'Knees', 'full body' => 'Full body', 'whole body' => 'Full body',
			'lower limb' => 'Lower limbs', 'ankle' => 'Ankle', 'elbow' => 'Arms & elbows', ' back' => 'Lower back',
		);
		foreach ( $bm as $k => $v ) {
			if ( strpos( $txt, $k ) !== false ) { $p['body_area'] = $v; $bf++; break; }
		}
	}
}
unset( $p );

$json = json_encode( $d, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
file_put_contents( $path, $json );
file_put_contents( $root . '/data/products.json', $json );

echo "type filled: $tf, body filled: $bf\n";
echo 'types now: ' . json_encode( array_count_values( array_filter( array_column( $d['products'], 'type' ) ) ) ) . "\n";
echo 'bodies now: ' . json_encode( array_count_values( array_filter( array_column( $d['products'], 'body_area' ) ) ) ) . "\n";
