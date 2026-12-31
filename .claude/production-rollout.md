# Production rollout: database-driven service pages

**Purpose:** everything needed to push the rebuilt service pages to production (datamysite.com). Page content lives in each environment's database, **not in Git**, so deploying the code alone does not publish these pages.

**Keep this file updated (standing rule):** whenever a database-driven service page is rebuilt or its rows, meta, snippets, files or SQL change, add or update its section here in the same task. When a page goes live, set its status to "Live" with the date. **After every staging database change** (rows, meta, snippets, names, SQL), update the page's section and its status in the "Pages" table before reporting the task as done.

How rows are rendered and the API: [`service-pages-db.md`](service-pages-db.md). Change history: [`project-map.md`](project-map.md).

> **Hold lifted (owner, 2026-12-30, "follow brief"):** the Blogs-section cards of the Gulf News and Khaleej Times pages follow the PR edit pack (section 50) on every environment.

## Site-wide brand rename: "DataMySite" / "DMS" -> "DataMySite Marketing" (2026-12-04, owner's request)

| Part | Local | Staging | Production |
|---|---|---|---|
| Code (live views, config, emails, chat widget, llms files, tests) | Done (commits `c5422e0`, `e3af86a`, `d52d7a8`) | **Live** (checked 2026-12-04) | **Live (2026-12-04)** |
| `service_sections` (content, title) and `meta_tags` | Done (API) | **Done (API, 2026-12-04)**, cache cleared | **Done (API, 2026-12-04)**, cache purged |
| `blogs`, `services.description`, `blog_tags_data`, `authors`, `snippet_code` | Done (`DB::table`, no IndexNow ping) | **SQL still to run** | **SQL still to run** (`brand-rename-production.sql.gz`) |

- Staging SQL: `storage/app/private/brand-rename/brand-rename-staging.sql.gz` (git-ignored; 1332 guarded `UPDATE`s: each applies only while the column still holds the text that was read). Back up the five tables, import in phpMyAdmin, then open `/clear-cache`. Blog statements were built from staging; the other four tables have no API, so theirs were built from the local text and skip rows that differ: check the affected-row counts.
- Same folder: the rename scripts (`brand.php`, `db.php`; run from the folder they were written in, adjust paths before reuse) and the original text of every changed row (`backup-local-original.json.gz`, `backup-staging-original.json.gz`). Section changes also have API revisions.
- Never changed: domain, emails, URLs, slugs, social handles, `section_key`, client testimonials/review quotes, footer watermark, "DMS" 3D book covers, logo and case-study cover artwork, unused legacy views.
- 61 meta titles are now over 60 characters.
- Production SQL: `storage/app/private/brand-rename/brand-rename-production.sql.gz` (1332 guarded `UPDATE`s; blogs built from production, the other four tables from the local originals: check the affected-row counts). Back up `blogs`, `services`, `blog_tags_data`, `authors`, `snippet_code`, import in phpMyAdmin, then open `/clear-cache`. Original text of the changed rows: `backup-production-original.json.gz` in the same folder.
- Kept on purpose, so still visible on live pages: client review quotes and the footer watermark say "DataMySite". Blog bylines change when the SQL (`authors`) is run.

## Pages

