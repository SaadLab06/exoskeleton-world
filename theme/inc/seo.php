<?php
/**
 * EXOVIA SEO — plugin-free metadata, canonicals, robots, language and favicon.
 *
 * Replaces what a plugin like Yoast would do, scoped to what this site needs:
 *   - per-page / per-product Title + meta description (editable, REST-writable)
 *   - <meta name="description">
 *   - rel=canonical on archives (core only does it for singular views)
 *   - robots: index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1
 *   - <html lang> forced to English (content is English; site locale was fr-FR)
 *   - SVG/PNG favicon fallback until a Site Icon is set
 *
 * @package EXOVIA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * 1. Editable meta fields (REST-writable so they can be pushed/translated).
 * ---------------------------------------------------------------------- */

function exovia_register_seo_meta() {
	$args = array(
		'type'          => 'string',
		'single'        => true,
		'show_in_rest'  => true,
		'auth_callback' => function () {
			return current_user_can( 'edit_posts' );
		},
	);
	foreach ( array( 'page', 'post', 'exoskeleton' ) as $pt ) {
		register_post_meta( $pt, '_exovia_meta_title', $args );
		register_post_meta( $pt, '_exovia_meta_desc', $args );
	}
	if ( taxonomy_exists( 'segment' ) ) {
		register_term_meta( 'segment', '_exovia_meta_title', $args );
		register_term_meta( 'segment', '_exovia_meta_desc', $args );
	}
}
add_action( 'init', 'exovia_register_seo_meta', 20 );

/* -------------------------------------------------------------------------
 * 2. Title + description resolvers.
 *    Return '' to fall back to WordPress / theme defaults.
 * ---------------------------------------------------------------------- */

/** Full document <title>, or '' to keep WordPress's default. */
function exovia_seo_title() {
	if ( is_front_page() ) {
		return (string) get_post_meta( (int) get_option( 'page_on_front' ), '_exovia_meta_title', true );
	}
	if ( is_singular() ) {
		return (string) get_post_meta( get_queried_object_id(), '_exovia_meta_title', true );
	}
	if ( is_home() ) { // blog posts page (Journal)
		$pid = (int) get_option( 'page_for_posts' );
		return $pid ? (string) get_post_meta( $pid, '_exovia_meta_title', true ) : '';
	}
	if ( is_post_type_archive( 'exoskeleton' ) ) {
		$term = exovia_current_segment_filter();
		if ( $term ) {
			return exovia_segment_seo_title( $term );
		}
		return __( 'Exoskeleton Comparison: Compare Every Model', 'exovia' ) . ' | ' . exovia_brand();
	}
	if ( is_tax( 'segment' ) ) {
		$term   = get_queried_object();
		$custom = get_term_meta( $term->term_id, '_exovia_meta_title', true );
		return $custom ? (string) $custom : exovia_segment_seo_title( $term );
	}
	if ( is_tax( 'brand' ) ) {
		$term = get_queried_object();
		/* translators: %s: brand name. */
		return sprintf( __( '%s Exoskeletons: Reviews & Comparison', 'exovia' ), $term->name ) . ' | ' . exovia_brand();
	}
	return '';
}

/** Meta description for the current view, or '' to omit. */
function exovia_seo_description() {
	if ( is_front_page() ) {
		$d = get_post_meta( (int) get_option( 'page_on_front' ), '_exovia_meta_desc', true );
		return $d ? (string) $d : (string) get_bloginfo( 'description' );
	}
	if ( is_singular() ) {
		$id = get_queried_object_id();
		$d  = get_post_meta( $id, '_exovia_meta_desc', true );
		if ( $d ) {
			return (string) $d;
		}
		return exovia_excerpt( get_post( $id ), 30 );
	}
	if ( is_home() ) { // blog posts page (Journal)
		$pid = (int) get_option( 'page_for_posts' );
		return $pid ? (string) get_post_meta( $pid, '_exovia_meta_desc', true ) : '';
	}
	if ( is_post_type_archive( 'exoskeleton' ) ) {
		$term = exovia_current_segment_filter();
		if ( $term ) {
			return exovia_clip( exovia_segment_intro( $term->slug ), 160 );
		}
		return exovia_clip( exovia_catalog_intro(), 160 );
	}
	if ( is_tax( 'segment' ) ) {
		$term   = get_queried_object();
		$custom = get_term_meta( $term->term_id, '_exovia_meta_desc', true );
		if ( $custom ) {
			return (string) $custom;
		}
		return exovia_clip( exovia_segment_intro( $term->slug ), 160 );
	}
	if ( is_tax( 'brand' ) ) {
		$term = get_queried_object();
		$d    = term_description( $term );
		return $d ? exovia_clip( wp_strip_all_tags( $d ), 160 ) : '';
	}
	return '';
}

