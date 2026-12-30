/* ==========================================================================
   SERVICE PAGE V2 — service-specific behaviour
   Used only by resources/views/web/services-v2/page.blade.php
   Loaded BEFORE home-v2.js: it tags each page's own (legacy) content with the
   [data-reveal] hooks so the shared Home V2 motion engine animates it.
   ========================================================================== */
(function () {
  'use strict';
  var root = document.getElementById('hv2');
  if (!root || !root.classList.contains('sv2')) return;
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || root).querySelectorAll(sel)); };

  /* == 0 · Backgrounds: reset only the old LIGHT section stripes; mark DARK blocks so their text stays light == */
  var lum = function (c) {
    var m = c && c.match(/rgba?\(([^)]+)\)/); if (!m) return null;
    var p = m[1].split(',').map(parseFloat); if (p.length > 3 && p[3] < 0.5) return null;
    var f = function (v) { v /= 255; return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); };
    return 0.2126 * f(p[0]) + 0.7152 * f(p[1]) + 0.0722 * f(p[2]);
  };
  var bgLum = function (el) {
    var cs = window.getComputedStyle(el), l = lum(cs.backgroundColor);
    if (l === null && cs.backgroundImage && cs.backgroundImage !== 'none') { var g = cs.backgroundImage.match(/rgba?\([^)]+\)/); if (g) l = lum(g[0]); }
    return l;
  };
  /* ALL style reads first, ALL class writes after them: adding a class between two getComputedStyle calls made the browser recalculate
     the styles again before the next read (PageSpeed "forced reflow", 67 ms on phones).
     Rows are classified when they come near the screen (IntersectionObserver), not all at start-up: the first getComputedStyle at
     start-up forced a full style recalculation of the whole page (PageSpeed forced reflow, 126 ms on phones, /transit-media).
     Same result: rows on the first screen are done in the first frame, under the loading curtain. toneRow(b) also runs on demand. */
  var marked = new Set(), toned = new WeakSet();
  var inDark = function (el) { for (; el && el !== root; el = el.parentElement) { if (marked.has(el) || el.classList.contains('sv2-on-dark')) return true; } return false; };
  var toneRead = function (block) {   /* reads only; returns the writes */
    var reset = [], dark = [];
    var markDark = function (el) { marked.add(el); dark.push(el); };
    $$(':scope > section, :scope > .section, :scope > section .section', block).forEach(function (sec) {
      var l = bgLum(sec);
      if (l === null || l > 0.6) reset.push(sec); else if (l < 0.2) markDark(sec);
    });
    $$('div, section, aside, article, a, li', block).forEach(function (el) {
      if (inDark(el)) return;
      var l = bgLum(el); if (l !== null && l < 0.2) markDark(el);
    });
    return function () {
      reset.forEach(function (el) { el.classList.add('sv2-bg-reset'); });
      dark.forEach(function (el) { el.classList.add('sv2-on-dark'); });
    };
  };
  var toneRows = function (list) {
    var writes = [];
    list.forEach(function (b) { if (toned.has(b)) return; toned.add(b); writes.push(toneRead(b)); });
    writes.forEach(function (w) { w(); });
  };
  var toneRow = function (b) { toneRows([b]); };
  (function () {
    var rows = $$('[data-sv2-legacy]');
    if (!('IntersectionObserver' in window)) { toneRows(rows); return; }
    var tio = new IntersectionObserver(function (entries) {
      var near = entries.filter(function (e) { return e.isIntersecting; }).map(function (e) { return e.target; });
      near.forEach(function (b) { tio.unobserve(b); });
      toneRows(near);
    }, { rootMargin: '150% 0px 150% 0px' });
    rows.forEach(function (b) { tio.observe(b); });
    /* rows far below are toned after load, one row per idle callback: tools that read the page without scrolling (Lighthouse's
       accessibility / contrast check) must see the final colours. Without this, dark rows kept dark text (accessibility 97, staging). */
    var idle = window.requestIdleCallback || function (fn) { return setTimeout(fn, 200); };
    var rest = function () {
      var next = null;
      for (var i = 0; i < rows.length; i++) { if (!toned.has(rows[i])) { next = rows[i]; break; } }
      if (!next) return;
      idle(function () { tio.unobserve(next); toneRow(next); rest(); }, { timeout: 1000 });
    };
    if (document.readyState === 'complete') rest(); else window.addEventListener('load', rest, { once: true });
  })();

  /* == Page goes "live": first scroll / wheel / touch / click / key, or 8 s after the fonts (same rule as the third-party tags).
     Work not needed for the first view waits for it, e.g. the client logo marquee on pages in config v2.quiet_marquee
     (#hv2.sv2-quiet-mq: service-v2.css keeps it still, home-v2.js keeps its logos lazy until #hv2 gets .sv2-live). == */
  (function () {
    var live = false;
    var go = function () {
      if (live) return; live = true;
      root.classList.add('sv2-live');
      var ev; try { ev = new CustomEvent('sv2:live'); } catch (e) { ev = document.createEvent('Event'); ev.initEvent('sv2:live', false, false); }
      document.dispatchEvent(ev);
    };
    ['scroll', 'wheel', 'touchstart', 'pointerdown', 'keydown'].forEach(function (t) { window.addEventListener(t, go, { passive: true, once: true }); });
    (document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve()).then(function () { setTimeout(go, 8000); });
  })();

  /* == 1 · Motion tags for the legacy sections ============================ */
  $$('[data-sv2-legacy]').forEach(function (block) {
    /* the old AOS attributes are not used here: the V2 reveal engine takes over */
    $$('[data-aos]', block).forEach(function (el) { el.removeAttribute('data-aos'); el.removeAttribute('data-aos-delay'); });

    $$('.row', block).forEach(function (row) {
      var cols = $$(':scope > [class*="col-"]', row).filter(function (c) { return c.children.length; });
      cols.forEach(function (col, i) {
        var media = col.querySelector(':scope > img, :scope > iframe, :scope > a > img, :scope > .side-image');
        var onlyMedia = media && col.children.length <= 2 && !col.querySelector('h4, p');
        if (onlyMedia) {
          /* image / video columns glide in from their side */
          var left = i === 0 && cols.length > 1;
          col.setAttribute('data-reveal', left ? 'fly-left' : (cols.length > 1 ? 'fly-right' : 'scale'));
          if (cols.length > 1) row.setAttribute('data-fly-group', '');
        } else {
          /* text columns: headings, paragraphs, lists, tables and accordions rise in sequence */
          var d = 0;
          $$(':scope > h2, :scope > h3, :scope > h4, :scope > h5, :scope > p, :scope > ul, :scope > ol, :scope > .table-responsive, :scope > .faq, :scope > iframe, :scope > img, :scope > div:not(.faq)', col).forEach(function (el) {
            if (el.hasAttribute('data-reveal')) return;
            el.setAttribute('data-reveal', (el.tagName === 'IMG' || el.tagName === 'IFRAME') ? 'scale' : 'up');
            el.setAttribute('data-delay', String(Math.min(d++, 5)));
          });
        }
      });
    });

    /* location chips pop in one after another */
    $$('.badge-location', block).forEach(function (b, i) { b.style.setProperty('animation-delay', (i * 60) + 'ms'); b.classList.add('sv2-chip'); });
  });

  /* == 2 · Legacy accordions: mirror the open state on the card (for the V2 styling) ==
        The site's faq.js still does the actual toggling (.collapse.show). */
  var syncCards = function () {
    $$('[data-sv2-legacy] .faq .card').forEach(function (card) {
      var c = card.querySelector('.collapse');
      card.classList.toggle('is-open', !!(c && c.classList.contains('show')));
    });
  };
  root.addEventListener('click', function (e) {
    if (e.target.closest && e.target.closest('[data-sv2-legacy] .faq .faq-title')) setTimeout(syncCards, 0);
  });
  syncCards();
  $$('[data-sv2-legacy] .faq .faq-title').forEach(function (t) {
    t.setAttribute('role', 'button'); t.setAttribute('tabindex', '0');
    t.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); t.click(); } });
  });

  /* == 3 · Page FAQ (V2 accordion, one open at a time) ===================== */
  $$('[data-sv2-faq]').forEach(function (faq) {   /* every FAQ list of the page (a new FAQ row and an old one can coexist) */
    var items = $$('.hv2-faq-item', faq);
    faq.addEventListener('click', function (e) {
      var q = e.target.closest('.hv2-faq-q'); if (!q) return;
      var item = q.closest('.hv2-faq-item'), open = item.classList.contains('is-open');
      items.forEach(function (it) { it.classList.remove('is-open'); it.querySelector('.hv2-faq-q').setAttribute('aria-expanded', 'false'); });
      if (!open) { item.classList.add('is-open'); q.setAttribute('aria-expanded', 'true'); }
    });
    faq.addEventListener('keydown', function (e) {
      var q = e.target.closest('.hv2-faq-q'); if (!q || !/^(ArrowDown|ArrowUp|Home|End)$/.test(e.key)) return;
      e.preventDefault();
      var qs = items.map(function (it) { return it.querySelector('.hv2-faq-q'); }), i = qs.indexOf(q), n = qs.length;
      qs[e.key === 'Home' ? 0 : e.key === 'End' ? n - 1 : (i + (e.key === 'ArrowDown' ? 1 : -1) + n) % n].focus();
    });
  });

  /* == 3b · "See More" strips (publications, uni strips): the site's main.js expands them; here we
        (a) hide the strip when the list already fits (nothing hidden), (b) make sure it disappears once expanded */
  var smSel = '.pub-see-more, .uni-strip-see-more, .ser-see-more';
  var smFits = function (sm) {
    var list = sm.previousElementSibling;
    if (list && list.scrollHeight <= list.clientHeight + 4) { sm.classList.add('sv2-sm-done'); list.classList.add('sv2-sm-open'); }
  };
  /* each strip is measured only when its list comes near the screen, inside the observer callback (layout is clean there):
     reading scrollHeight at start-up forced a layout of the whole page (PageSpeed "forced reflow") */
  var smCheck = function () {
    var strips = $$('[data-sv2-legacy] ' + smSel.split(', ').join(', [data-sv2-legacy] ')).filter(function (sm) { return sm.previousElementSibling; });
    if (!('IntersectionObserver' in window)) { strips.forEach(smFits); return; }
    var near = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        near.unobserve(en.target);
        strips.forEach(function (sm) { if (sm.previousElementSibling === en.target) smFits(sm); });
      });
    }, { rootMargin: '600px 0px' });
    strips.forEach(function (sm) { near.observe(sm.previousElementSibling); });
  };
  root.addEventListener('click', function (e) {
    var btn = e.target.closest && e.target.closest(smSel.split(', ').map(function (s) { return s + ' button'; }).join(', '));
    if (!btn) return;
    var sm = btn.closest(smSel), list = sm && sm.previousElementSibling;
    if (sm) sm.classList.add('sv2-sm-done');
    if (list) list.classList.add('sv2-sm-open');
  });
  if (document.readyState === 'complete') smCheck(); else window.addEventListener('load', smCheck, { once: true });

  /* == 4 · Whitespace decoration ==============================================
        Light sections get themed CSS-3D objects placed into their REAL empty areas
        (measured after fonts/images load), plus an ambient layer. Nothing is stored in the DB:
        the page's service group (data-sv2-group on <main>) picks the motif pair.
        Self-contained: own IntersectionObserver + rAF parallax (home-v2.js collects elements
        only once and its data-parallax would overwrite the 3D transforms). */
  var DECO = {
    /* every service page (themed by its service group); PILOT kept only for reference */
    ALL: true,
    PILOT: ['sport-personalities', 'lamp-post', 'full-stack-web-development'],
    SKIP: [],                       /* section_keys that must never be decorated */
    MIN_W: 992, PAGE_CAP: 10, PER_BLOCK: 2,
    THEMES: {
      'outdoor-advertising': ['billboard', 'prism'],
      'digital-advertising': ['screen', 'pixelcube'],
      'transit-media': ['route', 'wheel'],
      'radio-advertising': ['waves', 'orb'],
      'seo-services': ['bars', 'magnifier'],
      'digital-marketing': ['screen', 'bars'],
      'website-development': ['brackets', 'cube'],
      'influencer-marketing': ['avatars', 'orb'],
      'celebrity-marketing': ['stars', 'spotlight'],
      'public-relations-pr-coverage': ['pages', 'ring'],
      'event-marketing': ['calendar', 'orbs'],
      'sponsorships': ['links', 'ring'],
      'lead-generation': ['funnel', 'orb'],
      'creative-and-cgi-advertising': ['prism', 'cube'],
      'experiential-marketing': ['orb', 'ring'],
      'global-marketing': ['globe', 'arc'],
      '_': ['prism', 'orb']
    }
  };
  var page = root.getAttribute('data-sv2-page') || '', group = root.getAttribute('data-sv2-group') || '';
  var decoOn = DECO.ALL || DECO.PILOT.indexOf(page) > -1 || /[?&]deco=1\b/.test(window.location.search);
  var textOnly = root.classList.contains('sv2-clean');   /* config v2.clean_groups: only the large page-name text, no 3D objects, glows or dots */
  if (decoOn) {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    var motifs = DECO.THEMES[group] || DECO.THEMES._;

    /* -- motif markup (pure CSS 3D; each built from a few nested elements) -- */
    var rep = function (n, f) { var s = ''; for (var i = 0; i < n; i++) s += f(i); return s; };
    var face = function (c) { return '<i class="' + c + '"></i>'; };
    var MOTIF = {
      prism: function () { return '<div class="sv2-m sv2-m--prism"><div class="sv2-m-spin">' + rep(4, function (i) { return face('f f' + i); }) + '</div><span class="sv2-m-shadow"></span></div>'; },
      cube: function () { return '<div class="sv2-m sv2-m--cube"><div class="sv2-m-spin">' + rep(6, function (i) { return face('f f' + i); }) + '</div><span class="sv2-m-shadow"></span></div>'; },
      pixelcube: function () { return '<div class="sv2-m sv2-m--cube sv2-m--pixel"><div class="sv2-m-spin">' + rep(6, function (i) { return face('f f' + i); }) + '</div><span class="sv2-m-shadow"></span></div>'; },
      orb: function () { return '<div class="sv2-m sv2-m--orb"><span class="sv2-m-ball"></span><span class="sv2-m-floor"></span></div>'; },
      orbs: function () { return '<div class="sv2-m sv2-m--orbs"><span class="sv2-m-ball b1"></span><span class="sv2-m-ball b2"></span><span class="sv2-m-floor"></span></div>'; },
      ring: function () { return '<div class="sv2-m sv2-m--ring"><div class="sv2-m-tilt"><span class="r r1"></span><span class="r r2"></span><span class="sat"></span></div></div>'; },
      wheel: function () { return '<div class="sv2-m sv2-m--wheel"><div class="sv2-m-tilt"><span class="r r1"></span>' + rep(6, function (i) { return '<span class="spoke" style="--k:' + i + '"></span>'; }) + '<span class="hub"></span></div></div>'; },
      links: function () { return '<div class="sv2-m sv2-m--links"><div class="sv2-m-tilt"><span class="r l1"></span><span class="r l2"></span></div></div>'; },
      billboard: function () { return '<div class="sv2-m sv2-m--billboard"><div class="sv2-m-sway"><span class="board"><b></b><b></b><b></b></span><span class="pole"></span><span class="base"></span></div><span class="sv2-m-shadow"></span></div>'; },
      screen: function () { return '<div class="sv2-m sv2-m--screen"><div class="sv2-m-sway"><span class="scr"><b class="px"></b><b class="bar"></b></span><span class="stand"></span></div><span class="sv2-m-shadow"></span></div>'; },
      bars: function () { return '<div class="sv2-m sv2-m--bars"><div class="sv2-m-iso">' + rep(4, function (i) { return '<span class="bar" style="--k:' + i + '"><i class="ft"></i><i class="tp"></i><i class="sd"></i></span>'; }) + '</div><span class="sv2-m-shadow"></span></div>'; },
      magnifier: function () { return '<div class="sv2-m sv2-m--magnifier"><div class="sv2-m-sway"><span class="lens"></span><span class="handle"></span></div><span class="sv2-m-shadow"></span></div>'; },
      brackets: function () { return '<div class="sv2-m sv2-m--brackets"><div class="sv2-m-sway"><span class="glyph">&lt;/&gt;</span></div><span class="sv2-m-shadow"></span></div>'; },
      avatars: function () { return '<div class="sv2-m sv2-m--avatars"><div class="sv2-m-tilt"><span class="r r1"></span><span class="orbit">' + rep(3, function (i) { return '<span class="av" style="--k:' + i + '"></span>'; }) + '</span></div><span class="hash">#</span></div>'; },
      stars: function () { return '<div class="sv2-m sv2-m--stars">' + rep(3, function (i) { return '<span class="st" style="--k:' + i + '"></span>'; }) + '</div>'; },
      spotlight: function () { return '<div class="sv2-m sv2-m--spotlight"><span class="lamp"></span><span class="beam"></span><span class="pool"></span></div>'; },
      pages: function () { return '<div class="sv2-m sv2-m--pages"><div class="sv2-m-sway">' + rep(3, function (i) { return '<span class="pg" style="--k:' + i + '"><b></b><b></b><b></b></span>'; }) + '</div><span class="sv2-m-shadow"></span></div>'; },
      calendar: function () { return '<div class="sv2-m sv2-m--calendar"><div class="sv2-m-sway"><span class="cal"><b class="top"></b><b class="flip"></b>' + rep(6, function (i) { return '<i style="--k:' + i + '"></i>'; }) + '</span></div><span class="sv2-m-shadow"></span></div>'; },
      funnel: function () { return '<div class="sv2-m sv2-m--funnel"><div class="sv2-m-tilt">' + rep(3, function (i) { return '<span class="fr" style="--k:' + i + '"></span>'; }) + '</div>' + rep(3, function (i) { return '<span class="drop" style="--k:' + i + '"></span>'; }) + '</div>'; },
      route: function () { return '<div class="sv2-m sv2-m--route"><div class="sv2-m-tilt"><svg viewBox="0 0 200 200" aria-hidden="true"><path class="rt" d="M20 160 C 60 40, 140 170, 180 40"/><circle class="pt a" cx="20" cy="160" r="7"/><circle class="pt b" cx="180" cy="40" r="7"/></svg><span class="mover"></span></div></div>'; },
      arc: function () { return '<div class="sv2-m sv2-m--route sv2-m--arc"><div class="sv2-m-tilt"><svg viewBox="0 0 200 200" aria-hidden="true"><path class="rt" d="M20 150 Q 100 -10 180 150"/><circle class="pt a" cx="20" cy="150" r="7"/><circle class="pt b" cx="180" cy="150" r="7"/></svg><span class="mover"></span></div></div>'; },
      globe: function () { return '<div class="sv2-m sv2-m--globe"><span class="core"></span><div class="sv2-m-spin">' + rep(4, function (i) { return '<span class="mer" style="--k:' + i + '"></span>'; }) + '</div><div class="sv2-m-tilt"><span class="r r1"></span><span class="sat"></span></div></div>'; },
      waves: function () { return '<div class="sv2-m sv2-m--waves">' + rep(3, function (i) { return '<span class="wv" style="--k:' + i + '"></span>'; }) + '<span class="sv2-m-ball"></span></div>'; }
    };

    /* deterministic random from the section key, so a section always gets the same look */
    var hash = function (s) { var h = 2166136261; for (var i = 0; i < s.length; i++) { h ^= s.charCodeAt(i); h = Math.imul(h, 16777619); } return h >>> 0; };
    var rng = function (seed) { return function () { seed = (seed + 0x6D2B79F5) | 0; var t = Math.imul(seed ^ (seed >>> 15), 1 | seed); t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t; return ((t ^ (t >>> 14)) >>> 0) / 4294967296; }; };

    var CONTENT_SEL = 'h1, h2, h3, h4, h5, h6, p, ul, ol, table, img, iframe, video, .faq, .card, .btn, a[class*="btn"], .badge, blockquote, form, [class*="col-"] > div';
    var candidates = $$('[data-sv2-legacy]').filter(function (b) {
      var key = (b.id || '').replace(/^sv2-/, '');
      return DECO.SKIP.indexOf(key) === -1;
    });
    /* dark rows are never decorated; a row's tone is read late (toneRow), so the dark check happens when the decorations are built */
    var notDark = function (b) { toneRow(b); return !b.querySelector('.sv2-on-dark'); };
    var blocks = candidates;
    var refreshBlocks = function () { blocks = candidates.filter(notDark); };
    var anchors = [], marks = [], total = 0;

    var rectIn = function (r, br) { return { l: r.left - br.left, t: r.top - br.top, r: r.right - br.left, b: r.bottom - br.top }; };
    var hit = function (a, b) { return a.l < b.r && a.r > b.l && a.t < b.b && a.b > b.t; };

    var buildBlock = function (block, idx) {
      var old = block.querySelector(':scope > .sv2-deco'); if (old) old.remove();
      var br = block.getBoundingClientRect();
      if (br.height < 260) return;
      var W = br.width, H = br.height, wide = window.innerWidth >= DECO.MIN_W;
      var key = (block.id || 'b' + idx), rand = rng(hash(key));
      var layer = document.createElement('div');
      layer.className = 'sv2-deco'; layer.setAttribute('aria-hidden', 'true');

      /* content rectangles (padded) */
      var pad = 24, boxes = [];
      $$(CONTENT_SEL, block).forEach(function (el) {
        if (el.closest('.sv2-deco')) return;
        var r = el.getBoundingClientRect(); if (r.width < 2 || r.height < 2) return;
        var q = rectIn(r, br); boxes.push({ l: q.l - pad, t: q.t - pad, r: q.r + pad, b: q.b + pad });
      });
      if (!boxes.length) return;
      var minL = Math.min.apply(null, boxes.map(function (b) { return b.l + pad; }));
      var maxR = Math.max.apply(null, boxes.map(function (b) { return b.r - pad; }));
      var top = Math.max(32, Math.min.apply(null, boxes.map(function (b) { return b.t + pad; })) - 20);
      var bottom = Math.min(H - 32, Math.max.apply(null, boxes.map(function (b) { return b.b - pad; })) + 20);

      /* ambient: second glow + dotted grid on the emptier side */
      var side = (W - maxR) >= minL ? 'r' : 'l';
      if (!textOnly) layer.innerHTML = '<span class="sv2-amb-glow sv2-amb-glow--' + side + '"></span><span class="sv2-amb-dots sv2-amb-dots--' + side + '"></span>';

      if (!textOnly && wide && total < DECO.PAGE_CAP) {
        /* candidate slots: [x, y, w, h, kind] in block coords */
        var slots = [];
        /* (b) empty spacer columns */
        $$('[class*="col-"]', block).forEach(function (c) {
          var empty = !c.textContent.trim() && !c.querySelector('img, iframe, video, svg, table');
          var r = c.getBoundingClientRect(); if (!empty || r.width < 90) return;
          var q = rectIn(r, br); slots.push([q.l, Math.max(q.t, top), q.r - q.l, Math.max(0, Math.min(q.b, bottom) - Math.max(q.t, top)), 'col']);
        });
        /* (c) free area under a column much shorter than its row */
        $$('.row', block).forEach(function (row) {
          var cols = $$(':scope > [class*="col-"]', row).filter(function (c) { return c.children.length; });
          if (cols.length < 2) return;
          var rr = rectIn(row.getBoundingClientRect(), br);
          cols.forEach(function (c) {
            var kids = Array.prototype.slice.call(c.children).filter(function (k) { return k.getBoundingClientRect().height > 0; });
            if (!kids.length) return;
            var cb = Math.max.apply(null, kids.map(function (k) { return k.getBoundingClientRect().bottom; })) - br.top;
            var cr = rectIn(c.getBoundingClientRect(), br);
            if (rr.b - cb > 220) slots.push([cr.l, cb + 24, cr.r - cr.l, rr.b - cb - 48, 'under']);
          });
        });
        /* (a) side gutters (may bleed 40% off-screen) */
        if (minL > 70) slots.push([-0.4 * 200, top, minL + 0.4 * 200 - 16, bottom - top, 'gutter']);
        if (W - maxR > 70) slots.push([maxR + 16, top, W - maxR - 16 + 0.4 * 200, bottom - top, 'gutter']);
        /* (d) corner bleed zones */
        slots.push([W - 140, 0, 220, Math.min(260, top + 120), 'corner']);
        slots.push([-80, H - 260, 220, 260, 'corner']);

        /* fit a square of the largest size that is free of content and other anchors */
        var placed = [], want = Math.min(DECO.PER_BLOCK, DECO.PAGE_CAP - total);
        var order = { col: 0, under: 1, gutter: 2, corner: 3 };
        slots.sort(function (a, b) { return order[a[4]] - order[b[4]] || (b[2] * b[3]) - (a[2] * a[3]); });
        var sizes = window.innerWidth >= 1200 ? [200, 160, 120] : [150, 120, 100];
        slots.forEach(function (s) {
          if (placed.length >= want) return;
          for (var si = 0; si < sizes.length; si++) {
            var S = sizes[si];
            var bleed = s[4] === 'gutter' || s[4] === 'corner';
            if (s[2] < (bleed ? S * 0.6 : S) || s[3] < S) continue;
            /* try a few vertical positions inside the slot (seeded) */
            var tries = [rand(), 0.5, 0.2, 0.8, 0.05, 0.95];
            for (var ti = 0; ti < tries.length; ti++) {
              var x = s[4] === 'gutter' ? (s[0] < 0 ? s[0] + s[2] - S : s[0]) : s[0] + (s[2] - S) / 2;
              if (bleed) x = Math.max(-0.4 * S, Math.min(W - 0.6 * S, x));
              var y = s[1] + (s[3] - S) * tries[ti];
              var box = { l: x, t: y, r: x + S, b: y + S };
              var clash = boxes.some(function (b) { return hit(box, b); }) || placed.some(function (p) { return hit(box, { l: p.l - 40, t: p.t - 40, r: p.r + 40, b: p.b + 40 }); });
              if (!clash) { placed.push(box); return; }
            }
          }
        });

        placed.forEach(function (p, k) {
          var name = motifs[(idx + k) % motifs.length];
          var a = document.createElement('div');
          a.className = 'sv2-d';
          a.style.cssText = 'left:' + p.l.toFixed(0) + 'px;top:' + p.t.toFixed(0) + 'px;--s:' + (p.r - p.l).toFixed(0) + 'px;--dl:' + (k * 0.25 + rand() * 0.3).toFixed(2) + 's;--sp:' + (0.8 + rand() * 0.5).toFixed(2);
          a.innerHTML = '<div class="sv2-d-lean"><div class="sv2-d-in">' + MOTIF[name]() + '</div></div>';
          a._dir = (k % 2 ? -1 : 1) * (0.7 + rand() * 0.6);
          layer.appendChild(a); anchors.push({ el: a, host: block }); total++;
        });
      }
      block.insertBefore(layer, block.firstChild);
      return layer;
    };

    /* watermark of the page name on the 1–2 tallest decorated blocks */
    var addMarks = function () {
      var name = root.getAttribute('data-sv2-name') || '';
      if (!name) return;
      blocks.slice().sort(function (a, b) { return b.offsetHeight - a.offsetHeight; }).slice(0, 2).forEach(function (b, i) {
        var layer = b.querySelector(':scope > .sv2-deco'); if (!layer || b.offsetHeight < 420) return;
        var m = document.createElement('span');
        m.className = 'sv2-amb-mark sv2-amb-mark--' + (i ? 'l' : 'r'); m.textContent = name;
        layer.appendChild(m); marks.push({ el: m, host: b });
      });
    };

    /* text-only pages need just the page name on the two tallest sections: their sizes come from observer entries, so nothing
       forces a layout (the full measuring pass below read every element: PageSpeed "forced reflow") */
    var buildMarks = function () {
      if (!('IntersectionObserver' in window)) return;
      refreshBlocks();
      var once = new IntersectionObserver(function (entries) {
        once.disconnect();
        var name = root.getAttribute('data-sv2-name') || '', sy = window.pageYOffset;
        var tall = entries.map(function (e) { return { b: e.target, top: e.boundingClientRect.top + sy, h: e.boundingClientRect.height }; })
          .sort(function (a, b) { return b.h - a.h; }).slice(0, 2);
        blocks.forEach(function (b) { var old = b.querySelector(':scope > .sv2-deco'); if (old) old.remove(); });
        anchors = []; marks = [];
        tall.forEach(function (t, i) {
          if (!name || t.h < 420) return;
          var layer = document.createElement('div'), m = document.createElement('span');
          layer.className = 'sv2-deco'; layer.setAttribute('aria-hidden', 'true');
          m.className = 'sv2-amb-mark sv2-amb-mark--' + (i ? 'l' : 'r'); m.textContent = name;
          layer.appendChild(m); t.b.insertBefore(layer, t.b.firstChild);
          marks.push({ el: m, host: t.b, top: t.top, h: t.h });
        });
        blocks.forEach(function (b) { if (b._live) b.classList.add('is-live'); });
        if (marks.some(function (m) { return m.host._live; })) requestAnimationFrame(tick);
      });
      blocks.forEach(function (b) { once.observe(b); });
    };

    var buildNow = function () {
      if (lastW === null) lastW = window.innerWidth;
      if (textOnly) { buildMarks(); return; }
      refreshBlocks();
      anchors = []; marks = []; total = 0;
      /* measure the FINAL layout: elements still waiting to slide/rise in are offset by their reveal transform,
         so switch those transforms off while measuring (no transition, so nothing visibly jumps) */
      root.classList.add('sv2-measuring');
      void root.offsetHeight;
      blocks.forEach(buildBlock);
      root.classList.add('sv2-measure-end'); root.classList.remove('sv2-measuring');
      void root.offsetHeight;
      root.classList.remove('sv2-measure-end');
      addMarks();
      /* cache each host's page position once per build, so the scroll loop never reads layout */
      var sy = window.pageYOffset;
      anchors.concat(marks).forEach(function (a) {
        var r = a.host.getBoundingClientRect();
        a.top = r.top + sy; a.h = r.height;
        a.lean = a.el.querySelector ? a.el.querySelector('.sv2-d-lean') : null;
      });
      blocks.forEach(function (b) { if (b._live) b.classList.add('is-live'); });
      tick();
    };

    /* in-view: entry animation once, loops only while visible */
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (en) {
        en.forEach(function (e) {
          if (e.isIntersecting && !notDark(e.target)) return;   /* dark rows are never decorated (was: filtered out at start-up) */
          e.target._live = e.isIntersecting; e.target.classList.toggle('is-live', e.isIntersecting); if (e.isIntersecting) e.target.classList.add('sv2-d-in-view');
        });
      }, { rootMargin: '0px 0px -10% 0px', threshold: 0.05 });
      blocks.forEach(function (b) { io.observe(b); });
    } else { blocks.forEach(function (b) { b._live = true; b.classList.add('is-live', 'sv2-d-in-view'); }); }

    /* scroll parallax (own rAF loop, transforms only) */
    var clampN = function (v, a, b) { return Math.min(Math.max(v, a), b); };
    var ticking = false;
    /* positions come from the cache filled by build() (page position of each host), so a frame only WRITES; blocks that
       are off-screen are skipped (the image marks used to be measured every frame even off-screen) */
    var setT = function (el, t) { if (el.__t !== t) { el.__t = t; el.style.transform = t; } };
    var tick = function () {
      ticking = false; if (reduce) return;
      var vh = window.innerHeight, sy = window.pageYOffset;
      anchors.forEach(function (a) {
        if (!a.host._live || a.top === undefined) return;
        var p = clampN((vh - (a.top - sy)) / (vh + a.h), 0, 1);
        setT(a.el, 'translate3d(0,' + ((p * 2 - 1) * -40 * a.el._dir).toFixed(1) + 'px,0)');
      });
      marks.forEach(function (m) {
        if (!m.host._live || m.top === undefined) return;
        var p = clampN((vh - (m.top - sy)) / (vh + m.h), 0, 1);
        setT(m.el, 'translate3d(' + ((p - 0.5) * -120).toFixed(1) + 'px,' + ((p * 2 - 1) * -60).toFixed(1) + 'px,0)');
      });
    };
    var lastScrollT = 0;
    window.addEventListener('scroll', function () { lastScrollT = performance.now(); if (!ticking) { ticking = true; requestAnimationFrame(tick); } }, { passive: true });

    /* cursor lean (desktop): the variable pair is set only on the visible decorations' lean layer (setting it on <main>
       made the whole page recalculate its styles on every mouse frame) */
    if (fine && !reduce) {
      var lf = null;
      window.addEventListener('mousemove', function (e) {
        if (lf) return;
        lf = requestAnimationFrame(function () {
          lf = null;
          var lx = ((e.clientX / window.innerWidth) - 0.5).toFixed(2), ly = ((e.clientY / window.innerHeight) - 0.5).toFixed(2);
          anchors.forEach(function (a) {
            if (!a.lean || !a.host._live || (a.lean.__lx === lx && a.lean.__ly === ly)) return;
            a.lean.__lx = lx; a.lean.__ly = ly;
            a.lean.style.setProperty('--sv2-lx', lx); a.lean.style.setProperty('--sv2-ly', ly);
          });
        });
      }, { passive: true });
    }

    /* build once layout is final (fonts + images), rebuild on resize / content size changes. A rebuild measures the whole
       page (a long task), so it waits until the visitor has stopped scrolling and the browser is idle. */
    var rb = null, rebuild = function () {
      clearTimeout(rb);
      rb = setTimeout(function run() {
        if (performance.now() - lastScrollT < 300) { rb = setTimeout(run, 300); return; }
        if (window.requestIdleCallback) requestIdleCallback(build, { timeout: 1500 }); else build();
      }, 220);
    };
    /* don't wait for window.load (YouTube / chat embeds can delay it a lot): build when fonts are ready,
       then refresh once everything has loaded (images may have changed the layout) */
    var fontsReady = document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve();
    /* The measuring pass forces layout (66 ms in PageSpeed) and the decorations are only seen after scrolling, so the FIRST pass waits for the
       first scroll / touch / key / click, or 8 s after the fonts (same rule as the third-party tags). Later rebuilds (resize, late images) go through build() as before. */
    var armed = false;
    var build = function () { if (armed) buildNow(); };
    var arm = function () {
      if (armed) return; armed = true;
      if (window.requestIdleCallback) requestIdleCallback(buildNow, { timeout: 1000 }); else setTimeout(buildNow, 0);
    };
    ['scroll', 'wheel', 'touchstart', 'pointerdown', 'keydown'].forEach(function (ev) { window.addEventListener(ev, arm, { passive: true, once: true }); });
    fontsReady.then(function () { setTimeout(arm, 8000); });
    if (document.readyState !== 'complete') window.addEventListener('load', rebuild);
    /* width is read at the first build, not at start-up (window.innerWidth forced a layout before first paint) */
    var lastW = null;
    window.addEventListener('resize', function () { if (lastW !== null && window.innerWidth !== lastW) { lastW = window.innerWidth; rebuild(); } });
    /* lazy images change the layout when they arrive: re-measure so nothing ends up over an image */
    blocks.forEach(function (b) {
      $$('img', b).forEach(function (img) { if (!img.complete) img.addEventListener('load', rebuild, { once: true }); });
      $$('iframe', b).forEach(function (f) { f.addEventListener('load', rebuild, { once: true }); });
    });
    if ('ResizeObserver' in window) {
      var seen = new WeakMap();
      var ro = new ResizeObserver(function (en) {
        var changed = en.some(function (e) { var h = Math.round(e.contentRect.height), was = seen.get(e.target); seen.set(e.target, h); return was !== undefined && Math.abs(was - h) > 40; });
        if (changed) rebuild();
      });
      blocks.forEach(function (b) { ro.observe(b); });
    }
  }
})();

