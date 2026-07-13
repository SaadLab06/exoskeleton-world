<?php
/**
 * Catalog — the `exoskeleton` archive with segment / brand / type / price
 * filters. The main query is constrained in exovia_filter_catalog().
 *
 * @package EXOVIA
 */

get_header();

global $wp_query;
$ev_total = (int) $wp_query->found_posts;

// Current selections (for pre-filling the form).
$ev_cur = array(
	'segment' => isset( $_GET['ev_segment'] ) ? sanitize_title( wp_unslash( $_GET['ev_segment'] ) ) : '',
	'brand'   => isset( $_GET['ev_brand'] ) ? sanitize_title( wp_unslash( $_GET['ev_brand'] ) ) : '',
	'type'    => isset( $_GET['ev_type'] ) ? sanitize_text_field( wp_unslash( $_GET['ev_type'] ) ) : '',
	'price'   => isset( $_GET['ev_price'] ) ? sanitize_text_field( wp_unslash( $_GET['ev_price'] ) ) : '',
);
$ev_has_filters = (bool) array_filter( $ev_cur );

$ev_segments = get_terms( array( 'taxonomy' => 'segment', 'hide_empty' => false ) );
$ev_brands   = get_terms( array( 'taxonomy' => 'brand', 'hide_empty' => true ) );
$ev_sel      = "appearance:auto;min-width:150px;padding:11px 14px;border:1px solid #D5D9E0;border-radius:var(--radius);background:#fff;font-family:'Hanken Grotesk',sans-serif;font-size:15px;color:#101319;cursor:pointer";

exovia_page_hero(
	'',
	__( 'Every exoskeleton, compared', 'exovia' ),
	exovia_catalog_intro()
);
?>

