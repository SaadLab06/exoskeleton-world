<?php
/**
 * Integration test for the product importer. Stubs WP's CRUD layer, runs the
 * real exovia_run_import() against the real data/products.json, and asserts
 * creation, meta/term mapping, and idempotency. Not shipped.
 */
error_reporting( E_ALL & ~E_DEPRECATED );
define( 'ABSPATH', __DIR__ . '/' );

function add_action() {}
function __( $s, $d = null ) { return $s; }
function get_template_directory() { return dirname( __DIR__ ) . '/theme'; }

/* Fake store */
$GLOBALS['POSTS'] = array();
$GLOBALS['META']  = array();
$GLOBALS['TERMS'] = array();
$GLOBALS['NEXT']  = 100;

function sanitize_title( $s ) { return preg_replace( '/[^a-z0-9-]+/', '-', strtolower( trim( (string) $s ) ) ); }
function sanitize_text_field( $s ) { return trim( preg_replace( '/\s+/', ' ', strip_tags( (string) $s ) ) ); }
function sanitize_textarea_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function wp_kses_post( $s ) { return $s; }
function esc_url_raw( $s ) { return (string) $s; }
function is_wp_error( $x ) { return ( $x instanceof WP_Error ); }
class WP_Error {}

function wp_insert_post( $arr, $wp_error = false ) {
	$id = $GLOBALS['NEXT']++;
	$GLOBALS['POSTS'][ $id ] = $arr;
	return $id;
}
function wp_update_post( $arr, $wp_error = false ) {
	$id = (int) $arr['ID'];
	$GLOBALS['POSTS'][ $id ] = array_merge( $GLOBALS['POSTS'][ $id ] ?? array(), $arr );
	return $id;
}
function update_post_meta( $id, $k, $v ) { $GLOBALS['META'][ $id ][ $k ] = $v; }
function delete_post_meta( $id, $k ) { unset( $GLOBALS['META'][ $id ][ $k ] ); }
function get_posts( $args ) {
	// Only supports the importer's lookup: by _exovia_import_key meta.
	$key = $args['meta_value'] ?? '';
	foreach ( $GLOBALS['META'] as $id => $m ) {
		if ( ( $m['_exovia_import_key'] ?? null ) === $key ) {
			return array( $id );
		}
	}
	return array();
}
function wp_set_object_terms( $id, $terms, $tax, $append = false ) {
	$GLOBALS['TERMS'][ $id ][ $tax ] = (array) $terms;
}
function get_term_by( $field, $value, $tax ) {
	$map = array( 'pro' => 11, 'particulier' => 12, 'sante' => 13 );
	if ( 'segment' === $tax && isset( $map[ $value ] ) ) {
		return (object) array( 'term_id' => $map[ $value ] );
	}
	return false;
}

require dirname( __DIR__ ) . '/theme/inc/importer.php';

$fail = false;
function check( $cond, $msg ) {
	global $fail;
	echo ( $cond ? 'PASS  ' : 'FAIL  ' ) . $msg . "\n";
	if ( ! $cond ) { $fail = true; }
}

/* Data-driven: assert against whatever products.json currently ships. */
$data = json_decode( file_get_contents( get_template_directory() . '/data/products.json' ), true );
$N    = count( $data['products'] );

/* --- First run: everything created --- */
$r1 = exovia_run_import( false );
check( $N === $r1['created'], "first run creates all $N (got {$r1['created']})" );
check( 0 === $r1['errors'], 'first run: 0 errors' );
check( count( $GLOBALS['POSTS'] ) === $N, "exactly $N posts in store" );

/* --- Spot-check the first branded product's mapping --- */
$sample = null;
foreach ( $data['products'] as $pp ) {
	if ( ! empty( $pp['brand'] ) && ! empty( $pp['segment'] ) ) { $sample = $pp; break; }
}
check( null !== $sample, 'found a branded sample product' );
$sid = null;
if ( $sample ) {
	$want = sanitize_title( $sample['import_key'] );
	foreach ( $GLOBALS['META'] as $id => $m ) {
		if ( ( $m['_exovia_import_key'] ?? '' ) === $want ) { $sid = $id; break; }
	}
}
check( null !== $sid, "sample '{$sample['import_key']}' imported" );
if ( $sid ) {
	check( $GLOBALS['POSTS'][ $sid ]['post_title'] === sanitize_text_field( $sample['model'] ), 'title = model' );
	check( $GLOBALS['TERMS'][ $sid ]['brand'] === array( sanitize_text_field( $sample['brand'] ) ), 'brand term set' );
	check( ! empty( $GLOBALS['TERMS'][ $sid ]['segment'] ), 'segment term set' );
	check( ! empty( $GLOBALS['POSTS'][ $sid ]['post_content'] ), 'translated content imported' );
}

/* --- Idempotency: second run skips all --- */
$r2 = exovia_run_import( false );
check( 0 === $r2['created'] && $N === $r2['skipped'], "re-run skips all $N (created {$r2['created']}, skipped {$r2['skipped']})" );
check( count( $GLOBALS['POSTS'] ) === $N, "still $N posts — no duplicates" );

/* --- Update mode: second run updates all --- */
$r3 = exovia_run_import( true );
check( $N === $r3['updated'] && 0 === $r3['created'], "update mode updates all $N (got {$r3['updated']})" );
check( count( $GLOBALS['POSTS'] ) === $N, "still $N posts after update" );

echo $fail ? "\nFAILURES\n" : "\nALL PASSED\n";
exit( $fail ? 1 : 0 );
