<?php
/**
 * Generic page (About, Contact, Privacy, How we test, …).
 * Renders the page title + editor content in the EXOVIA visual language.
 *
 * @package EXOVIA
 */

get_header();

while ( have_posts() ) :
	the_post();

	exovia_page_hero( '', get_the_title() );
	?>

	<?php if ( has_post_thumbnail() ) : ?>
		<div style="max-width:1180px;margin:0 auto;padding:clamp(28px,4vw,48px) clamp(20px,5vw,56px) 0">
			<div style="border-radius:var(--radius-lg);overflow:hidden;background:#EEF1F6">
				<?php the_post_thumbnail( 'full', array( 'style' => 'width:100%;height:auto;display:block', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); ?>
			</div>
		</div>
	<?php endif; ?>

	<article <?php post_class( 'ev-prose' ); ?> style="max-width:760px;margin:0 auto;padding:clamp(36px,5vw,64px) clamp(20px,5vw,56px) clamp(48px,6vw,88px)">
		<?php
		the_content();
		wp_link_pages( array( 'before' => '<div style="margin-top:16px;font-weight:600">' . esc_html__( 'Pages:', 'exovia' ), 'after' => '</div>' ) );
		?>
	</article>

<?php endwhile; ?>

<?php get_footer(); ?>
