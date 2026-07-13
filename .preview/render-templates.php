<?php
/**
 * Phase 2 template harness — renders the catalog archive and a single review
 * page with fake product data, to prove the loops/partials don't fatal.
 * Not shipped.
 */
error_reporting( E_ALL & ~E_DEPRECATED );
define( 'ABSPATH', __DIR__ . '/' );
$THEME = dirname( __DIR__ ) . '/theme';

/* ---- Fake content ---- */
function _term( $name, $slug ) { return (object) array( 'name' => $name, 'slug' => $slug, 'term_id' => crc32( $slug ) ); }
$GLOBALS['__products'] = array(
	101 => array(
		'title' => 'EXO-S Back Assist', 'content' => '<p>The EXO-S is the bar against which we judge every back exo. After six weeks on three worksites it stayed comfortable and near-silent.</p><h2>In the field</h2><p>Donning takes under a minute. Assistance kicks in exactly when you bend.</p><ul><li>Near-silent operation</li><li>Light frame</li></ul>',
		'segment' => _term( 'Pro', 'pro' ), 'brand' => _term( 'Hilti', 'hilti' ),
		'meta' => array( 'type' => 'passive', 'body_area' => 'Lower back', 'weight' => '2.1 kg', 'assist' => 'Up to 25 kg', 'rating' => '4.5', 'price' => 'On quote', 'price_num' => 0, 'source_url' => 'https://example.com/hilti', 'verdict' => 'Best for repetitive heavy lifting — near-silent, light, barely noticeable once on.', 'specs' => "Frame: Carbon\nStandby: 12 h", 'pros' => "Passive design, nothing to charge\nVery light to wear at 2.1 kg\nFocused support for the lower back", 'cons' => "Price is on request only\nFixed assistance, no adaptive boost" ),
	),
	102 => array(
		'title' => 'Pro X Hip Exo', 'content' => '<p>An adaptive AI hip exo for the trail.</p>',
		'segment' => _term( 'Particulier', 'particulier' ), 'brand' => _term( 'Hypershell', 'hypershell' ),
		'meta' => array( 'type' => 'active', 'body_area' => 'Hips & legs', 'weight' => '1.8 kg', 'assist' => 'Adaptive boost', 'rating' => '4.2', 'price' => '$999', 'price_num' => 999, 'source_url' => '', 'verdict' => '', 'specs' => '' ),
	),
);

/* ---- Loop machinery ---- */
class WP_Query {
	public $ids; public $i = -1; public $found_posts;
	public function __construct( $arg = array() ) {
		if ( is_array( $arg ) && isset( $arg['__ids'] ) ) { $this->ids = $arg['__ids']; }
		elseif ( is_array( $arg ) && ( $arg['post_type'] ?? '' ) === 'post' ) { $this->ids = array(); }       // no blog posts
		else { $this->ids = array_keys( $GLOBALS['__products'] ); }
		$this->found_posts = count( $this->ids );
	}
	public function have_posts() { return $this->i + 1 < count( $this->ids ); }
	public function the_post() { $this->i++; $GLOBALS['__cur'] = $this->ids[ $this->i ]; }
}
function have_posts() { return $GLOBALS['wp_query']->have_posts(); }
function the_post() { $GLOBALS['wp_query']->the_post(); }
function wp_reset_postdata() { if ( isset( $GLOBALS['__main_cur'] ) ) { $GLOBALS['__cur'] = $GLOBALS['__main_cur']; } }

