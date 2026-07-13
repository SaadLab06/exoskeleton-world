<?php
/**
 * Content model: the `exoskeleton` custom post type, the `segment` and `brand`
 * taxonomies, native meta boxes, term seeding, and catalog filtering.
 *
 * @package EXOVIA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Custom post type: exoskeleton (archive = the catalog)
 * ---------------------------------------------------------------------- */

function exovia_register_cpt() {
	$labels = array(
		'name'               => _x( 'Exoskeletons', 'post type general name', 'exovia' ),
		'singular_name'      => _x( 'Exoskeleton', 'post type singular name', 'exovia' ),
		'menu_name'          => __( 'Exoskeletons', 'exovia' ),
		'add_new'            => __( 'Add New', 'exovia' ),
		'add_new_item'       => __( 'Add New Exoskeleton', 'exovia' ),
		'edit_item'          => __( 'Edit Exoskeleton', 'exovia' ),
		'new_item'           => __( 'New Exoskeleton', 'exovia' ),
		'view_item'          => __( 'View Exoskeleton', 'exovia' ),
		'search_items'       => __( 'Search Exoskeletons', 'exovia' ),
		'not_found'          => __( 'No exoskeletons found', 'exovia' ),
		'not_found_in_trash' => __( 'No exoskeletons found in Trash', 'exovia' ),
		'all_items'          => __( 'All Exoskeletons', 'exovia' ),
	);

	register_post_type( 'exoskeleton', array(
		'labels'       => $labels,
		'public'       => true,
		'has_archive'  => 'catalog',
		'menu_icon'    => 'dashicons-universal-access-alt',
		'menu_position'=> 5,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields' ),
		'rewrite'      => array( 'slug' => 'catalog', 'with_front' => false ),
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'exovia_register_cpt' );

/* -------------------------------------------------------------------------
 * Taxonomies: segment (Pro / Particulier / Santé) and brand
 * ---------------------------------------------------------------------- */

function exovia_register_taxonomies() {
	register_taxonomy( 'segment', 'exoskeleton', array(
		'labels'            => array(
			'name'          => _x( 'Segments', 'taxonomy general name', 'exovia' ),
			'singular_name' => _x( 'Segment', 'taxonomy singular name', 'exovia' ),
			'menu_name'     => __( 'Segments', 'exovia' ),
			'all_items'     => __( 'All Segments', 'exovia' ),
			'edit_item'     => __( 'Edit Segment', 'exovia' ),
			'add_new_item'  => __( 'Add New Segment', 'exovia' ),
		),
		'public'            => true,
		'hierarchical'      => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'segment', 'with_front' => false ),
	) );

	register_taxonomy( 'brand', 'exoskeleton', array(
		'labels'            => array(
			'name'          => _x( 'Brands', 'taxonomy general name', 'exovia' ),
			'singular_name' => _x( 'Brand', 'taxonomy singular name', 'exovia' ),
			'menu_name'     => __( 'Brands', 'exovia' ),
			'all_items'     => __( 'All Brands', 'exovia' ),
			'edit_item'     => __( 'Edit Brand', 'exovia' ),
			'add_new_item'  => __( 'Add New Brand', 'exovia' ),
		),
		'public'            => true,
		'hierarchical'      => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'brand', 'with_front' => false ),
	) );
}
add_action( 'init', 'exovia_register_taxonomies' );

