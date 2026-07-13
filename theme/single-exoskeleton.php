<?php
/**
 * Single exoskeleton — the product sheet.
 * Structure (layout modelled on exosquelette.fr, content original):
 *   (A) Hero: title, image gallery, specs overview, who-it's-for.
 *   (B) Tabbed widget: Description, Detailed technical sheet, User reviews.
 *   (C) FAQ accordion.
 *   (D) Related models.
 *
 * @package EXOVIA
 */

get_header();

while ( have_posts() ) :
	the_post();

	$ev_id      = get_the_ID();
	$ev_brand   = exovia_brand_name( $ev_id );
	$ev_seg     = get_the_terms( $ev_id, 'segment' );
	$ev_seg     = ( $ev_seg && ! is_wp_error( $ev_seg ) ) ? $ev_seg[0] : null;
	$ev_rating  = exovia_get_meta( $ev_id, 'rating' );
	$ev_price   = exovia_get_meta( $ev_id, 'price', __( 'On quote', 'exovia' ) );
	$ev_verdict = exovia_get_meta( $ev_id, 'verdict' );
	$ev_source  = exovia_get_meta( $ev_id, 'source_url' );
	$ev_pros    = exovia_meta_lines( $ev_id, 'pros' );
	$ev_cons    = exovia_meta_lines( $ev_id, 'cons' );
	$ev_audience = exovia_meta_lines( $ev_id, 'audience' );
	$ev_faq     = exovia_faq_pairs( $ev_id );
	$ev_specs   = exovia_spec_rows( $ev_id ); // structured fields + freeform "Label: Value" lines

	// Gallery = featured image + any images attached to this product.
	$ev_main_id = (int) get_post_thumbnail_id( $ev_id );
	$ev_imgs    = array();
	if ( $ev_main_id ) {
		$ev_imgs[] = $ev_main_id;
	}
	foreach ( get_attached_media( 'image', $ev_id ) as $ev_att ) {
		$aid = (int) $ev_att->ID;
		if ( ! in_array( $aid, $ev_imgs, true ) ) {
			$ev_imgs[] = $aid;
		}
	}
	$ev_imgs = array_slice( $ev_imgs, 0, 6 );

	// Short specs overview for the hero rail (curated from structured + freeform).
	$ev_overview = array();
	$ev_t = exovia_get_meta( $ev_id, 'type' );
	if ( $ev_t ) { $ev_overview[] = array( __( 'Type', 'exovia' ), ucfirst( $ev_t ) ); }
	$ev_b = exovia_get_meta( $ev_id, 'body_area' );
	if ( $ev_b ) { $ev_overview[] = array( __( 'Main use', 'exovia' ), $ev_b ); }
	$ev_w = exovia_get_meta( $ev_id, 'weight' );
	if ( $ev_w ) { $ev_overview[] = array( __( 'Estimated weight', 'exovia' ), $ev_w ); }
	$ev_a = exovia_get_meta( $ev_id, 'assist' );
	if ( $ev_a ) { $ev_overview[] = array( __( 'Assistance', 'exovia' ), $ev_a ); }
	foreach ( $ev_specs as $ev_sr ) {
		if ( $ev_sr[0] && preg_match( '/batter|autonom/i', $ev_sr[0] ) ) { $ev_overview[] = array( __( 'Battery / autonomy', 'exovia' ), $ev_sr[1] ); }
	}
	foreach ( $ev_specs as $ev_sr ) {
		if ( $ev_sr[0] && preg_match( '/certif|regulat/i', $ev_sr[0] ) ) { $ev_overview[] = array( __( 'Certification', 'exovia' ), $ev_sr[1] ); }
	}
	$ev_overview[] = array( __( 'Indicative price', 'exovia' ), $ev_price );

	// Fallback "who it's for" line when none authored.
	if ( ! $ev_audience && $ev_seg ) {
		/* translators: %s: segment name. */
		$ev_audience = array( sprintf( __( 'Designed for %s settings and use cases.', 'exovia' ), $ev_seg->name ) );
	}
	?>

	<article <?php post_class(); ?>>

		<!-- breadcrumb -->
		<div style="border-bottom:1px solid #E5E7EB;background:#fff">
			<div style="max-width:1180px;margin:0 auto;padding:14px clamp(20px,5vw,56px);font-family:'Hanken Grotesk',sans-serif;font-size:13px;color:#6B7280;display:flex;flex-wrap:wrap;gap:8px;align-items:center">
				<a class="ev-link-accent" href="<?php echo esc_url( get_post_type_archive_link( 'exoskeleton' ) ); ?>" style="color:#6B7280;text-decoration:none"><?php esc_html_e( 'Catalog', 'exovia' ); ?></a>
				<?php if ( $ev_seg ) : ?>
					<span>›</span><a class="ev-link-accent" href="<?php echo esc_url( get_term_link( $ev_seg ) ); ?>" style="color:#6B7280;text-decoration:none"><?php echo esc_html( $ev_seg->name ); ?></a>
				<?php endif; ?>
				<span>›</span><span style="color:#101319"><?php the_title(); ?></span>
			</div>
		</div>

		<!-- ================= (A) HERO ================= -->
		<section style="max-width:1180px;margin:0 auto;padding:clamp(28px,4vw,52px) clamp(20px,5vw,56px) clamp(36px,4.5vw,60px)">
			<div style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:12px;letter-spacing:.1em;text-transform:uppercase;color:var(--accent);margin-bottom:12px"><?php echo esc_html( trim( $ev_brand . ( $ev_seg ? ' · ' . $ev_seg->name : '' ) ) ); ?></div>
			<h1 style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(34px,4.4vw,58px);line-height:1.03;letter-spacing:-.02em;color:#101319;margin:0 0 clamp(22px,3vw,34px);max-width:18ch"><?php $ev_t = get_the_title(); echo esc_html( ( $ev_brand && stripos( $ev_t, $ev_brand ) === false ) ? $ev_brand . ' ' . $ev_t : $ev_t ); ?></h1>

			<div class="ev-prod-hero">
				<!-- gallery -->
				<div data-reveal>
					<div class="ev-gallery-main"<?php echo $ev_imgs ? ' data-gallery-main' : ''; ?>>
						<?php
						if ( $ev_imgs ) {
							printf(
								'<img src="%1$s" alt="%2$s" data-gallery-img />',
								esc_url( wp_get_attachment_image_url( $ev_imgs[0], 'large' ) ),
								esc_attr( get_the_title() )
							);
						} else {
							exovia_image_slot( array( 'variant' => 'cream', 'alt' => get_the_title() ) );
						}
						?>
					</div>
					<?php if ( count( $ev_imgs ) > 1 ) : ?>
						<div class="ev-gallery-thumbs">
							<?php foreach ( $ev_imgs as $ev_i => $aid ) : ?>
								<button class="ev-gallery-thumb<?php echo 0 === $ev_i ? ' is-active' : ''; ?>" type="button" data-gallery-thumb="<?php echo esc_url( wp_get_attachment_image_url( $aid, 'large' ) ); ?>" aria-label="<?php esc_attr_e( 'View image', 'exovia' ); ?>">
									<img src="<?php echo esc_url( wp_get_attachment_image_url( $aid, 'exovia-thumb' ) ); ?>" alt="" loading="lazy" />
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<!-- spec rail -->
				<aside data-reveal style="display:flex;flex-direction:column;gap:clamp(18px,2.4vw,24px)">
					<div style="display:flex;flex-wrap:wrap;align-items:center;gap:14px">
						<?php if ( '' !== $ev_rating ) : ?>
							<span style="display:inline-flex;align-items:center;gap:6px;font-family:'Hanken Grotesk',sans-serif;font-weight:700;font-size:17px;color:#101319"><span style="color:#FFD66B">&#9733;</span> <?php echo esc_html( $ev_rating ); ?><span style="color:#6B7280;font-weight:500">/5</span></span>
							<span style="width:1px;height:18px;background:#D5D9E0"></span>
						<?php endif; ?>
						<span style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:24px;color:#101319"><?php echo esc_html( $ev_price ); ?></span>
					</div>

					<div class="ev-overview">
						<?php foreach ( $ev_overview as $ev_ov ) : ?>
							<div class="r"><span class="k"><?php echo esc_html( $ev_ov[0] ); ?></span><span class="v"><?php echo esc_html( $ev_ov[1] ); ?></span></div>
						<?php endforeach; ?>
					</div>

					<?php if ( $ev_audience ) : ?>
						<div>
							<div style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#6B7280;margin-bottom:12px"><?php esc_html_e( 'Who it’s for', 'exovia' ); ?></div>
							<ul class="ev-audience">
								<?php foreach ( $ev_audience as $ev_u ) : ?>
									<li><span><?php echo exovia_icon( 'check', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><span><?php echo esc_html( $ev_u ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<div style="display:flex;flex-wrap:wrap;gap:12px">
						<?php if ( $ev_source ) : ?>
							<a class="ev-btn" href="<?php echo esc_url( $ev_source ); ?>" target="_blank" rel="nofollow noopener" style="display:inline-flex;align-items:center;gap:9px;background:var(--accent);color:#fff;font-weight:600;font-size:16px;line-height:1;padding:15px 24px;border-radius:var(--radius);text-decoration:none"><?php esc_html_e( 'Where to buy', 'exovia' ); ?> <span style="font-size:17px">→</span></a>
						<?php endif; ?>
						<a class="ev-btn-sec" href="<?php echo esc_url( exovia_page_url( 'contact' ) ); ?>" style="display:inline-flex;align-items:center;gap:9px;background:#fff;color:#101319;font-weight:600;font-size:16px;line-height:1;padding:15px 24px;border:1px solid #D5D9E0;border-radius:var(--radius);text-decoration:none"><?php esc_html_e( 'Request a quote', 'exovia' ); ?></a>
					</div>
				</aside>
			</div>
		</section>

		<!-- ================= (B) TABBED WIDGET ================= -->
		<section style="border-top:1px solid #EEF0F4;background:#F5F7FA">
			<div style="max-width:1180px;margin:0 auto;padding:clamp(36px,5vw,64px) clamp(20px,5vw,56px)" data-tabs>
				<div class="ev-tabstrip" role="tablist">
					<button class="ev-tab is-active" type="button" role="tab" data-tab="desc"><?php esc_html_e( 'Description', 'exovia' ); ?></button>
					<button class="ev-tab" type="button" role="tab" data-tab="specs"><?php esc_html_e( 'Detailed technical sheet', 'exovia' ); ?></button>
					<button class="ev-tab" type="button" role="tab" data-tab="reviews"><?php esc_html_e( 'User reviews', 'exovia' ); ?></button>
				</div>

				<!-- Description -->
				<div class="ev-tabpanel" role="tabpanel" data-tabpanel="desc">
					<?php if ( $ev_verdict ) : ?>
						<p style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(19px,2.2vw,26px);line-height:1.3;color:#101319;margin:0 0 clamp(20px,2.5vw,28px);max-width:60ch"><?php echo esc_html( $ev_verdict ); ?></p>
					<?php endif; ?>

					<?php if ( $ev_pros || $ev_cons ) : ?>
						<div class="ev-proscons" style="margin-bottom:clamp(24px,3vw,32px)">
							<?php if ( $ev_pros ) : ?>
								<div class="ev-pc ev-pc--pro">
									<h3><?php echo exovia_icon( 'check', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'What we like', 'exovia' ); ?></h3>
									<ul><?php foreach ( $ev_pros as $ev_p ) : ?><li><?php echo exovia_icon( 'check', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $ev_p ); ?></span></li><?php endforeach; ?></ul>
								</div>
							<?php endif; ?>
							<?php if ( $ev_cons ) : ?>
								<div class="ev-pc ev-pc--con">
									<h3><?php echo exovia_icon( 'minus', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'What to weigh up', 'exovia' ); ?></h3>
									<ul><?php foreach ( $ev_cons as $ev_c ) : ?><li><?php echo exovia_icon( 'minus', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $ev_c ); ?></span></li><?php endforeach; ?></ul>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<div class="ev-prose">
						<?php
						the_content();
						wp_link_pages( array( 'before' => '<div style="margin-top:16px;font-weight:600">' . esc_html__( 'Pages:', 'exovia' ), 'after' => '</div>' ) );
						?>
					</div>
				</div>

				<!-- Detailed technical sheet -->
				<div class="ev-tabpanel" role="tabpanel" data-tabpanel="specs">
					<?php if ( $ev_specs ) : ?>
						<div class="ev-specgrid">
							<?php foreach ( $ev_specs as $ev_row ) : ?>
								<div class="ev-specrow"><span class="k"><?php echo esc_html( $ev_row[0] ); ?></span><span class="v"><?php echo esc_html( $ev_row[1] ); ?></span></div>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<p style="font-family:'Hanken Grotesk',sans-serif;font-size:16px;color:#454B57;margin:0"><?php esc_html_e( 'Full technical specifications are being finalised for this model.', 'exovia' ); ?></p>
					<?php endif; ?>
				</div>

				<!-- User reviews -->
				<div class="ev-tabpanel" role="tabpanel" data-tabpanel="reviews">
					<?php if ( '' !== $ev_rating ) : ?>
						<?php $ev_pct = ( (float) $ev_rating > 0 ) ? min( 100, (int) round( (float) $ev_rating / 5 * 100 ) ) : 0; ?>
						<div style="display:flex;flex-wrap:wrap;align-items:center;gap:clamp(20px,4vw,40px);background:#fff;border:1px solid #E5E7EB;border-radius:var(--radius-lg);padding:clamp(22px,3vw,34px);max-width:560px">
							<div style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(46px,7vw,64px);line-height:1;color:#101319"><?php echo esc_html( $ev_rating ); ?><span style="font-size:.34em;color:#9AA3AF;font-weight:600"> / 5</span></div>
							<div style="flex:1;min-width:180px">
								<div style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#6B7280;margin-bottom:10px"><?php esc_html_e( 'Editorial score', 'exovia' ); ?></div>
								<div style="width:100%;height:8px;background:#EEF0F4;border-radius:99px;overflow:hidden"><div style="height:100%;width:<?php echo esc_attr( $ev_pct ); ?>%;background:var(--accent);border-radius:99px"></div></div>
							</div>
						</div>
					<?php endif; ?>
					<p style="font-family:'Hanken Grotesk',sans-serif;font-size:16px;line-height:1.6;color:#454B57;margin:clamp(18px,2.4vw,24px) 0 0;max-width:60ch"><?php esc_html_e( 'Community reviews are coming soon. Have you used this exoskeleton? Get in touch and tell us how it performed.', 'exovia' ); ?></p>
					<a class="ev-link-accent" href="<?php echo esc_url( exovia_page_url( 'contact' ) ); ?>" style="display:inline-flex;align-items:center;gap:8px;color:var(--accent);font-weight:600;font-size:15px;text-decoration:none;margin-top:14px"><?php esc_html_e( 'Share your experience', 'exovia' ); ?> <span>→</span></a>
				</div>
			</div>
		</section>

		<!-- ================= (C) FAQ ================= -->
		<?php if ( $ev_faq ) : ?>
		<section style="border-top:1px solid #EEF0F4">
			<div style="max-width:820px;margin:0 auto;padding:clamp(40px,5vw,72px) clamp(20px,5vw,56px)">
				<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(24px,3vw,36px);letter-spacing:-.02em;color:#101319;margin:0 0 clamp(20px,2.5vw,30px)"><?php esc_html_e( 'Questions', 'exovia' ); ?></h2>
				<div class="ev-faq">
					<?php foreach ( $ev_faq as $ev_i => $ev_qa ) : ?>
						<details<?php echo 0 === $ev_i ? ' open' : ''; ?>>
							<summary><?php echo esc_html( $ev_qa[0] ); ?></summary>
							<div class="ev-faq-a"><?php echo esc_html( $ev_qa[1] ); ?></div>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php endif; ?>

		<!-- ================= (D) RELATED MODELS ================= -->
		<?php
		$ev_related = exovia_related_products( $ev_id, 3 );
		if ( $ev_related->have_posts() ) :
			?>
			<section style="background:#F5F7FA;border-top:1px solid #EEF0F4">
				<div style="max-width:1180px;margin:0 auto;padding:clamp(48px,6vw,80px) clamp(20px,5vw,56px)">
					<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(24px,3vw,38px);letter-spacing:-.02em;color:#101319;margin:0 0 clamp(24px,3vw,36px)"><?php esc_html_e( 'Related models', 'exovia' ); ?></h2>
					<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:clamp(16px,2vw,24px)">
						<?php
						while ( $ev_related->have_posts() ) :
							$ev_related->the_post();
							get_template_part( 'template-parts/card-product' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>

	</article>

<?php endwhile; ?>

<?php get_footer(); ?>
