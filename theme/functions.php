<?php
/**
 * EXOVIA theme functions.
 *
 * @package EXOVIA
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EXOVIA_VERSION', '1.5.8' );

/* -------------------------------------------------------------------------
 * Theme setup
 * ---------------------------------------------------------------------- */

function exovia_setup() {
	load_theme_textdomain( 'exovia', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-logo', array( 'height' => 40, 'width' => 160, 'flex-height' => true, 'flex-width' => true ) );

	register_nav_menus( array(
		'primary' => __( 'Primary navigation', 'exovia' ),
		'footer'  => __( 'Footer links', 'exovia' ),
	) );

	// Featured-image crops used across the catalog and journal.
	add_image_size( 'exovia-card', 720, 450, true );   // 16:10 article cards (cropped)
	add_image_size( 'exovia-prod', 600, 600, false );  // product cards — soft scale, whole device kept (object-fit:contain)
	add_image_size( 'exovia-thumb', 160, 160, true );  // ranked-row + nav thumbnails
}
add_action( 'after_setup_theme', 'exovia_setup' );

function exovia_content_width() {
	$GLOBALS['content_width'] = 1180;
}
add_action( 'after_setup_theme', 'exovia_content_width', 0 );

/* -------------------------------------------------------------------------
 * Styles, scripts, fonts
 * ---------------------------------------------------------------------- */

function exovia_assets() {
	// Google Fonts — Saira (industrial/technical display) + Hanken Grotesk (body).
	wp_enqueue_style(
		'exovia-fonts',
		'https://fonts.googleapis.com/css2?family=Saira:wght@500;600;700&family=Hanken+Grotesk:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'exovia', get_stylesheet_uri(), array( 'exovia-fonts' ), EXOVIA_VERSION );

	// Critical CSS, inlined after the stylesheet so it survives aggressive host/CDN
	// caching of style.css and overrides any stale copy (v1.3 palette + new classes).
	wp_add_inline_style( 'exovia', exovia_critical_css() );

	wp_enqueue_script( 'exovia', get_template_directory_uri() . '/assets/js/theme.js', array(), EXOVIA_VERSION, true );

	// Gallery + tab behaviour inlined too: a host CDN may serve a theme.js that
	// predates the product runtime, which leaves every tab panel open at once.
	// Guarded by window.__evProd so it never double-binds with theme.js.
	$exovia_prod_js = <<<'JS'
(function(){
  if(window.__evProd){return;}window.__evProd=true;
  var d=document;
  var main=d.querySelector('[data-gallery-main]');
  if(main){
    var img=main.querySelector('[data-gallery-img]');
    [].slice.call(d.querySelectorAll('[data-gallery-thumb]')).forEach(function(btn){
      btn.addEventListener('click',function(){
        var url=btn.getAttribute('data-gallery-thumb');
        if(url&&img){img.setAttribute('src',url);}
        [].slice.call(d.querySelectorAll('.ev-gallery-thumb')).forEach(function(t){t.classList.remove('is-active');});
        btn.classList.add('is-active');main.classList.remove('is-zoomed');
      });
    });
    main.addEventListener('click',function(e){if(e.target.closest('[data-gallery-thumb]')){return;}main.classList.toggle('is-zoomed');});
  }
  [].slice.call(d.querySelectorAll('[data-tabs]')).forEach(function(group){
    var tabs=[].slice.call(group.querySelectorAll('[data-tab]'));
    var panels=[].slice.call(group.querySelectorAll('[data-tabpanel]'));
    if(!tabs.length){return;}
    function activate(name){
      tabs.forEach(function(t){t.classList.toggle('is-active',t.getAttribute('data-tab')===name);});
      panels.forEach(function(p){p.hidden=(p.getAttribute('data-tabpanel')!==name);});
    }
    tabs.forEach(function(t){t.addEventListener('click',function(){activate(t.getAttribute('data-tab'));});});
    activate(tabs[0].getAttribute('data-tab'));
  });
})();
JS;
	wp_add_inline_script( 'exovia', $exovia_prod_js );

	// Compare switcher fallback. Kept OUTSIDE the __evProd guard above on purpose:
	// a CDN-cached theme.js that predates the compare feature may still set __evProd
	// (for gallery/tabs) yet lack compare. This runs regardless, and theme.js marks
	// box.dataset.evCmpInit so a fresh theme.js suppresses this (no double-bind).
	$exovia_cmp_js = <<<'JS'
(function(){
  'use strict';
  var box=document.querySelector('[data-compare]');
  if(!box||box.dataset.evCmpInit){return;}
  var dataEl=box.querySelector('[data-cmp-models]');
  var selA=box.querySelector('[data-cmp-a]');
  var selB=box.querySelector('[data-cmp-b]');
  var body=box.querySelector('[data-cmp-body]');
  if(!dataEl||!selA||!selB||!body){return;}
  var models;
  try{models=JSON.parse(dataEl.textContent);}catch(e){return;}
  if(!models||!models.length){return;}
  box.dataset.evCmpInit='1';
  var GRID='grid-template-columns:minmax(92px,0.9fr) 1fr 1fr';
  function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];});}
  function card(m){
    return '<div style="padding:clamp(16px,2vw,24px);border-left:1px solid #EEF0F4">'
      +'<div style="position:relative;width:100%;max-width:120px;aspect-ratio:4/3;border-radius:12px;overflow:hidden;background:#fff;border:1px solid #EEF0F4">'
      +(m.img?'<img src="'+esc(m.img)+'" alt="'+esc(m.name)+'" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:contain;padding:10px">':'')
      +'</div>'
      +'<div style="font-family:\'Hanken Grotesk\',sans-serif;font-weight:600;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#6B7280;margin-top:14px">'+esc(m.meta)+'</div>'
      +'<div style="font-family:\'Saira\',sans-serif;font-weight:700;font-size:clamp(18px,2vw,22px);line-height:1.15;color:#101319;margin-top:2px">'+esc(m.name)+'</div>'
      +'<div style="font-family:\'Hanken Grotesk\',sans-serif;font-weight:700;font-size:13px;color:var(--accent);margin-top:4px">★ '+esc(m.rating)+'</div>'
      +'</div>';
  }
  var SPECS=[['Type','type'],['Body area','body'],['Weight','weight'],['Price','price']];
  function cell(v){return '<div style="padding:14px clamp(14px,2vw,24px);border-left:1px solid #EEF0F4;font-family:\'Saira\',sans-serif;font-size:clamp(15px,1.7vw,18px);color:#101319;display:flex;align-items:center">'+esc(v)+'</div>';}
  function render(){
    var a=models[selA.value|0]||models[0];
    var b=models[selB.value|0]||models[0];
    var html='<div style="display:grid;'+GRID+'"><div style="padding:clamp(16px,2vw,24px);background:#F5F7FA"></div>'+card(a)+card(b)+'</div>';
    for(var i=0;i<SPECS.length;i++){
      var lab='<div style="padding:14px clamp(14px,2vw,24px);background:#F5F7FA;font-family:\'Hanken Grotesk\',sans-serif;font-weight:600;font-size:12px;letter-spacing:.04em;text-transform:uppercase;color:#6B7280;display:flex;align-items:center">'+esc(SPECS[i][0])+'</div>';
      html+='<div style="display:grid;'+GRID+';border-top:1px solid #EEF0F4">'+lab+cell(a[SPECS[i][1]])+cell(b[SPECS[i][1]])+'</div>';
    }
    body.innerHTML=html;
  }
  selA.addEventListener('change',render);
  selB.addEventListener('change',render);
  render();
})();
JS;
	wp_add_inline_script( 'exovia', $exovia_cmp_js );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'exovia_assets' );

