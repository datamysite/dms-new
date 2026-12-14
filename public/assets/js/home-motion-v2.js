/* ==========================================================================
   HOME MOTION: the scroll flow of the home page.
   1. CARD DECK: every section scrolls through its own content, then stays put while the next one slides over it.
   2. SIDEWAYS (large screens): Services and Case studies hold the screen while scrolling moves their cards sideways,
      each with its own motion (Services: spin-in, then a 3D coverflow; Case studies: a fan with the middle card in focus).
   Must run BEFORE home-v2.js (data-hscroll switches off the carousel and the card stack there).
   No library. Layout is read only in the frame after a ResizeObserver report; scrolling only reads scrollY.
   "Reduce motion" visitors get the normal page.
   ========================================================================== */
(function () {
  'use strict';

  var main = document.getElementById('hv2');
  if (!main || !window.ResizeObserver) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var docEl = document.documentElement;
  var SPEED = 2;   /* sideways pixels per scrolled pixel: a long row does not take ten screens */
  var clamp = function (v, a, b) { return Math.min(Math.max(v, a), b); };
  var list = function (sel, ctx) { return Array.prototype.slice.call(ctx.querySelectorAll(sel)); };

  main.classList.add('hmx-deck');

  /* == SIDEWAYS SECTIONS (markup) ========================================== */
  var sideways = [];
  var makeSideways = function (id, trackSel) {
    var section = document.getElementById(id), track = section && section.querySelector(trackSel);
    if (!track) return;
    var pin = document.createElement('div');
    pin.className = 'hmx-pin';
    while (section.firstChild) pin.appendChild(section.firstChild);
    section.appendChild(pin);
    section.setAttribute('data-hscroll', '');
    track.classList.add('hmx-track');
    /* position counter + bar under the row */
    var bar = document.createElement('div');
    bar.className = 'hmx-progress';
    bar.setAttribute('aria-hidden', 'true');
    bar.innerHTML = '<b>01</b><i><s></s></i><span></span>';
    pin.appendChild(bar);
    var cards = Array.prototype.slice.call(track.children);
    cards.forEach(function (c, i) { c.style.setProperty('--k', Math.min(i, 6)); });
    bar.lastChild.textContent = (cards.length < 10 ? '0' : '') + cards.length;
    sideways.push({ section: section, pin: pin, track: track, cards: cards, centres: [], seen: [], flow: id === 'hv2-services' ? 'cover' : 'fan',
      count: bar.firstChild, fill: bar.querySelector('s'), travel: 0, dist: 0, x: null });
  };
  if (window.matchMedia('(min-width: 992px) and (min-height: 700px)').matches) {
    main.classList.add('hmx-wide');
    makeSideways('hv2-cases', '.hv2-cs-track');
    makeSideways('hv2-services', '#hv2-stack');
    var stack = document.getElementById('hv2-stack');
    if (stack) stack.classList.add('is-all');   /* every card is in the row */
  }

  /* == DECK UNITS ========================================================== */
  var units = list(':scope > section, :scope > .hv2-bands, :scope > .sv2', main)   /* .sv2: the open-book wrapper, a layer that never pins */.map(function (el, i) {
    el.style.zIndex = i + 1;
    var shade = null;
    if (el.tagName === 'SECTION') {
      shade = document.createElement('div');
      shade.className = 'hmx-shade';
      shade.setAttribute('aria-hidden', 'true');
      el.appendChild(shade);
    }
    var side = null;
    sideways.forEach(function (s) { if (s.section === el) side = s; });
    return { el: el, shade: shade, side: side, top: 0, h: 0, stick: 0, cover: -1, hidden: false };
  });

  var vh = 0, headerH = 0, ticking = false, pending = false, keyboard = false;

  /* == MEASURE (after layout: called from a frame that follows a ResizeObserver report) ==== */
  var measure = function () {
    pending = false;
    var header = document.getElementById('header');
    vh = docEl.clientHeight;
    headerH = header ? header.offsetHeight : 0;

    sideways.forEach(function (s) {
      s.travel = Math.max(0, s.track.offsetWidth - docEl.clientWidth);
      s.dist = Math.round(s.travel / SPEED);   /* scroll distance that moves the whole row */
      s.section.style.height = (vh + s.dist) + 'px';
      s.centres = s.cards.map(function (c) { return c.offsetLeft + c.offsetWidth / 2; });
      s.seen = [];
      s.x = null;
    });

    var y = main.getBoundingClientRect().top + window.scrollY;
    units.forEach(function (u) {
      u.h = u.el.offsetHeight;
      y += parseFloat(window.getComputedStyle(u.el).marginTop) || 0;
      u.top = y;                 /* where the section would be without sticking */
      y += u.h;
      if (u.el.tagName !== 'SECTION') return;
      u.stick = Math.min(headerH, vh - u.h);   /* tall: pins when its end is reached; short: pins under the header */
      if (u.el.id === 'hv2-hero') u.stick = Math.min(0, vh - u.h);
      u.el.style.top = u.stick + 'px';
    });
    frame();
  };
  var remeasure = function () { if (!pending) { pending = true; requestAnimationFrame(measure); } };

  /* == CARD MOTION: d = how far a card is from the middle of the screen (-1 left edge, 0 middle, 1 right edge) ==== */
  var move = function (s, x) {
    var half = docEl.clientWidth / 2, nearest = 0, best = Infinity;
    s.cards.forEach(function (card, i) {
      var off = s.centres[i] + x - half;
      if (Math.abs(off) < best) { best = Math.abs(off); nearest = i; }
      var d = Math.round(clamp(off / half, -1.4, 1.4) * 100) / 100, a = Math.abs(d);
      if (s.seen[i] === d) return;
      s.seen[i] = d;
      if (s.flow === 'cover') {
        card.style.transform = 'perspective(1300px) translate3d(0,' + (a * 18).toFixed(1) + 'px,0) rotateY(' + (-d * 32).toFixed(1) + 'deg) scale(' + (1.03 - a * 0.13).toFixed(3) + ')';
        card.style.setProperty('--dim', (a * 0.34).toFixed(3));
        var img = card.querySelector('img');
        if (img) img.style.translate = (-d * 28).toFixed(1) + 'px 0';   /* picture drifts inside its frame */
      } else {
        card.style.transform = 'translate3d(0,' + (a * a * 46).toFixed(1) + 'px,0) rotate(' + (d * 5).toFixed(2) + 'deg) scale(' + (1.04 - a * 0.16).toFixed(3) + ')';
        card.style.opacity = (1 - a * 0.4).toFixed(2);
      }
    });
    var no = nearest + 1;
    s.count.textContent = (no < 10 ? '0' : '') + no;
  };

  /* == FRAME =============================================================== */
  var frame = function () {
    ticking = false;
    var y = window.scrollY;
    units.forEach(function (u, i) {
      if (u.side) {
        var p = u.side.dist ? clamp((y - u.top) / u.side.dist, 0, 1) : 0;
        var x = Math.round(-p * u.side.travel);
        if (x !== u.side.x) {
          u.side.x = x;
          u.side.track.style.transform = 'translate3d(' + x + 'px,0,0)';
          u.side.fill.style.transform = 'scaleX(' + p.toFixed(3) + ')';
          move(u.side, x);
        }
      }
      var next = units[i + 1];
      if (!u.shade || !next) return;
      var nextTop = next.top - y, ownTop = Math.max(0, u.stick);
      /* 0 -> 1 while the next section climbs over this one once it has stopped */
      var cover = clamp(1 - (nextTop - ownTop) / Math.max(1, Math.min(u.h, vh - ownTop)), 0, 1);
      cover = Math.round(cover * 100) / 100;
      if (cover !== u.cover) { u.cover = cover; u.shade.style.opacity = (cover * 0.6).toFixed(3); }
      /* fully covered (past the next section's rounded corners): stop painting it */
      var hide = !keyboard && nextTop + 60 <= ownTop;
      if (hide !== u.hidden) { u.hidden = hide; u.el.style.visibility = hide ? 'hidden' : ''; }
    });
  };
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(frame); } }, { passive: true });

  var ro = new ResizeObserver(remeasure);
  units.forEach(function (u) { ro.observe(u.el); });
  sideways.forEach(function (s) { ro.observe(s.track); ro.observe(s.pin); });
  window.addEventListener('resize', remeasure);
  window.addEventListener('load', remeasure);

  /* cards waiting off to the side are not "near" for lazy loading: load them when their section comes close */
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        io.unobserve(en.target);
        list('img[loading="lazy"]', en.target).forEach(function (img) { img.loading = 'eager'; });
      });
    }, { rootMargin: '100% 0px' });
    sideways.forEach(function (s) { io.observe(s.section); });
  }

  /* == SPIN-IN: the first time a sideways section fills the screen, its heading and cards rotate into place ==== */
  sideways.forEach(function (s) {
    if (!('IntersectionObserver' in window)) { s.section.classList.add('hmx-in'); return; }
    var once = new IntersectionObserver(function (entries) {
      if (!entries[0].isIntersecting) return;
      once.disconnect();
      s.section.classList.add('hmx-in');
    }, { threshold: 0.45 });
    once.observe(s.pin);
  });

  /* == JUMPS AND KEYBOARD ================================================== */
  /* A pinned section's on-screen position says nothing about where to scroll: use its natural position */
  var scrollToTarget = function (target, smooth) {
    var unit = null;
    units.forEach(function (u) { if (u.el === target || u.el.contains(target)) unit = u; });
    if (!unit) return false;
    var y;
    if (unit.side && unit.side.track.contains(target)) {
      var card = target;
      while (card.parentNode !== unit.side.track) card = card.parentNode;
      var centre = card.offsetLeft + card.offsetWidth / 2 - docEl.clientWidth / 2;
      y = unit.top + clamp(centre, 0, unit.side.travel) / SPEED;
    } else {
      var inside = target === unit.el ? 0 : target.getBoundingClientRect().top - unit.el.getBoundingClientRect().top;
      y = unit.top + inside - (inside ? headerH + 20 : 0);
    }
    window.scrollTo({ top: Math.max(0, y), behavior: smooth ? 'smooth' : 'instant' });
    return true;
  };

  document.addEventListener('click', function (e) {
    var t = e.target.closest && e.target.closest('[data-scrollto], a[href^="#"]');
    if (!t) return;
    var sel = t.getAttribute('data-scrollto') || t.getAttribute('href');
    var target = sel && sel.length > 1 ? document.getElementById(sel.slice(1)) : null;
    if (!target || !scrollToTarget(target, true)) return;
    e.preventDefault(); e.stopPropagation();
    /* a covered section is hidden until the scroll reaches it, and a hidden field cannot take focus: retry until it does */
    var field = target.querySelector('input:not([type=hidden]), textarea'), tries = 0;
    if (field) setTimeout(function focusIt() {
      field.focus({ preventScroll: true });
      if (document.activeElement !== field && ++tries < 30) setTimeout(focusIt, 100);
    }, 700);
  }, true);

  /* keyboard users: nothing is hidden, and the focused element is brought into view */
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Tab' || keyboard) return;
    keyboard = true;
    units.forEach(function (u) { if (u.hidden) { u.hidden = false; u.el.style.visibility = ''; } });
  }, true);
  main.addEventListener('focusin', function (e) {
    if (!keyboard) return;
    var el = e.target;
    requestAnimationFrame(function () {
      var r = el.getBoundingClientRect();
      var seen = document.elementFromPoint(clamp(r.left + r.width / 2, 0, docEl.clientWidth - 1), clamp(r.top + r.height / 2, 0, vh - 1));
      if (r.top < headerH || r.bottom > vh || r.left < 0 || r.right > docEl.clientWidth || (seen && seen !== el && !el.contains(seen))) scrollToTarget(el, false);
    });
  });
})();
