# Service pages: style and structure guide (rebuild any remaining service page)

For any coding agent (Codex, Claude, a developer) who rebuilds one of the remaining DataMySite service pages so it matches the
20 pages already rebuilt (outdoor, celebrity, PR, transit, airline and airport pages). This file is self-contained: the
owner rules, the component markup, the config switches, the tests and the rollout steps are all here. Deeper history is in the
files listed in section 11.

Written 2026-12-08 from the live code and the local database (reference rows quoted below exist locally and on staging/production).

---

## 1. How a service page is built

```
URL /transit-media/bus-advertising
 -> ServiceController (loads Services by slug: $service, $subservice, $mainservice, $blogs, $publications)
 -> web.services-new.master-service
 -> resources/views/_v2-overrides/web/services-new/master-service.blade.php   (@include of the V2 template)
 -> resources/views/web/services-v2/page.blade.php                           (THE template, for every service page)
      loads assets/css/service-v2.css + assets/js/service-v2.js (+ the shared home-v2.css / home-v2.js design system)
      renders the page's rows from table service_sections (active, ordered by sort_order)
```

- **Content lives in the database**, not in git: table `service_sections`
  (`id, service_id, area, section_key, type, title, content, sort_order, is_active`). `content` is Blade and runs on the live site.
- **Styles live in git** and are shared: `public/assets/css/service-v2.css` (service blocks) and `public/assets/css/home-v2.css`
  (the `hv2-*` design system). Every class below already works on every service page. **Rebuilding a page = writing new
  rows that use these classes. No CSS change is needed** unless you invent a new block (see section 9).
- `area`: `head` (the legacy `styles` row, leave it), `main` (the page body), `after_main` (JSON-LD `script` rows), `scripts`.
- `type`: `hero`, `content`, `faq`, `blogs`, `script`, `style`.
- `<main>` gets `class="main hv2 sv2 [sv2-clean] [sv2-quiet-mq]"` and `data-sv2-group` (main service slug), `data-sv2-page`, `data-sv2-name`.

### What the template does with special rows
- **Hero row (`type=hero`)**: only the text column `.head-para-service` is used, verbatim and in order. The template draws its own
  breadcrumb, enquiry form card and background. The background comes from the row's inline `background-image`, or
  `public/assets/img/service-new/<slug>.jpg|png`, and phones get the `-w960.webp` sibling. Any form markup inside the row is ignored.
  Add class `sv2-hero-title-first` so the H1 is the big headline and the H2 is the sub line.
- **FAQ row (`type=faq`)**: the cards (`h5.faq-title` + `.card-body`) are parsed into an H2 + H3 accordion and ONE FAQPage
  JSON-LD per page. It is skipped when another row or snippet already has a FAQPage.
- **Schema**: the template adds BreadcrumbList, Service (`partials/service-schema`) and FAQPage only when no row or snippet already
  carries that type. Rebuilt pages carry their own `Service` JSON-LD in an `after_main` `script` row (sort 60).
- **Row cache**: rendered HTML is cached per row (key includes `updated_at`), so an update shows at once. Rows that read
  `$errors/old()/session()/request()/auth` are never cached.
- **Case studies**: rows with `v2_case_studies()` are dropped automatically when the page has no case studies.
- Only one extra `<form>` survives in rows: `form.sv2-lead-form` (quote modal, posts to `route('enquiry.planner.submit')`).

### Blade helpers available inside rows
`url()`, `URL::to()`, `route()`, `v2_wa_url()` (WhatsApp link), `v2_biz('phone_display')`, `v2_google_score()`, `v2_reviews()`,
`v2_case_studies()`, `v2_case_studies_named([...])`, `v2_img($path, $sizes)` (width/height/srcset attributes),
`@include('web.home-v2.clients-marquee')`, and the variables `$service`, `$subservice`, `$mainservice`, `$blogs`, `$publications`.

---

## 2. Owner rules (must follow)

1. **Clean structure.** There are no 3D pieces, glows, globe or process rings. Add the MAIN service slug to `config/v2.php`
   `clean_groups`; it covers every page under it. Outdoor, celebrity, PR and transit (incl. bus, metro, taxi, tram, truck, boat
   and private airport) and seo-services are already in. New groups: digital-advertising, digital-marketing, event-marketing,
   experiential-marketing, global-marketing, influencer-marketing, lead-generation, radio-advertising, sponsorships,
   website-development, creative-and-cgi-advertising. Add each one when its first page is rebuilt.
2. **Hero: no buttons, no badges or chips**, even when the content brief asks for them. The hero text ends with one quote line:
   ```html
   <span><strong>Get a Quote in 60 Minutes → · <a href="{{ v2_wa_url() }}" target="_blank" rel="noopener">WhatsApp {{ v2_biz('phone_display') }}</a></strong></span>
   ```
   The text may vary slightly ("Get an Exact Quote in 60 Minutes"). Tell the owner which brief button this line replaced.
3. **The final CTA band keeps two buttons**: "Get a Quote" (opens the quote modal) + WhatsApp.
4. **One table per page.** Any other tabular content becomes cards (`sv2-cmp-card`, `sv2-tr-price-card`).
5. **Keep the original URL, meta and SEO text intent.** One H1 (in the hero); section titles are H2; card titles are H3.
6. **Brand colours only:**
   - green `#0b3d2e` (`var(--green)`), dark green `var(--green-d)`, coral `#e04a43` (`var(--coral)`)
   - small coral text on light backgrounds uses `#b8302a` (passes 4.5:1); on dark panels use `#f29c90`
   - gold stars `#a8780c`
   - never invent new colours in a row's inline style
