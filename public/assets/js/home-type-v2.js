/* ==========================================================================
   HOME HERO TYPING: the H1 is typed out letter by letter with a coral caret (home page only).
   Waits until home-v2.js has split the heading into words and the loader curtain has lifted, then hides the letters (visibility,
   so the heading keeps its full size: no layout shift) and reveals them in time order. The H1 has an aria-label with the full text,
   the word spans are aria-hidden: screen readers read the whole heading at once. Reduced motion: no typing.
   ========================================================================== */
(function () {
  'use strict';
  var h1 = document.querySelector('#hv2-hero .hv2-hero-title');
  if (!h1 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var html = document.documentElement, SPEED = 48, started = false;

  var run = function () {
    if (started) return;
    var words = h1.querySelectorAll('.hv2-w > span');
    if (!words.length || html.classList.contains('hv2-loading')) return;
    started = true;
    var chars = [];
    Array.prototype.forEach.call(words, function (w) {
      var text = w.textContent;
      w.textContent = '';
      for (var i = 0; i < text.length; i++) {
        var c = document.createElement('span');
        c.className = 'hv2-ch'; c.textContent = text.charAt(i);
        w.appendChild(c); chars.push(c);
      }
    });
    h1.classList.add('is-typing');
    var t0 = 0, shown = 0, cur = null;
    var step = function (now) {
      if (!t0) t0 = now;
      var n = Math.min(chars.length, Math.floor((now - t0 - 250) / SPEED) + 1);
      if (n > shown) {
        if (cur) cur.classList.remove('is-cur');
        for (; shown < n; shown++) chars[shown].classList.add('on');
        cur = chars[n - 1]; cur.classList.add('is-cur');
      }
      if (shown < chars.length) requestAnimationFrame(step);
      else setTimeout(function () { if (cur) cur.classList.remove('is-cur'); h1.classList.remove('is-typing'); }, 1600);
    };
    requestAnimationFrame(step);
  };

  /* the words appear when home-v2.js splits the heading; the curtain lifts when html loses .hv2-loading */
  var mo = new MutationObserver(function () { run(); if (started) mo.disconnect(); });
  mo.observe(h1, { childList: true, subtree: true });
  mo.observe(html, { attributes: true, attributeFilter: ['class'] });
  run();
})();
