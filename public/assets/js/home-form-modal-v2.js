/* ==========================================================================
   HOME HERO FORM -> MODAL (home page only).
   Desktop (>= 992px): as the section after the hero comes into view, the hero enquiry card travels to the middle of the screen as a
   modal. The travel FOLLOWS THE SCROLL (scroll on: it advances; scroll back: it returns) and ends at DOCK. Once the visitor uses the
   form it stays put. The close button glides it back. The page keeps scrolling behind the modal (owner: no scroll lock).
   Below 992px: nothing opens by itself; a "Free consultation" button appears once the form has scrolled away and opens it as a bottom sheet.
   The SAME card element is moved (never copied), so the form code in home-v2.js (validation, phone widget, thank-you panel, tracking)
   keeps working. Closing means no more automatic popup for this browser session.
   Layout is read only while scrolling, opening or closing, never at start-up.
   ========================================================================== */
(function () {
  'use strict';
  var root = document.getElementById('hv2');
  var slot = document.getElementById('hv2-form');
  var card = slot && slot.querySelector('.hv2-form-card');
  if (!root || !card) return;

  var KEY = 'hv2-form-modal-closed';
  var EASE = 'cubic-bezier(.22, 1, .36, 1)';
  var docEl = document.documentElement;
  var desktop = window.matchMedia('(min-width: 992px)');
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* closed stays closed for the browser session (this tab, until it is closed; reloads keep it) */
  var closed = false;
  try { closed = sessionStorage.getItem(KEY) === '1'; } catch (e) {}

  /* == MARKUP (outside the hero: the hero clips its content, and home-motion-v2.js pins and hides it) ====== */
  var modal = document.createElement('div');
  modal.className = 'hfm';
  modal.hidden = true;
  modal.innerHTML = '<div class="hfm-back"></div>' +
    '<div class="hfm-box" role="dialog" aria-modal="true" aria-label="Get a free consultation" tabindex="-1">' +
    '<button type="button" class="hfm-x" aria-label="Close"><i class="bi bi-x-lg" aria-hidden="true"></i></button>' +
    '<div class="hfm-body"></div></div>';
  root.appendChild(modal);
  var back = modal.querySelector('.hfm-back'), box = modal.querySelector('.hfm-box'), body = modal.querySelector('.hfm-body');

  var pill = document.createElement('button');
  pill.type = 'button';
  pill.className = 'hfm-pill';
  pill.setAttribute('aria-haspopup', 'dialog');
  pill.innerHTML = '<i class="bi bi-chat-dots" aria-hidden="true"></i> Free consultation';
  root.appendChild(pill);

  var x = modal.querySelector('.hfm-x');
  var state = 'shut';   /* shut | scrub (following the scroll) | open (stays put) | closing */
  var opener = null, frozen = [], docked = false, progress = 0, frameId = 0;

  /* everything outside the modal becomes inert: no click, no Tab, no screen-reader access while it is open */
  var freeze = function () {
    for (var node = modal; node && node !== docEl; node = node.parentNode) {
      Array.prototype.forEach.call(node.parentNode.children, function (sib) {
        if (sib !== node && sib.nodeName !== 'SCRIPT' && sib.nodeName !== 'STYLE' && !sib.inert) { sib.inert = true; frozen.push(sib); }
      });
    }
  };
  var thaw = function () { frozen.forEach(function (el) { el.inert = false; }); frozen = []; };

  /* where the box rests (offsets ignore its transform) */
  var rest = function () { return { left: box.offsetLeft, top: box.offsetTop, width: box.offsetWidth }; };
  /* the transform that puts the box (resting at `to`) over the card's hero place (`from`); e = 0 there, 1 = at rest */
  var over = function (from, to, e) {
    var k = 1 - (e || 0), s = from.width / to.width;
    return 'translate(' + ((from.left - to.left) * k).toFixed(1) + 'px,' + ((from.top - to.top) * k).toFixed(1) + 'px) scale(' + (1 + (s - 1) * k).toFixed(4) + ')';
  };
  var animate = function (el, frames, ms) {
    if (reduceMotion || !el.animate) return null;
    return el.animate(frames, { duration: ms, easing: EASE, fill: 'both' });
  };
  var running = [];
  var stopAnimations = function () { running.forEach(function (a) { if (a) a.cancel(); }); running = []; };

  /* The hero is pinned while the next section slides over it, so that section's top says how far the visitor has gone. */
  var next = document.getElementById('hv2-clients');
  var DOCK = 0.75;   /* the modal is in place when the next section's top reaches 75% of the screen height ... */
  var TRAVEL = 220;  /* ... and starts its way this many scrolled pixels earlier */
  var heroOnScreen = function () { return !!next && next.getBoundingClientRect().top > window.innerHeight * 0.4; };

  /* move the card out of the hero into the (still invisible or about to animate) modal */
  var mount = function () {
    var width = card.offsetWidth;
    slot.style.minHeight = slot.offsetHeight + 'px';   /* the hero keeps its shape while the card is away */
    if (desktop.matches) box.style.width = Math.round(Math.min(Math.max(width, 420), 520)) + 'px';
    card.classList.add('is-in');                       /* outside the hero the "not yet revealed" styles must not hide it */
    card.style.transform = '';
    body.appendChild(card);
    modal.hidden = false;
  };

  /* open with its own animation (a button click, the phone sheet, reduced motion) */
  var open = function (trigger) {
    if (state !== 'shut') return;
    var fly = desktop.matches && heroOnScreen();
    var from = card.getBoundingClientRect();
    state = 'open';
    opener = trigger || null;
    mount();
    freeze();

    var start = fly ? { transform: over(from, rest()), opacity: 1 }
      : { transform: desktop.matches ? 'translateY(28px)' : 'translateY(100%)', opacity: 0 };
    running = [
      animate(box, [start, { transform: 'none', opacity: 1 }], 600),
      animate(back, [{ opacity: 0 }, { opacity: 1 }], 450)
    ];
    box.focus({ preventScroll: true });   /* not a field: no keyboard popping up on phones */
  };

  var finish = function () {
    stopAnimations();
    if (frameId) cancelAnimationFrame(frameId);
    frameId = 0; progress = 0; docked = false;
    var refocus = card.contains(document.activeElement) || modal.contains(document.activeElement);
    slot.appendChild(card);
    slot.style.minHeight = '';
    box.style.width = box.style.transform = box.style.pointerEvents = '';
    modal.style.pointerEvents = back.style.opacity = x.style.opacity = '';
    modal.hidden = true;
    thaw();
    state = 'shut';
    if (refocus && opener && opener.focus) opener.focus({ preventScroll: true });
    else if (refocus && document.activeElement.blur) document.activeElement.blur();
    opener = null;
  };

  var close = function () {
    if (state !== 'open' && state !== 'scrub') return;
    state = 'closing';
    armed = false;
    if (frameId) cancelAnimationFrame(frameId);
    try { sessionStorage.setItem(KEY, '1'); } catch (e) {}

    var fly = desktop.matches && heroOnScreen();
    var shown = back.style.opacity || 1;
    stopAnimations();
    var end = fly ? { transform: over(slot.getBoundingClientRect(), rest()), opacity: 1 }
      : { transform: desktop.matches ? 'translateY(28px)' : 'translateY(100%)', opacity: 0 };
    var move = animate(box, [{ transform: box.style.transform || 'none', opacity: 1 }, end], 450);
    running = [move, animate(back, [{ opacity: shown }, { opacity: 0 }], 450)];
    if (move) { move.onfinish = finish; setTimeout(function () { if (state === 'closing') finish(); }, 700); }
    else finish();
  };

  /* == FOLLOWING THE SCROLL (desktop) ======================================================================== */
  var armed = !closed && !window.location.hash, quietUntil = 0;

  var target = function () {
    var top = next.getBoundingClientRect().top;
    /* a top already above the screen before we started is a restored position or a long jump, not an arrival from the hero */
    if (state === 'shut' && top <= 0) return 0;
    var p = (window.innerHeight * DOCK + TRAVEL - top) / TRAVEL;
    return Math.max(0, Math.min(1, p, window.scrollY / TRAVEL));   /* a tall screen still starts from nothing */
  };
  /* the visitor is using the form, has sent it, or another popup is up: leave the page alone */
  var busy = function () {
    return performance.now() < quietUntil || slot.contains(document.activeElement) || !!card.querySelector('.hv2-sent') || !!document.querySelector('.modal.show');
  };
  var paint = function () {
    var e = progress * progress * (3 - 2 * progress);
    box.style.transform = progress < 1 ? over(slot.getBoundingClientRect(), rest(), e) : '';
    back.style.opacity = x.style.opacity = e.toFixed(3);
  };
  /* in place: only now is it a real dialog (page behind blocked for clicks and Tab) */
  var setDocked = function (on) {
    docked = on;
    modal.style.pointerEvents = on ? '' : 'none';
    if (on) { freeze(); box.focus({ preventScroll: true }); }
    else { thaw(); if (document.activeElement === box) box.blur(); }
  };
  var frame = function () {
    frameId = 0;
    if (!desktop.matches || (state !== 'scrub' && !(state === 'shut' && armed))) return;
    var t = target();
    if (state === 'shut') {
      if (t <= 0 || busy()) return;
      if (reduceMotion) { if (t >= 1) { armed = false; open(null); } return; }
      state = 'scrub';
      mount();
      box.style.pointerEvents = 'auto';
      setDocked(false);
    }
    progress += (t - progress) * 0.16;   /* eases after the scroll, so a mouse-wheel notch does not jump */
    if (Math.abs(t - progress) < 0.004) progress = t;
    if (progress <= 0 && t <= 0) { finish(); return; }   /* scrolled back up: the card is home again */
    if (docked && progress < 1) setDocked(false);
    paint();
    if (!docked && progress >= 1) setDocked(true);
    if (progress !== t) follow();
  };
  var follow = function () { if (!frameId) frameId = requestAnimationFrame(frame); };
  if (armed && next) {
    window.addEventListener('scroll', follow, { passive: true });
    window.addEventListener('resize', follow);
  }

  /* the visitor starts using the form: it stops following the scroll and stays until closed */
  card.addEventListener('focusin', function () {
    if (state !== 'scrub') return;
    state = 'open';
    armed = false;
    progress = 1;
    paint();
    if (!docked) setDocked(true);
  });

  /* == CLICKS AND KEYS (window capture: runs before the document handlers of home-motion-v2.js) ============= */
  window.addEventListener('click', function (e) {
    if (!e.target.closest) return;
    if ((state === 'open' || state === 'scrub') && (e.target === back || e.target.closest('.hfm-x'))) { e.preventDefault(); close(); return; }
    var link = e.target.closest('[data-scrollto], a[href*="#"]');
    if (!link || modal.contains(link)) return;
    var toForm = link.getAttribute('data-scrollto') === '#hv2-form' || link.getAttribute('href') === '#hv2-form';
    if (!toForm) { quietUntil = performance.now() + 1500; return; }   /* a jump to another section is not the visitor scrolling */
    if (!desktop.matches) return;                                     /* phones keep the normal jump to the form */
    e.preventDefault();
    e.stopPropagation();
    armed = false;
    open(link);
  }, true);

  pill.addEventListener('click', function () { open(pill); });

  document.addEventListener('keydown', function (e) {
    if (state !== 'open' && !docked) return;
    if (state === 'closing') return;
    if (e.key === 'Escape') {
      if (!card.querySelector('.iti__dropdown-content:not(.iti__hide)')) close();   /* Esc first closes the country list */
      return;
    }
    if (e.key !== 'Tab') return;
    var f = Array.prototype.filter.call(box.querySelectorAll('a[href], button:not([disabled]), input:not([type="hidden"]), textarea, [tabindex]:not([tabindex="-1"])'),
      function (el) { return el.offsetParent !== null; });
    if (!f.length) return;
    var first = f[0], last = f[f.length - 1];
    if (e.shiftKey && (document.activeElement === first || document.activeElement === box)) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  });

  /* rotating a tablet across the breakpoint: put everything back */
  var onBreakpoint = function () { if (state !== 'shut') finish(); };
  if (desktop.addEventListener) desktop.addEventListener('change', onBreakpoint);

  /* == PHONE BUTTON: shown once the form is out of view (CSS hides it on desktop) ==============================
     The hero stays pinned while the next sections slide over it (home-motion-v2.js), so the form itself never "leaves" the screen:
     the bands under the hero are watched instead. The root is everything above the top of the screen, so a long jump is seen too. */
  var after = root.querySelector('.hv2-bands');
  if (after && 'IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      pill.classList.toggle('is-on', entries[entries.length - 1].isIntersecting);
    }, { rootMargin: '1000000px 0px -100% 0px' }).observe(after);
  }
})();