7. **Never hard-code `https://datamysite.com` in PHP/Blade/JS code.** In rows, prefer `{{ url('/path') }}`. Old rows contain
   absolute live links; the `RewriteProductionUrls` middleware rewrites them on staging and local.
8. **Never delete rows.** Hide old ones with `is_active=0` (every change keeps a revision).
9. **Blog block:** keep the `blogs` row (only change its `sort_order`) unless the owner asks to remove it. On some pages the owner
   asked, and the row was hidden.
10. **The quote modal (`#sv2-quote-modal`) exists once per page**, inside one row (the planner / "why us" row). Every other
    "Get a Quote" button just opens it with `data-sv2-open="sv2-quote-modal"`.
11. Spokesperson quotes are cited as `Abhishek, DataMySite Marketing` (some airline/airport rows say `Abhishek, DataMySite`).
12. Do not change backend logic, routes or the DB schema on a content/front-end task.
13. **The brands (client logo) row comes directly after the hero**, even when a content brief lists another section first. Give it
    the `sort_order` between the hero and the first content row (hero 20, brands 22) and add the page slug to `config/v2.php`
    `quiet_marquee`.

---

## 3. Standard page skeleton (sort order and typical rows)

Leave gaps of 2 so rows can be inserted later. Use page-prefixed `section_key`s (`bus-explained`, `bus-faqs`, …), except the
shared `hero`, `brands-we-work-with`, `what-our-clients-say` and `blogs`.

| sort | row (example key) | block (section 5) |
|---|---|---|
| 10 | `styles` (area `head`) | leave as is |
| 20 | `hero` (`type=hero`) | 5.1 |
| 21-22 | `brands-we-work-with` | client marquee 5.2, always directly after the hero (rule 13) |
| 24 | `<p>-stats` (optional) | stats 5.3 |
| 24-26 | `<p>-explained` / `<p>-what-is` | explain 5.4, agency 5.5 or points list 5.17 |
| 26-30 | formats / services / airports | format carousel 5.6, card grid 5.13 |
| 30-32 | locations / zones | map 5.7 or points list |
| 32 | prices | ONE price table 5.8, or price cards 5.22 |
| 34 | compare / choose | compare cards 5.14 |
| 34-40 | process | process steps 5.9 |
| 36-40 | who it suits / audience / industries | card grid 5.13, audience cards 5.23, industry tiles 5.19 |
| 38-44 | case studies | case slider 5.10 |
| 38-48 | why us + **quote modal** | planner 5.11 / split planner 5.12 / transit why 5.24 |
| 40-50 | `what-our-clients-say` | reviews 5.15 |
| 42 | related pages | format carousel (3 photo cards) or link cards |
| 50 | `<p>-faqs` (`type=faq`) | FAQ 5.16 |
| 52 | `<p>-quote-cta` | final CTA 5.18 |
| 54-56 | `blogs` (`type=blogs`), related reading | keep / 5.21 |
| 60 | `<p>-service-schema` (area `after_main`, `type=script`) | Service JSON-LD (section 6) |

Reference pages to copy from (service id / slug):
- 1 `outdoor-advertising` (hub)
- 16 `billboards-advertising`
- 4 `celebrity-marketing`
- 23 `sport-personalities`
- 3 `public-relations-pr-coverage`
- 7 `transit-media`
- 30 `airline-advertising`
- 67 `airport-advertising`
- 69 `dubai-airport`
- 70 `sharjah-airport`
- 71 `indian-airport`

The closest match for most remaining pages is an airport sub-page (69/71): a short, link-light page with cards.

---

## 4. Shared conventions inside rows

- Section wrappers: `<section class="…"><div class="container">…</div></section>` (legacy-style blocks), or
  `<section class="hv2-section …"><div class="hv2-container">…` (home-system blocks: marquee, stats, process, cases, reviews, CTA).
- Generic section heading: `<div class="sv2-wrap-head"><h2>…</h2><p>…</p></div>`.
- `sv2-cel` on a section = link colour + card-grid tweaks shared by the celebrity / PR / transit / airport blocks. Add it to
  card and list sections.
- `sv2-wrap-types` = the light card-section wrapper. Combine it with a page-specific marker (`sv2-air-formats`,
  `sv2-pr-services`, …). Markers are optional hooks, not required.
- Some names in the skeletons below have no CSS of their own and are still needed:
  - IDs and JS hooks: `sv2-quote-modal`, `sv2-quote-title`, `sv2-loc-<key>`, `sv2-ind-<n>`
  - structural wrappers styled through their parent: `sv2-explain-body`, `sv2-loc-mapbox`, `sv2-loc-panel`, `sv2-process-lead`,
    `sv2-tr-why-main`, `sv2-transit-points`, `sv2-cmp-card`
  - page markers: `sv2-tr-prices`, `sv2-pr-results`, `sv2-cel-industries`, `sv2-pr-text`, `sv2-air-*`
  
  Keep them as shown.
- Motion: `data-reveal="up"` (+ `data-delay="1..5"`) on blocks, `data-split` on display headings, `data-stagger` on grids,
  `data-count="80" data-suffix="+"` on numbers. Legacy blocks get reveal hooks automatically.
- Images: always `width`, `height`, `loading="lazy"`, `decoding="async"`, WebP, and `srcset`/`sizes` with `-w480/-w720/-w960`
  siblings (section 7).
- Icons: `<i class="bi bi-…" aria-hidden="true"></i>`, **only icons from the subset list in section 7**.
- Links to other service pages: `{{ url('/transit-media/taxi-advertising') }}`.

---

## 5. Component catalog