<section style="max-width:1180px;margin:0 auto;padding:clamp(28px,4vw,44px) clamp(20px,5vw,56px) clamp(40px,6vw,80px)">

	<!-- ===================== FILTER BAR ===================== -->
	<form method="get" action="<?php echo esc_url( get_post_type_archive_link( 'exoskeleton' ) ); ?>" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;background:#F5F7FA;border:1px solid #E5E7EB;border-radius:var(--radius-lg);padding:clamp(16px,2vw,22px);margin-bottom:clamp(24px,3vw,36px)">
		<div style="display:flex;flex-direction:column;gap:6px">
			<label for="ev_segment" style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#6B7280"><?php esc_html_e( 'Segment', 'exovia' ); ?></label>
			<select id="ev_segment" name="ev_segment" style="<?php echo esc_attr( $ev_sel ); ?>">
				<option value=""><?php esc_html_e( 'All segments', 'exovia' ); ?></option>
				<?php if ( $ev_segments && ! is_wp_error( $ev_segments ) ) : foreach ( $ev_segments as $t ) : ?>
					<option value="<?php echo esc_attr( $t->slug ); ?>" <?php selected( $ev_cur['segment'], $t->slug ); ?>><?php echo esc_html( $t->name ); ?></option>
				<?php endforeach; endif; ?>
			</select>
		</div>

		<div style="display:flex;flex-direction:column;gap:6px">
			<label for="ev_brand" style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#6B7280"><?php esc_html_e( 'Brand', 'exovia' ); ?></label>
			<select id="ev_brand" name="ev_brand" style="<?php echo esc_attr( $ev_sel ); ?>">
				<option value=""><?php esc_html_e( 'All brands', 'exovia' ); ?></option>
				<?php if ( $ev_brands && ! is_wp_error( $ev_brands ) ) : foreach ( $ev_brands as $t ) : ?>
					<option value="<?php echo esc_attr( $t->slug ); ?>" <?php selected( $ev_cur['brand'], $t->slug ); ?>><?php echo esc_html( $t->name ); ?></option>
				<?php endforeach; endif; ?>
			</select>
		</div>

		<div style="display:flex;flex-direction:column;gap:6px">
			<label for="ev_type" style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#6B7280"><?php esc_html_e( 'Type', 'exovia' ); ?></label>
			<select id="ev_type" name="ev_type" style="<?php echo esc_attr( $ev_sel ); ?>">
				<option value=""><?php esc_html_e( 'Active or passive', 'exovia' ); ?></option>
				<option value="active" <?php selected( $ev_cur['type'], 'active' ); ?>><?php esc_html_e( 'Active', 'exovia' ); ?></option>
				<option value="passive" <?php selected( $ev_cur['type'], 'passive' ); ?>><?php esc_html_e( 'Passive', 'exovia' ); ?></option>
			</select>
		</div>

		<div style="display:flex;flex-direction:column;gap:6px">
			<label for="ev_price" style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#6B7280"><?php esc_html_e( 'Price', 'exovia' ); ?></label>
			<select id="ev_price" name="ev_price" style="<?php echo esc_attr( $ev_sel ); ?>">
				<option value=""><?php esc_html_e( 'Any price', 'exovia' ); ?></option>
				<option value="under-1000" <?php selected( $ev_cur['price'], 'under-1000' ); ?>><?php esc_html_e( 'Under $1,000', 'exovia' ); ?></option>
				<option value="1000-3000" <?php selected( $ev_cur['price'], '1000-3000' ); ?>><?php esc_html_e( '$1,000 – $3,000', 'exovia' ); ?></option>
				<option value="over-3000" <?php selected( $ev_cur['price'], 'over-3000' ); ?>><?php esc_html_e( 'Over $3,000', 'exovia' ); ?></option>
				<option value="quote" <?php selected( $ev_cur['price'], 'quote' ); ?>><?php esc_html_e( 'On quote', 'exovia' ); ?></option>
			</select>
		</div>

		<button class="ev-btn" type="submit" style="background:var(--accent);color:#fff;font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:15px;line-height:1;padding:13px 20px;border:none;border-radius:var(--radius);cursor:pointer"><?php esc_html_e( 'Filter', 'exovia' ); ?></button>
		<?php if ( $ev_has_filters ) : ?>
			<a class="ev-link-accent" href="<?php echo esc_url( get_post_type_archive_link( 'exoskeleton' ) ); ?>" style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:14px;color:#6B7280;text-decoration:none;padding-bottom:13px"><?php esc_html_e( 'Reset', 'exovia' ); ?></a>
		<?php endif; ?>
	</form>

	<div style="font-family:'Hanken Grotesk',sans-serif;font-size:14px;color:#6B7280;margin-bottom:clamp(20px,2.5vw,28px)">
		<?php
		/* translators: %s: number of products. */
		printf( esc_html( _n( '%s exoskeleton', '%s exoskeletons', $ev_total, 'exovia' ) ), '<strong style="color:#101319">' . esc_html( number_format_i18n( $ev_total ) ) . '</strong>' );
		?>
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
		<div style="background:#F5F7FA;border:1px solid #E5E7EB;border-radius:var(--radius-lg);padding:clamp(32px,5vw,56px);text-align:center">
			<p style="font-family:'Saira',sans-serif;font-size:22px;color:#101319;margin:0 0 8px"><?php esc_html_e( 'No exoskeletons match those filters.', 'exovia' ); ?></p>
			<p style="font-family:'Hanken Grotesk',sans-serif;font-size:15px;color:#454B57;margin:0 0 20px"><?php esc_html_e( 'Try widening your search.', 'exovia' ); ?></p>
			<a class="ev-btn" href="<?php echo esc_url( get_post_type_archive_link( 'exoskeleton' ) ); ?>" style="display:inline-flex;background:var(--accent);color:#fff;font-weight:600;font-size:15px;padding:12px 20px;border-radius:var(--radius);text-decoration:none"><?php esc_html_e( 'Clear filters', 'exovia' ); ?></a>
		</div>
	<?php endif; ?>
</section>

<?php get_footer(); ?>
