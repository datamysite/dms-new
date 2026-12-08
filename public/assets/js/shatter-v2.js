/* ==========================================================================
   SHATTER V2 — glass-break click effect for the home "Best Solutions" cards
   Used only by resources/views/web/home-v2.blade.php (#hv2-best-solutions).
   --------------------------------------------------------------------------
   Click/tap on a card: radial cracks at the touch point (0-100 ms), the card
   breaks into ~20-30 clip-path shards (DOM clones, so they look exactly like
   the card) that burst, tumble and fall (100-650 ms), then the link opens.
   From ~430 ms the branded loader curtain slides up and stays while the next
   page loads (the target is prefetched on click).
   Start-up only adds listeners: no layout reads until a click.
   Skipped (normal navigation): reduced motion, modified/middle clicks,
   target=_blank, no clip-path support, pointer dragged > 10 px.
   ========================================================================== */
(function () {
  'use strict';

  var sec = document.getElementById('hv2-best-solutions');
  if (!sec) return;

  var CARD = 'a.hv2-tile--feature';
  var CRACK_MS = 100, TOTAL_MS = 650, FADE_FROM = 450, CURTAIN_MS = 430, GRAVITY = 2400;
  var SVGNS = 'http://www.w3.org/2000/svg';
  var busy = false, active = null, navTimer = 0, safeTimer = 0, rafId = 0;
  var down = null;

  var canClip = !!(window.CSS && CSS.supports && (CSS.supports('clip-path', 'polygon(0 0,1px 0,0 1px)') || CSS.supports('-webkit-clip-path', 'polygon(0 0,1px 0,0 1px)')));
  var reduced = function () { return !!(window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches); };
  var rnd = function (a, b) { return a + Math.random() * (b - a); };

  /* tap vs drag: remember where the pointer went down */
  sec.addEventListener('pointerdown', function (e) { down = { x: e.clientX, y: e.clientY, id: e.pointerId }; }, { passive: true });

  /* == geometry (pure math, card-local px) ================================ */
  /* distance from (ix,iy) along (dx,dy) to the card edge */
  var toEdge = function (ix, iy, dx, dy, w, h) {
    var t = Infinity;
    if (dx > 1e-6) t = Math.min(t, (w - ix) / dx); else if (dx < -1e-6) t = Math.min(t, -ix / dx);
    if (dy > 1e-6) t = Math.min(t, (h - iy) / dy); else if (dy < -1e-6) t = Math.min(t, -iy / dy);
    return t === Infinity ? 0 : t;
  };
  var norm = function (a) { a %= Math.PI * 2; return a < 0 ? a + Math.PI * 2 : a; };

  var buildShards = function (w, h, ix, iy) {
    var n = 7, base = rnd(0, Math.PI * 2), rays = [], i, k;
    for (i = 0; i < n; i++) {
      var a = norm(base + (i + rnd(-0.32, 0.32)) * (Math.PI * 2 / n));
      var dx = Math.cos(a), dy = Math.sin(a), len = toEdge(ix, iy, dx, dy, w, h);
      var j1 = rnd(-1, 1) * len * 0.05, j2 = rnd(-1, 1) * len * 0.06;   /* perpendicular jitter: irregular rings */
      var r1 = len * rnd(0.26, 0.4), r2 = len * rnd(0.6, 0.76);
      rays.push({
        a: a, len: len,
        p1: [ix + dx * r1 - dy * j1, iy + dy * r1 + dx * j1],
        p2: [ix + dx * r2 - dy * j2, iy + dy * r2 + dx * j2],
        hit: [ix + dx * len, iy + dy * len]
      });
    }
    rays.sort(function (p, q) { return p.a - q.a; });
    var corners = [[0, 0], [w, 0], [w, h], [0, h]].map(function (c) { return { p: c, a: norm(Math.atan2(c[1] - iy, c[0] - ix)) }; });
    var polys = [], imp = [ix, iy];
    for (i = 0; i < n; i++) {
      var r = rays[i], s = rays[(i + 1) % n];
      var span = norm(s.a - r.a);
      polys.push([imp, r.p1, s.p1]);                                   /* centre triangle */
      if (span > 0.85) { polys.push([r.p1, r.p2, s.p2]); polys.push([r.p1, s.p2, s.p1]); }   /* wide wedge: split the ring quad */
      else polys.push([r.p1, r.p2, s.p2, s.p1]);
      var outer = [r.p2, r.hit];                                       /* outer piece: edge hits + any corner inside the wedge */
      var cs = corners.filter(function (c) { return norm(c.a - r.a) > 0 && norm(c.a - r.a) < span; })
        .sort(function (p, q) { return norm(p.a - r.a) - norm(q.a - r.a); });
      for (k = 0; k < cs.length; k++) outer.push(cs[k].p);
      outer.push(s.hit, s.p2);
      if (cs.length && span > 1.1) {                                   /* big corner piece: cut it once more so pieces stay glass-sized */
        var mid = cs[0].p;
        polys.push([r.p2, r.hit].concat(cs.slice(0, 1).map(function (c) { return c.p; })));
        polys.push([r.p2, mid].concat(cs.slice(1).map(function (c) { return c.p; })).concat([s.hit, s.p2]));
      } else polys.push(outer);
    }
    return polys.map(function (pts) {
      var cx = 0, cy = 0;
      pts.forEach(function (p) { cx += p[0]; cy += p[1]; });
      return { pts: pts, cx: cx / pts.length, cy: cy / pts.length };
    });
  };

  var ptsAttr = function (pts) { return pts.map(function (p) { return p[0].toFixed(1) + ',' + p[1].toFixed(1); }).join(' '); };
  var svgEl = function (tag, attrs) { var el = document.createElementNS(SVGNS, tag); for (var k in attrs) el.setAttribute(k, attrs[k]); return el; };

  /* == phase 1: cracks ===================================================== */
  var drawCracks = function (layer, w, h, ix, iy, shards) {
    var svg = svgEl('svg', { 'class': 'hv2-cracks', viewBox: '0 0 ' + w + ' ' + h, width: w, height: h, 'aria-hidden': 'true' });
    var seen = {};
    shards.forEach(function (s) {
      for (var i = 0; i < s.pts.length; i++) {
        var p = s.pts[i], q = s.pts[(i + 1) % s.pts.length];
        var onEdge = function (pt) { return pt[0] <= 0.5 || pt[1] <= 0.5 || pt[0] >= w - 0.5 || pt[1] >= h - 0.5; };
        if (onEdge(p) && onEdge(q)) continue;                          /* card border, not a crack */
        var key = [p, q].map(function (z) { return z[0].toFixed(0) + ':' + z[1].toFixed(0); }).sort().join('|');
        if (seen[key]) continue; seen[key] = 1;
        /* a slightly kinked line reads as a crack, a straight one as a drawing */
        var mx = (p[0] + q[0]) / 2 + rnd(-4, 4), my = (p[1] + q[1]) / 2 + rnd(-4, 4);
        var d = Math.hypot(p[0] - ix, p[1] - iy) + Math.hypot(q[0] - ix, q[1] - iy);
        svg.appendChild(svgEl('polyline', {
          points: ptsAttr([p, [mx, my], q]), pathLength: '1',
          style: '--d:' + Math.min(70, d / 18).toFixed(0) + 'ms;stroke-width:' + (d < 260 ? 1.8 : 1.1)
        }));
      }
    });
    svg.appendChild(svgEl('circle', { 'class': 'hv2-crack-core', cx: ix, cy: iy, r: 7 }));
    layer.appendChild(svg);
    var flash = document.createElement('span');
    flash.className = 'hv2-crack-flash';
    flash.style.left = ix + 'px'; flash.style.top = iy + 'px';
    layer.appendChild(flash);
  };

  /* == phase 2: shards ===================================================== */
  var cleanClone = function (card, w, h) {
    var c = card.cloneNode(true);
    c.removeAttribute('href'); c.removeAttribute('id');
    c.removeAttribute('data-reveal'); c.removeAttribute('data-delay'); c.removeAttribute('data-distort');
    c.classList.remove('is-distorting', 'is-shattering');
    c.setAttribute('tabindex', '-1');
    c.style.cssText = 'position:absolute;left:0;top:0;margin:0;width:' + w + 'px;height:' + h + 'px;min-height:0;transform:none;translate:none;scale:none;opacity:1;filter:none';
    Array.prototype.forEach.call(c.querySelectorAll('[id]'), function (el) { el.removeAttribute('id'); });
    Array.prototype.forEach.call(c.querySelectorAll('img'), function (img) { img.loading = 'eager'; });
    return c;
  };

  var shatter = function (card, layer, w, h, ix, iy, shards) {
    var pieces = [];
    var defs = svgEl('svg', { width: 0, height: 0, 'aria-hidden': 'true', style: 'position:absolute' });
    var gid = 'hv2-glint-' + Date.now();
    var grad = svgEl('linearGradient', { id: gid, x1: '0', y1: '0', x2: '1', y2: '1' });
    grad.appendChild(svgEl('stop', { offset: '0', 'stop-color': '#fff', 'stop-opacity': '.55' }));
    grad.appendChild(svgEl('stop', { offset: '.45', 'stop-color': '#fff', 'stop-opacity': '0' }));
    grad.appendChild(svgEl('stop', { offset: '1', 'stop-color': '#fff', 'stop-opacity': '.18' }));
    defs.appendChild(grad);
    layer.appendChild(defs);

    var frag = document.createDocumentFragment();
    shards.forEach(function (s) {
      var wrap = document.createElement('div');
      wrap.className = 'hv2-shard';
      var poly = 'polygon(' + s.pts.map(function (p) { return p[0].toFixed(1) + 'px ' + p[1].toFixed(1) + 'px'; }).join(',') + ')';
      wrap.style.clipPath = poly; wrap.style.webkitClipPath = poly;
      wrap.style.transformOrigin = s.cx.toFixed(1) + 'px ' + s.cy.toFixed(1) + 'px';
      wrap.appendChild(cleanClone(card, w, h));
      var edge = svgEl('svg', { 'class': 'hv2-shard-edge', viewBox: '0 0 ' + w + ' ' + h, width: w, height: h, 'aria-hidden': 'true' });
      var sheen = svgEl('polygon', { points: ptsAttr(s.pts), fill: 'url(#' + gid + ')', 'class': 'hv2-shard-sheen' });
      edge.appendChild(sheen);
      edge.appendChild(svgEl('polygon', { points: ptsAttr(s.pts), 'class': 'hv2-shard-line' }));
      wrap.appendChild(edge);
      frag.appendChild(wrap);

      /* burst away from the impact, faster near it, with an upward kick; gravity takes over */
      var dx = s.cx - ix, dy = s.cy - iy, dist = Math.hypot(dx, dy) || 1;
      var near = 1 - Math.min(1, dist / Math.max(w, h));
      var speed = rnd(260, 520) + near * 520;
      pieces.push({
        el: wrap, sheen: sheen,
        vx: dx / dist * speed * rnd(0.6, 1.4),
        vy: dy / dist * speed * rnd(0.6, 1.4) - rnd(180, 420),
        vz: rnd(40, 220) * (near + 0.3),
        rz: rnd(-1, 1) * rnd(120, 460),
        rx: rnd(-1, 1) * rnd(160, 420),
        ry: rnd(-1, 1) * rnd(160, 420),
        delay: near > 0.6 ? 0 : rnd(0, 40) * (1 - near)              /* outer pieces let go a beat later */
      });
    });
    layer.appendChild(frag);
    card.classList.add('is-shattering');                              /* the real card disappears as its clones break */
    layer.classList.add('is-broken');

    var t0 = performance.now();
    var dur = TOTAL_MS - CRACK_MS, fadeAt = FADE_FROM - CRACK_MS;
    var step = function (now) {
      var ms = now - t0, i, p, t;
      for (i = 0; i < pieces.length; i++) {
        p = pieces[i];
        t = Math.max(0, ms - p.delay) / 1000;
        var x = p.vx * t, y = p.vy * t + 0.5 * GRAVITY * t * t, z = p.vz * t;
        var ax = p.rx * t, ay = p.ry * t;
        p.el.style.transform = 'translate3d(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px,' + z.toFixed(1) + 'px) rotateX(' + ax.toFixed(1) + 'deg) rotateY(' + ay.toFixed(1) + 'deg) rotateZ(' + (p.rz * t).toFixed(1) + 'deg)';
        p.el.style.opacity = ms <= fadeAt ? '1' : Math.max(0, 1 - (ms - fadeAt) / (dur - fadeAt)).toFixed(3);
        /* glint: the sheen brightens as the shard tilts toward the light */
        p.sheen.style.opacity = (0.25 + 0.75 * Math.abs(Math.sin((ax + ay) * Math.PI / 180))).toFixed(2);
      }
      if (ms < dur) rafId = requestAnimationFrame(step);
    };
    rafId = requestAnimationFrame(step);
  };

  /* == exit curtain ========================================================
     The same branded curtain as the page loader (green, logo, coral bar) slides up as the shards fade and stays until the next
     page replaces this one. Service pages open behind the same curtain, so there is no blank slot or flash while the server answers. */
  var curtain = null, curtainTimer = 0;
  var showCurtain = function (label) {
    if (curtain) return;
    curtain = document.createElement('div');
    curtain.className = 'hv2-exit';
    curtain.setAttribute('role', 'status');
    curtain.innerHTML = '<span class="hv2-exit-logo" aria-hidden="true"></span><span class="hv2-exit-bar" aria-hidden="true"><i></i></span><span class="hv2-exit-label"></span>';
    curtain.querySelector('.hv2-exit-label').textContent = label ? 'Opening ' + label : 'Loading';
    document.body.appendChild(curtain);
    document.documentElement.classList.add('hv2-exiting');
    requestAnimationFrame(function () { requestAnimationFrame(function () { if (curtain) curtain.classList.add('is-in'); }); });
  };
  var hideCurtain = function () {
    clearTimeout(curtainTimer);
    if (curtain && curtain.parentNode) curtain.parentNode.removeChild(curtain);
    curtain = null;
    document.documentElement.classList.remove('hv2-exiting');
  };
  /* start fetching the next page while the glass falls (the click is a clear intent; the request is reused by the navigation) */
  var prefetch = function (href) {
    try {
      var l = document.createElement('link');
      l.rel = 'prefetch'; l.href = href; l.setAttribute('as', 'document');
      document.head.appendChild(l);
    } catch (err) { /* optional */ }
  };

  /* == reset (back/forward cache, failed navigation) ======================= */
  var reset = function () {
    cancelAnimationFrame(rafId); clearTimeout(navTimer); clearTimeout(safeTimer);
    hideCurtain();
    if (active) {
      if (active.layer.parentNode) active.layer.parentNode.removeChild(active.layer);
      active.card.classList.remove('is-shattering');
    }
    active = null; busy = false;
  };
  window.addEventListener('pageshow', function (e) { if (e.persisted) reset(); });
  window.addEventListener('pagehide', function (e) { if (e.persisted) reset(); });   /* the bfcache snapshot keeps an intact card */

  /* == click ============================================================== */
  sec.addEventListener('click', function (e) {
    var card = e.target.closest && e.target.closest(CARD);
    if (!card || !sec.contains(card)) return;
    if (e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;   /* new tab / window: browser default */
    if ((card.getAttribute('target') || '') === '_blank' || !card.href) return;
    if (busy || card.classList.contains('is-shattering')) { e.preventDefault(); return; }   /* already breaking: no second run */
    if (reduced() || !canClip) return;                                  /* plain navigation */
    var keyboard = e.detail === 0;
    if (!keyboard && down && Math.hypot(e.clientX - down.x, e.clientY - down.y) > 10) { down = null; return; }   /* a drag, not a tap */
    down = null;

    e.preventDefault();
    busy = true;
    var href = card.href;
    prefetch(href);

    /* the only layout reads: once, at click time */
    var grid = card.parentNode;
    var r = card.getBoundingClientRect(), g = grid.getBoundingClientRect();
    var w = Math.round(r.width), h = Math.round(r.height);
    if (w < 20 || h < 20) { window.location.assign(href); return; }
    var ix = keyboard ? w / 2 : Math.min(w - 1, Math.max(1, e.clientX - r.left));
    var iy = keyboard ? h / 2 : Math.min(h - 1, Math.max(1, e.clientY - r.top));

    var layer = document.createElement('div');
    layer.className = 'hv2-shards';
    layer.setAttribute('aria-hidden', 'true');
    layer.setAttribute('inert', '');
    layer.style.cssText = 'left:' + (r.left - g.left).toFixed(1) + 'px;top:' + (r.top - g.top).toFixed(1) + 'px;width:' + w + 'px;height:' + h + 'px';
    grid.appendChild(layer);
    active = { card: card, layer: layer };

    var shards = buildShards(w, h, ix, iy);
    drawCracks(layer, w, h, ix, iy, shards);
    setTimeout(function () { if (active && active.layer === layer) shatter(card, layer, w, h, ix, iy, shards); }, CRACK_MS);
    var title = card.querySelector('h3');
    curtainTimer = setTimeout(function () { showCurtain(title ? title.textContent.trim() : ''); }, CURTAIN_MS);
    navTimer = setTimeout(function () { window.location.assign(href); }, TOTAL_MS);
    /* a slow server keeps the curtain up (it is the loading state); only a navigation that never happens gives the page back */
    safeTimer = setTimeout(reset, 20000);
  });
})();