Each entry gives the markup skeleton (repeat the marked child as needed) and the reference row to copy the full markup from
(`service_id / section_key`). Read the full row with `GET /api/v1/service-sections/{id}` or tinker before copying.

### 5.1 Hero (`type=hero`) — ref `7 / hero`
```html
<!-- Page Title -->
<div class="page-title dark-background" data-aos="fade" style="background-image: url('{{URL::to('public/assets/img/service-new/'.$service->slug.'.jpg')}}');">
  <div class="container head-container-service"><div class="row">
    <div class="col-lg-8 head-para-service sv2-hero-title-first">
      <h1>Bus Advertising in Dubai and the UAE</h1>
      <h2>Optional sub line</h2>            <!-- optional -->
      <p>One or two sentences: what, where, price hint.</p>
      <span><strong>Get a Quote in 60 Minutes → · <a href="{{ v2_wa_url() }}" target="_blank" rel="noopener">WhatsApp {{ v2_biz('phone_display') }}</a></strong></span>
    </div>
  </div></div>
</div><!-- End Page Title -->
```
The hero photo is `public/assets/img/service-new/<slug>.jpg` plus a `-w960.webp` sibling under 90 KB (section 7).

### 5.2 Client logo marquee — ref `7 / brands-we-work-with`
```html
<section class="hv2-section hv2-dark hv2-clients" id="hv2-brands">
  <span class="hv2-watermark" data-parallax="0.12" aria-hidden="true">Clients</span>
  <div class="hv2-container"><div class="hv2-head">
    <h2 class="hv2-display hv2-h2" data-split>Trusted by brands <span class="hv2-outline">across the UAE</span></h2>
  </div></div>
  @include('web.home-v2.clients-marquee')
</section>
```
It sits right after the hero (rule 13), so add the page slug to `config/v2.php` `quiet_marquee` (section 8).
The split head with an eyebrow and a side lead is in `1 / brands-we-work-with`.

### 5.3 Stat boxes (4) — ref `1 / our-successful-projects`
```html
<section class="hv2-section hv2-tint hv2-stats sv2-projects" id="hv2-stats"><div class="hv2-container">
  <div class="hv2-stats-grid" data-stagger>
    <div class="hv2-stat hv2-glass hv2-glass--light" style="--b: 0" data-reveal="up" data-delay="1">
      <div class="hv2-stat-num hv2-display"><span data-count="1200" data-suffix="+">1,200<sup>+</sup></span></div>
      <div class="hv2-stat-label">campaigns delivered</div></div>
    <!-- x4, --b: 0..3, data-delay 1..4 -->
  </div></div></section>
```

### 5.4 Explain (dark, image + text) — ref `1 / dubai-outdoor-advertising-explained`
```html
<section class="sv2-explain"><div class="container"><div class="sv2-explain-grid">
  <figure class="sv2-explain-media"><img src="…-w960.webp" srcset="…" sizes="(max-width: 991px) 92vw, 40vw" width="612" height="408" alt="…" loading="lazy" decoding="async"></figure>
  <div class="sv2-explain-body"><h2>…</h2><p>…</p><h3>…</h3><ul><li>…</li></ul></div>
</div></div></section>
```

### 5.5 Agency (text + image, optional quote) — ref `1 / your-outdoor-advertising-agency-in-dubai`, text-only short answer `23 / sports-short-answer`
```html
<section class="sv2-agency"><div class="container"><div class="sv2-agency-grid">
  <div class="sv2-agency-body">
    <h2>…</h2><p>…</p><ul><li><b>Lead.</b> text</li></ul>
    <figure class="sv2-agency-quote"><blockquote><p><em>"…"</em></p><cite>Abhishek, DataMySite Marketing</cite></blockquote></figure>
  </div>
  <figure class="sv2-agency-media"><img … sizes="(max-width: 991px) 92vw, 38vw" width="960" height="640" loading="lazy" decoding="async"></figure>
</div></div></section>
```
A standalone quote: `<section class="sv2-wrap-types sv2-cel"><div class="container"><div class="sv2-agency-quote"><blockquote>…</blockquote></div></div></section>`
(ref `23 / sports-expert-note`).

### 5.6 Photo card carousel (formats / services / related pages) — ref `7 / transit-services`, related `69 / dxb-related`
```html
<section class="sv2-formats" data-sv2-carousel><div class="container">
  <div class="sv2-formats-head">
    <div class="sv2-formats-intro"><h2>…</h2><p>…</p></div>
    <div class="sv2-car-nav">
      <button type="button" class="sv2-car-prev" aria-label="Previous formats"><i class="bi bi-arrow-left" aria-hidden="true"></i></button>
      <button type="button" class="sv2-car-next" aria-label="Next formats"><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
    </div>
  </div>
  <div class="sv2-car-viewport" role="region" aria-roledescription="carousel" aria-label="…" tabindex="0"><div class="sv2-car-track">
    <article class="sv2-format-card">
      <figure class="sv2-format-media"><a href="{{ url('/…') }}" tabindex="-1" style="display:block;height:100%"><img src="…-w960.webp" srcset="…-w480.webp 480w, …-w960.webp 960w, …-w1440.webp 1440w" sizes="(max-width: 767px) 86vw, (max-width: 991px) 46vw, 31vw" width="960" height="567" alt="…" loading="lazy" decoding="async"></a></figure>
      <div class="sv2-format-body">
        <h3>…</h3><p>…</p>
        <ul class="sv2-format-tags"><li class="sv2-format-tags-label">Best for</li><li>Retail</li><li>Real estate</li></ul>  <!-- optional -->
        <a class="hv2-btn hv2-btn--dark" href="{{ url('/…') }}"><span>Explore … <i class="bi bi-arrow-right"></i></span></a>
      </div>
    </article>
    <!-- more cards -->
  </div></div>
</div></section>
```
- Image-on-top cards without a button: `sv2-wrap-card sv2-wrap-card--media` > `figure.sv2-wrap-media` + `div.sv2-wrap-media-body`
  inside the same carousel shell (ref `4 / celebrity-endorsement-services`; the wrapper there is
  `section.sv2-wrap-types.sv2-cel.sv2-cel-services > div.container[data-sv2-carousel]`).