/* == Card carousels stored in database sections: [data-sv2-carousel] with .sv2-car-viewport / -prev / -next ==
   scroll-snap does the work; the arrows scroll one view at a time. Layout is only read on a click or a scroll frame (never at start-up). */
(function () {
  'use strict';
  var root = document.getElementById('hv2');
  if (!root || !root.classList.contains('sv2')) return;
  Array.prototype.slice.call(root.querySelectorAll('[data-sv2-carousel]')).forEach(function (box) {
    var vp = box.querySelector('.sv2-car-viewport'), prev = box.querySelector('.sv2-car-prev'), next = box.querySelector('.sv2-car-next');
    if (!vp || !prev || !next) return;
    var raf = 0;
    var sync = function () {
      raf = 0;
      prev.disabled = vp.scrollLeft <= 2;
      next.disabled = vp.scrollLeft + vp.clientWidth >= vp.scrollWidth - 2;
    };
    var queue = function () { if (!raf) raf = requestAnimationFrame(sync); };
    var go = function (dir) {
      var card = vp.querySelector('.sv2-format-card, .sv2-car-track > *');
      var track = vp.firstElementChild, gap = track ? parseFloat(getComputedStyle(track).columnGap) || 0 : 0;
      var step = card ? card.getBoundingClientRect().width + gap : vp.clientWidth;
      var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
      vp.scrollBy({ left: dir * step, behavior: reduce ? 'auto' : 'smooth' });
    };
    prev.addEventListener('click', function () { go(-1); });
    next.addEventListener('click', function () { go(1); });
    vp.addEventListener('scroll', queue, { passive: true });
    vp.addEventListener('keydown', function (e) { if (e.key === 'ArrowRight') { e.preventDefault(); go(1); } else if (e.key === 'ArrowLeft') { e.preventDefault(); go(-1); } });
    prev.disabled = true;   /* starts at the first card; the first scroll frame corrects both buttons */
  });
})();

