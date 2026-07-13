<?php
/**
 * Front page — the EXOVIA homepage (white / black / blue industrial revision).
 *
 * Reviews and journal pull live content once it exists and fall back to the
 * design's sample data on a fresh install, so the page is never empty.
 *
 * @package EXOVIA
 */

get_header();

$ev_segments = exovia_segments();
$ev_reviews  = exovia_top_reviews( 8 );
$ev_feat     = $ev_reviews[0];
$ev_posts    = exovia_journal_posts( 4 );
$ev_jr_feat  = $ev_posts[0];
$ev_jr_rest  = array_slice( $ev_posts, 1, 3 );
$ev_has_posts = (bool) get_posts( array( 'post_type' => 'post', 'numberposts' => 1, 'fields' => 'ids', 'post_status' => 'publish' ) );
$ev_cmp      = exovia_compare_pair();
?>

<!-- ===================== HERO (edge-bleed, asymmetric) ===================== -->
<section style="position:relative;display:grid;grid-template-columns:repeat(auto-fit,minmax(380px,1fr));align-items:stretch;border-bottom:1px solid #E5E7EB">
	<div data-reveal style="padding:clamp(40px,5vw,80px) clamp(28px,4vw,60px) clamp(40px,5vw,80px) max(20px, calc((100vw - 1180px) / 2));display:flex;flex-direction:column;justify-content:center">
		<h1 style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(42px,5.4vw,76px);line-height:1.02;letter-spacing:-.02em;color:#101319;margin:0;max-width:14ch"><?php esc_html_e( 'Find the exoskeleton that', 'exovia' ); ?> <span style="color:var(--accent)"><?php esc_html_e( 'fits your life.', 'exovia' ); ?></span></h1>
		<p style="font-family:'Hanken Grotesk',sans-serif;font-size:clamp(16px,1.6vw,19px);line-height:1.6;color:#454B57;margin:24px 0 0;max-width:44ch"><?php esc_html_e( 'We test, review and compare exoskeletons from every major brand, for work, everyday life, and recovery. No sales pitch, just honest, side-by-side advice.', 'exovia' ); ?></p>

		<div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:30px">
			<a class="ev-btn" href="<?php echo esc_url( exovia_catalog_url() ); ?>" style="display:inline-flex;align-items:center;gap:9px;background:var(--accent);color:#fff;font-weight:600;font-size:16px;line-height:1;padding:15px 24px;border-radius:var(--radius);text-decoration:none"><?php esc_html_e( 'Browse the catalog', 'exovia' ); ?> <span style="font-size:17px">&rarr;</span></a>
			<a class="ev-btn-sec" href="<?php echo esc_url( exovia_blog_url() ); ?>" style="display:inline-flex;align-items:center;gap:9px;background:#fff;color:#101319;font-weight:600;font-size:16px;line-height:1;padding:15px 24px;border:1px solid #D5D9E0;border-radius:var(--radius);text-decoration:none"><?php esc_html_e( 'Read the latest reviews', 'exovia' ); ?></a>
		</div>
	</div>

	<div class="ev-zoom" data-reveal style="position:relative;min-height:clamp(440px,62vh,760px);overflow:hidden;background:#fff;border-left:1px solid #E5E7EB">
		<?php exovia_image_slot( array( 'id' => get_post_thumbnail_id() ?: exovia_hero_image_id(), 'size' => 'full', 'variant' => 'cream', 'alt' => __( 'A person wearing an exoskeleton in real use', 'exovia' ), 'class' => 'ev-slot-contain' ) ); ?>
		<a href="<?php echo esc_url( $ev_feat['url'] ); ?>" style="position:absolute;left:clamp(16px,2vw,28px);bottom:clamp(16px,2vw,28px);background:#fff;border:1px solid #E5E7EB;border-radius:16px;padding:12px;box-shadow:0 18px 50px rgba(16,19,25,.22);display:flex;align-items:center;gap:12px;max-width:268px;text-decoration:none">
			<div style="position:relative;width:54px;height:54px;border-radius:11px;overflow:hidden;background:#EEF1F6;flex:none">
				<?php exovia_image_slot( array( 'id' => $ev_feat['thumb'], 'size' => 'exovia-thumb', 'variant' => 'cream', 'alt' => '' ) ); ?>
			</div>
			<div style="min-width:0">
				<div style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:10px;letter-spacing:.08em;text-transform:uppercase;color:#6B7280"><?php esc_html_e( 'Featured review', 'exovia' ); ?></div>
				<div style="font-family:'Saira',sans-serif;font-weight:600;font-size:16px;color:#101319;line-height:1.15;margin-top:2px"><?php echo esc_html( trim( $ev_feat['brand'] . ' ' . $ev_feat['name'] ) ); ?></div>
				<div style="display:flex;align-items:center;gap:8px;margin-top:4px">
					<?php if ( $ev_feat['rating'] ) : ?><span style="font-family:'Hanken Grotesk',sans-serif;font-weight:700;font-size:13px;color:var(--accent)">&#9733; <?php echo esc_html( $ev_feat['rating'] ); ?></span><?php endif; ?>
					<span style="font-family:'Hanken Grotesk',sans-serif;font-size:13px;color:var(--accent);font-weight:600"><?php esc_html_e( 'Read →', 'exovia' ); ?></span>
				</div>
			</div>
		</a>
	</div>