- Blog/article carousel: `23 / sports-guides`.

### 5.7 Location map (Leaflet, markers + cards) — ref `1 / prime-outdoor-advertising-locations-in-dubai`, text cards `7 / transit-areas`
```html
<section class="sv2-locations" data-sv2-locations><div class="container">
  <div class="sv2-loc-head"><h2>…</h2><p>…</p></div>
  <div class="sv2-loc-grid">
    <div class="sv2-loc-mapbox">
      <div class="sv2-loc-map" data-center="25.18,55.27" data-zoom="11" data-leaflet-js="{{URL::to('public/assets/vendor/leaflet/leaflet.js')}}" data-leaflet-css="{{URL::to('public/assets/vendor/leaflet/leaflet.css')}}" role="region" aria-label="Map of …"><span class="sv2-loc-loading">Loading map</span></div>
      <p class="sv2-loc-hint">Select a marker to see the location.</p>
    </div>
    <div class="sv2-loc-panel" aria-live="polite">
      <article class="sv2-loc-card" id="sv2-loc-szr" data-loc="szr" data-lat="25.214" data-lng="55.279">
        <figure class="sv2-loc-photo"><img … sizes="(max-width: 991px) 92vw, 34vw" width="720" height="456" loading="lazy" decoding="async"></figure>
        <div class="sv2-loc-body"><h3>…</h3><p>…</p></div>
      </article>
      <!-- one card per marker; a card without a photo: add class sv2-loc-card--text and omit the figure -->
    </div>
  </div>
</div></section>
```

### 5.8 Price table (the ONE table) — ref `1 / outdoor-advertising-dubai-prices-2026`, 3 columns `3 / pr-cost`
```html
<section class="sv2-prices sv2-compare sv2-cel"><div class="container">
  <h2>…</h2><p>…</p>
  <div class="table-responsive sv2-price-wrap"><table class="table sv2-price-table sv2-compare-table">
    <thead><tr><th scope="col">Option</th><th scope="col">Approx. (AED)</th><th scope="col">Best for</th></tr></thead>
    <tbody><tr><th scope="row">…</th><td>…</td><td>…</td></tr></tbody>
  </table></div>
  <p>Note …</p>
  <div class="sv2-pr-action"><button type="button" class="hv2-btn hv2-btn--primary hv2-btn--3d" data-sv2-open="sv2-quote-modal" aria-haspopup="dialog"><span>Get … Rates in AED <i class="bi bi-arrow-right"></i></span></button></div>
</div></section>
```
For a 2-column table, drop `sv2-compare sv2-cel` and `sv2-compare-table`. Write prices as the content brief words them; say what changes the price.

### 5.9 Process steps — ref `71 / ind-process` (5), `23 / how-we-sign-an-athlete` (6, 3 x 2), `7 / transit-process` (6 in one row)
```html
<section class="hv2-section hv2-green hv2-process sv2-process" id="hv2-process">
  <div class="hv2-process-fx" aria-hidden="true"><span class="r1"></span><span class="r2"></span><span class="r3"></span></div>
  <div class="hv2-container">
    <div class="hv2-head">
      <h2 class="hv2-display hv2-h2" data-split>How We Run Your <span class="hv2-outline">… Campaign</span></h2>
      <p class="hv2-lead sv2-process-lead" data-reveal="up" data-delay="1">Optional one line.</p>
    </div>
    <div class="hv2-steps" data-steps>
      <span class="hv2-step-link" style="--i: 0" aria-hidden="true"><i></i></span>   <!-- (steps - 1) links, --i 0.. -->
      <div class="hv2-step hv2-step--1" data-reveal="up" data-delay="1">
        <span class="hv2-step-no hv2-display" aria-hidden="true">01</span>
        <div class="hv2-step-badge"><span>1</span><i class="bi bi-chat-dots"></i></div>
        <h3>…</h3><p>…</p>
        <span class="hv2-step-bar" aria-hidden="true"></span>
      </div>
      <!-- hv2-step--2 … -->
    </div>
  </div>
</section>
```
- Section modifiers: `sv2-process--five`, `sv2-process--six` (3 x 2, no lines), `sv2-process--six-line` (6 in one row on
  desktop, with lines).
- `sv2-process--wide-foot` + `<p class="sv2-process-foot">` gives a full-width footnote.
- Long step titles use `<h3 class="sv2-step-title">`.
- `.hv2-process-fx` is hidden automatically on clean groups.
- Since 2026-12-11 the 21 process sections listed in `app/Support/process-art.php` can show as a scroll-driven open book
  (`V2_PROCESS_BOOK`, `book-v2.css/js`). Keep storing step cards as above: the book is built at render time. A new
  process section gets the book only when its `section_key` is added to `process-art.php` (one drawing per step).

### 5.10 Case-study slider — ref `30 / airline-case-studies` (copy the whole row unchanged, change the heading/lead)
It is a `hv2-section hv2-dark hv2-cases sv2-pr-results` section that loops `v2_case_studies()`; the page's case studies are picked
automatically. A celebrity-style grid of named cases: `4 / celebrity-case-studies` (`v2_case_studies_named([...])`).