| # | Page | Service id / slug | Local | Staging | Production |
|---|---|---|---|---|---|
| 1 | [`/outdoor-advertising`](https://datamysite.com/outdoor-advertising) | 1 / `outdoor-advertising` | Done | Done; 2026-11-30 prices done | **Live (2026-12-01)**; see "Release 1" for what is still pending |
| 2 | [`/outdoor-advertising/billboards-advertising`](https://datamysite.com/outdoor-advertising/billboards-advertising) | 16 / `billboards-advertising` | **2026-12-29 SEO edit pack + new layouts** | Done 2026-12-29 | **Live 2026-12-29**; open items in section 2 |
| 2b | `/outdoor-advertising/billboards-advertising/abu-dhabi` (new) | new row / `abu-dhabi` under 16 | **2026-12-29 new page** | Done 2026-12-29 | **Live 2026-12-29**; section "2b" |
| 3 | [`/outdoor-advertising/billboards-advertising/building-wraps`](https://datamysite.com/outdoor-advertising/billboards-advertising/building-wraps) | 48 / `building-wraps` | Done | Done; 2026-11-30 counter done | **Live (2026-12-01)**; see "Release 1" for what is still pending |
| 4 | [`/outdoor-advertising/billboards-advertising/hoarding`](https://datamysite.com/outdoor-advertising/billboards-advertising/hoarding) | 49 / `hoarding` | Done | Done | **Live (2026-12-01)**; see "Release 1" for what is still pending |
| 5 | [`/outdoor-advertising/billboards-advertising/wallscapes`](https://datamysite.com/outdoor-advertising/billboards-advertising/wallscapes) | 50 / `wallscapes` | Done | Done | **Live (2026-12-01)**; see "Release 1" for what is still pending |
| 6 | [`/outdoor-advertising/bridge-banners`](https://datamysite.com/outdoor-advertising/bridge-banners) | 126 / `bridge-banners` | Done | Done | **Live (2026-12-01)**; see "Release 1" for what is still pending |
| 7 | [`/outdoor-advertising/flyers-distribution`](https://datamysite.com/outdoor-advertising/flyers-distribution) | 17 / `flyers-distribution` | Done; 2026-12-23 brief + rework (section 47) | Done (blog image files + post 759 alt text still missing); 2026-11-30 blog excerpt done; 2026-12-23 rework done (DMCC post missing there) | **Live (2026-12-01)**; 2026-12-23 rework **live 2026-12-23**, see section 47 |
| 8 | [`/outdoor-advertising/human-billboards`](https://datamysite.com/outdoor-advertising/human-billboards) | 18 / `human-billboards` | **2026-12-29 SEO edit pack** | Done 2026-12-29 | **Live 2026-12-29**; pack in section 8 |
| 9 | [`/outdoor-advertising/lamp-post`](https://datamysite.com/outdoor-advertising/lamp-post) | 52 / `lamp-post` | **2026-12-31 SEO edit pack (section 55)** | Done 2026-12-31 | **Live 2026-12-31** |
| 10 | [`/outdoor-advertising/unipoles`](https://datamysite.com/outdoor-advertising/unipoles) | 51 / `unipoles` | Done | Done; 2026-11-30 prices done | **Live (2026-12-01)**; see "Release 1" for what is still pending |
| 11 | [`/celebrity-marketing`](https://datamysite.com/celebrity-marketing) | 4 / `celebrity-marketing` | Done | Done (2026-11-30; UX changes 2026-12-01) | **Live (2026-12-01)**; see "Release 2" |
| 12 | [`/celebrity-marketing/bollywood-celebrities`](https://datamysite.com/celebrity-marketing/bollywood-celebrities) | 24 / `bollywood-celebrities` | Done | Done (2026-12-01, incl. later row edits; blog WebP files still missing) | **Live (2026-12-01)**; see "Release 2" |
| 13 | [`/celebrity-marketing/sport-personalities`](https://datamysite.com/celebrity-marketing/sport-personalities) | 23 / `sport-personalities` | Done | Done (2026-12-01) | **Live (2026-12-01)**; see "Release 2" |
| 14 | [`/public-relations-pr-coverage`](https://datamysite.com/public-relations-pr-coverage) | 3 / `public-relations-pr-coverage` | **2026-12-30 PR edit pack (section 50)**; Done (2026-12-04; 4 UX changes after the release) | Done (2026-12-04, incl. the UX changes; shared Reviews/final CTA rows refreshed 2026-12-08) | 2026-12-30 edit pack pending go-ahead (staging synced 2026-12-30); **Live (2026-12-08; shared Reviews/final CTA rows refreshed)**; see "Release 3", "Release 4" and "Release 7" |
| 15 | [`/transit-media`](https://datamysite.com/transit-media) | 7 / `transit-media` | Done (2026-12-07; rows + code; latest UX edits retained locally) | Done (2026-12-08): latest owner UX rows and shared Reviews/final CTA synced; cache purged | **Live 2026-12-08** (latest rows + code; one FAQPage with all 15 questions); open: add remaining area photos, see "Release 5" and "Release 7" |
| 16 | [`/transit-media/airline-advertising`](https://datamysite.com/transit-media/airline-advertising) | 30 / `airline-advertising` | Done (2026-12-07; rows + meta + code; tests pass) | Done (2026-12-07): rows synced from local by `section_key` (`sync-staging.php`), cache cleared, page checked | **Live 2026-12-07** (rows identical to staging); see "Release 6" |
| 17 | [`/transit-media/airport-advertising`](https://datamysite.com/transit-media/airport-advertising) | 67 / `airport-advertising` | **2026-12-31 SEO edit pack (section 56)** | Done 2026-12-31 (section 56) | **Live 2026-12-31** (section 56) |
| 18 | [`/transit-media/airport-advertising/dubai-airport`](https://datamysite.com/transit-media/airport-advertising/dubai-airport) | 69 / `dubai-airport` | Redirects to the main airport page (section 56) | Done 2026-12-31 (section 56) | **Live 2026-12-31** (section 56) |
| 19 | [`/transit-media/airport-advertising/sharjah-airport`](https://datamysite.com/transit-media/airport-advertising/sharjah-airport) | 70 / `sharjah-airport` | **2026-12-31 SEO edit pack (section 56)** | Done 2026-12-31 (section 56) | **Live 2026-12-31** (section 56) |
| 20 | [`/transit-media/airport-advertising/indian-airport`](https://datamysite.com/transit-media/airport-advertising/indian-airport) | 71 / `indian-airport` | **2026-12-31 SEO edit pack (section 56)** | Done 2026-12-31 (section 56) | **Live 2026-12-31** (section 56) |
| 21 | [`/seo-services`](https://datamysite.com/seo-services) | 38 / `seo-services` | Done (2026-12-08; SEO team's brief: meta, headings, content fixes, schema; V2 rows + code) | Done (2026-12-08): rows + meta synced by `section_key`, cache purged, page checked | **Live 2026-12-08** (code merged from staging; rows + meta synced); see "21. SEO Services" and "Release 7" |
| 22 | [`/public-relations-pr-coverage/khaleej-time`](https://datamysite.com/public-relations-pr-coverage/khaleej-time) | 21 / `khaleej-time` | **2026-12-30 PR edit pack (section 50)**; **Rebuilt from the page brief 2026-12-16** | Done 2026-12-16 (rows, meta, blog link; page checked) | 2026-12-30 edit pack pending go-ahead (staging synced 2026-12-30); **Live 2026-12-16** (rebuild); see "22. Khaleej Times" |
| 23 | [`/digital-advertising/dooh-advertising`](https://datamysite.com/digital-advertising/dooh-advertising) | 13 / `dooh-advertising` | **Content brief update 2026-12-28, live on staging and production (section 39b).** Earlier: done (2026-12-09; separate network section and responsive See More UX) | Code `7615741` + toggle-placement fix `d96f9a0` pushed; three UX rows synced by `section_key`; cache cleared; page and versioned stylesheet verified | Code `7c26dce`; content rows/meta synced; legacy `clients` hidden; `service-schema` temporarily inactive to avoid duplicate from the legacy snippet. Current Service schema remains legacy; update snippet in admin, reactivate `service-schema`, purge cache |
| 24 | [`/experiential-marketing/mall-activations-dubai`](https://datamysite.com/experiential-marketing/mall-activations-dubai) | 96 / `mall-activations-dubai` | Done (2026-12-10; metadata, headings, copy, cost table, eight FAQs, schema and blog cards; 3-card/See More/3-card process disclosure) | Full rows/meta/redirect sync completed 2026-12-10; cache cleared; HTTP 200, both 301 redirects and desktop/mobile closed/open states verified. Closed state shows 3 cards plus the button; open state reveals 3 more below and places See Less after all 6 | 2026-12-17: small changes + internal links applied (section 44), production DB done 2026-12-17, code (blog card) pending. **Live (2026-12-10):** main `9e017c6` deployed; 13 existing rows updated and three active rows created by `section_key`, `clients` deactivated, staging metadata copied and cache purged. Live page has one Service schema and one FAQPage with eight questions; both legacy paths return 301. |
| 25 | [`/digital-advertising/ott-advertising`](https://datamysite.com/digital-advertising/ott-advertising) | 12 / `ott-advertising` | Done (2026-12-10; exact metadata/H1/headings/copy, platform cards, cost section, eight FAQs and schema; UX follow-up adds a four-card initial service grid with native See More/See Less, four impact cards and compact cost spacing; follow-up `4625024` gives the cost section standard width and full-width copy). Local order now follows the Billboards reference: Brands after hero, OTT sections before Case Studies, then Reviews, FAQ, final CTA and Guides; content/meta unchanged. | Staging code `0c8a136` + `4625024` pushed; three UX rows updated by `section_key`, cache cleared, desktop/mobile layouts and disclosure states verified. Cost container and copy widths now match the rest of the page. Staging retains the prior OTT row order; no staging write was requested for this local layout pass. | **Content/meta live (2026-12-10; main `96b61a0`):** seven existing content rows synced, including the requested Blogs heading/order and exact hero encoding; platform and cost rows created; meta synced; Service row created inactive to prevent duplicate JSON-LD. Production cache purged. Live title/H1, sections, eight-question FAQPage, breadcrumbs and CSS verified. **Open:** the production-only Service snippet still says “OTT Advertising” / “Over-The-Top (OTT) Streaming Media Advertising”, provider “DataMySite”, and has no AED 15,000 offer. Update/remove that snippet in the authenticated admin panel, activate `service-schema`, purge and verify the requested Service JSON-LD. **2026-12-14 (brief re-checked):** content, meta and FAQ already match live; the Service snippet is still the only schema gap, and the H2 "Brands We Work With" code (`544b6de`) is on staging only, not on `main`. After the snippet is removed in admin, activate section 1845 and purge. **2026-12-14 LOCAL ONLY (DOOH layout; not on staging or production):** by `section_key` update `hero` (`sv2-hero-title-first`, kicker, quote line), `make-every-view-count-with-us` (`sv2-dooh-why` block), `ott-advertising-platforms` (card grid `sv2-wrap-grid--5`); activate `brands-we-work-with` at sort 21 and hide `clients`. No CSS change; copy unchanged apart from the hero quote line. **Redesign 2026-12-14 (LOCAL ONLY, supersedes the card grid above):** deploy `service-v2.css`/`.min.css`/manifest first, then update by `section_key`: `ott-advertising-platforms` (`sv2-ott-lineup`), `beyond-basic-advertising-what-we-do-to-grow-your-brand` (`sv2-ott-scope`, See More removed), `the-impact-of-ott-advertisement` (`sv2-ott-results`), `ott-advertising-costs-uae` (`sv2-ott-rate`), `why-choose-datamysite-for-ott-advertising` (class `sv2-ott-why`). The old `.sv2-ott-includes*`/`-impact*`/`-cost` CSS can be deleted once staging and live rows are updated. **Staging DB 2026-12-14:** all OTT layout rows and sort order above synced from local by `section_key` (the "LOCAL ONLY" notes now apply to production only); staging needs the redesign CSS push before the four new sections are styled. **Production DB 2026-12-14: DONE.** CSS deployed; OTT layout rows and sort order synced from local by section_key (brands-we-work-with created as id 1857, clients hidden); this replaces the earlier "production only / LOCAL ONLY" notes. Page purged and checked live. Still pending: remove the old OTT snippet in admin, then activate service-schema section 1845 and purge. |
| 26 | [`/influencer-marketing`](https://datamysite.com/influencer-marketing) | 5 / `influencer-marketing` | Done (2026-12-10; title, headings, copy, links, six FAQs, schema, three pinned guide cards, rolled-out section order, `fast_pages` + `clean_groups` + `quiet_marquee`) | Rows and meta synced 2026-12-10 and match local. **Open:** the 2027 rate guide post is missing (404), so two guide cards show | **Live (2026-12-10):** main `f96a64f`; 13 rows and the meta title synced, cache purged, title, H1, headings, one table and three guide cards checked. **Open:** snippet "Rating Schema - Influencer Marketing" still adds a second Service block; clear it in the admin panel |
| 27 | [`/lead-generation/cost-per-lead`](https://datamysite.com/lead-generation/cost-per-lead) | 35 / `cost-per-lead` | Done (2026-12-10; title, headings, copy, industry table, channel cards, links, six FAQs, schema, three pinned guide cards, hub blocks) | **Done (2026-12-10):** code `6483df0` deployed; 11 rows updated and the `schema` row created by `section_key`, meta synced, cache cleared; all rows match local; title, H1, breadcrumb, one table, one Service / FAQPage / BreadcrumbList and three guide cards checked | **Live (2026-12-10):** main `f96a64f`; production rows matched the old staging rows before the write; 11 rows updated and the `schema` row created by `section_key`, meta synced, cache purged. Title, H1, breadcrumb, one table, four-column grids, one Service / FAQPage / BreadcrumbList and three guide cards checked |
| 28 | [`/digital-advertising/elevator-advertising`](https://datamysite.com/digital-advertising/elevator-advertising) | 15 / `elevator-advertising` | **Done (2026-12-11):** exact metadata/H1/headings/copy, hero quote line, clients immediately after hero, redesigned four-service and six-spec card grids with the service image separate, continuous page background with tighter section spacing, restored dark review panel, seven-FAQ row, internal links, image alt text, pinned elevator guides, V2/quiet marquee config and combined Service/OfferCatalog/FAQPage/BreadcrumbList schema; legacy snippet cleared and case-study card titles converted to plain text; focused PHPUnit test passes | **Synced (2026-12-11):** code pushed by user; 11 existing rows updated and schema row created (14 total), meta synced, cache cleared; all section rows/meta match local and staging page returned HTTP 200. **Open:** staging `services.name` is still “Elevator Advertising”; changing it requires SQL, and no staging SQL access is configured here. | **Live** (seen 2026-12-14: new content). **Open:** the old admin snippet still publishes "Elevator Advertising" and a 4-question FAQPage (page shows 7); see "SEO QA fixes (2026-12-14)" | **2026-12-16: final content live on staging and production (section 41). Open: the production admin snippet still publishes the old schema.**
| 29 | [`/digital-advertising`](https://datamysite.com/digital-advertising) | 2 / `digital-advertising` | **Done (2026-12-11):** owner brief applied (meta, headings, copy, six format cards, price table, process, 9 FAQs, schema). Committed in `4360a18`. | **Done (2026-12-11):** code `4360a18`; rows, meta and blog text copied by `section_key` / slug; cache cleared; page checked | **Done (2026-12-11):** code `ca2b14f`; rows, meta and blog text copied; cache purged; page checked. Brands row under the hero + link hover fix done too (`1acdaf7`) |
| 30 | [`/seo-services/seo-audit`](https://datamysite.com/seo-services/seo-audit) | 119 / `seo-audit` | **Done (2026-12-14):** SEO team brief of 9 December + hub design; tests in `SeoAuditPageTest` | **Done** (2026-12-14, verified) | **Done** (2026-12-14, verified) |
| 31 | [`/whatsapp-marketing`](https://datamysite.com/whatsapp-marketing) | new service / `whatsapp-marketing` | **Done (2026-12-14):** content brief, new page; tests in `WhatsappMarketingPageTest` | **Done (2026-12-14):** SQL run by the owner; rows and meta copied from local, cache cleared, page checked | **Live (2026-12-14):** rows and meta, cache purged, page checked; figures from the brief still unconfirmed (section 31) |
| 32 | [`/creative-and-cgi-advertising`](https://datamysite.com/creative-and-cgi-advertising) | 10 / `creative-and-cgi-advertising` | **Done (2026-12-14):** CGI brief (meta, headings, copy, 8 FAQs, links, schema), V2 rows; `CgiAdvertisingPageTest` | **Done (2026-12-14):** code `bb4a8fa`; rows and meta synced by `section_key`, cache purged, page checked | **Live (2026-12-14):** rows and meta, cache purged, page checked; starting prices and project count not formally confirmed (section 32) |
| 33 | [`/whatsapp-marketing/whatsapp-business-api`](https://datamysite.com/whatsapp-marketing/whatsapp-business-api) | new sub-service / `whatsapp-business-api` | **Done (2026-12-14):** content brief, new page; `WhatsappBusinessApiPageTest` | **Done (2026-12-14):** SQL run by the owner; rows and meta copied from local, cache cleared, page checked | **Live (2026-12-14):** rows and meta, cache purged, page checked; figures from the brief still unconfirmed (section 33) |
| 34 | [`/whatsapp-marketing/whatsapp-chatbot`](https://datamysite.com/whatsapp-marketing/whatsapp-chatbot) | new sub-service / `whatsapp-chatbot` | **Done (2026-12-14):** content brief, new page; `WhatsappChatbotPageTest` | **Done (2026-12-14):** SQL run by the owner; rows and meta copied from local, cache cleared, page checked | **Live (2026-12-14):** rows and meta, cache purged, page checked; figures from the brief still unconfirmed (section 34) |
| 35 | [`/seo-services/local-seo`](https://datamysite.com/seo-services/local-seo) | 39 / `local-seo` | **Done (2026-12-15):** SEO team brief (meta, headings, copy, 10 FAQs, schema, links); tests in `LocalSeoPageTest` | **Synced 2026-12-15** | **Live 2026-12-15** (rows + meta synced, cache purged; redirect steps open, see section 35) |
| 36 | [`/outdoor-advertising/abu-dhabi`](https://datamysite.com/outdoor-advertising/abu-dhabi) | new child of the hub / `outdoor-abu-dhabi` (local id 130) | **Done (2026-12-15):** SEO team brief, 17 rows (`ad-*`), meta, Service schema; `OutdoorAbuDhabiPageTest` | Not yet | Not yet  2026-12-31: lamp post section live on staging and production (section 55). |
| 37 | [`/outdoor-advertising/sharjah`](https://datamysite.com/outdoor-advertising/sharjah) | new child of the hub / `outdoor-sharjah` (local id 131) | **Done (2026-12-16):** SEO team brief, 19 rows, meta, Service schema; `OutdoorSharjahPageTest` | Live 2026-12-16 | Live 2026-12-16  2026-12-31: lamp post section live on staging and production (section 55). |
| 38 | [`/outdoor-advertising/ajman`](https://datamysite.com/outdoor-advertising/ajman) | new child of the hub / `outdoor-ajman` (local id 132) | **Done locally (2026-12-16):** SEO team brief, rows `aj-*`, meta, Service schema; `OutdoorAjmanPageTest` | Done (2026-12-16) | **Live 2026-12-16**  2026-12-31: lamp post section live on staging and production (section 55). |
| 40 | [`/public-relations-pr-coverage/gulf-news`](https://datamysite.com/public-relations-pr-coverage/gulf-news) | 19 / `gulf-news` | **2026-12-30 PR edit pack (section 50)**; **Done (2026-12-16):** page brief, `gn-*` rows, meta, 2 blog retitles + 1 anchor; `GulfNewsPageTest` | Done (2026-12-16): rows, meta and blog edits synced, cache cleared, page checked | 2026-12-30 edit pack pending go-ahead (staging synced 2026-12-30); **Live 2026-12-16** (rows, proof cards, meta, 3 blog edits; cache purged, page checked) |
| 42 | [`/public-relations-pr-coverage/forbes`](https://datamysite.com/public-relations-pr-coverage/forbes) | 20 / `forbes` | **2026-12-30 PR edit pack (section 50)**; **Done (2026-12-16):** page brief, `forbes-*` rows, meta, 2 Karma Group proof cards; `ForbesPrPageTest` | Live (2026-12-16) | 2026-12-30 edit pack pending go-ahead (staging synced 2026-12-30); Live (2026-12-16) |
| 43 | [`/public-relations-pr-coverage/arabian-news`](https://datamysite.com/public-relations-pr-coverage/arabian-news) | 22 / `arabian-news` | **2026-12-30 PR edit pack (section 50)**; **Rebuilt from the content brief 2026-12-16**; `an-*` rows, meta, `ArabianNewsPageTest` | Done 2026-12-16 (rows, meta; page checked) | 2026-12-30 edit pack pending go-ahead (staging synced 2026-12-30); **Live 2026-12-16** (rows, meta; cache purged; page checked) |
| 50a | `/public-relations-pr-coverage/press-release-distribution` (new) | new row / `press-release-distribution` under 3 | **2026-12-30 new page** | Code pushed; **needs the SQL** then rows/meta | Not yet (go-ahead needed); section 50 |
| 50b | `/public-relations-pr-coverage/digital-pr` (new) | new row / `digital-pr` under 3 | **2026-12-30 new page** | Code pushed; **needs the SQL** then rows/meta | Not yet (go-ahead needed); section 50 |
| 50c | `/public-relations-pr-coverage/abu-dhabi` (new) | new row / `abu-dhabi` under 3 | **2026-12-30 new page** | Code pushed; **needs the SQL** then rows/meta | Not yet (go-ahead needed); section 50 |
| 50d | `/public-relations-pr-coverage/real-estate-pr` (new) | new row / `real-estate-pr` under 3 | **2026-12-30 new page** | Code pushed; **needs the SQL** then rows/meta | Not yet (go-ahead needed); section 50 |
| 50e | `/public-relations-pr-coverage/healthcare-pr` (new) | new row / `healthcare-pr` under 3 | **2026-12-30 new page** | Code pushed; **needs the SQL** then rows/meta | Not yet (go-ahead needed); section 50 |
| 50f | `/public-relations-pr-coverage/finance-fintech-pr` (new) | new row / `finance-fintech-pr` under 3 | **2026-12-30 new page** | Code pushed; **needs the SQL** then rows/meta | Not yet (go-ahead needed); section 50 |
| 50g | `/public-relations-pr-coverage/hospitality-pr` (new) | new row / `hospitality-pr` under 3 | **2026-12-30 new page** | Code pushed; **needs the SQL** then rows/meta | Not yet (go-ahead needed); section 50 |
| 51 | Elevator pack: `/digital-advertising/elevator-advertising`, `.../residential-lift`, `.../commercial-lift`, 3 blogs, 14 redirects | 15, 88, 89 + blogs | **2026-12-30** | **Done 2026-12-30** (section 51) | **Live 2026-12-30**; main page needs the old snippet removed (section 51) |
| 52 | Outdoor pack: `/outdoor-advertising`, `.../sharjah`, `.../ajman`, `.../abu-dhabi`, 17 blogs, 43 redirects; digital unipole price on 2 more pages | 1, 130, 131, 132, 2, 51 + blogs | **2026-12-30** | **Done 2026-12-30** (section 52) | **Live 2026-12-30** |
| 53 | Taxi pack: `/transit-media/taxi-advertising` + `red-taxi`, `red-airport-taxi`, `abu-dhabi-taxi`, `blue-taxi`, `pink-taxi`; 3 blogs, 13 redirects; taxi prices on the `/transit-media` hub | 31, 66, 65, 62, 64, 63, 7 + blogs | **2026-12-31** | **Done 2026-12-31** (section 53) | **Live 2026-12-31**; main page needs the old snippet removed (section 53) |
| 54 | Boat pack: `/transit-media/boat-advertising`, 2 blog retitles, 5 redirects | 77 + blogs | **2026-12-31** | **Done 2026-12-31** (section 54); H1 needs SQL | **Live 2026-12-31** |
| 55 | Airport pack: `/transit-media/airport-advertising/private-airport`, cost guide, JETOUR case study, 8 redirects | 68 + blogs | **2026-12-31** (section 56) | **Done 2026-12-31** (section 56) | **Live 2026-12-31** (section 56) |
| 45 | [`/outdoor-advertising/flyers-distribution/abu-dhabi`](https://datamysite.com/outdoor-advertising/flyers-distribution/abu-dhabi) | new (local id 133) / `abu-dhabi` under `flyers-distribution` | **Built locally 2026-12-22 (UX pass done):** SEO brief, 12 rows (5 own `fad-*` layouts, CSS `.sv2-fad-*` in `service-v2.css` + rebuilt `.min`), meta, route + controller, `FlyersAbuDhabiPageTest`; needs `database/sql/flyers_abu_dhabi_service.sql` | **Live 2026-12-23** (12 rows + meta, cache cleared, checked) | **Live 2026-12-23** (12 rows + meta, cache purged, checked); Sharjah page + other-page links pending. **2026-12-28 live-check edits live on local, staging and production** |
| 46 | [`/outdoor-advertising/flyers-distribution/sharjah`](https://datamysite.com/outdoor-advertising/flyers-distribution/sharjah) | new (local id 134) / `sharjah` under `flyers-distribution` | **Built locally 2026-12-23:** SEO brief, 12 rows (own `fsh-*` layouts, areas reuse the Abu Dhabi coverflow; CSS `.sv2-fsh-*` at the end of `service-v2.css` + rebuilt `.min`), meta, route + controller, `FlyersSharjahPageTest`; needs `database/sql/flyers_sharjah_service.sql` | **Live 2026-12-23** (13 rows + meta pushed through the API after the owner added the services row, id 134; cache cleared, checked: 200, one H1, Service + FAQPage + Breadcrumb, no visible DMS, noindex) | **Live 2026-12-23** (13 rows + meta pushed through the API, service id 134, cache purged, checked: 200, one H1, Breadcrumb + FAQPage + Service) |
| 48 | [`/transit-media/metro-ads/dooh-in-metro`](https://datamysite.com/transit-media/metro-ads/dooh-in-metro) | 59 / `dooh-in-metro` | **Rebuilt 2026-12-29** from the SEO brief (section 48) | Done 2026-12-29 (service name still "DOOH in Metro") | Done 2026-12-29 |

| 36 | [`/creative-and-cgi-advertising/creative`](https://datamysite.com/creative-and-cgi-advertising/creative) | 36 / `creative` | **Done (2026-12-15):** Tech Team brief (meta, H1, headings, copy, 6 FAQs, links, schema), V2 rows; `CgiCreativePageTest` | **Done (2026-12-15):** rows and meta synced by `section_key`, cache cleared, page checked | **Live (2026-12-15):** rows and meta synced, cache purged, page checked |

**Influencer Marketing (owner brief prepared 2026-12-08):** on local, staging and production since 2026-12-10; push steps 1, 2 and 5 below are done, 3 (staging post) and 4 (production snippet) are open. Rows use the /outdoor-advertising blocks (price table, `sv2-explain` with the video, `sv2-agency` with `service-new/micro-influencer` photo, points list, four-step `sv2-process`, planner CTA; hero `sv2-hero-title-first`); wording unchanged. Order (by `sort_order`): hero, `clients` 30, rates/tiers 40, why-us 50, `case-studies` 60, campaign services + process 70, UAE rules 80, strategy call 90, reviews 100, FAQ 110, quote CTA 120, `blogs` 130. Table caption now says 2027 (not in the brief). Guide cards are pinned by slug in `ServiceController::influencerMarketing()`. `clean_groups` also removes the 3D pieces on the Nano / Micro / Macro pages.

To push (staging, then production):
1. Deploy the code first.
2. Sync rows by `section_key`: content of the hero, content, `blogs`, `faq` rows and `schema` (area `head`), all `sort_order` values; `scripts` row (`local-schema`) inactive. Copy the meta title.
3. The post `how-much-do-influencers-charge-in-dubai-2027-rate-guide` must exist and be published there, or only two guide cards show. It is live on production; on staging it returned 404 on 2026-12-10.
4. Production only, by hand in the admin panel: replace snippet "Rating Schema - Influencer Marketing" (local id 16) with a comment, otherwise there are two Service blocks. No API for snippets.
5. Clear the cache; check one Service, one FAQPage (6 questions) and one BreadcrumbList, all in the head.

**Cost Per Lead (owner brief prepared 2026-12-08):** live on local, staging and production since 2026-12-10. The `How We Run CPL Campaigns` and `What Changes Your Cost Per Lead` grids are four columns (`.sv2-wrap-grid` without `--2`) on all three. The push steps below are done. Order: hero, `clients` 30, `cost-per-lead-benchmarks` 40 (industry table, three channel cards), pay per lead 50, `case-studies` 60, factors / calculation / lead generation cost 70, why-us 80, reviews 100, FAQ 110, quote CTA 120, `blogs` 130. Guide cards are pinned by slug in `ServiceController::leadGenerationCPL()`; a card without a banner (`cost-per-lead-dubai`) shows the page photo. `clean_groups` has `lead-generation`, so the Lead Generation hub also loses its 3D pieces.

To push (staging, then production):
1. Deploy the code first.
2. Sync rows by `section_key`: content of the hero, content, `blogs` and `faq` rows, the new `schema` row (area `head`, create it), all `sort_order` values; `scripts` row inactive. Copy the meta title and description; empty the keywords.
3. The posts `cost-per-lead-dubai`, `how-much-does-lead-generation-really-cost-in-dubai-in-2026` and `cpl-vs-cpa-uae` must be published there, or fewer cards show.
4. Clear the cache; check one Service, one FAQPage (6 questions) and one BreadcrumbList (check for a production-only snippet that adds a second Service).

State read from the three environments' APIs on 2026-11-27: the active rows and the meta title/description of pages 1-7 are identical on local and staging; page 8 was applied to staging later that day from the same row files and checked there; production still has the old rows.

**2026-11-30: new `hero` row for pages 2-10, on local and staging (staging updated and checked the same day, so staging is the production source).** Production gets it with the page rows. Each now ends with the same quote line as the hub (`<span><strong>Get a Quote in 60 Minutes → · <a href="{{ v2_wa_url() }}" target="_blank" rel="noopener">WhatsApp {{ v2_biz('phone_display') }}</a></strong></span>`, last element of `.head-para-service`). Removed: `.sv2-hero-ctas` (page 2; page 6 had "Check Bridge Availability" + WhatsApp) and `.sv2-hero-chips` (page 2). Pages 3-5 and 7-10 only gained the line. The tests `BillboardsPageTest`, `BridgeBannersPageTest` and `AssetPipelineTest` expect the new hero rows.

**2026-11-30: owner's new start year and prices, on local and staging** (25 rows and 2 meta descriptions patched through the API on both, staging cache cleared; all 10 pages checked on both: 200, one FAQPage, new figures, no "2010", every cost table heading contains "approx"). Production gets them with the page rows and the meta (copy from staging).
- Year: "since 2010" is now "since 2021" on the hub, Billboards, Building Wraps and Hoarding (including the Hoarding stat box) and in the hub and Billboards meta descriptions.
- Hub table: lamp post route 10,000; secondary unipole 12,000; premium Sheikh Zayed Road 130,000; digital unipole 70,000; Marina construction hoarding "100 per sq. metre"; Marina building wrap 80,000; Burj Khalifa 250,000. Hub format cards, location text and FAQ changed to match (FAQ range now starts at AED 10,000).
- Billboards table: Marina construction hoarding "100 per sq. metre"; Marina bridge or street hoarding 80,000.
- Hoarding table and FAQ: Marina large format 60,000.
- Flyers table and FAQ: door to door AED 0.24; hand to hand price removed (the method stays on the page); starter package 10,000 flyers AED 2,400; minimum run 10,000. "At least 5,000 flyers per area" is unchanged.
- Unipoles table, hero, digital section and FAQ: secondary AED 20,000; premium AED 80,000; digital slot AED 17,000.
- Lamp Post table and FAQ: prime districts AED 4,800.
- Bridge Banners table and FAQ: one side AED 80,000; both sides AED 160,000; other roads, one side AED 40,000.
- **Owner to confirm:** "100 per sq. metre" has no period, and the Billboards column heading says "Average monthly cost". Prices that now differ between pages: secondary unipole (hub 12,000, Billboards 40,000, Unipoles 20,000); premium Sheikh Zayed Road unipole (hub 130,000, Billboards 500,000, Unipoles 80,000); digital unipole (hub 70,000, Unipoles 17,000 per slot); Marina bridge or street hoarding (hub 100,000, Billboards 80,000); Marina large hoarding (100 per sq. metre on hub and Billboards, 60,000 a month on Hoarding).

**2026-11-30 (later the same day): final unipole prices, Building Wraps counter, flyer guide excerpt. on local and staging; production pending.** Code `70547a9` is live on staging; the 10 rows and the blog excerpt were patched through the API there and the cache cleared. Checked on staging: all 10 outdoor pages, home, the flyer cost post, `/blogs` and `/client-case-studies` answer 200 with `noindex, nofollow` (header and meta tag), one FAQPage where the page has FAQs, the new prices (page and schema) and none of the old wording. Staging is the production source. Staging row ids differ: match by `section_key`.
- Final approx. avg. unipole prices: secondary road AED 12,000 a month, premium Sheikh Zayed Road AED 80,000, digital AED 70,000. There is no "main highway" price (those roads count as secondary).
- Hub: rows `outdoor-advertising-formats-in-dubai` (Unipoles card), `outdoor-advertising-dubai-prices-2026` (main-highways row deleted, premium 80,000, Marina bridge or street hoarding 80,000), `outdoor-advertising-dubai-faqs` (cost answer; the template builds FAQPage from it).
- Billboards: rows `billboard-sizes-and-prices-in-dubai` (secondary 12,000 and the whole phrase "Unipole, secondary roads" is now the link, main-highways row deleted, premium 80,000, digital 70,000), `billboard-advertising-dubai-faqs` (cost answer).
- Building Wraps: row `our-successful-projects`, years counter 16 -> 5.
- Unipoles: rows `hero`, `digital-unipoles`, `unipole-advertising-cost-in-dubai`, `unipole-faqs`.
- Blog `flyer-distribution-cost-in-dubai-2026-rates-and-response-guide` (local id 924): new `short_description` without the em dash, and the same text as its meta description: "Flyer and leaflet distribution costs in Dubai for 2026, with per piece AED rates, door to door vs hand to hand, municipality rules and real response benchmarks." Updating it through `/api/v1/blogs` also syncs the meta description, but the publish observer then submits the **live** URL to IndexNow, on staging too.
- Code (same release): home FAQ cost answer matches the hub; no em dash in the enquiry form line, popup line and footer newsletter line.

## Release 1: Outdoor Advertising (pages 1-10), live 2026-12-01

- **Code:** `main` fast-forwarded `9ea5b48` -> `1b1c4ea` (whole of `staging`, so the celebrity code and all shared code are live too) and redeployed in Hostinger. Rollback tag: `prod-before-outdoor`. Tests before the push: 269 passed, 1 skipped (the working tree then also held uncommitted celebrity CSS/test edits).
- **Database (done by the owner on production):** `enquiries` quote form columns, case study tables and case study links. Pages show case studies. No test enquiry was sent.
- **Content (through `https://datamysite.com/api/v1`, source staging):** rows and meta of all 10 pages, each read back identical to staging; old rows switched off, none deleted. Blog 924 `short_description` (+ meta description) and blog 759 `banner_alt`. Cache purged. Backup taken before: `d:\xampp\htdocs\datamysite-release-backup\2026-12-01\` (that PC only). No page had been edited live since the dates in the sections below.
- **Checked live:** 10 pages 200, indexable, correct canonical and title, one H1, quote popup opens, all 260 referenced files answer 200; no broken images or sideways scroll at 1440 and 390 px (three desktop checks passed on retry). Console on the pages: "Blocked script execution in 'about:blank' ... sandboxed", source not traced. Home, About Us, Case Studies, Blogs, SEO Services, flyer cost post and the 3 celebrity pages load and are indexable. `/about-us` is the About URL.
- **PageSpeed (3 runs each, medians):** mobile FCP 1.4 s, LCP 2.0-2.5 s, TBT 10-90 ms, CLS up to 0.019, SI 2.7-3.5 s; desktop LCP 0.4-0.8 s, TBT 0-180 ms, SI 1.2-1.5 s; accessibility, best practices and SEO 100. Over the limits (median): LCP 2.5 s mobile on hub and Billboards; mobile SI 3.5 s on Billboards and Hoarding; desktop SI over 1.2 s on all but Bridge Banners (1.2); desktop TBT is within limits except Building Wraps (180 ms). Single-run failures: Billboards mobile 87 / desktop 77, Building Wraps desktop 88. No page change made; filmstrips not checked.

**Schema check, 2026-12-01 (public pages, after the owner's hub update):** copy of every page's FAQPage, Service and BreadcrumbList from staging: [`rollout-schemas.md`](rollout-schemas.md) (still equal to staging).
- Staging, pages 1-13: FAQ schema matches the visible FAQ, except the hub cost answer.
- Live, pages 3-6 and 8-10: FAQ schema matches. Page 7 matches too but has two Service blocks (snippet item below). Page 2 publishes 4 old questions while the page shows 10 (snippet item below).
- Live, pages 3-5: the BreadcrumbList differs from staging; the parent crumb is still "Billboards Advertising" (`services.name` item below).
- Live, pages 11-13: old pages with 4 questions each, as expected before the next release. Do not add their new schema to live before then.
- The sitewide Organization block is missing on the hub (staging and live) and on live Flyers. Likely cause: a snippet with a nested `"@type":"Organization"` (provider) makes the template skip it (`v2_snippet_has`).

**Still pending on production (state on 2026-12-01)**
- [x] Hub schema cost answer: the old figures are gone from live (checked 2026-12-14). Earlier note (2026-12-01): live and staging now publish a 10-question FAQPage, replacing the 5 old questions. 9 match the page; **the cost answer does not.** Schema: AED 15,000-150,000, lamp post route 30,000, highway unipole 100,000. Page: lamp post route 10,000, secondary unipole 12,000, premium Sheikh Zayed Road unipole 80,000. No database row holds this schema (probably admin snippet #12; not readable through the API). Its OfferCatalog text was not reviewed.
- [x] Snippet #63: done (live shows one FAQPage with 10 questions, checked 2026-12-14).
- [x] Snippet #24: renamed to "Billboard Advertising Dubai" (2026-12-29).
- [ ] Snippet #25: delete (Flyers has two Service blocks).
- [x] `services.name` of id 16 is "Billboard Advertising" on production (checked 2026-12-14).
- [ ] Copy the 11 blog WebP files listed in sections 7 and 8 to `public/storage/blogs/` (all 404; cards use the originals).
- [ ] Production `.env`: the API returns full error traces with server paths, so set `APP_DEBUG=false` and clear the cache.
- [ ] Hub has two Service blocks even without the FAQ script: snippet #12 and the `scripts` row (`local-schema`, same as before the release). Decide which to keep.
- [ ] `database/sql/case_study_service.sql`, named in "Case studies from the database", was never committed.
- The "open items" and "confirm" notes in sections 1-10 went live unchanged.

**Celebrity pages (sections 11-13):** released the same day, see "Release 2".

## Release 2: Celebrity Marketing (pages 11-13), live 2026-12-01

- **Code:** `main` `a7f874a`, redeployed in Hostinger. Live `service-v2.min.css/js` and `min-manifest.json` matched `main` before any content write.
- **Staging first:** the two Bollywood rows that were local only (`bollywood-endorsement-cost`, `bollywood-contracts-and-uae-rules`) were copied to staging (owner's choice), read back identical to local.
- **Content (through `https://datamysite.com/api/v1`, source staging):** 39 rows created, 3 `hero` rows updated, 20 old rows switched off, none deleted; 3 meta titles and descriptions. Each page read back identical to staging. Cache purged. Backup taken before: `d:\xampp\htdocs\datamysite-release-backup\2026-12-01-celebrity\` (that PC only; also the two staging rows as they were). No production row had been edited since 2026-11-12.
- **Checked live:** 3 pages 200, indexable, correct canonical, one H1, one Service, one FAQPage (9 / 6 / 6 questions, same as visible), quote popup markup present, all 158 referenced files answer 200; no broken images or sideways scroll at 1440 and 390 px; industry tiles work. Console: the same sandboxed `about:blank` message as on the outdoor pages. Home, About Us, Case Studies, Blogs, SEO Services and two outdoor pages load and are indexable. No test enquiry sent.
- **PageSpeed (3 runs each, mobile / desktop):** performance 98-99 in every run; mobile FCP 1.4 s, LCP 1.8-2.2 s, TBT 0-80 ms, CLS up to 0.002; desktop LCP 0.3-0.6 s, TBT 0-100 ms; accessibility, best practices and SEO 100. Speed Index medians, mobile / desktop: `/celebrity-marketing` 3.3 / 1.5 s, Bollywood 3.1 / 1.2 s, Sports 2.6 / 1.2 s. Over the limits (3.3 / 1.2) by median: only `/celebrity-marketing` desktop. Single mobile runs over: `/celebrity-marketing` 3.5, Bollywood 3.8, Sports 3.5 s. No page change made; filmstrips not checked.

**Still open (state on 2026-12-01)**
- [ ] 10 optional blog WebP files of section 12 answer 404: copy to `public/storage/blogs/` (cards use the originals).
- [ ] The "confirm before release" items in sections 11-13 (permit wording, photo and banner rights, differing fees, facts) went live unchanged.

## Release 3: PR Agency page (14) and the brand rename, live 2026-12-04

- **Code:** `main` fast-forwarded `a7f874a` -> `542b39f` (whole of `staging`). Rollback tag: `prod-before-pr-rename`. Tests before the push: 279 passed, 1 skipped. Live `service-v2.min.css/js` and `min-manifest.json` matched `main` before any content write (files are served under `/public/assets/`). One API call during the deploy returned a 500 (a route file not yet in place); it did not recur.
- **PR page content (through `https://datamysite.com/api/v1`, source staging):** hero updated, 18 rows created, `blogs` re-sorted, 15 old rows switched off, none deleted; meta upserted. The 21 active rows and the meta read back identical to staging.
- **Rename on production content:** service sections and meta through the API (production's own text). The rest is in the SQL file, **not run yet** (see the rename section).
- Cache purged. Backup taken before: `d:\xampp\htdocs\datamysite-release-backup\2026-12-04-prod-pr-rename\` (that PC only: sections, meta, blogs).
- **Checked live:** PR page 200, new title and description, one H1, one Service, one FAQPage, canonical unchanged, no placeholders, 4 case-study covers, quote popup opens; 4 sub pages, home, About Us, outdoor, Billboards, celebrity, SEO, blogs, case studies and the PR cost post answer 200. No broken images or sideways scroll at 1440 and 390 px (PR, Forbes sub page, outdoor, About). Console: the known sandboxed `about:blank` message. No enquiry sent.
- **PageSpeed on the live PR page (3 runs):** mobile 81 / 96 / 97 (FCP 1.4, LCP 2.1 s, TBT 580 / 0 / 10 ms, CLS up to 0.001, SI 4.4 / 4.3 / 4.0 s); desktop 99 / 98 / 98 (LCP 0.4 s, TBT 0-50 ms, SI 1.2 / 1.7 / 1.6 s); accessibility, best practices and SEO 100. **Mobile Speed Index is over the 3.3 s limit in all three**; run 1 also failed performance and TBT, not repeated in runs 2-3. Filmstrips not checked, no page change made.
- **Rename check:** a second dry run found no service section or meta tag left to rename; only the tables in the SQL file remain.

**Still open (state on 2026-12-04)**
- [ ] Run the production brand SQL; then `/clear-cache`.
- [ ] Staging brand SQL (`brand-rename-staging.sql.gz`).
- [ ] Snippet #25: delete (Flyers still has two Service blocks). Snippet #24: done 2026-12-29. Run the brand SQL first: it also updates `snippet_code`.
- [ ] Hub schema: two Service blocks (the old cost figures are gone, checked 2026-12-14).
- [x] `services.name` of id 16 is "Billboard Advertising" on production (checked 2026-12-14).
- [ ] Blog WebP files of sections 7, 8 and 12 (sampled: still 404).
- [ ] Production `.env`: `APP_DEBUG` still true (the API returned a full error trace with server paths). Set false and clear the cache.
- Done since release 1: Billboards FAQ schema now has the 10 page questions (snippet #63 item).

## Release 4: PR page UX changes, live 2026-12-04

- **Code:** `main` fast-forwarded `542b39f` -> `056e900`. Rollback tag: `prod-before-pr-ux`. Last full test run before the push: 279 passed, 1 skipped. Live `service-v2.min.css` matched `main` before any content write.
- **Content (through `https://datamysite.com/api/v1`):** four rows of section 14 patched; all four matched the old local rows first (no live edits) and read back identical to local. Old rows saved to `d:
mpp\htdocs\datamysite-release-backup\2026-12-04-prod-pr-ux\` (that PC only). Page purged.
- **Checked live:** 200, indexable, one H1, logo strip after the hero, 2021 box, 12 icon tiles, slider auto-plays through 4, no broken images or sideways scroll at 1440 and 390 px; home, celebrity, outdoor and the Forbes sub page answer 200. Console: the known sandboxed `about:blank` message.
- **PageSpeed (3 runs):** mobile 96 / 97 / 97 (FCP 1.4, LCP 2.1 s, TBT 0-50 ms, CLS up to 0.001, SI 4.4 / 3.7 / 4.0 s: **over 3.3 s, as in release 3**); desktop 99 / 97 / 95 (LCP 0.3-0.4 s, TBT 0 / 30 / 150 ms, SI 1.2 / 1.8 / 1.5 s); accessibility, best practices and SEO 100. Filmstrips not checked.
- The brand SQL and the other open items of "Release 3" are unchanged.

## Release 5: Transit Media page (15), live 2026-12-07

- Code: `main` fast-forwarded `056e900` -> `a892d85` (same commits as `staging`: transit page, trust strip, UX rounds, PageSpeed round, idle tone pass). Rollback tag: `prod-before-transit` (= `056e900`). Full PHPUnit suite before the push: 290 passed, 1 skipped.
- Waited until production served the new `service-v2.min.css` / `.min.js` and template (`sv2-quiet-mq` in the page), then applied the rows through the production API by `section_key`: 19 created, `hero` updated, `blogs` sort 56, 12 old rows hidden (none deleted). The 20 rows sent were compared with staging first: identical. Old production rows saved to the scratchpad `transit/backup-production/` (that PC only).
- `purge_cache` for `/transit-media`. Live check (`inspect_page` + HTML): H1, all H2s in order, 15 FAQ cards, trust strip, quiet marquee, local video thumbnail (no i.ytimg.com), one Service + one BreadcrumbList, no "[" placeholders, no redirect links.
- **Resolved 2026-12-08:** staging and production HTML each show one FAQPage with all 15 current questions; no stale three-question schema is suppressing the page FAQ.
- Meta and `services.name` unchanged (owner).
- **Later edits (2026-12-07, after the release):** later owner edits on local, now on staging too (synced by `section_key`, staging = local checked by content hash): content of `transit-what-is`, `transit-costs`, `transit-audience`, `transit-areas`, `transit-industries`, `transit-process`, `transit-why-dms`; `transit-trust` hidden. **Live on production since Release 6 (same day).**

## Release 6: Airline, Airport, Dubai, Sharjah and Indian Airport pages (16-20) + later /transit-media edits, live 2026-12-07

- Code: `main` fast-forwarded `a892d85` -> `059f961` (= `staging`). Rollback tag: `prod-before-airports` (= `a892d85`). Full PHPUnit suite before: 301 passed, 1 skipped. Production served the new `service-v2.min.css` (`sv2-planner--quote`) about 20 s after the push; rows went on after that.
- Rows: scratchpad `transit-sub/sync-production.php` (source **staging**, target production, by `section_key`; PATCH when content/title/type/area/sort/is_active differ, POST when missing, hidden rows synced as hidden, nothing deleted). Production rows before: `transit-sub/backup-production/<slug>-before.json` (that PC only); no live edits after 2026-12-04 on 30/67/69/70/71. Result: 30 create 16 / update 9, 67 create 14 / update 11, 69 create 14 / update 10, 70 create 15 / update 10, 71 create 14 / update 11, `transit-media` update 8.
- Meta: only Dubai Airport upserted (staging values). Replaced on production: "Dubai Airport Advertising: DXB Screens, Lightboxes & Lounges" / "Advertise at Dubai International Airport (DXB) on arrival and departure screens, baggage hall lightboxes and lounge media. Reach travellers at every terminal." The other pages keep their production meta (Indian Airport already had a better one live: "Indian Airport Advertising from Dubai: Pan-India Media", 157-character description; local/staging still have the old weak one).
- `purge_cache` for the six paths. Checked: rows staging = production by content hash on all six slugs (0 differences); live HTML: H1, H2 order, one FAQPage with the right count / Service / BreadcrumbList on the five sub pages, one quote modal, one table on Indian Airport, related links 200; `inspect_pages`: 200, no placeholders, no links to redirects.
- **Still open:** `/transit-media` admin snippet "Rating Schema - Transit Media" (3-question FAQPage) still hides the page's 15-question FAQPage (see Release 5). Admin snippets of the five sub pages: none adds FAQPage/Service (one of each in the live HTML).

## Status check (2026-12-14, evening; staging and live pages read, `main` = `staging` = `57843f9`)

- **Since this check:** `main` = `860e4ee` deployed. CGI and the three WhatsApp pages are **live (2026-12-14)**; see "Rollout 2026-12-14 (evening)" below.
- **Live admin panel:** old Service/FAQ snippets on OTT, DOOH and Elevator; snippet #25 (two Service blocks on Flyers); two Service blocks on the outdoor hub.
- **Old WhatsApp post** (blog 594): unpublished and 301 to `/whatsapp-marketing` (redirect 127), sitemap rebuilt, 2026-12-14. Snippet #45 (its FAQ) can be removed in the admin panel.
- **Blog WebP files:** 6 sampled on live, all 404.
- **Done since earlier notes:** snippet #63, `services.name` of id 16, outdoor hub cost figures, Influencer single Service block, OTT brands heading, Elevator content live.
- **Not re-checked:** production `APP_DEBUG`, brand rename SQL, case-study tables on staging, staging `services.name` of Elevator.

## Rollout 2026-12-14 (evening): CGI and the three WhatsApp pages

- Three `services` rows: SQL run by the owner on staging and production.
- WhatsApp rows (59) and three meta tags copied from **local** to staging and production by `section_key`; `api-results` stays inactive. CGI rows and meta copied from staging to production (10 created, 13 updated, nothing deleted). Recheck: 0 differences.
- Hub link paragraph added to blogs 895, 573 and 579 on staging and production.
- Checked on live: each of the four pages 200, one H1, one Service, one BreadcrumbList, one FAQPage matching the visible questions (10 / 12 / 12 / 8), no broken images. No test enquiry sent; PageSpeed not run.
- Live now shows the brief figures that were held: `wa-stats`, `wa-cost`, `wa-results`, `bot-results` (owner approved the plan that listed them). To take one down, set the row `is_active=false` and purge.
- Backups of the rows before the writes: `d:\xampp\htdocs\datamysite-release-backup\2026-12-14-new-pages\` (that PC only).

## Release order

1. **Go-ahead** from the owner. Resolve the open items in the page sections that must not go live.
2. **Back up** on production: for each page `GET /api/v1/services/{slug}/sections`, then each row (`GET /api/v1/service-sections/{id}`), plus the meta (`GET /api/v1/meta-tags/lookup?url=`) and the snippets listed below. Compare "newest production edit" in each page section: if a row changed after that date, someone edited live; check before overwriting.
3. **SQL** (before the code; check with `SHOW COLUMNS FROM enquiries;` first, the quote form needs both columns):
   `ALTER TABLE enquiries ADD COLUMN budget VARCHAR(60) NULL, ADD COLUMN preferred_dates VARCHAR(120) NULL;`
4. **Code:** merge `staging` into `main` and deploy. On 2026-11-27 `main` was at `9ea5b48`, without the new CSS, templates, images or the `/enquiry/planner` route. Never add the new rows to a site running older code.
5. **Rows, straight after the deploy** (the new code already treats these pages as rebuilt, for example it loads only the icon subset). Source = **staging** rows. Match by `section_key`, never by id. For each key in a page's table: "Update" = PATCH the existing row, "Create" = POST it (copy `content`, `title`, `type`, `area`, `sort_order`, `is_active=true`). Then set `is_active=false` on every key in the "Hide" list. **Never delete rows.** Use `/api/v1` (bearer `BLOG_API_TOKEN`, never print it; send JSON as UTF-8) or the "DMS - Connector" tools (`create_service_section`, `update_service_section`).
6. **Meta:** upsert each page's title and description (`upsert_meta_tags`), keyed by the live URL.
7. **SQL for names, snippets, files:** see the page sections. Snippets are edited only in `/admin/panel/seo/snippet` (no API).
8. **Purge** the cache **after** the code and rows are live (`purge_cache`). An earlier purge caches the old page again.
9. **Check each page** (`inspect_page`): new title and description, one H1, **one** FAQPage with the same questions as the page, one Service block, canonical unchanged, no `[` placeholders, images load, quote popup opens. Do not submit a test enquiry without telling the team (it emails them). Check "Read reviews" in the footer.
10. **PageSpeed:** `php artisan seo:pagespeed --base=<live> --strategy=both --path=/... --fresh`, 3 runs about 70 s apart (limits: `.claude/rules/performance.md`).
11. Update this file (status "Live" + date) and the state table in `service-pages-db.md`.

**Roll back a page:** restore from the backup or the row revisions (`GET /api/v1/service-sections/{id}/revisions`, then restore), hide the newly created rows, re-activate the hidden ones, restore meta and snippets, purge.

## 1. Outdoor Advertising (hub): `/outdoor-advertising`

**Live (checked 2026-12-14): open-book / notepad styling of process sections, on staging and production (21 service pages and the home page).** The steps below are the record of how it was published. Built at render time by `app/Support/ProcessBook.php` with drawings in `app/Support/process-art.php`; no `service_sections` row changes (the local outdoor hub row was restored to its step cards). Done for all 21 process pages (9 outdoor, 6 transit and airport, 3 celebrity, digital, influencer, PR); every section key and its drawings are listed in `process-art.php`. Added 2026-12-14: the home page process section (`home-v2/process.blade.php`, key `home-process`); it also needs `home-v2.blade.php`, `home-v2/process.blade.php` and `home-motion-v2.{js,css}` + `.min` (the card deck must layer the book wrapper). To publish: deploy the code (`app/Support/ProcessBook.php`, `process-art.php`, `config/v2.php`, `services-v2/page.blade.php`, `public/assets/{css,js}/book-v2*`, `min-manifest.json`), then set `V2_PROCESS_BOOK=true` in that server's `.env`, run `php artisan config:clear` and clear the cache. Roll back: set it to `false`. Older `book-v2*` code from `4360a18` is already on staging and production, unused. Fix 2026-12-11 (`book-v2.css`): a section stored in the same row above the process (influencer "What a Campaign Includes") was painted green with the book and unreadable; deploy `book-v2*` and `min-manifest.json`.

Service 1 (`outdoor-advertising`). URL and canonical unchanged. Newest production row edit on 2026-11-27: `2026-11-25T10:31:41+00:00`.

**Meta title:** Outdoor Advertising Dubai: Billboards, Hoardings & Rates
**Meta description:** Outdoor advertising agency in Dubai since 2021. Billboards, unipoles, hoardings and building wraps on Sheikh Zayed Road and beyond. Quote in 60 minutes.

**Rows to publish**

| Area | Sort | section_key | Type | On production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 22 | `brands-we-work-with` | content | Create |
| main | 24 | `our-successful-projects` | content | Create |
| main | 26 | `dubai-outdoor-advertising-explained` | content | Create |
| main | 28 | `your-outdoor-advertising-agency-in-dubai` | content | Create |
| main | 30 | `outdoor-advertising-formats-in-dubai` | content | Create |
| main | 32 | `prime-outdoor-advertising-locations-in-dubai` | content | Create |
| main | 34 | `latest-ooh-campaigns` | content | Create |
| main | 36 | `outdoor-advertising-dubai-prices-2026` | content | Create |
| main | 38 | `how-we-run-your-outdoor-campaign` | content | Create |
| main | 39 | `speak-with-our-planning-team` | content | Create |
| main | 40 | `what-our-clients-say` | content | Create |
| main | 41 | `outdoor-advertising-dubai-faqs` | faq | Create |
| main | 42 | `outdoor-advertising-quote-cta` | content | Create |

Already identical on production (leave as is): `styles`, `scripts`.

**Hide** (`is_active=false`): `outdoor-advertising-in-practice`, `why-outdoor-advertising-works-in-dubai`, `clients`, `case-studies`, `our-outdoor-advertising-services`, `prime-locations-we-cover`, `blogs`, `faq`.

**Page notes**
- **2026-11-30, on local and staging** (staging row 1348 patched through the API, cache cleared; on the staging page all 9 image links and alt texts checked, targets and images answer 200). Production gets it with the page rows. Row `outdoor-advertising-formats-in-dubai`: each of the 9 card images links to the same URL as its "Explore" button (`tabindex="-1"`, so keyboard users get one stop per card) and its alt text is now the card heading. No code change needed.
- **Snippet #12** (Head, "Rating Schema - Outdoor Advertising"): while a snippet has a FAQPage, the template skips its own, so either **delete that `<script>` block** (the schema then follows the FAQ row) or keep its answers identical to the page after every FAQ or price edit. Current state: see "Release 1" (the cost answer differs). The same snippet also has a Service block with an OfferCatalog: keep it, but check its prices and text against the new page.
- The live hero row was edited on 2026-11-25 10:31 UTC and its wording differs from the new hero. The rollout replaces it: confirm nothing from that edit must be kept.
- Other pages are linked from here and copy blocks from here: do this page first.

## 2. Billboard Advertising: `/outdoor-advertising/billboards-advertising`

Service 16 (`billboards-advertising`). URL and canonical unchanged. Newest production row edit on 2026-11-27: `2026-11-13T10:37:39+00:00`.

### 2026-12-29: billboard SEO edit pack (LIVE on local, staging and production, 2026-12-29)

Brief: `Billboard Advertising.docx` (service page tab). Owner asked for new layouts for all the page's own sections; shared blocks (logos, stats, case studies, process book, planner, reviews, final CTA) unchanged. It replaces the 2026-11 meta, rows and notes listed further down in this section.

- **Meta:** title `Billboard Advertising Dubai & UAE | From AED 12,000 a Month`; description `Billboard advertising in Dubai and the UAE from AED 12,000 a month. Unipoles, LED, rooftop and bridge billboards, permits included. Quote in 60 minutes.`
- **Rows updated:** `how-billboard-advertising-in-dubai-works` (26), `your-billboard-advertising-agency-in-dubai` (28), `billboard-advertising-locations-in-dubai` (32; 9 areas), `billboard-sizes-and-prices-in-dubai` (35), `how-we-run-your-billboard-campaign` (38; step 3 names Mada Media), `billboard-advertising-dubai-faqs` (41; 18 questions, FAQPage follows the row).
- **Rows created:** `billboard-types-you-can-book` (29), `led-billboard-advertising-in-dubai` (30), `billboard-advertising-across-the-uae` (36), `how-to-compare-billboard-advertising-companies` (37). Match by `section_key`.
- **Code and files (on `main`, `ea4d38d`):** `public/assets/css/service-v2.css` + `.min.css` (`.sv2-bbd-*`), `public/assets/min-manifest.json`, `app/Support/process-art.php` (step 3 drawing now says Mada Media), 12 images `public/assets/img/billboard-location-{jbr-bluewaters,dmcc-jlt,jumeirah-beach-road,e311-al-khail}-w{480,720,960}.webp`, `tests/Feature/Seo/BillboardsPageTest.php`. No SQL.
- **Done:** 10 rows and meta written by `section_key` to staging and production (both matched the originals first); staging cache cleared, production purged. Production checked: one H1, one FAQPage with 18 questions matching the visible FAQ, images load, 9 map markers, no sideways scroll at 390 / 1440 px.
- **Open:** `/outdoor-advertising/billboards-advertising/abu-dhabi` returns 404 and the live page links to it (owner builds the page later). Blog links, including `/types-of-billboards`, return 200.
- **Done (admin panel, 2026-12-29):** production snippet #24 now names the service "Billboard Advertising Dubai" (provider "DataMySite Marketing", description and URL added); checked live.
- **Optional:** staging still prints the old "Bilboard FAQ Schema" snippet (10 questions, noindex site; delete when convenient).
- **Open (SEO team):** Sharjah (brief from AED 20,000; city page 64,000) and Ajman (brief from 8,000; city page 28,000 to 54,000) disagree. The four new area photos are stand-ins.

**Meta title:** Billboard Advertising Dubai: 2026 Rates, Locations & Formats
**Meta description:** Billboard advertising in Dubai since 2021. Unipoles, digital, rooftop and bridge billboards on Sheikh Zayed Road and beyond. Quote in 60 minutes.

**Rows to publish**

| Area | Sort | section_key | Type | On production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 22 | `brands-we-work-with` | content | Create |
| main | 24 | `our-successful-projects` | content | Create |
| main | 26 | `how-billboard-advertising-in-dubai-works` | content | Create |
| main | 28 | `your-billboard-advertising-agency-in-dubai` | content | Create |
| main | 32 | `billboard-advertising-locations-in-dubai` | content | Create |
| main | 34 | `latest-billboard-campaigns` | content | Create |
| main | 36 | `billboard-sizes-and-prices-in-dubai` | content | Create |
| main | 38 | `how-we-run-your-billboard-campaign` | content | Create |
| main | 39 | `speak-with-our-planning-team` | content | Create |
| main | 40 | `what-our-clients-say` | content | Create |
| main | 41 | `billboard-advertising-dubai-faqs` | faq | Create |
| main | 42 | `billboard-advertising-quote-cta` | content | Create |

Already identical on production (leave as is): `styles`.

**Hide** (`is_active=false`): `schema`, `why-billboard-advertising-still-wins-in-dubai`, `clients`, `case-studies`, `our-billboard-advertising-formats`, `dubai-s-highest-trafficbillboard-spots`, `how-much-does-billboard-advertising-cost-in-dubai`, `billboard-sizes-downtown-business-bay`, `our-process`, `2-million-eyes-on-yourbrand-every-single-day`, `blogs`, `faq`.

**Page notes**
- **SQL (no API):** `UPDATE services SET name='Billboard Advertising' WHERE id=16;` (breadcrumb, form value, schema).
- **Snippet #63** (Body, old 4-question FAQPage): **delete.** Live currently prints two FAQPage blocks (8 and 4 questions).
- **Snippet #24** (Head, Service + LocalBusiness): keep, rename the service in it to "Billboard Advertising Dubai".
- Local also has an inactive spare row `service-schema`: do not create it.

## 2b. Billboard Advertising Abu Dhabi (new page): `/outdoor-advertising/billboards-advertising/abu-dhabi`

**2026-12-29: LIVE on local, staging and production.** Brief: `Billboard Advertising.docx` (Abu Dhabi landing page).

- **Code:** `a9062a8`, on `main` and `staging`. SQL `database/sql/billboards_abu_dhabi_service.sql` run by the owner on both (service id 135 on both).
- **Rows and meta:** 17 rows (16 page rows plus `billboard-abu-dhabi-schema`, a `script` row in `after_main` that replaces the template Service, whose name would be just "Abu Dhabi") and title, description, H1, written to staging, then production.
- **Outdoor Abu Dhabi page:** `hero`, `ad-prices`, `ad-faqs`, `ad-formats` patched on both (unipole "from AED 25,000", billboards card links to the new page).
- **Checked on both:** 200, one H1, Service "Billboard Advertising in Abu Dhabi", FAQPage 15, images load, 6 map markers, no sideways scroll at 390 px. Production cache purged, sitemap rebuilt (includes the URL).
- **Design pass:** both billboard pages (liquid glass, load-in, floating, shorter sections; CSS only) went out with the same code.
- **Open:** request indexing in Search Console (owner); stand-in photos to replace; the outdoor Abu Dhabi "approx. averages" table now has one "from" row. `/types-of-billboards` is a production-only blog, so it is 404 on staging.

## 3. Building Wraps: `/outdoor-advertising/billboards-advertising/building-wraps`

Service 48 (`building-wraps`). URL and canonical unchanged. Newest production row edit on 2026-11-27: `2026-11-12T14:57:40+00:00`.

**Meta title:** Building Wrap Advertising Dubai: Formats, Locations & Costs
**Meta description:** Building wrap advertising in Dubai on towers, facades and scaffolding. We find the building, get approvals, print and install. Quote in 60 minutes.

**Rows to publish**

| Area | Sort | section_key | Type | On production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 22 | `brands-we-work-with` | content | Create |
| main | 24 | `our-successful-projects` | content | Create |
| main | 26 | `what-is-building-wrap-advertising-in-dubai` | content | Create |
| main | 28 | `why-brands-choose-us-for-building-wraps` | content | Create |
| main | 30 | `building-wrap-formats` | content | Create |
| main | 32 | `building-wrap-locations-in-dubai` | content | Create |
| main | 34 | `building-wraps-we-have-delivered` | content | Create |
| main | 36 | `building-wrap-advertising-cost-in-dubai` | content | Create |
| main | 38 | `how-we-run-your-building-wrap-campaign` | content | Create |
| main | 39 | `speak-with-our-planning-team` | content | Create |
| main | 40 | `what-our-clients-say` | content | Create |
| main | 41 | `building-wrap-advertising-faqs` | faq | Create |
| main | 42 | `building-wrap-quote-cta` | content | Create |

Already identical on production (leave as is): `styles`.

**Hide** (`is_active=false`): `what-is-building-wrap-advertising`, `clients`, `case-studies`, `why-choose-building-wrap-advertising-in-dubai`, `ideal-locations-for-building-wraps-in-dubai`, `our-building-wrap-advertising-services`, `advantages-of-choosing-datamysite`, `blogs`, `faq`, `scripts`.

**Page notes**
- Row `building-wrap-formats` links its "Facade Banner" card to the Wallscapes page.
- No snippet schema found on the live page (2026-11-27); recheck with `inspect_page`.
- Location photos are stand-ins; the case-study slider shows all case studies and testimonials are the shared review slider, until the DMS team supplies its picks.

## 4. Hoarding: `/outdoor-advertising/billboards-advertising/hoarding`

Service 49 (`hoarding`). URL and canonical unchanged. Newest production row edit on 2026-11-27: `2026-11-12T14:57:40+00:00`.

**Meta title:** Hoarding Advertising Dubai: Sites, Sizes & Costs
**Meta description:** Hoarding advertising in Dubai on construction sites and main roads. We find the site, handle permits, print and install. Reply in 60 minutes.

**Rows to publish**

| Area | Sort | section_key | Type | On production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 22 | `brands-we-work-with` | content | Create |
| main | 24 | `our-successful-projects` | content | Create |
| main | 26 | `what-is-hoarding-advertising-in-dubai` | content | Create |
| main | 28 | `choosing-among-hoarding-companies` | content | Create |
| main | 30 | `types-of-hoarding-we-book` | content | Create |
| main | 32 | `hoarding-advertising-locations` | content | Create |
| main | 34 | `hoarding-campaigns-portfolio` | content | Create |
| main | 36 | `hoarding-sizes-and-costs` | content | Create |
| main | 38 | `how-we-run-your-hoarding-campaign` | content | Create |
| main | 39 | `speak-with-our-planning-team` | content | Create |
| main | 40 | `what-our-clients-say` | content | Create |
| main | 41 | `hoarding-advertising-faqs` | faq | Create |
| main | 42 | `hoarding-quote-cta` | content | Create |

Already identical on production (leave as is): `styles`.

**Hide** (`is_active=false`): `what-is-hoarding-advertising`, `clients`, `case-studies`, `why-hoarding-advertising-works-so-well-in-dubai`, `prime-locations-for-hoarding-advertising-in-dubai`, `our-hoarding-advertising-services`, `benefits-of-hoarding-advertising`, `why-choose-datamysite-for-hoarding-advertising-in-dubai`, `blogs`, `faq`.

**Page notes**
- No snippet schema found on the live page (2026-11-27); recheck with `inspect_page`.
- The cost guide post it links to exists on live only (404 on local/staging).
- Photos are stand-ins except Dubai Media City.

## 5. Wallscapes: `/outdoor-advertising/billboards-advertising/wallscapes`

Service 50 (`wallscapes`). URL and canonical unchanged. Newest production row edit on 2026-11-27: `2026-11-12T14:57:40+00:00`.

**Meta title:** Wallscape Advertising Dubai: Vinyl and Hand-Painted Walls
**Meta description:** Wallscape advertising in Dubai on building walls, printed in vinyl or painted by hand. We find the wall, get approval and install. Reply in 60 minutes.

**Rows to publish**

| Area | Sort | section_key | Type | On production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 22 | `brands-we-work-with` | content | Create |
| main | 26 | `what-is-wallscape-advertising-in-dubai` | content | Create |
| main | 28 | `why-brands-use-us-for-wallscapes` | content | Create |
| main | 30 | `wallscape-formats` | content | Create |
| main | 32 | `wallscape-locations-in-dubai` | content | Create |
| main | 34 | `wallscape-work-we-have-delivered` | content | Create |
| main | 36 | `wallscape-advertising-cost-in-dubai` | content | Create |
| main | 38 | `how-we-run-your-wallscape-campaign` | content | Create |
| main | 39 | `speak-with-our-planning-team` | content | Create |
| main | 40 | `what-our-clients-say` | content | Create |
| main | 41 | `wallscape-advertising-faqs` | faq | Create |
| main | 42 | `wallscape-quote-cta` | content | Create |

Already identical on production (leave as is): `styles`.

**Hide** (`is_active=false`): `what-is-wallscape-advertising`, `clients`, `case-studies`, `why-wallscape-advertising-works-in-dubai`, `ideal-locations-for-wallscape-advertising-in-dubai`, `datamysite-s-wallscape-advertising-services`, `benefits-of-wallscape-advertising`, `why-choose-datamysite-for-wallscape-advertising`, `blogs`, `faq`.

**Page notes**
- No snippet schema found on the live page (2026-11-27); recheck with `inspect_page`.
- Agency photo is a stand-in; the case-study sentence needs DMS team confirmation.

## 6. Bridge Banners: `/outdoor-advertising/bridge-banners`

Service 126 (`bridge-banners`). URL and canonical unchanged. Newest production row edit on 2026-11-27: `2026-11-16T12:29:49+00:00`.

**Meta title:** Bridge Banner Advertising in Dubai | Locations and Costs
**Meta description:** Advertise on bridge banners in Dubai over Sheikh Zayed Road, Al Khail Road and more. Bridge locations, daily traffic, sizes, approx. costs and lead times.

**Rows to publish**

| Area | Sort | section_key | Type | On production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 22 | `brands-we-work-with` | content | Create |
| main | 24 | `bridge-banner-locations-in-dubai` | content | Create |
| main | 26 | `bridge-banner-sizes-and-formats` | content | Create |
| main | 28 | `how-to-choose-the-right-bridge` | content | Create |
| main | 32 | `bridge-banner-advertising-cost-in-dubai` | content | Create |
| main | 34 | `bridge-banner-permits-and-lead-times` | content | Create |
| main | 36 | `designing-a-bridge-banner` | content | Create |
| main | 38 | `bridge-banner-vs-billboard-vs-unipole` | content | Create |
| main | 39 | `why-book-your-bridge-banner-with-dms` | content | Create |
| main | 41 | `bridge-banner-case-studies` | content | Create |
| main | 42 | `what-our-clients-say` | content | Create |
| main | 44 | `bridge-banner-faqs` | faq | Create |
| main | 46 | `bridge-banner-quote-cta` | content | Create |
| after_main | 48 | `bridge-banner-schema` | script | Create |

Already identical on production (leave as is): `styles`.

**Hide** (`is_active=false`): `mobile-hero-clamp`, `outdoor-advertising-guides`, `where-the-bridges-are`, `clients`, `sizes-and-formats`, `rates-and-lead-times`, `bridge-banner-or-unipole`, `case-studies`, `who-you-ll-work-with`, `blogs`, `faq`, `put-your-brand-over-dubai-s-busiest-roads`, `schema`.

**Page notes**
- No snippet found: the Service/LocalBusiness block on live today comes from the old `schema` row, which is hidden here and replaced by `bridge-banner-schema`.
- The road link `/al-khail-road-e311-and-al-ittihad-road-advertising-2026-rates` is live on production.
- Hero photo is a stand-in and there is no photo of Aan yet.

## 7. Flyer Distribution: `/outdoor-advertising/flyers-distribution`

Service 17 (`flyers-distribution`). URL and canonical unchanged. Newest production row edit on 2026-11-27: `2026-11-12T14:57:40+00:00`.

**Meta title:** Flyer Distribution in Dubai | Door to Door and Hand to Hand
**Meta description:** Flyer and leaflet distribution in Dubai, Sharjah and Abu Dhabi. Door to door and hand to hand, with print, permit and GPS tracked delivery in one quote.

**Rows to publish**

| Area | Sort | section_key | Type | On production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 22 | `brands-we-work-with` | content | Create |
| main | 24 | `flyer-distribution-methods` | content | Create |
| main | 26 | `flyer-gps-tracking` | content | Create |
| main | 28 | `flyer-distribution-areas` | content | Create |
| main | 30 | `flyer-distribution-cost-in-dubai` | content | Create |
| main | 32 | `flyer-permits` | content | Create |
| main | 34 | `how-a-flyer-campaign-runs` | content | Create |
| main | 36 | `flyer-response` | content | Create |
| main | 38 | `why-dms-for-flyers` | content | Create |
| main | 40 | `flyer-case-studies` | content | Create |
| main | 42 | `what-our-clients-say` | content | Create |
| main | 44 | `blogs` | blogs | Update |
| main | 46 | `flyer-distribution-faqs` | faq | Create |
| main | 48 | `flyer-quote-cta` | content | Create |
| after_main | 50 | `flyer-distribution-schema` | script | Create |

Already identical on production (leave as is): `styles`.

**Hide** (`is_active=false`): `schema`, `flyer-distribution-guides`, `why-choose-flyer-distribution-in-dubai`, `clients`, `case-studies`, `our-flyer-distribution-services`, `why-choose-datamysite-for-flyer-distribution-in-dubai`, `industries-that-benefit-from-flyer-marketing`, `flyer-rates-types-areas-2026`, `faq`.

**Page notes**
- **Snippet #25** (Head, Dubai-only Service schema): **delete.** It would duplicate the new Service block (row `flyer-distribution-schema`).
- The quote modal on this page has no budget field (the fixed budget options start at "Under AED 20,000").
- **Blog banner files (git-ignored, copy by hand to `public/storage/blogs/`):** `759190226053806.webp`, `759190226053806-w480.webp`, `759190226053806-w960.webp`, `532031125112100.webp`, `532031125112100-w480.webp`, `532031125112100-w960.webp`, `532031125112100-w1440.webp`. Staging does not have them yet either.
- **Blog 759 alt text** (live still shows the slug): set to "Dubai Marina towers, a traditional souk and a villa community, areas for flyer distribution in Dubai" (connector `update_blog`; the IndexNow submit it triggers is expected on production).
- Open items: real GPS report screenshot and team photos; 6 case studies to be chosen; the live cost guide post quotes different per-flyer prices (AED 0.15-0.60 door to door, 0.25-0.80 hand to hand) from the page (0.24 door to door, no hand to hand price since 2026-11-30): confirm before release. The Best Areas banner looks AI-generated (sparkle mark).

## 8. Human Billboards: `/outdoor-advertising/human-billboards`

### 2026-12-29: billboard SEO edit pack (LIVE on local, staging and production, 2026-12-29)

Brief: `Billboard Advertising.docx` (Human billboards). Replaces the meta description, rows, FAQ count and notes below.

- **Code and files (deploy BEFORE the rows):** `public/assets/css/service-v2.css` + `.min.css` + `min-manifest.json` (`.sv2-hbb-*`), `app/Support/process-art.php`, `public/assets/img/human-billboards/billboard-advertising-cost-guide-dubai*.webp`, `tests/Feature/Seo/HumanBillboardsPageTest.php`. No SQL.
- **Rows (service 18, by `section_key`):** new `what-is-a-human-billboard`, `human-billboard-or-truck`, `what-to-put-on-a-human-billboard`, `human-billboard-campaigns`, `how-to-book-a-human-billboard-team`; changed `hero`, formats, spots, cost, permits, why, case studies (fixed: BNW Developments, JD Sports, Géant, Dubai Holding), guides (4th card), 16 FAQs, `human-billboard-schema` (description).
- **Meta:** title and H1 unchanged; new description "Human billboard advertising in Dubai from AED 300 per promoter per day. ..."
- **Done:** code `fb5fbaf` on `main` and `staging`; rows and meta written to staging, then production; production cache purged. Checked on both: one H1, FAQPage 16, one Service, four named case studies, images and links. Owner: check the rankings again 4 weeks after 2026-12-29.

Service 18 (`human-billboards`). URL, canonical and `services.name` unchanged (no SQL beyond the shared `enquiries` columns). Newest production row edit on 2026-11-27: `2026-11-12T14:57:40+00:00`.

**Meta title:** Human Billboard Advertising Dubai | Walking LED Billboards
**Meta description:** Human billboard advertising in Dubai and across the UAE: walking and backpack LED billboards, sign spinners and mascots, with approx. cost per promoter day.

**Rows to publish**

| Area | Sort | section_key | Type | On production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 22 | `brands-we-work-with` | content | Create |
| main | 24 | `human-billboard-formats` | content | Create |
| main | 26 | `where-human-billboards-work` | content | Create |
| main | 28 | `human-billboard-cost-in-dubai` | content | Create |
| main | 30 | `human-billboard-permits-and-proof` | content | Create |
| main | 32 | `why-dms-for-human-billboards` | content | Create |
| main | 34 | `human-billboard-case-studies` | content | Create |
| main | 36 | `what-our-clients-say` | content | Create |
| main | 38 | `human-billboard-guides` | content | Create |
| main | 40 | `human-billboard-faqs` | faq | Create |
| main | 42 | `human-billboard-quote-cta` | content | Create |
| after_main | 50 | `human-billboard-schema` | script | Create |

Already identical on production (leave as is): `styles`.

**Hide** (`is_active=false`): `what-is-human-billboard-advertising`, `clients`, `case-studies`, `types-of-human-billboard-advertising`, `why-choose-human-billboard-advertising-in-dubai`, `our-human-billboard-advertising-process`, `why-choose-datamysite-advertising`, `blogs`, `faq`.

**Page notes**
- **Code it depends on:** the hub, Bridge Banners and Flyer Distribution code, plus commit `b2f9ccd` (format card CSS, mockups in `public/assets/img/human-billboards/` (in Git), `fast_pages`).
- The live page's JSON-LD (2026-11-27) has one Service, one BreadcrumbList and one FAQPage (5 old questions); no snippet was found locally. Check with `inspect_page` before and after: the new page must show 6 questions and one Service (United Arab Emirates).
- The `human-billboard-guides` row links two live posts and `/experiential-marketing/mall-activations-dubai`.
- **Blog banner WebP files (git-ignored, copy by hand to `public/storage/blogs/`):** `8290125011943.webp`, `8290125011943-w480.webp`, `924070826044454.webp`, `924070826044454-w480.webp`. Staging and production both have the JPGs but not these (cards fall back to the JPGs).
- Open items: the hero photo and the human billboards blog banner show other brands' ads (replace with DMS campaign photos; hero kept by the owner's choice); the format images are drawn mockups with no visible "mockup" label (owner asked to remove it; the alt text says mockup); 6 case studies to be chosen; confirm the permit, supervisor, GPS route log and AED 300 claims.

## 9. Lamp Post: `/outdoor-advertising/lamp-post`

Service 52 (`lamp-post`). URL, canonical and `services.name` ("Lamp Post") unchanged (no SQL beyond the shared `enquiries` columns). Newest production row edit on 2026-11-27: `2026-11-10T13:42:10+00:00`. **Local and staging DB have the same rows and meta (2026-11-27); code `674add3` is live on staging.** Staging page checked: one H1, one FAQPage with 7 questions, one Service for the United Arab Emirates, no sideways scroll at 1440 px. PageSpeed not measured yet.

**Meta title:** Lamppost Advertising in Dubai | Routes, Permits and Cost
**Meta description:** Book lamppost advertising in Dubai on the roads your customers use. We plan the route, handle the permit, print, install and check every pole.

**Rows to publish**

| Area | Sort | section_key | Type | On production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 22 | `brands-we-work-with` | content | Create |
| main | 24 | `why-brands-book-lamp-posts` | content | Create |
| main | 26 | `why-dms-for-lamp-posts` | content | Create |
| main | 28 | `lamp-post-formats` | content | Create |
| main | 30 | `lamp-post-roads-and-areas` | content | Create |
| main | 32 | `how-many-lamp-posts` | content | Create |
| main | 34 | `lamp-post-advertising-cost-in-dubai` | content | Create |
| main | 36 | `lamp-posts-or-billboards` | content | Create |
| main | 38 | `how-a-lamp-post-campaign-runs` | content | Create |
| main | 40 | `lamp-post-artwork-and-uae-coverage` | content | Create |
| main | 42 | `lamp-post-case-studies` | content | Create |
| main | 44 | `lamp-post-faqs` | faq | Create |
| main | 46 | `lamp-post-quote-cta` | content | Create |
| after_main | 48 | `lamp-post-schema` | script | Create |

Already identical on production (leave as is): `styles`.

**Hide** (`is_active=false`): `schema` (old FAQPage), `mobile-hero-clamp`, `what-is-lamp-post-advertising`, `clients`, `case-studies`, `why-choose-lamp-post-advertising-in-dubai`, `types-of-lamp-post-advertising-in-dubai`, `our-lamp-post-advertising-services-in-dubai`, `cost-of-lamp-post-advertising-in-dubai`, `advantages-of-choosing-datamysite`, `light-up-dubai-with-your-brand`, `blogs`, `faq`.

**Page notes**
- **Code it depends on:** the hub, Bridge Banners and Flyer Distribution code, plus commit `674add3` (`.sv2-route-plan` CSS, `fast_pages`).
- No snippet found locally; check with `inspect_page`: after release the page needs one Service (United Arab Emirates) and one FAQPage with 7 questions.
- The brief has no testimonials or blog block, so neither is on the page.
- **Must fix before release, the blogs contradict the page's prices:** post 921 (the linked guide) says AED 15,000-50,000 per route package plus AED 5,000-12,000+ permits; post 942 says AED 300-800 per unit and RTA approval (the page says AED 2,000 / 4,800 / 10,000 per pole and a municipal permit). Both have their own FAQPage with these figures.
- **Prices change a lot:** live today says from AED 500 per pole; the new page says approx. avg. AED 2,000. Confirm before release.
- The Al Barsha example says approx. avg. AED 40,000 for media plus print (owner's choice, brief wording). The page's own rates give AED 40,000 media + AED 3,360 print (28 x 120) = AED 43,360.
- Hero photo (`service-new/lamp-post`) shows another brand's ads (Rivoli Shop), kept by the owner's choice: replace with a DMS campaign photo. No other images were added.
- Open items: 6 case studies to be chosen (the slider shows all); DMS team to confirm the route drive before quoting, weekly checks, free banner replacement, dated photo report and overnight installation.

## 10. Unipoles: `/outdoor-advertising/unipoles`

Service 51 (`unipoles`). URL, canonical and `services.name` ("Unipoles") unchanged (no SQL beyond the shared `enquiries` columns). Newest production row edit on 2026-11-27: `2026-11-12T14:57:40+00:00`. **Local and staging DB have the same rows and meta (2026-11-27); code `4d6e904` is live on staging.** Staging page checked: all 15 rows identical to local, one H1, one FAQPage with 7 questions, one Service for the United Arab Emirates, the five linked pages load, no sideways scroll, broken images or console errors at 1440 and 390 px. PageSpeed on staging, 3 runs: mobile 98 each (FCP 1.4, LCP 2.1-2.3, TBT 0-40 ms, CLS 0, SI 2.6-3.2), desktop 96-100 (SI 1.0-2.0, two runs got a Speed Index warning), accessibility, best practices and SEO 100. Speed Index follow-up the same day (the owner's web UI runs showed mobile 3.7 and 4.2 s, desktop 1.4 s): 14 mobile API runs in all had SI median 3.2 s, 10 of 14 at 3.3 s or less (range 2.6-4.8); 6 runs alternated with Lamp Post gave medians of 3.17 (Unipoles) and 3.18 s (Lamp Post). Five more desktop runs: SI 1.4-1.7 s (over the 1.2 s limit), scores 96-99. Filmstrips checked (two mobile slow, one mobile normal, one desktop): the finished first screen arrives in one paint. No code change.

**Meta title:** Unipole Advertising in Dubai | Static and Digital Unipoles
**Meta description:** Book static and digital unipole advertising in Dubai on Sheikh Zayed Road and the main highways. We check the site, print, install and send proof photos.

**Rows to publish**

| Area | Sort | section_key | Type | On production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 22 | `brands-we-work-with` | content | Create |
| main | 24 | `why-brands-book-unipoles` | content | Create |
| main | 26 | `why-dms-for-unipoles` | content | Create |
| main | 28 | `unipole-formats` | content | Create |
| main | 30 | `digital-unipoles` | content | Create |
| main | 32 | `unipole-roads` | content | Create |
| main | 34 | `unipole-advertising-cost-in-dubai` | content | Create |
| main | 36 | `unipole-or-another-format` | content | Create |
| main | 38 | `how-a-unipole-campaign-runs` | content | Create |
| main | 40 | `unipole-uae-coverage` | content | Create |
| main | 42 | `unipole-case-studies` | content | Create |
| main | 44 | `unipole-faqs` | faq | Create |
| main | 46 | `unipole-quote-cta` | content | Create |
| after_main | 48 | `unipole-schema` | script | Create |

Already identical on production (leave as is): `styles`.

**Hide** (`is_active=false`): `what-is-unipole-advertising`, `clients`, `case-studies`, `why-choose-unipole-advertising-in-dubai`, `types-of-unipole-advertising-in-dubai`, `our-unipole-advertising-services-in-dubai`, `advantages-of-partnering-with-datamysite`, `make-your-brand-tower-above-the-rest`, `blogs`, `faq`, `scripts` (this one holds the old FAQPage).

**Page notes**
- **Code it depends on:** the hub, Bridge Banners, Flyer Distribution and Lamp Post code, plus this page's `.sv2-uni-*` CSS and `fast_pages` entry.
- No snippet found locally; check with `inspect_page`: after release the page needs one Service (United Arab Emirates) and one FAQPage with 7 questions.
- The brief has no testimonials or blog block, so neither is on the page. The road list is a table (the brief's fallback until there are real site photos).
- **Prices (2026-11-30, local and staging):** secondary AED 12,000, prime Sheikh Zayed Road AED 80,000, digital AED 70,000, print and install AED 25,000. The hub, Billboards and home FAQ now match. Billboards still lists unipole sizes of 12 x 4 m or 14 x 5 m (this page's FAQ: 8 x 4 m to 14 x 6 m).
- **Price conflicts still open elsewhere:**
  - `/digital-advertising` row `dubai-digital-advertising-what-each-format-does`: digital unipoles AED 60,000.
  - **The linked cost guide** (blog 899, also live): secondary 35,000-50,000, prime Sheikh Zayed Road from about 225,000, production 15,000-40,000, plus its own FAQPage.
  - Local DB blogs 531 (from 35,000), 817 (from 40,000, SZR 100,000-350,000, digital 15,000-25,000), 952 (from 45,000, SZR 75,000-220,000). Meta descriptions of those posts, `/unipole-advertising-in-dubai-stand-tall-stay-visible` and `/digital-advertising/dooh-advertising/digital-unipole` (AED 60,000) quote prices too.
- Hero photo is the Outdoor Advertising hub photo, kept by the owner's choice: there is no real DMS unipole photo yet. No images were added.
- Open items: real unipole photos (hero and road cards); 6 case studies to be chosen (the slider shows all); DMS team to confirm the site photos, hold, overnight install, next-morning check, mid-campaign check, lighting from dusk, face sizes and lead times.

## 11. Celebrity Marketing: `/celebrity-marketing`

Service 4 (`celebrity-marketing`). URL, canonical and `services.name` ("Celebrity Marketing") unchanged. **Local and staging DB have the same 27 rows and meta (2026-11-30, blog row hidden on both); code `8806caa`, `e9bc9df`, `0b1547d` is live on staging. Staging is the production source.** Before applying, the 10 old staging rows matched the old local rows. Local: 250 tests passed before the last CSS changes (live PageSpeed test skipped); the quote popup, empty-form errors and FAQ work. Staging page checked at 1440 and 390 px: title, canonical, one H1, one FAQPage with 9 questions, one Service block, both case cards, Lenskart and Dubai Duty Free first, hero quote line, no 3D pieces, no broken images or sideways scroll. PageSpeed on staging, 3 runs (2026-11-30): mobile 96-98 (FCP 1.4, LCP 2.0-2.2 s, TBT 0-160 ms, CLS 0, SI 3.5 / 3.2 / 3.2 s), desktop 98-100 (SI 1.6 / 1.0 / 1.1 s), accessibility, best practices and SEO 100. Only the first run was over the Speed Index limits.

**2026-12-25 later fix (row pushed to staging id 2101 and production id 2099; CSS block still needs deploying):** the "Check celebrity availability" button in `book-a-celebrity-in-dubai` had its label outside a span, so the hover wipe covered the text; row now wraps it in span + b, CSS block added at the end of `service-v2.css` (white wipe on the dark card). Needs: deploy CSS/min/manifest, then PATCH the row on staging (id 2101) and production (look up by key).

**2026-12-25 brief applied and LIVE on staging and production (same day, owner go-ahead).** Code (CSS/JS, commit 5783acb) was already on both hosts. Rows synced by `section_key` through the API: updated `hero`, `celebrity-stats` (3D glass counters), `why-celebrity-marketing-works-in-the-uae`, `celebrity-endorsement-services` (5 cards), `celebrities-we-work-with` (expanding accordion, sort 31), `how-we-run-your-celebrity-campaign`, `celebrity-endorsement-contracts` (term sheet, no table), `celebrity-endorsement-rules-uae`, `celebrity-marketing-cost-in-dubai` (3-column table), `industries-for-celebrity-campaigns` (8 cards), `celebrity-marketing-faqs` (18 Q&A), `celebrity-marketing-schema` (Service description added); created `brand-ambassador-agency-in-dubai` (sort 29) and `book-a-celebrity-in-dubai` (sort 30); meta title/description updated. Checked on both hosts: one H1, one FAQPage (18 questions), one Service, new sections and accordion present. Open items: prices use the brief's "from AED ..." wording, not "approx."; Bollywood and Sports sub-pages still quote other fees; the new sections reuse stand-in photos; pre-existing failing tests (image hover zoom, Bollywood, LampPost, SportPersonalities, Unipoles) are not from this work; check production admin snippets for an old Service/FAQPage block (none seen in the rendered page: 1 each).

**2026-12-28 live check:** two button texts in `celebrities-we-work-with` are now "Bollywood celebrity endorsement in the UAE" and "Athlete endorsement in the UAE". Done local (#1480), staging (#1479) and production (#1479), production purged and checked. No schema, meta or code change.

> **2026-12-25 SEO brief (LOCAL ONLY so far; staging and production still on the 2026-11-30 version).** New meta title `Celebrity Marketing Agency in Dubai | Endorsement & Booking`, description `Celebrity marketing agency in Dubai. Endorsements from AED 50,000 and event appearances from AED 20,000, with contracts and UAE permits handled.` (upsert by URL `https://datamysite.com/celebrity-marketing`). Rows changed on local: `hero` (intro text), `why-celebrity-marketing-works-in-the-uae` (+ guide link), `celebrity-endorsement-services` (5 cards: Brand Ambassador card moved out, new intro/texts, Management H3 renamed), `celebrities-we-work-with`, `how-we-run-your-celebrity-campaign` (H2 "How a Celebrity Campaign Runs, From Brief to Report"), `celebrity-endorsement-rules-uae` (visitor permit bullet), `celebrity-marketing-cost-in-dubai` (new 3-column table, from AED 20,000 / 50,000), `celebrity-marketing-faqs` (18 Q, H2 "Celebrity Marketing FAQs"; FAQPage schema comes from this row), `celebrity-marketing-schema` (Service description added). **New rows** (Create on staging/production): `brand-ambassador-agency-in-dubai` (main, sort 29), `book-a-celebrity-in-dubai` (main, sort 30); `celebrities-we-work-with` sort moved 30 -> 31. **Code needed first:** CSS blocks `.sv2-cel-booking*` (ambassador bento, booking desk card + timeline + pills with a "Check celebrity availability" quote button; `celebrity-stats` row is the 3D liquid-glass `.sv2-ad-stats3d` band) at the end of `service-v2.css` (+ rebuilt `.min`), test `CelebrityMarketingPageTest` updated. Apply script (by `section_key`): scratchpad `apply.php`.
> Open items: link 3 (`/sports-personality-endorsements-uae-dubai`) is not in the local/staging blogs table (live-only post); prices in the brief are written "from AED ..." (brief wording, not "approx."); the brief says the starting prices must match on every page but Bollywood and Sports sub-pages still quote other fees (owner: hub only for now); the two new sections reuse existing stand-in photos.

**Meta title:** Celebrity Marketing Agency Dubai: Endorsements & Ambassadors
**Meta description:** Celebrity marketing in Dubai with Bollywood stars, athletes and TV names. We shortlist, negotiate, contract and handle UAE permits. Reply in 60 minutes.

**Rows to publish**

| Area | Sort | section_key | Type | On production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 22 | `celebrity-brands` | content | Create |
| main | 24 | `celebrity-stats` | content | Create |
| main | 26 | `why-celebrity-marketing-works-in-the-uae` | content | Create |
| main | 28 | `celebrity-endorsement-services` | content | Create |
| main | 30 | `celebrities-we-work-with` | content | Create |
| main | 32 | `how-we-choose-a-celebrity` | content | Create |
| main | 34 | `how-we-run-your-celebrity-campaign` | content | Create |
| main | 36 | `celebrity-endorsement-contracts` | content | Create |
| main | 38 | `celebrity-endorsement-rules-uae` | content | Create |
| main | 40 | `celebrity-marketing-cost-in-dubai` | content | Create |
| main | 42 | `industries-for-celebrity-campaigns` | content | Create |
| main | 44 | `celebrity-case-studies` | content | Create |
| main | 46 | `why-brands-work-with-us-on-celebrity-campaigns` | content | Create |
| main | 48 | `what-our-clients-say` | content | Create |
| main | 50 | `celebrity-marketing-faqs` | faq | Create |
| main | 52 | `celebrity-quote-cta` | content | Create |
| after_main | 60 | `celebrity-marketing-schema` | script | Create |

Already identical on production (leave as is): `styles`.

**Hide** (`is_active=false`): `key-benefits-of-celebrity-marketing`, `clients`, `case-studies`, `why-choose-celebrity-marketing-dubai`, `how-we-collaborate-with-sports-personalities`, `faq`, `blogs`, `scripts` (it only holds the old `local-schema` include: left on, the page has two Service blocks).

**Page notes**
- **2026-12-01, owner's UX changes, on local and staging** (rows patched through the API on both; staging cache cleared; code `56e6493` live on staging, its `service-v2.min.css/js` identical to local). Rows: `celebrity-endorsement-services` is now a slider (`[data-sv2-carousel]`); `celebrities-we-work-with` is a talent roster (`.sv2-roster`); `how-we-choose-a-celebrity` is a vetting checklist (`.sv2-cel-vet`); `how-we-run-your-celebrity-campaign` has a full-width bottom paragraph (`.sv2-process--wide-foot`); `industries-for-celebrity-campaigns` is 8 tiles with one shared panel (`[data-sv2-reveal]`, hover / click / keyboard). Text, headings and links unchanged. Local: 271 tests passed, 1 skipped; layouts and interactions checked locally at 1440 / 900 / 390 px; on staging checked at 1440 px (blocks present, tile hover works, no sideways scroll). PageSpeed not re-measured. Production needs this code before these rows.
- No blog block: the brief's checklist said "Keep the current blog section at the bottom", but on 2026-11-30 the owner asked to remove it. Row `blogs` hidden on local and staging; the page ends with the final CTA.
- **Code it depends on:** the hub code and the case-study tables (section "Case studies from the database"); this page's `.sv2-cel-*` CSS; `config/v2.php` `fast_pages` and `clean_groups`; `v2_case_studies_named()` in `helpers.php`; the `cmFirst` option of `clients-marquee.blade.php`; `public/assets/img/celebrity-marketing/` (21 WebP files).
- The two case study cards find their cover and PDF by the names `Lenskart UAE` and `Dubai Duty Free` in `case_studies`: renaming or switching off either one in admin removes its card (rows are cached up to 1 hour: use Clear Cache).
- `clean_groups` also removes the 3D pieces from the Bollywood and Sports sub-pages. Their rows are unchanged (old copy).
- Owner's decision (2026-11-30): same hero as the outdoor pages. The brief's hero button "Get a Celebrity Shortlist" is replaced by the quote line; the final CTA keeps "Get a Shortlist" + WhatsApp.
- No snippet found locally; check production with `inspect_page`: after release the page needs one Service and one FAQPage with 9 questions.
- **Before release:** DMS to check the advertiser permit wording ("since 1 February 2026", UAE Media Council / National Media Authority) on nma.gov.ae. The brief's source note (Lexology) is not on the page.
- **Stand-in photos** (no real celebrity campaign photos yet), made from `public/assets/img/service-new/`: audience = `entertainment`; endorsements = `public-relations-pr-coverage`; ambassador = `entertainment-events`; social = `influencer-marketing`; appearances = `event-marketing`; ad films = `nano-influencer`; management = `content-marketing`. The hero keeps the old background (`service-new/celebrity-marketing`, a performer seen from behind: DMS to confirm it may be used).
- Testimonials = the shared review slider (`v2_reviews()`, none about celebrity campaigns) until the DMS team supplies its own.
- Facts checked 2026-11-30: DataReportal Digital 2025 UAE (11.3 million identities, 82.1% of adults on Instagram). The MEA table (4,344,008, about 4.34 million) was seen only through a search result: its own page does not print the table without scripts. The cost table figures are rounded mid-points of the ranges in the cost blog. The Lenskart UAE PDF shows 8.84% and, once, 8.39%; the page uses 8.84%.

## 12. Bollywood Celebrities: `/celebrity-marketing/bollywood-celebrities`

Service 24 (`bollywood-celebrities`, parent 4). URL, canonical and `services.name` ("Bollywood Celebrities") unchanged (no SQL beyond the shared `enquiries` columns). **Local and staging DB have the same rows and meta (2026-12-01); code `4bb2192` (page code first released as `a4c20c7`) is on staging. Staging is the production source.** The 8 old staging rows matched the old local rows before applying. Staging checked: title, description, one H1, one FAQPage with 6 questions, one Service block, 5 blog cards, 21 internal links and images load, no sideways scroll at 1440 and 390 px, empty-form errors show. The only console error seen was a third-party script (`js.clickrank.ai`) timing out. None of the blog WebP files below are on staging (cards use the originals).

> **2026-12-25 SEO brief + redesign (see RELEASED note below).** New meta title `Bollywood Celebrity Advertising & Endorsement in Dubai`, description `Bollywood celebrity advertising in Dubai and the UAE. See starting fees in AED, ad formats, usage rights, permits and how an endorsement deal works.` (upsert by URL). H1 and URL unchanged. Rows changed (by `section_key`): `hero` (intro text), `bollywood-short-answer` (H2 renamed, glass chips), `why-bollywood-works-in-the-uae` (H2 renamed + tourism paragraph linking the campaigns post), `bollywood-endorsement-formats` (bento, last card text), `bollywood-endorsement-cost` (3-column table, from AED figures, cost pills, cost-guide link), `how-we-book-a-bollywood-celebrity` (H2 "Booking a Bollywood Star for Your Ad, Step by Step"), `bollywood-contracts-and-uae-rules` (bento, National Media Authority bullet), `bollywood-expert-note` (dark quote band), `bollywood-celebrity-faqs` (13 Q, H2 "Bollywood Celebrity Advertising FAQs"; FAQPage comes from this row), `bollywood-guides` (4 cards, old 5 removed), sort orders 22-42. **New rows (Create on staging/production):** `bollywood-brands` (main, sort 21, copy of the hub logo row `celebrity-brands`), `bollywood-star-types` (main, sort 25, accordion) and `bollywood-launches-store-openings` (main, sort 33). **Code needed first:** `.sv2-bw-*` CSS block at the end of `service-v2.css` (+ `.min`, `min-manifest.json`); test `BollywoodCelebritiesPageTest` rewritten. **Files (git-ignored, copy by hand):** `public/storage/blogs/968261026030603.webp` (made from the `.jfif`; the Influencer vs Celebrity card uses it). Schema: Service/BreadcrumbList from the template, one FAQPage with the 13 Q&As (schema = visible text, tested).
> **STAGING SYNCED 2026-12-25 (code was already on staging):** all 15 active rows + `styles` synced by `section_key` from local (3 created: `bollywood-brands`, `bollywood-star-types`, `bollywood-launches-store-openings`), meta title/description upserted, staging cache cleared. Checked on staging: title, one H1, 13 FAQ questions, one FAQPage / Service / BreadcrumbList, new sections present, no visible "DMS", 4 internal links + cost/event/influencer posts answer 200. Staging backup of the old rows: scratchpad `staging-bollywood-backup.json` (that PC only). Banner card now uses the existing `.jfif` (fixed same day). **PRODUCTION LIVE 2026-12-25 (owner: "update prod"):** code was on `main` (`91ddd56`); the same 15 rows + `styles` synced by `section_key` through `https://datamysite.com/api/v1` (3 created), meta upserted, `purge_cache` run. Checked live: 200, title, canonical, one H1, 13 FAQ questions, one FAQPage / Service / BreadcrumbList, new sections present, no visible "DMS", linked posts 200. Production backup of the old rows: scratchpad `prod-bollywood-backup.json` (that PC only). Banner card fixed 2026-12-25: all three DBs now use the existing `968261026030603.jfif` (no file copy needed). Still open: create the redirects of the 4 old Bollywood blogs; check production admin snippets show no second FAQPage (none seen: 1 FAQPage).
> **Design review 2026-12-25 (local):** rules section is now data rows + dark permit panel (no second bento), formats 3+2 with no tall empty card, one-shot reveals on chips/cards/rows, tighter section padding, star-types accordion 340 px; reviews row `what-our-clients-say` moved to sort 37 (between FAQ and guides); `config/v2.php` `quiet_marquee` now lists `bollywood-celebrities` (code, deploy with the CSS); rows `bollywood-star-types`, `bollywood-brands`, `bollywood-launches-store-openings` are new on staging/production.
> Open items: (1) the brief's post "Bollywood Celebrity Campaigns: 10 Indian Ads That Worked" is not in any database; per the owner the link and first card use `/indian-film-influence-bollywood-celebrity-campaigns-today` with the brief's title; (2) prices are written "from AED ..." as in the brief, not "approx."; (3) the 4 old blogs (Working with..., Impact of..., Reach the Indian market..., Star appeal...) are only removed from this page: the redirects to this page still have to be created (Redirects admin / MCP `upsert_redirect`); (4) fee wording now matches the hub, but `/celebrity-marketing/sport-personalities` still quotes other fees; (5) check the National Media Authority wording on nma.gov.ae before release.

**Meta title:** Bollywood Celebrity Ads in Dubai | Book a Star | DataMySite
**Meta description:** Book Bollywood stars for ads and brand endorsements in Dubai and the UAE. See AED fee tiers, usage rights, UAE permits and how a deal comes together.

**Rows to publish**

| Area | Sort | section_key | Type | On production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 22 | `bollywood-short-answer` | content | Create |
| main | 24 | `why-bollywood-works-in-the-uae` | content | Create |
| main | 26 | `bollywood-endorsement-formats` | content | Create |
| main | 28 | `bollywood-endorsement-cost` | content | Create |
| main | 30 | `how-we-book-a-bollywood-celebrity` | content | Create |
| main | 32 | `bollywood-contracts-and-uae-rules` | content | Create |
| main | 34 | `bollywood-expert-note` | content | Create |
| main | 36 | `bollywood-celebrity-faqs` | faq | Create |
| main | 38 | `bollywood-guides` | content | Create |
| main | 40 | `bollywood-quote-cta` | content | Create |

Already there (leave as is): `styles`.

**Hide** (`is_active=false`): `why-uae-businesses-trust-bollywood-celebrities`, `clients`, `case-studies`, `contact-us-for-premium-celebrity-partnerships`, `blogs`, `faq`.

**Page notes**
- **Code it depends on:** the hub and `/celebrity-marketing` code, plus this page's `.sv2-cel-answer` / `.sv2-bw-*` / `.sv2-process--six` CSS and `fast_pages` entry.
- **Later edits (2026-12-01, owner), on local and staging:** `bollywood-endorsement-cost` lost the footnote under the fee table (with it the Business Standard and exchange4media links, the conversion rate and the "star's fee only" line); `bollywood-guides` is now a slider (`[data-sv2-carousel]`, no auto-play). The `hero` quote line now starts "Check a Star's Availability →" instead of "Get a Quote in 60 Minutes →", as plain text with no click (owner). Applied to staging the same day (rows `hero`, `bollywood-endorsement-cost`, `bollywood-guides`; code `4bb2192`, staging CSS and manifest identical to local). Checked on staging at 1440 and 390 px: footnote gone, slider arrows reach all 5 cards and back, no sideways scroll. Production needs the new `service-v2.css` / `.min.css` / `min-manifest.json` first.
- No logo strip, testimonials or case studies (not in the brief). Service JSON-LD comes from the template. No local snippets; check production with `inspect_page`.
- Hero: quote line instead of the brief's two buttons (owner's standing rule). Hero photo: crowd only, `service-new/entertainment` (owner, 2026-12-01). The section photo is the stand-in `brand-ambassador-programmes-dubai`.
- Related guides (row `bollywood-guides`): normal blog cards with "See All Blogs" (owner, 2026-12-01). The cards use the posts' own banners, which show real stars: the owner chose this over the brief's "no star photos" rule. Excerpt, author and date are fixed text in the row (copied from the posts).
- **Blog banner WebP files (git-ignored, copy by hand to `public/storage/blogs/`):** `195080325032325.webp`, `195080325032325-w480.webp`, `196080325032455.webp`, `196080325032455-w480.webp`, `196080325032455-w960.webp`, `127270225111918.webp`, `127270225111918-w480.webp`, `127270225111918-w960.webp`, plus `28120225094903.webp` and `28120225094903-w480.webp` if missing. Without them the cards use the originals (one is an 822 KB PNG). Banner `670161225021934.avif` is used as it is. Check the originals exist on each server, and that its blogs table has the same banner names.
- Source links (URLs from the owner, 2026-12-01): IIFA home page, `https://uaemc.gov.ae` for the UAE Media Council. MEA as on the hub. WAM has no link.
- No contact link in the final CTA text (owner, 2026-12-01); header and footer link the contact page.
- **Confirm before release:**
  - "Yas Island filled up both times": a 2024 report says the awards night sold out; nothing found for 2022. IIFA was also held in Abu Dhabi in 2023.
  - The linked Council home page does not state the permit rule. Its permit page (`https://www.nma.gov.ae/en/who-we-are/initiatives/advertiser-permit`) supports the paid-or-unpaid rule and the visitor permit (up to 3 months, extendable by a similar period), but not the 1 February 2026 date (Gulf News does) or the decree number.
  - Bollywood fees differ across the site: `/celebrity-marketing` says avg. AED 1,000,000; the linked cost guide says AED 350,000 to 2,000,000+; this page says AED 800,000 / 2,500,000.
  - `/celebrity-marketing` says visiting stars usually work under a local agency's permit; this page says they need a Visitor Advertiser Permit.
  - The final CTA promises a reply in two working days; the hero line, hero form and quote popup say 60 minutes.

**Owner changes, 2026-12-01 (local; on staging and production since release 2, 2026-12-01):** row `bollywood-endorsement-cost`: everything between the H2 and the table is gone (rate card intro, six fee factors, "Average Endorsement Fees by Tier (AED)" subheading), the "Reported fee in India" column is gone and the AED cells say "approx." instead of "about"; row `bollywood-contracts-and-uae-rules`: "UAE Media Council" is plain text (so the permit rule has no source link). The section 3 image stays until the owner sends a new one. Still saying "Reported fees average about ...": the first FAQ (page and schema).

## 13. Sports Personalities: `/celebrity-marketing/sport-personalities`

> **2026-12-25 SEO brief + redesign (LOCAL ONLY; staging and production still on the 2026-12-01 version).** New meta title `Athlete & Sports Celebrity Endorsements in Dubai, UAE`, description `Athlete endorsement in the UAE: cricketers, footballers, fighters and drivers for ads, launches and events. See fees in AED, formats, contracts and permits.` (upsert by URL). H1/URL unchanged. Rows changed by `section_key`: `hero` (intro), `why-sports-personalities-work-in-the-uae` (H2 renamed, WPP 87% paragraph, Kantar source link), `matching-sport-to-audience` (link sentence), `athlete-endorsement-cost` (lead line + AED 20,000 / 50,000 stat cards + 2-column 7-row table, cost link), `how-we-sign-an-athlete` (visible H2 "How We Run an Athlete Campaign"), `athlete-endorsement-rules-uae` (data rows + dark permit panel, National Media Authority wording), `sports-celebrity-faqs` (13 Q, H2 "Athlete Endorsement FAQs"; FAQPage comes from this row), `sports-guides` (4 cards). **New rows (Create on staging/production):** `sports-brands` (sort 21, copy of `bollywood-brands`) and `sports-launches-corporate-events` (sort 37). Reviews row `what-our-clients-say` and `sports-guides` sort 42/43. **Code needed first:** `.sv2-sp-*` block at the end of `service-v2.css` (+ `.min`, `min-manifest.json`); test `SportPersonalitiesPageTest` rewritten. Prices keep the brief wording ("from AED", "reported"), not "approx." (owner, 2026-12-25). **RELEASED 2026-12-25 (owner: "update db" = staging and production):** code was already on `staging` and `main` (`10807fc`; CSS, min files, manifest and guide images live on both hosts). The 13 changed rows (11 updated; `sports-brands` and `sports-launches-corporate-events` created) and the meta were synced by `section_key` through each host API (scratchpad `sync.php`; dry run first: the same 13 changes on both, no remote-only rows). Staging cache cleared, production `purge_cache`. Checked on both: title, one H1, 13 FAQ questions, one FAQPage / Service / BreadcrumbList, one table (the fee table), no visible "DMS", no placeholders; production `inspect_page` 200. Old rows saved in scratchpad `backup-staging-sports-*.json` and `backup-production-sports-*.json` (that PC only). Post 795 on live already has the H1 "How to Choose the Right Athlete for Your Brand in the UAE". Still open: redirect of `/athletic-influence-growth-sports-celebrity-marketing` (still answers 200), confirm 87% vs the Outlook headline 89%. **UX pass 2026-12-25 (local; same words, new presentation; rows `sports-short-answer`, `why-sports-...`, `matching-sport-to-audience`, `sports-marketing-formats`, `athlete-contracts` rebuilt, `athlete-endorsement-rules-uae` row spacing):** signing section = text + 3 glass fact chips (Bollywood `.sv2-bw-answer` pattern, the stock photo is gone); why section = 3 key-figure tiles; sport table brands as chips; formats = icon bento (`.sv2-ad-bento`, 3 x 2); contract points = 5 risk tiles (`.sv2-sp-risks`); rules rows centred. CSS `.sv2-sp-*` at the end of `service-v2.css`. **Links resolved 2026-12-25 (owner):** Kantar = `https://www.kantar.com/uki/inspiration/sport-leisure/how-to-get-that-winning-feeling-with-sports-stars-in-marketing`; WPP Media report stays plain text (no URL given). "How to Choose the Right Athlete..." = existing post 795 `/sports-personality-endorsements-uae-dubai` (card keeps its image, excerpt and date; check that its title on live matches). "What Is Celebrity Marketing?" = existing post 194 `/enhance-your-brand-image-celebrity-marketing-solutions-now` (card image `public/assets/img/sport-personalities/guide-what-is-celebrity-marketing-w480/w720.webp`, in Git, made from the post banner; excerpt and date copied from the post). **Staging/production still need:** the CSS + images deployed first, then the rows. Redirect of the old post `/athletic-influence-growth-sports-celebrity-marketing` still to create; guide cards for posts 795 and 198 are gone from this page only.

Service 23 (`sport-personalities`, parent 4). URL, canonical and `services.name` unchanged (no SQL beyond the shared `enquiries` columns; the local name ends with a space, older data, left as it is). **Local and staging DB have the same rows and meta (2026-12-01, compared through the API: 0 differences); staging has the pushed code `dd3d1ac`'s images and CSS. Staging is the production source. Production: pending.** Row ids differ per server: match by `section_key`. Staging page checked at 1440 and 390 px: title, one H1, one FAQPage with 6 questions, one Service, 4 slider cards, the 4 guide posts answer 200, `noindex, nofollow`, no broken images or sideways scroll. PageSpeed on staging, 3 runs: mobile 96 / 97 / 96 (FCP 1.4, LCP 2.1-2.4 s, TBT 0-90 ms, CLS 0, SI 4.4 / 2.7 / 3.9 s: two runs over the 3.4 s limit, filmstrip not checked), desktop 98 / 88 / 99 (LCP 0.3-0.6 s, TBT 0 / 240 / 0 ms, SI 1.5 / 1.9 / 1.1 s), accessibility 97, best practices 100, SEO 69 (expected: noindex).

**PageSpeed fixes (same day, code `1a1cafd`, two rows `sports-guides` and `why-sports-personalities-work-in-the-uae` patched on staging, cache cleared; the figures above are from before):** `₹` removed from the latin-ext font range (it alone downloaded a 43 KB font, on every page that shows it), phone hero photo 66 -> 48 KB, guide card images moved into Git with width/height and `srcset`, track photo `sizes` corrected, quote name `#b8302a`. Four runs after: mobile 97 / 97 / 98 / 97 (FCP 1.4, LCP 2.0-2.2 s, TBT 0, CLS 0, SI 3.8 / 3.7 / 3.1 / 3.9 s), desktop 98-99 (LCP 0.4-0.6 s, TBT 0-30 ms, SI 1.3 / 1.6 / 1.2 / 1.3 s), accessibility 100, best practices 100, SEO 69 (noindex). **Speed Index is still often over the limit** (mobile 3.3, desktop 1.2). The one filmstrip checked (before the fixes) showed the finished first screen in one paint. Left on purpose: render-blocking and unused CSS (critical-CSS mode measured worse).

**Meta title:** Sports Celebrity Endorsements in Dubai | DataMySite
**Meta description:** Sign athletes for ads, endorsements and event appearances in Dubai and the UAE. Sports that suit your brand, AED fee tiers, contracts and UAE permits.

**Rows to publish**

| Area | Sort | section_key | Type | On staging / production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 22 | `sports-short-answer` | content | Create |
| main | 24 | `why-sports-personalities-work-in-the-uae` | content | Create |
| main | 26 | `matching-sport-to-audience` | content | Create |
| main | 28 | `sports-marketing-formats` | content | Create |
| main | 30 | `athlete-endorsement-cost` | content | Create |
| main | 32 | `how-we-sign-an-athlete` | content | Create |
| main | 34 | `athlete-contracts` | content | Create |
| main | 36 | `athlete-endorsement-rules-uae` | content | Create |
| main | 38 | `sports-expert-note` | content | Create |
| main | 40 | `sports-celebrity-faqs` | faq | Create |
| main | 42 | `sports-guides` | content | Create |
| main | 44 | `sports-quote-cta` | content | Create |

Already there (leave as is): `styles`.

**Hide** (`is_active=false`): `why-partner-with-athletes`, `clients`, `case-studies`, `making-sports-marketing-work-for-you`, `blogs`, `faq`.

**Page notes**
- **Code it depends on:** the hub, `/celebrity-marketing` and Bollywood code, plus this page's `fast_pages` entry (no new CSS; it reuses `.sv2-cel-*`, `.sv2-bw-*`, `.sv2-compare-table`, `.sv2-process--six`). Test: `tests/Feature/Seo/SportPersonalitiesPageTest.php`.
- No logo strip, testimonials or case studies (not in the copy). Service JSON-LD comes from the template. No local snippets; check production with `inspect_page`: one Service and one FAQPage with 6 questions.
- Hero: a quote line instead of the copy's two buttons (owner's standing rule). Its text is "Find an Athlete for Your Brand" (plain text, then the WhatsApp link) instead of "Get a Quote in 60 Minutes" (owner, 2026-12-01, this page only).
- Section 3 photo: `celebrity-marketing/sports-running-track-dubai-w480/720/960.webp` (in Git). Cropped from a CC0 photo by Marvin Ronsdorf, <https://commons.wikimedia.org/wiki/File:Berlin,_Deutschland_(Unsplash_sX9_SHIqH4w).jpg>. It shows a track in Berlin, not Dubai: replace it with a DMS photo when there is one.
- Related guides: a slider (the Bollywood guides markup, `[data-sv2-carousel]`, arrows and "See All Blogs"; owner, 2026-12-01) with the posts' own banners, card titles from the copy. Excerpt, author and date are fixed text in the row. Needs the `.sv2-guides` slider CSS in `service-v2.css`.
- **Guide card images:** `public/assets/img/sport-personalities/guide-*-w480/w720.webp` are in Git (copies of the four post banners), so **no blog files need copying for this page**. If a post's banner changes, remake its two copies. (The blog posts themselves still use their own banners.)
- **Confirm before release:**
  - **Hero photo** (kept by the owner, 2026-12-01): the Indian cricket team, recognisable players in team kit with sponsor logos. The page itself says kit and logos need permission. Confirm the rights or replace it.
  - **Guide banners:** post 198 shows Messi, LeBron, Iverson and Ronaldo with Adidas, Nike and Reebok logos; post 795 shows a named boxer, looks AI-generated and has a sparkle watermark.
  - **No source links** (owner, 2026-12-01), although the copy's checklist expects external source links in new tabs.
  - Kantar: the figures were found only as a quote in an LBB Online article about two years old (`https://lbbonline.com/news/why-athletes-are-champion-influencers`: global TV ads; the film stars' 62% was 2019). The search did not confirm "using athletes more than ever" or the digital part of "TV and digital".
  - India market: search summaries of WPP Media's "Sporting Nation" report give ₹1,350 crore for 2025 and cricket 87% of endorsement value; the page says "almost 90%". The report page was not opened.
  - Fees: the AED averages are the midpoints of the ranges (cricketers at about ₹25.3 to AED 1); the page names no fee source or conversion date. The linked cost guide (post 912) gives global A-list sport, music and film names AED 1,000,000 to several million; this page says "On request".
  - Permit wording: this page says "UAE Media Council" and that a visiting athlete needs a Visitor Advertiser Permit; `/celebrity-marketing` says "now the National Media Authority" and that visiting stars usually work under a local agency's permit.
  - The final CTA promises a reply in two working days; the hero line, hero form and quote popup say 60 minutes.

**Owner changes, 2026-12-01 (local and staging; applied to staging through the API the same day, cache cleared, all rows of the page then compared with local: 0 differences, so staging is the production source again):** row `sports-short-answer` is no longer an answer box: it is a light text + picture split (`.sv2-agency.sv2-sp-signing`, picture on the right; new CSS in `service-v2.css`; images `public/assets/img/sport-personalities/athlete-signing-teamwork-w480/720/960.webp`, in Git, cropped from the project's `service-new/corporate.jpg` (the owner tried a new picture the same day and kept this one: the new one looked too AI generated)). Row `athlete-endorsement-cost`: everything between the H2 and the table is gone (intro line, six fee factors, "Average Fees by Tier (AED)" subheading). **Production order:** deploy the code and images first, then publish the rows.

## 14. PR Agency: `/public-relations-pr-coverage`

Service 3 (`public-relations-pr-coverage`). URL and canonical unchanged. **Local and staging DB have the same rows and meta (2026-12-04, all 36 rows compared through the API: 0 differences); code `c4614f6` is live on staging. Staging is the production source.** **Live on production since 2026-12-04 (see "Release 3").** `services.name` of ids 3 and 21 is correct on staging and production (read through the API). Old staging rows and meta were saved first to `d:\xampp\htdocs\datamysite-release-backup\2026-12-04-staging-pr\` (that PC only). Staging checked: title, one H1, 11 FAQs, one FAQPage, 4 case studies, 35 outlet tiles, 3 blog cards, the 4 sub pages answer 200, no broken images or sideways scroll at 1440 px, none sideways at 390 px. PageSpeed on staging, 3 runs: mobile 97 / 98 / 97 (FCP 1.4, LCP 2.1 s, TBT 0-50 ms, CLS 0, SI 4.0 / 3.5 / 4.1 s: **over the 3.3 s limit in all three**, filmstrip not checked), desktop 99 / 98 / 99 (LCP 0.4-0.5 s, TBT 0-20 ms, SI 1.2 / 1.5 / 1.2 s), accessibility and best practices 100, SEO 69 (expected: noindex). Row ids differ per server: match by `section_key`.

**Meta title:** PR Agency in Dubai | Media Coverage in UAE Publications
**Meta description:** DataMySite is a PR agency in Dubai placing brands in Forbes Middle East, Gulf News, Khaleej Times and 30+ outlets. Get a free PR plan in 60 minutes.

**SQL (no API for `services.name`)**
```sql
UPDATE services SET name='Public Relations' WHERE id=3 AND slug='public-relations-pr-coverage';
UPDATE services SET name='Khaleej Times' WHERE id=21 AND slug='khaleej-time';
```
The first changes the breadcrumb ("Home / Public Relations"), the header menu heading and the form's service value.

**Rows to publish**

| Area | Sort | section_key | Type | On staging / production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 24 | `pr-stats` | content | Create |
| main | 26 | `pr-intro` | content | Create |
| main | 28 | `pr-publications` | content | Create |
| main | 30 | `pr-services` | content | Create |
| main | 32 | `pr-industries` | content | Create |
| main | 34 | `pr-featured-in` | content | Create |
| main | 36 | `pr-results` | content | Create |
| main | 38 | `pr-process` | content | Create |
| main | 39 | `pr-team` | content | Create (holds the quote popup) |
| main | 40 | `pr-why` | content | Create |
| main | 42 | `pr-uae-coverage` | content | Create |
| main | 44 | `pr-cost` | content | Create |
| main | 46 | `what-our-clients-say` | content | Create |
| main | 48 | `brands-we-work-with` | content | Create |
| main | 50 | `pr-faqs` | faq | Create |
| main | 52 | `pr-quote-cta` | content | Create |
| main | 54 | `blogs` | blogs | Update `sort_order` only |
| main | 56 | `pr-related-reading` | content | Create |
| after_main | 60 | `pr-service-schema` | script | Create |

Already there (leave as is): `styles`.

**Hide** (`is_active=false`): `schema-service`, `pr-guides`, `public-relations-pr-coverage`, `get-featured-in-uae-s-most-trusted-publications`, `available-publications`, `clients`, `case-studies`, `our-public-relations-pr-coverage-services`, `the-impact-of-public-relations-pr-coverage`, `why-choose-datamysite-for-public-relations-pr-coverage`, `pr-agency-services-beyond-coverage`, `what-a-pr-retainer-in-dubai-costs`, `outlets-we-work-with`, `faq`, `scripts`.

**Page notes**
- **Code it depends on:** the hub and celebrity code, the case-study tables, this page's `.sv2-pr-*` CSS in `service-v2.css`, `config/v2.php` `fast_pages` and `clean_groups` (also removes the 3D pieces from the 4 publication sub pages), `public/assets/img/pr/` (4 icon WebPs). Test: `tests/Feature/Seo/PrCoveragePageTest.php`.
- Logo grid = table `media_publications` (each server's own; files `public/publications/`) plus five text-only tiles written in row `pr-featured-in` (Arabian News, Arabian Business, Campaign Middle East, Communicate, Zawya: no logo files).
- Case studies = `v2_case_studies_named(['Century Financial','SKIN111','Dubai Duty Free','Aswaaq'])` (owner's choice, 2026-12-04): cover, name, PDF link. Renaming or switching one off in admin removes its card.
- Hero: quote line instead of buttons (owner's standing rule), same as the other pages: "Get a Free PR Plan in 60 Minutes →" is plain text with no link (owner, 2026-12-04), then the WhatsApp link. The quote popup has no budget list (its fixed options start at "Under AED 20,000").
- Stand-in photos: intro = `service-new/content-marketing`; Arabian News card = `al-khail-road-dubai` (the old `service-new/arabian-news` image carries an **"arab news" masthead, a different publication**; it is still the hero of the Arabian News sub page); UAE section = `outdoor-advertising-skyline`. Services: 4 icons for 6 cards.
- Reviews = the shared list `v2_reviews()` (mostly not about PR).
- **Before release:** check the live page with `inspect_page` for admin snippets: it must have one Service and one FAQPage with 11 questions.
- **Confirm before release:** 1,000+ features, since 2021, 60-minute reply, 2M+ / 1.8M+ monthly readers; price averages (the linked cost guide gives ranges). `/luxury-pr-agency-...` and the best-agencies post must be published on the server.

**PageSpeed round, 2026-12-04 (code `116239f` and the three rows live on staging; all 36 rows identical to local):** owner's UI report: mobile SI 4.1, desktop 1.9. Rows `pr-intro`, `pr-publications` (new `-w720` in `srcset`) and `pr-services` (56 px icons, `srcset` 2x). **Deploy the files first** (`service-new/{content-marketing,forbes,gulf-news,khaleej-time}-w720.webp`, `img/pr/pr-icon*-w56.webp`, recompressed `content-marketing-w960` / `khaleej-time-w960` / `pr-icon*`, `service-v2.js` + `.min` + manifest), **then update those three rows.** `service-v2.js`: "See More" lists are measured only near the screen (was a forced reflow at start-up). Left as is: render-blocking CSS and unused CSS (the critical/async CSS mode measured worse). Mobile filmstrip: finished first screen in one paint at about 2.6 s. After the rows, 3 runs: mobile 97 / 96 / 97 (FCP 1.4, LCP 2.1 s, TBT 0-50 ms, CLS 0, SI 3.8 / 4.1 / 3.7 s), desktop 97 / 93 / 98 (LCP 0.4 s, TBT 100 / 160 / 60 ms, SI 1.6 / 1.9 / 1.6 s): the image notice is gone, **Speed Index is still over the limits**. Follow-up (in `c5422e0`, live): the side-decoration pass on text-only pages no longer measures every element (`buildMarks` in `service-v2.js`, 34 ms of forced reflow on desktop).

**Owner UX changes, 2026-12-04, after the release: local, staging and production DB (the four rows are identical, compared through the API; production: see "Release 4").** Code `7dce897` is live on staging (CSS compared with local). Old staging rows were saved first to `d:\xampp\htdocs\datamysite-release-backup\2026-12-04-staging-pr-ux\` (that PC only). Staging checked at 1440 and 390 px: order, 2021 box, 12 icons, slider, no broken images or sideways scroll. PageSpeed on staging after the rows, 3 runs: mobile 97 / 97 / 97 (FCP 1.4, LCP 2.1 / 1.8 / 2.1 s, TBT 0 / 120 / 70 ms, CLS 0-0.001, SI 4.1 / 3.7 / 3.8 s: **still over the limit, same range as before the change**), desktop 93 / 95 / 99 (LCP 0.4-0.5 s, TBT 140 / 10 / 0 ms, SI 2.1 / 2.3 / 1.1 s: two over the 1.2 s limit; before the change 1.6-1.9 s), accessibility and best practices 100, SEO 69 (noindex).
- `brands-we-work-with`: `sort_order` 48 → 22 (right after the hero).
- `pr-stats`: the 2021 box has the layout of the other three (number on top), label "Placing UAE coverage" (no "since"); no `data-count` (it would print "2,021"). Class `sv2-pr-since` and its CSS are gone.
- `pr-industries`: one icon per `li` (icons from `bi-v2.css`), tiles in the look of the celebrity industry tiles, 6 / 4 / 2 columns, no text panel (owner).
- `pr-results`: the large case-study slider (`section#hv2-cases`, driven by `home-v2.js`) with the same four picks. Rows may not add `@php` blocks through the API, so the list is written twice in the row.
- **Order:** deploy the code first (`service-v2.css` + `.min` + manifest, test), then copy these four rows by `section_key` (the first needs `sort_order` only) and clear the cache.

## 15. Transit Media: `/transit-media`

Service 7 (`transit-media`). URL and canonical unchanged. Built 2026-12-07 on local, then applied to the staging DB (commit `a7390fa` on branch `staging`; rows matched by `section_key`; cache cleared; staging checked: H1, trust strip, 15 FAQs in one FAQPage, 22 active rows). **Production: not touched yet**; production still shows the old copy.

**Meta:** unchanged (title "Transit Advertising Dubai: Metro, Taxi, Bus & Airport Media", 59 characters; description 156 characters).

**services.name:** kept as the owner asked ("Transit Media Advertising in Dubai and the UAE" on production). Local shows "Transit Media" (local only; not synced). No SQL.

**Rows (local, applied through `/api/v1`; match by `section_key`):**

| Area | Sort | section_key | Type | Notes |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update: new H1 and intro; quote line (no link) then WhatsApp |
| main | 22 | `transit-trust` | content | Create: trust strip as a micro-bento grid (`section.sv2-tb`, 6 verbatim copy strings, no headings; 2026-12-07) |
| main | 21 | `brands-we-work-with` | content | Create: logo marquee copied from the PR page; right after the hero (owner, 2026-12-07) |
| main | 24 | `transit-what-is` | content | Create: text + YouTube embed (same video id as the old page) |
| main | 26 | `transit-numbers` | content | Create: ridership table + sources |
| main | 28 | `transit-why-works` | content | Create |
| main | 30 | `transit-services` | content | Create: 8 cards with "Best for" and links; sub page text links under the taxi, bus, metro, airport and airline cards |
| main | 32 | `transit-costs` | content | Create: price table (12 formats) + "what changes the price" + quote button |
| main | 34 | `transit-audience` | content | Create: audience table |
| main | 36 | `transit-areas` | content | Create: areas table |
| main | 38 | `transit-uae` | content | Create: links to Abu Dhabi taxi and Sharjah Airport |
| main | 40 | `transit-industries` | content | Create: 7 tiles (`ul.sv2-pr-ind`) |
| main | 42 | `transit-rta-rules` | content | Create |
| main | 44 | `transit-process` | content | Create: six steps (`sv2-process--six`) |
| main | 46 | `transit-results` | content | Create: case-study slider `v2_case_studies()` (service-linked, 4 random fill-ins until links are added) |
| main | 48 | `transit-why-dms` | content | Create: "why us" list, Abhishek quote, quote modal `#sv2-quote-modal` |
| main | 50 | `what-our-clients-say` | content | Create: shared review slider (owner decision); heading "What our clients say" |
| main | 52 | `transit-faqs` | faq | Create: 15 questions, one FAQPage |
| main | 54 | `transit-quote-cta` | content | Create: closing CTA, quote modal + WhatsApp |
| main | 56 | `blogs` | blogs | Update `sort_order` only (120 -> 56); content still shows category 10, not checked (see open items) |
| after_main | 60 | `transit-service-schema` | script | Create: Service JSON-LD, areaServed UAE / Dubai / Abu Dhabi / Sharjah / Ajman |

Already there (left as is): `styles`.

**Hide** (`is_active=false`, never deleted): `schema-service`, `transit-advertising-guides`, `about-transit-media`, `clients`, `case-studies`, `why-transit-media-advertising-in-dubai-is-a-strategic-advant`, `who-benefits-most-from-transit-advertising-in-dubai`, `our-transit-media-advertising-services`, `how-we-plan-and-execute-your-transit-media-campaign`, `captive-audiences-zero-scroll-past`, `faq`, `scripts` (the old `local-schema` include; replaced by the Service row).

**Code it depends on:** `config/v2.php` `fast_pages` and `clean_groups` += `transit-media` (clean_groups also removes the 3D pieces from the transit sub pages, as the owner's standing rule asks for rebuilt groups; check the sub pages visually). `tests/Feature/Seo/TransitMediaPageTest.php` (new); `RewrittenPagesPerfTest` PAGES += `/transit-media`. No new CSS: the blocks reuse existing classes.

**Owner UX changes, 2026-12-07 (local DB + code):** `transit-services` is now the `/outdoor-advertising` format carousel (`.sv2-formats`, photo from `service-new/<format>-w480/w960/w1440.webp`, one button to the format page, no sub page links) with "Best for" tag pills (`ul.sv2-format-tags`, new CSS in `service-v2.css`); `transit-industries` uses the celebrity industry tiles (`.sv2-ind [data-sv2-reveal]`); `transit-process` has no `hv2-step-link` lines (they break the 3-column six-step grid, as on the Bollywood page); `transit-why-dms` is the celebrity planner block (`sv2-planner sv2-planner--cta`, H2 + list + quote) right after the case studies and still holds the quote modal (new CSS: left-aligned list inside `.sv2-planner-copy`); `transit-quote-cta` matches the celebrity CTA (eyebrow, one paragraph, no list). Checked with the headless browser at 1440 and 390 px. **Deploy order:** `service-v2.css` + `.min` + manifest first, then the five rows.

**Image re-encoded (2026-12-07):** `public/assets/img/service-new/taxi-advertising-w1440.webp` 216 -> 156 KB (quality 0.5 from `taxi-advertising.jpg`, same 1440x851 size), so the carousel stays under the 175 KB image budget (`RewrittenPagesPerfTest`). Deploy this file with the code; the template adds `?v=<filemtime>`, so no row edit is needed. The original is backed up in the scratchpad (`transit/backup-local/`).

**Owner UX changes, second round (2026-12-07, local DB + code):** `transit-process` uses the new `sv2-process--six-line` (six steps in one row on desktop with five connector lines, like the other service pages; lines hidden below 992 px as everywhere; the 3 x 2 `sv2-process--six` of the Bollywood page is unchanged); `transit-why-dms` section padding reduced to clamp(44px, 5vw, 72px) (`.sv2-legacy > section.sv2-transit-why-dms` in `service-v2.css`); `brands-we-work-with` moved to sort 21, right after the hero. Checked in the headless browser at 1440 and 390 px.

**Trust strip redesign (2026-12-07, local DB + code):** row `transit-trust` is a micro-bento grid (`section.sv2-tb[aria-label="Key Credentials and Reach"]`, CSS `.sv2-tb-*` in `service-v2.css`): dark anchor tile "802.1M riders in 2025 (RTA)" over two rows, then 95.2M DXB / 5.0 Google (gold stars) / emirates (pin), and RTA approved formats (2 columns) + Permits handled for you; 2 columns on tablet and phone. Only the six copy strings, verbatim (numbers styled with spans; text content unchanged); shield and document icons are inline SVG because they are not in the `bi-v2.css` subset. Placed after the logo strip (owner chose: hero, logos, trust strip; no overlap with the hero). Desktop height 276 px with padding. Site green token `#0b3d2e` used instead of the brief's #063B27 (same brand colour as every other page). Test: `TransitMediaPageTest::test_trust_strip_has_only_the_six_copy_strings`.

**Trust strip motion (2026-12-07, local DB + code):** tiles use the shared `[data-reveal="up"]` stagger (the shared reveal blur stays); inside each tile the number rises a beat later, icons pop, the five stars pop one by one, the two check marks draw (`path.sv2-tb-tick`, `pathLength=1`), the dark tile gets one light sweep. One-shot, transform/opacity/stroke-offset only, nothing endless, off with prefers-reduced-motion; hover lifts a tile 3 px. Text is never changed (the six strings stay verbatim). Measured locally: everything settles about 1.6 s after the strip scrolls into view.

**Trust strip hover highlights (2026-12-07):** on hover (mouse devices only) a tile shows a coral accent bar on its left edge, a marker sweep under its figure (`.sv2-tb-num::after`), and the stars pulse once; each runs once per hover and is off with reduced motion. The figure is a block with `width: max-content` so the label stays on its own line.

**PageSpeed round (2026-12-07; owner UI report on staging: mobile SI 4.1 s, desktop SI 1.9 s; code only, no row changes):** (1) quiet logo marquee on this page only (`config/v2.php` `quiet_marquee`, template class `sv2-quiet-mq`): logos still and lazy, no flip-in, until the page goes live (first scroll / touch / click / key, or 8 s; `.sv2-live` from `service-v2.js`); logo requests in the first 4 s on a phone, no interaction: 44 -> 6-11. (2) `service-v2.js` reads each DB row's tone (dark / light marks) when the row comes near the screen, not the whole page at start-up (the 126 ms forced reflow); marks checked identical on 5 pages. (3) no `window.innerWidth` read at start-up. (4) YouTube facade thumbnail self-hosted: `public/assets/img/video/Slt71QddNGc.webp` (19.7 KB vs 33.9 KB JPG, cached a year; JPG source kept). Local trace (4x CPU, phone): the remaining layout time is mostly the web fonts swapping after first paint (two full-page relayouts of this long page); left for an owner decision (`font-display: optional` for body text). **Deploy:** `config/v2.php`, `services-v2/page.blade.php`, `service-v2.css/js`, `home-v2.js`, their `.min` + manifest, `public/assets/img/video/`; then the owner re-runs PageSpeed.

**Follow-up (2026-12-07, owner UI report after the deploy: SI 4.1 -> 3.6 s, accessibility 97):** the contrast failures (process heading words, "why us" list, testimonials heading) came from the lazy tone pass: Lighthouse does not scroll, so dark rows far below were never marked and kept dark text. `service-v2.js` now also tones the remaining rows after load, one row per idle callback. Checked at phone size without scrolling: all 26 dark marks present (same set as before the round), contrast 12-15:1 on the flagged elements. **Deploy** `service-v2.js` + `.min` + manifest again.

**Owner change (2026-12-07):** row `transit-what-is` is side by side: text left, video right (`.sv2-agency` + `.sv2-sp-signing`, video frame `aspect-ratio:16/9` inline; stacks on phones). Synced to staging and production on 2026-12-08 (Release 7).

**Owner UX round 3 (2026-12-07):** trust strip removed (`transit-trust` hidden); "Dubai transit in numbers" is now the only table; costs = six price cards by vehicle labelled "Approx. AED per month" (no usual minimum) + "What changes the price" cards + closing band (`.sv2-tr-price*`); audience = 7 cards with format pills + the "Moving or fixed?" note (`.sv2-tr-aud*`); areas = the /outdoor-advertising map block (`[data-sv2-locations]`, 11 markers; photos for 7 areas reused from existing billboard/hoarding/wallscape files; text-only for DIFC, Palm Jumeirah, Al Barsha and MoE, Silicon Oasis and Academic City: **open item, photos**); industries + "Healthcare and pharmaceuticals", no trailing full stops; "why us" = full-width two columns (points 2 x 2, quote card with the plan button; `.sv2-tr-why*`). Synced to staging and production on 2026-12-08 (Release 7). `TransitMediaPageTest` covers the layout.

**Published 2026-12-08:** the latest rows and code are on staging and production; cache purged. PageSpeed remains unrun (owner: no PageSpeed until the token issue is solved).

**Open items:**
- Abhishek's job title (quote shows "Abhishek, DataMySite Marketing" for now).
- Author name for the byline (not in the copy).
- Reviews: the shared review slider is used (owner decision). Replace with three written reviews when supplied.
- Emirates covered: copy assumes Dubai, Abu Dhabi, Sharjah and Ajman (the trust strip says "4"). Confirm.
- Minimum periods: copy uses 4 weeks for metro, 1 month for everything else. Confirm.
- Prices are the owner's ("checked in December 2026"): confirm before publishing.
- Blog cards: the copy asks for three transit posts (2026 transit cost guide, taxi ads vs bus ads, metro cost guide). The `blogs` row still uses category 10, which is not the transit category in the local DB; check the posts or build a static card row with their banners (banners live in git-ignored `public/storage/blogs/`).
- Hero and section images: no new photos; the hero is the existing `transit-media.jpg` (its `.webp` and `-w960` siblings are used).
- Snippet #18 ("Rating Schema - Transit Media", head, old 3-question FAQPage) was deleted locally. **Staging and production verified 2026-12-08:** each renders exactly one FAQPage with all 15 questions; no follow-up snippet action needed.
- Logo strip is the PR page's row (`brands-we-work-with`); the owner's copy said "keep current client logo slider": confirm the logo set.
- `schema-service` is hidden; the template still adds Breadcrumb JSON-LD. Check the live page with `inspect_page` for admin snippets: it must show one Service, one FAQPage, one BreadcrumbList.

## 16-19. Airline, Airport, Dubai Airport, Sharjah Airport (built together, 2026-12-07)

Services 30 `airline-advertising`, 67 `airport-advertising`, 69 `dubai-airport`, 70 `sharjah-airport`. URLs and canonicals unchanged. Built from the owner's final copy (one batch) on **local**. **Staging: done 2026-12-07** (see below). **Production: live 2026-12-07** ("Release 6").

**How:** rows generated by `build.php` + `pages.php` and applied by `apply.php` (scratchpad `transit-sub/`; create or update by `section_key`, hide by key; `php apply.php <base>/api/v1 <token-file> dry|run [slug]`). Backups of the old rows: scratchpad `transit-sub/backup-local/svc-<id>.json`. For staging, run the same script with `https://staging.datamysite.com/api/v1`, then `clear-cache`.

**Meta:** only Dubai Airport changes (title "Dubai Airport Advertising: DXB Rates & Terminals 2026", 53 characters; description 149 characters; applied locally through `meta-tags/upsert`). The other three keep their meta (the copy gives none).

**services.name:** unchanged (breadcrumbs: Airline Advertising, Airport Advertising, Dubai Airport, Sharjah Airport). No SQL.

**Rows per page (all `main` unless noted; same blocks on every page):**

| Sort | Airline (30) | Airport (67) | Dubai Airport (69) | Sharjah Airport (70) | Block |
|---|---|---|---|---|---|
| 20 | `hero` (update) | `hero` (update) | `hero` (update) | `hero` (update) | H1 + H2 sub line + intro + quote line / WhatsApp |
| 21 | `brands-we-work-with` | same | same | same | logo marquee, heading "Trusted by brands across the UAE"; quiet marquee |
| 24 | `airline-explained` | `airport-explained` | `dxb-explained` | `shj-explained` | text + "in numbers" list |
| 26 | `airline-pair-airport` (3 link cards, H3 head) | `airport-airports` (photo carousel) | `dxb-terminals` (3 cards) | `shj-audience` (4 cards) | |
| 28 | `airline-carriers` (photo carousel, 5 airlines) | `airport-formats` (7 cards) | `dxb-formats` (7 cards) | `shj-formats` (8 cards) | `.sv2-formats` / `.sv2-wrap-grid` |
| 30 | `airline-formats` (4 cards) | `airport-zones` | `dxb-zones` | `shj-zones` | |
| 32 | `airline-prices` | `airport-prices` | `dxb-rates` | `shj-rates` | `.sv2-price-table` + notes (+ quote button on 69/70) |
| 34 | `airline-magazine-vs-screen` | `airport-choose` | `dxb-process` | `shj-vs-dxb` | comparison table / 4-step process |
| 36 | `airline-who-it-suits` | `airport-process` | `dxb-who-it-suits` | `shj-process` | |
| 38 | `airline-targeting` | `airport-case-studies` | `dxb-why-dms` | `shj-who-it-suits` | |
| 40 | `airline-process` | `airport-why-dms` | `dxb-case-studies` | `shj-why-dms` | why-us block holds the quote modal `#sv2-quote-modal` |
| 42 | `airline-case-studies` | `airport-speak` | `dxb-related` | `shj-case-studies` | case-study slider `v2_case_studies()` |
| 44 | `airline-why-dms` | | | `shj-related` | |
| 46 | `airline-speak` | | | | |
| 48 | `blogs` (sort only) | `blogs` (sort only) | `blogs` (sort only) | `blogs` (sort only) | content unchanged, not checked |
| 50 | `airline-faqs` (12 Q) | `airport-faqs` (12 Q) | `dxb-faqs` (9 Q) | `shj-faqs` (8 Q) | `type=faq`, one FAQPage |
| 52 | `airline-quote-cta` | `airport-quote-cta` | `dxb-quote-cta` | `shj-quote-cta` | CTA band, modal + WhatsApp |
| 60 | `airline-service-schema` | `airport-service-schema` | `dxb-service-schema` | `shj-service-schema` | `after_main`, `script`: Service JSON-LD |

**Hide** (`is_active=false`): 30: `schema-service`, `strategic-airport-advertising-dubai-solutions`, `clients`, `case-studies`, `the-impact-of-airline-advertising-dubai`, `why-choose-datamysite-for-airline-advertising-uae`, `faq`, `blogs` (owner, 2026-12-07). 67: `schema`, `mobile-hero-clamp`, `why-choose-airport-advertising`, `clients`, `case-studies`, `airport-advertising-options`, `why-choose-datamysite-for-airport-advertising`, `benefits-of-partnering-with-datamysite`, `faq`, `blogs` (owner, 2026-12-07). 69: `why-choose-dubai-airport-for-advertising`, `clients`, `case-studies`, `types-of-advertising-at-dubai-airport`, `advantages-of-dubai-airport-advertising`, `why-choose-datamysite-for-dubai-airport-advertising`, `campaign-planning-and-execution`, `faq`, `blogs` (owner, 2026-12-07). 70: `why-choose-sharjah-airport-for-advertising`, `clients`, `case-studies`, `types-of-sharjah-airport-advertising`, `key-benefits-of-sharjah-airport-advertising`, `why-choose-datamysite-for-sharjah-airport-advertising`, `why-brands-love-airport-advertising-in-sharjah`, `faq`, `blogs` (owner, 2026-12-07). Kept: `styles`, `blogs`.

**Code it depends on:** `config/v2.php` `fast_pages` and `quiet_marquee` += the four slugs (`clean_groups` already covers them through `transit-media`). Tests: `tests/Feature/Seo/TransitAirPagesTest.php` (new), `RewrittenPagesPerfTest` PAGES += the four paths. No new CSS, JS or images (card photos are the existing `service-new/<slug>-w480/960/1440.webp`). **Deploy order:** code first, then rows, then meta, then clear the cache.

**Checked locally:** one H1, H2s in copy order, one FAQPage / Service / BreadcrumbList each, one quote modal, no placeholders, no console errors; headless browser at 1440 and 390 px (no sideways scroll).

**Owner UX changes on the Airline page (2026-12-07, local DB + code):** (1) `airline-carriers`: every card has a "Get <airline> Rates" button that opens the quote modal (no links to the airline sub pages: they have no service rows, so production 301s them back to this page and local/staging give a 500). (2) `airline-magazine-vs-screen`: two cards ("Inflight magazine" / "Seatback screen", labelled lists), no table; new CSS `.sv2-wrap-grid--2`, `.sv2-cmp-*`. (3) `airline-why-dms`: two columns (text + quote | four tiles), modifier `.sv2-planner--split` (stacks under 992 px); still holds the quote modal. (4) `blogs` row of service 30 hidden. (5) FAQ answers link "airport advertising" (Q4) to `/transit-media/airport-advertising`, "creative team" (Q7) to `/creative-and-cgi-advertising`, "transit media" (Q12) to `/transit-media`. Test `TransitAirPagesTest::test_airline_page_owner_changes`. **Deploy order:** `service-v2.css` + `.min` + `min-manifest.json` first, then the airline rows.

**Owner UX changes on the Airport page (2026-12-07, local DB + code):** (1) carousel buttons in `airport-airports` ("Explore Sharjah Airport Advertising" etc.) were clipped by the card (`.hv2-btn` is `nowrap`, the card `overflow:hidden`): `.sv2-format-body .hv2-btn` now wraps (`white-space: normal; max-width: 100%`, `service-v2.css`; applies to every format carousel, short labels unchanged). (2) `airport-choose`: four cards (DXB, Sharjah, Abu Dhabi, DWC; labelled lists, same values), no table; plain `.sv2-wrap-grid` (4 / 2 / 1 columns). (3) `airport-why-dms`: two columns like the airline page (`.sv2-planner--split`; text verbatim; still holds the quote modal). (4) `blogs` row of service 67 hidden. (5) FAQ answers link "creative team" (Q11) to `/creative-and-cgi-advertising`, "airline advertising" and "transit media" (Q12) to `/transit-media/airline-advertising` and `/transit-media`. Generator updated (`compareCards()` takes a grid class); rows patched by key with `apply-airport-ux.php` (scratchpad). Test `TransitAirPagesTest::test_airport_page_owner_changes` + `test_format_card_buttons_wrap`. **Deploy order:** `service-v2.css` + `.min` + `min-manifest.json` first, then rows `airport-choose`, `airport-why-dms`, `airport-faqs`, hide `blogs`, clear the cache.

**Owner UX changes on the Dubai and Sharjah Airport pages (2026-12-07, local DB + code):** (1) `dxb-why-dms`, `shj-why-dms`: two columns, text left, a larger quote card with the existing button right (`.sv2-planner--split.sv2-planner--quote`, new CSS in `service-v2.css`; stacks under 992 px; still holds the quote modal). (2) `dxb-related`, `shj-related`: three photo cards (the `.sv2-formats` carousel) with a one-sentence description and a button each, instead of a row of buttons: Airport Advertising in the UAE, Sharjah (on Dubai) / Dubai (on Sharjah) Airport Advertising, Airline Advertising; photos are the existing `service-new/<slug>-w480/960/1440.webp`; the descriptions were written from facts already on the site (**confirm the wording**). (3) `shj-vs-dxb`: two cards (labelled lists, same values) + note + "See Dubai Airport Advertising" button, no table. (4) `blogs` rows of services 69 and 70 hidden. Generator: `whyQuoteSplit()`, `compareCards()` tail parameter; rows patched by key with `apply-ux.php` (scratchpad). Test `TransitAirPagesTest::test_dubai_and_sharjah_owner_changes`. **Deploy order:** `service-v2.css` + `.min` + `min-manifest.json` first, then the five rows, hide both `blogs` rows, clear the cache.

**Staging (2026-12-07, pages 16-20 and the later `/transit-media` edits):** code `338e4da` live on staging first (checked: `service-v2.min.css` has `sv2-planner--quote`). Rows copied from **local** (not from the generators, so every owner UX patch is included) with scratchpad `transit-sub/sync-staging.php <slug...> dry|run`: by `section_key`, PATCH when any of content/title/type/area/sort/is_active differs, POST when missing, hidden rows synced as hidden, nothing deleted; staging rows before the sync saved in `transit-sub/backup-staging/<slug>-before.json` (that PC only). Result: 30 create 16 / update 9, 67 create 14 / update 11, 69 create 14 / update 10, 70 create 15 / update 10, 71 create 14 / update 11; `transit-media` update 8. Dubai Airport meta upserted (title + description identical to local). `clear-cache` done. Checked: `cmp-env.php` 0 differences on all six slugs; each staging page HTTP 200, H1, H2 order, one FAQPage (right count) / Service / BreadcrumbList, one quote modal, one table on Indian Airport, no Blogs on the five sub pages, related links 200; headless browser 1440 / 390 px without sideways scroll. **Production source for these pages = staging rows.**

**Open items:**
- Case-study cards "to be added by the DMS team": the slider shows service-linked studies, or 4 random ones until links exist. Dubai Airport copy asks for Dubai Duty Free first (logos and case studies): not done (logo order and slider are shared).
- Dubai and Sharjah copy say "[Existing case study section]" with no heading: used "Dubai Airport Campaigns We Have Run" / "Sharjah Airport Campaigns We Have Run". Confirm.
- Buttons without a link in the copy ("Get Emirates / flydubai / SpiceJet Rates", "Get Abu Dhabi Airport Rates", "Get DWC Rates", "Get Live DXB Availability", "Talk to Our Airport Team", ...) open the quote modal.
- Abu Dhabi (AUH) and DWC carousel cards reuse the `airport-advertising` / `private-airport` photos. Replace when real photos exist.
- Quote cite is "Abhishek, DataMySite" as in the copy (the hub uses "DataMySite Marketing").
- Prices and passenger figures are the owner's; confirm before production.
- `blogs` rows: category not checked for these pages.
- Before production: check admin snippets for the four URLs (none in the local DB); a FAQPage or Service snippet would make the template skip its own.


## 20. Indian Airport (2026-12-07)

Service 71 `indian-airport` (`ServiceController@transitMediaAirportIndian`). URL and canonical unchanged. Built from the owner's final copy on **local** only, after the sibling pages, so it already has their UX round. **Staging: done 2026-12-07** (with pages 16-19, see section 16-19 "Staging"). **Production: live 2026-12-07** ("Release 6"; production keeps its own meta, see there).

**How:** same generator as 16-19, in this session's scratchpad `transit-sub/` (`pages-indian.php` holds the copy; `build.php` gained `logos($heading)`, a five-step `process()` (`sv2-process--five`, icons `chat-dots, list-check, patch-check, building-check, clipboard-data`), `grid(..., 5)` = `sv2-wrap-grid--5`, and `whyQuoteSplit()` without a button). `$PAGES` holds only `indian-airport`. Apply: `php apply.php <base>/api/v1 token.txt dry|run indian-airport`. Backups of the old rows 759-770: `transit-sub/backup-local/row-<id>.json`.

**Meta:** unchanged (copy gives none): title "Indian Airport Advertising Dubai - Pan-India Reach" (50), description 115 characters (weak; ask the owner for a new one). **services.name:** unchanged. No SQL.

**Rows (all `main` unless noted):**

| Sort | Key | Block |
|---|---|---|
| 20 | `hero` (update) | H1 + H2 sub line + intro + quote line / WhatsApp; background `service-new/indian-airport.jpg` |
| 21 | `brands-we-work-with` | logo marquee, heading "Brands that advertise with us"; quiet marquee |
| 24 | `ind-explained` | text + H3 "India's airports in numbers" list |
| 26 | `ind-corridor` | 3 cards (Kerala / Mumbai and Delhi / Hyderabad and Chennai) |
| 28 | `ind-airports` | 8 airport cards (`sv2-cmp-card`: City, Passengers, Works well for) + source note. **Not a table** (owner rule: one table per page) |
| 30 | `ind-formats` | 9 format cards (3 columns) |
| 32 | `ind-rates` | `.sv2-price-table` (the only table) + note + "Get Indian Airport Rates in AED" (opens the quote modal) |
| 34 | `ind-process` | 5-step process (`sv2-process--five`) |
| 36 | `ind-who-it-suits` | 5 cards (`sv2-wrap-grid--5`) |
| 38 | `ind-why-dms` | two columns, text left, quote right, no button (`sv2-planner--split sv2-planner--quote`); holds `#sv2-quote-modal` |
| 40 | `ind-case-studies` | case-study slider + "View all case studies" (`route('caseStudies')`) |
| 42 | `ind-related` | 3 photo cards: Airport Advertising in the UAE, Dubai Airport, Sharjah Airport |
| 50 | `ind-faqs` (`faq`) | 9 Q, one FAQPage |
| 52 | `ind-quote-cta` | CTA band, modal + WhatsApp |
| 60 | `ind-service-schema` (`after_main`, `script`) | Service JSON-LD (Indian cities + India + UAE) |

**Hide** (`is_active=false`): `why-advertise-in-indian-airports`, `clients`, `case-studies`, `major-airports-for-advertising-in-india`, `why-indian-airport-advertising-works-for-uae-brands`, `types-of-airport-advertising-in-india`, `why-choose-datamysite-for-indian-airport-advertising`, `key-advantages-of-airport-advertising-in-india`, `faq`, `blogs` (owner: no blogs). Kept: `styles` (links `service.css`, as on the sibling pages).

**Code it depends on:** `config/v2.php` `fast_pages`, `clean_groups`, `quiet_marquee` += `indian-airport`. Tests: `TransitAirPagesTest` (data set `indian-airport` + `test_indian_airport_owner_changes`), `RewrittenPagesPerfTest` PAGES. No new CSS, JS or images: the why-us split uses the `.sv2-planner--quote` CSS from the Dubai/Sharjah round (`service-v2.css`), so that CSS change must ship first. **Deploy order:** `service-v2.css` + `.min` + `min-manifest.json` + config first, then rows, then clear the cache.

**Checked locally:**
- One H1, the H2s in copy order, one table, one quote modal, and one FAQPage, Service and BreadcrumbList.
- No placeholders.
- Headless browser at 1440, 1024 and 390 px: the why-us block has the same side gutters as the sections around it (103 / 41-51 / 20 px), and there is no sideways scroll.

**Open items:**
- Case-study cards are "to be confirmed" in the copy: the slider shows the shared studies for now.
- The copy's rates button says "link to contact form"; it opens the quote modal, as on the other pages.
- Passenger figures and AED rates are the owner's. Confirm them before production.
- Before production, check the admin snippets for this URL. A FAQPage or Service snippet would make the template skip its own.
- The meta description is weak (see above).


## 21. SEO Services: `/seo-services`

Service id 38 (same id on local and production; check staging). Rebuilt 2026-12-08 from the SEO team's brief ("SEO Services Page: Changes for the Tech Team") plus the owner's changes: brands right after the hero, the "SEO insights" row removed, services as a carousel, a reviews section added, V2 layout like the other rebuilt pages. Text and heading tags follow the brief.

**Meta** (`meta_tags` url `https://datamysite.com/seo-services`; OG/Twitter read the same row):
- Title: `SEO Services in Dubai That Bring Leads | DataMySite`
- Description: `SEO services in Dubai from a team that reports leads, not just rankings. Local, technical and AI SEO with AED packages and no lock-in.`

**Rows** (match by `section_key`; production has the same ids as local for the old rows):

| Area | Sort | section_key | Type | On production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update (H1/H2 from the brief, H4 "1st Page or Money Back Guaranteed" removed, quote line instead of "Get a Free SEO Audit" + old form, class `sv2-hero-title-first`) |
| main | 22 | `brands-we-work-with` | content | Create (client marquee, H2 "Brands We Work With") |
| main | 24 | `seo-services-include` | content | Create (H2 "What Our SEO Services Include" + YouTube facade) |
| main | 26 | `seo-services-list` | content | Create (carousel, H3 "Choose the SEO Service in Dubai You Need", 5 cards with H4 titles) |
| main | 28 | `seo-case-studies` | content | Create (H2 "Case Studies", SKIN111 / Lenskart KSA / Géant / StoneX via `v2_case_studies_named`, one result line each) |
| main | 30 | `seo-why-matters` | content | Create (H2 "Why SEO in Dubai Matters for Your Business", audit button) |
| main | 32 | `seo-why-renew` | content | Create (H2 "Why 9 in 10 Clients Renew With Us", 5 tiles, audit button; holds `#sv2-quote-modal`) |
| main | 34 | `seo-industries` | content | Create (H2 "Industries We Serve", fixed paragraph, 8 H4 tiles) |
| main | 36 | `seo-trust` | content | Create (H3 "Why Dubai Businesses Trust Us for SEO", live Google rating + review count) |
| main | 38 | `what-our-clients-say` | content | Create (reviews slider, copy of hub row; intro uses `v2_google_score()`) |
| main | 40 | `blogs` | blogs | Update (sort 40, H2 "Latest SEO Insights") |
| main | 50 | `faq` | faq | Update (sort 50, H2 "Frequently Asked Questions", same 5 questions; template builds FAQPage) |
| main | 52 | `seo-quote-cta` | content | Create (H2 "Get a Free SEO Audit", fix-3 text, "Who We Work With" text as plain `<p>`, button "Want more enquiries from Google? Let's talk" + WhatsApp) |
| after_main | 60 | `schema` | script | Update (hand-written FAQPage and `local-schema` include removed; now ProfessionalService/LocalBusiness with hours + `aggregateRating` from `v2_google_score()`, and Service) |

**Hide** (`is_active=false`): `seo-insights`, `our-seo-services-in-dubai-include`, `clients`, `case-studies`, `why-seo-matters-for-uae-businesses`, `what-makes-datamysite-different`, `we-work-with`, `why-dubai-businesses-trust-us`, `don-t-settle-for-an-average-website-let-s-build-something-po`. Kept: `styles`, `mobile-hero-clamp`.

**Files / code it depends on (deploy first):** `public/assets/css/service-v2.css` (block "SEO services (database sections, .sv2-seo-*)") + `.min` + `public/assets/min-manifest.json`; `public/assets/img/seo/technical-seo-w480.webp` / `-w720.webp` (new); `config/v2.php` `fast_pages`, `clean_groups`, `quiet_marquee` += `seo-services` (`clean_groups` also removes the 3D pieces on the not-yet-rebuilt `/seo-services/*` sub-pages). Tests: `RewrittenPagesPerfTest` PAGES, `StructuredDataTest::test_seo_services_has_its_own_local_business_with_the_google_rating`; controls that used `/seo-services` as a "not rebuilt" page now use `/lead-generation` (`AssetPipelineTest`, `CaseStudiesTest`, `StructuredDataTest`). **Deploy order:** files + config, then rows + meta, then clear the cache.

**Checked locally:** one H1, headings in the brief's order and tags; one FAQPage (5 Q), one BreadcrumbList (Home > SEO Services), Organization (master), ProfessionalService with rating, one Service, no Person; carousel arrows, all 3 modal buttons and the FAQ accordion work at 1440 px.

**Open items:**
- **Owner to approve the case-study result lines** (written from the PDFs): SKIN111 "2,200 new top-10 keyword rankings in 90 days, plus 61 editorial placements."; Lenskart KSA "359,115 Reel views, 5.66% engagement and 200+ tracked orders in 5 days."; Géant "12 months of door-to-door flyer campaigns across Dubai, Abu Dhabi and Sharjah."; StoneX "2 Capital Club VIP events with 50 real estate brokers each, plus 6 Burj2Burj creators." Only SKIN111 is an SEO campaign.
- Person schema skipped (owner, 2026-12-08): no reviewer is shown under the H1.
- The brief's H3 tags for the carousel title and the trust block are kept as given (they sit under H2 sections).
- The blogs row's "See All Blogs" button still links to `/blogs/pr-and-media-relations` (unchanged from before).
- After release, verified one FAQPage (5 questions), one ProfessionalService with AggregateRating, one BreadcrumbList, one Service, and no Person schema on staging and production.

## 22. Khaleej Times: `/public-relations-pr-coverage/khaleej-time`

### 22b. Rebuild from the "Khaleej Times Press Release and PR Coverage" brief (2026-12-16: local, staging and production)

Synced 2026-12-16 to staging and production through `/api/v1` by `section_key` (both matched the old local rows first), caches cleared, pages checked. The server rows and meta from before are saved in `d:\xampp\htdocs\datamysite-release-backup\2026-12-16-<host>-khaleej\rows.json`. The text below this section is the previous version.

- **Files:** `public/assets/css/service-v2.css` + `.min` + manifest, `services-v2/page.blade.php` (whole-heading reveal on this page), `config/v2.php` (`fast_pages`, `quiet_marquee` += khaleej-time), `app/Support/process-art.php` (`kt-process`), `public/assets/img/khaleej-time/` (4 WebP), tests `KhaleejTimesPageTest` and `RewrittenPagesPerfTest`.
- **Rows (match by `section_key`):** `hero` 20 (rewritten), `brands-we-work-with` 22, `kt-about` 24, `kt-publish` 26, `kt-service` 28, `kt-routes` 30, `kt-ads` 32, `kt-process` 34, `kt-proof` 36, `kt-team` 38 (all new after 20), `what-our-clients-say` 40 (Mohammed Tariq first), `available-publications` 42 (internal links followed), `faq` 50 (9 questions), `khaleej-time-quote-cta` 52, `blogs` 54, `service-schema` 60.
- **Hide** (`is_active=0`): `clients`, `why-the-khaleej-times`, `case-studies`, `what-we-offer`, `benefits-of-hiring-a-khaleej-times-pr-agency-dubai`.
- **Meta:** title `Khaleej Times Press Release & PR Coverage | DataMySite`; description `Khaleej Times press release writing and placement for UAE brands. We shape the news, send it to the right desk and follow up until it runs.`
- **Blog** `how-to-get-your-business-featured-in-khaleej-times-in-2026`: after the first paragraph, "Want it handled for you? We write and place your Khaleej Times press release." (linked to this page).
- **Local backup** of the old rows, meta and blog: `d:\xampp\htdocs\datamysite-release-backup\2026-12-16-local-khaleej\rows.json`.
- **Open:** Abhishek to approve the quote before production; DMS team to confirm before the four 2025 Khaleej Times posts are redirected here (`/connect-with-uae-audience-khaleej-times-pr-campaigns-now`, `/get-published-in-khaleej-times-pr-campaigns-available-now`, `/local-insights-reach-khaleej-times-pr-services-for-you`, `/trusted-media-coverage-khaleej-times-publishing-deals`); the two proof articles sit in Khaleej Times' `kt-network` section; URL spelling `khaleej-time` unchanged on purpose.

Service id 21 (same id on local and staging; row ids 366-375 identical on both). Not a V2 rebuild: the owner edited the existing rows by hand on local (2026-12-08); staging was synced to them the same day. Meta not changed.

| Area | Sort | section_key | Type | Change | On production |
|---|---|---|---|---|---|
| main | 20 | `hero` | hero | H1 "Khaleej Times PR Coverage for UAE Brands" (was `{{$subservice->name}}`), H2 "About Khaleej Times and Its Readers", class `sv2-hero-title-first`, quote line added | Done 2026-12-08 |
| main | 21 | `clients` | include | sort 50 -> 21 (right after the hero) | Done 2026-12-08 |
| main | 30 | `why-the-khaleej-times` | content | H4 -> H2 "Why Get Featured in Khaleej Times"; title | Done 2026-12-08 |
| main | 40 | `available-publications` | content | H2 "Other Publications We Place Brands In"; Forbes, Gulf News, Arabian News first; remove Khaleej Times; logo 31.png; first three cards link to their PR service pages | Done 2026-12-08 |
| main | 70 | `what-we-offer` | content | H4 -> H2 "Our Khaleej Times PR Services"; accordion titles `h5` -> `h3`; title | Done 2026-12-08 |
| main | 80 | `benefits-of-hiring-a-khaleej-times-pr-agency-dubai` | content | H4 -> H2 "Benefits of a Khaleej Times Press Release"; title | Done 2026-12-08 |
| main | 90 | `blogs` | blogs | H2 "Latest PR Insights"; title | Done 2026-12-08 |
| main | 100 | `faq` | faq | H4 -> H2 "Frequently Asked Questions"; questions `h5` -> `h3` (the template's FAQ parser reads `.faq-title` on any tag, so the FAQPage still has every question); title | Done 2026-12-08 |
| main | 110 | `what-our-clients-say` | content | Shared review slider and Google score | Done 2026-12-08 |
| main | 120 | `khaleej-time-quote-cta` | content | Final quote CTA and WhatsApp link | Done 2026-12-08 |

**How it was synced:** rows copied by `service slug` + `section_key` through the API; API revisions were retained. Cache purged on staging and production.

**Checked on staging and production:** page 200, one H1, review content rendered, first three publication cards use the requested internal links and 31.png logo.

**Follow-up 2026-12-15 (owner review list), local, staging and production:** "Khaleej Times PR Agency Dubai" -> "Khaleej Times PR agency in Dubai" in `why-the-khaleej-times` (368) and in both FAQ answers (`faq`, 375, so the FAQPage schema matches). Production through the DMS connector (cache purged); staging and local through the API by slug + `section_key`. Checked on all three: 0 "PR Agency Dubai", 7 "PR agency in Dubai", blog link present. Production already had the other review items (meta, OG/Twitter, no keywords tag, "three clear benefits", rates sentence, schema name "Khaleej Times PR Coverage", closing heading). "Brands We Work With" is capitalised by `services-v2/page.blade.php` (slug list includes `khaleej-time`), no change needed.

**Same day, production admin snippets (done by the owner by hand):** OTT and DOOH Service JSON-LD (new name, serviceType, Dubai + UAE `areaServed`, AED offer 15000 / 10000) and Elevator Service + FAQPage (7 questions) pasted into the page snippets; the old FAQPage block was removed. Verified live: one Service block and one FAQPage on each. Rows `service-schema` 1845 / 1835 and `elevator-advertising-schema` 1856 stay inactive on purpose (the snippet carries the schema; activating them would add a second Service block).

**Open items:** none for these page changes.

## 29. Digital Advertising hub: `/digital-advertising` (2026-12-11, all three)

**Production 2026-12-11:** same rows, meta and blog text as staging, written through the API; cache purged. Checked: 200, 14 H2s, 1 table, 6 format links, 9 FAQs, 121 URLs with no failures, blog link present. The API answered 401 to a few requests at random (token unchanged); retrying worked.

**Brands under the hero (owner, 2026-12-11), done on local, staging and production:** `clients` `sort_order` 26 -> 22 with code `1acdaf7` (`quiet_marquee` entry, dark-section link hover fix in `service-v2.css`). Both caches cleared; order and hover colour checked in a browser on both.

**Staging 2026-12-11:** 9 rows created, 6 updated, 7 hidden; meta updated; blog 17 link and the card descriptions of posts 926, 910, 909 changed. Checked: 14 H2s in order, 9 FAQs, one FAQPage, one BreadcrumbList, 7 Service nodes, no em dash in the body, 121 image and link URLs with no failures. Production not touched.

**Slider follow-up 2026-12-11 (local and staging):** `da-solutions` now uses the outdoor page's card slider (`sv2-formats` + `data-sv2-carousel`); row updated on both, staging cache cleared. The unused `.sv2-da-solutions` grid styles were removed from `service-v2.css` (commit `b951b24`).

Service id 2, slug `digital-advertising` (`services.name` unchanged). URL and canonical unchanged.

**Meta** (`meta_tags`): title `Digital Advertising Dubai & UAE: OTT, DOOH & Screen Ads`; description `Digital advertising in Dubai and the UAE: OTT, DOOH, unipole, elevator, hotel and petrol station screens. Approx rates and a costed plan in 60 minutes.`; keywords empty.

**Rows** (match by `section_key`):

| area | sort | key | type | On production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 24 | `da-explained` | content | Create |
| main | 22 | `clients` | include | Update (sort only) |
| main | 28 | `da-agency` | content | Create |
| main | 30 | `da-solutions` | content | Create |
| main | 32 | `da-choose` | content | Create |
| main | 34 | `da-locations` | content | Create |
| main | 36 | `da-campaigns` | content | Create |
| main | 38 | `da-prices` | content | Create |
| main | 40 | `da-process` | content | Create |
| main | 42 | `blogs` | blogs | Update |
| main | 44 | `what-our-clients-say` | content | Update |
| main | 46 | `faq` | faq | Update |
| main | 48 | `digital-advertising-quote-cta` | content | Update |
| after_main | 60 | `da-service-schema` | script | Create |

**Hide** (`is_active=0`): `digital-advertising-guides`, `about-digital-advertising`, `case-studies`, `our-digital-advertising-services-where-visibility-meets-conv`, `dubai-digital-advertising-what-each-format-does`, `why-choose-our-digital-advertising-services-in-dubai`, `scripts` (printed the old Service JSON-LD through `local-schema`).

**Other data:** in blog `how-digital-advertising-drives-local-business-success-in-dubai-uae` the sentence "Digital ads in the UAE market continue to expand..." now reads "The market for [digital advertising in the UAE](/digital-advertising) continues to expand..."; the em dash in the `short_description` of the three guide posts (926, 910, 909 locally; match by slug) became a colon. No admin snippet exists for this URL.

**Code and files (deploy before the rows):** `config/v2.php` `fast_pages`; `services-v2/page.blade.php` (title-case "Brands We Work With"); `home-v2.js` + `.min` + `min-manifest.json` (repeated case-study cards no longer repeat H3s); six `public/assets/img/service-new/*-w720.webp`; tests `DigitalAdvertisingPageTest`.

**Open items**
- "How to Choose" says a unipole costs AED 0.30 per impression; at AED 150,000 a month and 500,000 daily impressions it is about AED 0.01. Kept as written on the owner's choice.
- This page says digital unipoles from AED 60,000; `/outdoor-advertising` says 70,000.
- The brief's "[Add Google reviews.]" needs real review text. The shared reviews are shown, the digital campaign one first.
- Guide cards are the latest three posts of category 2 (not pinned), so they change when a new post is published.
## Release 7: Shared reviews, final CTAs, SEO, Khaleej Times, and Transit Media (2026-12-08)

- **Code:** fast-forward merged `origin/staging` into `main` at `76e9729`, then pushed `origin/main`. The updated service CSS and the SEO page assets are served on production.
- **Shared sections:** synced 273 selected section rows by service slug and `section_key` to both staging and production. This covers one active `what-our-clients-say` review slider and one final `*-quote-cta` per service across all 117 service pages, plus the SEO rebuild, Khaleej Times edits, and the latest Transit Media rows. Existing rows were updated and missing rows created; no unrelated rows were changed.
- **SEO:** synced its rows and meta title/description. The case-study markup uses the shared case-study helper and avoids inline PHP; the schema uses `v2_biz()` and no duplicate local-schema include.
- **Transit Media:** synced the latest root-page UX round and shared review/CTA rows.
- **Cache:** staging and production cache purges completed after the updates.
- **Verified:** both APIs report all 117 pages with exactly one active review and final CTA, with zero missing sections, duplicates, or content mismatches. `/seo-services`, `/public-relations-pr-coverage/khaleej-time`, and `/transit-media` returned 200 on both hosts; each showed one H1 and review content. SEO has one FAQPage (5 questions) and one AggregateRating; Transit Media has one FAQPage with all 15 questions. The three Khaleej Times PR destinations also returned 200 on both hosts.

## Case studies from the database (all service pages), 2026-11-30

State: **local** tables created and seeded (16 studies, no service links yet when built). **Staging: pending. Production: tables and links done by the owner, 2026-12-01** (case studies show on the outdoor pages; link count not checked). The "on production" columns and notes in sections 1-10 describe the state before release 1.

Per server, in this order:
1. Run `database/sql/case_studies.sql` (safe to re-run; rows with the same PDF are skipped). **Before the code**: without the tables the case-study sections are empty (hidden on service pages). If a foreign key fails, check that `services.id` is `BIGINT UNSIGNED` and the table is InnoDB.
2. Check PHP has `gd` with WebP (needed only for uploading covers in admin) and that `public/storage/case-studies/` can be created / written.
3. Deploy the code, then clear the cache (admin > Clear Cache, or `purge_cache`).
4. Run `database/sql/case_study_service.sql` (54 links from the owner's list, 2026-11-30; matched by PDF path and service slug; re-runnable). On a table that was empty, `SELECT COUNT(*) FROM case_study_service;` must give 54: fewer means a slug or study is missing on that server, more means a duplicate service slug. Clear the cache again. Later changes: `/admin/panel/case-studies`. Before the links exist, every service page shows 4 random studies (before this change it showed all 16).

- Each server has its own database: studies added and links changed in admin on staging must be repeated on production. Files uploaded in admin are in `public/storage/case-studies/` (git-ignored): copy them if the rows are copied.
- No `service_sections` rows change. The old "slider shows all until the DMS team picks six" items in the page sections above are now done by assigning studies to the service in admin.

## Adding a new page to this file

Copy a section above and fill in: URL, service id and slug, meta title and description, rows to publish (area, sort, key, type, Create/Update), rows to hide, `services.name` or other SQL, snippets to change (check the live page's JSON-LD, local copies can differ), files that Git does not carry, code it depends on, and open items. Add its line to the "Pages" table.

## Mall Activations, OTT, and DOOH service pages (2026-12-08)

Local code and rows are committed on `main`; rows and meta are synced to staging by `section_key`. This section records each page's current production state, including later releases.

| Page | Local changes | Staging / Production |
|---|---|---|
| `/experiential-marketing/mall-activations-dubai` | Applied the full 2026-12-10 owner brief: exact 2027 metadata, H1/headings/copy, cost table, eight FAQs, schema, three blog cards and adjusted alt text. Added `why-us.webp` for the section-image/performance fix. Reviews/CTA and both 301 redirects are retained. | Full rows/meta/redirect sync completed 2026-12-10; cache cleared; staging returns HTTP 200 and both redirects resolve to the page. Main `9e017c6` deployed to Hostinger; production active rows/meta synced by `section_key`, `clients` deactivated and cache purged. Verified live title/H1, cost section, three blog links, one Service + one eight-question FAQPage, and both redirects. |
| `/digital-advertising/ott-advertising` | Updated hero, copy and heading levels; added OTT platform and cost sections, 8 FAQs and a Service schema row; metadata updated, keywords blank. The local legacy Service snippet defers to the section row. Reviews/CTA retained. | Staging rows/meta and code verified. Production content/meta now live; FAQPage has 8 questions. The live-only Service snippet remains outdated and `service-schema` is inactive pending admin update (see Pages table). 2026-12-14: brands H2 capitalised as in the brief (`544b6de`, staging; production pending). |
| `/digital-advertising/dooh-advertising` | Owner brief applied 2026-12-09. UX follow-up: split the screen network into its own row and replaced the fixed-height See More grid with responsive service cards and a native disclosure. | Code `7615741` + toggle-placement fix `d96f9a0` pushed to staging; rows/meta synced, cache cleared; page and versioned stylesheet verified. Production code `7c26dce`; content/meta synced. `service-schema` is temporarily inactive because the production-only `Rating Schema - DOOH Advertising` snippet is stale. |

Implementation detail: section content was changed by `service_id` + `section_key` with revisions; no unrelated service rows were changed. The selected Mall companion posts are the closest published experiential/event activation posts available locally. The DOOH page now uses the three published guide posts supplied in Part A: the complete-guide post, the crafting-ads post and the product-launches post. No separate Part B blog edits were requested. Staging rendered the updated DOOH page with HTTP 200, one H1 and the local active-row content matched by `section_key`. Mall is live as recorded above; OTT and DOOH Service-schema follow-ups remain open as described above.

**Layout follow-up (2026-12-08):** Mall Activations, OTT Advertising, and DOOH Advertising now use the Airline Advertising section skeleton locally. Each has the modern hero, Brands marquee at sort 21, page sections before the case carousel, then Reviews, FAQ, final CTA and Blogs. DOOH's latest rows were synced to staging on 2026-12-08; Mall and OTT still had earlier staging data at that point. Production was unchanged.

**Local repair follow-up (2026-12-08):** Fixed the card-grid overflow and encoded asset/link URLs on the three pages, restored their Reviews rows from revisions and reactivated the original case-study sections and copy. Verified local page rendering and quote/chat interactions. These fixes remain local; staging and production were not changed.

**OTT local layout follow-up:** After reconciling local OTT content with staging, reordered only local `sort_order` values to match the service-page skeleton used by Billboards: Brands immediately after hero, page-specific sections before Case Studies, then Reviews, FAQ, final CTA and Guides. Copy, metadata and schema are unchanged; staging and production were not changed. Cleared the local cache; `ThreeServicePagesUpdateTest` confirms the rendered section order and eight H3 FAQ questions.

**DOOH UX follow-up (2026-12-09):** Split `why-choose-digital-out-of-home-ads-uae` from the new `dooh-screen-network` row (sort 26), then placed `our-digital-out-of-home-ads-services` after it. Replaced the legacy `.row.outdoor-service-col-section` + `.uni-strip-see-more` pattern (Bootstrap width conflicts, fixed 480px clipping, global height-only expansion) with a 4-card CSS grid and native `<details>` disclosure for the remaining four cards. The open-state layout now places the expanded cards before the See Less summary. Code `7615741` and follow-up `d96f9a0` are on staging; all three rows are synced and cache cleared. Verified HTTP 200 and that the actual versioned CSS contains the cards-before-toggle rules. Production is unchanged.

**Production sync (2026-12-09):** Main code `7c26dce` is live. Synced active content rows from staging by `section_key`, hid the legacy `clients` row, synced meta title/description and cleared the keywords value. Production returns HTTP 200 with the requested copy, eight FAQs and blog links; its versioned CSS is current. The live-only snippet `Rating Schema - DOOH Advertising` cannot be edited through the available API and emits an outdated Service schema. Temporarily deactivated the new `service-schema` row (revision retained) so production does not emit duplicate Service JSON-LD. **Incomplete:** update or remove the old snippet through the authenticated admin panel, reactivate `service-schema`, purge cache, and verify the requested Service schema before marking this production release complete.

## 30. SEO Audit: `/seo-services/seo-audit`

Service 119 (`seo-audit`, parent 38). URL, canonical, title and H1 unchanged. Rows on local, staging and production were identical on 2026-12-14 before the rebuild (newest edit 2026-12-08).

**Meta description:** SEO audit in Dubai: crawl, indexation, Core Web Vitals, content, links and competitors, delivered as a per-URL fix list. Start with a free SEO audit. **Keywords:** emptied.

**Rows by `section_key` (sort):** `hero` 20, `brands-we-work-with` 22 (create), `seo-insights` 24, `the-free-15-point-audit` 26, `the-full-audit-120-checks-in-six-areas` 28, `what-you-get` 30, `seo-audit-pricing-and-timing` 32, `a-sample-fix-from-a-real-audit` 34, `case-studies` 36, `who-does-the-audit` 38, `what-our-clients-say` 40 (Nadia Al Farsi first), `faq` 42 (8 questions), `find-out-what-s-holding-your-site-back` 44, `seo-audit-quote-cta` 46, `blogs` 48, `schema` 60 (Service with two AED offers only; FAQPage now comes from the template).
**Hide:** `clients`.

**Deploy first:** `ServiceController::seoAudit()` (three pinned guides), `config/v2.php` (`fast_pages`, `quiet_marquee`), `public/assets/img/seo-audit/`. Also `public/assets/css/service-v2.css`, `service-v2.min.css` and the `service-v2.css` entry of `public/assets/min-manifest.json` (the `.sv2-au-*` card layouts the new rows use): without them the sections show unstyled. No JS change.

**Also:** blog `ai-seo-dubai-business-rankings-2026` (id 798) prints the old `/seo-services/free-seo-audit` address as link text (href already correct): change the text to `/seo-services/seo-audit`. Fixed on local, staging and production. No other copy of the old address in staging or production blogs or service rows (checked 2026-12-14).

**Rolled out 2026-12-14:** code in `57843f9` (staging and main); rows, meta and blog 798 applied to staging and production by `section_key`, then `POST /api/v1/admin/cache/purge` (needs `DMS_ADMIN_API_TOKEN`; without it the old meta stays cached for up to an hour).
**Measured on live (3 runs):** mobile 97-98, LCP 1.8-2.1 s, TBT 0-40 ms, CLS 0-0.012, SI 3.3-3.6 s; desktop 99-100; accessibility, best practices and SEO 100.

**Prices (owner rule):** every price in the copy reads "approx. AED …" (hero, price table, FAQ and its schema, small-business block). JSON-LD offer prices stay plain numbers.

**Open (SEO team):** the hero says "Full audit in 3 to 5 working days"; the price table and "How long does an audit take?" still say 5 and 10 working days (20 for 5,000+ pages).

## 31. WhatsApp Marketing (new page): `/whatsapp-marketing`

Built 2026-12-14 from the content brief. Local only so far. UX redesigned the same day (owner: modern, no two sections alike): each section has its own layout under `.sv2-wa-*` in `service-v2.css` (glass stat tiles on a dark banner, data rows, services card slider, three per view, campaign chat window driven by radio buttons, plan vs plan, the shared book-flip process, checklist + "won't do" panel, hairline grid, big figures; final CTA is the shared band). The current rows are the ones in the **local database**; copy them from there by `section_key`.

**Do not push to production until the owner confirms or replaces these** (on the page exactly as the brief wrote them):
- Counters (`wa-stats`, brief says "all placeholder"): 150+ campaigns, 2M+ messages, 60+ brands, 60 minutes.
- DataMySite Marketing fees (`wa-cost`, brief says "DMS to confirm"): platform AED 400 a month, setup AED 2,500, management AED 4,000 a month.
- Campaign results (`wa-results`): 1,200 enquiries in 6 weeks; 38% reply rate; no-shows down 30%.

**Order on each server:**
1. Deploy the code: `routes/web.php`, `ServiceController::whatsappMarketing()`, `config/v2.php` (`fast_pages`, `clean_groups`, `quiet_marquee`), `app/Support/process-art.php` (the `wa-process` book drawings; needs `V2_PROCESS_BOOK=true`, already set on both servers), footer link, `service-v2.css` (+ `.min`, manifest), `public/assets/img/whatsapp-marketing/`, `public/assets/img/service-new/whatsapp-marketing*`.
2. Run `database/sql/whatsapp_marketing_service.sql` (the `services` row; no API can create it). Without it the URL answers 404.
3. Create the rows by `section_key` (20, listed below) and the meta for `https://datamysite.com/whatsapp-marketing` (title "WhatsApp Marketing Agency in Dubai | Campaigns and API Setup", description from the brief).
4. Add the hub link to blogs 895, 573, 579 (one paragraph after the first one; local done).
5. Production only, once the page is live: 301 `/whatsapp-marketing-dubai-direct-messaging-that-works` -> `/whatsapp-marketing`, unpublish that post (so listings do not link to a redirect), rebuild the sitemap, purge the cache. Snippet #45 (FAQ of the old post) then does nothing and can be removed.

| sort | section_key | type | On staging / production |
|---|---|---|---|
| 10 (head) | `styles` | style | create |
| 20 | `hero` | hero | create |
| 22 | `brands-we-work-with` | content | create |
| 24-46 | `wa-stats`, `wa-what-we-do`, `wa-why-uae`, `wa-services`, `wa-campaigns`, `wa-app-or-api`, `wa-process`, `wa-rules`, `wa-cost`, `wa-industries`, `wa-results`, `wa-why-dms` (even numbers) | content | create |
| 50 | `wa-faqs` (10 questions) | faq | create |
| 51 | `what-our-clients-say` (copy of the shared reviews row) | content | create |
| 52 | `wa-guides` | content | create |
| 54 | `wa-quote-cta` (shared final CTA band, last on the page) | content | create |
| 60 (after_main) | `wa-service-schema` | script | create |

**Changed from the brief (owner rules):** no hero buttons (quote line instead); app vs API as two cards (one table per page); client logo row after the hero; "DMS" written as "DataMySite Marketing"; blog cards are a static row (images in `public/assets/img/whatsapp-marketing/`).

**Open:**
- `/whatsapp-marketing/whatsapp-business-api` is built locally (section 33). `/whatsapp-marketing/whatsapp-chatbot` is built locally (section 34): push it with the hub, or this link answers 404.
- Blog 895, linked as the "full pricing guide", says about AED 0.14 per marketing message and AED 199-1,400 platform fees; the page says AED 0.21 and AED 400.
- Meta rates and UAE statistics are as supplied in the brief, not independently checked.
- Hero photo is a stand-in (social media marketing photo); card pictures are drawn mockups.

## 32. CGI Advertising: `/creative-and-cgi-advertising` (2026-12-14, live 2026-12-14)

**Order on each server:** deploy the files first, then apply rows and meta by `section_key`, then clear/purge the cache.

**Files:** `config/v2.php` (`fast_pages`, `clean_groups`, `quiet_marquee`; `clean_groups` also cleans `/creative`), `ServiceController::cgiAdvertising()` (four pinned guides), `web/services-v2/page.blade.php` (breadcrumb "CGI Advertising in Dubai", watermark "CGI Advertising", guide-card pictures from `assets/img/guides/`), `home-v2/footer.blade.php` + `home-v2-shell.css` (reviews popup title is a `<p>`, all pages), `service-v2.css` (`.sv2-cgi-*`), `app/Support/process-art.php` (`cgi-process` flip-book drawings; needs `V2_PROCESS_BOOK=true`, without it the step cards show), both `.min.css` + `min-manifest.json`, `public/assets/img/guides/` (4), `public/assets/img/video/OG0RXZzPrqA.jpg/.webp`.

| sort | section_key | type | On staging / production |
|---|---|---|---|
| 20 | `hero` | hero | update (no video, no old form) |
| 22 | `brands-we-work-with` | content | create |
| 24-38 | `cgi-explained`, `cgi-studio`, `cgi-formats`, `cgi-channels`, `cgi-case-studies`, `cgi-costs`, `cgi-process` (36), `cgi-mid-cta` (37), `cgi-compare` | content | create |
| 40 | `blogs` | blogs | update (title, order) |
| 42 | `what-our-clients-say` | content | update (Omar, Faisal first; em dashes shown as commas) |
| 44 | `faq` (8 questions) | faq | update |
| 46 | `creative-and-cgi-advertising-quote-cta` | content | update |
| 60 (after_main) | `schema` (Service only; FAQPage and BreadcrumbList come from the template) | script | update |

**Hide (`is_active=0`):** `why-choose-creative-and-cgi-advertising-dubai`, `clients`, `case-studies`, `benefits-of-creative-and-cgi-advertising-dubai`, `how-datamysite-leads-in-creative-and-cgi-advertising-dubai`, `cgi-costs-and-fooh`, `scripts` (old second Service schema).

**Meta** (`https://datamysite.com/creative-and-cgi-advertising`): title "CGI Advertising Dubai: CGI and FOOH Ads, Costs and Examples"; description "CGI ads and FOOH campaigns in Dubai from approx. AED 25,000. 3D product visuals, CGI animation and launch films, with clear costs, timelines and examples."; keywords empty (check the API really clears them).

**Before production:**
- Confirm with the brief's author: "20+ CGI and FOOH projects"; the starting prices AED 40,000 / 50,000 / 60,000; the costs byline still says rates were checked on 10 November 2026, before these three prices existed.
- FAQ "Do we own the CGI ad and the 3D models?": the answer covers usage rights only.
- No review mentions CGI work; replace when one exists.
- Check the live page for an admin snippet adding a second Service / FAQPage block.

## 33. WhatsApp Business API (new page): `/whatsapp-marketing/whatsapp-business-api` (2026-12-14, live 2026-12-14)

Child of the hub (section 31): push the hub first, or the breadcrumb and fee links 404. Rows are in the **local database**; copy them by `section_key`. Uses the hub's `.sv2-wa-*` blocks plus new ones at the end of `service-v2.css`.

**Order on each server:**
1. Deploy the code: `routes/web.php`, `ServiceController::whatsappBusinessApi()`, `config/v2.php` (`fast_pages`, `quiet_marquee`), `app/Support/process-art.php` (`api-process`), `service-v2.css` (+ `.min`, manifest), `public/assets/img/service-new/whatsapp-business-api*` (the section image is the hub's `whatsapp-marketing/api-setup-*`).
2. Run `database/sql/whatsapp_marketing_service.sql`, then `database/sql/whatsapp_business_api_service.sql`.
3. Create the rows and the meta for `https://datamysite.com/whatsapp-marketing/whatsapp-business-api` (title "WhatsApp Business API Provider in Dubai | Pricing and Setup", description from the brief).
4. Clear/purge the cache and rebuild the sitemap.

| sort | section_key | type | On staging / production |
|---|---|---|---|
| 10 (head), 20, 22 | `styles`, `hero`, `brands-we-work-with` | style, hero, content | create |
| 24-40 | `api-facts`, `api-what-is`, `api-app-or-api`, `api-services`, `api-messaging`, `api-pricing`, `api-need`, `api-process`, `api-number` (even numbers) | content | create |
| 44 | `api-results` | content | create **inactive** |
| 46 | `api-why-dms` (holds the quote modal) | content | create |
| 50, 51, 52, 54 | `api-faqs` (12), `what-our-clients-say`, `api-guides`, `api-quote-cta` | faq, content | create |
| 60 (after_main) | `api-service-schema` | script | create |

**Changed from the brief:** fees follow the hub (platform approx. AED 400, setup approx. AED 2,500; the brief said 500 / 2,000), so the clinic total is approx. AED 1,100 to 1,200; one table (Meta rates); no hero buttons; logo row after the hero; "DataMySite Marketing" for "DMS"; every price "approx."; final CTA band last; reviews slider added.

**Open:**
- `api-results` is off: the brief's figures are placeholders. Switch it on only when marketing confirms them.
- `/whatsapp-marketing/whatsapp-chatbot` is linked: built locally (section 34), answers 404 on a server until pushed there.
- "Keep Reading" has one card; add the two API blogs to `api-guides` when published.
- Hero photo is a stand-in (copy of the hub's). Meta rates are as supplied, not independently checked.

## 34. WhatsApp Chatbot (new page): `/whatsapp-marketing/whatsapp-chatbot` (2026-12-14, live 2026-12-14)

Child of the hub (section 31): push the hub and API pages first (styles, the shared `.sv2-wa-*` blocks, links). Rows are in the **local database**; copy them by `section_key`.

**Order on each server:**
1. Deploy the code: `routes/web.php`, `ServiceController::whatsappChatbot()`, `config/v2.php` (`fast_pages`, `quiet_marquee`), `app/Support/process-art.php` (`bot-process`), `service-v2.css` (+ `.min`, manifest; `.sv2-wa-bot*`), `public/assets/img/whatsapp-marketing/` (`bot-*`, `guide-seo-*`), `public/assets/img/service-new/whatsapp-chatbot*`. Do not commit `public/assets/img/_tmpbot/` (PNG sources of the mockups).
2. Run `database/sql/whatsapp_marketing_service.sql`, then `database/sql/whatsapp_chatbot_service.sql`.
3. Create the rows and the meta for `https://datamysite.com/whatsapp-marketing/whatsapp-chatbot` (title "WhatsApp Chatbot Dubai | AI Chatbot and Automation Services", description from the brief).
4. Clear/purge the cache and rebuild the sitemap.

| sort | section_key | type | On staging / production |
|---|---|---|---|
| 10 (head), 20, 22 | `styles`, `hero`, `brands-we-work-with` | style, hero, content | create |
| 24-46 | `bot-stats`, `bot-what-is`, `bot-types`, `bot-automation`, `bot-industries`, `bot-handover`, `bot-languages`, `bot-connections`, `bot-process`, `bot-cost`, `bot-why` (holds the quote modal), `bot-results` (even numbers) | content | create |
| 50, 51, 52, 54 | `bot-faqs` (12), `what-our-clients-say`, `bot-guides`, `bot-quote-cta` | faq, content | create |
| 60 (after_main) | `bot-service-schema` | script | create |

**Changed from the brief:** no hero buttons (quote line instead); logo row after the hero and reviews after the FAQ; final CTA band last (the brief puts it before the FAQ); flip book for the five steps; "DataMySite Marketing" for "DMS"; prices "approx." (the property budgets in the sample chat stay as written).

**Open:**
- **Held from production:** the three case study cards (`bot-results`) show the brief's placeholder figures on the page (owner: show as written). Confirm them, or set `bot-results` inactive.
- Quote card has no photo; hero backdrop is a stand-in (copy of the hub's); industry pictures are drawn mockups.
- The "pricing blog" card (`whatsapp-marketing-in-dubai-2026-costs-and-setup-guide`) quotes different figures from the hub page (section 31).
- "Technical SEO Checklist" is taken to be `technical-seo-audit-checklist-dubai`.

## SEO QA fixes (2026-12-14): local, staging, production

- **Khaleej Times (22):** rows `hero`, `what-we-offer`, `benefits-of-hiring-a-khaleej-times-pr-agency-dubai`, `why-the-khaleej-times`, `khaleej-time-quote-cta` edited; new row `service-schema` ("Khaleej Times PR Coverage", `after_main`, sort 120); meta keywords emptied. Live: one Service, one FAQPage, no keywords tag. Meta title and description were already updated on staging and production. **Open:** heading "Brands We Work With": `khaleej-time` added to the slug list in `services-v2/page.blade.php` (local, 2026-12-14; not pushed).
- **Elevator (28):** quotes around "view frequency" removed in `faq` and in the inactive row `elevator-advertising-schema`.
- **Influencer (26):** post 422 `banner_alt` now says 2027 (local and production; staging has no such post). Live shows one Service block, so the snippet item above is done.
- **Open, admin panel only (production):** remove the Service / FAQPage snippet for OTT, DOOH and Elevator, then set `is_active=true` on `service-schema` (OTT 1845, DOOH 1835) and `elevator-advertising-schema` (1856) and purge.
- Old rows saved in `d:\xampp\htdocs\datamysite-release-backup\2026-12-14-qa\` (that PC only).

## 35. Local SEO: `/seo-services/local-seo` (2026-12-15: local, staging and production synced)

**Status 2026-12-15:** code was on staging and `main` first (CSS with `.sv2-ls-rc`, `.sv2-ls-acc` verified live); then the same `apply.php` run on staging (`/clear-cache`) and production (`purge_cache` for the page). Checked on both: title/description, no keywords tag, one H1, 17 H2, one Service + one FAQPage + one BreadcrumbList block (so no duplicate production snippet), 10 Questions, lowPrice 2000. The final design (tabs for services, glass cards, expanding how-we-run panels, image result cards without result text) is what both databases hold.

Service 39 (`local-seo`, parent 38). Rows applied by `section_key` (generator: scratchpad `local-seo/rows.php` + `apply.php <base> <env>`; row ids differ per database). H1 is written in the `hero` row, so `services.name` stays "Local SEO" (breadcrumb unchanged): no SQL.
- **Updated:** `hero`, `blogs` (H2 "Local SEO Guides", three pinned cards, "See All Blogs" -> /blogs), `faq` (10 Q, H2 "Local SEO Dubai FAQs"), `who-needs-local-seo-services`, `what-our-clients-say` (Nadia Al Farsi first), `local-seo-quote-cta` (H2 "Get Your Local SEO Plan", new text).
- **Created (main, sort):** `brands-we-work-with` 22, `local-seo-in-dubai-explained` 24, `your-local-seo-agency-in-dubai` 26, `our-local-seo-services` 28, `local-seo-across-dubai-and-the-uae` 30, `local-seo-for-small-businesses-in-dubai` 34, `local-seo-packages-and-prices-in-dubai` 36, `how-we-run-your-local-seo` 38, `speak-with-our-local-seo-team` 40, `local-seo-results` 42, `how-to-choose-a-local-seo-company-in-dubai` 44; `how-we-run...` etc. follow the brief order; `schema` (after_main, Service with AggregateOffer lowPrice 2000; FAQPage comes from the template).
- **Hidden:** `why-local-seo-matters-for-your-business-in-dubai`, `clients`, `case-studies`, `our-local-seo-services-in-dubai-include`, `why-choose-datamysite-as-your-local-seo-agency-in-dubai`, `don-t-settle-for-an-average-website-let-s-build-something-po`.
- **Meta:** title "Local SEO Services in Dubai: Agency, Packages & Prices", new description, keywords emptied (`meta-tags/upsert`).
- **Deploy first (code):** `ServiceController::localSEO()` (three pinned guides), `config/v2.php` (`fast_pages`, `quiet_marquee`), `service-v2.css` + `.min.css` + `min-manifest.json` (`.sv2-ls-*`), `tests/Feature/Seo/LocalSeoPageTest.php`, `RewrittenPagesPerfTest`.
- **Open:** (production snippet check done 2026-12-15: only one Service and one FAQPage block rendered.) "76%" statistic has no source link yet. Case studies: only SKIN111 is an SEO case, the other three cards are unchanged (no other SEO case study exists). FAQ price answer says "approx. AED" (owner rule) where the brief wrote "AED".
- **After the page is live (production only):** 301 `/local-seo-services-dubai-that-help-small-businesses-grow` -> `/seo-services/local-seo`, repoint internal links to it, unpublish that blog (blog listing, tags), rebuild sitemap, check a single 301.

## 36. Creative CGI Advertising: `/creative-and-cgi-advertising/creative` (2026-12-15, live 2026-12-15)

**Slug change (2026-12-16, code NOT yet deployed):** the owner renamed the production `services.slug` to the bare city (`abu-dhabi` / `sharjah` / `ajman`), so the live page is 404 until the code with `Services::outdoorCity()` is deployed, then purge the cache. Local renamed too; staging still has `outdoor-<city>` (the code accepts both). Where this section says slug `outdoor-<city>`, that is the old name. MCP/API: address these pages by service id (130/131/132 on local), because the slug `abu-dhabi` also matches the SEO page.

**Status 2026-12-15:** code on staging and `main`; rows + meta pushed to staging and production with the API (all 15 rows, 5 hidden, meta); staging `/clear-cache`, production `purge_cache`. Both pages checked: H1, title, one Service + FAQPage + BreadcrumbList, book present, no eyebrows. `services.name` already showed the new name on both (SQL was not run from here).

**Order on each server:** deploy the files first, then rows and meta by `section_key`, then `services.name` SQL, then clear/purge the cache. Generator (scratchpad): `build_creative.php [apply]`; row ids differ per database.

**Files:** `ServiceController::cgiAdvertisingCreative()` (three pinned guides), `config/v2.php` (`fast_pages`, `quiet_marquee` get `creative`), `app/Support/process-art.php` (`cgi-creative-process`: the process is the open book; needs `V2_PROCESS_BOOK=true`), `service-v2.css` (+ `.min`, manifest; `.sv2-cgi-cr-*`), tests `CgiCreativePageTest`, `RewrittenPagesPerfTest`. Icons are limited to the `bi-v2.css` subset.

**SQL:** `UPDATE services SET name='Creative CGI Advertising in the UAE' WHERE id=36;` (H1, breadcrumb, form value, schema name; id may differ).

| sort | section_key | type | On staging / production |
|---|---|---|---|
| 20 | `hero` | hero | update (H2 "CGI Ads UAE Audiences Remember", no H4) |
| 22-38 | `brands-we-work-with`, `cgi-creative-explained`, `cgi-creative-process`, `cgi-creative-styles`, `cgi-creative-emirates`, `cgi-creative-industries`, `cgi-case-studies`, `cgi-creative-mid-cta` (floating panel), `cgi-creative-costs` | content | create |
| 40 | `blogs` | blogs | update (H2 "CGI Ideas and Guides") |
| 42 / 44 / 46 | `what-our-clients-say` (88 -> 42), `faq` (6 Q), `creative-quote-cta` | content / faq | update |
| 60 (after_main) | `schema` (Service only) | script | create |

**Hide (`is_active=0`):** `why-choose-cgi-for-your-brand`, `clients`, `case-studies`, `the-impact-of-cgi-in-dubai-uae`, `how-datamysite-delivers-creative-advertising-uae`.

**Meta** (`https://datamysite.com/creative-and-cgi-advertising/creative`): title "Creative CGI Ads UAE: CGI Concepts and Content for Brands"; description from the brief; keywords emptied (check the API clears them).

**Open:** the page links to `/creative-and-cgi-advertising` twice (explained section and costs), as the brief wrote it; reviews are the parent's (none mention CGI); "four to eight weeks" and "approx. AED 25,000" come from the brief.

## 36. Outdoor advertising in Abu Dhabi (new page): `/outdoor-advertising/abu-dhabi` (2026-12-15, live 2026-12-15)

**Status 2026-12-15:** code on staging and `main` (`250c715`); the owner ran `outdoor_abu_dhabi_service.sql` on both databases; all 19 rows (`ad-campaigns` inactive), the meta and the hub sentence (row 1349 "Planning beyond Dubai? See ...") were pushed to staging and production with the API (`ad-apply.php <base> apply`, by `section_key`); staging `/clear-cache`, production `purge_cache` (paths + routes). Both pages checked: HTTP 200, one H1, title, one Service + FAQPage + BreadcrumbList, flip book present, no eyebrows, hub link present, production not noindex. Sitemap not rebuilt, header menu not checked. Asked of the owner and still unanswered: the process day markers.

**Menu and links fix (2026-12-15, code, not yet deployed):** the header menu built the link from the services slug, so the live menu pointed at `/outdoor-advertising/outdoor-abu-dhabi` (404 on production). `Services::path_slug` (map `PATH_SLUGS`) now gives `abu-dhabi`; used in `home-v2/header.blade.php` (2 places); the sitemap generator is NOT changed (production sitemap already lists the right URL); `routes/web.php` 301s `/outdoor-advertising/outdoor-abu-dhabi` to the real URL for the legacy templates. Tests: `OutdoorAbuDhabiPageTest`, `HeaderMenuTest`. After deploy: purge cache. Any new sub service whose slug differs from its URL segment must be added to `Services::PATH_SLUGS`.

Child of the outdoor hub. **Slug trap:** `services.slug` is `outdoor-abu-dhabi` because `abu-dhabi` already belongs to `/seo-services/abu-dhabi` (service 118); the URL comes from the route.

**Order on each server:**
1. Deploy the code: `routes/web.php`, `ServiceController::outdoorAdvertisingAbuDhabi()`, `config/v2.php` (`fast_pages`, `quiet_marquee`), tests.
2. Run `database/sql/outdoor_abu_dhabi_service.sql` (no API can create a services row).
3. Create the rows (below) and the meta for `https://datamysite.com/outdoor-advertising/abu-dhabi` (title "Outdoor Advertising Abu Dhabi: Sites, Rates & Permits", description from the brief, no keywords) by `section_key`; generator: scratchpad `ad-rows.php`.
4. Edit the hub row `prime-outdoor-advertising-locations-in-dubai`: one sentence linking to the new page (local done, not yet on staging/production).
5. `/clear-cache` or `purge_cache`, rebuild the sitemap, check the menu.

| sort | section_key | type | On staging / production |
|---|---|---|---|
| 10 (head), 20, 22 | `styles`, `hero`, `brands-we-work-with` | style, hero, content | create |
| 24-46 | `ad-stats`, `ad-explained`, `ad-why-dms`, `ad-formats`, `ad-locations` (map + 8 text cards), `ad-goals` (cards), `ad-know-how`, `ad-campaigns` (**inactive**), `ad-prices` (the one table), `ad-process`, `ad-permits`, `ad-planning-team` (holds the quote modal) | content | create |
| 50, 51, 54 | `ad-faqs` (9), `what-our-clients-say`, `ad-quote-cta` | faq, content | create |
| 60 (after_main) | `ad-service-schema` | script | create |

**Changed from the brief:** no hero buttons (quote line); the goal table became cards (one table per page); the final form is the standard quote band + modal (the planner endpoint has no Areas or Start month field); "DMS" written "DataMySite Marketing"; Sharjah and Ajman links left out until live (FAQ says coming soon); process day markers (Day 1, Day 1 to 2, Days 3 to 12, Day 14) are my reading of "7 to 10 working days" and "two weeks", confirm.

**Later change (2026-12-15):** no label lines (eyebrows) above headings on this page; `ad-process` is the flip book (`app/Support/process-art.php`, 4 drawings).

**Layout pass (2026-12-15, owner rule "no white space, modern UX"):** rows `ad-explained` (split + dark facts panel), `ad-why-dms` (bento), `ad-formats` (home "Our Services" sticky stacking cards, `hv2-stack-card`), `ad-locations` (area tabs + dark detail card, map fills the height), `ad-goals` (4+3 bento with chips), `ad-know-how` (numbered tiles), `ad-permits` (route cards + "approx. 7 to 10 working days" band) were rebuilt. Needs the new `sv2-ad-*` blocks at the end of `service-v2.css` and the `[data-loc-pick]` tabs in `service-v2.js` (plus rebuilt `.min` files and `min-manifest.json`) on the server before the rows. Row generator: scratchpad `ad-rows2.php` (local only). The `AssetPipelineTest` hover-zoom "no filter:" failure was already there before this pass.

**Stats band (2026-12-15):** `ad-stats` is now a liquid-glass 3D band (`.sv2-ad-stats3d`: borderless glass cards that float with a ground shadow and a pointer tilt, glossy coin icons; the floating globes were removed; gradients and transforms only, no backdrop-filter). Same asset dependencies as the layout pass (CSS + `service-v2.js` tilt).

**Open:** Abu Dhabi campaigns (`ad-campaigns` off until two exist), planner photo and name, Abu Dhabi location photos (cards are text), hero photo is the hub stand-in, Abu Dhabi testimonials (shared reviews slider), the brief's designed map image (Leaflet map used), header menu / sitemap check after the SQL runs.

## 37. Outdoor advertising in Sharjah (new page): `/outdoor-advertising/sharjah` (2026-12-16, live 2026-12-16)

**Slug change (2026-12-16, code NOT yet deployed):** the owner renamed the production `services.slug` to the bare city (`abu-dhabi` / `sharjah` / `ajman`), so the live page is 404 until the code with `Services::outdoorCity()` is deployed, then purge the cache. Local renamed too; staging still has `outdoor-<city>` (the code accepts both). Where this section says slug `outdoor-<city>`, that is the old name. MCP/API: address these pages by service id (130/131/132 on local), because the slug `abu-dhabi` also matches the SEO page.

**Status 2026-12-16:** live on staging and production. Code `d045506` on `staging` and `main`; owner ran `outdoor_sharjah_service.sql` on both databases; all 19 rows (`sh-campaigns` inactive), the meta, the hub sentence (row 1349) and the Abu Dhabi FAQ link were pushed with scratchpad `sh-apply.php <base> apply` (by `section_key`); staging `/clear-cache`, production `purge_cache` (3 paths + routes). Checked on both: HTTP 200, title, goal picker, 8 map areas, one FAQPage and Service, links from the hub and Abu Dhabi. **Sitemap not rebuilt**, header menu not checked by eye.

**Order on each server:**
1. Deploy the code: `routes/web.php`, `ServiceController::outdoorAdvertisingSharjah()`, `Services::PATH_SLUGS`, `config/v2.php` (`fast_pages`, `quiet_marquee`), `service-v2.css/js` + rebuilt `.min` + `min-manifest.json`, `app/Support/process-art.php` (`sh-process`), tests.
2. Run `database/sql/outdoor_sharjah_service.sql` (no API can create a services row).
3. Create the rows by `section_key` and the meta (title "Outdoor Advertising Sharjah: Sites, Rates & Commute Routes", description from the brief). Generator (local, scratchpad): `sh-rows.php`; push with the same approach as `ad-apply.php` (service slug `outdoor-sharjah`).
4. Links in: hub row `prime-outdoor-advertising-locations-in-dubai` ("... or in Sharjah") and Abu Dhabi row `ad-faqs` (Sharjah link instead of "coming soon"): done on local, staging and production (2026-12-16).
5. `/clear-cache` or `purge_cache`, rebuild the sitemap, check the menu.

| sort | section_key | layout |
|---|---|---|
| 10, 20, 22 | `styles`, `hero`, `brands-we-work-with` | shared |
| 24 | `sh-stats` | shared 4 stat band |
| 26 | `sh-explained` | commute timeline (8 AM / daytime / evening) |
| 28 | `sh-why-dms` | sticky heading + numbered rows |
| 30 | `sh-formats` | hub photo carousel + DOOH text link |
| 32 | `sh-locations` | same layout as Abu Dhabi: Leaflet map + area tabs + one detail card (`data-fit` in `service-v2.js`) |
| 34 | `sh-goals` | pick-a-goal panel (native radios, no script) |
| 36 | `sh-know-how` | direction banner + 5 note cards |
| 38 | `sh-campaigns` | **inactive** until 2 Sharjah campaigns exist |
| 40 | `sh-prices` | the one table + side panel |
| 42 | `sh-process` | flip book (`process-art.php` key `sh-process`) |
| 44 | `sh-permits` | approval ladder + days dial |
| 46 | `sh-planning-team` | quote + modal |
| 50, 51, 54 | `sh-faqs` (8), `what-our-clients-say`, `sh-quote-cta` | faq, shared, CTA |
| 60 | `sh-service-schema` | Service JSON-LD (after_main) |

**Changed from the brief:** no hero buttons (quote line, owner rule); "DMS" written "DataMySite Marketing"; goal table became a pick-a-goal panel (one table per page); the planner photo block is left out until the DMS team supplies photo, name and role; Ajman is plain text ("coming soon"), no link; the 8 area cards are the Abu Dhabi map-and-tabs layout (no photos, Leaflet map instead of the designed map image).

**Open:** Sharjah campaigns (`sh-campaigns` off), planner block, the designed map, Sharjah testimonials (shared reviews slider), marker positions are approximate, blog 301s (`/outdoor-advertising-sharjah-best-locations` after the page is live and indexed, blog team confirms first; `/outdoor-advertising-sharjah-ajman` waits for the Ajman page), Ajman link once live, sitemap rebuild.

## 38. Outdoor advertising in Ajman (new page): `/outdoor-advertising/ajman` (2026-12-16, live 2026-12-16)

**Slug change (2026-12-16, code NOT yet deployed):** the owner renamed the production `services.slug` to the bare city (`abu-dhabi` / `sharjah` / `ajman`), so the live page is 404 until the code with `Services::outdoorCity()` is deployed, then purge the cache. Local renamed too; staging still has `outdoor-<city>` (the code accepts both). Where this section says slug `outdoor-<city>`, that is the old name. MCP/API: address these pages by service id (130/131/132 on local), because the slug `abu-dhabi` also matches the SEO page.

**Status 2026-12-16:** live. Code deployed and the SQL run on both databases by the owner; all rows (`aj-campaigns` inactive), meta and the five link edits pushed to staging and production by `section_key` (`aj-apply.php <base> apply`, no failures); `/clear-cache` on both, LiteSpeed purge on production. Both checked: HTTP 200, one H1, one table, one Service + FAQPage, flip book, menu link, links in from the hub, Abu Dhabi and Sharjah; staging noindex, production indexable. **Sitemap not rebuilt** (the page is not in `sitemap.xml` yet). The steps below are kept for reference. Child of the outdoor hub; `services.slug` `outdoor-ajman`, URL via the route and `Services::PATH_SLUGS`; `/outdoor-advertising/outdoor-ajman` 301s.

**Order on each server:**
1. Deploy the code: `routes/web.php`, `ServiceController::outdoorAdvertisingAjman()`, `Services::PATH_SLUGS`, `config/v2.php` (`fast_pages`, `quiet_marquee`), `service-v2.css` + `.min` + `min-manifest.json`, `app/Support/process-art.php` (`aj-process`), tests.
2. Run `database/sql/outdoor_ajman_service.sql`.
3. Create the rows by `section_key` and the meta (title "Outdoor Advertising Ajman: Sites, Rates & Local Planning"). Generator (local, scratchpad): `aj-rows.php`.
4. Links in (done locally, to patch on staging and production): hub row `prime-outdoor-advertising-locations-in-dubai` (old `/outdoor-advertising-in-ajman` blog link now points to the new page), `ad-faqs` and `sh-faqs` ("coming soon" replaced), `ad-quote-cta` and `sh-quote-cta` (related links line `p.sv2-cta-related`).
5. `/clear-cache` or `purge_cache`, rebuild the sitemap, check the menu.

| sort | section_key | layout |
|---|---|---|
| 10, 20, 22 | `styles`, `hero`, `brands-we-work-with` | shared |
| 24 | `aj-stats` | shared 3D stat band |
| 26 | `aj-explained` | copy + route card, two "ways" cards |
| 28 | `aj-why-dms` | dashboard bento with UI mock-ups |
| 30 | `aj-formats` | hub photo carousel + DOOH link |
| 32 | `aj-locations` | Leaflet map + area tabs (8) |
| 34 | `aj-goals` | goal tiles + one result strip |
| 36 | `aj-know-how` | spine timeline |
| 38 | `aj-campaigns` | **inactive** until 2 Ajman campaigns exist |
| 40 | `aj-prices` | the one table in a raised sheet |
| 42 | `aj-process` | flip book |
| 44 | `aj-permits` | 4 sign-off cards + days track |
| 46 | `aj-planning-team` | quote on stacked sheets + modal |
| 50, 51, 54 | `aj-faqs` (8), `what-our-clients-say`, `aj-quote-cta` | faq, shared, CTA |
| 60 | `aj-service-schema` | Service JSON-LD (after_main) |

**Changed from the brief:** no hero buttons (quote line); goal table became a goal picker (one table per page); final form is the standard quote modal (no Company / Areas / Start month fields; the message placeholder asks for them); own "why" layout; Leaflet map instead of the designed map; planner block left out; "DMS" written "DataMySite Marketing".

**Open:** Ajman campaigns, planner photo/name/role, map artwork, Ajman testimonials, marker positions are approximate, blog 301s `/outdoor-advertising-in-ajman` and `/outdoor-advertising-sharjah-ajman` only after the page is live and indexed, sitemap rebuild.

## 39. DOOH Advertising rebuild: `/digital-advertising/dooh-advertising` (2026-12-16, live 2026-12-16)

Final page copy from the owner. Service 13 (`dooh-advertising`); URL and meta title unchanged. Code `d7f2200` on `staging` and `main`; rows and meta applied to staging and production by `section_key` through the API, caches cleared, both pages checked (one H1, one table, 7 screen tabs, 9 FAQs, one Service + FAQPage + BreadcrumbList). Pre-change copies of both databases: `d:\xampp\htdocs\datamysite-release-backup26-12-16-dooh\` (that PC only). This replaces the DOOH state in the "Mall Activations, OTT, and DOOH" section above.

**Deploy first:** `public/assets/css/service-v2.css` + `.min` + `public/assets/min-manifest.json` (`.sv2-dh-*`, the old `.sv2-dooh-*` block is gone), `app/Support/process-art.php` (`dooh-process`), `public/assets/img/dooh/`, `public/assets/img/video/bfcE9AMwrrM.jpg/.webp`, `tests/`. No config change.

| sort | section_key | type | On staging / production |
|---|---|---|---|
| 20 | `hero` | hero | update |
| 21 | `brands-we-work-with` | content | keep |
| 24-42 | `dooh-what-is`, `dooh-screens`, `dooh-locations`, `dooh-rates`, `dooh-services`, `dooh-programmatic`, `dooh-process`, `dooh-specs`, `dooh-choose`, `dooh-why` (even numbers) | content | create |
| 44, 46 | `case-studies`, `what-our-clients-say` | include, content | re-order |
| 50 | `faq` (9 questions) | faq | update |
| 52 | `blogs` | blogs | re-order (before the CTA) |
| 54 | `dooh-advertising-quote-cta` (holds the quote modal) | content | update copy |
| 60 (after_main) | `service-schema` | script | keep |

**Hide (`is_active=0`):** `why-choose-digital-out-of-home-ads-uae`, `dooh-screen-network`, `our-digital-out-of-home-ads-services`, `why-dooh-works`, `how-to-choose-a-dooh-advertising-company`, `dooh-advertising-costs-dubai`.

**Meta** (`https://datamysite.com/digital-advertising/dooh-advertising`): title unchanged; description "DOOH advertising in Dubai and across the UAE from approx. AED 10,000 a month. Book mall, roadside, metro, airport and petrol station screens with one team."

**Changed from the brief (owner rules):** no hero buttons (quote line); one table (rates), the static-billboard comparison and the specs are panels; prices "approx."; "DataMySite Marketing".

**Open:**
- Intro and FAQ cap prices at approx. AED 350,000; the airport row goes to 500,000 (the rates blog has the same two figures).
- "From approx. AED 10,000 a month" sits above the petrol (800) and hotel (8,000) starting prices.
- Screen photos are stand-ins (mall is a MINI brand stand, petrol is a Marathon station outside the UAE). DMS to supply campaign photos.
- No DOOH review to feature yet.
- Schema on production: the Service block comes from the admin snippet "Rating Schema - DOOH Advertising" (its text is current), so `service-schema` stays inactive there. To move to the row, remove the snippet first, then set it active. Staging uses the row.

## 39b. DOOH Advertising content brief update (2026-12-28, live on staging and production)

Same page and rows as section 39. Where the two differ, this section wins.

**Done 2026-12-28:** code `66a98c7` deployed; rows and meta applied to staging and production through `/api/v1` (rows backed up first); both 301 redirects created on both (`allow_live_source`: posts 947 and 289 are still published); post `programmatic-dooh-advertising-dubai` created on staging (its banner file is not there); caches cleared; both pages checked.

**Still open:** (1) link Oscar Luxury Auto to DOOH Advertising in admin > case studies on staging and production (not linked: the slider shows random fill-ins); (2) clear the production snippet "Rating Schema - DOOH Advertising", then set `service-schema` active and purge (live schema still says 10000); (3) decide whether to unpublish posts 947 and 289.

**Files:** `public/assets/css/service-v2.css` + `.min` + `public/assets/min-manifest.json` (`.sv2-dh-budget`, `.sv2-dh-screenwall`), `ServiceController@digitalAdvertisingDOOHAdvertising` (guide cards: what is DOOH, programmatic, OOH vs DOOH), `public/assets/img/guides/` (six WebP for those three posts), `tests/`.

**Rows** (by `section_key`): update `hero`, `dooh-what-is`, `dooh-screens`, `dooh-locations`, `dooh-rates`, `dooh-services`, `dooh-programmatic`, `dooh-specs`, `dooh-choose`, `faq` (18 questions), `service-schema` (`lowPrice` 800, name = H1, description = meta); **create** `dooh-campaigns` (area `main`, sort 43, type `content`).

**Meta:** title unchanged; description "DOOH advertising in Dubai and the UAE from AED 800 per screen a month. Book mall, road, metro, airport and petrol station screens with one team."

**Prices (owner decision 2026-12-28):** this page says "from AED ..." without "approx.", as the brief asks. Other pages keep "approx.".

**Redirects (301, add when the new page is on that environment):** `/dooh-advertising-dubai-complete-guide-2026` and `/why-dooh-advertising-is-a-must-for-product-launches-in-dubai` to `/digital-advertising/dooh-advertising`.

**Also per environment:** link the Oscar Luxury Auto case study to DOOH Advertising (admin > case studies); the programmatic post `programmatic-dooh-advertising-dubai` must exist or its card is missing.

**Admin panel (production), still open:** the live Service JSON-LD comes from the snippet "Rating Schema - DOOH Advertising" and says `lowPrice` 10000. Clear that snippet, then set `service-schema` active and purge.

**JD Sports PDF:** the "DRAFT" line is gone from the file uploaded to live on 2026-12-28; nothing to do.

## 40. Gulf News PR Coverage rebuild: `/public-relations-pr-coverage/gulf-news` (2026-12-16)

Service 19 (`gulf-news`, `services.name` unchanged). URL and canonical unchanged. Rows are matched by `section_key`.

**Meta** (`meta_tags`): title `Gulf News PR Coverage & Press Release in Dubai | DataMySite`; description `Gulf News PR coverage, press releases and advertising for UAE brands. We write the story, pitch the editors and get you featured in Gulf News.`; keywords unchanged.

| Area | Sort | section_key | Type | On staging / production |
|---|---|---|---|---|
| main | 20 | `hero` | hero | Update |
| main | 22 | `brands-we-work-with` | content | Create |
| main | 24-38 | `gn-why`, `gn-routes`, `gn-press-release`, `gn-services`, `gn-advertising`, `gn-process`, `gn-proof`, `gn-team` | content | Create |
| main | 40 | `what-our-clients-say` | content | Update (Mohammed Tariq first, heading "What Our Clients Say") |
| main | 42 | `gn-faqs` (8 questions) | faq | Create |
| main | 44 | `gulf-news-quote-cta` | content | Update heading |
| main | 46 | `blogs` | blogs | `sort_order` only |
| after_main | 60 | `gn-service-schema` | script | Create |

**Hide** (`is_active=false`): `why-gulf-news-pr-coverage-dubai`, `available-publications`, `clients`, `case-studies`, `what-we-offer-gulf-news-pr-coverage-dubai`, `benefits-of-gulf-news-pr-coverage-dubai`, `why-choose-datamysite-for-gulf-news-pr-coverage`, `faq`.

**Code it depends on:** `.sv2-gn-*` in `service-v2.css`, `process-art.php` key `gn-process`, `config/v2.php` `fast_pages` + `quiet_marquee` += gulf-news. Deploy the files before the rows.

**Blogs:** post `how-to-get-your-brand-featured-in-gulf-news-a-uae-guide`: link sentence now anchors "Gulf News PR coverage". `pr-coverage-dubai-gulf-news-khaleej-times`: heading + meta title "Gulf News or Khaleej Times: Which Paper Fits Your Story?". `get-featured-gulf-news-forbes-middle-east-pr`: heading "Forbes Middle East Feature Cost: 2026 Guide".

**Open:**
- `gn-proof` is on (2026-12-16): two SKIN111 stories, both Gulf News Friday partner content and labelled so; images `public/assets/img/gulf-news/` (deploy them before the row). An editorial example would strengthen the section.
- Four old posts suggested for 301 to this page, not done (DMS team to confirm): `get-featured-in-gulf-news-effective-pr-campaigns-today`, `uae-market-reach-guaranteed-gulf-news-pr-coverage-for-brand`, `trusted-media-coverage-gulf-news-publishing-deals-await`, `reach-uae-readers-effectively-gulf-news-pr-campaigns-now`.
- Confirm before production: since 1978; 2 million+ readers a month; reply within 60 minutes; first piece in 2-4 weeks; "we rewrite most releases our clients send us". Abhishek's quote published as written (user's decision).
- Meta title and description say "DataMySite" (as the brief), not "DataMySite Marketing".
- Staging rows, meta and blogs saved before the update to `d:\xampp\htdocs\datamysite-release-backup\2026-12-16-staging-gulf-news\` (that PC only).
- Production 2026-12-16: applied from the local rows; `inspect_page` shows one H1, one FAQPage, one Service. Backups: `d:\xampp\htdocs\datamysite-release-backup\2026-12-16-production-2-gulf-news\` (that PC only). Request indexing in Search Console and check rankings in 2-3 weeks.

## 41. Elevator Advertising final content: `/digital-advertising/elevator-advertising` (2026-12-16: local, staging, production)

Service 15. URL, H1 and `services.name` unchanged. Rows are matched by `section_key`.

**Meta** (`meta_tags`): title `Elevator Advertising Dubai: Lift Screen Rates & Networks`; description `Elevator and lift advertising in Dubai from about AED 800 a month. Lift screens, posters and lobby media in Marina, JLT, DIFC and Business Bay.`

| Area | Sort | section_key | On staging / production |
|---|---|---|---|
| main | 20 | `hero` | Update |
| main | 30 | `clients` | No change |
| main | 32-50 | `el-what`, `el-formats`, `el-compare`, `el-rates`, `el-locations`, `el-buildings`, `el-packages`, `el-specs`, `el-process`, `el-why` | Create |
| main | 52-58 | `case-studies`, `what-our-clients-say`, `faq` (11 questions), `blogs` | Update (`faq` content; the others sort only) |
| main | 60 | `elevator-advertising-quote-cta` | Update heading and text |
| after_main | 60 | `elevator-advertising-schema` | Update (production: see open items) |

**Hide** (`is_active=false`): `how-elevator-advertising-works-in-dubai`, `our-elevator-advertising-services-in-dubai`, `benefits-of-elevator-advertising-in-dubai`, `elevator-advertising-by-building-type`, `who-benefits-most-from-elevator-advertising-in-dubai`.

**Code it depends on (deploy first):** `.sv2-el-*` in `service-v2.css` (+ min + manifest), `process-art.php` key `el-process`. Test `ElevatorAdvertisingPageTest`.

**Open:**
- Production admin snippet "Rating Schema - Elevator Advertising" still publishes the old Service and FAQPage: remove it in the admin panel, then activate `elevator-advertising-schema` and purge.
- The five format pictures are drawn stand-ins (inline SVG) until DMS supplies photos. No elevator case study or elevator review yet.
- The brief mentions "Layout Fixes" for the logo row; that part was not supplied, and the logos load on the live page. Left unchanged (owner).
- Older elevator prices (AED 5,000) remain elsewhere: DMS team to decide.
- Brand name (owner, 2026-12-16): "DMS" replaced by "DataMySite Marketing" in rows `el-why`, `faq` and `elevator-advertising-schema` (local). Local post 422 had "DataMySite (DMS)" in its text; the same fix is needed on staging and production if the post has it there.
- **Released 2026-12-16** (code `bb84a76` on `staging` and `main`): rows and meta copied by `section_key` to staging and production; staging cache cleared, production purged. Staging checked: 11 FAQs, one Service, one OfferCatalog, one FAQPage with 11 questions, schema row active. Production checked: new content, but the schema is still the snippet's (FAQPage with 7 old questions, including "How many buildings"), so `elevator-advertising-schema` stays inactive there. Live post 422 "DataMySite (DMS)" fixed; the post is not on staging. Backups: `d:\xampp\htdocs\datamysite-release-backup\2026-12-16-staging-elevator\` and `...-production-elevator\` (that PC only).

## 42. Forbes PR Coverage rebuild: `/public-relations-pr-coverage/forbes` (2026-12-16: staging and production rows + meta live)

Service 20. URL, canonical and `services.name` unchanged. Rows are matched by `section_key`.

**Meta** (`meta_tags`): title `Forbes PR Coverage & Press Releases in Dubai | Forbes ME`; description `Get your brand into Forbes Middle East. Forbes PR coverage, press releases and sponsored features, planned and placed by our Dubai PR team.`; keywords emptied.

| Area | Sort | section_key | On staging / production |
|---|---|---|---|
| main | 20 | `hero` | Update |
| main | 22-50 | `brands-we-work-with`, `forbes-why`, `forbes-routes`, `forbes-services`, `forbes-cost`, `forbes-process`, `forbes-proof`, `forbes-benefits`, `forbes-team` | Create |
| main | 54 | `what-our-clients-say` | Update (score + the one Forbes review) |
| main | 58, 66 | `forbes-faqs` (8 questions); `forbes-related-reading` (**inactive**, removed by the owner 2026-12-16) | Create |
| main | 62, 64 | `forbes-quote-cta`, `blogs` | Update (heading and modal wording; sort only) |
| after_main | 70 | `forbes-service-schema` | Create |

**Hide** (`is_active=false`): `why-forbes`, `available-publications`, `clients`, `case-studies`, `what-we-offer-with-our-forbes-pr-agency-dubai-services`, `benefits-of-forbes-coverage`, `how-to-secure-pr-coverage-with-forbes`, `faq`.

**Code and files it depends on (deploy first):** `ServiceController::blogsBySlug()` picks the three Blogs cards by slug on the Forbes, Gulf News and Khaleej Times pages (`prCoverageGulfNews()` / `prCoverageKhaleejTime()` list theirs there; check those posts are published too). Forbes: (`how-to-get-your-business-featured-in-forbes-middle-east-2026`, `get-featured-gulf-news-forbes-middle-east-pr`, `get-featured-in-forbes-now-effective-pr-campaigns-for-you`; all must be published on the target server, a missing one leaves fewer cards); `.sv2-fb-*` in `service-v2.css` (+ min + manifest; uses `.sv2-gn-*` too), `process-art.php` key `forbes-process`, `config/v2.php` `fast_pages` + `quiet_marquee` += forbes, `public/assets/img/forbes/`, `public/assets/img/video/WR2HoD0FpyM.webp`. Test `ForbesPrPageTest`.

**Open:**
- The proof cards use each article's main photo, not a screenshot (the article body did not render in the headless browser). Replace with screenshots if wanted.
- Whether the two Karma articles were sponsored or editorial is not confirmed, so the tag is "Karma Group" only.
- Still to confirm (page is now live): Abhishek approves the quote; the team confirms "2 to 4 weeks" and "guaranteed for sponsored features".
- The blog `get-featured-gulf-news-forbes-middle-east-pr` meta mentions paid routes from AED 15,000; this page gives no price.
- Check staging and production admin snippets for an old FAQPage or Service on this URL.

## 43. Arabian News PR Coverage rebuild: `/public-relations-pr-coverage/arabian-news` (2026-12-16: local, staging, production)

**Released 2026-12-16** (code `dfe7c7a` on `staging` and `main`): rows and meta copied by `section_key` to staging and production through `/api/v1`; both matched the old local rows first. Backups: `d:\xampp\htdocs\datamysite-release-backup\2026-12-16-staging-arabian\` and `...-production-arabian\` (that PC only). Both pages checked: one H1, one FAQPage (8), one Service.

Service 22. URL, canonical and `services.name` unchanged (the page ranks first for its main keyword). Rows are matched by `section_key`.

**Meta** (`meta_tags`): title `Arabian News PR Coverage in Dubai, UAE | DataMySite`; description `Arabian News PR coverage for UAE brands. We place your story in Arabian Business through press releases, interviews and features that leaders read.`; keywords unchanged.

| Area | Sort | section_key | On staging / production |
|---|---|---|---|
| main | 20 | `hero` | Update (new text and photo) |
| main | 22-38 | `brands-we-work-with`, `an-about`, `an-routes`, `an-release`, `an-services`, `an-ads`, `an-process`, `an-proof` (**inactive**), `an-team` | Create |
| main | 40 | `what-our-clients-say` | Update (Mohammed Tariq first) |
| main | 42 | `an-publications` | Create |
| main | 50 | `faq` (8 questions) | Update |
| main | 52, 54 | `arabian-news-quote-cta`, `blogs` | Update (heading and modal placeholder; sort only) |
| after_main | 60 | `an-service-schema` | Create |

**Hide** (`is_active=false`): `why-choose-arabian-news-pr-agency-dubai`, `available-publications`, `clients`, `case-studies`, `what-we-offer`, `how-does-pr-in-arabian-news-pr-agency-dubai-work`, `why-choose-datamysite`.

**Code and files it depends on (deploy first):** `.sv2-an-*` in `service-v2.css` (+ min + manifest), `services-v2/page.blade.php` (whole-heading reveal), `process-art.php` key `an-process`, `config/v2.php` `fast_pages` + `quiet_marquee` += arabian-news, `public/assets/img/arabian-news/`, `public/assets/img/video/WR2HoD0FpyM.webp`. Test `ArabianNewsPageTest`.

**Local backup** of the old rows and meta: `d:\xampp\htdocs\datamysite-release-backup\2026-12-16-local-arabian\rows.json`.

**Open:**
- `an-proof` is hidden until the DMS team sends 2-3 Arabian Business article links (screenshot, client, headline, date, link).
- Not verified (arabianbusiness.com and itp.com refuse automated reading): 25+ years, 10M+ monthly reach, 1M+ site visitors, AB Leaders, the awards. Now live: still to confirm, with "reply within 60 minutes" and Abhishek's quote.
- Four 2025 posts suggested for 301 to this page, not done (DMS team to confirm): `connect-with-the-region-arabian-news-pr-coverage-available`, `get-featured-in-arabian-news-effective-pr-campaigns-now`, `reach-arab-world-effectively-arabian-news-pr-campaigns`, `regional-media-coverage-arabian-news-publishing-deals`. The later guide post is not written.
- Live admin snippets checked: no old FAQPage or Service on this URL.
- Meta title says "DataMySite" (as the brief), not "DataMySite Marketing".

## 44. Mall Activations: small changes and internal links (2026-12-17: local, staging and production DB done; production code pending)
Owner brief "Mall Activations: Small Changes and Internal Links". URL, title, meta description and H1 of the Mall page unchanged. Rows matched by `section_key` (find/replace, each find matched once).

**Code (needs deploy to `main` BEFORE the rows, otherwise the old blog card stays):** commit `7f3afc1` on `staging`: `ServiceController@experientialMarketingMall` pins the cost guide `mall-advertising-and-activation-costs-in-dubai-2026-guide` instead of `hot-air-balloon-advertising-dubai-experiential-marketing` (2nd card); `ThreeServicePagesUpdateTest` now expects 9 FAQs on the Mall page.

**Rows (service `mall-activations-dubai`):**
- `faq`: "two weeks"; 5 questions reworded (answers unchanged); 9th FAQ "What does a mall activation agency in Dubai do?" (the template builds the FAQPage from this row: 9 questions).
- `why-datamysite`: first sentence now "Our own team runs every activation on the day, ...". `what-we-deliver`: last line "Need inspiration? See our mall activation ideas for Dubai brands." (link to the guide kept).
- `mall-activations-dubai-quote-cta`: H2 "Let's Plan Your Mall Activation in Dubai" (literal text, no longer `services.name`); `call-to.webp` alt added (wrapper stays `aria-hidden`).
- `mall-activation-costs-dubai`: cost-guide link sentence. Links: `datamysite-s-mall-activation-process` (/lead-generation), `types-of-mall-activations-we-offer` (/influencer-marketing, /public-relations-pr-coverage), `why-mall-activations-work-in-dubai` (/digital-marketing/social-media-marketing).

**Other pages (service rows):** `experiential-marketing` `what-is-experiential-marketing` (button label for the Mall card, uses a `{{ }}` ternary because the API refuses new `@if` blocks) and `our-experiential-marketing-services-in-dubai` (link "mall activations"); `event-marketing` `event-marketing-guides` (link text "Mall activation services in Dubai"); `entertainment-events` `benefits-of-entertainment-event-marketing` (DSF link).
**Blogs (field `description`, by slug):** `mall-advertising-in-dubai-formats-reach-and-its-costs` (link "activations"), `dubai-mall-digital-screens-advertising-guide` (link moved from "experiential marketing" to "activations"), `entertainment-events-dubai-dynamic-brand-activations` ("Malls during entertainment weekends" linked). `dubai-mall-activations-experiential-marketing-guide` untouched (owner is refreshing it).

**State:** local done and tested; staging rows + 3 blogs applied 2026-12-17, cache cleared, checked. **Production DB done 2026-12-17:** the 12 rows (DMS Connector find/replace; FAQ row as one full write) and the 3 blogs (production API find/replace, each find matched once), cache purged for the 7 URLs, live page checked (9 FAQ questions in the schema, all links present). **Still open on production: merge `7f3afc1` to `main`** - until then the Mall page blog cards still show Hot Air Balloon instead of the cost guide (the card list is pinned in `ServiceController`). After the deploy: `purge_cache` for `/experiential-marketing/mall-activations-dubai` and check card 2.

## 45. Flyer Distribution in Abu Dhabi (new page): `/outdoor-advertising/flyers-distribution/abu-dhabi` (2026-12-22; rows + meta live on staging and production 2026-12-23)
**State (2026-12-23):** code + CSS (incl. the motion pass) deployed on both sites; `services` row (id 133 on all three databases) added by the owner. Pushed the 12 rows by `section_key` (API, service addressed by id 133 because slug `abu-dhabi` is shared with ids 118 and 130) and the meta to **staging**, cache cleared, page checked (200, one H1, Breadcrumb + one FAQPage, no visible DMS); then to **production**, cache purged, page checked the same way. Still open: Sharjah flyer page (built locally 2026-12-23, section 46; the closing CTA link 404s on staging/production until it is pushed), price confirmation vs the Dubai Flyers page, links from other pages, sitemap/IndexNow.
Owner/SEO brief "Landing page: Flyer distribution in Abu Dhabi" (keyword "flyer distribution abu dhabi", KD 0). Child of Flyers Distribution (service 17), 4-level breadcrumb Home > Outdoor Advertising > Flyers Distribution > Abu Dhabi.

**Code (deploy to `main` BEFORE the rows):** route `/outdoor-advertising/flyers-distribution/abu-dhabi` + `ServiceController@outdoorAdvertisingFlyersAbuDhabi` (looks the row up by `parent_id`, because slug `abu-dhabi` is also used by the SEO and outdoor pages); `Services::getPageKeyAttribute` returns `flyers-abu-dhabi` for it; `config/v2.php` `fast_pages` + `quiet_marquee` += `flyers-abu-dhabi`; tests `FlyersAbuDhabiPageTest`, `RewrittenPagesPerfTest` PAGES.
**CSS (same deploy; the rows need it):** a `.sv2-fad-*` block at the end of `public/assets/css/service-v2.css` (areas stage, dark lanes band, permit card, cost panel, photo plate) plus the rebuilt `service-v2.min.css` and `min-manifest.json` (`tools/build-assets.ps1`). Without the new CSS the five custom sections render as unstyled blocks. Icons used are all in the `bi-v2.css` subset (pinned by the test).

**SQL (each database, before the rows):** `database/sql/flyers_abu_dhabi_service.sql` (services row `abu-dhabi`, parent `flyers-distribution`; local id 133). Then clear the cache.

**Rows (service id from the SQL; match by `section_key`):** `styles`, `hero`, `brands-we-work-with`, `fad-areas`, `fad-methods`, `fad-permit`, `fad-cost` (the page's one table), `fad-both` (photo, alt "Door to door flyer distribution in Abu Dhabi"), `what-our-clients-say`, `fad-faqs` (4 Q, type `faq`; the template builds the FAQPage), `fad-quote-cta` (holds the quote modal), `fad-schema` (Service, areaServed Abu Dhabi, after_main). Move them from local with the API / DMS Connector like every other page (the five `fad-*` rows are plain Blade/HTML, no `@if`). Generators (scratchpad `fad/build.php` + `build2.php`, not in git) are not needed: the local rows are the source.
**Layouts (UX pass 2026-12-22, each section its own pattern, none copied from a sibling city page):**
- `fad-areas`: coverage stage (tinted rounded panel) with the compare sentence in its header and 6 white area tickets in a 2 column board (icon tile, name, tag Villas / Towers / Family villas / Premium / City / Townhouses, one line of copy). One column under 768 px.
- `fad-methods`: dark band, three open lanes split by thin lines (outline numerals 01-03, coral icon tile, kicker, copy with bold lead). Stacks under 992 px.
- `fad-permit`: one card (coral icon, H2, the two brief sentences) with a captioned "Permit process by emirate" status group: Dubai and Sharjah as outline pills, Abu Dhabi filled with a check. Deliberately not a joined toggle (it is not clickable).
- `fad-cost`: lead text, dark panel (included: permit, GPS tracking; price depends on: number of flyers, location; "Get a Flyer Quote" button for the shared modal) beside the one rate table; the table comes first on phones. Link "flyer distribution cost guide" under it.
- `fad-both`: copy + three nodes (one quote, one report, same tracking codes) beside the photo on a layered plate with a floating glass label; 16:9 on tablets.
- **Motion pass 2026-12-23 (CSS only, no row edits):** `fad-areas` tickets are dealt in one after another (3D tilt-in, icon pop, tag slide, one light sweep; `.is-in` from the shared reveal, staggered by `nth-child`); `fad-permit` card is a liquid glass element (frosted gradient, two turning liquid waves, glass sphere icon and chips, two colour blobs on `.container::before/::after`, endless float paused by `.hv2-asleep`). All inside the `.sv2-fad-*` block at the end of `service-v2.css` (+ rebuilt `.min` and `min-manifest.json`), so it ships with the page CSS.
- **Coverflow slider 2026-12-23 (local, staging and production DB):** `fad-areas` is now a pinned, scroll-driven 3D coverflow (v0 look): one scroll step = one card; dots, prev/next, swipe and arrow keys stay in sync with the "n / 6" counter. No Grid toggle, no "View reach & rates" button, no modal (owner). Cards are clickable only to bring them to the centre. **Deploy:** code first (`service-v2.css` + `.min`, `min-manifest.json`, new `public/assets/js/service-areas-v2.js` + `.min`), then the DB: row `fad-areas` (new markup) and NEW row `fad-areas-js` (area `scripts`, type `script`, sort 60, content `<script src="{{ v2_asset('assets/js/service-areas-v2.js') }}" defer></script>`) by `section_key` on service 133. Test: `FlyersAbuDhabiPageTest`. Reduced motion: no pin. **Staging DB 2026-12-23:** `fad-areas` PATCHed (staging id 2076) and `fad-areas-js` created (staging id 2085, active, sort 60), cache cleared. The staging server did not yet serve the new `service-v2.min.css` / `service-areas-v2.min.js` at that moment (code commit `1f7120d` is on `origin/staging` but not deployed there), so the section is unstyled until that deploy lands; re-check the page after it. The staging deploy of the code landed later the same day and the slider renders there. **Production DB 2026-12-23:** the code was already live (CSS rules and `service-areas-v2.min.js` served); `fad-areas` updated (prod id 2074, previous version saved as a revision) and `fad-areas-js` created (prod id 2096, area scripts, active) with DMS Connector, LiteSpeed + Laravel cache purged for the page; live page checked in the browser (slider pinned, scroll moved the counter 1 -> 3 / 6, no visible DMS).
- Heights at 1440: areas 679, lanes 453, permit 297, cost 702, both 536 px (the first build was 805 / 550 / 363 / 737 / 846). No sideways scroll at 390 / 768 / 1440.

**Meta (url `https://datamysite.com/outdoor-advertising/flyers-distribution/abu-dhabi`):** title "Flyer Distribution Abu Dhabi | Door to Door & Hand to Hand" (58), description "Flyer and leaflet distribution in Abu Dhabi: Khalifa City, Al Reem Island, MBZ City, Yas Island and more. Permit handled, GPS tracked delivery." (143), keyword "flyer distribution abu dhabi".

**Decisions and open items:**
- Hero = H1, the brief's intro paragraph, the standard quote line and the form: nothing else. A sub-line I had added under the H1 ("Door to door and hand to hand, with the Abu Dhabi permit handled.") is not in the brief and was removed from the local `hero` row on 2026-12-23 (staging and production never had it); `FlyersAbuDhabiPageTest` pins it.
- Photo is a stand-in (the hand to hand flyer photo from the Flyers page); swap for a real Abu Dhabi run photo.
- Prices follow the brief ("from AED 1,500 for 5,000 flyers", AED 300 per 1,000) and are written "approx." as the site rule. **They differ from the Dubai Flyers page** (AED 0.24 per flyer, minimum run 10,000, starter 10,000 for AED 2,400): confirm with the owner which is right before the production push.
- The closing CTA links to `/outdoor-advertising/flyers-distribution/sharjah`, which does not exist yet (404 until built).
- Links in the text: Dubai flyers page, blog `best-areas-flyer-distribution-uae` (post 759), cost guide `flyer-distribution-cost-in-dubai-2026-rates-and-response-guide` (post 924).
- **Links to add on other pages, not done yet:** Flyers service page (H2 Areas We Cover and the Sharjah/Abu Dhabi FAQ), best areas blog (Abu Dhabi H2 intro), cost guide (rates by area table, "Abu Dhabi"), Sharjah flyer page (closing CTA, once it exists), `/outdoor-advertising/abu-dhabi` (words "flyer distribution in Abu Dhabi").
- After the production push: rebuild the sitemap and request indexing (IndexNow / Search Console).

**Live check of 2026-12-28** (hero intro without its link; new linked line under the three method blocks). Rows applied **local (#2092, #2095) and staging (#2074, #2077)**; **production (#2072, #2075) done, cache purged, checked 2026-12-28**.
- Code (deployed 2026-12-28, commit 6986796): `service-v2.css` (`.sv2-fad-how-note`) + rebuilt `service-v2.min.css` and `min-manifest.json`; `FlyersAbuDhabiPageTest`.
- `hero`: intro ends "...with a GPS report for every run." (the Dubai sentence and link are removed).
- `fad-methods`: add before the closing `</div></section>` a `<p class="sv2-fad-how-note" data-reveal="up">` with "We run every Abu Dhabi campaign the same way as our flyer distribution in Dubai, with the same GPS report." (link on "flyer distribution in Dubai" to `url(/outdoor-advertising/flyers-distribution)`).
- No schema or meta change.
- **Same deploy, all pages: blog category counts show published posts only** (`ViewServiceProvider`, `BlogController` all-categories pages, sidebar templates used `count($val->blogs)`, drafts included; now `blogs_count`; test `BlogCategoryCountTest`). Flyer category: 28 -> 10. Clear the cache after the deploy (`global_view_data_v2`).

## 46. Flyer Distribution in Sharjah (new page): `/outdoor-advertising/flyers-distribution/sharjah` (2026-12-23, LOCAL ONLY)
**State (2026-12-23):** built and tested locally (services id 134 on local and production). **Production: live** (the owner ran the SQL and deployed the code; I pushed the 13 rows + meta through the API, purged the cache with the DMS Connector, checked the page: 200, title/description as in the brief, one H1, all H2/H3, 4 FAQ, Service + FAQPage + Breadcrumb). **Staging: live** (the services row was added by the owner afterwards, id 134; the 13 rows + meta were pushed and checked the same day). Open: the Abu Dhabi coverflow rows (`fad-areas` rewrite + `fad-areas-js`) are not on staging/production yet; the Sharjah areas row already uses that coverflow and its script row. Owner/SEO brief "Landing page: Flyer distribution in Sharjah". Child of Flyers Distribution (service 17), breadcrumb Home > Outdoor Advertising > Flyers Distribution > Sharjah. Same pattern as section 45.

**Code (deploy to `main` BEFORE the rows):** route `/outdoor-advertising/flyers-distribution/sharjah` + `ServiceController@outdoorAdvertisingFlyersSharjah` (row looked up by `parent_id`, slug `sharjah` is shared with services 131 and others); `Services::getPageKeyAttribute` returns `flyers-sharjah`; `config/v2.php` `fast_pages` + `quiet_marquee` += `flyers-sharjah`; tests `FlyersSharjahPageTest`, `RewrittenPagesPerfTest` PAGES.
**CSS (same deploy):** a `.sv2-fsh-*` block at the end of `public/assets/css/service-v2.css` + rebuilt `service-v2.min.css` and `min-manifest.json`. Photo files `public/assets/img/flyers-sharjah/flyers-sharjah-w480.webp` and `-w960.webp` (stand-in: copies of the Flyers page hand to hand photo; swap for a real Sharjah run photo).
**SQL (each database, before the rows):** `database/sql/flyers_sharjah_service.sql`. Then clear the cache.
**Rows (match by `section_key`; address the service by id):** `styles`, `hero`, `brands-we-work-with`, `fsh-areas`, `fsh-methods`, `fsh-permit`, `fsh-cost`, `fsh-why`, `what-our-clients-say`, `fsh-areas-js` (scripts row, sort 60, same as `fad-areas-js`), `fsh-faqs` (4 Q, type `faq`, ids 910-913), `fsh-quote-cta` (holds the quote modal), `fsh-schema` (Service, areaServed Sharjah, `after_main`). Plain Blade/HTML, no `@if`. Local rows are the source (scripts were scratch).
**Layouts (owner UX rules: every section its own layout, none copied from Abu Dhabi):** `fsh-areas` = the Abu Dhabi areas coverflow (same `sv2-fad-*` markup, CSS and `service-areas-v2.js`, owner request 2026-12-23; the Sharjah copy of the row plus a `fsh-areas-js` scripts row that loads the script); `fsh-methods` two unequal panes (green door to door, light hand to hand) + dashed "both" strip; `fsh-permit` a dark "permit pass" ticket (stamp + heading on the stub, perforated edge with notches, text on the body); `fsh-cost` copy + chips + quote button beside a metric ribbon (the rates are shown as three metric tiles, so this page has **no table**); `fsh-why` tilted photo plate + route stops (one quote / one schedule / one GPS report), then the H3 checklist as the one liquid glass card (floating, two turning waves, glass-sphere icons, colour blobs; float paused by `.hv2-asleep`, off with reduced motion). Load-in: tabs slide, panes and metrics tilt in, tiles pop in turn. No blur layers.
**Meta (url `https://datamysite.com/outdoor-advertising/flyers-distribution/sharjah`):** title "Flyer Distribution in Sharjah | Door to Door & Hand to Hand" (59), description "Flyer and leaflet distribution in Sharjah: Al Nahda, Al Majaz, Al Taawun, Muwaileh and more. Permit included, GPS tracked, from AED 1,500." (138, exactly as in the brief; the meta description keeps "from AED 1,500" without "approx." on purpose), keyword "flyer distribution sharjah".
**Decisions and open items:**
- Methods "both" strip ends with the brief sentence "We run it the same way as our flyer distribution in Dubai, with the same GPS report." (link on the Dubai words; this is where the Dubai link moved when the hero lost its link).
- Hero = H1 + the brief intro (updated brief 2026-12-23: no links in the hero, no "same way we run flyer distribution in Dubai" clause) + the standard quote line + form, nothing added.
- Prices follow the brief exactly (AED 1,500 for 5,000 flyers, AED 300 per 1,000, written WITHOUT "approx."; owner decision 2026-12-23, an exception to the site "approx." rule for this page). Like Abu Dhabi they differ from the Dubai Flyers page: confirm with the owner before any production push.
- Breadcrumb keeps "Flyers Distribution" (the parent service name, same as the Flyers and Abu Dhabi pages) although the brief writes "Flyer Distribution": owner decision 2026-12-23. The short UI labels (area tags, pane titles, route stops, cost chips and tiles) are design labels, not in the brief, and stay.
- Photo is a stand-in (see above).
- **Links to add on other pages, not done yet:** Flyers service page (H2 Areas We Cover and the Sharjah/Abu Dhabi FAQ), best areas blog (Sharjah H2 intro), cost guide (rates by area table, "Sharjah"), Abu Dhabi page closing CTA (already links here), `/outdoor-advertising/sharjah` (words "flyer distribution in Sharjah").
- After the production push: rebuild the sitemap and request indexing (IndexNow / Search Console). Nothing pushed to staging or production yet.
- Pre-existing failing test, not from this page: `AssetPipelineTest` "image hover" scans the end of `service-v2.css` for `filter:` and finds older backdrop-filter lines (`.sv2-ls-glass`, lines ~2558-2842).

**Sync check 2026-12-23 (Abu Dhabi section 45 + Sharjah section 46):** compared every row (title, type, area, sort order, active flag, content) and both metas between local, staging and production through the API: all identical, including the Abu Dhabi areas coverflow rows (`fad-areas` + `fad-areas-js`). The only difference found was production `fad-areas-js` `sort_order` (patched to 60); `styles` differs only by leading spaces the API trims (not a real difference). Production cache purged for both pages, staging cleared; both pages answer 200 on both sites and load `service-areas-v2`.

## 47. Flyer Distribution in Dubai: SEO brief of 2026-12-23 + layout rework (`/outdoor-advertising/flyers-distribution`; local, staging and PRODUCTION done 2026-12-23)
Service 17. Owner brief "Service page: Flyer distribution in Dubai" (new H1, price reset, 13 links, 7 guides, FAQ answers, schema price) plus "entire UX needs rework".

**Code (deploy to `main` BEFORE the rows; on staging since commit `0c0d604` + `a9a8ae8`):** `ServiceController::outdoorAdvertisingFlyersDistribution` pins 7 guides through `blogsBySlug()` (cost, best areas, Marina, Jumeirah, Dubai Mall, real estate, DMCC; a slug missing on a server leaves one card fewer); CSS block `.sv2-fl-*` at the end of `service-v2.css` (+ `.min`, `min-manifest.json`; the cost row reuses `.sv2-fad-*`); optimised card pictures in git `public/assets/img/guides/leaflet-distribution-for-real-estate-projects-in-dubai.webp` and `corporate-flyer-distribution-dmcc-jlt.webp`; test `FlyersDistributionPageTest` (the old checks updated for the new layout).

**Rows (match by `section_key`; PATCH content/edit; nothing created or hidden):**
| key | change |
|---|---|
| `hero` | H1 "Flyer Distribution company in Dubai" (find/replace; intro stays link-free) |
| `flyer-distribution-methods` | bento of 4 formats; brief texts + links (real estate, Jumeirah, Dubai Mall, DMCC, pamphlet vs flyer); H3 "Corporate flyer distribution in DMCC, JLT and Business Bay" |
| `flyer-gps-tracking` | same text; proof tiles + dark "What We Will Not Do" panel |
| `flyer-distribution-areas` | table became 4 area tickets with link chips (Dubai Marina, Jumeirah, Downtown), callout, Sharjah / Abu Dhabi cards + best-areas guide link |
| `flyer-distribution-cost-in-dubai` | brief intro, 5-row Service / Price table (the one table), dark panel, footer + cost guide link; prices written WITHOUT "approx." (brief wording, like Sharjah) |
| `flyer-response` | coral 0.5% to 2% stat, tips as numbered cards, "what is flyer distribution" link; "On 10,000 flyers ... 50 to 200 enquiries" kept (owner decision) |
| `why-dms-for-flyers` | two columns, lamp post + outdoor advertising links, "flyer distribution companies compared" line |
| `flyer-distribution-faqs` | answers 1, 4 and 8 rewritten with links (3 find/replace edits) |
| `flyer-distribution-schema` | `offers` price 1500 AED added |
Hub row `outdoor-advertising-formats-in-dubai` (service 1): the flyers card starts with the link "Flyer distribution in Dubai".
**Later UX rounds, same day (local + staging done; rows by `section_key`):** `flyer-distribution-methods` = interactive format picker (radio tabs, dark stage, one-shot enter animation, no JS); `flyer-distribution-areas` tail = lead-time strip + animated route Dubai > Sharjah > Abu Dhabi (whole-card links) + guide line; **guides are now a slider: NEW content row `flyer-guides` (main, sort 44, loops `$blogs`, carousel shell `sv2-guides`) and the template row `blogs` (69) is HIDDEN** (on production create `flyer-guides`, hide `blogs`; the API refuses `@php` in rows, the row uses inline expressions). Test `FlyersDistributionPageTest` updated (section order has `sv2-flyer-guides`).
**Meta:** description only: "Flyer distribution company in Dubai from AED 1,500 for 5,000 flyers. Door to door and hand to hand, with permit and GPS tracked delivery in one quote." Title unchanged (local/staging title is "Flyer Distribution in Dubai | ..." while the brief quotes the live title "Flyer company Distribution in Dubai | ..."; keep what production has).
**Scripts:** `apply.php` / `hub.php` in the session scratchpad (PATCH by key; re-create from this table if lost).

**Production done 2026-12-23 (code was already on `main`, commit `84b4968`):** all rows above PATCHed by `section_key` through the production API (same scripts as staging), hero H1 + three FAQ answers + schema `offers` by find/replace, hub row `outdoor-advertising-formats-in-dubai` link, meta description, NEW row `flyer-guides` created and `blogs` hidden, then `purge_cache` (/outdoor-advertising/flyers-distribution and /outdoor-advertising). Checked live: one H1 "Flyer Distribution company in Dubai", picker, route and guides slider render, 7 guide cards (DMCC included), no `0.24` / `2,400`, one FAQPage, Service price 1500, hub link present, all 13 linked pages answer 200, indexable. Still to do: request indexing in Search Console; rebuild the sitemap is not needed (URL unchanged).

**Meta update 2026-12-23 (later, staging + production done; local not changed):** title "Flyer Distribution Company in Dubai | Leaflets, Door to Door" (60), description "Affordable flyer and leaflet distribution in Dubai, Sharjah and Abu Dhabi from AED 1,500 for 5,000 flyers. Door to door, GPS tracked, permit included." (150). Production first via the DMS connector `upsert_meta_tags` + `purge_cache`, then staging `meta-tags/upsert` + `/clear-cache`. This replaces the "Meta" line above. Price is written "from AED 1,500" (owner wording, no "approx."). Local DB still has the older meta. **Meta REVERTED later 2026-12-23 (owner: keep the old title) on local, staging and production:** title "Flyer Distribution in Dubai | Door to Door and Hand to Hand" (59), description "Flyer distribution company in Dubai from AED 1,500 for 5,000 flyers. Door to door and hand to hand, with permit and GPS tracked delivery in one quote." (150). This supersedes the "Meta update" paragraph above (its title/description are no longer live). Keywords stay deleted on staging and production; local still has them. Caches cleared everywhere.
**H1 (hero row id 61 on both, find/replace) changed to "Flyer Distribution Company in Dubai" (capital C) on staging and production 2026-12-23, caches cleared; LOCAL hero row and `FlyersDistributionPageTest` line 29 still say "company".** Meta keywords also deleted (set to empty/null) on staging and production the same day, cache purged on both.

**Open items:**
- The DMCC post `corporate-flyer-distribution-dmcc-jlt` (production id 979) is NOT in the staging database: its link 404s and the guide slider has 6 cards there. It is live on production (7 cards). It was copied to the LOCAL database only (banner downloaded to `public/storage/blogs`).
- Prices differ from Abu Dhabi ("approx.") and the old Dubai numbers (AED 0.24, 10,000 minimum): the brief is the new source for Dubai and Sharjah; Abu Dhabi still says "approx.": confirm one wording.
- Breadcrumb stays "Flyers Distribution" (brief says "Flyer Distribution"): owner decision 2026-12-23, no SQL.
- Links to this page from the blogs: each blog tab of the brief has its own link (not part of this task).
- `AssetPipelineTest` "image hover" is a known failure (see section 46), not from this page.

## CRO release: tracking, forms, mobile (2026-12-28, code only, affects every page)

| Part | Local | Staging | Production |
|---|---|---|---|
| Code (see project-map 2026-12-28) | Done, not committed | Not deployed | Not deployed |

- No SQL and no database rows. After a deploy: clear the Laravel cache (`bootstrap/app.php` changed) and purge LiteSpeed.
- Then publish the Tag Manager changes in `gtm-changes.md` (only after the code is live).
- Until then the quote popup's new `formSubmitEvent` makes its leads count like the other forms (including the wrong `purchase` event).

## Server errors under load (2026-12-28), code needs a deploy
- Cause (live `laravel.log`): the host refused MySQL connections (`[2002] Operation not permitted`) when about 20 pages opened together (08:27 UTC); 10 pages answered 500. A few separate errors during each deploy (`routes/dms_admin.php` briefly missing).
- Code: `ViewServiceProvider` reads meta/snippets/header data once per request; `app/Database/RetryingMySqlConnector.php` (bound in `AppServiceProvider`) retries only that refusal (100/300/700 ms); test `ServerLoadTest`. `/celebrity-marketing` warm cache reads 120 -> 28.
- Server, owner: set `CACHE_STORE=file` and `SESSION_DRIVER=file` in the live `.env`, then clear the config cache; ask Hostinger which limit was hit. Deploy at a quiet time.
- After the deploy: one burst of 20 pages on staging, then check the live log for new `[2002]` lines.

## 48. DOOH in Metro: SEO brief rebuild (`/transit-media/metro-ads/dooh-in-metro`, 2026-12-29, ON STAGING AND PRODUCTION)
Service 59. Legacy rows replaced with V2 blocks; H1 and URL unchanged.

**Code (deploy BEFORE the rows):** CSS `.sv2-dm-*` at the end of `service-v2.css` (+ `.min`, `min-manifest.json`); `app/Support/process-art.php` key `dm-process`; `config/v2.php` `fast_pages` + `quiet_marquee`; `ServiceController@transitMediaMetroAdsDOOH` pins three guides (what is DOOH, metro cost, programmatic); `public/assets/img/guides/how-much-does-metro-advertising-really-cost-in-dubai-2026{,-w480}.webp`; tests `DoohInMetroPageTest`, `RewrittenPagesPerfTest`, `OutdoorProcessBookTest`.

**Rows (by `section_key`):**
| key | area / sort | on production |
|---|---|---|
| `hero` | main 20 | update |
| `brands-we-work-with`, `dm-what-is`, `dm-case-studies`, `dm-cost`, `dm-why`, `dm-screens`, `dm-what-to-show`, `dm-stations`, `dm-industries`, `dm-process` | main 22-40 | create |
| `blogs`, `faq` (12), `dooh-in-metro-quote-cta` | main 110 / 120 / 130 | update |
| `dm-service-schema` | after_main 140 | create |
| `what-is-dooh-in-dubai-metro`, `clients`, `case-studies`, `why-choose-dooh-advertising-in-dubai-metro`, `advantages-of-dooh-advertising-in-dubai-metro`, `strategic-locations-for-dooh-in-dubai-metro`, `how-datamysite-delivers-dooh-advertising-success`, `why-dooh-in-dubai-metro-is-the-future-of-advertising` | | hide |

Parent page `/transit-media/metro-ads` (service 55), row `comprehensive-metro-advertising-services-by-datamysite`: one added sentence linking "DOOH in metro advertising" to this page.

**Meta:** title "DOOH in Metro Advertising Dubai: Digital Station Screens"; description "DOOH in metro advertising in Dubai from approx. AED 5,000 a month. Run video ads on platform and concourse screens on the Red and Green Lines."

**Name:** `services` 59 = "DOOH Advertising in Dubai Metro" (production and local). **Open:** staging still says "DOOH in Metro" (breadcrumb, quote form); the API cannot rename a service, so change it in the staging admin.

**Applied 2026-12-29:** code `534c1e5` live on both sites; rows, meta and the parent-page sentence written to staging, then production; production LiteSpeed and Laravel caches purged for both URLs. Checked on both: 7 page sections, 1 table, 4 case studies, FAQPage (12) + one Service + BreadcrumbList, the six owner anchor texts, the parent link. IndexNow not submitted.

**Apply:** `apply.ps1 -Base <site>` + `build.php` in the 2026-12-29 session scratchpad (re-create from the local rows through the API if lost).

**Before staging / production:** the case studies Nike, Oscar Luxury Auto, Lenskart UAE, AYS DEVELOPERS must exist there; the programmatic post (slug `programmatic-dooh-advertising-dubai`) must be published or its card is missing; look for an admin snippet on this URL that would duplicate the Service / FAQPage schema.

**Open (owner):** the metro ads hero still says AED 20,000 for in-station digital screens and the metro cost post says AED 8,000 to 25,000 per screen, this page says approx. 5,000; the cost post says 670,000+ daily riders, this page 600,000+.

## 49. DOOH SEO edit pack: 8 posts, 2 service pages, price alignment, 9 redirects (2026-12-29)

Source: `DOOH Advertising.docx` (owner). Found already on **production** before this task (pasted by hand): the 7 rewritten posts, the programmatic post and both service pages, matching the document word for word.

**Price wording (owner, 2026-12-29):** pages this pack changes say "from AED ..." with no "approx.", including DOOH in Metro. Other pages keep "approx.".

**Staging / local:** posts and meta synced down from live (10 posts, incl. the Sheikh Zayed Road guide and digital vs static, so their text matches), then the changes below.

**Changes (all environments):**
- Ad design post: 3 inline base64 photos (about 860 KB of page) replaced by `public/assets/img/dooh/case-*.webp` (code, deploy first).
- "DMS" written out in the What is DOOH, Sheikh Zayed Road and digital vs static posts.
- Old prices: price list post (DOOH 800 per screen + link, mall 3,000, metro 5,000), Metro cost post (platform screens from 5,000), Sheikh Zayed Road guide (digital from 80,000), billboards page rows `billboard-sizes-and-prices-in-dubai` + FAQ (from 25,000 / 80,000 on SZR), metro ads hero + meta (5,000).
- DOOH in Metro: "approx." removed from rows `hero`, `dm-cost`, `faq`, `dm-service-schema` and meta.
- 9 redirects (8 to the DOOH page, the "what is" guide to the DOOH meaning post); the 9 posts set to draft.
- Locations post: tags "DOOH advertising dubai" and "DOOH Ads dubai" removed (local DB; **staging and production: admin panel**, the API cannot edit tags).

**Backups of every changed row, post and meta:** `storage/app/private/dooh-backup/` on the local PC (`local-`, `staging-`, `live-` files).

**Left to the owner:** admin snippet "Rating Schema - DOOH Advertising" (10,000) then activate `service-schema`; link Oscar Luxury Auto case study to the DOOH page; Search Console indexing; section 8 of the document.

**Status 2026-12-29:** local and staging DONE (code `0b9bf2a` pushed to `staging`; 16 pages and 9 redirects checked). **Production PENDING the owner:** (1) merge the images to `main`; (2) ad design post inline photos to files; (3) "DMS" in the What is DOOH, Sheikh Zayed Road and digital vs static posts; (4) price rows/posts/meta above; (5) DOOH in Metro "approx." removal; (6) 7 redirects (ids 211, 212 already exist) and set the 9 posts to draft; (7) locations post tags in admin; (8) purge, IndexNow. The other rewrites and the two service pages are already live.

**Not in the pack, still quoting old figures:** digital vs static post table (digital average AED 70,000); price list post elevator screens "from AED 5,000 for a building cluster".

**2026-12-29, later: PRODUCTION DONE.** Supersedes the "Production PENDING" list above. Merged to `main` by the owner; all content changes, 7 redirects, 9 drafts, cache purge and IndexNow (16 URLs) applied to production through `/api/v1`; 16 pages and 9 redirects checked.

**Prices follow section 2 of the edit pack (owner):** also applied on local, staging and production: price list elevator 1,200 per screen, "up to" removed from the DOOH, mall, elevator, hotel, metro and airport rows; Sheikh Zayed Road guide and digital vs static "From 25,000 (from 80,000 on Sheikh Zayed Road)"; Metro cost post station LED "From 15,000". Backups: `storage/app/private/dooh-backup/` (`original/` and `*-before-fix2-*`).

**Still open (owner, admin panel):** locations post tags on staging and production; snippet "Rating Schema - DOOH Advertising" then `service-schema`; Oscar Luxury Auto case study link.

**Admin snippets (2026-12-29, checked):** the owner fixed both on production: "Rating Schema - DOOH Advertising" (lowPrice 800, name = H1; `service-schema` stays inactive while it exists) and the billboards FAQ body snippet (no AED 70,000 left). **Staging:** the billboards FAQ snippet still says AED 70,000; delete it in the staging admin.

## 50. PR services SEO edit pack: 7 new pages, 5 page edits, 9 blogs, 57 redirects (2026-12-30)

Source: `PR Services_ SEO Edit Pack (20 pages).docx` (owner). Prices "from AED ..." with the note "The price will depend on the outlets and the work". Blog cards on Gulf News / Forbes / Khaleej Times changed in `ServiceController` (hold lifted).

**Code:** 7 routes + `ServiceController` methods, `Services::page_key` (`pr-abu-dhabi`), `config/v2.php`, `process-art.php`, `.sv2-prc-*` CSS (+ min + manifest), tests (`PrChildPagesTest` and the five page tests).

**SQL:** `database/sql/pr_children_service.sql` (7 `services` rows under id 3, safe to run twice). Run it before loading the new pages' rows.

**Rows and meta:** match by `section_key` from the local DB: 7 new pages (all rows), the 5 live pages (edited and new `pr-*`, `gn-*`, `forbes-*`, `kt-*`, `an-*` rows, sort order, meta).

**Blogs:** `database/content/pr-blogs/*.json` (heading, short_description, description, faq_schema, meta); built from live bodies, applied to the local DB only. Production ids: 966, 965, 892, 886, 789, 776, 472, 467, 394.

**Release order (production, only on the owner's go-ahead):** merge code -> SQL -> 7 new pages -> 5 page edits -> blogs -> 57 redirects (document section 5; no chains) -> `unpublish_blogs_hidden_by_redirect` -> `rebuild_sitemap` -> `purge_cache` -> `submit_indexnow`. Then `check_urls` on all 57 (one 301 hop, then 200).

**Open (owner):** hero photos of the 7 new pages are stand-ins; document section 8 (Google Business Profile, LinkedIn, reviews, list sites, Quora/Reddit); Search Console indexing and Rank Tracker keywords.

**Status 2026-12-30:** code `4ce57a6` live on staging. Rows and meta of the 5 edited pages copied to staging by `section_key` (staging matched the pre-edit snapshots), cache cleared, all 5 checked (200, one H1, one FAQPage, new titles). **Waiting:** (1) the owner runs `database/sql/pr_children_service.sql` on the staging DB; until then the 7 new pages answer 404 and links to them from the 5 pages are broken on staging; (2) then rows/meta of the 7 pages, check and PageSpeed. Blogs and redirects are not on staging. Production untouched.

**Release done 2026-12-30:** code merged and SQL run by the owner; on production and staging: 7 new pages (rows, meta), 5 page edits, 9 blogs, 57 redirects (all one 301 hop to 200), the 57 old posts set to draft one by one (not with the bulk tool: it would also draft 2 unrelated JLT local SEO posts that have redirects), sitemap rebuilt, cache purged, 21 URLs sent to IndexNow. Backups of the old blogs: `storage/app/private/pr-backup/` (local PC). This supersedes the "pending" notes above.

**Interactive UX (2026-12-30, code only, no rows):** `service-v2.js` / `.sv2-ux` CSS turn the `.sv2-prc` blocks into tabs, a number picker, a walk-through and a self check; the flat card and line-accent blocks are 3D liquid glass **on the 12 PR pages only** (owner: other services stay unchanged) (design rule `.claude/rules/service-page-ux.md`). **Live on production 2026-12-30** (`main` = `staging` = `2b0a0e3`, cache purged).

## 51. Elevator Advertising SEO edit pack (6 pages + 14 redirects), released 2026-12-30

Source: `Elevator Advertising_ SEO Edit Pack (6 pages).docx` (owner). Released on the owner's request the same day.
Prices are written "from AED ..." (the "approx." rule was removed by the owner on 2026-12-30).

### 51.1 `/digital-advertising/elevator-advertising` (service 15): done on local
- **Meta:** title `Elevator Advertising Company Dubai | Lift Screens, Ads & Rates`; new description (see `meta_tags`). H1 and URL unchanged.
- **Rows (match by `section_key`):** update `hero`, `el-what`, `el-formats`, `el-compare`, `el-rates`, `el-locations`, `el-buildings`, `el-packages`, `el-specs`, `el-why`, `faq` (20), `elevator-advertising-schema`; create `el-near-you` (41), `el-uae` (42), `el-choose` (49), `el-oscar` (51). Sort: `el-buildings` 43. `el-process` unchanged.
- **Redirects (301) to this page, 7 posts, unpublished first (the redirect API requires it):** ids 254, 105, 104, 273, 20, 822, 173 (slugs: doc section 4). On a server, unpublish them, then add the redirects.
- **Code (deploy first):** `.sv2-elx-*` at the end of `service-v2.css` (+ min + manifest; scoped to the elevator pages), `ServiceController` guide pins. Test `ElevatorAdvertisingPageTest`.
- **Left out on purpose:** the doc's "Examples of elevator campaigns" table (results attributed to Noon, Dubai Tourism, a Dubai Mall campaign naming Chanel / Rolex / Louis Vuitton; no proof DataMySite Marketing ran them).
- **Changed from the doc:** hero buttons stay replaced by the quote line; the two extra tables are pickers (one table per page); "Printing runs about AED 200 to 800" became "Printing starts from AED 200 per panel" (doc section 2).
- **Open:** production snippet "Rating Schema - Elevator Advertising" (empty on local): check it is gone before `elevator-advertising-schema` is active. Format pictures are still drawn stand-ins.

### 51.2 `/digital-advertising/elevator-advertising/residential-lift` (service 88) and 51.3 `.../commercial-lift` (service 89): done on local
- **Meta:** new titles and descriptions (see `meta_tags`). H1: `Residential Elevator Advertising in Dubai`, `Commercial Lift Advertising in Dubai`.
- **Rows (match by `section_key`):** `hero`, new `rl-*` / `cl-*`, `faq` (12 each), `rl-schema` / `cl-schema` (area after_main); clients 22, case studies 33, reviews 57, blogs 120, CTA 130. Old legacy rows are `is_active=false` (hidden, not deleted), including the residential `scripts` row with the old FAQPage: hide the same rows on the server so the schema is not doubled.
- **Redirects (301), unpublish first:** residential: `residential-lift-ads-dubai-daily-reach-in-buildings`, `targeting-high-income-residents-elevator-ads-in-dubai-towers`; commercial: `how-datamysite-turns-elevators-into-high-roi-ad-spaces-in-dubai`, `elevator-advertising-dubai-residential-commercial-lifts`, `commercial-lift-ads-dubai-impactful-indoor-branding`.
- **Code:** `.sv2-elx-*` CSS, `config/v2.php` (`fast_pages`, `quiet_marquee`), `process-art.php` `rl-process` / `cl-process`, `ServiceController` guide pins.
- **Changed from the doc:** the two campaign stories are labelled "An example plan, not a reported result" and their result figures are left out; "Printing starts from AED 200"; extra tables are pickers.

### 51.4 Three blogs: done on local
`/elevator-screen-advertising-in-dmcc-modern-solutions-for-smart-branding` (local id 521), `/elevator-advertising-jbr-hotels-engage-tourists` (533), `/how-much-does-elevator-advertising-really-cost-in-dubai` (854). Owner does blogs on production, so these go there only when asked.
- **Fields:** `heading`, `banner_alt`, `short_description`, `description` (with the visible 10 FAQs), `faq_schema`, `read_time`, `updated_at`; meta title and description (cost guide title now says 2027). Slugs unchanged.
- **Redirects (301), unpublish first:** `lift-advertising-in-jbr-hotels-promote-luxury-brands-to-tourists` -> JBR blog; `elevator-advertising-cost-in-dubai-2026-rates-and-roi-guide` -> cost guide.
- **Code (deploy first):** `BlogController::PINNED_RELATED` (related cards), `blog-detail-v2.blade.php` (cards that open a service page).
- **Kept as the doc asks, owner to be sure they are real:** DMCC fintech case study (already live), JBR "Real Impact", JBR jewellery campaign with 25% / 320 scans / 15% (figures taken from the old JBR blog).
- **Local backups:** `storage/app/private/elevator-backup/`.

### 51.5 Release, 2026-12-30
- **Code:** `df541f7` on `staging` and `main` (rollback tag `prod-before-elevator`). No SQL.
- **Staging and production content (through `/api/v1`):** rows of services 15 / 88 / 89 by `section_key` (only the fields this pack changed), 3 blogs, 6 meta rows, 14 old posts set to draft, 14 redirects. All read back the same as local; all 14 old URLs are one 301 hop to 200. Backups of what was there before: `datamysite-release-backup/2026-12-30-elevator-<host>/` (that PC only).
- **Production only:** sitemap rebuilt, cache purged, the 6 URLs sent to IndexNow.
- **OPEN (owner, admin panel):** snippet "Rating Schema - Elevator Advertising" is still active on production. It puts the old Service (from AED 5,000) and 7-question FAQPage in the head of `/digital-advertising/elevator-advertising`, and the page's own schema with 20 FAQs is not output. Replace its content with a comment, then purge the cache.
- **Note:** `GET /api/v1/blogs/lookup` answers 404 (the `blogs/{blog}` route is declared first). Use `GET /api/v1/blogs?slugs=...&lite=1`.

## 52. Outdoor Advertising SEO edit pack, released 2026-12-30

Source: `Outdoor Advertising_ SEO edit pack.docx` (owner). Released to staging and production on the owner's request the same day.

### 52.1 Service pages (match rows by `section_key`, address services by id/URL: the slugs are shared with other pages)
- `/outdoor-advertising` (local service 1): new rows `choose-outdoor-company`, `outdoor-advertising-uae-emirates`; updated hero, intro, formats, locations, price table ("for 2027"), process step 3, FAQs (23), schema. Meta title and description.
- `/outdoor-advertising/sharjah` (131): new `sh-roads`, `sh-business`; FAQs (17), cost table, schema, meta.
- `/outdoor-advertising/ajman` (132): new `aj-format-fit`, `aj-roads`, `aj-seasons`; FAQs (17), cost table, schema, meta.
- `/outdoor-advertising/abu-dhabi` (130): new `ad-roads`, `ad-plans`, `ad-artwork`; FAQs (17), cost table, schema, meta description (title unchanged).
- Digital unipole now "from AED 30,000" on `/outdoor-advertising/unipoles` (rows `digital-unipoles`, `unipole-advertising-cost-in-dubai`, `unipole-faqs`) and `/digital-advertising` (`da-solutions`, `da-prices`).
- Local backups of the old rows, posts and meta: `storage/app/private/outdoor-backup/`.

### 52.2 Blogs (edited from the production copies of 2026-12-30)
- Formats post renamed `top-outdoor-advertising-formats-in-dubai-for-every-budget` -> `types-of-outdoor-advertising` (meta URL moves with it; its 301 is in the redirect set).
- Text changes: Dubai Mall guide (+2 FAQs), best locations (2027), UAE (2027), ad rules, first campaign, events, digital vs outdoor, ROI (client results), price list and Abu Dhabi rate guide (2027), link changes on 6 posts.
- Production only, not in the local database: change the link "outdoor advertising formats in Dubai for every budget" on `/types-of-billboards` to `/types-of-outdoor-advertising`; `/elevator-advertising-dubai` needs its link changed only if it is still published.
- The owner edits blogs on production: read each post again before writing to it.

### 52.3 Redirects (43, all 301)
Local `redirects` rows with note `Outdoor SEO edit pack` (list also in the pack). On a server: publish the new text first, then unpublish each old post and add its redirect through `/api/v1/redirects`, then rebuild the sitemap, purge the cache, check one hop to 200.

### 52.4 Code (deploy first)
`.sv2-odx` rules at the end of `service-v2.css` (+ min + manifest), one link in `services-new/outdoor-advertising/index.blade.php`, the "RTA" drawing label now "Mada Media" in `app/Support/process-art.php`, tests. No SQL.

### 52.5 Changed from the pack / open points for the owner
- "DMS" written "DataMySite Marketing" everywhere.
- ROI post: the client results are copied from the retired posts; nobody has verified them.
- Price points to confirm: Ajman is said to cost less than Sharjah, but its unipole is AED 25,000 against 20,000; bridge banner AED 12,000 in Sharjah against 65,000 in Ajman.
- `/digital-advertising/dooh-advertising/digital-unipole` and some older posts still say digital unipoles from AED 60,000.
- The home page FAQ still quotes the old averaged outdoor prices; the pack did not cover the home page.
- Pack section 8 (links, directories, Google Business Profile, case-study page, Ahrefs) is outside the code.
- Local `.env` now has `SITEMAP_AUTO=false` and `INDEXNOW_AUTO=false`: before this, saving or unpublishing a post locally pinged IndexNow for the live URL and called the live `/update-sitemap`.

### 52.6 Release, 2026-12-30
- **Code:** `2cd114c` on `staging` and `main` (rollback tag `prod-before-outdoor-seo-2026-12-30`). No SQL.
- **Content (through `/api/v1`, staging then production):** rows of the 6 service pages (only what the pack changed), 17 blogs, meta, 42 old posts set to draft (the 43rd URL is the renamed formats post), 43 redirects. Production also got the `/types-of-billboards` link.
- **Checked on both:** 43 one-hop 301s to 200 pages, old URLs gone from the sitemap, one H1 per page, JSON-LD parses. Production cache purged (it served the old blog titles until then).
- **Overwritten on staging:** 3 posts that differed from production (best locations, price list, startups billboard post); production had no differences.
- Backups of what each server had: `datamysite-release-backup/2026-12-30-outdoor-<host>/` (that PC only).
- **Hub duplicate `Service` block:** the owner deleted it from the admin snippets on 2026-12-30; production checked (one `Service` block). Staging still outputs two (its own admin panel).

## 53. Taxi Advertising SEO edit pack (6 pages + 1 blog rewrite + 13 redirects), released 2026-12-31

Source: `Taxi Advertising_ SEO Edit Pack (7 pages).docx` (owner). Released to staging and production on the owner's request the same day.

### 53.1 Service pages (match rows by `section_key`)
- Services 31 (main), 66 red, 65 red airport, 62 Abu Dhabi, 64 blue, 63 pink. No new pages, slugs, H1s or URLs.
- Main: new `tx-*` rows (24-68), `faq` (20), `schema` (area after_main, sort 120). Hidden, not deleted: `why-taxi-advertising-works-in-dubai`, `how-much-does-taxi-advertising-cost-in-dubai`, `why-choose-taxi-advertising-dubai`, `conclusion`.
- Child pages: `hero`, `faq` (12 each), new `rt-*` / `at-*` / `ad-*` / `bt-*` / `pt-*` rows and a `tx-<short>-schema` row (after_main). Old content rows `is_active=false` (66: 5, 65: 5, 62: 7, 64: 5, 63: 5): hide the same rows on a server.
- Meta: new title and description for all 6 (`meta_tags`).

### 53.2 Blogs
- `/taxi-ads-vs-bus-ads-in-dubai-which-works-best-for-your-brand` (local 384): `description`, `short_description`, `faq_schema` (10), `read_time` 7, meta.
- `/taxi-ads-dubai-roi-guide` (760): 8 price edits in `description`, 1 in `faq_schema`, links to 3 retired posts now point to the main page.
- `/advertising-cost-in-dubai-complete-2026-price-list` (936): one table cell, "4,000 (full wrap)" -> "3,500 (full wrap)". **Production copy is newer than local: apply the find/replace there, do not overwrite.** Read 384 and 760 again before writing too.
- Posts 751 (and draft 752): link to the underrated-media post repointed to the main page.

### 53.3 Redirects (13, all 301), unpublish first
Posts 208, 209, 233, 252, 292, 320, 338, 339, 359, 370, 380, 547, 769. Local `redirects` ids 211-223: 11 to `/transit-media/taxi-advertising`, airport post to `.../red-airport-taxi`, ROI cost-and-results post to `/taxi-ads-dubai-roi-guide`.

### 53.4 Transit media hub (service 7)
Taxi rooftop AED 1,250 -> 1,500 (`hero`, `transit-costs`, `transit-faqs`), taxi full wrap AED 2,900 -> 3,500 (`transit-costs`). Old rows: `storage/app/private/taxi-backup/rows-7-hub.json`.

### 53.5 Code (deploy first), no SQL
`.sv2-tx` block at the end of `service-v2.css` (+ min + manifest), `ServiceController::taxiGuides()` (guide cards), `BlogController::PINNED_RELATED` (vs-bus blog), `process-art.php` (`tx-permits`, `rt-process`, `ad-process`, `bt-process`, `pt-process`), `config/v2.php` (`fast_pages`, `quiet_marquee`), smaller `service-new/taxi-advertising-w960.webp`, old links in two unused `services-new/transit-media` views. Tests `TaxiAdvertisingPageTest`, `RewrittenPagesPerfTest`.

### 53.6 Admin snippet (no API)
"Rating Schema - Taxi Advertising" (local id 29) added a second `Service` block on the main page. Blanked to a comment in the local database (copy in `taxi-backup/snippet-29.json`). **Do the same by hand in the staging and production admin panels**, then purge the cache.

### 53.7 Open points for the owner
- Bus prices in the vs-bus blog (from AED 5,000 / 8,000 / 25,000, as briefed) do not match the local bus page (service 32 hero: sides from AED 15,000; service 53 FAQ: from AED 8,000 a bus).
- Posts outside the brief still quote old taxi prices in their meta (`/taxi-advertising-dubai`, `/who-offers-customizable-ad-placements-on-taxis-in-dubai`, `/how-dms-turns-dubais-taxi-network-into-a-branding-powerhouse`, `/transit-media-advertising-dubai-cost-guide-2026` among them).
- Ajman outdoor page (rows `aj-format-fit`, `aj-prices`) lists "Full taxi wrap from AED 5,000 a month"; the taxi brief says Ajman taxis are quoted per campaign. Not changed.
- Review date on the main page is 31 December 2026 (`tx-reviewed`).
- Brief section 8 (Google Business Profile, reviews, directories) is off-site work.
- Backups of the old rows, meta, posts and redirects: `storage/app/private/taxi-backup/`.

### 53.8 Release, 2026-12-31
- **Code:** `170f2f5` on `staging` and `main` (rollback tag `prod-before-taxi-2026-12-31`). No SQL.
- **Content (through `/api/v1`, staging then production):** rows of services 31 / 66 / 65 / 62 / 64 / 63 by `section_key`, 3 hub rows of service 7, 3 blogs, 7 meta rows, 13 old posts set to draft, 13 redirects, links on posts 751 / 752.
- **Checked on both:** pages 200 with one H1, JSON-LD parses, FAQ counts, no links to the old posts, 13 one-hop 301s, old URLs absent from the sitemap. Production cache purged; 10 URLs sent to IndexNow.
- **OPEN (owner, admin panel):** snippet "Rating Schema - Taxi Advertising" is still active on production, so `/transit-media/taxi-advertising` outputs two `Service` blocks. Replace its content with a comment and purge the cache. Staging outputs one.
- Backups of what each server had: `datamysite-release-backup/2026-12-31-taxi-<host>/` (that PC only).

## 54. Boat Advertising SEO edit pack (1 service page + 5 redirects), released 2026-12-31

Source: the owner's "Boat advertising: SEO edit pack". Released to staging and production on the owner's request the same day.

### 54.1 Page rows (service 77, match by `section_key`)
- New: `boat-what`, `boat-why`, `boat-types`, `boat-yacht`, `boat-cost`, `boat-vs-billboard`, `boat-routes`, `boat-season`, `boat-permits`, `boat-own`, `boat-process`, `boat-design`, `boat-ideas`, `boat-industries`, `boat-examples`, `boat-choose`, `boat-agency`, `boat-schema` (area `after_main`, sort 130).
- Updated: `hero`, `faq` (20 questions), `clients` (sort 22), `case-studies` (sort 30 + a `<p data-sv2-case-note>` paragraph).
- Hidden, not deleted: `what-is-boat-advertising`, `why-choose-boat-advertising-in-dubai`, `types-of-boat-advertising-in-dubai`, `popular-routes-for-boat-advertising-in-dubai`, `why-choose-datamysite-for-boat-advertising`.
- Kept: `blogs`, `what-our-clients-say`, `boat-advertising-quote-cta`, styles.
- Meta: new title, description and 10 keywords for the page.
- `services.name` (no API, SQL only): must be "Boat Advertising in Dubai". Production already is; check staging: `UPDATE services SET name='Boat Advertising in Dubai' WHERE slug='boat-advertising';`

### 54.2 Blogs and redirects
- Year 2026 -> 2027 in heading, short description and meta title of `/how-much-does-led-screen-advertising-cost-in-dubai-2026` and `/taxi-ads-dubai-roi-guide` (URLs and dates unchanged). Read the server copy first; production may be newer.
- Unpublish, then 301 to `/transit-media/boat-advertising` (same day as the new page text), note "Boat SEO edit pack": `ad-to-sea-advertising-dubai-trends`, `ad-to-sea-visibility-boat-ads-dubai`, `marine-advertising-agency-dubai`, `datamysite-introduces-its-own-floating-advertising-boat-in-dubai`, `boat-advertising-dubai-creative-branding-on-water`. Then check the sitemap no longer lists them.
- `/advertising-companies-in-dubai`: the live page has a "Top Marine Advertising Agency in Dubai for Waterfront Brands" card; point it to the boat page (brief, section 6). The local copy has no such link, so do it on the server.

### 54.3 Code (deploy first)
`ServiceController::transitMediaBoat()` (3 pinned guide cards), `process-art.php` (`boat-process`), `config/v2.php` (`fast_pages`, `quiet_marquee`), `services-v2/page.blade.php` (case-study note), `.sv2-boat` block at the end of `service-v2.css` (+ min + manifest), `public/assets/img/boat/`. Tests `BoatAdvertisingPageTest`, `RewrittenPagesPerfTest`.

### 54.4 Open points for the owner
- The "Examples of Boat Campaigns" results and the "Dubai Tourism" client are published as the brief writes them: confirm they are real.
- The own-boat photo is the old blog banner; its screen shows Qatar Airways / Starlink creative.
- The hero background (kept as the brief says) shows a boat with a US TV advert and does not look like Dubai.
- DMA procedure link (the pasted brief had lost it): `pcfc.ae/en/Service%20Documents/PCFC-DMA-MBD-CP-01,%20Marine%20Advertisment.pdf`.
- Section 8 of the brief (Google Business Profile, reviews, social, forums, directories) and the Search Console request are off-site work.
- Backup of the old local rows, meta and posts: `storage/app/private/boat-backup/`.

### 54.5 Release, 2026-12-31
- **Code:** `c2ef79f` on `staging` and `main` (rollback tag `prod-before-boat-2026-12-31`).
- **Content (through `/api/v1`, staging then production):** 20 rows written, `clients` and `case-studies` re-ordered (note appended), 5 old rows hidden, page meta, 2 blog retitles, 5 posts to draft, 5 redirects.
- **Checked on both:** page 200, one H1, one table, one Service / FAQPage (20) / BreadcrumbList, own links and images 200, 5 one-hop 301s, old URLs out of the sitemap and off `/advertising-companies-in-dubai` (its "marine agency" card was an automatic related card, so no edit was needed). Production cache purged; 9 URLs sent to IndexNow.
- **OPEN (staging only, SQL):** the H1 and breadcrumb read "Boat Advertising" until `UPDATE services SET name='Boat Advertising in Dubai' WHERE slug='boat-advertising';` is run on the staging database, then `/clear-cache`.
- Backups of what each server had: `datamysite-release-backup/2026-12-31-boat-<host>/` (that PC only).
- Full test run before release: 422 passed, 4 failed (hover-zoom CSS check, Lamp Post and Unipoles section order, Abu Dhabi outdoor headings; none are this pack).

## 55. Lamp Post Advertising SEO edit pack, released 2026-12-31

Source: `Lamp Post Advertising_ SEO Edit Pack.docx` (owner). Local build, then staging and production on the owner's request ("update code and dbs").

### 55.1 Page rows (match by `section_key`, address services by id: city slugs are shared with other pages)
- `/outdoor-advertising/lamp-post` (52): new `lp-what-is`, `lp-permits`, `lp-measure`, `lp-agency`, `lp-uae`; rewritten `hero`, formats, roads/areas, cost, artwork, FAQs (20), schema; extended why-brands, poles, comparison, process, case studies; new sort order. Meta title and description. URL, H1 kept.
- `/outdoor-advertising/abu-dhabi` / `sharjah` / `ajman`: new `ad-lamp-posts` / `sh-lamp-posts` / `aj-lamp-posts`, 3 FAQs each (20 total), neighbouring rows re-ordered.

### 55.2 Blogs and redirects
- Price edits on `localized-advertising-uae` (table title and intro also 2027), `abu-dhabi-advertising-costs-2026-rate-guide`, `digital-vs-outdoor-advertising-dubai` (link), `megacoms-advertising-dubai-outdoor-media-solutions`; the marketing and unipole cost guides also moved 2026 -> 2027 (heading, text, FAQs, meta; URLs unchanged).
- 3 posts to draft + 301 to `/outdoor-advertising/lamp-post`, note "Lamp post SEO edit pack". `/lamp-post-advertising-dubai` redirect unchanged.

### 55.3 Code, no SQL
`.sv2-lp` block at the end of `service-v2.css` (+ min + manifest) and the "Mada Media permit" drawing label in `process-art.php` (both first shipped inside the boat commit `c2ef79f`, which picked them up mid-build). Tests `LampPostPageTest` (rewritten), three city page tests (FAQ count 20).

### 55.4 Open points for the owner
- Ajman is priced per unit at AED 1,500 against AED 300 per pole in Dubai; published as the pack writes it.
- The EgyptAir PDF the pack links exists on production but not in local storage.
- Pack section 8 (Google Business Profile, reviews, social, Quora/Reddit, Ahrefs) and Search Console indexing are off-site work.
- Not from this pack: the Abu Dhabi outdoor process book has been missing since the taxi release (duplicate `ad-process` key in `process-art.php`); Unipoles order and hover-zoom tests also fail for older reasons.
- Backup of old local rows, meta and posts: `storage/app/private/lamp-backup/`.

### 55.5 Release, 2026-12-31
- **Code:** `f708c6e` on `staging` and `main` (rollback tag `prod-before-lamp-2026-12-31`). No SQL.
- **Content (through `/api/v1`, staging then production; no server row differed from local):** rows of services 52 / 130 / 131 / 132, 3 meta rows, 6 blogs (find/replace on the server copy), 3 posts to draft, 3 redirects.
- **Checked on both:** 4 pages 200, one H1, one Service / FAQPage (20), 3 one-hop 301s, old URLs out of the sitemap and blog lists, 6 edited posts. Staging cache cleared; production purged; 10 URLs sent to IndexNow.
- Backups of what each server had: `datamysite-release-backup/2026-12-31-lamp-<host>/` (that PC only).

## 56. Airport Advertising SEO edit pack (4 service pages, 2 blogs, 8 redirects), 2026-12-31

Source: `Airport Advertising_ SEO Edit Pack.docx` (owner). Local build; staging and production released 2026-12-31 on the owner's request ("update staging and prod").

### 56.1 Page rows (match by `section_key`, services by id)
- `/transit-media/airport-advertising` (67): new `airport-dxb`, `airport-jetour`, `airport-brands`, `airport-companies`, `airport-guides`; rewritten hero, explained, airports, formats, zones, prices, choose, process, speak, FAQs (20), service schema. Meta title and description.
- `.../private-airport` (68): full rebuild (new `brands-we-work-with`, `pa-*`, `pa-schema`), legacy rows hidden (not deleted), FAQ (12), meta description.
- `.../sharjah-airport` (70): hero, `shj-*` incl. new `shj-budget`, FAQs (12), schema, meta.
- `.../indian-airport` (71): small changes, new `ind-vs-dxb`, `ind-budget`, `ind-good-ad`, FAQs (12), schema, meta.
- Price/link only: service 13 `dooh-screens`, `dooh-rates`; service 30 `airline-pair-airport`; service 94 `case-studies`.

### 56.2 Blogs, redirects, images
- Cost guide rewritten for 2027 (URL unchanged); new post `/jetour-g700-car-display-dubai-airport-case-study` (category 40, author 7); price edits on the price list post and 2 DOOH posts.
- 5 posts set to draft; 6 database redirects (note "Airport SEO edit pack") plus 2 PDF rules in `.htaccess`. The PDF rules need the JETOUR post on that server.
- Images in git: `public/assets/img/airport/`. The JETOUR banner is an upload; `.htaccess` serves the same photo from assets when it is missing, so nothing is copied by hand.

### 56.3 Code, no SQL
`.sv2-airx` and airport glass rules in `service-v2.css`; a blogs row can add a page card with `<a data-sv2-card>` (`page.blade.php`); case-note links kept; `v2_case_url()` (JETOUR 2026 card opens the post); `airportGuides()`; `PINNED_RELATED`; `private-airport` in and `dubai-airport` out of `fast_pages`/`quiet_marquee`; airport drawing labels in `process-art.php`. Tests `AirportAdvertisingPageTest`, `TransitAirPagesTest` and others.

### 56.4 Open points for the owner
- JETOUR terminal: the pack says Terminal 2 departures; the photos look like they may be Terminal 3. Published as written; confirm with Adnan.
- Reach and footfall figures are published as the pack gives them.
- Traveller, hostess and set-up photos are not in the pack yet.
- Pack section 8 and Search Console are off-site work.
- Backup of old local rows, meta, posts and redirects: `storage/app/private/airport-backup/`.

### 56.5 Release, 2026-12-31

- Code: `67daa71` and `8b509ff` on `staging` and `main`. Rollback tag `prod-before-airport-2026-12-31`.
- Database: rows, posts, meta and 6 redirects synced to staging, then production, through the API (no SQL to run). Caches cleared.
- Production meta on the main, Sharjah and Indian pages was still what the pack lists as current, so it was replaced. The cost guide differed only in the old brand wording.
- Extra price and link fixes found in live posts: `why-startups-in-dubai-should-invest-in-billboard-ads`, `why-billboard-advertising-is-key-for-tourism-events-in-dubai` (AED 45,000 airport lightbox to 30,000) and `how-real-estate-firms-in-dubai-leverage-billboard-ads` (link to the retired Dubai airport page).
- Checked on production: 67 rows match local; 11 pages return 200 with one H1 and matching FAQ schema; 8 redirects are one 301 to a 200; sitemap has the JETOUR post and no old address; 22 URLs sent to IndexNow.
- Tests before release: 443 run, 3 failures that predate this pack (hover-zoom CSS, Unipoles section order, Abu Dhabi outdoor process book).
- Server copies from before the sync: `d:/xampp/htdocs/datamysite-release-backup/2026-12-31-airport*` (outside git).
