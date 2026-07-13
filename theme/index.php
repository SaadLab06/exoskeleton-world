<?php
/**
 * Universal fallback template — also the blog index / journal listing.
 *
 * @package EXOVIA
 */

get_header();

// Heading + intro vary by context (home, category, tag, search, archive).
if ( is_home() && ! is_front_page() ) {
	$ev_eyebrow = __( 'The journal', 'exovia' );
	$ev_title   = single_post_title( '', false );
	$ev_title   = $ev_title ? $ev_title : __( 'From the journal', 'exovia' );
	$ev_intro   = __( 'Reviews, comparisons and plain-language guides across every major exoskeleton brand.', 'exovia' );
} elseif ( is_search() ) {
	$ev_eyebrow = __( 'Search', 'exovia' );
	/* translators: %s: search query. */
	$ev_title   = sprintf( __( 'Results for “%s”', 'exovia' ), get_search_query() );
	$ev_intro   = '';
} elseif ( is_archive() ) {
	$ev_eyebrow = __( 'Journal', 'exovia' );
	$ev_title   = get_the_archive_title();
	$ev_intro   = wp_strip_all_tags( get_the_archive_description() );
} else {
	$ev_eyebrow = __( 'Journal', 'exovia' );
	$ev_title   = __( 'Latest articles', 'exovia' );
	$ev_intro   = '';
}
?>

<?php exovia_page_hero( $ev_eyebrow, $ev_title, $ev_intro ); ?>

<section style="max-width:1180px;margin:0 auto;padding:clamp(40px,6vw,80px) clamp(20px,5vw,56px)">
	<?php if ( have_posts() ) : ?>
		<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:clamp(28px,4vw,48px)">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card-post' );
			endwhile;
			?>
		</div>

		<div style="margin-top:clamp(40px,5vw,64px)">
			<?php
			the_posts_pagination( array(
				'mid_size'  => 1,
				'prev_text' => __( '&larr; Newer', 'exovia' ),
				'next_text' => __( 'Older &rarr;', 'exovia' ),
				'screen_reader_text' => __( 'Journal navigation', 'exovia' ),
			) );
			?>
		</div>
	<?php else : ?>
		<p style="font-family:'Saira',sans-serif;font-size:20px;color:#454B57"><?php esc_html_e( 'Nothing here yet. Check back soon.', 'exovia' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</section>

<?php get_footer(); ?>
