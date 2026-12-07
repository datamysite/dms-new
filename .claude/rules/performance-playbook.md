# Performance playbook (what worked on the V2 pages, staging mobile 94 -> 76 -> far better)

Use this when checking or fixing any other page. Targets are in `performance.md`. Build/regenerate steps are in CLAUDE.md ("Asset build").

## Method
1. Read the PageSpeed report first and sort findings by metric: TBT (main-thread work), CLS (shifts), FCP/LCP (blocking CSS, images), then diagnostics.
2. Reproduce locally in headless Chrome over the DevTools protocol (4x CPU throttle): long tasks, `Performance.getMetrics`, a trace with layout / style-recalc events and invalidation reasons, a CPU profile by function (temporarily move the `.min.js` away to get real line numbers). Compare with the last commit using `git stash -u` (Git Bash only; restore with `git stash pop`). Local numbers are noisy: repeat runs and compare trends, not single values.
3. Change one group at a time, rebuild (`tools/build-assets.ps1`, then `tools/make-critical-all.ps1`), run PHPUnit, screenshot with stylesheets blocked, then ask for a new staging report.
4. Every change gets a test in `tests/Feature/Seo/AssetPipelineTest.php` (or the matching test file) that pins the code pattern, so a later edit cannot silently undo it.

## Rules learned (each one was a real regression or win here)
- **Third-party tags:** first click/key/form focus, or 8 s after load. Never earlier: a 3 s fallback landed inside the test window (TBT 40 -> 210 ms).
- **Heavy init goes late or on demand:** phone widget + 300 KB library (6 s / on form focus), Swiper (8.5 s / near view), marquee logos (IntersectionObserver ~1.5 screens). Provide a fallback (the form submits the typed number if the widget is not built).
- **No layout reads while scripts start:** no `scrollY`, `offsetHeight`, `getBoundingClientRect` at init. Run first effects in a frame after the loader curtain. Classify/measure with IntersectionObserver or ResizeObserver entries, not rect loops.
- **Avoid `toLocaleString`/`Intl` in hot paths** (builds a formatter per call, ~50 ms first use on phones).
- **Custom properties written every frame must be registered `@property ... inherits:false`**, otherwise every element is restyled.
- **Critical CSS:** inline only first-screen CSS, make every other stylesheet non-blocking, and switch them on together (`v2cs()` in master) - applying sheets one by one caused a full recalculation per sheet (TBT 650 ms). Collect rules down to ~1.6 screens, not 1: a box that starts in the first screen but ends below it changes height when the rest of its CSS arrives (CLS 0.134 on the hero form). Keep base rules of hidden-until-used UI (drawer, modals) and of `display:none` elements (judge them by their nearest visible ancestor).
- **Minify for real** (esbuild); a `.min` that is a copy of the source triggers the "Minify" audits.
- **Images:** serve the size actually displayed (x2 at most) as WebP; keep width/height attributes matching the real aspect ratio.
- **Contrast:** coral `#e04a43` fails 4.5:1 on light backgrounds; use `#b8302a` for small coral text on light sections.
- Inlined CSS makes the HTML bigger (45-60 KB): keep HTML compression on in `.htaccess`.

## Still open / ideas not done
Trimmed Bootstrap for non-service pages (26 KiB unused), Swiper JS size, client-logo/service image recompression (~7 KiB), style-recalc cost of the ~2,400-element home DOM.