/* == Tiles with one shared panel, stored in a database section: [data-sv2-reveal] holds buttons with aria-controls ==
   Mouse hover, click, tap or keyboard focus shows that button's panel. No layout reads. */
(function () {
  'use strict';
  var root = document.getElementById('hv2');
  if (!root || !root.classList.contains('sv2')) return;
  Array.prototype.slice.call(root.querySelectorAll('[data-sv2-reveal]')).forEach(function (box) {
    var tiles = Array.prototype.slice.call(box.querySelectorAll('button[aria-controls]'));
    var show = function (tile) {
      tiles.forEach(function (t) {
        var panel = document.getElementById(t.getAttribute('aria-controls'));
        t.setAttribute('aria-expanded', t === tile ? 'true' : 'false');
        if (panel) panel.classList.toggle('is-open', t === tile);
      });
    };
    tiles.forEach(function (t) {
      t.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') show(t); });
      t.addEventListener('click', function () { show(t); });
      t.addEventListener('focus', function () { show(t); });
    });
    box.classList.add('is-ready');
  });
})();

/* == Location map stored in a database section: [data-sv2-locations] with a .sv2-loc-map box and .sv2-loc-card cards ==
   Real map = Leaflet (vendored in assets/vendor/leaflet) + OpenStreetMap tiles. Nothing is fetched or run until the map box is within
   ~400px of the viewport (third-party-light page policy); until then, and without JavaScript, the cards are a plain list.
   Each card carries its marker position in data-lat / data-lng; one card at a time follows the selected marker. */
