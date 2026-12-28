/* ==========================================================================
   CASE STUDIES V2 — page script, used only by resources/views/web/case-studies-v2.blade.php
   - show the first case studies, with a button for the rest (without JavaScript all of them show)
   - spotlight that follows the pointer on a case card (desktop)
   ========================================================================== */
(function () {
  'use strict';
  var grid = document.getElementById('csv-grid'), more = document.getElementById('csv-more');
  if (!grid) return;

  if (more) {
    var limit = window.matchMedia && matchMedia('(max-width: 640px)').matches ? 5 : 9;
    if (grid.children.length > limit) {
      grid.classList.add('is-short');
      more.hidden = false;
      more.addEventListener('click', function () {
        var next = grid.querySelector('.csv-card-wrap:nth-child(' + (limit + 1) + ') a');
        grid.classList.remove('is-short');
        more.hidden = true;
        if (next) next.focus({ preventScroll: true });
      });
    }
  }

  if (window.matchMedia && matchMedia('(hover: hover) and (pointer: fine)').matches) {
    grid.addEventListener('pointermove', function (e) {
      var card = e.target.closest && e.target.closest('.csv-card');
      if (!card) return;
      var r = card.getBoundingClientRect();
      card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
      card.style.setProperty('--my', (e.clientY - r.top) + 'px');
    }, { passive: true });
  }
})();
