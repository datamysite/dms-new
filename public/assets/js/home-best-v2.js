/* ==========================================================================
   HOME "BEST SOLUTIONS": the Abu Dhabi flyers areas intro (service-areas-v2.js) on the original layout.
   First time the section is on screen: the three tiles spin in (rotateY, small tilt) as a cluster in the middle of the grid,
   hold flat for a moment, then travel to their own places in the normal grid. Nothing else changes.
   The tiles are hidden only once this script runs (the section is far below the first screen).
   Reduced motion / no Web Animations / no IntersectionObserver: the plain grid.
   ========================================================================== */
(function () {
  'use strict';
  var grid = document.querySelector('.hv2-best');
  if (!grid || !window.IntersectionObserver || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var tiles = Array.prototype.slice.call(grid.children);
  if (!tiles.length || !tiles[0].animate) return;
  var tilts = [-3, 2, -2];
  grid.classList.add('is-spin');

  var play = function () {
    var g = grid.getBoundingClientRect(), gx = g.left + g.width / 2, gy = g.top + g.height / 2;
    var narrow = g.width < 700, spread = Math.min(150, g.width * 0.16);
    var cluster = function (r, i, ry, sc) {
      var dx = gx - (r.left + r.width / 2) + (narrow ? 0 : (i - 1) * spread), dy = gy - (r.top + r.height / 2) + (narrow ? (i - 1) * 26 : 0);
      return 'perspective(1300px) translate3d(' + dx.toFixed(1) + 'px,' + dy.toFixed(1) + 'px,0) rotateY(' + ry + 'deg) rotateZ(' + tilts[i % 3] + 'deg) scale(' + sc + ')';
    };
    var rects = tiles.map(function (t) { return t.getBoundingClientRect(); });
    grid.classList.add('is-in');   /* tiles are visible again; each animation starts at opacity 0 (fill: backwards) */
    tiles.forEach(function (t, i) {
      var r = rects[i], sc = narrow ? 0.5 : 0.42;
      t.animate([
        { offset: 0, transform: cluster(r, i, -300, sc * 0.75), opacity: 0, easing: 'cubic-bezier(.2,.75,.3,1)' },
        { offset: 0.45, transform: cluster(r, i, 0, sc), opacity: 1, easing: 'linear' },
        { offset: 0.55, transform: cluster(r, i, 0, sc), opacity: 1, easing: 'cubic-bezier(.6,0,.2,1.08)' },
        { offset: 1, transform: 'perspective(1300px) translate3d(0,0,0) rotateY(0deg) rotateZ(0deg) scale(1)', opacity: 1 }
      ], { duration: 2400, delay: 120 + i * 110, fill: 'backwards' });
    });
  };

  var io = new IntersectionObserver(function (es) {
    if (!es.some(function (e) { return e.isIntersecting; })) return;
    io.disconnect();
    /* measure with the tiles in their normal place (is-spin hides them with opacity only, so layout is real) */
    play();
  }, { threshold: 0.35 });
  io.observe(grid);
})();