### 5.11 Planner CTA + quote modal (centred) — ref `1 / speak-with-our-planning-team`
```html
<section class="sv2-planner sv2-planner--cta"><div class="container">
  <div class="sv2-planner-copy">
    <h2>Speak With Our Planning Team</h2><p>…</p>
    <figure class="sv2-agency-quote sv2-planner-quote">…</figure>            <!-- optional -->
    <button type="button" class="hv2-btn hv2-btn--primary hv2-btn--3d" data-sv2-open="sv2-quote-modal" aria-haspopup="dialog"><span>Get My Quote <i class="bi bi-arrow-right"></i></span></button>
  </div>
</div>
<!-- QUOTE MODAL: copy verbatim from 1 / speak-with-our-planning-team; change only service value, kicker, title, thanks text -->
<div class="sv2-modal" id="sv2-quote-modal" role="dialog" aria-modal="true" aria-labelledby="sv2-quote-title" hidden> …
  <form class="sv2-lead-form" id="sv2-lead-form" method="post" novalidate data-sv2-lead data-endpoint="{{ route('enquiry.planner.submit') }}">
    @csrf <input type="hidden" name="service" value="Bus Advertising"> … (name, email, mainphone + phone, budget, dates, description)
  </form> … <div class="sv2-thanks" …> … </div>
</div>
</section>
```
A bullet list inside the centred copy becomes a left-aligned column automatically.
A centred "Speak with us" without a modal (the modal is elsewhere): ref `30 / airline-speak`
(`section.testimonials.section.sv2-cel` + `sv2-wrap-head` + `div.sv2-pr-action` button).

### 5.12 Split planner ("why us", two columns, holds the modal) — ref `30 / airline-why-dms` (text + tiles), `69 / dxb-why-dms` (text + quote + button)
```html
<section class="sv2-planner sv2-planner--cta sv2-planner--split"><div class="container"><div class="sv2-planner-copy">
  <div class="sv2-split-l"><h2>…</h2><p>…</p><figure class="sv2-agency-quote sv2-planner-quote">…</figure></div>
  <div class="sv2-split-r">
    <p class="sv2-split-lead">What that means for you:</p>
    <ul class="sv2-split-tiles"><li><strong>Lead.</strong> text</li> <!-- x4 --></ul>
  </div>
</div></div>
<!-- quote modal here (5.11) -->
</section>
```
Add `sv2-planner--quote` when the right column is the quote + the `sv2-pr-action` button (69).

### 5.13 Card grid (2 / 3 / 4 / 5 columns, optional link cards) — ref `71 / ind-corridor` (3), `71 / ind-who-it-suits` (5), `30 / airline-pair-airport` (link cards), `3 / pr-services` (icon cards)
```html
<section class="sv2-wrap-types"><div class="container">
  <div class="sv2-wrap-head"><h2>…</h2><p>…</p></div>
  <div class="sv2-wrap-grid sv2-wrap-grid--3">                 <!-- none = auto, --2, --3, --5 -->
    <article class="sv2-wrap-card"><h3>…</h3><p>…</p></article>
    <article class="sv2-wrap-card sv2-wrap-card--link">       <!-- the whole card is clickable -->
      <h3><a href="{{ url('/…') }}">…</a></h3><p>…</p>
      <span class="sv2-wrap-more" aria-hidden="true">Explore … <i class="bi bi-arrow-right"></i></span>
    </article>
  </div>
  <p class="sv2-wrap-foot">Optional closing line.</p>
</div></section>
```
- Icon card: `<img class="sv2-pr-ico" src="…-w56.webp" srcset="…-w56.webp 1x, ….webp 2x" width="56" height="56" …>` as the
  first child (ref `3 / pr-services`).

### 5.14 Compare cards (instead of a 2nd table) — ref `30 / airline-magazine-vs-screen`, 8 cards `71 / ind-airports`
```html
<section class="sv2-wrap-types"><div class="container">
  <div class="sv2-wrap-head"><h2>…</h2></div>
  <div class="sv2-wrap-grid sv2-wrap-grid--2">
    <article class="sv2-wrap-card sv2-cmp-card"><h3>…</h3>
      <ul class="sv2-cmp-list"><li><strong>Best for:</strong> …</li><li><strong>Approx cost:</strong> …</li></ul>
    </article>
  </div>
  <p class="sv2-cmp-note">Advice line.</p>
</div></section>
```

### 5.15 Google reviews slider — ref `1 / what-our-clients-say`
Copy the row unchanged. It loops `v2_reviews()` and shows `v2_google_score()`. Only the eyebrow/intro text may change.

### 5.16 FAQ (`type=faq`) — ref `1 / outdoor-advertising-dubai-faqs`
```html
<section id="bus-faqs" class="blog-section section faq-new-section"><div class="container"><div class="row gy-4 first-row"><div class="col-lg-12">
  <h2 class="text-center">Bus Advertising FAQs</h2>
  <div class="faq" id="accordion-bus">
    <div class="card">
      <div class="card-header" id="faqHeading-300"><div class="mb-0"><h5 class="faq-title"><span class="badge">&nbsp;</span>Question?</h5></div></div>
      <div id="faqCollapse-300" class="collapse show"><div class="card-body"><p>Answer.</p></div></div>
    </div>
    <!-- unique ids per card; only the first card has "show" -->
  </div>
</div></div></div></section>
```
- Aim for 8-12 questions.
- One FAQPage per page: if an old FAQ row or a snippet also exists, hide it (`is_active=0`).