(function () {
  'use strict';
  var root = document.getElementById('hv2');
  if (!root || !root.classList.contains('sv2')) return;
  Array.prototype.slice.call(root.querySelectorAll('[data-sv2-locations]')).forEach(function (box) {
    var mapEl = box.querySelector('.sv2-loc-map');
    var cards = Array.prototype.slice.call(box.querySelectorAll('.sv2-loc-card'));
    if (!mapEl || !cards.length) return;
    var markers = {};
    var show = function (id) {
      cards.forEach(function (c) { c.hidden = c.getAttribute('data-loc') !== id; });
      box.querySelectorAll("[data-loc-pick]").forEach(function (t) { var on = t.getAttribute("data-loc-pick") === id; t.classList.toggle("is-on", on); t.setAttribute("aria-pressed", on ? "true" : "false"); });
      Object.keys(markers).forEach(function (k) {
        var el = markers[k].getElement && markers[k].getElement();
        if (el) el.classList.toggle('is-on', k === id);
        markers[k].setZIndexOffset(k === id ? 1000 : 0);
      });
    };
    var first = cards[0].getAttribute('data-loc');
    show(first);
    box.querySelectorAll("[data-loc-pick]").forEach(function (t) {
      t.addEventListener("click", function () {
        var id = t.getAttribute("data-loc-pick"); show(id);
        var m = markers[id]; if (m && box.__map) box.__map.panTo(m.getLatLng());
      });
    });

    var asset = function (tag, url, done) {
      var el = document.createElement(tag);
      if (tag === 'link') { el.rel = 'stylesheet'; el.href = url; } else { el.src = url; el.async = true; }
      el.onload = done;
      document.head.appendChild(el);
    };
    var build = function () {
      if (!window.L) return;
      var c = (mapEl.getAttribute('data-center') || '25.18,55.27').split(',').map(parseFloat);
      var map = L.map(mapEl, {
        center: c, zoom: parseInt(mapEl.getAttribute('data-zoom'), 10) || 11,
        scrollWheelZoom: false, dragging: !L.Browser.mobile, tap: false, worldCopyJump: false
      });
      box.__map = map;
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
      }).addTo(map);
      /* wheel zoom only after a click on the map, so the page keeps scrolling normally */
      map.on('click', function () { map.scrollWheelZoom.enable(); });
      mapEl.addEventListener('mouseleave', function () { map.scrollWheelZoom.disable(); });
      cards.forEach(function (card) {
        var id = card.getAttribute('data-loc'), name = (card.querySelector('h3') || {}).textContent || id;
        var html = document.createElement('div'); html.className = 'sv2-loc-wrap';
        var dot = document.createElement('span'); dot.className = 'sv2-loc-dot'; dot.setAttribute('aria-hidden', 'true');
        var tip = document.createElement('span'); tip.className = 'sv2-loc-tip'; tip.textContent = name;
        html.appendChild(dot); html.appendChild(tip);
        var m = L.marker([parseFloat(card.getAttribute('data-lat')), parseFloat(card.getAttribute('data-lng'))], {
          icon: L.divIcon({ className: 'sv2-loc-mk', html: html, iconSize: [44, 44], iconAnchor: [22, 22] }),
          title: name, alt: name, keyboard: true
        }).addTo(map);
        m.on('click', function () {
          show(id);
          /* stacked layout (phones / tablets): bring the card under the map into view */
          if (window.matchMedia && matchMedia('(max-width: 991px)').matches) {
            var open = box.querySelector('.sv2-loc-card:not([hidden])');
            if (open && open.scrollIntoView) open.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
          }
        });
        markers[id] = m;
      });
      var loading = mapEl.querySelector('.sv2-loc-loading'); if (loading) loading.remove();
      if (mapEl.hasAttribute('data-fit')) { var pts = Object.keys(markers).map(function (k) { return markers[k].getLatLng(); }); if (pts.length > 1) map.fitBounds(L.latLngBounds(pts), { padding: [34, 34], maxZoom: 11 }); }
      show(first);
      mapEl.setAttribute('data-ready', '1');
    };
    var started = false;
    var start = function () {
      if (started) return; started = true;
      var css = mapEl.getAttribute('data-leaflet-css'), js = mapEl.getAttribute('data-leaflet-js');
      if (!js) return;
      if (css) asset('link', css, function () {});
      asset('script', js, build);
    };
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (en) {
        if (en.some(function (e) { return e.isIntersecting; })) { io.disconnect(); start(); }
      }, { rootMargin: '400px 0px' });
      io.observe(mapEl);
    } else {
      window.addEventListener('load', function () { setTimeout(start, 3000); });
    }
  });
})();