</section>

<!-- ===================== SEGMENTS ===================== -->
<section style="padding:clamp(56px,8vw,112px) 0">
	<div style="max-width:1180px;margin:0 auto;padding:0 clamp(20px,5vw,56px)">
		<div data-reveal style="display:flex;align-items:flex-end;gap:clamp(14px,2vw,26px);margin-bottom:clamp(28px,3.5vw,48px)">
			<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(28px,3.7vw,50px);letter-spacing:-.02em;color:#101319;margin:0;line-height:1.02"><?php esc_html_e( 'Choose your world', 'exovia' ); ?></h2>
			<span style="flex:1;height:1px;background:#D5D9E0;margin-bottom:12px"></span>
		</div>
		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(262px,1fr));gap:clamp(16px,2vw,24px)">
			<?php foreach ( $ev_segments as $s ) : ?>
				<a href="<?php echo esc_url( exovia_segment_url( $s['key'] ) ); ?>" data-reveal class="ev-card ev-zoom" style="display:flex;flex-direction:column;border-radius:var(--radius-lg);overflow:hidden;background:#fff;border:1px solid #E5E7EB;text-decoration:none">
					<div style="position:relative;aspect-ratio:4/3;background:#fff;overflow:hidden;border-bottom:1px solid #EEF0F4">
						<?php exovia_image_slot( array( 'id' => exovia_segment_image_id( $s['key'] ), 'size' => 'exovia-prod', 'variant' => 'cream', 'alt' => $s['hint'], 'class' => 'ev-slot-contain' ) ); ?>
					</div>
					<div style="padding:clamp(20px,2.2vw,26px)">
						<div style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(23px,2.5vw,30px);color:#101319;line-height:1.05"><?php echo esc_html( $s['label'] ); ?></div>
						<span style="display:inline-flex;align-items:center;gap:8px;color:var(--accent);font-weight:600;font-size:15px;margin-top:12px"><?php echo esc_html( $s['explore'] ); ?> <span>&rarr;</span></span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ===================== MODELS (single horizontal-scroll gallery) ===================== -->