### 5.17 Points list (simple bullet section) — ref `7 / transit-why-works`, `30 / airline-explained`
```html
<section class="testimonials section sv2-cel"><div class="container">
  <div class="sv2-wrap-head"><h2>…</h2></div>
  <ul class="sv2-transit-points"><li><strong>Lead.</strong> text</li></ul>
</div></section>
```
A boxed rules list: `div.sv2-route-plan > ul` inside `sv2-wrap-types sv2-cel` (ref `4 / celebrity-endorsement-rules-uae`).

### 5.18 Final CTA band — ref `1 / outdoor-advertising-quote-cta`
Copy the row. Keep the two buttons (`data-sv2-open="sv2-quote-modal"` + `v2_wa_url()`) and change the eyebrow, title and text.
The globe markup inside can stay: clean groups hide it.

### 5.19 Industry tiles with one shared text panel (8 tiles) — ref `4 / industries-for-celebrity-campaigns`, `7 / transit-industries`
```html
<section class="sv2-wrap-types sv2-cel sv2-cel-industries"><div class="container">
  <div class="sv2-wrap-head"><h2>…</h2><p>…</p></div>
  <div class="sv2-ind" data-sv2-reveal>
    <article class="sv2-ind-item">
      <h3><button type="button" class="sv2-ind-tile" aria-expanded="true" aria-controls="sv2-ind-1"><i class="bi bi-buildings" aria-hidden="true"></i><span>Real estate.</span></button></h3>
      <div class="sv2-ind-panel is-open" id="sv2-ind-1"><p>…</p></div>
    </article>
    <!-- 8 items, ids sv2-ind-1..8, only the first expanded/is-open -->
  </div>
</div></section>
```
Simple tiles without a panel (12 = 6 x 2): `<ul class="sv2-pr-ind"><li><i class="bi bi-…" aria-hidden="true"></i><span>Name</span></li></ul>`
(ref `3 / pr-industries`).

### 5.20 Talent roster and vetting checklist (celebrity-type pages)
- Roster rows linking to sub-pages: `div.sv2-roster > article.sv2-roster-row.sv2-roster-row--link`, containing `span.sv2-roster-no`,
  `h3`, `p` and `a.sv2-roster-go` (with a `visually-hidden` label and the `bi-arrow-up-right` icon). Ref `4 / celebrities-we-work-with`.
- Vetting checklist: `div.sv2-vet` > `div.sv2-vet-side` (`sv2-wrap-head` + `div.sv2-vet-wontdo`) + `div.sv2-vet-panel`
  (`article.sv2-vet-item` > `span.sv2-vet-mark` with `bi-check2`, `h3`, `p`). Ref `4 / how-we-choose-a-celebrity`.

### 5.21 PR blocks
- Outlet prompt under a carousel: `div.sv2-pr-pick` inside `section.sv2-formats.sv2-pr-formats` (ref `3 / pr-publications`).
- Publication logo tiles: `section.testimonials.section.sv2-cel.sv2-pr-featured` looping `$publications`; a tile without a logo is
  `.pub-item.sv2-pr-text` with `span.sv2-pr-mark` (ref `3 / pr-featured-in`).
- Related reading (3 link boxes): `section.sv2-wrap-types.sv2-cel.sv2-pr-reading` > `sv2-wrap-head` + `ul > li > a` (text + `bi-arrow-right`).
  Ref `3 / pr-related-reading`.
- Centred action button under any block: `<div class="sv2-pr-action">button</div>`.

### 5.22 Price cards (when prices are grouped by format; no table) — ref `7 / transit-costs`
```html
<section class="sv2-tr-prices"><div class="container">
  <div class="sv2-wrap-head"><h2>…</h2><p>…</p></div>
  <div class="sv2-tr-price-grid">
    <article class="sv2-tr-price-card">
      <div class="sv2-tr-price-top"><span class="sv2-tr-price-ico" aria-hidden="true"><i class="bi bi-taxi-front"></i></span><h3>Taxi</h3></div>
      <p class="sv2-tr-price-unit">Approx. AED per month</p>
      <ul class="sv2-tr-price-list"><li><span>Taxi rooftop screen</span><b>1,250 per taxi</b></li></ul>
    </article>
  </div>
  <div class="sv2-tr-drivers"><h3>What changes the price</h3><ul class="sv2-tr-driver-list"><li><i class="bi bi-…"></i><span>…</span></li></ul></div>
  <div class="sv2-tr-price-cta"><p>…</p><button class="hv2-btn hv2-btn--primary hv2-btn--3d" data-sv2-open="sv2-quote-modal" …>…</button></div>
</div></section>
```

### 5.23 Audience cards (4 / 2 / 1 columns) — ref `7 / transit-audience`
`section.sv2-tr-aud` > `sv2-wrap-head` + `div.sv2-tr-aud-grid` > `article.sv2-tr-aud-card` containing `span.sv2-tr-aud-ico`, `h3`,
`ul.sv2-format-tags` and `p.sv2-tr-aud-where` (`bi-geo-alt` + span). An optional dark note cell `div.sv2-tr-aud-note` fills the 8th slot.

### 5.24 Transit "why us" (dark band, points + quote card + modal) — ref `7 / transit-why-dms`
`section.sv2-tr-why` > `div.sv2-tr-why-grid` with two children:
- `div.sv2-tr-why-main`: `h2` + `ul.sv2-tr-why-points > li` (`span.sv2-tr-why-ico` + `p`)
- `figure.sv2-tr-why-quote`: `i.sv2-tr-why-mark`, `blockquote`, and the modal button

The quote modal follows inside the same section.