/* -------------------------------------------------------------------------
 * Contact form — native handler (no plugin). The form posts to core's
 * admin-post.php, we email the site admin, then redirect back with a flag
 * the template reads to show a success / error banner.
 * ---------------------------------------------------------------------- */
function exovia_handle_contact() {
	$back = wp_get_referer();
	if ( ! $back ) {
		$back = home_url( '/' );
	}

	// Route the result flag: the lead popup uses ?lead=, the contact page ?contact=.
	$flag    = ! empty( $_POST['ev_lead'] ) ? 'lead' : 'contact'; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$is_lead = ( 'lead' === $flag );

	// Bad / missing nonce → bounce as error.
	if ( ! isset( $_POST['exovia_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['exovia_contact_nonce'] ) ), 'exovia_contact' ) ) {
		wp_safe_redirect( add_query_arg( $flag, 'error', $back ) );
		exit;
	}

	// Honeypot: real users never fill this hidden field. Pretend success.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( $flag, 'sent', $back ) );
		exit;
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$subject = sanitize_text_field( wp_unslash( $_POST['subject'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	// Message is required on the contact page, optional for a quick popup lead.
	if ( '' === $name || ! is_email( $email ) || ( '' === $message && ! $is_lead ) ) {
		wp_safe_redirect( add_query_arg( $flag, 'error', $back ) );
		exit;
	}

	$subj    = '[' . exovia_brand() . '] ' . ( $subject ? $subject : __( 'Contact form', 'exovia' ) );
	$body    = "Name: {$name}\nEmail: {$email}\nInterest: {$subject}\n\n{$message}";
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );
	wp_mail( get_option( 'admin_email' ), $subj, $body, $headers );

	wp_safe_redirect( add_query_arg( $flag, 'sent', $back ) );
	exit;
}
add_action( 'admin_post_nopriv_exovia_contact', 'exovia_handle_contact' );
add_action( 'admin_post_exovia_contact', 'exovia_handle_contact' );

/**
 * Critical CSS printed inline in <head>. Holds the v1.3 design tokens and the
 * classes the live stylesheet may lack if a cache is serving an older style.css.
 * Inline + later source order guarantees it wins over a stale external file.
 */
function exovia_critical_css() {
	return <<<'CSS'
:root{--accent:#1E3A8A;--paper:#FFFFFF;--surface:#F5F7FA;--ink:#101319;--ink-2:#454B57;--muted:#6B7280;--muted-2:#9AA3AF;--border:#E5E7EB;--border-2:#E2E5EA;--border-3:#D5D9E0;--hair:#EEF0F4;--img-dark:#161A22;--img-cream:#EEF1F6;--radius:12px;--radius-lg:20px;--display:'Saira'}
::selection{background:#1E3A8A;color:#fff}
html,body{margin:0;padding:0}
body{background:#fff;color:#101319;font-family:'Hanken Grotesk',system-ui,sans-serif;-webkit-font-smoothing:antialiased;min-height:100vh;overflow-x:hidden}
.ev-prod-img{position:absolute;inset:0;width:100%;height:100%;object-fit:contain;padding:16px;background:#fff}
.ev-slot-img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.ev-slot-img.ev-slot-contain{object-fit:contain;padding:clamp(18px,2.6vw,40px)}
.ev-nav-desktop{display:flex}.ev-nav-burger{display:none}
.ev-search{display:flex;align-items:center;gap:6px;background:#fff;border:1px solid var(--border-3);border-radius:999px;padding:3px 3px 3px 15px}
.ev-search input{border:none;outline:none;background:transparent;font-family:'Hanken Grotesk',sans-serif;font-size:14px;color:var(--ink);width:150px;padding:8px 0}
.ev-search input::placeholder{color:var(--muted)}
.ev-search button{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border:none;border-radius:999px;background:var(--accent);color:#fff;cursor:pointer;flex:none}
.ev-nav-item{position:relative}
.ev-dropdown{position:absolute;top:calc(100% + 6px);left:0;min-width:210px;background:#fff;border:1px solid var(--border);border-radius:14px;box-shadow:0 18px 44px rgba(16,19,25,.14);padding:8px;display:none;flex-direction:column;gap:2px;z-index:70}
.ev-dropdown::before{content:"";position:absolute;left:0;right:0;top:-10px;height:12px}
.ev-nav-item:hover .ev-dropdown,.ev-nav-item:focus-within .ev-dropdown{display:flex}
.custom-logo{max-height:94px!important;width:auto!important;height:auto;max-width:600px;object-fit:contain}
.ev-footer-logo .custom-logo{max-height:92px!important;max-width:520px;filter:brightness(0) invert(1);opacity:.95}
.ev-dropdown a{padding:10px 12px;border-radius:9px;text-decoration:none;color:var(--ink);font-family:'Hanken Grotesk',sans-serif;font-weight:500;font-size:15px}
.ev-dropdown a:hover{background:var(--surface);color:var(--accent)}
.ev-caret{transition:transform .2s ease}
.ev-nav-item:hover .ev-caret,.ev-nav-item:focus-within .ev-caret{transform:rotate(180deg)}
.ev-scroller{display:flex;gap:clamp(16px,2.4vw,28px);overflow-x:auto;scroll-snap-type:x mandatory;padding:4px 2px 18px}
.ev-scroller::-webkit-scrollbar{height:8px}.ev-scroller::-webkit-scrollbar-thumb{background:var(--border-3);border-radius:99px}.ev-scroller::-webkit-scrollbar-track{background:transparent}
@media (max-width:859px){.ev-search{display:none}.ev-nav-desktop{display:none}.ev-nav-burger{display:inline-flex}}
/* ---- Single product (inlined: external style.css is CDN-stale on the host) ---- */
.ev-prod-hero{display:grid;grid-template-columns:1fr;gap:clamp(24px,3.5vw,44px);align-items:start}
@media (min-width:900px){.ev-prod-hero{grid-template-columns:minmax(0,1.15fr) minmax(280px,.85fr)}}
.ev-gallery-main{position:relative;aspect-ratio:4/3;background:#fff;border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;cursor:zoom-in}
.ev-gallery-main img{position:absolute;inset:0;width:100%;height:100%;object-fit:contain;padding:24px;transition:padding .25s ease}
.ev-gallery-main.is-zoomed{cursor:zoom-out}
.ev-gallery-main.is-zoomed img{padding:0;object-fit:cover}
.ev-gallery-thumbs{display:flex;gap:10px;margin-top:12px;flex-wrap:wrap}
.ev-gallery-thumb{position:relative;width:72px;height:72px;border:1px solid var(--border);border-radius:12px;overflow:hidden;background:#fff;cursor:pointer;padding:0;flex:none}
.ev-gallery-thumb img{position:absolute;inset:0;width:100%;height:100%;object-fit:contain;padding:8px}
.ev-gallery-thumb.is-active{border-color:var(--accent);box-shadow:0 0 0 1px var(--accent)}
.ev-overview{background:#fff;border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden}
.ev-overview .r{display:flex;justify-content:space-between;gap:16px;padding:13px clamp(14px,1.8vw,18px);border-bottom:1px solid var(--hair)}
.ev-overview .r:last-child{border-bottom:none}
.ev-overview .k{font-family:'Hanken Grotesk',sans-serif;font-size:13px;font-weight:600;color:var(--muted)}
.ev-overview .v{font-family:'Saira',sans-serif;font-size:15px;color:var(--ink);text-align:right}
.ev-audience{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:10px}
.ev-audience li{display:flex;align-items:flex-start;gap:10px;font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.5;color:var(--ink-2)}
.ev-audience li svg{flex:none;margin-top:2px;color:var(--accent)}
.ev-proscons{display:grid;grid-template-columns:1fr;gap:clamp(16px,2vw,24px)}
@media (min-width:760px){.ev-proscons{grid-template-columns:1fr 1fr}}
.ev-pc{background:#fff;border:1px solid #E5E7EB;border-radius:var(--radius-lg);padding:clamp(20px,2.4vw,28px)}
.ev-pc h3{font-family:'Saira',sans-serif;font-weight:600;font-size:clamp(18px,2vw,22px);color:#101319;margin:0 0 16px;display:flex;align-items:center;gap:10px}
.ev-pc ul{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:13px}
.ev-pc li{display:flex;align-items:flex-start;gap:11px;font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.5;color:#1F2430}
.ev-pc li svg{flex:none;margin-top:2px}
.ev-pc--pro h3 svg,.ev-pc--pro li svg{color:var(--accent)}
.ev-pc--con h3 svg,.ev-pc--con li svg{color:#B25A45}
.ev-specgrid{display:grid;grid-template-columns:1fr;gap:0;background:#fff;border:1px solid #E5E7EB;border-radius:var(--radius-lg);overflow:hidden}
@media (min-width:640px){.ev-specgrid{grid-template-columns:1fr 1fr}}
.ev-specrow{display:flex;justify-content:space-between;gap:16px;padding:13px clamp(16px,2vw,20px);border-bottom:1px solid #EEF0F4}
.ev-specrow .k{font-family:'Hanken Grotesk',sans-serif;font-size:13px;font-weight:600;color:#6B7280}
.ev-specrow .v{font-family:'Saira',sans-serif;font-size:16px;color:#101319;text-align:right}
.ev-tabstrip{display:flex;flex-wrap:wrap;gap:2px;border-bottom:1px solid var(--border);margin-bottom:clamp(22px,2.6vw,32px)}
.ev-tab{appearance:none;background:none;border:none;border-bottom:2px solid transparent;margin-bottom:-1px;padding:12px clamp(12px,1.6vw,18px);font-family:'Saira',sans-serif;font-weight:600;font-size:clamp(14px,1.5vw,16px);color:var(--muted);cursor:pointer}
.ev-tab:hover{color:var(--ink)}
.ev-tab.is-active{color:var(--accent);border-bottom-color:var(--accent)}
.ev-tabpanel[hidden]{display:none}
.ev-faq{display:flex;flex-direction:column;gap:12px}
.ev-faq details{background:#fff;border:1px solid var(--border);border-radius:14px;overflow:hidden}
.ev-faq summary{list-style:none;cursor:pointer;padding:18px clamp(16px,2vw,22px);font-family:'Saira',sans-serif;font-weight:600;font-size:clamp(15px,1.7vw,17px);color:var(--ink);display:flex;align-items:center;justify-content:space-between;gap:16px}
.ev-faq summary::-webkit-details-marker{display:none}
.ev-faq summary::after{content:'+';font-size:24px;color:var(--accent);font-weight:400;line-height:1;flex:none}
.ev-faq details[open] summary::after{content:'\2212'}
.ev-faq .ev-faq-a{padding:0 clamp(16px,2vw,22px) 18px;font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.65;color:var(--ink-2)}
.ev-faq-flat details{border-top:1px solid var(--border)}
.ev-faq-flat details:last-child{border-bottom:1px solid var(--border)}
.ev-faq-flat summary{list-style:none;cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:24px;padding:clamp(15px,1.7vw,20px) 2px;font-family:'Hanken Grotesk',sans-serif;font-weight:500;font-size:clamp(15px,1.45vw,18px);color:var(--ink)}
.ev-faq-flat summary::-webkit-details-marker{display:none}
.ev-faq-flat summary::after{content:'';width:9px;height:9px;border-right:2px solid var(--muted);border-bottom:2px solid var(--muted);transform:rotate(45deg);transition:transform .2s ease;flex:none;margin-right:8px;margin-top:-3px}
.ev-faq-flat details[open] summary::after{transform:rotate(-135deg);margin-top:2px}
.ev-faq-flat summary:hover{color:var(--accent)}
.ev-faq-flat .ev-faq-flat-a{padding:0 2px clamp(16px,2vw,22px);font-family:'Hanken Grotesk',sans-serif;font-size:15px;line-height:1.7;color:var(--ink-2);max-width:94ch}
.ev-prose{font-family:'Hanken Grotesk',sans-serif;font-size:17px;line-height:1.75;color:#161A22}
.ev-prose>*{margin:0 0 1.1em}
.ev-prose h2{font-family:'Saira',sans-serif;font-weight:600;font-size:clamp(24px,3vw,32px);line-height:1.15;color:#101319;margin:1.6em 0 .5em}
.ev-prose h3{font-family:'Saira',sans-serif;font-weight:600;font-size:clamp(20px,2.2vw,24px);line-height:1.2;color:#101319;margin:1.4em 0 .4em}
.ev-prose h4{font-family:'Hanken Grotesk',sans-serif;font-weight:700;font-size:18px;color:#101319;margin:1.3em 0 .3em}
.ev-prose a{color:var(--accent);text-decoration:underline;text-underline-offset:2px}
.ev-prose ul,.ev-prose ol{padding-left:1.3em}
.ev-prose li{margin:.4em 0}
.ev-prose blockquote{margin:1.4em 0;padding:4px 0 4px 22px;border-left:3px solid var(--accent);font-family:'Saira',sans-serif;font-style:italic;font-size:20px;color:#101319}
CSS;
}

// Preconnect to the font hosts (the design preconnects too).
function exovia_resource_hints( $hints, $relation ) {
	if ( 'preconnect' === $relation ) {
		$hints[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $hints;
}
add_filter( 'wp_resource_hints', 'exovia_resource_hints', 10, 2 );

/* -------------------------------------------------------------------------
 * Optional modules (registered in later phases; guarded so the theme
 * activates cleanly even before they exist).
 * ---------------------------------------------------------------------- */

foreach ( array( 'cpt-meta', 'importer', 'seo', 'security', 'brand-fix' ) as $exovia_module ) {
	$exovia_file = get_template_directory() . '/inc/' . $exovia_module . '.php';
	if ( file_exists( $exovia_file ) ) {
		require $exovia_file;
	}
}
unset( $exovia_module, $exovia_file );

/**
 * Brand logo lockup: an inline SVG mark in the site blue plus the site name.
 * Self-contained so the correct logo ships with the theme (no Customizer banner).
 *
 * @param bool $on_dark True on dark backgrounds (footer) to switch the wordmark to white.
 */
function exovia_logo( $on_dark = false ) {
	$txt  = $on_dark ? '#ffffff' : '#101319';
	$icon = '<svg width="42" height="42" viewBox="0 0 42 42" fill="none" aria-hidden="true" focusable="false" style="flex:none">'
		. '<rect width="42" height="42" rx="12" fill="#1E3A8A"/>'
		. '<path d="M14 30V16M28 30V16" stroke="#fff" stroke-width="2.6" stroke-linecap="round"/>'
		. '<path d="M13 22l8-7 8 7" stroke="#fff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>'
		. '<path d="M13 28l8-7 8 7" stroke="#9DB4E8" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>'
		. '</svg>';
	printf(
		'<a href="%1$s" rel="home" aria-label="%2$s" style="display:inline-flex;align-items:center;gap:11px;text-decoration:none;flex:none">%3$s<span style="font-family:var(--display),\'Saira\',sans-serif;font-weight:700;font-size:clamp(20px,2.2vw,25px);letter-spacing:-.01em;line-height:1;color:%4$s">%5$s</span></a>',
		esc_url( home_url( '/' ) ),
		esc_attr( exovia_brand() ),
		$icon, // phpcs:ignore WordPress.Security.EscapeOutput — static inline SVG
		esc_attr( $txt ),
		esc_html( exovia_brand() )
	);
}

/* -------------------------------------------------------------------------
 * Brand + URL helpers (keep templates clean and links real)
 * ---------------------------------------------------------------------- */

function exovia_brand() {
	$name = get_bloginfo( 'name' );
	return $name ? $name : 'Exoskeleton World';
}

/** Catalog (exoskeleton archive) URL, or home until the CPT exists. */
function exovia_catalog_url() {
	$url = post_type_exists( 'exoskeleton' ) ? get_post_type_archive_link( 'exoskeleton' ) : '';
	return $url ? $url : home_url( '/' );
}

/** Segment term archive URL by slug, or '#' until the taxonomy/term exists. */
function exovia_segment_url( $slug ) {
	if ( taxonomy_exists( 'segment' ) ) {
		$term = get_term_by( 'slug', $slug, 'segment' );
		if ( $term && ! is_wp_error( $term ) ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				return $link;
			}
		}
	}
	return '#';
}

/** Blog index URL (Settings → Reading "posts page"), else home. */
function exovia_blog_url() {
	$page_for_posts = (int) get_option( 'page_for_posts' );
	if ( $page_for_posts ) {
		return get_permalink( $page_for_posts );
	}
	return home_url( '/' );
}

/** Page URL by slug (Contact / Privacy / …), or '#' if not published yet. */
function exovia_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : '#';
}

/* -------------------------------------------------------------------------
 * Image-slot renderer
 *
 * The design uses <image-slot> placeholders. This prints a real <img> when an
 * attachment ID or URL is supplied, otherwise a tasteful neutral placeholder
 * matching the design's panel colour (Phase 3 ships real featured images).
 * ---------------------------------------------------------------------- */

function exovia_image_slot( $args = array() ) {
	$args = wp_parse_args( $args, array(
		'id'      => 0,            // attachment ID
		'url'     => '',           // explicit URL (wins over id)
		'size'    => 'exovia-card',
		'alt'     => '',
		'variant' => 'dark',       // 'dark' or 'cream' placeholder background
		'class'   => '',
	) );

	$src = $args['url'];
	if ( ! $src && $args['id'] ) {
		$src = wp_get_attachment_image_url( (int) $args['id'], $args['size'] );
	}

	if ( $src ) {
		// Emit width/height so browsers reserve space (CLS) and crawlers read the
		// image dimensions. Pull them from the attachment when we have an ID.
		$dim = '';
		if ( $args['id'] ) {
			$meta = wp_get_attachment_image_src( (int) $args['id'], $args['size'] );
			if ( $meta && ! empty( $meta[1] ) && ! empty( $meta[2] ) ) {
				$dim = sprintf( ' width="%d" height="%d"', (int) $meta[1], (int) $meta[2] );
			}
		}
		printf(
			'<img class="ev-slot-img %1$s" src="%2$s"%4$s alt="%3$s" loading="lazy" decoding="async" />',
			esc_attr( $args['class'] ),
			esc_url( $src ),
			esc_attr( $args['alt'] ),
			$dim // phpcs:ignore WordPress.Security.EscapeOutput — built from ints
		);
		return;
	}

	// Neutral placeholder: a minimal image glyph on the design's panel colour.
	$variant = ( 'cream' === $args['variant'] ) ? 'ev-ph--cream' : 'ev-ph--dark';
	printf(
		'<span class="ev-ph %1$s %2$s" aria-hidden="true">%3$s</span>',
		esc_attr( $variant ),
		esc_attr( $args['class'] ),
		exovia_placeholder_svg()
	);
}

function exovia_placeholder_svg() {
	return '<svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>';
}

/* -------------------------------------------------------------------------
 * Homepage data: real content after import, design samples before.
 * Guarantees the homepage matches the export on a fresh install.
 * ---------------------------------------------------------------------- */

/** Fixed site spine — the three audience segments. */
function exovia_segments() {
	return array(
		array( 'key' => 'pro',         'num' => '01', 'label' => 'Pro',         'tag' => 'Workplace & industry', 'benefit' => 'Less fatigue, fewer back and shoulder injuries, more done per shift.', 'explore' => 'Explore Pro',         'hint' => 'A warehouse or construction worker wearing a back-assist exo' ),
		array( 'key' => 'particulier', 'num' => '02', 'label' => 'Personal', 'tag' => 'Everyday & outdoor',    'benefit' => 'More capability with less effort, on the trail, the slope, at home.', 'explore' => 'Explore Personal', 'hint' => 'A hiker or older adult using a personal exo outdoors' ),
		array( 'key' => 'sante',       'num' => '03', 'label' => 'Medical',     'tag' => 'Medical & rehab',       'benefit' => 'Regain movement and autonomy, supported through every step.',          'explore' => 'Explore Medical',       'hint' => 'A person in rehab using a gait-assist exo with a therapist' ),
	);
}

/**
 * Top reviews for the homepage. Returns CPT posts once they exist, else the
 * design's sample rows so the section is never empty.
 *
 * @return array list of normalised review rows.
 */
function exovia_top_reviews( $limit = 5 ) {
	if ( post_type_exists( 'exoskeleton' ) ) {
		// Order by rating when present, but never exclude products that lack it.
		$q = new WP_Query( array(
			'post_type'           => 'exoskeleton',
			'posts_per_page'      => $limit,
			'orderby'             => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		) );
		if ( $q->have_posts() ) {
			$rows = array();
			foreach ( $q->posts as $p ) {
				$rows[] = array(
					'id'     => $p->ID,
					'url'    => get_permalink( $p ),
					'name'   => get_the_title( $p ),
					'brand'  => exovia_brand_name( $p->ID ),
					'seg'    => exovia_primary_segment_label( $p->ID ),
					'price'  => exovia_get_meta( $p->ID, 'price', 'On quote' ),
					'rating' => exovia_get_meta( $p->ID, 'rating', '' ),
					'type'   => exovia_get_meta( $p->ID, 'type', '' ),
					'body'   => exovia_get_meta( $p->ID, 'body_area', '' ),
					'weight' => exovia_get_meta( $p->ID, 'weight', '' ),
					'verdict'=> exovia_get_meta( $p->ID, 'verdict', '' ),
					'thumb'  => get_post_thumbnail_id( $p ),
				);
			}
			return $rows;
		}
	}

	// Fallback: the design's sample data (matches the export exactly).
	return array(
		array( 'id' => 0, 'url' => '#', 'seg' => 'Pro',         'brand' => 'Hilti',       'name' => 'EXO-S Back Assist',   'price' => 'On quote', 'rating' => '4.5', 'type' => 'Passive', 'body' => 'Lower back', 'weight' => '2.1 kg', 'verdict' => "Best for repetitive heavy lifting, near-silent, light, and barely noticeable once it's on. The bar against which we judge every back exo.", 'thumb' => 0 ),
		array( 'id' => 0, 'url' => '#', 'seg' => 'Particulier', 'brand' => 'Hypershell',  'name' => 'Pro X Hip Exo',       'price' => '$999',     'rating' => '4.2', 'type' => 'Active',  'body' => 'Hips & legs', 'weight' => '1.8 kg', 'verdict' => '', 'thumb' => 0 ),
		array( 'id' => 0, 'url' => '#', 'seg' => 'Santé',       'brand' => 'Wandercraft', 'name' => 'Atalante X',          'price' => 'On quote', 'rating' => '4.7', 'type' => 'Active',  'body' => 'Full body', 'weight' => '', 'verdict' => '', 'thumb' => 0 ),
		array( 'id' => 0, 'url' => '#', 'seg' => 'Pro',         'brand' => 'Cyberdyne',   'name' => 'HAL Lumbar',          'price' => '$3,400',   'rating' => '4.1', 'type' => 'Active',  'body' => 'Lower back', 'weight' => '', 'verdict' => '', 'thumb' => 0 ),
		array( 'id' => 0, 'url' => '#', 'seg' => 'Particulier', 'brand' => 'Festool',     'name' => 'ExoActive Shoulder',  'price' => '$3,200',   'rating' => '4.0', 'type' => 'Passive', 'body' => 'Shoulders', 'weight' => '', 'verdict' => '', 'thumb' => 0 ),
	);
}

/** Latest journal posts for the homepage; sample data if the blog is empty. */
function exovia_journal_posts( $limit = 4 ) {
	$q = new WP_Query( array(
		'post_type'           => 'post',
		'posts_per_page'      => $limit,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	if ( $q->have_posts() ) {
		$rows = array();
		foreach ( $q->posts as $p ) {
			$cats = get_the_category( $p->ID );
			$rows[] = array(
				'id'    => $p->ID,
				'url'   => get_permalink( $p ),
				'title' => get_the_title( $p ),
				'cat'   => $cats ? $cats[0]->name : __( 'Journal', 'exovia' ),
				'date'  => get_the_date( 'M j, Y', $p ),
				'excerpt' => exovia_excerpt( $p, 22 ),
				'thumb' => get_post_thumbnail_id( $p ),
			);
		}
		return $rows;
	}

	return array(
		array( 'id' => 0, 'url' => '#', 'cat' => 'Comparison', 'date' => 'Jun 14, 2026', 'title' => 'The 7 best back-assist exoskeletons of 2026, ranked', 'excerpt' => "Six weeks, three worksites, the leading industrial back exos head to head. Here's what we'd actually buy.", 'thumb' => 0 ),
		array( 'id' => 0, 'url' => '#', 'cat' => 'Guides', 'date' => 'May 30, 2026', 'title' => 'Active vs passive exoskeletons, explained', 'excerpt' => '', 'thumb' => 0 ),
		array( 'id' => 0, 'url' => '#', 'cat' => 'Santé',  'date' => 'May 18, 2026', 'title' => 'Funding a rehab exoskeleton in 2026', 'excerpt' => '', 'thumb' => 0 ),
		array( 'id' => 0, 'url' => '#', 'cat' => 'News',   'date' => 'May 4, 2026',  'title' => 'German Bionic unveils a lighter Apogee for 2026', 'excerpt' => '', 'thumb' => 0 ),
	);
}

/**
 * Per-segment intro paragraph (from the intro texts doc), shown under the H1 on
 * each segment archive — like the category intros on exosquelette.fr.
 */
function exovia_segment_intro( $slug ) {
	$intros = array(
		'pro'         => __( 'Want to find the best exoskeleton brands built for industrial use and professional environments? Browse our comparison of equipment designed to reduce physical strain at work and improve operator safety. Whether for load lifting, postural support, or preventing musculoskeletal disorders (MSDs), we\'ve selected the most reliable solutions on the market, assessed on durability, ergonomics, effectiveness, and ease of integration into workstations.', 'exovia' ),
		'particulier' => __( 'Looking for the best exoskeleton brands for leisure and sports use? Our comparison is designed to help you find the ideal equipment. Whether your goal is to boost your physical performance, build endurance, or push your limits during outdoor and sports activities, we\'ve handpicked the most innovative models, evaluated on performance, comfort, battery life, and onboard technology.', 'exovia' ),
		'sante'       => __( 'Looking for the best exoskeleton solutions for healthcare and rehabilitation? Browse our comparison to find the most effective devices for patients and healthcare professionals alike. Whether used for motor rehabilitation, walking assistance, or supporting people with disabilities, we\'ve selected the most trusted models, assessed on therapeutic effectiveness, ergonomics, safety, and technological innovation.', 'exovia' ),
	);
	return isset( $intros[ $slug ] ) ? $intros[ $slug ] : '';
}

/** Catalog (comparison) intro paragraph, shown under the H1 on the catalog archive. */
function exovia_catalog_intro() {
	return __( 'Looking for the best exoskeleton brands that truly match your expectations and needs? Explore our exoskeleton comparison to find the perfect machine for you. Whether you need an exoskeleton for industrial use, military applications, or healthcare, we\'ve selected the top models. Our tests and product reviews cover the best-known brands and models, evaluated against a range of criteria.', 'exovia' );
}

/**
 * Homepage intro band copy ("Exoskeletons: The Future Is Already Here").
 * Sits between the models gallery and the comparison widget.
 */
function exovia_home_intro() {
	return array(
		'title' => __( 'Exoskeletons: the future is already here', 'exovia' ),
		'paras' => array(
			__( 'With the rise of exoskeletons, daily life for thousands of users around the world is undergoing unprecedented progress.', 'exovia' ),
			__( 'Exoskeletons make it easier for people with reduced mobility to get around, ease the physical strain on industrial workers, and significantly improve people\'s everyday quality of life.', 'exovia' ),
			__( 'Whether the goal is to improve your mobility or boost your physical capabilities, exoskeletons are transforming both the medical field and the industrial world.', 'exovia' ),
		),
	);
}

/**
 * Homepage FAQ (from faq.docx). Full-width simple accordion, like exosquelette.fr.
 * Each entry is array( question, answer_html ). Answers may carry light HTML.
 *
 * @return array
 */
function exovia_home_faq() {
	return array(
		array(
			__( 'What is an exoskeleton and how does it work?', 'exovia' ),
			__( 'The exoskeleton represents a major breakthrough across the military, medical, and professional worlds. First developed in 1965 for exclusively military use, an exoskeleton is, by definition, a wearable robotic technology. Designed to act mechanically on the body, it operates using an electrical cable that triggers actuators, which in turn generate movement by functioning like muscles.', 'exovia' ),
		),
		array(
			__( 'What is an exoskeleton used for? What are its applications?', 'exovia' ),
			__( 'A genuine technological breakthrough, the exoskeleton serves a wide range of purposes. It enhances human physical performance, strength and endurance, while also assisting with load-bearing and physically demanding movements. Depending on the model and the context of use, an exoskeleton can boost productivity, improve mobility, support rehabilitation, and much more. Exoskeletons are widely used across both healthcare and industry.', 'exovia' ),
		),
		array(
			__( 'What\'s the difference between a passive and an active exoskeleton?', 'exovia' ),
			__( 'The difference comes down to how they operate. An active exoskeleton runs on force-generating components (electric motors) and motor torque, relying on electric motors, hydraulic components, or pneumatic systems to give the user extra force. A passive exoskeleton, by contrast, relies on mechanisms such as levers, springs, or counterweights, without using any electric motor.', 'exovia' ),
		),
		array(
			__( 'Can an exoskeleton relieve back or knee pain?', 'exovia' ),
			__( 'Yes. Knee exoskeletons can improve quality of life for people living with knee osteoarthritis (gonarthrosis) by reducing the load placed on the knees and easing pressure on damaged areas, helping many patients stay active with less effort and less pain. Back exoskeletons help cut down on muscular and lower-back fatigue, lowering the risk of lower back pain and sciatica in the workplace, and provide mechanical support that takes pressure off the spine and back muscles.', 'exovia' ),
		),
		array(
			__( 'Are exoskeletons suitable for older adults?', 'exovia' ),
			__( 'Exoskeletons aren\'t reserved solely for industrial workers or people with disabilities. Older adults frequently deal with age-related muscle weakness, and exoskeletons can help support their movements and maintain mobility. One of the biggest health risks for seniors is falling: some structures are worn on the hips and legs, making it easier to walk and move around while significantly reducing the risk of falls.', 'exovia' ),
		),
		array(
			__( 'Can an exoskeleton improve athletic performance?', 'exovia' ),
			__( 'Yes. Take the Dnsys X1, for example: it stands out thanks to its light weight and compact design, and it is a smart device with two usage modes. Built for athletes and hikers, it boosts physical performance while reducing muscle fatigue. Users can choose from several settings, reach speeds of up to 27 km/h, and benefit from up to four hours of battery life, ideal for long hikes or treks. It is versatile too: walking, skiing, climbing, and even scrambling.', 'exovia' ),
		),
		array(
			__( 'Which exoskeletons are designed for people with disabilities?', 'exovia' ),
			__( 'Exoskeletons for people with disabilities are attracting growing interest, in 2023, a &euro;10 million budget was allocated to France\'s Regional Health Agencies to roll out 200 exoskeletons across the country. Two models in particular have proven effective: <strong>Wandercraft\'s Atalante X</strong>, a French-made device fitted with 12 motors and robotic joints that recreates a natural human gait, and <strong>Cyberdyne\'s HAL</strong> range (Hybrid Assistive Limb), which detects the bioelectric signals the brain sends to the muscles to power its motors and is FDA-approved for use in rehabilitation centres.', 'exovia' ),
		),
		array(
			__( 'Are exoskeletons used in healthcare?', 'exovia' ),
			__( 'Yes, particularly in the rehabilitation of patients with mobility issues, including those who haven\'t seen positive results from rehabilitation alone. They\'re also used by carers: medical exoskeletons help reduce muscle fatigue and prevent musculoskeletal disorders among staff who must handle patients or perform repetitive physical tasks, such as transferring patients from bed to wheelchair.', 'exovia' ),
		),
		array(
			__( 'In which industries are exoskeletons used?', 'exovia' ),
			__( 'Exoskeletons are typically used in healthcare and industrial settings, with particularly strong adoption in construction and logistics, sectors where workers regularly handle heavy loads and repetitive physical tasks. Other industries include warehousing, agriculture, and transport, as well as recreational activities like hiking, trekking, and skiing.', 'exovia' ),
		),
		array(
			__( 'What are the benefits of using an exoskeleton at work?', 'exovia' ),
			__( 'The main benefit is making physically demanding tasks easier to perform, with less fatigue and effort involved. The result is increased productivity for businesses and a reduced physical burden for employees who would otherwise face strain from repetitive movements throughout the day.', 'exovia' ),
		),
		array(
			__( 'What\'s the difference between a medical and an industrial exoskeleton?', 'exovia' ),
			__( 'A medical exoskeleton helps restore mobility for people facing motor difficulties, whether due to neurological conditions or paraplegia following an accident, and enhances daily rehabilitation sessions for better outcomes. An industrial exoskeleton reduces repetitive physical strain and relieves pressure on the back and joints of employees who handle heavy loads, such as workers in logistics, warehouse handling, and construction.', 'exovia' ),
		),
	);
}

/* -------------------------------------------------------------------------
 * Small content helpers
 * ---------------------------------------------------------------------- */

/** Read EXOVIA product meta with a default. */
function exovia_get_meta( $post_id, $key, $default = '' ) {
	$val = get_post_meta( $post_id, '_exovia_' . $key, true );
	return ( '' === $val || null === $val ) ? $default : $val;
}

/** First assigned `segment` term name for a product. */
function exovia_primary_segment_label( $post_id ) {
	$terms = get_the_terms( $post_id, 'segment' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/** Trimmed excerpt by word count, HTML-safe. */
function exovia_excerpt( $post, $words = 24 ) {
	$text = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_strip_all_tags( get_post_field( 'post_content', $post ) );
	return wp_trim_words( $text, $words, '…' );
}

/** First assigned `brand` term name for a product. */
function exovia_brand_name( $post_id ) {
	$terms = get_the_terms( $post_id, 'brand' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
}

/**
 * Standard page hero band (eyebrow + heading + intro). Reused by the catalog,
 * segment, page and journal templates.
 *
 * @param string $eyebrow   Small uppercase label.
 * @param string $title     Heading (limited HTML allowed).
 * @param string $intro     Optional lead paragraph (plain text).
 * @param string $extra     Optional extra HTML rendered under the intro.
 */
function exovia_page_hero( $eyebrow, $title, $intro = '', $extra = '' ) {
	?>
	<section style="border-bottom:1px solid #E5E7EB;background:#FFFFFF">
		<div style="max-width:1180px;margin:0 auto;padding:clamp(48px,7vw,96px) clamp(20px,5vw,56px) clamp(32px,4vw,52px)">
			<?php if ( $eyebrow ) : ?><div style="font-family:'Hanken Grotesk',sans-serif;font-weight:600;font-size:13px;letter-spacing:.12em;text-transform:uppercase;color:var(--accent);margin-bottom:12px"><?php echo esc_html( $eyebrow ); ?></div><?php endif; ?>
			<h1 style="font-family:var(--display),'Saira',sans-serif;font-weight:600;font-size:clamp(34px,4.6vw,60px);line-height:1.04;letter-spacing:-.02em;color:#101319;margin:0;max-width:20ch"><?php echo wp_kses_post( $title ); ?></h1>
			<?php if ( $intro ) : ?><p style="font-family:'Hanken Grotesk',sans-serif;font-size:clamp(16px,1.6vw,18px);line-height:1.6;color:#454B57;margin:16px 0 0;max-width:none"><?php echo esc_html( $intro ); ?></p><?php endif; ?>
			<?php echo $extra; // phpcs:ignore WordPress.Security.EscapeOutput — caller supplies safe markup ?>
		</div>
	</section>
	<?php
}

/** Build the spec table for a product: structured fields + freeform lines. */
function exovia_spec_rows( $post_id ) {
	$rows = array();
	$map  = array(
		'type'      => __( 'Type', 'exovia' ),
		'body_area' => __( 'Body area', 'exovia' ),
		'weight'    => __( 'Weight', 'exovia' ),
		'assist'    => __( 'Assistance', 'exovia' ),
	);
	foreach ( $map as $key => $label ) {
		$val = exovia_get_meta( $post_id, $key );
		if ( '' !== $val ) {
			if ( 'type' === $key ) {
				$val = ucfirst( $val );
			}
			$rows[] = array( $label, $val );
		}
	}
	$raw = exovia_get_meta( $post_id, 'specs' );
	if ( $raw ) {
		foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}
			$parts = array_map( 'trim', explode( ':', $line, 2 ) );
			$rows[] = ( count( $parts ) === 2 ) ? array( $parts[0], $parts[1] ) : array( '', $parts[0] );
		}
	}
	return $rows;
}

/** Related products: same segment as $post_id, newest first. */
function exovia_related_products( $post_id, $count = 3 ) {
	$args = array(
		'post_type'           => 'exoskeleton',
		'posts_per_page'      => $count,
		'post__not_in'        => array( $post_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	$terms = wp_get_post_terms( $post_id, 'segment', array( 'fields' => 'ids' ) );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'segment', 'field' => 'term_id', 'terms' => $terms ) );
	}
	return new WP_Query( $args );
}

/** Parse a newline-separated meta field (pros, cons) into a clean list. */
function exovia_meta_lines( $post_id, $key ) {
	$raw = exovia_get_meta( $post_id, $key );
	if ( ! $raw ) {
		return array();
	}
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$line = trim( ltrim( trim( $line ), "-*\xe2\x80\xa2 \t" ) );
		if ( '' !== $line ) {
			$out[] = $line;
		}
	}
	return $out;
}

/** Parse the FAQ meta ("Question | Answer" per line) into [ [q, a], … ]. */
function exovia_faq_pairs( $post_id ) {
	$raw = exovia_get_meta( $post_id, 'faq' );
	if ( ! $raw ) {
		return array();
	}
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( '' !== $parts[0] && isset( $parts[1] ) && '' !== $parts[1] ) {
			$out[] = array( $parts[0], $parts[1] );
		}
	}
	return $out;
}

/** Inline stroke icon (lucide-style, currentColor). No build step, so inlined. */
function exovia_icon( $name, $size = 20 ) {
	$paths = array(
		'active'  => '<path d="M13 2 4 14h7l-1 8 10-12h-7z"/>',
		'passive' => '<path d="M12 22s7-3.5 7-9V6l-7-3-7 3v7c0 5.5 7 9 7 9z"/>',
		'body'    => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3.4"/>',
		'weight'  => '<path d="M12 4a8 8 0 0 0-8 8h16a8 8 0 0 0-8-8z"/><path d="M12 12l4-3.5"/>',
		'assist'  => '<path d="M3 12h4l2.5 7 5-14 2.5 7H21"/>',
		'price'   => '<path d="M3 12V4h8l10 10-8 8L3 12z"/><circle cx="7.5" cy="7.5" r="1.4"/>',
		'check'   => '<path d="M20 6 9 17l-5-5"/>',
		'minus'   => '<path d="M5 12h14"/>',
		'arrow'   => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
	);
	$d = $paths[ $name ] ?? '';
	return sprintf(
		'<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%2$s</svg>',
		(int) $size,
		$d
	);
}

/**
 * Headline spec tiles for the "at a glance" band: only the fields that are set,
 * each with an icon + label + value.
 *
 * @return array list of array( icon, label, value ).
 */
function exovia_glance_tiles( $post_id ) {
	$tiles = array();
	$type  = exovia_get_meta( $post_id, 'type' );
	if ( $type ) {
		$tiles[] = array( ( 'active' === $type ? 'active' : 'passive' ), __( 'Type', 'exovia' ), ucfirst( $type ) );
	}
	$body = exovia_get_meta( $post_id, 'body_area' );
	if ( $body ) {
		$tiles[] = array( 'body', __( 'Body area', 'exovia' ), $body );
	}
	$weight = exovia_get_meta( $post_id, 'weight' );
	if ( $weight ) {
		$tiles[] = array( 'weight', __( 'Weight', 'exovia' ), $weight );
	}
	$assist = exovia_get_meta( $post_id, 'assist' );
	if ( $assist ) {
		$tiles[] = array( 'assist', __( 'Assistance', 'exovia' ), $assist );
	}
	$price = exovia_get_meta( $post_id, 'price' );
	if ( $price ) {
		$tiles[] = array( 'price', __( 'Price', 'exovia' ), $price );
	}
	return $tiles;
}

/**
 * Pick two real products for the homepage comparison: a Pro model vs a
 * Particulier model (preferring ones with an image), falling back to any two.
 * Returns array( 'a' => {...}, 'b' => {...} ), or null if fewer than 2 exist.
 */
function exovia_compare_pair() {
	if ( ! post_type_exists( 'exoskeleton' ) ) {
		return null;
	}
	$pick = function ( $args ) {
		$q = new WP_Query( array_merge( array(
			'post_type'      => 'exoskeleton',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => '_thumbnail_id', // prefer products that have an image
		), $args ) );
		return $q->posts ? (int) $q->posts[0] : 0;
	};
	$a = $pick( array( 'tax_query' => array( array( 'taxonomy' => 'segment', 'field' => 'slug', 'terms' => 'pro' ) ) ) );
	$b = $pick( array( 'tax_query' => array( array( 'taxonomy' => 'segment', 'field' => 'slug', 'terms' => 'particulier' ) ), 'post__not_in' => array_filter( array( $a ) ) ) );
	if ( ! $a ) { $a = $pick( array() ); }
	if ( ! $b ) { $b = $pick( array( 'post__not_in' => array_filter( array( $a ) ) ) ); }
	if ( ! $a || ! $b || $a === $b ) {
		return null;
	}
	$row = function ( $id ) {
		return array(
			'id'     => $id,
			'name'   => get_the_title( $id ),
			'brand'  => exovia_brand_name( $id ),
			'seg'    => exovia_primary_segment_label( $id ),
			'rating' => exovia_get_meta( $id, 'rating' ),
			'thumb'  => get_post_thumbnail_id( $id ),
			'type'   => exovia_get_meta( $id, 'type' ),
			'body'   => exovia_get_meta( $id, 'body_area' ),
			'assist' => exovia_get_meta( $id, 'assist' ),
			'weight' => exovia_get_meta( $id, 'weight' ),
			'price'  => exovia_get_meta( $id, 'price', __( 'On quote', 'exovia' ) ),
		);
	};
	return array( 'a' => $row( $a ), 'b' => $row( $b ) );
}

/** Featured-image ID of any product (for the homepage hero), or 0. */
function exovia_hero_image_id() {
	if ( ! post_type_exists( 'exoskeleton' ) ) {
		return 0;
	}
	$q = new WP_Query( array(
		'post_type'      => 'exoskeleton',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_key'       => '_thumbnail_id',
		'no_found_rows'  => true,
	) );
	return $q->posts ? (int) get_post_thumbnail_id( $q->posts[0] ) : 0;
}

/** Featured-image ID of a product in a given segment (for segment cards), or 0. */
function exovia_segment_image_id( $slug ) {
	if ( ! taxonomy_exists( 'segment' ) ) {
		return 0;
	}
	$q = new WP_Query( array(
		'post_type'      => 'exoskeleton',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_key'       => '_thumbnail_id',
		'no_found_rows'  => true,
		'tax_query'      => array( array( 'taxonomy' => 'segment', 'field' => 'slug', 'terms' => $slug ) ),
	) );
	return $q->posts ? (int) get_post_thumbnail_id( $q->posts[0] ) : 0;
}