/* == Lead form stored in a database section: form[data-sv2-lead] ==
   Same country-code phone widget as the hero form (built when the visitor touches the form), inline validation.
   Submission goes to data-endpoint (set in the database content; POST /enquiry/planner). With an empty endpoint the form validates and says nothing was sent.
   The JSON answer ({success, message, reference, emailed}) switches the quote modal to its thank-you state. */
(function () {
  'use strict';
  var root = document.getElementById('hv2');
  if (!root || !root.classList.contains('sv2')) return;
  Array.prototype.slice.call(root.querySelectorAll('form[data-sv2-lead]')).forEach(function (form) {
    var phone = form.querySelector('input[type="tel"]'), full = form.querySelector('input[name="phone"]');
    var status = form.querySelector('.sv2-lead-status');
    var iti = null, tries = 0, building = false;

    var initPhone = function () {
      if (iti || !phone) return;
      if (!window.intlTelInput) { if (tries++ < 100) setTimeout(initPhone, 400); return; }   /* the library arrives with the page's delayed scripts */
      if (building) return; building = true;
      var build = function () {
        iti = window.intlTelInput(phone, { initialCountry: 'ae', separateDialCode: true });
        var sync = function () { full.value = iti.getNumber(); };
        ['keyup', 'change', 'countrychange'].forEach(function (ev) { phone.addEventListener(ev, sync); });
      };
      if (window.v2IntlCss) window.v2IntlCss(build); else build();
    };
    /* the visitor touched the form: fetch the phone library now instead of waiting for the delayed-script queue */
    form.addEventListener('focusin', function () {
      if (!window.intlTelInput) {
        var tag = document.querySelector('script[src*="intlTelInputWithUtils"]');
        if (tag) { var s = document.createElement('script'); s.src = tag.getAttribute('src'); s.async = true; document.head.appendChild(s); }
      }
      if (window.v2IntlCss) window.v2IntlCss();
      initPhone();
    }, { once: true });

    var fieldOf = function (el) { return el && el.closest('.sv2-field'); };
    var setErr = function (el, msg) {
      var f = fieldOf(el), out = f && f.querySelector('.sv2-field-err');
      el.classList.toggle('is-invalid', !!msg);
      if (out) out.textContent = msg || '';
      return !msg;
    };
    var validate = function () {
      var bad = null, mark = function (el, msg) { if (!setErr(el, msg) && !bad) bad = el; };
      var name = form.elements.name, email = form.elements.email, msg = form.elements.description;
      mark(name, /^[\p{L}\p{M}][\p{L}\p{M}\s'’.\-]{1,49}$/u.test((name.value || '').trim()) ? '' : 'Please enter your name (letters only, at least 2).');
      mark(email, /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test((email.value || '').trim()) ? '' : 'Please enter a valid email address.');
      full.value = iti ? iti.getNumber() : (phone.value || '').trim();
      mark(phone, /^\+[0-9]{7,14}$/.test(full.value) ? '' : 'Please enter a valid phone number with its country code.');
      mark(msg, (msg.value || '').trim().length >= 5 ? '' : 'Please tell us a little about what you need.');
      return bad;
    };
    var say = function (cls, text) { status.className = 'sv2-lead-status' + (cls ? ' ' + cls : ''); status.textContent = text || ''; };
    ['input', 'change'].forEach(function (ev) { form.addEventListener(ev, function (e) { if (e.target.classList && e.target.classList.contains('is-invalid')) setErr(e.target, ''); }); });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      say('', '');
      var bad = validate();
      if (bad) { bad.focus(); return; }
      var endpoint = form.getAttribute('data-endpoint');
      if (!endpoint) { say('is-err', 'Thank you. This form is not connected to our enquiry system yet, so nothing was sent. Please use the WhatsApp number above.'); return; }
      var btn = form.querySelector('button[type="submit"]'); if (btn) btn.disabled = true;
      fetch(endpoint, { method: 'POST', body: new FormData(form), credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          data = data || {};
          if (data.success === 'success') {
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({ event: 'formSubmitEvent' });
            window.dataLayer.push({ event: 'generate_lead', form_type: 'quote', service: (document.getElementById('hv2').getAttribute('data-sv2-name')) || '' });
            form.reset();
            var modal = form.closest('.sv2-modal'), thanks = modal && modal.querySelector('.sv2-thanks');
            if (thanks) {   /* in the quote modal: the form is replaced by the thank-you state (reference number, email note) */
              var q = function (s) { return thanks.querySelector(s); };
              if (data.message) q('.sv2-thanks-msg').textContent = data.message;
              q('.sv2-thanks-ref').hidden = !data.reference; if (data.reference) q('.sv2-thanks-ref b').textContent = '#' + data.reference;
              q('.sv2-thanks-mail').hidden = !data.emailed;
              modal.classList.add('is-sent'); thanks.focus();
            } else say('is-ok', data.message || 'Thank you. A planner will reply within 60 minutes.');
          }
          else {
            var m = data.message; if (data.errors) { var k = Object.keys(data.errors)[0]; if (k) m = data.errors[k][0]; }
            say('is-err', m || 'Something went wrong. Please try again.');
          }
        })
        .catch(function () { say('is-err', 'Something went wrong. Please try again.'); })
        .then(function () { if (btn) btn.disabled = false; });
    });
  });
})();

