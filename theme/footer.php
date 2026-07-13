<?php
/**
 * Footer: a closing catalog CTA band, then a clean horizontal site footer
 * (brand + social on top, divider, links + copyright below).
 *
 * @package EXOVIA
 */
?>
</main><!-- #main -->

<!-- ===================== CLOSING CTA (deep band) ===================== -->
<?php if ( ! is_tax( 'segment' ) ) : // segment pages carry their own contact CTA — avoid a duplicate band ?>
<section style="padding:clamp(56px,8vw,104px) clamp(20px,5vw,56px)">
	<div style="max-width:980px;margin:0 auto;background:#101319;border-radius:clamp(18px,2.4vw,28px);padding:clamp(30px,4vw,48px);position:relative;overflow:hidden">
		<div style="position:absolute;top:-45%;right:-8%;width:420px;height:420px;border-radius:50%;background:radial-gradient(circle, color-mix(in srgb, var(--accent) 70%, transparent) 0%, transparent 70%);pointer-events:none"></div>
		<div style="position:relative;display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:clamp(24px,4vw,48px);align-items:center">
			<div>
				<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(28px,3.6vw,46px);line-height:1.08;letter-spacing:-.015em;color:#fff;margin:0;text-wrap:balance"><?php esc_html_e( 'Find the right exoskeleton', 'exovia' ); ?></h2>
				<p style="font-family:'Hanken Grotesk',sans-serif;font-size:clamp(15px,1.6vw,17px);line-height:1.6;color:rgba(255,255,255,.74);margin:14px 0 0;max-width:46ch"><?php esc_html_e( 'Every model we have tested, filtered by use case, body area and price. Independent reviews, no sales pitch.', 'exovia' ); ?></p>
			</div>
			<div style="display:flex;flex-wrap:wrap;gap:12px;justify-content:flex-end">
				<a class="ev-btn" href="<?php echo esc_url( exovia_page_url( 'contact' ) ); ?>" style="display:inline-flex;align-items:center;gap:9px;background:var(--accent);color:#fff;font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:16px;line-height:1;padding:16px 26px;border-radius:var(--radius);text-decoration:none"><?php esc_html_e( 'Contact us', 'exovia' ); ?> <span style="font-size:17px">→</span></a>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- ===================== FOOTER (horizontal) ===================== -->
