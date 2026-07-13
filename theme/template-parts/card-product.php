<?php
/**
 * Product (exoskeleton) card — catalog grid, segment pages, related lists.
 * Expects the global $post to be the current exoskeleton.
 *
 * @package EXOVIA
 */

$ev_id     = get_the_ID();
$ev_brand  = exovia_brand_name( $ev_id );
$ev_seg    = exovia_primary_segment_label( $ev_id );
$ev_rating = exovia_get_meta( $ev_id, 'rating' );
$ev_price  = exovia_get_meta( $ev_id, 'price', __( 'On quote', 'exovia' ) );
$ev_type   = exovia_get_meta( $ev_id, 'type' );
?>
<article <?php post_class( 'ev-card' ); ?> style="border:1px solid #E5E7EB;border-radius:var(--radius-lg);overflow:hidden;background:#fff;display:flex;flex-direction:column">
	<a class="ev-zoom" href="<?php the_permalink(); ?>" style="display:flex;flex-direction:column;flex:1;text-decoration:none">
		<div style="position:relative;aspect-ratio:4/3;background:#fff;overflow:hidden;border-bottom:1px solid #EEF0F4">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'exovia-prod', array( 'class' => 'ev-prod-img', 'loading' => 'lazy', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) );
			} else {
				exovia_image_slot( array( 'variant' => 'cream', 'alt' => '' ) );
			}
			?>
			<?php if ( $ev_seg ) : ?><span style="position:absolute;top:12px;left:12px;background:#fff;border:1px solid #E5E7EB;font-family:'Hanken Grotesk',sans-serif;font-size:11px;font-weight:600;padding:5px 11px;border-radius:999px;color:#101319"><?php echo esc_html( $ev_seg ); ?></span><?php endif; ?>
			<?php if ( '' !== $ev_rating ) : ?><span style="position:absolute;top:12px;right:12px;display:inline-flex;align-items:center;gap:4px;background:rgba(16,19,25,.82);backdrop-filter:blur(4px);color:#fff;font-weight:700;font-size:12px;padding:5px 11px;border-radius:999px"><span style="color:#FFD66B">&#9733;</span> <?php echo esc_html( $ev_rating ); ?></span><?php endif; ?>
		</div>
		<div style="padding:18px;display:flex;flex-direction:column;flex:1">
			<div style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:#6B7280"><?php echo esc_html( trim( $ev_brand . ( $ev_type ? ' · ' . ucfirst( $ev_type ) : '' ) ) ); ?></div>
			<h3 style="font-family:'Saira',sans-serif;font-weight:600;font-size:20px;color:#101319;line-height:1.15;margin:5px 0 0"><?php the_title(); ?></h3>
			<div style="margin-top:auto;padding-top:14px;display:flex;align-items:center;justify-content:space-between;gap:10px;border-top:1px solid #EEF0F4">
				<span style="font-family:'Saira',sans-serif;font-weight:600;font-size:17px;color:#101319"><?php echo esc_html( $ev_price ); ?></span>
				<span style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:14px;color:var(--accent)"><?php esc_html_e( 'Read review →', 'exovia' ); ?></span>
			</div>
		</div>
	</a>
</article>
