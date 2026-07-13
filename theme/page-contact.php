<?php
/**
 * Contact page (slug "contact").
 *
 * Overrides page.php for this slug so the imported demo content (stock photos,
 * a dead [wpforms] shortcode, a placeholder NYC address/map) is ignored. We
 * render an on-brand hero + a native contact form handled by
 * exovia_handle_contact() in functions.php. Inline-styled because the host CDN
 * serves a stale style.css — inlining is the only reliable path here.
 *
 * @package EXOVIA
 */

get_header();

while ( have_posts() ) :
	the_post();

	exovia_page_hero(
		__( 'We’re here to help', 'exovia' ),
		__( 'Contact', 'exovia' ),
		__( 'A question about a model, a quote, or a partnership? Send a note and the team gets back to you within one business day.', 'exovia' )
	);

	// Status flag set by exovia_handle_contact() after a submit.
	$ev_status = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification

	// Shared field styling (kept inline so it survives a stale external sheet).
	$ev_field = "width:100%;padding:13px 15px;border:1px solid #D5D9E0;border-radius:12px;background:#fff;font-family:'Hanken Grotesk',sans-serif;font-size:16px;color:#101319;box-sizing:border-box";
	$ev_label = "display:block;font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:13px;letter-spacing:.04em;color:#454B57;margin:0 0 7px";
	?>

	<section style="background:#fff">
		<div style="max-width:1180px;margin:0 auto;padding:clamp(36px,5vw,64px) clamp(20px,5vw,56px) clamp(48px,6vw,88px);display:flex;flex-wrap:wrap;gap:clamp(28px,4vw,56px);align-items:flex-start">

			<!-- form -->
			<div style="flex:1 1 440px;min-width:0">
				<?php if ( 'sent' === $ev_status ) : ?>
					<div role="status" style="display:flex;gap:11px;align-items:flex-start;background:#EEF4FF;border:1px solid #C7D6F5;border-radius:14px;padding:16px 18px;margin-bottom:24px;font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.5;color:#1E3A8A">
						<span style="flex:none;margin-top:1px"><?php echo exovia_icon( 'check', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<span><?php esc_html_e( 'Thanks, your message is on its way. We’ll reply within one business day.', 'exovia' ); ?></span>
					</div>
				<?php elseif ( 'error' === $ev_status ) : ?>
					<div role="alert" style="background:#FDF1EE;border:1px solid #F0CFC6;border-radius:14px;padding:16px 18px;margin-bottom:24px;font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.5;color:#B25A45">
						<?php esc_html_e( 'Something didn’t go through. Please check your name, a valid email, and a message, then try again.', 'exovia' ); ?>
					</div>
				<?php endif; ?>

				<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(22px,2.6vw,30px);letter-spacing:-.01em;color:#101319;margin:0 0 6px"><?php esc_html_e( 'Send us a message', 'exovia' ); ?></h2>
				<p style="font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.6;color:#6B7280;margin:0 0 clamp(20px,2.4vw,28px)"><?php esc_html_e( 'Fields marked with * are required.', 'exovia' ); ?></p>

				<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" style="display:flex;flex-direction:column;gap:18px">
					<input type="hidden" name="action" value="exovia_contact" />
					<?php wp_nonce_field( 'exovia_contact', 'exovia_contact_nonce' ); ?>
					<!-- honeypot: hidden from people, tempting to bots -->
					<div style="position:absolute;left:-9999px" aria-hidden="true">
						<label>Website<input type="text" name="website" tabindex="-1" autocomplete="off" /></label>
					</div>

					<div style="display:flex;flex-wrap:wrap;gap:18px">
						<div style="flex:1 1 200px">
							<label for="ev-name" style="<?php echo esc_attr( $ev_label ); ?>"><?php esc_html_e( 'Name *', 'exovia' ); ?></label>
							<input id="ev-name" type="text" name="name" required style="<?php echo esc_attr( $ev_field ); ?>" />
						</div>
						<div style="flex:1 1 200px">
							<label for="ev-email" style="<?php echo esc_attr( $ev_label ); ?>"><?php esc_html_e( 'Email *', 'exovia' ); ?></label>
							<input id="ev-email" type="email" name="email" required style="<?php echo esc_attr( $ev_field ); ?>" />
						</div>
					</div>

					<div>
						<label for="ev-subject" style="<?php echo esc_attr( $ev_label ); ?>"><?php esc_html_e( 'How can we help?', 'exovia' ); ?></label>
						<select id="ev-subject" name="subject" style="<?php echo esc_attr( $ev_field ); ?>">
							<option><?php esc_html_e( 'General question', 'exovia' ); ?></option>
							<option><?php esc_html_e( 'Request a quote', 'exovia' ); ?></option>
							<option><?php esc_html_e( 'Help choosing a model', 'exovia' ); ?></option>
							<option><?php esc_html_e( 'Partnership / press', 'exovia' ); ?></option>
						</select>
					</div>

					<div>
						<label for="ev-message" style="<?php echo esc_attr( $ev_label ); ?>"><?php esc_html_e( 'Message *', 'exovia' ); ?></label>
						<textarea id="ev-message" name="message" rows="6" required style="<?php echo esc_attr( $ev_field ); ?>;resize:vertical"></textarea>
					</div>

					<div>
						<button type="submit" style="display:inline-flex;align-items:center;gap:9px;background:var(--accent);color:#fff;font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:16px;line-height:1;padding:15px 26px;border:none;border-radius:var(--radius);cursor:pointer"><?php esc_html_e( 'Send message', 'exovia' ); ?> <span style="font-size:17px">&rarr;</span></button>
					</div>
				</form>
			</div>

			<!-- aside: what to expect + browse instead -->
			<aside style="flex:1 1 280px;min-width:0;display:flex;flex-direction:column;gap:20px">
				<div style="background:#F5F7FA;border:1px solid #E5E7EB;border-radius:var(--radius-lg);padding:clamp(22px,2.6vw,30px)">
					<div style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#6B7280;margin-bottom:14px"><?php esc_html_e( 'What happens next', 'exovia' ); ?></div>
					<ul style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:13px">
						<?php
						$ev_steps = array(
							__( 'A real person reads your message. No autoresponders.', 'exovia' ),
							__( 'We reply within one business day, usually sooner.', 'exovia' ),
							__( 'Need a quote? We’ll point you to the right model and supplier.', 'exovia' ),
						);
						foreach ( $ev_steps as $ev_step ) :
							?>
							<li style="display:flex;align-items:flex-start;gap:10px;font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.5;color:#454B57">
								<span style="flex:none;margin-top:1px"><?php echo exovia_icon( 'check', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
								<span><?php echo esc_html( $ev_step ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div style="background:#101319;border-radius:var(--radius-lg);padding:clamp(22px,2.6vw,30px);color:#fff">
					<div style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(18px,2vw,22px);margin:0 0 8px"><?php esc_html_e( 'Prefer to browse first?', 'exovia' ); ?></div>
					<p style="font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.6;color:rgba(255,255,255,.74);margin:0 0 18px"><?php esc_html_e( 'Every model we list is sorted by use case, body area, and assistance type.', 'exovia' ); ?></p>
					<a href="<?php echo esc_url( exovia_catalog_url() ); ?>" style="display:inline-flex;align-items:center;gap:9px;background:#fff;color:#101319;font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:15px;line-height:1;padding:13px 22px;border-radius:var(--radius);text-decoration:none"><?php esc_html_e( 'Browse the catalog', 'exovia' ); ?> <span style="font-size:16px">&rarr;</span></a>
				</div>
			</aside>

		</div>
	</section>

<?php endwhile; ?>

<?php get_footer(); ?>
