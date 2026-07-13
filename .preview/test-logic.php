<?php
/**
 * Focused logic test for the Phase 2 spec parser. Not shipped.
 * Run: php test-logic.php
 */
error_reporting( E_ALL & ~E_DEPRECATED );
define( 'ABSPATH', __DIR__ . '/' );

function add_action() {}
function add_filter() {}
function __( $s, $d = null ) { return $s; }
function get_template_directory() { return dirname( __DIR__ ) . '/theme'; }

// Fixture-backed meta store.
$GLOBALS['__meta'] = array(
	'type'      => 'passive',
	'body_area' => 'Lower back',
	'weight'    => '2.1 kg',
	'assist'    => 'Up to 25 kg',
	'specs'     => "Battery: 8 h\nMotors: Dual\nIP rating: IP54\nStandalone line",
);
function get_post_meta( $id, $key, $single = true ) {
	$k = str_replace( '_exovia_', '', $key );
	return isset( $GLOBALS['__meta'][ $k ] ) ? $GLOBALS['__meta'][ $k ] : '';
}

require dirname( __DIR__ ) . '/theme/functions.php';

$rows = exovia_spec_rows( 1 );

function assert_eq( $actual, $expected, $msg ) {
	if ( $actual === $expected ) {
		echo "PASS  $msg\n";
	} else {
		echo "FAIL  $msg\n  expected: " . var_export( $expected, true ) . "\n  actual:   " . var_export( $actual, true ) . "\n";
		$GLOBALS['__fail'] = true;
	}
}

// Structured fields first (in fixed order), then freeform lines.
assert_eq( $rows[0], array( 'Type', 'Passive' ), 'type capitalised, first' );
assert_eq( $rows[1], array( 'Body area', 'Lower back' ), 'body area' );
assert_eq( $rows[2], array( 'Weight', '2.1 kg' ), 'weight' );
assert_eq( $rows[3], array( 'Assistance', 'Up to 25 kg' ), 'assist' );
assert_eq( $rows[4], array( 'Battery', '8 h' ), 'freeform "Label: Value" split' );
assert_eq( $rows[5], array( 'Motors', 'Dual' ), 'freeform 2' );
assert_eq( $rows[6], array( 'IP rating', 'IP54' ), 'colon-in-value kept (limit 2)' );
assert_eq( $rows[7], array( '', 'Standalone line' ), 'line without colon → value only' );
assert_eq( count( $rows ), 8, 'row count' );

// Empty product → no rows.
$GLOBALS['__meta'] = array();
assert_eq( exovia_spec_rows( 2 ), array(), 'empty product yields no spec rows' );

echo empty( $GLOBALS['__fail'] ) ? "\nALL PASSED\n" : "\nFAILURES\n";
exit( empty( $GLOBALS['__fail'] ) ? 0 : 1 );