<section style="background:#fff;border-top:1px solid #EEF0F4;border-bottom:1px solid #EEF0F4">
	<div style="max-width:1180px;margin:0 auto;padding:clamp(56px,8vw,104px) clamp(20px,5vw,56px)">
		<div data-reveal style="display:flex;align-items:flex-end;gap:clamp(14px,2vw,26px);margin-bottom:clamp(24px,3vw,40px)">
			<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(28px,3.7vw,50px);letter-spacing:-.02em;color:#101319;margin:0;line-height:1.02"><?php esc_html_e( 'The models', 'exovia' ); ?></h2>
			<span style="flex:1;height:1px;background:#D5D9E0;margin-bottom:12px"></span>
		</div>

		<!-- inline flex so the single row holds even if an old style.css is cached -->
		<div class="ev-scroller" data-autoscroll data-reveal style="display:flex;gap:clamp(18px,2.6vw,30px);overflow-x:auto;scroll-snap-type:x mandatory;padding:4px 2px 18px">
			<?php foreach ( $ev_reviews as $r ) : ?>
				<a class="ev-zoom" href="<?php echo esc_url( $r['url'] ); ?>" style="flex:0 0 clamp(208px,62vw,248px);scroll-snap-align:start;display:flex;flex-direction:column;text-decoration:none">
					<div style="position:relative;aspect-ratio:1/1;background:#fff;border-radius:var(--radius-lg);overflow:hidden">
						<?php exovia_image_slot( array( 'id' => $r['thumb'], 'size' => 'exovia-prod', 'variant' => 'cream', 'alt' => $r['name'], 'class' => 'ev-prod-img' ) ); ?>
					</div>
					<div style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(18px,2vw,21px);color:#101319;line-height:1.2;text-align:center;margin-top:16px"><?php echo esc_html( $r['name'] ); ?></div>
					<div style="font-family:'Hanken Grotesk',sans-serif;font-size:15px;color:#6B7280;text-align:center;margin-top:6px"><?php echo esc_html( $r['price'] ); ?></div>
				</a>
			<?php endforeach; ?>
		</div>

		<div data-reveal style="display:flex;justify-content:center;margin-top:clamp(28px,3.5vw,42px)">
			<a class="ev-btn-sec" href="<?php echo esc_url( exovia_catalog_url() ); ?>" style="display:inline-flex;align-items:center;justify-content:center;background:#fff;color:#101319;font-weight:600;font-size:16px;line-height:1;padding:15px 34px;border:1px solid #D5D9E0;border-radius:999px;text-decoration:none"><?php esc_html_e( 'See all models', 'exovia' ); ?></a>
		</div>
	</div>
</section>

<!-- ===================== INTRO BAND (the future is already here) ===================== -->
<?php $ev_intro = exovia_home_intro(); $ev_intro_img = exovia_hero_image_id(); ?>
<section style="background:#F5F7FA;border-top:1px solid #EEF0F4;border-bottom:1px solid #EEF0F4">
	<div style="max-width:1180px;margin:0 auto;padding:clamp(48px,7vw,96px) clamp(20px,5vw,56px);display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:clamp(28px,4vw,56px);align-items:center">
		<div data-reveal>
			<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(28px,3.7vw,46px);letter-spacing:-.02em;color:#101319;margin:0;line-height:1.06;text-wrap:balance"><?php echo esc_html( $ev_intro['title'] ); ?></h2>
			<?php foreach ( $ev_intro['paras'] as $ev_i => $ev_p ) : ?>
				<p style="font-family:'Hanken Grotesk',sans-serif;font-size:clamp(16px,1.55vw,18px);line-height:1.65;color:#454B57;margin:<?php echo 0 === $ev_i ? '22px' : '14px'; ?> 0 0;max-width:56ch"><?php echo esc_html( $ev_p ); ?></p>
			<?php endforeach; ?>
		</div>
		<div class="ev-zoom" data-reveal style="position:relative;aspect-ratio:4/3;border-radius:var(--radius-lg);overflow:hidden;background:#fff;border:1px solid #E5E7EB">
			<?php exovia_image_slot( array( 'id' => $ev_intro_img, 'size' => 'exovia-prod', 'variant' => 'cream', 'alt' => $ev_intro['title'], 'class' => 'ev-slot-contain' ) ); ?>
		</div>
	</div>
</section>