/** Segment SEO title built from the segment name (used when none is stored). */
function exovia_segment_seo_title( $term ) {
	$tag = '';
	foreach ( exovia_segments() as $s ) {
		if ( $s['key'] === $term->slug ) {
			$tag = $s['tag'];
			break;
		}
	}
	/* translators: %s: segment name (Pro / Particulier / Santé). */
	$base = sprintf( __( 'Exoskeletons for %s', 'exovia' ), $term->name );
	if ( $tag ) {
		$base .= ', ' . $tag;
	}
	return $base . ' | ' . exovia_brand();
}

/** The `segment` term currently filtering the catalog archive (?ev_segment=), or null. */
function exovia_current_segment_filter() {
	if ( empty( $_GET['ev_segment'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return null;
	}
	$slug = sanitize_title( wp_unslash( $_GET['ev_segment'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$term = get_term_by( 'slug', $slug, 'segment' );
	return ( $term && ! is_wp_error( $term ) ) ? $term : null;
}

/** Trim text to a max length on a word boundary, no trailing ellipsis spam. */
function exovia_clip( $text, $max = 160 ) {
	$text = trim( wp_strip_all_tags( (string) $text ) );
	if ( strlen( $text ) <= $max ) {
		return $text;
	}
	$cut = substr( $text, 0, $max );
	$sp  = strrpos( $cut, ' ' );
	return rtrim( $sp ? substr( $cut, 0, $sp ) : $cut, " ,.;:" ) . '…';
}

/* -------------------------------------------------------------------------
 * 3. Output: <title>, description, canonical, favicon.
 * ---------------------------------------------------------------------- */

add_filter( 'pre_get_document_title', function ( $title ) {
	$custom = exovia_seo_title();
	return '' !== $custom ? $custom : $title;
}, 20 );

function exovia_seo_head() {
	$desc = exovia_seo_description();
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '" />' . "\n";
	}

	// Canonical for archives — core's rel_canonical() only covers singular views.
	if ( ! is_singular() ) {
		$canonical = exovia_canonical_url();
		if ( $canonical ) {
			echo '<link rel="canonical" href="' . esc_url( $canonical ) . '" />' . "\n";
		}
	}

	// Favicon — emit it ourselves. Core's wp_site_icon() needs cropped sizes that
	// aren't generated when the Site Icon is set programmatically, so it can stay
	// silent; the bundled SVG is vector-crisp at every size, PNG covers the rest.
	$base = get_template_directory_uri() . '/assets/';
	echo '<link rel="icon" href="' . esc_url( $base . 'favicon.svg' ) . '" type="image/svg+xml" />' . "\n";
	echo '<link rel="icon" type="image/png" sizes="512x512" href="' . esc_url( $base . 'favicon.png' ) . '" />' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $base . 'favicon.png' ) . '" />' . "\n";
}
add_action( 'wp_head', 'exovia_seo_head', 1 );

/**
 * Canonical URL for the current archive view. Maps the filtered catalog
 * (?ev_segment=X) onto its dedicated /segment/X/ archive so the two don't
 * compete as duplicates, and preserves pagination (/page/N/).
 */
function exovia_canonical_url() {
	$base = '';

	if ( is_post_type_archive( 'exoskeleton' ) ) {
		$term = exovia_current_segment_filter();
		$base = $term ? get_term_link( $term ) : get_post_type_archive_link( 'exoskeleton' );
	} elseif ( is_tax( 'segment' ) || is_tax( 'brand' ) ) {
		$base = get_term_link( get_queried_object() );
	} elseif ( is_home() ) {
		$pfp  = (int) get_option( 'page_for_posts' );
		$base = $pfp ? get_permalink( $pfp ) : home_url( '/' );
	} else {
		return '';
	}

	if ( is_wp_error( $base ) || ! $base ) {
		return '';
	}

	$paged = (int) get_query_var( 'paged' );
	if ( ! $paged ) {
		$paged = (int) get_query_var( 'page' );
	}
	if ( $paged > 1 ) {
		$base = trailingslashit( $base ) . 'page/' . $paged . '/';
	}
	return $base;
}

/* -------------------------------------------------------------------------
 * 4. Robots directives — extend core's lone max-image-preview:large.
 * ---------------------------------------------------------------------- */

add_filter( 'wp_robots', function ( $robots ) {
	if ( is_search() || is_404() ) {
		return $robots; // respect core's noindex on these.
	}
	// Values must be strings — wp_robots() only appends ":value" for string
	// directives (an int like -1 renders as a bare "max-snippet").
	$robots['index']             = true;
	$robots['follow']            = true;
	$robots['max-image-preview'] = 'large';
	$robots['max-snippet']       = '-1';
	$robots['max-video-preview'] = '-1';
	return $robots;
}, 20 );

/* -------------------------------------------------------------------------
 * 5. Language — the content is English; force <html lang> to en (Europe-wide, not en-US).
 * ---------------------------------------------------------------------- */

add_filter( 'language_attributes', function ( $output ) {
	return preg_replace( '/lang="[^"]*"/', 'lang="en"', $output, 1 );
} );