## Round 3 additions (mobile 96)
- Swiper (38 KB, unused at first paint) is a delayed script on every page; the home carousel loads it itself near view / at 8.5 s, and the reviews panel retries until it arrives.
- Read page/hero height inside a `ResizeObserver` callback (layout is clean there); effects for off-screen elements wait for their IntersectionObserver instead of reading rects at start-up.
- Re-encoding already-optimised WebP (client logos) at a smaller size made them BIGGER; check the byte size before replacing. Recompress from the PNG source instead (service/1-3.webp: 17 -> 13 KB).
- Local measurements are poisoned by leftover headless Chrome processes (58 once!): the helper scripts must always stop their own Chrome; check `remote-debugging-port` processes before trusting numbers. Never kill all `chrome.exe` (it is the user's browser too).
- Remaining PageSpeed items that are not worth the risk: unused Bootstrap CSS (non-blocking, byte-only), client logo "oversized" notice (DPR makes 300 px right for phones), Speed Index (~3.4 s: loader + hero).

## Round 4 (the same code scored 96 then 79: PSI is noisy, so remove main-thread work, not just chase one report)
- The trace showed ~2,600 "Animation" style recalculations on `<img>` and ~2,100 on `::before`: image reveals used a `blur()` + scale transition and every unloaded image had an endless shimmer. Now: opacity+scale reveal only, static placeholder, client logos (88 tiles) have no reveal at all. Local blocking-time estimate fell from ~400 ms to ~250 ms.
- Header "scrolled" state uses an IntersectionObserver marker, not a scroll listener + `scrollY` (forced-reflow source). Page height / hero height come from ResizeObserver entries; cached `geo.vh` instead of `window.innerHeight` in effects.
- Muted text colours raised (light .76, dark .78) so axe/Lighthouse never reports contrast when elements are mid-fade.
- Phone input has a plain placeholder until the widget is built late.

## Round 5 (mobile 85, desktop 91; PSI still shows service images at the OLD size)
- **Images are cached for a year (browser + Hostinger CDN) under the same URL**, so a re-encoded file is never fetched again: the report kept showing service/2.webp at 17.8 KiB after it was already 11 KB locally. `v2_img()`, the client logos and the header/footer logo now append `?v=<filemtime>`. Always version re-encoded images this way.
- `window.innerHeight`, `documentElement.scrollHeight` and `offsetHeight` each forced a layout (131 ms / 44 ms / 187 ms in the report) - even at start-up. Viewport height now comes from a ResizeObserver on an invisible fixed 100lvh marker, page height from a body observer, header height from a header observer (first report skipped: it equals the CSS default).
- (Tried and reverted: content-visibility on clients/stats/solutions - those sections stay normal so anchor jumps land right; see ScrollPerformanceTest.)
- Local A/B runs drift with machine load across the day (same code: TBT estimate 250 -> 700): compare variants back to back, never against an earlier session.

## Speed Index (staging 98/98 but SI 3.7 s while LCP was 1.5 s)
- A gap between LCP and Speed Index means the first screen changes after first paint. Cause here: the hero was visible in the static HTML, then
  `home-v2.js` (deferred, 2-3 s on a slow phone) added `.hv2-js`, which hid the hero (opacity 0) and faded it back in ~0.5 s later: visible -> blank -> visible.
  **Never hide above-the-fold content behind a class that deferred JS adds.** The pre-reveal state now lives only under `html.hv2-loading`
  (set by the inline head script before first paint, removed after 0.5 s).
- Reproduce with `late_js`-style test: block the script, inject it at 3 s, log opacity of the hero pieces every frame (before: 1 -> 0 -> 1; after: 1 throughout).
- **Critical CSS + async stylesheets are OFF** (`config/v2.php`, `V2_CRITICAL_CSS`): PageSpeed scored 76-85 with it and 98/98 without. The mode used to be chosen by
  file timestamps, so a deploy could flip it; it is now an explicit switch. Never depend on mtimes for behaviour.

## Round 6 (mobile 97, SI 4.3 in one UI run vs 3.1-3.4 in five API runs of the same code)
- **Judge changes with several runs.** `php artisan seo:pagespeed --base=staging --strategy=both --path=/ --fresh` (run it 3x, ~100 s apart; Google caches
  identical requests for a short while) gave mobile 96-99, SI 3.1-3.4 s, TBT 0-190 ms, desktop 97-99 on the same deployed code. The PageSpeed web UI showed 4.3 s once
  (its server response took 530 ms instead of ~190 ms). A single report cannot show that a change helped or hurt Speed Index.
- Lighthouse's mobile Speed Index is simulated from layout/paint work after FCP: a smaller render-blocking CSS payload and no late hide/show of the hero are the safe levers.
- `v2_asset()` now picks the `.min` file by content (md5 manifest `public/assets/min-manifest.json`, written by `tools/build-assets.ps1`), never by timestamps;
  the phone-input CSS is added by `v2IntlCss()` when the widget is built (or when the delayed scripts are released); on a tap in the form the phone
  library is fetched immediately (widget in ~0.5 s) instead of waiting for the delayed-script queue; the loader logo is a 8.7 KB WebP.
- Local Speed Index meter: `speedindex.ps1` (Slow-4G + CPU throttle + screencast) is only useful for before/after on the same machine; it shows the home page is
  visually complete at first paint (SI = FCP) with the hero fix.

## Billboards page (2026-11-26: mobile 96-98, SI 3.2-4.0 across 3 API runs of the same code)
- A single UI report with SI 4.3 was noise again; FCP 1.4 / LCP 2.3 / TBT 0-50 stayed stable. In Git Bash prefix `MSYS_NO_PATHCONV=1` before `seo:pagespeed --path=/...`.
- New service-page images need `-w480/-w720/-w960` WebP + `srcset`/`sizes` in the DB row (the "4/5 + object-fit: cover" explain box needs more width than its `vw` suggests). Make them with `tools/png-to-webp.ps1` (also reads JPG/WebP), new file names (images are cached for a year).
- Coral text on dark panels: `--coral-s` (#e8776a) is ~4.3:1 on the tinted quote box; use #f29c90 for small text.
- Left on purpose: client logos 300 px, unused Bootstrap CSS, render-blocking CSS (critical-CSS mode scored worse).
- Follow-up (same day): UI said SI 4.1; API runs after the new images went live gave 4.2 / 3.3 / 4.8 / 3.1 / 3.0 s on identical code. The PSI filmstrip (`PageSpeedService::run()['filmstrip']`) showed the hero complete in one paint at ~1.7 s, so no page change was made for SI. Check the filmstrip before chasing SI.
- Never alternate `getComputedStyle` and `classList.add` in a loop (service-v2.js background pass: forced reflow 67 ms): read everything, then write. Prove it tags the same elements (compare before/after on several pages).
- A new image file only helps once the DB rows that use it are updated on that environment: deploy the files first, then PATCH the rows, then clear the cache.
- Client logos (replaces the older "not worth it" note): `clients-final/<n>-w200.webp` made from the PNG with `tools/png-to-webp.ps1 -Width 200 -Quality 0.8` and kept only when <= 85% of the 300 px WebP (21 of 41; the 21 together 124 -> 91 KB). `v2_clients()` adds `srcset` when the file exists; high-DPR screens still load 300 px. Re-make or delete a variant when its logo changes.
- Left on purpose: al-khail road photo (quality 0.5 saves only ~9 KB on a lazy below-the-fold image).

## Speed Index vs. endless animations (2026-11-26, billboards: UI "Style & Layout 772 ms", script only 46 ms)
- Trace (4x CPU, 412 px): ~30 endless CSS animations, almost all off screen, did 500-700 ms of style/layerize work EVERY second forever. Total main-thread layout/draw 5.4 s; with off-screen sections paused 2.4-2.7 s and idle after ~5 s. Even compositor-friendly transforms cost this on a ~2,400-element page without a GPU (as in PageSpeed).
- Fix: `home-v2.js` puts `.hv2-asleep` on off-screen sections (IntersectionObserver); new animated sections get it automatically (`section` inside `.hv2`, and the footer). content-visibility added little on top.
- Lesson: when SI swings and the filmstrip looks complete early, look at ONGOING main-thread work in a trace (per-second Layout/style/layerize), not only at the filmstrip.

## Checklist for every rewritten page (apply while building it, before handing it over)
Rewritten pages = `config/v2.php` `fast_pages`; `tests/Feature/Seo/RewrittenPagesPerfTest.php` enforces the first three points (add the new path to its PAGES list).
1. **Hero photo** has a `-w960.webp` sibling under 90 KB (it is the phone LCP image and only a faded backdrop: quality 0.4-0.55 from the original JPG/PNG).
2. **Section images** are WebP, lazy, with width/height, and `-w480/-w720/-w960` + `srcset`/`sizes` for new ones; never link a full-size original in a card. Budget: under 150 KB per file (175 KB at 1440 px+). Aim for 0.05-0.12 bytes per pixel; over 0.15 PageSpeed reports "Improve image delivery" (detailed aerial photos: quality 0.5-0.6).
3. **Cache version:** the service template adds `?v=<filemtime>` to every local WebP in database rows, so re-compress in place (no row edits). Encode to a temporary file first with `tools/png-to-webp.ps1` and replace only if it is clearly smaller (15%+); look at the result.
4. **Measure** on staging after the deploy: `seo:pagespeed --base=staging --strategy=both --path=/x --fresh`, 3+ runs about 70 s apart; for Speed Index read the filmstrip (`PageSpeedService::run()` returns `[status, report]`).
5. Left on purpose (do not "fix" without measuring): render-blocking CSS, unused Bootstrap/home-v2 CSS.

### Building wraps (2026-11-26, mobile 94-96)
- Five runs on identical code: SI 3.3 / 3.4 / 3.5 / 3.6 / 5.0 s, LCP 2.4-2.6 s, TBT 0-190 ms, CLS 0. The filmstrip showed the whole first screen in one paint at ~1.9 s; only the hero light streaks and the WhatsApp button changed later.
- Real fix was bytes: hero w960 118 -> 83 KB, al-khail w720 57 -> 39 KB, hub location photos 128-272 -> 63-133 KB.

### Hoarding (2026-11-26, a UI run said mobile SI 4.0)
- Seven API runs on identical code: perf 97-99 six times and 77 once; SI 2.9-3.2 s five times, 3.8 and 4.7 s twice; FCP 1.4, LCP 2.0-2.1, CLS 0; server response 120-130 ms.
- Filmstrips of four of them: the two good ones paint the finished hero once at ~1.7 s; in the two slow ones nothing is painted until ~2.5-2.6 s, and in the worst (also TBT 810 ms) that first paint is the loader curtain. The curtain was not changed (design decision).
- Only change: al-khail road photo w720 40 -> 32 KB, w960 89 -> 73 KB (shared with Building Wraps).

### Bridge banners (2026-11-27, a UI run said mobile SI 3.6, desktop SI 1.8)
- Four API rounds on the deployed code (`00c053a`): mobile perf 97-98, FCP 1.4, LCP 2.3, TBT 0-40 ms, CLS 0, SI 3.5 / 2.5 / 2.5 / 2.5 s; desktop perf 99-100, LCP 0.4-0.6, TBT 10-50 ms, CLS 0-0.003, SI 1.0 / 1.1 / 1.4 / 1.1 s. Wallscapes, measured alongside: mobile SI 2.7-3.1, desktop 1.1-1.5.
- Filmstrips: the finished first screen arrives in one paint. The slow mobile run (the first one) and the slow desktop run paint later (about 2.3-2.4 s instead of 1.4 s); two other desktop runs show the loader curtain at 1.4 s. No page change made (render-blocking CSS, unused Bootstrap CSS and the curtain stay as above).

### Sports Personalities (2026-12-01, UI report mobile SI 4.0, accessibility 97)
- One `₹` on a page downloaded the 43 KB Nunito latin-ext font (end of the critical chain). U+20B9 is now outside that range in `v2-fonts.css`; the system font draws it. Check which characters pull a `-latin-ext` file before accepting it.
- Card images in database rows must not depend on git-ignored uploads: a missing `-w720` copy left the `<img>` without width/height and staging loaded a 2.5 MB PNG. Put optimised copies under `public/assets/img/<page>/`.
- Four API runs after: mobile 97-98, TBT 0, CLS 0, accessibility 100, SI 3.1-3.9 s; desktop SI 1.2-1.6 s.

### PR agency (2026-12-04, UI report mobile SI 4.1, desktop 1.9)
- A "See More" fit check read `scrollHeight` on fonts.ready and load: forced reflow (64 ms desktop). It now runs in an IntersectionObserver callback when the list is near the screen.
- Shared `service-new/` card images had only 480/960: phones with a ~620-660 px slot loaded 960. Add `-w720`.
- Icons shown at 56 px: ship a 56 px file with a 2x `srcset`.
- Mobile filmstrip: finished first screen in one paint at ~2.6 s; render-blocking and unused CSS left as before.

### Transit media (2026-12-07, UI report mobile SI 4.1, desktop 1.9; ~2,450-node page)
- **A logo marquee placed right after the hero runs inside the test window:** its IntersectionObserver (~1.5 screens) made 88 logos eager at once, plus two endless tracks, the logo float and an 88-tile flip-in. Pages in `config/v2.php` `quiet_marquee` (`main.sv2-quiet-mq`) keep it still and lazy until `.sv2-live` (first scroll / touch / click / key, or 8 s; `service-v2.js`). Logo requests before interaction 44 -> 6-11.
- **The section tone pass** (`service-v2.js`, `getComputedStyle` on every div/a/li of every DB row) forced a full-page style recalc at start-up (126 ms phone). It now runs per row from an IntersectionObserver (read all, then write); prove the same marks by dumping `.sv2-on-dark` / `.sv2-bg-reset` paths before/after on several pages (identical on 5).
- Local tools for this (scratch, re-create when needed): a CDP `Performance.getMetrics` loop (fresh headless Chrome per run, 4x CPU, 412 px; pause ~3 s between runs or the port is still busy) and a `Tracing` capture grouped by `LayoutInvalidationTracking` reason. Back-to-back totals were within noise; the trace is what shows causes.
- **Trace finding:** most layout time on a long page is the web fonts swapping AFTER first paint (two full relayouts, 470-690 ms each at 4x, reason "Fonts changed"), even though the fonts are preloaded. Only `font-display: optional` (or fewer font files) removes it: a brand decision, not taken yet.
- YouTube facade thumbnails can be self-hosted: `public/assets/img/video/<id>.webp` is used by the template when it exists (34 -> 20 KB, cached a year).
- **Lazy work that sets final colours must still finish without scrolling.** Toning rows only when they came near the screen dropped accessibility to 97: Lighthouse never scrolls, so dark rows far below kept dark text. Near rows are toned by the observer; the rest after load, one row per idle callback. After the deploy the UI report said SI 4.1 -> 3.6 s.