<!-- ===================== COMPARE SIDE BY SIDE ===================== -->
<section style="padding:clamp(56px,8vw,112px) 0">
	<div style="max-width:1180px;margin:0 auto;padding:0 clamp(20px,5vw,56px)">
		<div data-reveal style="display:flex;align-items:flex-end;gap:clamp(14px,2vw,26px);margin-bottom:clamp(24px,3vw,40px)">
			<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(28px,3.7vw,50px);letter-spacing:-.02em;color:#101319;margin:0;line-height:1.02"><?php esc_html_e( 'Compare side by side', 'exovia' ); ?></h2>
			<span style="flex:1;height:1px;background:#D5D9E0;margin-bottom:12px"></span>
		</div>

		<?php
		// Interactive comparison: every model's specs, exposed to the picker JS below.
		$ev_cmp_models = array();
		foreach ( exovia_top_reviews( 100 ) as $ev_m ) {
			$ev_cmp_models[] = array(
				'name'   => $ev_m['name'],
				'label'  => trim( $ev_m['brand'] . ' ' . $ev_m['name'] ),
				'meta'   => trim( $ev_m['brand'] . ( $ev_m['seg'] ? ' · ' . $ev_m['seg'] : '' ) ),
				'rating' => (string) $ev_m['rating'],
				'type'   => $ev_m['type'] ? ucfirst( $ev_m['type'] ) : 'N/A',
				'body'   => $ev_m['body'] ? $ev_m['body'] : 'N/A',
				'weight' => $ev_m['weight'] ? $ev_m['weight'] : 'N/A',
				'price'  => $ev_m['price'] ? $ev_m['price'] : 'N/A',
				'img'    => ( ! empty( $ev_m['thumb'] ) ) ? wp_get_attachment_image_url( $ev_m['thumb'], 'exovia-prod' ) : '',
			);
		}
		?>
		<div data-compare data-reveal style="background:#fff;border:1px solid #E5E7EB;border-radius:var(--radius-lg);overflow:hidden">
			<script type="application/json" data-cmp-models><?php echo wp_json_encode( $ev_cmp_models ); // phpcs:ignore WordPress.Security.EscapeOutput — JSON in a data island ?></script>
			<div style="display:grid;grid-template-columns:minmax(92px,0.9fr) 1fr 1fr;border-bottom:1px solid #E5E7EB">
				<div style="padding:clamp(14px,2vw,20px);background:#F5F7FA;display:flex;align-items:center;font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#9AA3AF"><?php esc_html_e( 'Choose models', 'exovia' ); ?></div>
				<div style="padding:clamp(14px,2vw,20px);border-left:1px solid #E5E7EB"><select data-cmp-a aria-label="<?php esc_attr_e( 'First model to compare', 'exovia' ); ?>" style="width:100%;font-family:'Hanken Grotesk',sans-serif;font-size:15px;font-weight:600;color:#101319;background:#fff;border:1px solid #D5D9E0;border-radius:10px;padding:10px 12px;cursor:pointer"><?php foreach ( $ev_cmp_models as $ev_i => $ev_m ) : ?><option value="<?php echo (int) $ev_i; ?>" <?php selected( 0, $ev_i ); ?>><?php echo esc_html( $ev_m['label'] ); ?></option><?php endforeach; ?></select></div>
				<div style="padding:clamp(14px,2vw,20px);border-left:1px solid #E5E7EB"><select data-cmp-b aria-label="<?php esc_attr_e( 'Second model to compare', 'exovia' ); ?>" style="width:100%;font-family:'Hanken Grotesk',sans-serif;font-size:15px;font-weight:600;color:#101319;background:#fff;border:1px solid #D5D9E0;border-radius:10px;padding:10px 12px;cursor:pointer"><?php foreach ( $ev_cmp_models as $ev_i => $ev_m ) : ?><option value="<?php echo (int) $ev_i; ?>" <?php selected( 1, $ev_i ); ?>><?php echo esc_html( $ev_m['label'] ); ?></option><?php endforeach; ?></select></div>
			</div>
			<div data-cmp-body>
			<div style="display:grid;grid-template-columns:minmax(92px,0.9fr) 1fr 1fr;border-bottom:1px solid #E5E7EB">
				<div style="padding:clamp(16px,2vw,24px);background:#F5F7FA"></div>
				<div style="padding:clamp(16px,2vw,24px);display:flex;flex-direction:column;gap:10px;border-left:1px solid #E5E7EB">
					<div style="position:relative;width:100%;max-width:120px;aspect-ratio:4/3;border-radius:12px;overflow:hidden;background:#fff;border:1px solid #E5E7EB"><?php exovia_image_slot( array( 'id' => $ev_cmp ? $ev_cmp['a']['thumb'] : 0, 'size' => 'exovia-prod', 'variant' => 'cream', 'alt' => $ev_cmp ? $ev_cmp['a']['name'] : 'Hilti EXO-S Back Assist', 'class' => 'ev-prod-img' ) ); ?></div>
					<div><div style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#6B7280"><?php echo esc_html( $ev_cmp ? trim( $ev_cmp['a']['brand'] . ( $ev_cmp['a']['seg'] ? ' · ' . $ev_cmp['a']['seg'] : '' ) ) : 'Hilti · Pro' ); ?></div><div style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(17px,1.9vw,21px);color:#101319;line-height:1.15;margin-top:2px"><?php echo esc_html( $ev_cmp ? $ev_cmp['a']['name'] : 'EXO-S Back Assist' ); ?></div><?php if ( $ev_cmp ? ( '' !== $ev_cmp['a']['rating'] ) : true ) : ?><div style="font-family:'Hanken Grotesk',sans-serif;font-weight:700;font-size:13px;color:var(--accent);margin-top:4px">&#9733; <?php echo esc_html( $ev_cmp ? $ev_cmp['a']['rating'] : '4.5' ); ?></div><?php endif; ?></div>
				</div>
				<div style="padding:clamp(16px,2vw,24px);display:flex;flex-direction:column;gap:10px;border-left:1px solid #E5E7EB">
					<div style="position:relative;width:100%;max-width:120px;aspect-ratio:4/3;border-radius:12px;overflow:hidden;background:#fff;border:1px solid #E5E7EB"><?php exovia_image_slot( array( 'id' => $ev_cmp ? $ev_cmp['b']['thumb'] : 0, 'size' => 'exovia-prod', 'variant' => 'cream', 'alt' => $ev_cmp ? $ev_cmp['b']['name'] : 'Hypershell Pro X Hip Exo', 'class' => 'ev-prod-img' ) ); ?></div>
					<div><div style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#6B7280"><?php echo esc_html( $ev_cmp ? trim( $ev_cmp['b']['brand'] . ( $ev_cmp['b']['seg'] ? ' · ' . $ev_cmp['b']['seg'] : '' ) ) : 'Hypershell · Particulier' ); ?></div><div style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(17px,1.9vw,21px);color:#101319;line-height:1.15;margin-top:2px"><?php echo esc_html( $ev_cmp ? $ev_cmp['b']['name'] : 'Pro X Hip Exo' ); ?></div><?php if ( $ev_cmp ? ( '' !== $ev_cmp['b']['rating'] ) : true ) : ?><div style="font-family:'Hanken Grotesk',sans-serif;font-weight:700;font-size:13px;color:var(--accent);margin-top:4px">&#9733; <?php echo esc_html( $ev_cmp ? $ev_cmp['b']['rating'] : '4.2' ); ?></div><?php endif; ?></div>
				</div>
			</div>
			<?php
			if ( $ev_cmp ) {
				$ev_compare = array();
				$ev_cmp_rows = array(
					'Type'      => array( ucfirst( $ev_cmp['a']['type'] ), ucfirst( $ev_cmp['b']['type'] ) ),
					'Body area' => array( $ev_cmp['a']['body'], $ev_cmp['b']['body'] ),
					'Assist'    => array( $ev_cmp['a']['assist'], $ev_cmp['b']['assist'] ),
					'Weight'    => array( $ev_cmp['a']['weight'], $ev_cmp['b']['weight'] ),
					'Price'     => array( $ev_cmp['a']['price'], $ev_cmp['b']['price'] ),
				);
				foreach ( $ev_cmp_rows as $ev_lbl => $ev_vals ) {
					if ( '' !== trim( (string) $ev_vals[0] ) || '' !== trim( (string) $ev_vals[1] ) ) {
						$ev_compare[] = array( $ev_lbl, '' !== trim( (string) $ev_vals[0] ) ? $ev_vals[0] : 'N/A', '' !== trim( (string) $ev_vals[1] ) ? $ev_vals[1] : 'N/A' );
					}
				}
			} else {
				$ev_compare = array(
					array( 'Type', 'Passive', 'Active (AI)' ),
					array( 'Body area', 'Lower back', 'Hips & legs' ),
					array( 'Assist', 'Up to 25 kg', 'Adaptive boost' ),
					array( 'Weight', '2.1 kg', '1.8 kg' ),
					array( 'Best for', 'Lifting & bending', 'Walking & trails' ),
					array( 'Price', 'On quote', '$999' ),
				);
			}
			foreach ( $ev_compare as $row ) : ?>
				<div style="display:grid;grid-template-columns:minmax(92px,0.9fr) 1fr 1fr;border-bottom:1px solid #EEF0F4">
					<div style="padding:14px clamp(14px,2vw,24px);background:#F5F7FA;font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:12px;letter-spacing:.04em;text-transform:uppercase;color:#6B7280;display:flex;align-items:center"><?php echo esc_html( $row[0] ); ?></div>
					<div style="padding:14px clamp(14px,2vw,24px);border-left:1px solid #EEF0F4;font-family:var(--display),'Saira',sans-serif;font-size:clamp(15px,1.7vw,18px);color:#101319;display:flex;align-items:center"><?php echo esc_html( $row[1] ); ?></div>
					<div style="padding:14px clamp(14px,2vw,24px);border-left:1px solid #EEF0F4;font-family:var(--display),'Saira',sans-serif;font-size:clamp(15px,1.7vw,18px);color:#101319;display:flex;align-items:center"><?php echo esc_html( $row[2] ); ?></div>
				</div>
			<?php endforeach; ?>
			</div><!-- /[data-cmp-body] -->
			<div style="display:flex;justify-content:center;padding:clamp(18px,2.4vw,28px)">
				<a class="ev-btn-sec" href="<?php echo esc_url( exovia_catalog_url() ); ?>" style="display:inline-flex;align-items:center;gap:8px;background:#fff;color:#101319;font-weight:600;font-size:15px;padding:13px 24px;border:1px solid #D5D9E0;border-radius:999px;text-decoration:none"><?php esc_html_e( 'Browse all models', 'exovia' ); ?> <span>&rarr;</span></a>
			</div>
		</div>
	</div>
