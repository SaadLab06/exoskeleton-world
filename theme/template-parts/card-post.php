<?php
/**
 * Journal post card (used in the blog index, archives, search, related lists).
 * Expects the global $post to be the current loop item.
 *
 * @package EXOVIA
 */

$ev_cats = get_the_category();
$ev_cat  = $ev_cats ? $ev_cats[0]->name : __( 'Journal', 'exovia' );
?>
<article <?php post_class( 'ev-zoom' ); ?> style="display:flex;flex-direction:column">
	<a href="<?php the_permalink(); ?>" style="display:flex;flex-direction:column;text-decoration:none">
		<div style="position:relative;aspect-ratio:16/10;border-radius:var(--radius-lg);overflow:hidden;background:#EEF1F6">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'exovia-card', array( 'class' => 'ev-slot-img', 'loading' => 'lazy', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) );
			} else {
				exovia_image_slot( array( 'variant' => 'cream', 'alt' => '' ) );
			}
			?>
		</div>
		<div style="display:flex;align-items:center;gap:10px;font-family:'Hanken Grotesk',sans-serif;font-size:12px;color:#6B7280;margin-top:18px">
			<span style="font-weight:600;color:var(--accent);letter-spacing:.06em;text-transform:uppercase"><?php echo esc_html( $ev_cat ); ?></span>
			<span style="width:3px;height:3px;border-radius:50%;background:#CDD2DB"></span><span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
		</div>
		<h3 style="font-family:'Saira',sans-serif;font-weight:600;font-size:clamp(20px,2vw,26px);color:#101319;line-height:1.18;margin:8px 0 0;text-wrap:pretty"><?php the_title(); ?></h3>
		<p style="font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.6;color:#454B57;margin:10px 0 0;max-width:52ch"><?php echo esc_html( exovia_excerpt( get_post(), 22 ) ); ?></p>
	</a>
</article>