/* == Modal (.sv2-modal, opened by [data-sv2-open="<id>"], closed by [data-sv2-close], Esc or a click on the backdrop) ==
   Used by the quote form of the planning section. The modal is moved to the end of #hv2 so no legacy wrapper style or reveal transform reaches it
   (the design tokens live on .hv2). Nothing here reads layout at start-up: it only wires events. Focus is trapped while open and returned on close. */
(function () {
  'use strict';
  var root = document.getElementById('hv2');
  if (!root || !root.classList.contains('sv2')) return;
  var modals = Array.prototype.slice.call(root.querySelectorAll('.sv2-modal'));
  if (!modals.length) return;
  modals.forEach(function (m) { root.appendChild(m); });
  var current = null, opener = null, frozen = [];

  /* everything outside the modal (header, footer, floating buttons, page) becomes inert: no click, no Tab, no screen-reader access while it is open */
  var freeze = function (m) {
    frozen = [];
    for (var node = m; node && node !== document.documentElement; node = node.parentNode) {
      Array.prototype.forEach.call(node.parentNode.children, function (sib) {
        if (sib !== node && sib.nodeName !== 'SCRIPT' && sib.nodeName !== 'STYLE' && !sib.inert) { sib.inert = true; frozen.push(sib); }
      });
    }
  };
  var thaw = function () { frozen.forEach(function (el) { el.inert = false; }); frozen = []; };

  var focusables = function (m) {
    return Array.prototype.filter.call(m.querySelectorAll('a[href], button:not([disabled]), input:not([type="hidden"]):not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])'),
      function (el) { return el.offsetParent !== null || el === document.activeElement; });
  };
  var close = function () {
    if (!current) return;
    current.hidden = true; current.classList.remove('is-sent');
    document.documentElement.classList.remove('sv2-modal-open'); thaw();
    var back = opener; current = null; opener = null;
    if (back && back.focus) back.focus();
  };
  var open = function (m, trigger) {
    if (current) return;
    current = m; opener = trigger || null; m.hidden = false; freeze(m);
    document.documentElement.classList.add('sv2-modal-open');
    var first = m.querySelector('input:not([type="hidden"])') || m.querySelector('.sv2-modal-x');
    if (first) first.focus();   /* a focus inside the form also starts loading the phone library */
  };

  document.addEventListener('click', function (e) {
    var o = e.target.closest && e.target.closest('[data-sv2-open]');
    if (o) { var m = document.getElementById(o.getAttribute('data-sv2-open')); if (m) { e.preventDefault(); open(m, o); } return; }
    if (current && (e.target === current || (e.target.closest && e.target.closest('[data-sv2-close]')))) close();
  });
  document.addEventListener('keydown', function (e) {
    if (!current) return;
    if (e.key === 'Escape') { close(); return; }
    if (e.key !== 'Tab') return;
    var f = focusables(current); if (!f.length) return;
    var first = f[0], last = f[f.length - 1];
    if (e.shiftKey && (document.activeElement === first || !current.contains(document.activeElement))) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  });
})();