/** Seed the three fixed segments + flush rewrites on theme activation. */
function exovia_activate() {
	exovia_register_cpt();
	exovia_register_taxonomies();

	$segments = array( 'Pro' => 'pro', 'Particulier' => 'particulier', 'Santé' => 'sante' );
	foreach ( $segments as $name => $slug ) {
		if ( ! term_exists( $slug, 'segment' ) ) {
			wp_insert_term( $name, 'segment', array( 'slug' => $slug ) );
		}
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'exovia_activate' );

/* -------------------------------------------------------------------------
 * Meta fields (brand + segment live in taxonomies; these are the rest)
 * ---------------------------------------------------------------------- */

function exovia_meta_fields() {
	return array(
		'model'      => array( 'label' => __( 'Model', 'exovia' ), 'type' => 'text', 'placeholder' => 'e.g. EXO-S Back Assist' ),
		'type'       => array( 'label' => __( 'Type', 'exovia' ), 'type' => 'select', 'options' => array( '' => '—', 'active' => 'Active', 'passive' => 'Passive' ) ),
		'body_area'  => array( 'label' => __( 'Body area', 'exovia' ), 'type' => 'text', 'placeholder' => 'e.g. Lower back' ),
		'weight'     => array( 'label' => __( 'Weight', 'exovia' ), 'type' => 'text', 'placeholder' => 'e.g. 2.1 kg' ),
		'assist'     => array( 'label' => __( 'Assistance', 'exovia' ), 'type' => 'text', 'placeholder' => 'e.g. Up to 25 kg' ),
		'rating'     => array( 'label' => __( 'Rating (0–5)', 'exovia' ), 'type' => 'number', 'step' => '0.1', 'min' => '0', 'max' => '5' ),
		'price'      => array( 'label' => __( 'Price (display)', 'exovia' ), 'type' => 'text', 'placeholder' => 'e.g. $999 or On quote' ),
		'price_num'  => array( 'label' => __( 'Price (number, for filtering; 0 = on quote)', 'exovia' ), 'type' => 'number', 'step' => '1', 'min' => '0' ),
		'source_url' => array( 'label' => __( 'Source URL', 'exovia' ), 'type' => 'url', 'placeholder' => 'https://…' ),
		'specs'      => array( 'label' => __( 'Key specs (one “Label: Value” per line)', 'exovia' ), 'type' => 'textarea' ),
		'verdict'    => array( 'label' => __( 'Editorial verdict', 'exovia' ), 'type' => 'textarea' ),
		'pros'       => array( 'label' => __( 'Pros (one per line)', 'exovia' ), 'type' => 'textarea' ),
		'cons'       => array( 'label' => __( 'Cons (one per line)', 'exovia' ), 'type' => 'textarea' ),
		'audience'   => array( 'label' => __( 'Who it’s for / usage (one per line)', 'exovia' ), 'type' => 'textarea' ),
		'faq'        => array( 'label' => __( 'FAQ (one “Question | Answer” per line)', 'exovia' ), 'type' => 'textarea' ),
	);
}

/** Expose product meta to the REST API so it can be read/written remotely. */
function exovia_register_meta_rest() {
	$numeric = array( 'rating' => 1, 'price_num' => 1 );
	$auth    = function () { return current_user_can( 'edit_posts' ); };
	$keys    = array_keys( exovia_meta_fields() );
	$keys[]  = 'import_key';
	foreach ( $keys as $key ) {
		register_post_meta( 'exoskeleton', '_exovia_' . $key, array(
			'type'          => isset( $numeric[ $key ] ) ? 'number' : 'string',
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => $auth,
		) );
	}
}
add_action( 'init', 'exovia_register_meta_rest' );

function exovia_add_meta_box() {
	add_meta_box( 'exovia_details', __( 'Exoskeleton details', 'exovia' ), 'exovia_render_meta_box', 'exoskeleton', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'exovia_add_meta_box' );

function exovia_render_meta_box( $post ) {
	wp_nonce_field( 'exovia_save_meta', 'exovia_meta_nonce' );
	echo '<style>.exovia-meta{display:grid;gap:14px}.exovia-meta label{display:block;font-weight:600;margin-bottom:4px}.exovia-meta input,.exovia-meta select,.exovia-meta textarea{width:100%}.exovia-meta textarea{min-height:80px}</style>';
	echo '<div class="exovia-meta">';
	foreach ( exovia_meta_fields() as $key => $f ) {
		$val = get_post_meta( $post->ID, '_exovia_' . $key, true );
		$id  = 'exovia_' . $key;
		echo '<div><label for="' . esc_attr( $id ) . '">' . esc_html( $f['label'] ) . '</label>';
		if ( 'textarea' === $f['type'] ) {
			printf( '<textarea id="%1$s" name="%1$s">%2$s</textarea>', esc_attr( $id ), esc_textarea( $val ) );
		} elseif ( 'select' === $f['type'] ) {
			printf( '<select id="%1$s" name="%1$s">', esc_attr( $id ) );
			foreach ( $f['options'] as $ov => $ol ) {
				printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $ov ), selected( $val, $ov, false ), esc_html( $ol ) );
			}
			echo '</select>';
		} else {
			$extra = '';
			foreach ( array( 'step', 'min', 'max', 'placeholder' ) as $a ) {
				if ( isset( $f[ $a ] ) ) {
					$extra .= sprintf( ' %s="%s"', $a, esc_attr( $f[ $a ] ) );
				}
			}
			printf( '<input type="%1$s" id="%2$s" name="%2$s" value="%3$s"%4$s />', esc_attr( $f['type'] ), esc_attr( $id ), esc_attr( $val ), $extra );
		}
		echo '</div>';
	}
	echo '</div>';
}

