/* ==========================================================================
   HOME HERO FORM -> MODAL (home page only).
   Once TRIGGER_AT of the page height is scrolled the hero enquiry card opens once as a modal that zooms out of the middle of the screen
   (desktop and phones). The close button zooms it back. The page keeps scrolling behind the modal (owner: no scroll lock).
   The SAME card element is moved (never copied), so the form code in home-v2.js (validation, phone widget, thank-you panel, tracking)
   keeps working. Closing means no more automatic popup for this browser session.
   The scroll position is read only while scrolling, never at start-up.
   ========================================================================== */
(function () {
  'use strict';
  var root = document.getElementById('hv2');
  var slot = document.getElementById('hv2-form');
  var card = slot && slot.querySelector('.hv2-form-card');
  if (!root || !card) return;

  var KEY = 'hv2-form-modal-closed';
  var TRIGGER_AT = 0.10;       /* opens by itself once this share of the whole page height is scrolled */
  var OPEN_MS = 1200;         /* length of the zoom */
  var SMALL = 'scale(.2)';    /* where the zoom starts (and ends on close), at the centre of the screen */
  var EASE = 'cubic-bezier(.45, 0, .25, 1)';   /* starts gently: the zoom is visible from small to full size */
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

  var state = 'shut';   /* shut | open | closing */
  var opener = null, frozen = [];

  /* everything outside the modal becomes inert: no click, no Tab, no screen-reader access while it is open */
  var freeze = function () {
    for (var node = modal; node && node !== docEl; node = node.parentNode) {
      Array.prototype.forEach.call(node.parentNode.children, function (sib) {
        if (sib !== node && sib.nodeName !== 'SCRIPT' && sib.nodeName !== 'STYLE' && !sib.inert) { sib.inert = true; frozen.push(sib); }
      });
    }
  };
  var thaw = function () { frozen.forEach(function (el) { el.inert = false; }); frozen = []; };

  var animate = function (el, frames, ms) {
    if (reduceMotion || !el.animate) return null;
    return el.animate(frames, { duration: ms, easing: EASE, fill: 'both' });
  };
  var running = [];
  var stopAnimations = function () { running.forEach(function (a) { if (a) a.cancel(); }); running = []; };

  /* move the card out of the hero into the (about to animate) modal */
  var mount = function () {
    var width = card.offsetWidth;
    slot.style.minHeight = slot.offsetHeight + 'px';   /* the hero keeps its shape while the card is away */
    if (desktop.matches) box.style.width = Math.round(Math.min(Math.max(width, 420), 520)) + 'px';
    card.classList.add('is-in');                       /* outside the hero the "not yet revealed" styles must not hide it */
    card.style.transform = '';
    body.appendChild(card);
    modal.hidden = false;
  };

  /* zooms out of the middle of the screen (the automatic popup, a link to the form) */
  var open = function (trigger) {
    if (state !== 'shut') return;
    state = 'open';
    armed = false;
    window.removeEventListener('scroll', onScroll);
    opener = trigger || null;
    mount();
    freeze();
    running = [
      animate(box, [{ transform: SMALL, opacity: 0 }, { transform: 'none', opacity: 1 }], OPEN_MS),
      animate(back, [{ opacity: 0 }, { opacity: 1 }], OPEN_MS)
    ];
    box.focus({ preventScroll: true });   /* not a field: no keyboard popping up on phones */
  };

  var finish = function () {
    stopAnimations();
    var refocus = card.contains(document.activeElement) || modal.contains(document.activeElement);
    slot.appendChild(card);
    slot.style.minHeight = '';
    box.style.width = '';
    modal.hidden = true;
    thaw();
    state = 'shut';
    if (refocus && opener && opener.focus) opener.focus({ preventScroll: true });
    else if (refocus && document.activeElement.blur) document.activeElement.blur();
    opener = null;
  };

  var close = function () {
    if (state !== 'open') return;
    state = 'closing';
    try { sessionStorage.setItem(KEY, '1'); } catch (e) {}

    stopAnimations();
    var move = animate(box, [{ transform: 'none', opacity: 1 }, { transform: SMALL, opacity: 0 }], 350);
    running = [move, animate(back, [{ opacity: 1 }, { opacity: 0 }], 350)];
    if (move) { move.onfinish = finish; setTimeout(function () { if (state === 'closing') finish(); }, 600); }
    else finish();
  };

  /* == OPENING BY ITSELF ===================================================================================== */
  var armed = !closed && !window.location.hash, quietUntil = 0;

  /* the visitor is using the form, has sent it, jumped to a section, or another popup is up: leave the page alone */
  var busy = function () {
    return performance.now() < quietUntil || slot.contains(document.activeElement) || !!card.querySelector('.hv2-sent') || !!document.querySelector('.modal.show');
  };
  var pageHeight = 0;   /* reported by the observer, so nothing forces a layout */
  if (armed && 'ResizeObserver' in window) {
    new ResizeObserver(function (entries) { pageHeight = entries[0].contentRect.height; }).observe(document.body);
  }
  var onScroll = function () {
    if (armed && window.scrollY >= (pageHeight || docEl.scrollHeight) * TRIGGER_AT && !busy()) open(null);
  };
  if (armed) window.addEventListener('scroll', onScroll, { passive: true });

  /* == CLICKS AND KEYS (window capture: runs before the document handlers of home-motion-v2.js) ============= */
  window.addEventListener('click', function (e) {
    if (!e.target.closest) return;
    if (state === 'open' && (e.target === back || e.target.closest('.hfm-x'))) { e.preventDefault(); close(); return; }
    var link = e.target.closest('[data-scrollto], a[href*="#"]');
    if (!link || modal.contains(link)) return;
    var toForm = link.getAttribute('data-scrollto') === '#hv2-form' || link.getAttribute('href') === '#hv2-form';
    /* a jump (to another section, or to the form on phones, which keep the normal jump) is not the visitor scrolling */
    if (!toForm || !desktop.matches) { quietUntil = performance.now() + 1500; return; }
    e.preventDefault();
    e.stopPropagation();
    open(link);
  }, true);

  document.addEventListener('keydown', function (e) {
    if (state !== 'open') return;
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
})();
