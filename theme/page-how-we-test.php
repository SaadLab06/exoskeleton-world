<?php
/**
 * Designed "How we test" page — transparency & methodology.
 *
 * Auto-selected by WordPress for the page with slug `how-we-test`
 * (template hierarchy: page-how-we-test.php > page.php). Full-width,
 * built in the EXOVIA visual language; the page's stored content is a
 * fallback only and is not used here.
 *
 * @package EXOVIA
 */

get_header();

exovia_page_hero(
	__( 'Transparency &amp; methodology', 'exovia' ),
	__( 'How we test', 'exovia' ),
	__( 'We give clear, honest and accessible information about a market that is still young and moving fast. This page explains, in plain terms, how we work, how we produce our content and how the site is funded.', 'exovia' )
);
?>

<!-- ========== TWO PILLARS: independence + funding ========== -->
<section style="max-width:1180px;margin:0 auto;padding:clamp(40px,6vw,72px) clamp(20px,5vw,56px) clamp(8px,2vw,16px)">
	<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:clamp(18px,2.4vw,28px)">

		<div data-reveal style="background:#fff;border:1px solid #E5E7EB;border-radius:var(--radius-lg);padding:clamp(26px,3vw,38px)">
			<div style="width:46px;height:46px;border-radius:12px;background:color-mix(in srgb, var(--accent) 12%, #fff);display:flex;align-items:center;justify-content:center;margin-bottom:18px">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 4 6v6c0 4 3.4 7.3 8 9 4.6-1.7 8-5 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg>
			</div>
			<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(20px,2.2vw,26px);line-height:1.1;letter-spacing:-.01em;color:#101319;margin:0"><?php esc_html_e( 'Editorial independence', 'exovia' ); ?></h2>
			<p style="font-family:'Hanken Grotesk',sans-serif;font-size:16px;line-height:1.65;color:#454B57;margin:12px 0 0"><?php esc_html_e( 'Exoskeleton World is an independent information and comparison site. We may partner with players in the sector, but those collaborations never influence how information is presented. We do not change our content, our analysis or user feedback at a brand’s request. Our priority stays the same: to let you form your own opinion, in full transparency.', 'exovia' ); ?></p>
		</div>

		<div data-reveal style="background:#fff;border:1px solid #E5E7EB;border-radius:var(--radius-lg);padding:clamp(26px,3vw,38px)">
			<div style="width:46px;height:46px;border-radius:12px;background:color-mix(in srgb, var(--accent) 12%, #fff);display:flex;align-items:center;justify-content:center;margin-bottom:18px">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20.6 8.3 12 3.7 3.4 8.3v7.4L12 20.3l8.6-4.6Z"/><path d="M12 12v8.3"/><path d="M3.4 8.3 12 12l8.6-3.7"/></svg>
			</div>
			<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(20px,2.2vw,26px);line-height:1.1;letter-spacing:-.01em;color:#101319;margin:0"><?php esc_html_e( 'How the site is funded', 'exovia' ); ?></h2>
			<p style="font-family:'Hanken Grotesk',sans-serif;font-size:16px;line-height:1.65;color:#454B57;margin:12px 0 0"><?php esc_html_e( 'The site relies on advertising partnerships and affiliate links to partner sellers. When you click an affiliate link and buy, we may earn a commission, with no impact on the price you pay. These revenues keep the platform online and let us enrich the content. Whenever a link is an affiliate link, it is clearly indicated.', 'exovia' ); ?></p>
		</div>

	</div>
</section>

