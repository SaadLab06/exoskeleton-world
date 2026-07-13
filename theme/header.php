<?php
/**
 * Header: document head, announcement strip, sticky navigation.
 *
 * @package EXOVIA
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'exovia' ); ?></a>

<!-- ===================== ANNOUNCEMENT STRIP ===================== -->
<div style="background:color-mix(in srgb, var(--accent) 9%, #FFFFFF);border-bottom:1px solid color-mix(in srgb, var(--accent) 18%, #FFFFFF)">
	<div style="max-width:1180px;margin:0 auto;padding:9px clamp(20px,5vw,56px);display:flex;align-items:center;justify-content:center;gap:10px;text-align:center">
		<span style="font-family:'Hanken Grotesk',sans-serif;font-weight:700;font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:#fff;background:var(--accent);padding:3px 8px;border-radius:5px"><?php esc_html_e( 'New', 'exovia' ); ?></span>
		<a href="<?php echo esc_url( exovia_blog_url() ); ?>" style="font-family:'Hanken Grotesk',sans-serif;font-size:14px;color:#454B57;text-decoration:none"><?php esc_html_e( "The 2026 exoskeleton buyer's guide is live", 'exovia' ); ?> <span style="color:var(--accent);font-weight:600"><?php esc_html_e( 'Read it →', 'exovia' ); ?></span></a>
	</div>
</div>

<!-- ===================== STICKY NAV ===================== -->
<header style="position:sticky;top:0;z-index:60;background:rgba(255,255,255,.88);backdrop-filter:blur(14px);border-bottom:1px solid #E5E7EB">
	<div style="position:relative;max-width:1180px;margin:0 auto;padding:0 clamp(20px,5vw,56px);height:108px;display:flex;align-items:center;justify-content:space-between;gap:24px">

		<?php exovia_logo(); ?>

		<!-- desktop nav + search -->
		<div class="ev-nav-desktop" style="align-items:center;gap:14px">
			<nav style="display:flex;align-items:center;gap:2px" aria-label="<?php esc_attr_e( 'Primary', 'exovia' ); ?>">
				<div class="ev-nav-item">
					<a class="ev-link-accent" href="<?php echo esc_url( exovia_catalog_url() ); ?>" style="text-decoration:none;color:#454B57;font-weight:500;font-size:15px;padding:8px 11px;border-radius:8px;display:inline-flex;align-items:center;gap:5px" aria-haspopup="true"><?php esc_html_e( 'Exoskeletons', 'exovia' ); ?><svg class="ev-caret" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></a>
					<div class="ev-dropdown">
						<a href="<?php echo esc_url( exovia_segment_url( 'pro' ) ); ?>">Pro</a>
						<a href="<?php echo esc_url( exovia_segment_url( 'particulier' ) ); ?>">Personal</a>
						<a href="<?php echo esc_url( exovia_segment_url( 'sante' ) ); ?>">Medical</a>
						<a href="<?php echo esc_url( exovia_catalog_url() ); ?>"><?php esc_html_e( 'All models', 'exovia' ); ?></a>
					</div>
				</div>
				<a class="ev-link-accent" href="<?php echo esc_url( exovia_blog_url() ); ?>" style="text-decoration:none;color:#454B57;font-weight:500;font-size:15px;padding:8px 11px;border-radius:8px"><?php esc_html_e( 'Blog', 'exovia' ); ?></a>
				<a class="ev-link-accent" href="<?php echo esc_url( exovia_page_url( 'contact' ) ); ?>" style="text-decoration:none;color:#454B57;font-weight:500;font-size:15px;padding:8px 11px;border-radius:8px"><?php esc_html_e( 'Contact', 'exovia' ); ?></a>
			</nav>
			<form class="ev-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search exoskeletons…', 'exovia' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'exovia' ); ?>">
				<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'exovia' ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg></button>
			</form>
		</div>

		<!-- mobile toggle -->
		<button class="ev-nav-burger" data-menu-toggle aria-label="<?php esc_attr_e( 'Menu', 'exovia' ); ?>" aria-expanded="false" aria-controls="ev-mobile-menu" style="flex-direction:column;justify-content:center;gap:5px;width:42px;height:42px;padding:0 10px;background:#fff;border:1px solid #D5D9E0;border-radius:10px;cursor:pointer">
			<span style="display:block;height:2px;background:#101319;border-radius:2px"></span>
			<span style="display:block;height:2px;background:#101319;border-radius:2px"></span>
			<span style="display:block;height:2px;background:#101319;border-radius:2px"></span>
		</button>
	</div>

	<!-- mobile menu panel (toggled by theme.js) -->
	<div id="ev-mobile-menu" class="ev-mobile-menu" data-mobile-menu style="flex-direction:column;background:#F5F7FA;border-top:1px solid #E5E7EB;border-bottom:1px solid #E5E7EB;padding:14px clamp(20px,5vw,56px) 22px;gap:4px;animation:evDrop .18s ease">
		<form class="ev-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:flex;margin:4px 0 10px">
			<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search exoskeletons…', 'exovia' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'exovia' ); ?>" style="width:100%">
			<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'exovia' ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg></button>
		</form>
		<a href="<?php echo esc_url( exovia_segment_url( 'pro' ) ); ?>" style="text-decoration:none;color:#101319;font-weight:600;font-size:17px;padding:12px 6px;border-bottom:1px solid #EEF0F4">Pro</a>
		<a href="<?php echo esc_url( exovia_segment_url( 'particulier' ) ); ?>" style="text-decoration:none;color:#101319;font-weight:600;font-size:17px;padding:12px 6px;border-bottom:1px solid #EEF0F4">Personal</a>
		<a href="<?php echo esc_url( exovia_segment_url( 'sante' ) ); ?>" style="text-decoration:none;color:#101319;font-weight:600;font-size:17px;padding:12px 6px;border-bottom:1px solid #EEF0F4">Medical</a>
		<a href="<?php echo esc_url( exovia_catalog_url() ); ?>" style="text-decoration:none;color:#454B57;font-weight:500;font-size:16px;padding:11px 6px"><?php esc_html_e( 'Catalog', 'exovia' ); ?></a>
		<a href="<?php echo esc_url( exovia_blog_url() ); ?>" style="text-decoration:none;color:#454B57;font-weight:500;font-size:16px;padding:11px 6px"><?php esc_html_e( 'Blog', 'exovia' ); ?></a>
		<a href="<?php echo esc_url( exovia_page_url( 'contact' ) ); ?>" style="text-decoration:none;color:#454B57;font-weight:500;font-size:16px;padding:11px 6px"><?php esc_html_e( 'Contact', 'exovia' ); ?></a>
		<a class="ev-btn" href="<?php echo esc_url( exovia_catalog_url() ); ?>" style="margin-top:10px;text-align:center;background:var(--accent);color:#fff;font-weight:600;font-size:16px;padding:14px;border-radius:var(--radius);text-decoration:none"><?php esc_html_e( 'Browse catalog', 'exovia' ); ?></a>
	</div>
</header>

<main id="main" class="site-content">
