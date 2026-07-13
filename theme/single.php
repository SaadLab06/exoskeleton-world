<?php
/**
 * Single blog post (journal article).
 *
 * Scope is deliberately limited to six elements:
 *   1. featured image  2. title  3. body
 *   4. FAQ (only if filled)  5. reaction block (question / comment)  6. related articles
 *
 * @package EXOVIA
 */

get_header();

while ( have_posts() ) :
	the_post();

	$ev_id   = get_the_ID();
	$ev_cats = get_the_category();
	$ev_cat  = $ev_cats ? $ev_cats[0] : null; // used only to scope related articles, not displayed
	$ev_faq  = function_exists( 'exovia_parse_faq' ) ? exovia_parse_faq( get_post_meta( $ev_id, '_exovia_faq', true ) ) : array();
	?>

	<article <?php post_class(); ?>>

		<!-- 1. title -->
		<header style="max-width:720px;margin:0 auto;padding:clamp(40px,6vw,72px) clamp(20px,5vw,40px) 0">
			<?php if ( $ev_cat ) : ?>
				<a class="ev-link-accent" href="<?php echo esc_url( get_category_link( $ev_cat ) ); ?>" style="display:inline-block;font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:12px;letter-spacing:.1em;text-transform:uppercase;color:var(--accent);text-decoration:none;margin-bottom:14px"><?php echo esc_html( $ev_cat->name ); ?></a>
			<?php endif; ?>
			<h1 style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(30px,4vw,46px);line-height:1.1;letter-spacing:-.02em;color:#101319;margin:0;text-wrap:pretty"><?php the_title(); ?></h1>
			<div style="display:flex;flex-wrap:wrap;align-items:center;gap:9px;font-family:'Hanken Grotesk',sans-serif;font-size:13px;color:#6B7280;margin-top:16px">
				<span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
				<span style="width:3px;height:3px;border-radius:50%;background:#CDD2DB"></span>
				<span><?php echo esc_html( sprintf( /* translators: %s: reading time in minutes. */ _n( '%s min read', '%s min read', max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 200 ) ), 'exovia' ), number_format_i18n( max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 200 ) ) ) ) ); ?></span>
			</div>
		</header>

		<!-- 2. featured image -->
		<?php if ( has_post_thumbnail() ) : ?>
			<div style="max-width:720px;margin:0 auto;padding:clamp(24px,3.5vw,40px) clamp(20px,5vw,40px) 0">
				<div style="border-radius:var(--radius-lg);overflow:hidden;background:#EEF1F6;border:1px solid var(--border)">
					<?php the_post_thumbnail( 'full', array( 'style' => 'width:100%;height:auto;display:block', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); ?>
				</div>
			</div>
		<?php endif; ?>

		<!-- 3. body -->
		<div class="ev-prose" style="max-width:720px;margin:0 auto;padding:clamp(28px,4vw,44px) clamp(20px,5vw,40px) clamp(36px,5vw,56px)">
			<?php
			the_content();
			wp_link_pages( array( 'before' => '<div style="margin-top:16px;font-weight:600">' . esc_html__( 'Pages:', 'exovia' ), 'after' => '</div>' ) );
			?>
		</div>

		<?php if ( $ev_faq ) : ?>
			<!-- 4. FAQ (only rendered when the article has FAQ entries) -->
			<section style="border-top:1px solid #EEF0F4;background:#fff">
				<div style="max-width:720px;margin:0 auto;padding:clamp(36px,5vw,56px) clamp(20px,5vw,40px)">
					<h2 data-reveal style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(24px,3vw,34px);letter-spacing:-.01em;color:#101319;margin:0 0 clamp(18px,2.4vw,28px);line-height:1.1"><?php esc_html_e( 'Frequently asked questions', 'exovia' ); ?></h2>
					<div class="ev-faq-flat" data-reveal>
						<?php foreach ( $ev_faq as $ev_qa ) : ?>
							<details>
								<summary><?php echo esc_html( $ev_qa[0] ); ?></summary>
								<div class="ev-faq-flat-a"><?php echo wp_kses_post( wpautop( $ev_qa[1] ) ); ?></div>
							</details>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<?php
			// FAQPage structured data for the article FAQ.
			$ev_faq_ld = array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => array(),
			);
			foreach ( $ev_faq as $ev_qa ) {
				$ev_faq_ld['mainEntity'][] = array(
					'@type'          => 'Question',
					'name'           => wp_strip_all_tags( $ev_qa[0] ),
					'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $ev_qa[1] ) ),
				);
			}
			echo '<script type="application/ld+json">' . wp_json_encode( $ev_faq_ld ) . '</script>';
			?>
		<?php endif; ?>

		<!-- 5. reaction block: question / comment -->
		<?php if ( comments_open() || get_comments_number() ) : ?>
			<section style="border-top:1px solid #EEF0F4;background:#F5F7FA">
				<div style="max-width:720px;margin:0 auto;padding:clamp(36px,5vw,56px) clamp(20px,5vw,40px)">
					<?php $ev_comments = get_comments( array( 'post_id' => $ev_id, 'status' => 'approve', 'type' => 'comment', 'order' => 'ASC' ) ); ?>
					<h2 data-reveal style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(22px,2.8vw,34px);letter-spacing:-.01em;color:#101319;margin:0 0 6px;line-height:1.08"><?php esc_html_e( 'A question or a reaction?', 'exovia' ); ?></h2>
					<p data-reveal style="font-family:'Hanken Grotesk',sans-serif;font-size:16px;line-height:1.6;color:#454B57;margin:0 0 clamp(22px,3vw,32px);max-width:60ch"><?php esc_html_e( 'Ask anything about this model or share your own experience. We read every message and reply to the ones that move the conversation forward.', 'exovia' ); ?></p>

					<?php if ( $ev_comments ) : ?>
						<div style="display:flex;flex-direction:column;gap:14px;margin-bottom:clamp(26px,3.5vw,38px)">
							<?php foreach ( $ev_comments as $ev_c ) : ?>
								<div style="background:#fff;border:1px solid #E5E7EB;border-radius:var(--radius-lg);padding:clamp(16px,2vw,22px)">
									<div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
										<div style="width:34px;height:34px;border-radius:999px;background:color-mix(in srgb,var(--accent) 14%,#fff);color:var(--accent);display:flex;align-items:center;justify-content:center;font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:15px"><?php echo esc_html( strtoupper( substr( wp_strip_all_tags( get_comment_author( $ev_c ) ), 0, 1 ) ) ); ?></div>
										<div style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:14px;color:#101319"><?php echo esc_html( get_comment_author( $ev_c ) ); ?></div>
										<span style="width:3px;height:3px;border-radius:50%;background:#CDD2DB"></span>
										<div style="font-family:'Hanken Grotesk',sans-serif;font-size:13px;color:#6B7280"><?php echo esc_html( get_comment_date( 'M j, Y', $ev_c ) ); ?></div>
									</div>
									<div style="font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.6;color:#454B57"><?php echo wp_kses_post( wpautop( get_comment_text( $ev_c ) ) ); ?></div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if ( comments_open() ) : ?>
						<div class="ev-reaction" data-reveal>
							<?php
							$ev_field = "width:100%;padding:12px 14px;border:1px solid var(--border-3);border-radius:var(--radius);font-family:'Hanken Grotesk',sans-serif;font-size:15px;color:#101319;background:#fff;outline:none";
							comment_form( array(
								'class_container'       => 'ev-comment-form',
								'title_reply'           => '',
								'title_reply_before'    => '',
								'title_reply_after'     => '',
								'comment_notes_before'  => '',
								'comment_notes_after'   => '',
								'label_submit'          => __( 'Post your message', 'exovia' ),
								'class_submit'          => 'ev-btn',
								'comment_field'         => '<p style="margin:0 0 12px"><textarea name="comment" rows="4" required aria-label="' . esc_attr__( 'Your question or comment', 'exovia' ) . '" placeholder="' . esc_attr__( 'Your question or comment…', 'exovia' ) . '" style="' . esc_attr( $ev_field ) . ';resize:vertical"></textarea></p>',
								'fields'                => array(
									'author' => '<p style="margin:0 0 12px"><input type="text" name="author" required aria-label="' . esc_attr__( 'Your name', 'exovia' ) . '" placeholder="' . esc_attr__( 'Your name', 'exovia' ) . '" style="' . esc_attr( $ev_field ) . '" /></p>',
									'email'  => '<p style="margin:0 0 12px"><input type="email" name="email" required aria-label="' . esc_attr__( 'Email (not published)', 'exovia' ) . '" placeholder="' . esc_attr__( 'Email (not published)', 'exovia' ) . '" style="' . esc_attr( $ev_field ) . '" /></p>',
								),
								'submit_button'         => '<button name="%1$s" type="submit" id="%2$s" class="%3$s" style="display:inline-flex;align-items:center;gap:8px;background:var(--accent);color:#fff;font-family:\'Hanken Grotesk\',sans-serif;font-weight:600;font-size:15px;padding:13px 24px;border:none;border-radius:var(--radius);cursor:pointer">%4$s <span>&rarr;</span></button>',
							) );
							?>
						</div>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

	</article>

	<?php
	// 6. related articles: same category, newest first, fall back to recent posts.
	$ev_related_args = array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'post__not_in'        => array( $ev_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( $ev_cat ) {
		$ev_related_args['cat'] = $ev_cat->term_id;
	}
	$ev_related = new WP_Query( $ev_related_args );
	if ( ! $ev_related->have_posts() && $ev_cat ) {
		unset( $ev_related_args['cat'] );
		$ev_related = new WP_Query( $ev_related_args );
	}
	if ( $ev_related->have_posts() ) :
		?>
		<section style="background:#F5F7FA;border-top:1px solid #EEF0F4">
			<div style="max-width:1180px;margin:0 auto;padding:clamp(48px,6vw,80px) clamp(20px,5vw,56px)">
				<div data-reveal style="display:flex;align-items:flex-end;gap:clamp(14px,2vw,26px);margin-bottom:clamp(24px,3vw,36px)">
					<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(24px,3vw,38px);letter-spacing:-.02em;color:#101319;margin:0;line-height:1.02"><?php esc_html_e( 'Related articles', 'exovia' ); ?></h2>
					<span style="flex:1;height:1px;background:#D5D9E0;margin-bottom:12px"></span>
				</div>
				<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:clamp(20px,3vw,36px)">
					<?php
					while ( $ev_related->have_posts() ) :
						$ev_related->the_post();
						get_template_part( 'template-parts/card-post' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

<?php endwhile; ?>

<?php get_footer(); ?>