<!-- ========== HOW WE BUILD OUR CONTENT — numbered steps ========== -->
<section style="max-width:1180px;margin:0 auto;padding:clamp(36px,5vw,64px) clamp(20px,5vw,56px)">
	<div style="display:flex;align-items:flex-end;gap:clamp(14px,2vw,26px);margin-bottom:clamp(24px,3vw,40px)">
		<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(26px,3.4vw,44px);letter-spacing:-.02em;color:#101319;margin:0;line-height:1.02"><?php esc_html_e( 'How we build our content', 'exovia' ); ?></h2>
		<div style="flex:1;height:1px;background:#E5E7EB;margin-bottom:14px"></div>
	</div>
	<p style="font-family:'Hanken Grotesk',sans-serif;font-size:clamp(16px,1.6vw,18px);line-height:1.6;color:#454B57;margin:0 0 clamp(24px,3vw,36px);max-width:70ch"><?php esc_html_e( 'At this stage our information is built by cross-referencing three independent sources, to give the most balanced view possible: real-world uses, advantages, limitations and the types of users concerned.', 'exovia' ); ?></p>

	<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:clamp(18px,2.4vw,28px)">
		<?php
		$ev_steps = array(
			array( '01', __( 'Public reviews', 'exovia' ), __( 'User feedback from forums, e-commerce platforms and specialist media — analysed and contextualised, never rewritten to change their meaning.', 'exovia' ) ),
			array( '02', __( 'Manufacturer data', 'exovia' ), __( 'Technical specifications and documentation provided by manufacturers, checked against independent sources where possible.', 'exovia' ) ),
			array( '03', __( 'Specialist press', 'exovia' ), __( 'Sources from the specialist press and the robotics and rehabilitation sector, to keep each review grounded and up to date.', 'exovia' ) ),
		);
		foreach ( $ev_steps as $ev_s ) :
			?>
			<div data-reveal style="position:relative;background:#F5F7FA;border:1px solid #E5E7EB;border-radius:var(--radius-lg);padding:clamp(24px,3vw,34px)">
				<div style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(34px,4vw,52px);line-height:1;color:color-mix(in srgb, var(--accent) 22%, #fff);letter-spacing:-.02em"><?php echo esc_html( $ev_s[0] ); ?></div>
				<h3 style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(18px,2vw,22px);color:#101319;margin:14px 0 8px"><?php echo esc_html( $ev_s[1] ); ?></h3>
				<p style="font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.6;color:#454B57;margin:0"><?php echo esc_html( $ev_s[2] ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>

	<p style="font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.6;color:#6B7280;margin:clamp(20px,2.5vw,28px) 0 0;max-width:70ch"><em><?php esc_html_e( 'We do not yet carry out in-house product testing. Over time, our ambition is to add hands-on trials and direct user feedback for an even sharper, field-based analysis.', 'exovia' ); ?></em></p>
</section>

<!-- ========== OUR COMMITMENTS — dark panel ========== -->
<section style="padding:clamp(8px,2vw,16px) clamp(20px,5vw,56px) clamp(36px,5vw,64px)">
	<div data-reveal style="max-width:1180px;margin:0 auto;background:#101319;border-radius:clamp(18px,2.4vw,28px);padding:clamp(34px,5vw,60px);position:relative;overflow:hidden">
		<div style="position:absolute;top:-45%;right:-8%;width:420px;height:420px;border-radius:50%;background:radial-gradient(circle, color-mix(in srgb, var(--accent) 70%, transparent) 0%, transparent 70%);pointer-events:none"></div>
		<div style="position:relative">
			<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(22px,2.8vw,36px);line-height:1.1;color:#fff;margin:0 0 clamp(20px,2.5vw,28px);max-width:24ch"><?php esc_html_e( 'What you can always count on', 'exovia' ); ?></h2>
			<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:clamp(14px,2vw,22px)">
				<?php
				$ev_promises = array(
					__( 'Partner content, sponsored articles and affiliate links are always clearly identified.', 'exovia' ),
					__( 'User testimonials are never rewritten to change their meaning.', 'exovia' ),
					__( 'No brand can pay to change our analysis or rankings.', 'exovia' ),
					__( 'Guest articles never replace our own informational content.', 'exovia' ),
				);
				foreach ( $ev_promises as $ev_p ) :
					?>
					<div style="display:flex;gap:12px;align-items:flex-start">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex:0 0 auto;margin-top:1px;opacity:.92"><circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.3 2.3L15.5 9.5"/></svg>
						<p style="font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.55;color:rgba(255,255,255,.82);margin:0"><?php echo esc_html( $ev_p ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- ========== CLOSING + DISCLAIMER ========== -->
<section style="max-width:1180px;margin:0 auto;padding:clamp(8px,2vw,16px) clamp(20px,5vw,56px) clamp(48px,7vw,88px)">
	<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:clamp(20px,3vw,44px);align-items:start">
		<div data-reveal>
			<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(22px,2.6vw,32px);line-height:1.12;letter-spacing:-.01em;color:#101319;margin:0"><?php esc_html_e( 'A platform that evolves with its users', 'exovia' ); ?></h2>
			<p style="font-family:'Hanken Grotesk',sans-serif;font-size:16px;line-height:1.65;color:#454B57;margin:14px 0 0"><?php esc_html_e( 'Exoskeleton World is a constantly evolving project. Its development depends on the interest and support of its users — your reading, feedback, shares and engagement let the platform keep improving. Our goal stays the same: a clear, understandable and useful entry point into the still-complex world of exoskeletons.', 'exovia' ); ?></p>
		</div>

		<div data-reveal style="background:color-mix(in srgb, var(--accent) 7%, #fff);border:1px solid color-mix(in srgb, var(--accent) 22%, #fff);border-left:4px solid var(--accent);border-radius:var(--radius-lg);padding:clamp(22px,2.6vw,30px)">
			<div style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:12px;letter-spacing:.1em;text-transform:uppercase;color:var(--accent);margin-bottom:10px"><?php esc_html_e( 'Important', 'exovia' ); ?></div>
			<p style="font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.6;color:#101319;margin:0"><?php esc_html_e( 'The information on Exoskeleton World is provided for informational purposes and does not constitute medical advice. For any health or rehabilitation question, the advice of a healthcare professional is essential.', 'exovia' ); ?></p>
		</div>
	</div>
</section>

<?php get_footer(); ?>
