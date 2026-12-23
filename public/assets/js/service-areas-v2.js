/* ==========================================================================
   AREAS COVERFLOW (Abu Dhabi flyers, section fad-areas): a 3D coverflow slider with no buttons on the cards.
   The section is pinned and vertical scrolling moves the cards (like the home page): one scroll step = one card.
   Dots, arrows, swipe and the arrow keys move the same index (and the scroll position with it).
   No library. Start-up only wires events; layout is read in a frame that follows a ResizeObserver report.
   Reduced motion: no pin, no transitions.
   ========================================================================== */
(function () {
  'use strict';

  var root = document.querySelector('[data-fad-cf]');
  if (!root || !window.ResizeObserver) return;
  var pin = root.querySelector('.sv2-fad-pin'), track = root.querySelector('.sv2-fad-track'), board = root.querySelector('.sv2-fad-board');
  var cards = Array.prototype.slice.call(board.querySelectorAll('.sv2-fad-area'));
  var n = cards.length;
  if (!n) return;
  var opens = cards.map(function (c) { return c.querySelector('.sv2-fad-open'); });
  var dots = Array.prototype.slice.call(root.querySelectorAll('.sv2-fad-dots button'));
  var prevBtn = root.querySelector('[data-fad-nav="-1"]'), nextBtn = root.querySelector('[data-fad-nav="1"]');
  var countEl = root.querySelector('.sv2-fad-count b');
  var docEl = document.documentElement;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var pinned = !reduce;

  var active = 0, cw = 0, bw = 0, bh = 0, start = 0, stepPx = 1, lockUntil = 0, ticking = false, justDragged = false;
  var animating = false, dirty = false, anims = [], timers = [];
  var controls = root.querySelector('.sv2-fad-controls');
  var clamp = function (v, a, b) { return Math.min(Math.max(v, a), b); };

  /* == POSES (coverflow maths) ============================================= */
  var pose = function (x, y, z, ry, rz, sc) {
    return 'translate3d(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px,' + z + 'px) rotateY(' + ry + 'deg) rotateZ(' + rz + 'deg) scale(' + sc.toFixed(3) + ')';
  };
  var place = function () {
    cards.forEach(function (c, i) {
      var o = i - active, a = Math.abs(o), s = o < 0 ? -1 : o > 0 ? 1 : 0;
      var x = a === 0 ? 0 : s * (cw * 0.56 + (a - 1) * cw * 0.2);
      c.style.transform = pose(x, 0, -a * 150, -s * Math.min(a, 1) * 30, 0, 1 - Math.min(a, 3) * 0.05);
      c.style.opacity = a > 2 ? 0 : 1 - a * 0.22;
      c.style.zIndex = 10 - a;
      c.classList.toggle('active', a === 0);
      c.setAttribute('aria-hidden', a > 2 ? 'true' : 'false');
      var b = opens[i];
      b.tabIndex = a > 2 ? -1 : 0;
    });
    dots.forEach(function (d, i) { if (i === active) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current'); });
    countEl.textContent = active + 1;
    prevBtn.disabled = active === 0; nextBtn.disabled = active === n - 1;
    root.classList.add('is-ready');
  };

  /* == MEASURE (only from a frame after a ResizeObserver report) ============= */
  var measure = function () {
    cw = cards[0].offsetWidth; bw = board.offsetWidth; bh = board.offsetHeight;
    if (!pinned) return;
    var pinH = pin.offsetHeight;
    stepPx = Math.max(260, Math.round(pinH * 0.5));
    root.style.setProperty('--fad-h', (pinH + (n - 1) * stepPx) + 'px');
    var top = parseFloat(window.getComputedStyle(pin).top) || 0;
    start = root.getBoundingClientRect().top + window.scrollY - top;
  };
  var pending = false;
  var remeasure = function () {
    if (pending) return;
    if (animating) { dirty = true; return; }   /* a resize mid-intro waits until the intro has landed */
    pending = true;
    requestAnimationFrame(function () { pending = false; if (animating) { dirty = true; return; } measure(); place(); onScroll(); });
  };

  /* == INTRO (spin-in) ====================================================== */
  var tilts = [-3, 2, -2, 2.5, -1.5, 3];   /* small per-card rotateZ: a hand-placed feel */
  var gridPose = function (i, ry, k) {
    var s = Math.min(0.52, bw * 0.92 / 3 / cw), col = i % 3, row = Math.floor(i / 3);
    return pose((col - 1) * cw * s * 1.06, (row - 0.5) * bh * s * 1.08, 0, ry, tilts[i % 6], s * (k || 1));
  };
  var later2 = function (fn, ms) { timers.push(setTimeout(fn, ms)); };
  var showControls = function () { if (controls) controls.classList.add('show'); };
  var intro = function () {
    if (!cw) measure();
    animating = true;
    root.classList.add('ready', 'is-intro');
    place();   /* the resting state first: the last keyframe equals it exactly */
    anims = cards.map(function (c, i) {
      return c.animate([
        { offset: 0, transform: gridPose(i, -300, 0.75), opacity: 0, easing: 'cubic-bezier(.2,.75,.3,1)' },
        { offset: 0.5, transform: gridPose(i, 0), opacity: 1, easing: 'linear' },
        { offset: 0.6, transform: gridPose(i, 0), opacity: 1, easing: 'cubic-bezier(.6,0,.2,1.08)' },
        { offset: 1, transform: c.style.transform, opacity: c.style.opacity }
      ], { duration: 2400, delay: 120 + i * 90, fill: 'backwards' });
    });
    later2(function () { root.classList.remove('is-intro'); }, 1700);
    later2(showControls, 2100);
    Promise.all(anims.map(function (a) { return a.finished; })).then(function () {
      animating = false; root.classList.remove('is-intro'); showControls();
      if (dirty) { dirty = false; remeasure(); }
    }, function () { /* nothing else cancels the intro */ });
  };
  var begin = function () {
    if (!window.matchMedia || reduce || !cards[0].animate) { root.classList.add('ready'); place(); showControls(); return; }
    Promise.race([document.fonts && document.fonts.ready, new Promise(function (r) { setTimeout(r, 900); })]).then(function () {
      measure(); intro();
    });
  };

  /* == ACTIVE INDEX ======================================================== */
  var nearSection = function () { var y = window.scrollY, vh = docEl.clientHeight; return y > start - vh && y < start + (n - 1) * stepPx + vh; };
  var setActive = function (i, fromScroll) {
    if (animating) return;
    i = clamp(i, 0, n - 1);
    if (i !== active) { active = i; place(); }
    if (fromScroll || !pinned || !nearSection()) return;
    lockUntil = performance.now() + 900;
    window.scrollTo({ top: Math.round(start + i * stepPx), behavior: 'smooth' });
  };
  var onScroll = function () {
    ticking = false;
    if (!pinned || animating || performance.now() < lockUntil) return;
    var idx = clamp(Math.round((window.scrollY - start) / stepPx), 0, n - 1);
    if (idx !== active) setActive(idx, true);
  };
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });

  /* == CONTROLS ============================================================ */
  prevBtn.addEventListener('click', function () { setActive(active - 1); });
  nextBtn.addEventListener('click', function () { setActive(active + 1); });
  dots.forEach(function (d, i) { d.addEventListener('click', function () { setActive(i); }); });

  /* swipe / drag on the track: past 8 px it is a drag, past 50 px on release it moves one card */
  var x0 = 0, y0 = 0, dragging = false, down = false;
  track.addEventListener('pointerdown', function (e) {
    if (animating || (e.pointerType === 'mouse' && e.button !== 0)) return;
    down = true; dragging = false; x0 = e.clientX; y0 = e.clientY;
  });
  window.addEventListener('pointermove', function (e) {
    if (!down) return;
    if (!dragging && Math.abs(e.clientX - x0) > 8 && Math.abs(e.clientX - x0) > Math.abs(e.clientY - y0)) { dragging = true; track.classList.add('is-drag'); }
  });
  var endDrag = function (e, cancelled) {
    if (!down) return;
    down = false; track.classList.remove('is-drag');
    if (dragging) {
      justDragged = true; setTimeout(function () { justDragged = false; }, 0);
      var dx = e.clientX - x0;
      if (!cancelled && Math.abs(dx) > 50) setActive(active + (dx < 0 ? 1 : -1));
    }
    dragging = false;
  };
  window.addEventListener('pointerup', function (e) { endDrag(e, false); });
  window.addEventListener('pointercancel', function (e) { endDrag(e, true); });

  /* keyboard: arrows on the track move one card and focus it; focusing an inactive card (Tab) centres it */
  track.addEventListener('keydown', function (e) {
    if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
    e.preventDefault();
    setActive(active + (e.key === 'ArrowRight' ? 1 : -1));
    opens[active].focus({ preventScroll: true });
  });
  opens.forEach(function (b, i) { b.addEventListener('focus', function () { if (i !== active && !down) setActive(i); }); });

  /* click: a card comes to the centre */
  board.addEventListener("click", function (e) {
    if (animating) return;
    if (justDragged) { e.preventDefault(); e.stopPropagation(); return; }
    var card = e.target.closest(".sv2-fad-area");
    if (card) setActive(cards.indexOf(card));
  });

  /* == START =============================================================== */
  /* The first placement happens in the frame after the first ResizeObserver report. */
  root.classList.add('is-js', 'is-slider'); if (pinned) root.classList.add('is-pinned'); else root.classList.add('is-still');
  var resizeTimer = 0, first = true;
  var later = function () { clearTimeout(resizeTimer); resizeTimer = setTimeout(remeasure, 120); };
  new ResizeObserver(function () { if (first) { first = false; remeasure(); } else later(); }).observe(track);
  if (pinned) new ResizeObserver(later).observe(pin);
  window.addEventListener('load', remeasure);

  /* the intro starts once, when the stage first comes into view (it sits far down the page) */
  if (window.IntersectionObserver) {
    var io = new IntersectionObserver(function (es) {
      if (es.some(function (en) { return en.isIntersecting; })) { io.disconnect(); begin(); }
    }, { threshold: 0.35 });
    io.observe(pin);
  } else begin();
})();
