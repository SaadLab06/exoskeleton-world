<?php
/**
 * Offline preview harness — NOT shipped. Stubs just enough of WordPress to
 * render the homepage templates to static HTML so we can eyeball/screenshot
 * the fresh-install state (sample-data fallback path).
 */
error_reporting( E_ALL & ~E_DEPRECATED );

define( 'ABSPATH', __DIR__ . '/' );
$THEME = dirname( __DIR__ ) . '/theme';

/* ---- WP function stubs (defaults that force the sample-data path) ---- */
function add_action() {}
function add_filter() {}
function remove_action() {}
function remove_filter() {}
if ( ! function_exists( 'is_admin' ) ) { function is_admin() { return false; } }
function add_theme_support() {}
function register_nav_menus() {}
function add_image_size() {}
function load_theme_textdomain() {}
function wp_enqueue_style() {}
function wp_enqueue_script() {}

function __( $s, $d = null ) { return $s; }
function esc_html__( $s, $d = null ) { return $s; }
function esc_attr__( $s, $d = null ) { return $s; }
function esc_html_e( $s, $d = null ) { echo $s; }
function esc_attr_e( $s, $d = null ) { echo $s; }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_url( $s ) { return $s; }
function esc_textarea( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function wp_kses_post( $s ) { return $s; }
function antispambot( $s ) { return $s; }

function language_attributes() { echo 'lang="en-US"'; }
function bloginfo( $k ) { echo $k === 'charset' ? 'UTF-8' : 'Exoskeleton World'; }
function get_bloginfo( $k = 'name' ) { return $k === 'name' ? 'Exoskeleton World' : ''; }
function body_class( $c = '' ) { echo 'class="home ' . esc_attr( is_array( $c ) ? implode( ' ', $c ) : $c ) . '"'; }
function wp_body_open() {}
function wp_head() {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	echo '<link href="https://fonts.googleapis.com/css2?family=Saira:wght@500;600;700&family=Hanken+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet">' . "\n";
	echo '<link rel="stylesheet" href="../theme/style.css">' . "\n";
	echo '<title>Exoskeleton World — preview</title>';
}
function wp_footer() { echo '<script src="../theme/assets/js/theme.js"></script>'; }

function home_url( $p = '/' ) { return '#'; }
function get_search_query( $e = true ) { return ''; }
function has_custom_logo() { return false; }
function the_custom_logo() {}
function get_option( $k ) { return $k === 'admin_email' ? 'hello@exovia.com' : 0; }

function post_type_exists( $t ) { return false; }
function taxonomy_exists( $t ) { return false; }
function get_post_type_archive_link( $t ) { return ''; }
function get_term_by( $f, $v, $t ) { return false; }
function get_term_link( $t ) { return ''; }
function is_wp_error( $t ) { return false; }
function get_page_by_path( $s ) { return null; }
function get_permalink( $p = 0 ) { return '#'; }
function wp_parse_args( $a, $d ) { return array_merge( $d, (array) $a ); }
function get_posts( $a = array() ) { return array(); }
function add_query_arg( $k, $v = null, $url = null ) { return is_array( $k ) ? (string) $v : (string) $url; }
function wp_get_attachment_image_url( $id, $size ) { return false; }
function get_post_thumbnail_id( $p = 0 ) { return 0; }
function get_the_terms( $id, $tax ) { return false; }
function get_the_category( $id = 0 ) { return array(); }
function get_the_date( $f = '', $p = null ) { return date( $f ?: 'M j, Y' ); }
function get_the_title( $p = 0 ) { return ''; }
function has_excerpt( $p ) { return false; }
function get_the_excerpt( $p ) { return ''; }
function wp_strip_all_tags( $s ) { return strip_tags( (string) $s ); }
function get_post_field( $f, $p ) { return ''; }
function wp_trim_words( $t, $n, $m = '…' ) { return $t; }

class WP_Query {
	public $posts = array();
	public function __construct( $args = array() ) {}
	public function have_posts() { return false; }
}

function get_header() { include dirname( __DIR__ ) . '/theme/header.php'; }
function get_footer() { include dirname( __DIR__ ) . '/theme/footer.php'; }
function get_template_part( $slug, $name = null ) {}
function get_template_directory() { return dirname( __DIR__ ) . '/theme'; }
function get_template_directory_uri() { return '../theme'; }
function get_stylesheet_uri() { return '../theme/style.css'; }

function is_tax( $t = '', $term = '' ) { return false; }
function is_search() { return false; }
function is_404() { return false; }
function admin_url( $p = '' ) { return '/wp-admin/' . $p; }
function wp_nonce_field( $a = -1, $n = '_wpnonce', $r = true, $e = true ) { echo '<input type="hidden" name="' . $n . '" value="stub" />'; }

/* ---- Render ---- */
require $THEME . '/functions.php';

ob_start();
include $THEME . '/front-page.php';
$html = ob_get_clean();
file_put_contents( __DIR__ . '/home.html', $html );
echo "Wrote home.html (" . strlen( $html ) . " bytes)\n";

// Surface any leftover unconverted design tokens.
if ( preg_match_all( '/\{\{.*?\}\}|<sc-(?:if|for)|<image-slot|style-hover=/', $html, $m ) ) {
	echo "WARNING leftover design tokens: " . implode( ', ', array_unique( $m[0] ) ) . "\n";
} else {
	echo "OK no leftover design tokens\n";
}