function exovia_save_meta( $post_id ) {
	if ( ! isset( $_POST['exovia_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['exovia_meta_nonce'] ), 'exovia_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( exovia_meta_fields() as $key => $f ) {
		$id = 'exovia_' . $key;
		if ( ! isset( $_POST[ $id ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $id ] );

		switch ( $f['type'] ) {
			case 'url':
				$val = esc_url_raw( $raw );
				break;
			case 'number':
				$val = ( '' === $raw ) ? '' : ( $raw + 0 );
				break;
			case 'textarea':
				$val = sanitize_textarea_field( $raw );
				break;
			case 'select':
				$val = array_key_exists( $raw, $f['options'] ) ? $raw : '';
				break;
			default:
				$val = sanitize_text_field( $raw );
		}

		if ( '' === $val ) {
			delete_post_meta( $post_id, '_exovia_' . $key );
		} else {
			update_post_meta( $post_id, '_exovia_' . $key, $val );
		}
	}
}
add_action( 'save_post_exoskeleton', 'exovia_save_meta' );

/* -------------------------------------------------------------------------
 * Blog post FAQ (articles). Reuses the "Question | Answer per line"
 * convention from products; rendered as an accordion in single.php and
 * exposed to the REST API so it can be set when an article is created.
 * ---------------------------------------------------------------------- */

function exovia_register_post_faq_meta() {
	register_post_meta( 'post', '_exovia_faq', array(
		'type'          => 'string',
		'single'        => true,
		'show_in_rest'  => true,
		'auth_callback' => function () { return current_user_can( 'edit_posts' ); },
	) );
}
add_action( 'init', 'exovia_register_post_faq_meta' );

function exovia_add_post_faq_box() {
	add_meta_box( 'exovia_post_faq', __( 'Article FAQ', 'exovia' ), 'exovia_render_post_faq_box', 'post', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'exovia_add_post_faq_box' );

function exovia_render_post_faq_box( $post ) {
	wp_nonce_field( 'exovia_save_post_faq', 'exovia_post_faq_nonce' );
	$val = get_post_meta( $post->ID, '_exovia_faq', true );
	echo '<p>' . esc_html__( 'One “Question | Answer” per line. Shown as an accordion under the article; leave empty to hide the FAQ section.', 'exovia' ) . '</p>';
	printf( '<textarea id="exovia_post_faq" name="exovia_post_faq" style="width:100%%;min-height:130px">%s</textarea>', esc_textarea( $val ) );
}

function exovia_save_post_faq( $post_id ) {
	if ( ! isset( $_POST['exovia_post_faq_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['exovia_post_faq_nonce'] ), 'exovia_save_post_faq' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) || ! isset( $_POST['exovia_post_faq'] ) ) {
		return;
	}
	$val = sanitize_textarea_field( wp_unslash( $_POST['exovia_post_faq'] ) );
	if ( '' === $val ) {
		delete_post_meta( $post_id, '_exovia_faq' );
	} else {
		update_post_meta( $post_id, '_exovia_faq', $val );
	}
}
add_action( 'save_post_post', 'exovia_save_post_faq' );

/** Parse "Question | Answer" lines into [ [q, a], … ]. Shared by posts and products. */
function exovia_parse_faq( $raw ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $raw ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( count( $parts ) === 2 && '' !== $parts[0] && '' !== $parts[1] ) {
			$out[] = array( $parts[0], $parts[1] );
		}
	}
	return $out;
}

/* -------------------------------------------------------------------------
 * Catalog filtering — applied to the main query on the catalog archive and
 * on segment / brand term archives. Filters come from GET query args.
 * ---------------------------------------------------------------------- */

function exovia_filter_catalog( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( ! ( $query->is_post_type_archive( 'exoskeleton' ) || $query->is_tax( 'segment' ) || $query->is_tax( 'brand' ) ) ) {
		return;
	}

	$query->set( 'posts_per_page', 12 );

	$tax_query  = array();
	$meta_query = array();

	// Segment / brand selectors (skipped on the matching term archive — the
	// main query already constrains to that term).
	if ( ! empty( $_GET['ev_segment'] ) && ! $query->is_tax( 'segment' ) ) {
		$tax_query[] = array( 'taxonomy' => 'segment', 'field' => 'slug', 'terms' => sanitize_title( wp_unslash( $_GET['ev_segment'] ) ) );
	}
	if ( ! empty( $_GET['ev_brand'] ) && ! $query->is_tax( 'brand' ) ) {
		$tax_query[] = array( 'taxonomy' => 'brand', 'field' => 'slug', 'terms' => sanitize_title( wp_unslash( $_GET['ev_brand'] ) ) );
	}

	// Type (active / passive).
	if ( ! empty( $_GET['ev_type'] ) ) {
		$type = sanitize_text_field( wp_unslash( $_GET['ev_type'] ) );
		if ( in_array( $type, array( 'active', 'passive' ), true ) ) {
			$meta_query[] = array( 'key' => '_exovia_type', 'value' => $type );
		}
	}

	// Price bucket (uses the numeric price meta; 0 = on quote).
	if ( ! empty( $_GET['ev_price'] ) ) {
		$bucket = sanitize_text_field( wp_unslash( $_GET['ev_price'] ) );
		$ranges = array(
			'under-1000' => array( 'value' => array( 1, 999 ), 'compare' => 'BETWEEN', 'type' => 'NUMERIC' ),
			'1000-3000'  => array( 'value' => array( 1000, 3000 ), 'compare' => 'BETWEEN', 'type' => 'NUMERIC' ),
			'over-3000'  => array( 'value' => 3000, 'compare' => '>', 'type' => 'NUMERIC' ),
			'quote'      => array( 'value' => 0, 'compare' => '=', 'type' => 'NUMERIC' ),
		);
		if ( isset( $ranges[ $bucket ] ) ) {
			$meta_query[] = array_merge( array( 'key' => '_exovia_price_num' ), $ranges[ $bucket ] );
		}
	}

	if ( count( $tax_query ) > 1 ) {
		$tax_query['relation'] = 'AND';
	}
	if ( $tax_query ) {
		$query->set( 'tax_query', $tax_query );
	}
	if ( count( $meta_query ) > 1 ) {
		$meta_query['relation'] = 'AND';
	}
	if ( $meta_query ) {
		$query->set( 'meta_query', $meta_query );
	}
}
add_action( 'pre_get_posts', 'exovia_filter_catalog' );