/* ---- Data accessors ---- */
function _P( $id = 0 ) { $id = $id ?: $GLOBALS['__cur']; return $GLOBALS['__products'][ $id ] ?? null; }
function get_the_ID() { return $GLOBALS['__cur']; }
function get_the_title( $p = 0 ) { $x = _P( is_object( $p ) ? $p->ID : $p ); return $x ? $x['title'] : ''; }
function the_title() { echo esc_html( get_the_title() ); }
function the_title_attribute( $a = array() ) { return esc_attr( get_the_title() ); }
function get_permalink( $p = 0 ) { return '#product-' . ( is_object( $p ) ? $p->ID : ( $p ?: $GLOBALS['__cur'] ) ); }
function the_permalink() { echo esc_url( get_permalink() ); }
function the_content() { $x = _P(); echo $x ? $x['content'] : ''; }
function has_post_thumbnail() { return false; }
function the_post_thumbnail() {}
function get_post_thumbnail_id( $p = 0 ) { return 0; }
function post_class( $c = '' ) { echo 'class="' . esc_attr( is_array( $c ) ? implode( ' ', $c ) : $c ) . '"'; }
function get_the_terms( $id, $tax ) { $x = _P( $id ); return ( $x && isset( $x[ $tax ] ) ) ? array( $x[ $tax ] ) : false; }
function get_term_link( $t ) { return '#term-' . ( is_object( $t ) ? $t->slug : $t ); }
function get_post_meta( $id, $key, $single = true ) { $x = _P( $id ); $k = str_replace( '_exovia_', '', $key ); return $x && isset( $x['meta'][ $k ] ) ? $x['meta'][ $k ] : ''; }