/* == Liquid glass stat cards: small pointer tilt on mouse devices (CSS variables only) == */
(function () {
  'use strict';
  if (!window.matchMedia || !matchMedia('(hover: hover) and (prefers-reduced-motion: no-preference)').matches) return;
  Array.prototype.slice.call(document.querySelectorAll('.sv2-s3-card')).forEach(function (c) {
    c.addEventListener('pointermove', function (e) {
      var b = c.getBoundingClientRect();
      c.style.setProperty('--ry', (((e.clientX - b.left) / b.width - .5) * 14).toFixed(1) + 'deg');
      c.style.setProperty('--rx', ((.5 - (e.clientY - b.top) / b.height) * 12).toFixed(1) + 'deg');
    });
    c.addEventListener('pointerleave', function () { c.style.removeProperty('--ry'); c.style.removeProperty('--rx'); });
  });
})();

/* == Expanding accordion in a database section: [data-sv2-xa] holds .sv2-xa-panel items with a button[aria-controls] ==
   Desktop (>= 1024px): one panel open at a time, always one (click, focus, or mouse hover). Phones/tablets: a plain accordion, a panel can close.
   Only classes and aria are written; no layout reads. */
(function () {
  'use strict';
  var root = document.getElementById('hv2');
  if (!root || !root.classList.contains('sv2')) return;
  var wide = window.matchMedia ? window.matchMedia('(min-width: 1024px)') : { matches: true };
  var fine = window.matchMedia ? window.matchMedia('(hover: hover) and (pointer: fine)') : { matches: false };
  Array.prototype.slice.call(root.querySelectorAll('[data-sv2-xa]')).forEach(function (box) {
    var panels = Array.prototype.slice.call(box.querySelectorAll('.sv2-xa-panel'));
    var set = function (p, on) {
      p.classList.toggle('is-open', on);
      var b = p.querySelector('button[aria-controls]');
      if (b) b.setAttribute('aria-expanded', on ? 'true' : 'false');
    };
    var open = function (p) { panels.forEach(function (q) { set(q, q === p); }); };
    var timer = 0;
    panels.forEach(function (p, i) {
      var b = p.querySelector('button[aria-controls]');
      if (!b) return;
      b.addEventListener('click', function () {
        if (wide.matches) open(p); else if (p.classList.contains('is-open')) set(p, false); else open(p);
      });
      b.addEventListener('focus', function () { if (wide.matches && !p.classList.contains('is-open')) open(p); });
      b.addEventListener('keydown', function (e) {
        var n = e.key === 'ArrowRight' || e.key === 'ArrowDown' ? i + 1 : e.key === 'ArrowLeft' || e.key === 'ArrowUp' ? i - 1 : null;
        if (n === null) return;
        e.preventDefault();
        var t = panels[(n + panels.length) % panels.length].querySelector('button[aria-controls]');
        if (t) t.focus();
      });
      p.addEventListener('pointerenter', function (e) {
        if (e.pointerType !== 'mouse' || !wide.matches || !fine.matches) return;
        window.clearTimeout(timer);
        timer = window.setTimeout(function () { open(p); }, 90);
      });
      p.addEventListener('pointerleave', function () { window.clearTimeout(timer); });
    });
  });
})();