### 5.25 Trust strip (micro-bento credentials) — ref `7 / transit-trust` (built, currently hidden on /transit-media)
`section.sv2-tb` > `ul.sv2-tb-grid` > `li.sv2-tb-anchor` (dark, 2 rows), plus `li`, `li.sv2-tb-loc`, `li.sv2-tb-soft`, `li.sv2-tb-wide` tiles.
They use `span.sv2-tb-num`, `span.sv2-tb-ico`, `span.sv2-tb-stars`, `span.sv2-tb-row` and `span.sv2-tb-key`. Copy the whole row.

### 5.26 Automatic behaviour (do not fight it)
- `service-v2.js` tags legacy content for reveals.
- It marks dark rows `.sv2-on-dark` / `.sv2-bg-reset`, so text turns light on dark backgrounds automatically. Do not add inline text colours.
- `home-v2.js` puts `.hv2-asleep` on off-screen sections (pauses animations).
- `.sv2-live` starts the quiet marquee on first interaction or after 8 s.
- The carousel, map, industry panel and quote modal are wired by `data-sv2-carousel`, `data-sv2-locations`, `.sv2-ind`,
  `data-sv2-open` / `data-sv2-close` / `data-sv2-lead`.

---

## 6. Service JSON-LD row (`area=after_main`, `type=script`, sort 60) — ref `4 / celebrity-marketing-schema`, `7 / transit-service-schema`
```html
<script type="application/ld+json">
{ "@context": "https://schema.org", "@type": "Service", "serviceType": "Bus advertising",
  "name": "Bus Advertising in Dubai", "url": "{{ url('/transit-media/bus-advertising') }}",
  "areaServed": {"@type": "Country", "name": "United Arab Emirates"},
  "provider": { "@type": "Organization", "name": "DataMySite Marketing", "telephone": "+971525287259",
    "url": "{{ url('/') }}", "image": "{{ url('/public/assets/img/logo.png') }}",
    "address": { "@type": "PostalAddress", "streetAddress": "Office 205, Al Bayan Building, Dubai Investment Park 1",
      "addressLocality": "Dubai", "addressCountry": "AE" } } }
</script>
```
Do not add FAQPage or BreadcrumbList by hand: the template does it. The full schema per page is recorded in `.claude/rollout-schemas.md`.

---

## 7. Icons and images

**Icons.**
- Rebuilt pages (`fast_pages`) load only a subset font (`public/assets/vendor/bootstrap-icons/bi-v2.css`, 82 glyphs).
- Its generator script is not in the repo, so **use only these icons**:

`bi-activity bi-airplane bi-arrow-left bi-arrow-right bi-arrow-up bi-arrow-up-right bi-bezier bi-boombox bi-box-arrow-up-right
bi-braces-asterisk bi-briefcase bi-broadcast bi-building bi-building-check bi-buildings bi-bus-front bi-calendar2-week bi-chat-dots
bi-chat-heart bi-check bi-check-circle-fill bi-check2 bi-chevron-down bi-chevron-right bi-clipboard-data bi-code-slash bi-collection
bi-copy bi-display bi-emoji-smile bi-envelope bi-envelope-at bi-envelope-paper bi-film bi-funnel bi-geo-alt bi-globe-americas
bi-graph-up-arrow bi-grid-1x2 bi-hash bi-instagram bi-journal-album bi-linkedin bi-list bi-list-check bi-list-stars bi-lock-fill
bi-megaphone bi-music-note-beamed bi-music-player bi-newspaper bi-patch-check bi-pause-fill bi-pencil-square bi-people
bi-person-arms-up bi-person-video2 bi-phone bi-pin-map bi-pinterest bi-play-fill bi-plus-lg bi-question-circle bi-search bi-shuffle
bi-signpost-split bi-star-fill bi-stars bi-taxi-front bi-telephone bi-train-front bi-train-lightrail-front bi-truck bi-tv
bi-twitter-x bi-universal-access bi-view-list bi-water bi-whatsapp bi-x bi-x-lg bi-youtube`

`AssetPipelineTest` fails if a fast page uses any other icon. Pick another icon, or use an inline SVG (as the trust strip does).

**Images** (every image in a row):
- WebP, with `width` + `height` matching the real aspect ratio, `loading="lazy"`, `decoding="async"`.
- `-w480 / -w720 / -w960` siblings + `srcset` + `sizes` (`-w1440` for wide hero-like cards).
- Never link a full-size original in a card.
- Hero: `public/assets/img/service-new/<slug>.jpg` + `<slug>-w960.webp` **under 90 KB** (quality 0.4-0.55; it is the phone LCP image).
- Section images: under 150 KB per file; aim for 0.05-0.12 bytes per pixel (over 0.15 triggers PageSpeed "Improve image delivery").
- Put files under `public/assets/img/<page-or-group>/` (in git), **never** in git-ignored uploads.
- Images are cached for a year: use **new file names** for new images. The template adds `?v=<filemtime>` to local WebP in rows,
  so re-compressing in place is fine.
- Make them with `powershell -ExecutionPolicy Bypass -File tools/png-to-webp.ps1` (reads PNG/JPG/WebP, `-Width`, `-Quality`).
  Replace a file only when the new one is clearly smaller (15%+).
- Icons shown at 56 px: ship a 56 px file + 2x `srcset`.

---

## 8. Config switches and tests for each rebuilt page

`config/v2.php`:
| list | key | add when |
|---|---|---|
| `fast_pages` | page slug | always, after the icon check (section 7) |
| `clean_groups` | MAIN service slug | the first page of a new group is rebuilt (owner rule 1) |
| `quiet_marquee` | page slug | the client marquee is the row right after the hero |

