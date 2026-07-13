<?php
/**
 * Segment archive — one template reused for Pro / Particulier / Santé.
 * Lists that segment's exoskeletons (main query filtered by the term, plus any
 * brand/type/price refinements via exovia_filter_catalog()).
 *
 * @package EXOVIA
 */

get_header();

$ev_term = get_queried_object();
$ev_desc = term_description( $ev_term );

// Fall back to the full category intro (intro-texts doc), then to the design's
// per-segment benefit line, when no term description is set.
if ( ! $ev_desc ) {
	$ev_desc = exovia_segment_intro( $ev_term->slug );
}
if ( ! $ev_desc ) {
	foreach ( exovia_segments() as $s ) {
		if ( $s['key'] === $ev_term->slug ) {
			$ev_desc = $s['tag'] . '. ' . $s['benefit'];
			break;
		}
	}
}

global $wp_query;
$ev_total       = (int) $wp_query->found_posts;
$ev_catalog_seg = add_query_arg( 'ev_segment', $ev_term->slug, get_post_type_archive_link( 'exoskeleton' ) );

exovia_page_hero(
	'',
	/* translators: %s: segment name. */
	sprintf( __( 'Exoskeletons for %s', 'exovia' ), esc_html( $ev_term->name ) ),
	wp_strip_all_tags( $ev_desc )
);
?>

<section style="max-width:1180px;margin:0 auto;padding:clamp(36px,5vw,64px) clamp(20px,5vw,56px) clamp(40px,6vw,80px)">
	<div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-bottom:clamp(20px,2.5vw,28px)">
		<div style="font-family:'Hanken Grotesk',sans-serif;font-size:14px;color:#6B7280">
			<?php
			/* translators: %s: number of products. */
			printf( esc_html( _n( '%s model', '%s models', $ev_total, 'exovia' ) ), '<strong style="color:#101319">' . esc_html( number_format_i18n( $ev_total ) ) . '</strong>' );
			?>
		</div>
		<a class="ev-link-accent" href="<?php echo esc_url( $ev_catalog_seg ); ?>" style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:15px;color:var(--accent);text-decoration:none"><?php esc_html_e( 'Refine by brand, type & price →', 'exovia' ); ?></a>
	</div>

	<?php if ( have_posts() ) : ?>
		<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:clamp(16px,2vw,24px)">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card-product' );
			endwhile;
			?>
		</div>

		<div style="margin-top:clamp(40px,5vw,64px)">
			<?php
			the_posts_pagination( array(
				'mid_size'  => 1,
				'prev_text' => __( '← Prev', 'exovia' ),
				'next_text' => __( 'Next →', 'exovia' ),
			) );
			?>
		</div>
	<?php else : ?>
		<p style="font-family:'Saira',sans-serif;font-size:20px;color:#454B57"><?php esc_html_e( 'No models in this segment yet. Check back soon.', 'exovia' ); ?></p>
	<?php endif; ?>
</section>

<!-- CTA band -->
<section style="padding:0 clamp(20px,5vw,56px) clamp(56px,8vw,104px)">
	<div data-reveal style="max-width:1180px;margin:0 auto;background:#101319;border-radius:clamp(18px,2.4vw,28px);padding:clamp(34px,5vw,60px);position:relative;overflow:hidden">
		<div style="position:absolute;top:-45%;right:-8%;width:420px;height:420px;border-radius:50%;background:radial-gradient(circle, color-mix(in srgb, var(--accent) 70%, transparent) 0%, transparent 70%);pointer-events:none"></div>
		<div style="position:relative;display:flex;flex-wrap:wrap;gap:24px;align-items:center;justify-content:space-between">
			<div style="max-width:46ch">
				<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(24px,3vw,38px);line-height:1.1;color:#fff;margin:0"><?php esc_html_e( 'Not sure which one fits?', 'exovia' ); ?></h2>
				<p style="font-family:'Hanken Grotesk',sans-serif;font-size:clamp(15px,1.6vw,17px);line-height:1.6;color:rgba(255,255,255,.74);margin:12px 0 0"><?php esc_html_e( 'Tell us your use case and we’ll point you to the right models. No sales pitch.', 'exovia' ); ?></p>
			</div>
			<div style="display:flex;flex-wrap:wrap;gap:12px">
				<a class="ev-btn" href="<?php echo esc_url( exovia_page_url( 'contact' ) ); ?>" data-lead-open style="display:inline-flex;align-items:center;gap:8px;background:var(--accent);color:#fff;font-weight:600;font-size:15px;padding:14px 22px;border-radius:var(--radius);text-decoration:none"><?php esc_html_e( 'Contact us', 'exovia' ); ?> <span>→</span></a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