<footer style="background:#101319">
	<div style="max-width:1180px;margin:0 auto;padding:clamp(44px,6vw,72px) clamp(20px,5vw,56px) clamp(28px,3vw,36px)">

		<!-- top row: brand + social -->
		<div style="display:flex;flex-wrap:wrap;gap:24px;align-items:flex-start;justify-content:space-between">
			<?php exovia_logo( true ); ?>

			<ul style="list-style:none;display:flex;gap:10px;margin:0;padding:0">
				<?php
				$ev_socials = array(
					array( 'label' => 'LinkedIn', 'href' => '#', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9h4v12H3zM9 9h3.8v1.7h.05c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.78 2.65 4.78 6.1V21h-4v-5.4c0-1.3 0-2.95-1.8-2.95s-2.08 1.4-2.08 2.85V21H9z"/></svg>' ),
					array( 'label' => 'YouTube', 'href' => '#', 'svg' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8zM9.6 15.6V8.4l6.2 3.6z"/></svg>' ),
					array( 'label' => 'X', 'href' => '#', 'svg' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.9 2H22l-7.6 8.7L23.3 22h-7l-5.5-7.2L4.5 22H1.4l8.1-9.3L.9 2h7.2l5 6.6zm-1.2 18h1.7L7.4 3.8H5.6z"/></svg>' ),
				);
				foreach ( $ev_socials as $s ) :
					?>
					<li>
						<a class="ev-social-round" href="<?php echo esc_url( $s['href'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $s['label'] ); ?>" style="display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:999px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.16);color:rgba(255,255,255,.85);text-decoration:none"><?php echo $s['svg']; // phpcs:ignore WordPress.Security.EscapeOutput — static inline SVG ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<!-- divider + links + copyright -->
		<div style="border-top:1px solid rgba(255,255,255,.14);margin-top:clamp(28px,3.5vw,40px);padding-top:clamp(22px,2.6vw,30px);display:flex;flex-wrap:wrap;gap:18px 32px;align-items:flex-start;justify-content:space-between">

			<!-- copyright (left) -->
			<div style="font-family:'Hanken Grotesk',sans-serif;font-size:13px;line-height:1.6;color:rgba(255,255,255,.55)">
				<div>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( exovia_brand() ); ?>.</div>
				<div><?php esc_html_e( 'Independent & reader-supported.', 'exovia' ); ?></div>
			</div>

			<!-- links (right) -->
			<div style="display:flex;flex-wrap:wrap;gap:10px 22px;align-items:center;justify-content:flex-end;flex:1;min-width:260px">
				<nav aria-label="<?php esc_attr_e( 'Footer', 'exovia' ); ?>" style="display:flex;flex-wrap:wrap;gap:8px 18px;justify-content:flex-end">
					<a class="ev-foot-link" href="<?php echo esc_url( exovia_segment_url( 'pro' ) ); ?>" style="font-family:'Hanken Grotesk',sans-serif;font-size:14px;font-weight:500;color:rgba(255,255,255,.78);text-decoration:none">Pro</a>
					<a class="ev-foot-link" href="<?php echo esc_url( exovia_segment_url( 'particulier' ) ); ?>" style="font-family:'Hanken Grotesk',sans-serif;font-size:14px;font-weight:500;color:rgba(255,255,255,.78);text-decoration:none">Personal</a>
					<a class="ev-foot-link" href="<?php echo esc_url( exovia_segment_url( 'sante' ) ); ?>" style="font-family:'Hanken Grotesk',sans-serif;font-size:14px;font-weight:500;color:rgba(255,255,255,.78);text-decoration:none">Medical</a>
					<a class="ev-foot-link" href="<?php echo esc_url( exovia_catalog_url() ); ?>" style="font-family:'Hanken Grotesk',sans-serif;font-size:14px;font-weight:500;color:rgba(255,255,255,.78);text-decoration:none"><?php esc_html_e( 'Catalog', 'exovia' ); ?></a>
					<a class="ev-foot-link" href="<?php echo esc_url( exovia_blog_url() ); ?>" style="font-family:'Hanken Grotesk',sans-serif;font-size:14px;font-weight:500;color:rgba(255,255,255,.78);text-decoration:none"><?php esc_html_e( 'Journal', 'exovia' ); ?></a>
					<a class="ev-foot-link" href="<?php echo esc_url( exovia_page_url( 'contact' ) ); ?>" style="font-family:'Hanken Grotesk',sans-serif;font-size:14px;font-weight:500;color:rgba(255,255,255,.78);text-decoration:none"><?php esc_html_e( 'Contact', 'exovia' ); ?></a>
				</nav>
				<span style="width:1px;height:14px;background:rgba(255,255,255,.18)"></span>
				<nav aria-label="<?php esc_attr_e( 'Legal', 'exovia' ); ?>" style="display:flex;flex-wrap:wrap;gap:8px 18px;justify-content:flex-end">
					<a class="ev-foot-link" href="<?php echo esc_url( exovia_page_url( 'privacy-policy' ) ); ?>" style="font-family:'Hanken Grotesk',sans-serif;font-size:14px;color:rgba(255,255,255,.5);text-decoration:none"><?php esc_html_e( 'Privacy', 'exovia' ); ?></a>
					<a class="ev-foot-link" href="<?php echo esc_url( exovia_page_url( 'terms' ) ); ?>" style="font-family:'Hanken Grotesk',sans-serif;font-size:14px;color:rgba(255,255,255,.5);text-decoration:none"><?php esc_html_e( 'Terms', 'exovia' ); ?></a>
					<a class="ev-foot-link" href="<?php echo esc_url( exovia_page_url( 'how-we-test' ) ); ?>" style="font-family:'Hanken Grotesk',sans-serif;font-size:14px;color:rgba(255,255,255,.5);text-decoration:none"><?php esc_html_e( 'How we test', 'exovia' ); ?></a>
				</nav>
			</div>
		</div>
	</div>
</footer>

<!-- ===================== LEAD CAPTURE MODAL ===================== -->
<?php $ev_lead_input = "width:100%;padding:12px 14px;border:1px solid var(--border-3);border-radius:var(--radius);font-family:'Hanken Grotesk',sans-serif;font-size:15px;color:#101319;background:#fff;outline:none"; ?>
<div data-lead-modal style="display:none;position:fixed;inset:0;z-index:200;align-items:center;justify-content:center;padding:20px">
	<div data-lead-overlay style="position:absolute;inset:0;background:rgba(16,19,25,.62);backdrop-filter:blur(3px)"></div>
	<div role="dialog" aria-modal="true" aria-labelledby="ev-lead-title" style="position:relative;width:100%;max-width:460px;background:#fff;border-radius:var(--radius-lg);padding:clamp(26px,4vw,38px);box-shadow:0 34px 90px rgba(16,19,25,.38)">
		<button type="button" data-lead-close aria-label="<?php esc_attr_e( 'Close', 'exovia' ); ?>" style="position:absolute;top:14px;right:14px;width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--border);background:#fff;border-radius:999px;font-size:20px;line-height:1;color:#101319;cursor:pointer">&times;</button>

		<div data-lead-success style="display:none">
			<div style="width:46px;height:46px;border-radius:999px;background:color-mix(in srgb,var(--accent) 14%,#fff);color:var(--accent);display:flex;align-items:center;justify-content:center;margin-bottom:14px"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></div>
			<h3 style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:22px;color:#101319;margin:0 0 8px"><?php esc_html_e( 'Thanks, message received', 'exovia' ); ?></h3>
			<p style="font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.6;color:#454B57;margin:0"><?php esc_html_e( 'We’ll get back to you within one business day with a recommendation.', 'exovia' ); ?></p>
		</div>

		<div data-lead-form>
			<div id="ev-lead-title" style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(21px,2.4vw,26px);color:#101319;line-height:1.1"><?php esc_html_e( 'Get a recommendation', 'exovia' ); ?></div>
			<p style="font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.6;color:#454B57;margin:8px 0 18px"><?php esc_html_e( 'Tell us your use case and we’ll point you to the right models. No sales pitch.', 'exovia' ); ?></p>
			<div data-lead-error style="display:none;background:#FBEAE5;border:1px solid #E7B7A8;color:#8A3A28;font-family:'Hanken Grotesk',sans-serif;font-size:14px;padding:10px 13px;border-radius:10px;margin-bottom:14px"><?php esc_html_e( 'Something went wrong. Please check your details and try again.', 'exovia' ); ?></div>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:flex;flex-direction:column;gap:12px">
				<input type="hidden" name="action" value="exovia_contact" />
				<input type="hidden" name="ev_lead" value="1" />
				<input type="hidden" name="subject" value="<?php esc_attr_e( 'Lead: recommendation request', 'exovia' ); ?>" />
				<?php wp_nonce_field( 'exovia_contact', 'exovia_contact_nonce' ); ?>
				<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px" />
				<input type="text" name="name" required placeholder="<?php esc_attr_e( 'Your name', 'exovia' ); ?>" style="<?php echo esc_attr( $ev_lead_input ); ?>" />
				<input type="email" name="email" required placeholder="<?php esc_attr_e( 'Email address', 'exovia' ); ?>" style="<?php echo esc_attr( $ev_lead_input ); ?>" />
				<textarea name="message" rows="3" placeholder="<?php esc_attr_e( 'What do you need it for? (optional)', 'exovia' ); ?>" style="<?php echo esc_attr( $ev_lead_input ); ?>;resize:vertical"></textarea>
				<button type="submit" class="ev-btn" style="display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--accent);color:#fff;font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:16px;padding:14px;border:none;border-radius:var(--radius);cursor:pointer"><?php esc_html_e( 'Send', 'exovia' ); ?> <span>→</span></button>
				<p style="font-family:'Hanken Grotesk',sans-serif;font-size:12px;color:#9AA3AF;margin:2px 0 0;text-align:center"><?php esc_html_e( 'We only use your details to reply. No spam.', 'exovia' ); ?></p>
			</form>
		</div>
	</div>
</div>
<script>
(function(){
	var m=document.querySelector('[data-lead-modal]'); if(!m){return;}
	var html=document.documentElement;
	function openM(){m.style.display='flex';html.style.overflow='hidden';}
	function closeM(){m.style.display='none';html.style.overflow='';}
	[].forEach.call(document.querySelectorAll('[data-lead-open]'),function(b){b.addEventListener('click',function(e){e.preventDefault();openM();});});
	[].forEach.call(m.querySelectorAll('[data-lead-close],[data-lead-overlay]'),function(x){x.addEventListener('click',closeM);});
	document.addEventListener('keydown',function(e){if(e.key==='Escape'){closeM();}});
	var q=location.search;
	if(q.indexOf('lead=sent')>-1){var s=m.querySelector('[data-lead-success]'),f=m.querySelector('[data-lead-form]');if(s){s.style.display='block';}if(f){f.style.display='none';}openM();}
	else if(q.indexOf('lead=error')>-1){var er=m.querySelector('[data-lead-error]');if(er){er.style.display='block';}openM();}
})();
</script>

<?php get_template_part( 'template-parts/quiz-popup' ); ?>

<?php wp_footer(); ?>
</body>
</html>