Tests (PHPUnit, `D:\xampp\php\php.exe vendor/bin/phpunit` or `D:\xampp\php\php.exe artisan test`):
- `tests/Feature/Seo/RewrittenPagesPerfTest.php`: add `'slug' => '/path'` to `PAGES`. The test fails if a `fast_pages` slug is
  missing. It checks the hero `-w960` size, lazy WebP images with dimensions, and image budgets.
- `tests/Feature/Seo/AssetPipelineTest.php`: icons on fast pages are in the subset (automatic). Add a page-specific test when you
  add page-specific CSS/JS.
- `StructuredDataTest`: no duplicate FAQPage/Service/BreadcrumbList.
- Run the full suite before handing over.

---

## 9. Performance rules (when you touch CSS/JS)

- No Vite, no Node build on this PC. After editing any source in `public/assets/{css,js}`, run
  `powershell -ExecutionPolicy Bypass -File tools/build-assets.ps1` (esbuild → `*.min.*` + `public/assets/min-manifest.json`).
  Commit sources, `.min` files and the manifest together.
- New block styles go in `service-v2.css` under a commented header `/* == <Page> (database sections, .sv2-xx-*) == */`.
  Scope legacy overrides as `.sv2 .sv2-legacy …` (the rows render inside `.sv2-legacy`), and use the `!important` pattern of
  neighbouring rules only where legacy CSS fights back.
- Animate only `transform`/`opacity`. No endless animations (one-shot or hover only). No large `filter: blur()`/`backdrop-filter`.
  Honour `prefers-reduced-motion`.
- JS: no layout reads at start-up (`getBoundingClientRect`, `offsetHeight`, `scrollY`, `innerHeight`, `getComputedStyle`). Use
  IntersectionObserver / ResizeObserver entries; read all, then write. No `toLocaleString`/`Intl` in hot paths.
- Never hide above-the-fold content behind a class that deferred JS adds.
- Lazy work that sets final colours must still finish without scrolling (Lighthouse never scrolls).
- Full rules: `.claude/rules/performance.md` and `.claude/rules/performance-playbook.md`.

---

## 10. Rebuild recipe (one page)

0. **New page: ask the owner about the slug first** (URL segment and `services.slug`), even if the brief gives a URL.
1. **Read the current page**: `GET /api/v1/services/{id}/sections` (or tinker) and the live URL. Note the H1, the meta, the
   existing FAQs and the blogs row. Keep useful SEO text.
2. **Plan the rows** with the skeleton (section 3) and pick blocks from section 5. Respect the owner rules (section 2): one table,
   hero quote line, the modal once.
3. **Images**: create WebP + width variants (section 7) under `public/assets/img/<page>/`, and the hero `<slug>.jpg` + `-w960.webp`.
4. **Write rows locally by `section_key`**:
   - create new rows or update existing ones; set `sort_order`
   - hide replaced rows (`is_active=0`, incl. old FAQ rows/snippets)
   - add the `after_main` Service schema row
   - write path: local `http://localhost/datamysite/api/v1` (bearer token = `BLOG_API_TOKEN` in `.env`, `config('services.blog_api.token')`; never commit or print it),
     or `D:\xampp\php\php.exe artisan tinker` with `App\Models\ServiceSection`
5. **Config + tests**: `fast_pages`, `clean_groups` (new group), `quiet_marquee`, `RewrittenPagesPerfTest::PAGES`. Run PHPUnit.
6. **Check the page** at 1440 px and 390 px on `http://localhost/datamysite/<path>`:
   - every block styled
   - no console errors
   - quote modal opens and submits
   - FAQ accordion works
   - one FAQPage in the source
7. **Commit** code/config/tests/images (`git log` first: the editor may auto-commit).
8. **Staging** (`https://staging.datamysite.com`, own database):
   - deploy the files first
   - apply the same rows by `section_key` through `https://staging.datamysite.com/api/v1` (create or update by key, hide by key)
   - open `/clear-cache`
   - check the page
9. **Update `.claude/production-rollout.md` in the same task**: the "Pages" table row + a section for the page (row table with
   area / sort / key / type / "On production" action, meta, images, open items). Also update `.claude/service-pages-db.md` §6.
10. **Measure** on staging: `php artisan seo:pagespeed --base=staging --strategy=both --path=/x --fresh`, 3+ runs about 70 s apart
    (in Git Bash prefix `MSYS_NO_PATHCONV=1`). Judge Speed Index by the filmstrip, not by one run.
11. **Production** only when the owner asks: same rows by `section_key` (the DMS connector or the production API), then purge the cache.

---

## 11. Environment notes

- Windows PC with XAMPP on `D:`. PHP is `D:\xampp\php\php.exe` (not on PATH); there is no Node.
- Local site: `http://localhost/datamysite` (served by Apache from a sub-folder; `APP_URL=http://localhost/datamysite`).
  Do not use `php artisan serve`.
- Branch `staging` = what goes to staging; `main` = production code.
- Content flows local → staging → production; each environment has its own database.
- Never kill all `chrome.exe` (it is the user's browser); only stop the headless Chrome you started.

## 12. Where to read more
- `.claude/service-pages-db.md`: render pipeline details, environments, per-page state.
- `.claude/production-rollout.md`: every rebuilt page with its rows, releases and open items (update it for every page).
- `.claude/rollout-schemas.md`: the JSON-LD of every rebuilt page.
- `.claude/rules/performance.md`, `.claude/rules/performance-playbook.md`: speed targets and lessons.
- `.claude/project-map.md`: where routes, controllers, views, assets and tools live.
- `public/assets/css/service-v2.css`: every block's CSS, grouped by commented headers (Outdoor, Celebrity, Rebuilt/clean, PR,
  Trust strip, Quiet marquee, Transit round 3, airport additions at the end).
