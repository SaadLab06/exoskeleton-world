/*
 * EXOVIA theme runtime — the only behaviour the live site needs.
 * 1. Mobile menu toggle
 * 2. Scroll-reveal (staggered, IntersectionObserver), ported from the design.
 */
(function () {
  'use strict';
  var d = document, root = d.documentElement;

  /* ---- Mobile menu ---- */
  var burger = d.querySelector('[data-menu-toggle]');
  var menu = d.querySelector('[data-mobile-menu]');
  if (burger && menu) {
    burger.addEventListener('click', function () {
      var open = menu.classList.toggle('is-open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    // Close after tapping a link.
    menu.addEventListener('click', function (e) {
      if (e.target.closest('a')) {
        menu.classList.remove('is-open');
        burger.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* ---- Scroll reveal ---- */
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var els = [].slice.call(d.querySelectorAll('[data-reveal]'));
  if (reduce || !('IntersectionObserver' in window) || !els.length) return;

  // Only now do we let CSS hide the elements — without JS they stay visible.
  root.classList.add('ev-reveal-ready');

  // Stagger siblings within the same parent (cap at 6 steps), like the export.
  var groups = new Map();
  els.forEach(function (el) {
    var p = el.parentElement;
    var n = groups.get(p) || 0;
    el.style.transitionDelay = (Math.min(n, 6) * 0.07) + 's';
    groups.set(p, n + 1);
  });

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (en) {
      if (en.isIntersecting) {
        en.target.classList.add('ev-shown');
        io.unobserve(en.target);
      }
    });
  }, { rootMargin: '0px 0px -10% 0px', threshold: 0.01 });

  els.forEach(function (el) { io.observe(el); });
})();

/*
 * EXOVIA product-sheet runtime (separate IIFE — the reveal block above can
 * early-return, so anything that must always run lives here).
 *  3. Image gallery: thumbnail swap + click-to-zoom
 *  4. Tabbed widget (Description / Technical sheet / User reviews)
 */
(function () {
  'use strict';
  if (window.__evProd) { return; }
  window.__evProd = true;
  var d = document;

  /* ---- Gallery ---- */
  var main = d.querySelector('[data-gallery-main]');
  if (main) {
    var img = main.querySelector('[data-gallery-img]');
    [].slice.call(d.querySelectorAll('[data-gallery-thumb]')).forEach(function (btn) {
      btn.addEventListener('click', function () {
        var url = btn.getAttribute('data-gallery-thumb');
        if (url && img) { img.setAttribute('src', url); }
        [].slice.call(d.querySelectorAll('.ev-gallery-thumb')).forEach(function (t) {
          t.classList.remove('is-active');
        });
        btn.classList.add('is-active');
        main.classList.remove('is-zoomed');
      });
    });
    main.addEventListener('click', function (e) {
      if (e.target.closest('[data-gallery-thumb]')) { return; }
      main.classList.toggle('is-zoomed');
    });
  }

  /* ---- Tabs ---- */
  [].slice.call(d.querySelectorAll('[data-tabs]')).forEach(function (group) {
    var tabs = [].slice.call(group.querySelectorAll('[data-tab]'));
    var panels = [].slice.call(group.querySelectorAll('[data-tabpanel]'));
    if (!tabs.length) { return; }
    function activate(name) {
      tabs.forEach(function (t) { t.classList.toggle('is-active', t.getAttribute('data-tab') === name); });
      panels.forEach(function (p) { p.hidden = (p.getAttribute('data-tabpanel') !== name); });
    }
    tabs.forEach(function (t) {
      t.addEventListener('click', function () { activate(t.getAttribute('data-tab')); });
    });
    // Collapse to the first tab now; without JS all panels stay visible.
    activate(tabs[0].getAttribute('data-tab'));
  });
})();

/*
 * EXOVIA homepage runtime
 *  5. Auto-scrolling model carousel (ping-pong, pauses on hover/touch/focus)
 *  6. Interactive "Compare side by side" picker
 */
(function () {
  'use strict';
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduce) { return; }
  [].slice.call(document.querySelectorAll('[data-autoscroll]')).forEach(function (sc) {
    sc.style.scrollSnapType = 'none'; // snap would fight the per-frame scroll
    var dir = 1, paused = false, resumeT;
    function maxX() { return sc.scrollWidth - sc.clientWidth; }
    if (maxX() <= 4) { return; } // nothing to scroll
    function hold(ms) { paused = true; clearTimeout(resumeT); if (ms) { resumeT = setTimeout(function () { paused = false; }, ms); } }
    function go() { clearTimeout(resumeT); paused = false; }
    sc.addEventListener('mouseenter', function () { hold(); });
    sc.addEventListener('mouseleave', go);
    sc.addEventListener('focusin', function () { hold(); });
    sc.addEventListener('focusout', go);
    sc.addEventListener('pointerdown', function () { hold(); });
    sc.addEventListener('touchstart', function () { hold(2000); }, { passive: true });
    window.addEventListener('pointerup', function () { hold(1400); });
    (function loop() {
      if (!paused) {
        var m = maxX();
        sc.scrollLeft += dir * 0.5;
        if (sc.scrollLeft >= m) { sc.scrollLeft = m; dir = -1; }
        else if (sc.scrollLeft <= 0) { sc.scrollLeft = 0; dir = 1; }
      }
      requestAnimationFrame(loop);
    })();
  });
})();

(function () {
  'use strict';
  var box = document.querySelector('[data-compare]');
  if (!box || box.dataset.evCmpInit) { return; }
  box.dataset.evCmpInit = '1';
  var dataEl = box.querySelector('[data-cmp-models]');
  var selA = box.querySelector('[data-cmp-a]');
  var selB = box.querySelector('[data-cmp-b]');
  var body = box.querySelector('[data-cmp-body]');
  if (!dataEl || !selA || !selB || !body) { return; }
  var models;
  try { models = JSON.parse(dataEl.textContent); } catch (e) { return; }
  if (!models || !models.length) { return; }

  function esc(s) { var d = document.createElement('div'); d.textContent = (s == null ? '' : String(s)); return d.innerHTML; }
  var GRID = 'display:grid;grid-template-columns:minmax(92px,0.9fr) 1fr 1fr';
  var SPECS = [['Type', 'type'], ['Body area', 'body'], ['Weight', 'weight'], ['Price', 'price']];

  function card(m) {
    if (!m) { return '<div style="padding:clamp(16px,2vw,24px);border-left:1px solid #E5E7EB"></div>'; }
    var img = m.img ? '<img src="' + esc(m.img) + '" alt="' + esc(m.name) + '" style="position:absolute;inset:0;width:100%;height:100%;object-fit:contain;padding:10px">' : '';
    var rating = m.rating ? '<div style="font-family:\'Hanken Grotesk\',sans-serif;font-weight:700;font-size:13px;color:var(--accent);margin-top:4px">★ ' + esc(m.rating) + '</div>' : '';
    return '<div style="padding:clamp(16px,2vw,24px);display:flex;flex-direction:column;gap:10px;border-left:1px solid #E5E7EB">' +
      '<div style="position:relative;width:100%;max-width:120px;aspect-ratio:4/3;border-radius:12px;overflow:hidden;background:#fff;border:1px solid #E5E7EB">' + img + '</div>' +
      '<div><div style="font-family:\'Hanken Grotesk\',sans-serif;font-weight:600;font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:#6B7280">' + esc(m.meta) + '</div>' +
      '<div style="font-family:var(--display),\'Saira\',sans-serif;font-weight:600;font-size:clamp(17px,1.9vw,21px);color:#101319;line-height:1.15;margin-top:2px">' + esc(m.name) + '</div>' + rating + '</div></div>';
  }
  function rowCell(v) {
    return '<div style="padding:14px clamp(14px,2vw,24px);border-left:1px solid #EEF0F4;font-family:var(--display),\'Saira\',sans-serif;font-size:clamp(15px,1.7vw,18px);color:#101319;display:flex;align-items:center">' + esc(v) + '</div>';
  }
  function render() {
    var a = models[selA.value | 0] || models[0];
    var b = models[selB.value | 0] || models[0];
    var html = '<div style="' + GRID + ';border-bottom:1px solid #E5E7EB"><div style="padding:clamp(16px,2vw,24px);background:#F5F7FA"></div>' + card(a) + card(b) + '</div>';
    html += SPECS.map(function (s) {
      return '<div style="' + GRID + ';border-bottom:1px solid #EEF0F4">' +
        '<div style="padding:14px clamp(14px,2vw,24px);background:#F5F7FA;font-family:\'Hanken Grotesk\',sans-serif;font-weight:600;font-size:12px;letter-spacing:.04em;text-transform:uppercase;color:#6B7280;display:flex;align-items:center">' + esc(s[0]) + '</div>' +
        rowCell(a ? a[s[1]] : 'N/A') + rowCell(b ? b[s[1]] : 'N/A') + '</div>';
    }).join('');
    body.innerHTML = html;
  }
  selA.addEventListener('change', render);
  selB.addEventListener('change', render);
  render();
})();