/* == Interactive blocks of the PR pages (.sv2-prc), enhanced from the stored markup ==
   Card sets become tabs, numbered lists a step picker, checklists a self check. All text stays in the HTML (inactive panels are only
   visibility:hidden) and without this script the blocks read as plain lists. Runs before home-v2.js, so data-reveal is removed from
   anything that can be hidden. No layout reads. Rule: .claude/rules/service-page-ux.md */
(function () {
  'use strict';
  var root = document.getElementById('hv2');
  if (!root || !root.classList.contains('sv2')) return;
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || root).querySelectorAll(sel)); };
  var el = function (tag, cls, text) { var n = document.createElement(tag); if (cls) n.className = cls; if (text) n.textContent = text; return n; };
  var still = function (n) { [n].concat($$('[data-reveal]', n)).forEach(function (x) { x.removeAttribute('data-reveal'); x.removeAttribute('data-delay'); }); };
  var uid = 0;

  /* One panel at a time. label(panel, i) returns the nodes of its tab. */
  var tabs = function (list, panels, kind, label) {
    var box = el('div', 'sv2-ux sv2-ux--' + kind), bar = el('div', 'sv2-ux-bar'), stage = el('div', 'sv2-ux-stage');
    bar.setAttribute('role', 'tablist');
    var buttons = panels.map(function (panel, i) {
      var b = el('button', 'sv2-ux-tab'), id = 'sv2-ux-' + (++uid);
      b.type = 'button'; b.id = id + '-t'; b.setAttribute('role', 'tab'); b.setAttribute('aria-controls', id);
      label(panel, i).forEach(function (n) { b.appendChild(n); });
      still(panel);
      var wrap = el('div', 'sv2-ux-panel'); wrap.id = id; wrap.setAttribute('role', 'tabpanel'); wrap.setAttribute('aria-labelledby', b.id); wrap.tabIndex = 0;
      wrap.appendChild(panel); stage.appendChild(wrap); bar.appendChild(b);
      return b;
    });
    var show = function (i) {
      buttons.forEach(function (b, n) {
        b.setAttribute('aria-selected', n === i ? 'true' : 'false'); b.tabIndex = n === i ? 0 : -1;
        stage.children[n].classList.toggle('is-on', n === i);
      });
    };
    buttons.forEach(function (b, i) {
      b.addEventListener('click', function () { show(i); });
      b.addEventListener('keydown', function (e) {
        var step = e.key === 'ArrowRight' || e.key === 'ArrowDown' ? 1 : e.key === 'ArrowLeft' || e.key === 'ArrowUp' ? -1 : 0;
        if (!step) return;
        e.preventDefault();
        var n = (i + step + buttons.length) % buttons.length; show(n); buttons[n].focus();
      });
    });
    show(0);
    box.appendChild(bar); box.appendChild(stage);
    list.parentNode.insertBefore(box, list);
    list.parentNode.removeChild(list);
  };

  /* Titled cards and examples: the title is the tab. Four or more = rail beside the panel, two or three = switch above it. */
  $$('.sv2-prc .sv2-prc-grid').forEach(function (grid) {
    var cards = $$(':scope > article', grid);
    if (cards.length < 2 || !cards.every(function (c) { return c.querySelector('h3'); })) return;
    tabs(grid, cards, cards.length > 3 ? 'deck' : 'switch', function (card) {
      var icon = card.querySelector('i.bi'), parts = [];
      if (icon) parts.push(icon.cloneNode(true));
      parts.push(el('span', '', card.querySelector('h3').textContent));
      return parts;
    });
  });

  /* "It fits" beside "choose something else" */
  $$('.sv2-prc-versus .sv2-prc-two').forEach(function (two) {
    var panes = $$(':scope > .sv2-prc-pane', two);
    if (panes.length === 2) tabs(two, panes, 'switch', function (p) { return [el('span', '', (p.querySelector('.sv2-prc-label') || p).textContent.replace(/:\s*$/, ''))]; });
  });

  /* Numbered columns: one number at a time */
  $$('.sv2-prc ul.sv2-prc-numbers').forEach(function (list) {
    var items = $$(':scope > li', list);
    if (items.length < 3) return;
    var panels = items.map(function (li) { var d = el('div', 'sv2-ux-step'); while (li.firstChild) d.appendChild(li.firstChild); return d; });
    tabs(list, panels, 'dial', function (p, i) { return [el('span', '', String(i + 1))]; });
  });

  /* Written order: walk through it step by step (every line stays visible) */
  $$('.sv2-prc ul.sv2-prc-order').forEach(function (list) {
    var items = $$(':scope > li', list), at = 0;
    if (items.length < 3) return;
    var foot = el('div', 'sv2-ux-walk'), next = el('button', 'sv2-ux-next', 'Next step'), meter = el('span', 'sv2-ux-meter'), fill = el('i');
    next.type = 'button'; meter.appendChild(fill); foot.appendChild(meter); foot.appendChild(next);
    var go = function (i) {
      at = (i + items.length) % items.length;
      items.forEach(function (li, n) { li.classList.toggle('is-on', n === at); li.classList.toggle('is-done', n < at); });
      fill.style.transform = 'scaleX(' + (at + 1) / items.length + ')';
    };
    items.forEach(function (li, i) { li.addEventListener('click', function () { go(i); }); });
    next.addEventListener('click', function () { go(at + 1); });
    list.classList.add('sv2-ux-order');
    list.parentNode.insertBefore(foot, list.nextSibling);
    go(0);
  });

  /* Checklists: tick what applies, the meter counts */
  $$('.sv2-prc-pass ul.sv2-prc-ticks, .sv2-prc ul.sv2-prc-cross').forEach(function (list) {
    var items = $$(':scope > li', list);
    if (items.length < 3) return;
    var word = list.classList.contains('sv2-prc-cross') ? ' already avoided' : ' ticked';
    var foot = el('div', 'sv2-ux-score'), meter = el('span', 'sv2-ux-meter'), fill = el('i'), out = el('output', 'sv2-ux-count');
    meter.appendChild(fill); foot.appendChild(out); foot.appendChild(meter);
    var count = function () {
      var n = list.querySelectorAll('[aria-pressed="true"]').length;
      out.textContent = n + ' of ' + items.length + word;
      fill.style.transform = 'scaleX(' + n / items.length + ')';
    };
    items.forEach(function (li) {
      var b = el('button', 'sv2-ux-check');
      b.type = 'button'; b.setAttribute('aria-pressed', 'false');
      while (li.firstChild) b.appendChild(li.firstChild);
      li.appendChild(b);
      b.addEventListener('click', function () { b.setAttribute('aria-pressed', b.getAttribute('aria-pressed') === 'true' ? 'false' : 'true'); count(); });
    });
    list.classList.add('sv2-ux-checks');
    list.parentNode.insertBefore(foot, list.nextSibling);
    count();
  });
})();