/* ---- Common WP stubs ---- */
function add_action() {} function add_filter() {} function add_theme_support() {} function register_nav_menus() {}
function remove_action() {} function remove_filter() {} if ( ! function_exists( 'is_admin' ) ) { function is_admin() { return false; } }
foreach ( array( 'is_tax', 'is_singular', 'is_post_type_archive', 'is_archive', 'is_front_page', 'is_home', 'is_page', 'is_single', 'is_category', 'is_tag', 'is_search' ) as $__ev_cond ) { if ( ! function_exists( $__ev_cond ) ) { eval( "function {$__ev_cond}() { return false; }" ); } } unset( $__ev_cond );
if ( ! function_exists( 'admin_url' ) ) { function admin_url( $p = '' ) { return '#' . $p; } }
if ( ! function_exists( 'wp_nonce_field' ) ) { function wp_nonce_field() {} }
function add_image_size() {} function load_theme_textdomain() {} function wp_enqueue_style() {} function wp_enqueue_script() {}
function __( $s, $d = null ) { return $s; } function esc_html__( $s, $d = null ) { return $s; }
function esc_html_e( $s, $d = null ) { echo $s; } function esc_attr_e( $s, $d = null ) { echo $s; }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_url( $s ) { return $s; } function esc_textarea( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function wp_kses_post( $s ) { return $s; } function antispambot( $s ) { return $s; }
function language_attributes() { echo 'lang="en-US"'; }
function bloginfo( $k ) { echo $k === 'charset' ? 'UTF-8' : 'EXOVIA'; }
function get_bloginfo( $k = 'name' ) { return $k === 'name' ? 'EXOVIA' : ''; }
function body_class( $c = '' ) { echo 'class="' . esc_attr( is_array( $c ) ? implode( ' ', $c ) : $c ) . '"'; }
function wp_body_open() {}
function wp_head() { echo '<link href="https://fonts.googleapis.com/css2?family=Saira:wght@500;600;700&family=Hanken+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="../theme/style.css"><title>EXOVIA preview</title>'; }
function wp_footer() { echo '<script src="../theme/assets/js/theme.js"></script>'; }
function get_search_query( $e = true ) { return ''; }
function get_attached_media( $type, $id = 0 ) { return array(); }
function home_url( $p = '/' ) { return '#'; } function has_custom_logo() { return false; } function the_custom_logo() {}
function get_option( $k ) { return 0; }
function get_post( $p = null ) { return $p === null ? ( $GLOBALS['__cur'] ?? ( $GLOBALS['__main_cur'] ?? 0 ) ) : $p; }
function post_type_exists( $t ) { return true; } function taxonomy_exists( $t ) { return true; }
function get_post_type_archive_link( $t ) { return '#catalog'; }
function get_term_by( $f, $v, $t ) { return _term( ucfirst( $v ), $v ); }
function is_wp_error( $t ) { return false; }
function get_page_by_path( $s ) { return null; }
function wp_parse_args( $a, $d ) { return array_merge( $d, (array) $a ); }
function add_query_arg( $k, $v = null, $url = null ) { return is_array( $k ) ? (string) $v : (string) $url . '?' . $k . '=' . $v; }
function wp_get_attachment_image_url( $id, $size ) { return false; }
function get_the_category( $id = 0 ) { return array(); }
function get_the_date( $f = '', $p = null ) { return date( $f ?: 'M j, Y' ); }
function has_excerpt( $p = 0 ) { return false; } function get_the_excerpt( $p = 0 ) { return ''; }
function wp_strip_all_tags( $s ) { return strip_tags( (string) $s ); }
function get_post_field( $f, $p ) { $x = _P( is_object( $p ) ? $p->ID : $p ); return $x ? $x['content'] : ''; }
function wp_trim_words( $t, $n, $m = '…' ) { return $t; }
function wp_get_post_terms( $id, $tax, $a = array() ) { $t = get_the_terms( $id, $tax ); return $t ? array( $t[0]->term_id ) : array(); }
function number_format_i18n( $n ) { return number_format( $n ); }
function _n( $s, $p, $n, $d = null ) { return $n == 1 ? $s : $p; }
function selected( $a, $b, $e = true ) { $r = ( (string) $a === (string) $b ) ? ' selected="selected"' : ''; if ( $e ) { echo $r; } return $r; }
function get_terms( $a = array() ) { $tax = $a['taxonomy'] ?? ''; if ( $tax === 'segment' ) { return array( _term( 'Pro', 'pro' ), _term( 'Particulier', 'particulier' ), _term( 'Santé', 'sante' ) ); } if ( $tax === 'brand' ) { return array( _term( 'Hilti', 'hilti' ), _term( 'Hypershell', 'hypershell' ) ); } return array(); }
function term_description( $t = 0 ) { return ''; }
function get_queried_object() { return _term( 'Pro', 'pro' ); }
function the_posts_pagination( $a = array() ) { echo '<nav class="pagination"><div class="nav-links"><span class="page-numbers current">1</span></div></nav>'; }
function wp_link_pages( $a = array() ) {}
function get_previous_post() { return false; } function get_next_post() { return false; }
function has_tag() { return false; } function get_the_tags() { return array(); }
function get_template_directory() { return dirname( __DIR__ ) . '/theme'; }
function get_template_directory_uri() { return '../theme'; }
function get_stylesheet_uri() { return '../theme/style.css'; }
function get_header() { include dirname( __DIR__ ) . '/theme/header.php'; }
function get_footer() { include dirname( __DIR__ ) . '/theme/footer.php'; }
function get_template_part( $slug, $name = null ) { include dirname( __DIR__ ) . '/theme/' . $slug . '.php'; }

require $THEME . '/functions.php';

/* ---- Render catalog ---- */
$GLOBALS['wp_query'] = new WP_Query();
$GLOBALS['__main_cur'] = null;
ob_start(); include $THEME . '/archive-exoskeleton.php'; $cat = ob_get_clean();
file_put_contents( __DIR__ . '/catalog.html', $cat );
echo 'catalog.html ' . strlen( $cat ) . " bytes\n";

/* ---- Render single review ---- */
$GLOBALS['wp_query'] = new WP_Query( array( '__ids' => array( 101 ) ) );
$GLOBALS['__main_cur'] = 101;
$GLOBALS['__cur'] = 101;
ob_start(); include $THEME . '/single-exoskeleton.php'; $single = ob_get_clean();
file_put_contents( __DIR__ . '/single.html', $single );
echo 'single.html ' . strlen( $single ) . " bytes\n";

foreach ( array( 'catalog' => $cat, 'single' => $single ) as $name => $h ) {
	if ( preg_match_all( '/\{\{.*?\}\}|<sc-(?:if|for)|<image-slot|style-hover=/', $h, $m ) ) {
		echo "WARN $name leftover: " . implode( ',', array_unique( $m[0] ) ) . "\n";
	}
}
echo "done\n";