</section>

<?php if ( $ev_has_posts ) : ?>
<!-- ===================== FROM THE JOURNAL ===================== -->
<section style="background:#F5F7FA;border-top:1px solid #EEF0F4">
	<div style="max-width:1180px;margin:0 auto;padding:clamp(56px,8vw,104px) clamp(20px,5vw,56px)">
		<div data-reveal style="display:flex;align-items:flex-end;gap:clamp(14px,2vw,26px);margin-bottom:clamp(28px,3.5vw,48px)">
			<h2 style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(28px,3.7vw,50px);letter-spacing:-.02em;color:#101319;margin:0;line-height:1.02"><?php esc_html_e( 'From the journal', 'exovia' ); ?></h2>
			<span style="flex:1;height:1px;background:#D5D9E0;margin-bottom:12px"></span>
		</div>

		<div style="display:flex;flex-wrap:wrap;gap:clamp(20px,3vw,44px);align-items:stretch">
			<a class="ev-zoom" href="<?php echo esc_url( $ev_jr_feat['url'] ); ?>" data-reveal style="flex:1.25 1 340px;display:flex;flex-direction:column;text-decoration:none">
				<div style="position:relative;aspect-ratio:16/10;border-radius:var(--radius-lg);overflow:hidden;background:#EEF1F6">
					<?php exovia_image_slot( array( 'id' => $ev_jr_feat['thumb'], 'size' => 'exovia-card', 'variant' => 'cream', 'alt' => $ev_jr_feat['title'] ) ); ?>
				</div>
				<div style="display:flex;align-items:center;gap:10px;font-family:'Hanken Grotesk',sans-serif;font-size:12px;color:#6B7280;margin-top:18px">
					<span style="font-weight:600;color:var(--accent);letter-spacing:.06em;text-transform:uppercase"><?php echo esc_html( $ev_jr_feat['cat'] ); ?></span>
					<span style="width:3px;height:3px;border-radius:50%;background:#CDD2DB"></span><span><?php echo esc_html( $ev_jr_feat['date'] ); ?></span>
				</div>
				<h3 style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(23px,2.6vw,34px);color:#101319;line-height:1.14;margin:10px 0 0;text-wrap:pretty;max-width:18ch"><?php echo esc_html( $ev_jr_feat['title'] ); ?></h3>
				<?php if ( $ev_jr_feat['excerpt'] ) : ?><p style="font-family:'Hanken Grotesk',sans-serif;font-size:16px;line-height:1.6;color:#454B57;margin:12px 0 0;max-width:50ch"><?php echo esc_html( $ev_jr_feat['excerpt'] ); ?></p><?php endif; ?>
			</a>

			<div style="flex:1 1 300px;display:flex;flex-direction:column;justify-content:center">
				<?php foreach ( $ev_jr_rest as $a ) : ?>
					<a class="ev-fade" href="<?php echo esc_url( $a['url'] ); ?>" data-reveal style="display:flex;flex-direction:column;gap:6px;padding:clamp(18px,2vw,22px) 0;border-top:1px solid #E5E7EB;text-decoration:none">
						<div style="display:flex;align-items:center;gap:10px;font-family:'Hanken Grotesk',sans-serif;font-size:11px;color:#6B7280">
							<span style="font-weight:600;color:var(--accent);letter-spacing:.06em;text-transform:uppercase"><?php echo esc_html( $a['cat'] ); ?></span>
							<span style="width:3px;height:3px;border-radius:50%;background:#CDD2DB"></span><span><?php echo esc_html( $a['date'] ); ?></span>
						</div>
						<h3 style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(18px,1.9vw,22px);color:#101319;line-height:1.2;margin:0;text-wrap:pretty"><?php echo esc_html( $a['title'] ); ?></h3>
					</a>
				<?php endforeach; ?>
				<a class="ev-link-accent" href="<?php echo esc_url( exovia_blog_url() ); ?>" style="display:inline-flex;align-items:center;gap:8px;color:var(--accent);font-weight:600;font-size:15px;text-decoration:none;margin-top:22px;padding-top:18px;border-top:1px solid #E5E7EB"><?php esc_html_e( 'All articles', 'exovia' ); ?> <span>&rarr;</span></a>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- ===================== FAQ (clean flat list, like exosquelette.fr) ===================== -->
<section style="background:#fff;border-top:1px solid #EEF0F4">
	<div style="max-width:1180px;margin:0 auto;padding:clamp(46px,6.5vw,84px) clamp(20px,5vw,56px)">
		<h2 data-reveal style="font-family:var(--display),'Saira',sans-serif;font-weight:700;font-size:clamp(24px,3vw,38px);letter-spacing:-.01em;color:#101319;margin:0 0 clamp(18px,2.4vw,30px);line-height:1.06"><?php esc_html_e( 'Frequently asked questions', 'exovia' ); ?></h2>
		<div class="ev-faq-flat" data-reveal>
			<?php foreach ( exovia_home_faq() as $ev_qa ) : ?>
				<details>
					<summary><?php echo esc_html( $ev_qa[0] ); ?></summary>
					<div class="ev-faq-flat-a"><?php echo wp_kses_post( $ev_qa[1] ); ?></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
