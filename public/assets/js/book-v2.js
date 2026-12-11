/* Open-book page turns for a database section: .sv2-book[data-sv2-book] > .sv2-bk-stage > article.sv2-bk-spread (text page + art page).
   Scrolling turns the pages: once the whole process section fills the window it is held there (position: sticky), and the
   scroll position then sets how far the sheet has turned. Native scrolling only, nothing is intercepted. Corners can also be dragged.
   Desktop turns one half of the spread over the spine. Phones (< 768 px) are a notepad bound at the top: scrolling folds the
   top sheet up towards the reader and over the binding; the sheet is cut into strips so the paper bends (no dragging).
   All four desktop corners use one routine: the maths runs in "sheet space" (spine at x = 0, page towards +x, corner (W, 0) or (W, H));
   a left-hand sheet is the same picture mirrored. No layout reads at start-up; frames are requested only while a page moves. */
(function () {
  'use strict';
  var root = document.getElementById('hv2');
  if (!root || !window.matchMedia || !window.PointerEvent) return;

  var phone = matchMedia('(max-width: 767px)'), still = matchMedia('(prefers-reduced-motion: reduce)');
  var CORNER = 80, EDGE = 44, PEEL_X = 30, PEEL_Y = 22, COMMIT = 0.35;
  /* phone notepad. FOLD_X is positive: the sheet comes out towards the reader. BEND = how far its free edge runs ahead of
     the bound edge half-way through. FADE..GONE = when it disappears above the pad. PER_STEP = scroll track per card, in window heights (4 cards = 320vh) */
  var FOLD_X = 160, FOLD_Y = 8, FOLD_Z = 16, BEND = 52, STRIPS = 12, FADE = 0.55, GONE = 0.95, PER_STEP = 0.8;

  var el = function (tag, cls) { var n = document.createElement(tag); n.className = cls; return n; };

  /* the part of the page rectangle on one side of the fold line (through m, normal n): sign -1 = still flat, 1 = lifted */
  var cut = function (W, H, m, n, sign) {
    var rect = [[0, 0], [W, 0], [W, H], [0, H]], out = [];
    for (var i = 0; i < 4; i++) {
      var a = rect[i], b = rect[(i + 1) % 4];
      var sa = sign * ((a[0] - m[0]) * n[0] + (a[1] - m[1]) * n[1]), sb = sign * ((b[0] - m[0]) * n[0] + (b[1] - m[1]) * n[1]);
      if (sa >= 0) out.push(a);
      if (sa * sb < 0) { var k = sa / (sa - sb); out.push([a[0] + (b[0] - a[0]) * k, a[1] + (b[1] - a[1]) * k]); }
    }
    return out;
  };
  var polygon = function (pts, mirrorW) {
    if (pts.length < 3) return 'polygon(0 0, 0 0, 0 0)';
    return 'polygon(' + pts.map(function (p) { return (mirrorW === null ? p[0] : mirrorW - p[0]).toFixed(2) + 'px ' + p[1].toFixed(2) + 'px'; }).join(',') + ')';
  };
  /* the paper is bound at the spine: the dragged corner stays within one page width of the near spine end and one page
     diagonal of the far one (top and bottom corners only swap which end is near), so the sheet never detaches or inverts */
  var bind = function (p, W, H, cy) {
    var limit = function (ox, oy, r) {
      var dx = p.x - ox, dy = p.y - oy, d = Math.sqrt(dx * dx + dy * dy);
      if (d > r) { p.x = ox + dx * r / d; p.y = oy + dy * r / d; }
    };
    limit(0, cy, W);
    limit(0, H - cy, Math.sqrt(W * W + H * H));
    return p;
  };

  var init = function (book) {
    var stage = book.querySelector('.sv2-bk-stage'), section = book.closest('section');
    var spreads = Array.prototype.slice.call(book.querySelectorAll('.sv2-bk-spread'));
    if (!stage || !section || spreads.length < 2 || !('IntersectionObserver' in window)) return;
    var total = spreads.length, idx = 0, turn = null, drag = null;
    var folio = book.querySelector('.sv2-bk-margin--r'), header = document.querySelector('.hs-header');
    /* scroll driver: "pos" runs from 0 (first step) to total - 1; a fraction is a page part-way through its turn */
    var pinned = null, marker = el('i', 'sv2-bk-mark'), spacer = el('div', 'sv2-bk-travel');
    var seg = 0, stick = 0, shown = 0, target = 0, frame = 0, stamp = 0, idle = 0, queued = null, near = false;

    var paint = function () {
      spreads.forEach(function (s, i) {
        s.classList.remove('is-under', 'is-sheet');
        s.classList.toggle('is-cur', i === idx);
      });
    };
    var mark = function (n) {
      if (folio) folio.setAttribute('data-label', (n < 9 ? '0' : '') + (n + 1) + ' / ' + (total < 10 ? '0' : '') + total);
    };

    /* ---- one turning sheet ---- */
    var make = function (to, v) {
      var right = to > idx, sheetSpread = spreads[idx], underSpread = spreads[to];
      spreads.forEach(function (s) { s.classList.remove('is-cur'); });
      sheetSpread.classList.add('is-under', 'is-sheet');
      underSpread.classList.add('is-under');
      var sheet = sheetSpread.children[right ? 1 : 0];
      var W = sheet.offsetWidth, H = sheet.offsetHeight;
      var ox = sheetSpread.offsetLeft + sheet.offsetLeft, oy = sheetSpread.offsetTop + sheet.offsetTop;
      var box = 'left:' + ox + 'px;top:' + oy + 'px;width:' + W + 'px;height:' + H + 'px';
      var t = { from: idx, to: to, v: v, right: right, sheet: sheet, W: W, H: H, cy: v === 'top' ? 0 : H, goal: false, peek: false, raf: 0 };
      t.cast = el('div', 'sv2-bk-cast');
      t.wrap = el('div', 'sv2-bk-turn');
      t.flap = el('div', 'sv2-bk-flap');
      t.castShade = el('i', 'sv2-bk-shade');
      t.flapShade = el('i', 'sv2-bk-shade');
      t.cast.style.cssText = box;
      t.wrap.style.cssText = box;
      t.cast.setAttribute('aria-hidden', 'true');
      t.wrap.setAttribute('aria-hidden', 'true');
      t.flap.appendChild(spreads[to].children[right ? 0 : 1].cloneNode(true));   /* the back of the sheet is the next page */
      t.cast.appendChild(t.castShade);
      t.flap.appendChild(t.flapShade);
      /* soft shadow = two faint offset copies of the flap outline: a drop-shadow filter dropped desktop turns to 20-30 fps */
      t.drops = [el('i', 'sv2-bk-drop'), el('i', 'sv2-bk-drop')];
      t.drops.forEach(function (n) { t.wrap.appendChild(n); });
      t.wrap.appendChild(t.flap);
      stage.appendChild(t.cast);
      stage.appendChild(t.wrap);
      t.flat = { x: W, y: t.cy };
      t.over = { x: -W, y: t.cy };
      t.commit = t.over;
      t.cancel = t.flat;
      t.p = { x: t.cancel.x, y: t.cancel.y };
      turn = t;
      draw();
      return t;
    };

    var draw = function () {
      var t = turn, W = t.W, H = t.H, p = bind(t.p, W, H, t.cy);
      var dx = W - p.x, dy = t.cy - p.y, d = Math.sqrt(dx * dx + dy * dy);
      if (d < 0.5) {
        t.sheet.style.clipPath = '';
        t.cast.style.clipPath = t.flap.style.clipPath = 'polygon(0 0, 0 0, 0 0)';
        t.drops.forEach(function (s) { s.style.clipPath = 'polygon(0 0, 0 0, 0 0)'; });
        return;
      }
      var n = [dx / d, dy / d], m = [(W + p.x) / 2, (t.cy + p.y) / 2];
      var c = m[0] * n[0] + m[1] * n[1];
      var lifted = cut(W, H, m, n, 1);
      t.sheet.style.clipPath = polygon(cut(W, H, m, n, -1), t.right ? null : W);
      t.cast.style.clipPath = polygon(lifted, t.right ? null : W);
      t.flap.style.clipPath = polygon(lifted, t.right ? W : null);
      /* back of the page = mirrored over the spine, then reflected over the fold: two flips, so its text reads normally */
      var a11 = 1 - 2 * n[0] * n[0], a12 = -2 * n[0] * n[1], a22 = 1 - 2 * n[1] * n[1], tx = 2 * c * n[0], ty = 2 * c * n[1];
      var mx = t.right ? [-a11, -a12, a12, a22, a11 * W + tx, a12 * W + ty] : [-a11, a12, -a12, a22, W - tx, ty];
      var matrix = 'matrix(' + mx.map(function (v) { return v.toFixed(5); }).join(',') + ')', side = t.right ? -1 : 1;
      t.flap.style.transform = matrix;
      t.drops.forEach(function (s, i) {
        s.style.clipPath = t.flap.style.clipPath;
        s.style.transform = 'translate(' + side * (3 + i * 5) + 'px,' + (3 + i * 6) + 'px) ' + matrix;
      });
      var sx = t.right ? m[0] : W - m[0], nx = t.right ? n[0] : -n[0];
      var fade = Math.max(0, Math.min(1, (p.x + W) / W * 1.6));
      t.castShade.style.transform = 'translate(' + sx + 'px,' + m[1] + 'px) rotate(' + Math.atan2(n[1], nx) + 'rad)';
      t.flapShade.style.transform = 'translate(' + (W - sx) + 'px,' + m[1] + 'px) rotate(' + Math.atan2(n[1], -nx) + 'rad)';
      t.castShade.style.opacity = t.flapShade.style.opacity = fade;
    };

    var finish = function () {
      var t = turn;
      if (!t) return;
      turn = null;
      cancelAnimationFrame(t.raf);
      if (t.sheet) t.sheet.style.clipPath = '';
      stage.removeChild(t.cast);
      t.wrap.parentNode.removeChild(t.wrap);
      if (t.goal) idx = t.to;
      paint();
      mark(idx);
    };

    /* released or hovering: a damped spring pulls the corner to its target */
    var spring = function (target, done) {
      var t = turn, vx = 0, vy = 0, last = 0, began = 0;
      cancelAnimationFrame(t.raf);
      var step = function (now) {
        if (turn !== t) return;
        var dt = Math.min(0.032, last ? (now - last) / 1000 : 0.016);
        last = now; began = began || now;
        vx += ((target.x - t.p.x) * 190 - vx * 26) * dt;
        vy += ((target.y - t.p.y) * 190 - vy * 26) * dt;
        t.p.x += vx * dt; t.p.y += vy * dt;
        var rest = Math.abs(target.x - t.p.x) + Math.abs(target.y - t.p.y) < 0.8 && Math.abs(vx) + Math.abs(vy) < 12;
        if (rest || now - began > 1200) { t.p.x = target.x; t.p.y = target.y; draw(); if (done) done(); return; }
        draw();
        t.raf = requestAnimationFrame(step);
      };
      t.raf = requestAnimationFrame(step);
    };

    /* ---- scroll drives the pages ---- */
    var placeOf = function (step) { return window.pageYOffset + marker.getBoundingClientRect().top - stick + seg * (step + 0.5); };

    var readScroll = function () {
      var u = (stick - marker.getBoundingClientRect().top) / seg, pos = 0;
      /* each page turns across 60% of one scroll segment and rests flat for the other 40% */
      for (var b = 1; b < total; b++) pos += Math.max(0, Math.min(1, (u - (b - 0.3)) / 0.6));
      return pos;
    };

    var rest = function (i) {
      finish();
      idx = i;
      paint();
      mark(i);
    };

    /* ---- phones: one sheet of the pad, cut into strips. Each strip is placed in 3D where the one above it ends; they are
       siblings (not a preserve-3d chain, which Chrome painted wrongly), and the free edge, always nearest, paints last ---- */
    var makePad = function (i) {
      var card = spreads[i], H = stage.offsetHeight, h = H / STRIPS;
      var t = { from: i, to: i + 1, peek: false, raf: 0, H: H, h: h, strips: [], tones: [] };
      card.classList.remove('is-cur');
      spreads[i + 1].classList.add('is-under');
      t.wrap = el('div', 'sv2-bk-turn sv2-bk-pad');
      t.cast = el('div', 'sv2-bk-cast sv2-bk-padcast');
      t.castShade = t.cast.appendChild(el('i', 'sv2-bk-shade'));
      t.wrap.setAttribute('aria-hidden', 'true');
      t.cast.setAttribute('aria-hidden', 'true');
      for (var n = 0; n < STRIPS; n++) {
        var strip = el('div', 'sv2-bk-strip'), copy = card.cloneNode(true);
        strip.style.height = h + 0.7 + 'px';
        copy.className = 'sv2-bk-spread sv2-bk-copy';
        copy.style.cssText = 'top:' + (-n * h) + 'px;height:' + H + 'px';
        strip.appendChild(copy);
        t.tones.push(strip.appendChild(el('i', 'sv2-bk-tone')));
        t.strips.push(t.wrap.appendChild(strip));
      }
      /* the sheet sits beside the stage, not inside it, so it can pass either under or over the twine */
      t.wrap.style.cssText = 'left:' + stage.offsetLeft + 'px;top:' + stage.offsetTop + 'px;width:' + stage.offsetWidth + 'px;height:' + H + 'px';
      stage.appendChild(t.cast);
      stage.parentNode.appendChild(t.wrap);
      turn = t;
    };

    var bendPad = function (k) {
      var t = turn, arc = Math.sin(Math.PI * k), bend = BEND * arc, angle = FOLD_X * k - bend * 0.45;
      var step = bend / (STRIPS - 1), y = 0, z = 0;
      var twist = 'rotateY(' + (FOLD_Y * k).toFixed(2) + 'deg) rotateZ(' + (FOLD_Z * k).toFixed(2) + 'deg) ';
      t.strips.forEach(function (s, n) {
        var a = angle + step * n, rad = a * Math.PI / 180;
        s.style.transform = twist + 'translate3d(0,' + y.toFixed(2) + 'px,' + z.toFixed(2) + 'px) rotateX(' + a.toFixed(2) + 'deg)';
        s.classList.toggle('is-back', a > 90);
        /* light falls from the front: a strip darkens as it turns edge-on, which draws the curve of the paper */
        t.tones[n].style.opacity = (Math.abs(Math.sin(rad)) * (a > 90 ? 0.14 : 0.24)).toFixed(3);
        y += t.h * Math.cos(rad);
        z += t.h * Math.sin(rad);
      });
      t.wrap.style.opacity = k > FADE ? Math.max(0, (GONE - k) / (GONE - FADE)).toFixed(3) : '';
      /* flat-ish: the twine loops run over the sheet; once it stands up, the sheet is in front of them */
      t.wrap.style.zIndex = FOLD_X * k > 78 ? 7 : 4;
      /* its shadow on the sheet underneath follows the free edge up the page */
      var cover = Math.max(0, Math.cos((angle + bend) * Math.PI / 180));
      t.castShade.style.transform = 'translateY(' + (cover * t.H).toFixed(1) + 'px)';
      t.castShade.style.opacity = Math.min(1, arc * 1.4, cover * 3).toFixed(3);
    };
    var render = function (pos) {
      if (still.matches) pos = Math.round(pos);
      var i = Math.max(0, Math.min(total - 2, Math.floor(pos))), k = pos - i;
      if (k < 0.004) { rest(i); return; }
      if (k > 0.996) { rest(i + 1); return; }
      if (!turn || turn.peek || turn.from !== i || turn.to !== i + 1) { rest(i); if (phone.matches) makePad(i); else make(i + 1, 'bottom'); }
      if (phone.matches) bendPad(k);
      else {
        turn.p.x = turn.cancel.x + (turn.commit.x - turn.cancel.x) * k;
        turn.p.y = turn.cy - Math.sin(Math.PI * k) * turn.H * 0.13;
        draw();
      }
      mark(k > 0.5 ? i + 1 : i);
    };

    /* eases towards the scroll position, so the steps of a mouse wheel do not make the paper jump */
    var tick = function (now) {
      var dt = Math.min(0.05, stamp ? (now - stamp) / 1000 : 0.016);
      stamp = now;
      shown += (target - shown) * (1 - Math.exp(-dt * 14));
      if (Math.abs(target - shown) < 0.003) shown = target;
      render(shown);
      if (shown !== target) frame = requestAnimationFrame(tick); else { frame = 0; stamp = 0; }
    };
    var kick = function () { if (!frame) frame = requestAnimationFrame(tick); };
    var stop = function () { cancelAnimationFrame(frame); frame = 0; stamp = 0; };

    var jump = function (step) {
      stop();
      shown = target = step;
      window.scrollTo({ top: placeOf(step), behavior: 'instant' });
    };

    var onScroll = function () {
      if (!pinned || drag) return;
      if (turn && turn.peek) finish();
      target = readScroll();
      kick();
      clearTimeout(idle);
      /* scrolling stopped part-way: lay the page down on the nearer side so the text can be read */
      idle = setTimeout(function () {
        queued = null;
        if (!drag && target !== Math.round(target)) { target = Math.round(target); kick(); }
      }, 240);
    };

    var go = function (to) {
      if (!pinned || to < 0 || to >= total) return;
      queued = to;
      window.scrollTo({ top: placeOf(to), behavior: still.matches ? 'instant' : 'smooth' });
    };

    /* hold the whole process section (heading + book) on screen, from the moment it fills the window below the header;
       it is scaled down on short screens, and left as plain stacked pages where even that would be too small */
    var box = book.parentElement;
    var layout = function () {
      stop();
      finish();
      paint();
      drag = null;
      if (pinned) { pinned = null; section.style.position = section.style.top = section.style.height = ''; box.style.transform = ''; }
      if (marker.parentNode) marker.parentNode.removeChild(marker);
      if (spacer.parentNode) spacer.parentNode.removeChild(spacer);
      section.classList.add('sv2-bk-host');
      book.classList.add('is-ready');
      var top = header ? header.offsetHeight : 0, room = window.innerHeight - top;
      /* a little air above and below (phones: the section sits 1rem under the header) */
      var free = room - (phone.matches ? 32 : 24), scale = Math.min(1, free / box.offsetHeight);
      if (scale < 0.62) { book.classList.remove('is-ready'); section.classList.remove('sv2-bk-host'); return; }
      stick = top;
      /* phones with text after the book: hold only as tall as the content, so the text follows the cards without a blank band */
      var after = section.parentElement.nextElementSibling, tail = after && after.classList.contains('sv2-bk-tailwrap') ? after : null;
      var held = phone.matches && tail ? Math.min(room, Math.round(box.offsetHeight * scale) + 40) : room;
      /* wider screens centre the book in the window: the text moves up into the empty strip under it */
      if (tail) tail.style.marginTop = phone.matches ? '' : -Math.max(1, Math.round((room - box.offsetHeight * scale) / 2) - 24) + 'px';
      /* phones: held section + added scroll = PER_STEP windows per card */
      seg = phone.matches ? Math.round((window.innerHeight * PER_STEP * total - held) / total) : Math.max(320, Math.round(window.innerHeight * 0.55));
      spacer.style.height = seg * total + 'px';
      section.parentNode.insertBefore(marker, section);
      section.parentNode.insertBefore(spacer, section.nextSibling);
      section.style.position = 'sticky';
      section.style.top = top + 'px';
      section.style.height = held + 'px';
      if (scale < 1) box.style.transform = 'scale(' + scale.toFixed(4) + ')';
      pinned = section;
      paint();
      shown = target = Math.round(readScroll());
      rest(shown);
    };

    var unpeek = function () {
      if (!turn || !turn.peek || turn.leaving) return;
      turn.leaving = true;
      spring(turn.flat, finish);
    };

    /* which corner or outer edge is under the pointer, and the step it leads to */
    var hit = function (e) {
      var r = stage.getBoundingClientRect(), x = e.clientX - r.left, y = e.clientY - r.top;
      var side = x < r.width / 2 ? -1 : 1, fromSide = side < 0 ? x : r.width - x;
      var corner = fromSide <= CORNER && (y <= CORNER || y >= r.height - CORNER);
      return {
        side: side, corner: corner, zone: corner || fromSide <= EDGE,
        v: y < r.height / 2 ? 'top' : 'bottom',
        to: idx + side
      };
    };
    var valid = function (to) { return to >= 0 && to < total; };

    stage.addEventListener('pointerdown', function (e) {
      if (!pinned || phone.matches || e.button !== 0 || drag || frame) return;      /* a scroll turn in progress finishes on its own */
      if (turn && !turn.peek) finish();
      var h = hit(e), mouse = e.pointerType === 'mouse';
      if (mouse && (!h.zone || !valid(h.to))) return;      /* elsewhere the text stays selectable */
      drag = { id: e.pointerId, x: e.clientX, y: e.clientY, h: h, zone: h.zone && valid(h.to), mouse: mouse, moved: false };
      if (drag.zone) {
        try { stage.setPointerCapture(e.pointerId); } catch (err) { /* pointer already gone */ }
        if (mouse) {      /* arrow keys work after a mouse turn, without drawing the keyboard focus ring */
          e.preventDefault();
          stage.classList.add('is-pointer');
          stage.focus({ preventScroll: true });
        }
      }
    });

    stage.addEventListener('pointermove', function (e) {
      if (!drag) {
        if (!pinned || phone.matches || e.pointerType !== 'mouse' || frame) return;
        var h = hit(e), can = h.zone && valid(h.to);
        stage.classList.toggle('is-grab', can);
        if (turn && !turn.peek) return;
        var lift = can && h.corner && !still.matches;
        if (!lift) { unpeek(); return; }
        if (turn && turn.to === h.to && turn.v === h.v && !turn.leaving) return;
        finish();
        make(h.to, h.v);
        turn.peek = true;
        spring({ x: turn.W - PEEL_X, y: turn.cy + (h.v === 'top' ? PEEL_Y : -PEEL_Y) });
        return;
      }
      if (e.pointerId !== drag.id) return;
      var dx = e.clientX - drag.x, dy = e.clientY - drag.y;
      if (!drag.moved) {
        if (Math.abs(dx) < 7 && Math.abs(dy) < 7) return;
        if (!drag.mouse && Math.abs(dy) > Math.abs(dx) && !drag.h.corner) { drag = null; return; }   /* a vertical swipe scrolls the page */
        var to = drag.zone ? drag.h.to : idx + (dx < 0 ? 1 : -1);
        if (!valid(to) || still.matches) {      /* reduced motion: no dragging paper, just go there */
          if (valid(to)) go(to);
          drag = null;
          return;
        }
        if (turn && turn.peek && turn.to === to && turn.v === drag.h.v) { cancelAnimationFrame(turn.raf); turn.peek = turn.leaving = false; }
        else { finish(); make(to, drag.h.v); }
        try { stage.setPointerCapture(e.pointerId); } catch (err) { /* pointer already gone */ }
        drag.moved = true;
        drag.base = { x: turn.p.x, y: turn.p.y };
        drag.unit = stage.offsetWidth / stage.getBoundingClientRect().width;
        stage.classList.add('is-dragging');
      }
      if (!turn) return;
      dx *= drag.unit; dy *= drag.unit;
      turn.p.x = drag.base.x + dx * (turn.right ? 1 : -1);
      turn.p.y = drag.base.y + dy;
      draw();
    });

    var release = function (e, cancelled) {
      if (!drag || e.pointerId !== drag.id) return;
      var d = drag;
      drag = null;
      stage.classList.remove('is-dragging');
      if (!d.moved) {
        if (!cancelled && d.zone) go(d.h.to); else unpeek();
        return;
      }
      if (!turn) return;
      /* share of the book width the corner has travelled from where it rests */
      var travel = Math.abs(turn.p.x - turn.cancel.x) / (2 * turn.W);
      turn.goal = !cancelled && travel > COMMIT;
      var step = turn.goal ? turn.to : null;
      if (turn.goal) mark(turn.to);
      spring(turn.goal ? turn.commit : turn.cancel, function () {
        finish();
        if (step !== null) jump(step);
      });
    };
    stage.addEventListener('pointerup', function (e) { release(e, false); });
    stage.addEventListener('pointercancel', function (e) { release(e, true); });
    stage.addEventListener('pointerleave', function () { if (!drag) { stage.classList.remove('is-grab'); unpeek(); } });

    stage.addEventListener('blur', function () { stage.classList.remove('is-pointer'); });

    book.addEventListener('keydown', function (e) {
      if ((e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') || e.altKey || e.ctrlKey || e.metaKey) return;
      e.preventDefault();
      go((queued === null ? idx : queued) + (e.key === 'ArrowRight' ? 1 : -1));
    });

    var h2 = section.querySelector('h2');
    stage.setAttribute('tabindex', '0');
    stage.setAttribute('role', 'group');
    if (h2) stage.setAttribute('aria-label', h2.textContent.replace(/\s+/g, ' ').trim());

    /* the round "back to top" button sits bottom-centre, on top of the book: it steps aside while the book is on screen */
    new IntersectionObserver(function (entries) {
      root.classList.toggle('sv2-bk-onscreen', entries[entries.length - 1].isIntersecting);
    }).observe(stage);

    /* nothing is measured until the section is within 1.5 screens; the scroll listener runs only while it is near */
    var width = 0, height = 0, wait = 0;
    var measure = function () { width = window.innerWidth; height = window.innerHeight; layout(); };
    new IntersectionObserver(function (entries) {
      var now = entries[entries.length - 1].isIntersecting;
      if (now === near) return;
      near = now;
      if (near) {
        if (width !== window.innerWidth || Math.abs(height - window.innerHeight) > 140) measure();
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
      } else {
        window.removeEventListener('scroll', onScroll);
        if (pinned) { stop(); shown = target = Math.round(readScroll()); rest(shown); }
      }
    }, { rootMargin: '150% 0px 150% 0px' }).observe(section);
    window.addEventListener('resize', function () {
      clearTimeout(wait);
      /* a phone's address bar sliding in and out is not a new layout */
      wait = setTimeout(function () { if (width && (width !== window.innerWidth || Math.abs(height - window.innerHeight) > 140)) measure(); }, 150);
    }, { passive: true });
  };

  Array.prototype.slice.call(root.querySelectorAll('[data-sv2-book]')).forEach(init);
})();
