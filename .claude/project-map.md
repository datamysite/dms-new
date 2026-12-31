# DataMySite — codebase map (as of 2026-11-26, last commit 9ea5b48 + uncommitted service-v2 work)

Read this before exploring. Stack, performance rules, asset build and staging links are in `CLAUDE.md` (not repeated here).
**Pushing DB-driven service pages to production:** [`production-rollout.md`](production-rollout.md) (keep it updated for every such page).
**Parked work:** Google reCAPTCHA on the forms was built and rolled back (2026-12-01): [`captcha-recaptcha-parked.md`](captcha-recaptcha-parked.md) has the code and steps to bring it back.

**Update this file** when you add/move routes, controllers, views, assets, configs, tools or tests.

## Request pipeline (`bootstrap/app.php`)
1. `RewriteProductionUrls` (prepended, outermost): rewrites absolute live links and redirect `Location` to `APP_URL` off production; adds the sub-folder prefix locally.
2. Web group: `RedirectFirstPage`, `AttachLiteSpeedPurge`. Global append: `HandleDbRedirects` (redirects from DB table `redirects`), `StagingNoindex`.
3. CSRF exceptions: `api/chat`, `api/lead`, `api/track`. Alias `verify.api.token` → `VerifyApiToken` (for `/api/v1`).
- `routes/web.php` prepends the view path `resources/views/_v2-overrides` (lets a file there override a view of the same name).
- `routes/redirects.php` is an empty emergency fallback; redirects live in the DB (manage via API/MCP). `config/redirects.php` = settings.

## Routes
### `routes/web.php` (namespace `App\Http\Controllers\web` unless noted)
| URL | Handler → view |
|---|---|
| `/` | `WebController@indexNew` → `web.home-v2` (scroll flow: `js/home-motion-v2.js` + `css/home-motion-v2.css`, loaded before `home-v2.js`: card-deck sections; on large screens Services (spin-in + coverflow) and Case studies (fan) move sideways and `home-v2.js` skips its carousel/card stack on `[data-hscroll]`; off with reduce motion; test `HomeMotionPageTest`) |
| `/services` | `WebController@servicesNew` → `web.services-landing-v2` |
| `/faq`, `/about-us`, `/contact-us`, `/privacy-policy`, `/terms-conditions`, `/client-case-studies` | `WebController@{faq,about,contact,privacy,terms,caseStudies}New` → `web.<page>-v2` |
| `/blogs`, `/blogs/{slug}` (category), `/tag/{slug}` | `BlogController@indexNew/categoryNew/tagsNew` → `web.blogs-v2` |
| `/blogs/categories` | `BlogController@allCategoriesNew` → `web.blogs-categories-v2` |
| `/{blog_slug}` | `BlogController@detailsNew` → `web.blog-detail-v2` — **catch-all, must stay the last web route** |
| ~100 service URLs (`/outdoor-advertising/...`, `/transit-media/...`, `/seo-services/...`, `/radio-advertising/...` etc.) | `ServiceController@<camelName>` → `web.services-new.master-service` |
| `/v2/*`, `/*-new`, `/blogs-new/*`, `/home-new` | 301 to the original URL (old previews) |
| POST `/enquiry`, `/enquiryHelp`, `/enquiryLite` | `EnquiryController` |
| POST `/enquiry/planner` (`throttle:10,1`) | `EnquiryController@planner` + `EnquiryPlannerRequest` (extends `EnquiryRequest`): lead form of the service sections (adds budget and `dates` → `preferred_dates`; no file upload). `service` is fixed server-side ("Outdoor Advertising"). The DB section form gets its URL from `{{ route('enquiry.planner.submit') }}` + `@csrf` (marked `form.sv2-lead-form`, the only form the service template keeps). JSON answer: `{success, message, reference (enquiry id), emailed (visitor confirmation mail sent)}`. |
| POST `/subscribe`, GET `/unsubscribe` | `NewsletterController` |
| `/get-google-reviews` | `ReviewController` (`Services/GooglePlaces`) |
| `/get-aside` | `WebController@getAside` → `web.includes.elements.aside` |
| POST `/api/chat`, `/api/lead`, `/api/track` | `ChatWidgetController` (Anthropic proxy, HubSpot lead, `ChatEvent` log) |
| `/update-sitemap`, `/clear-cache`, `/route-list`, `/broker-growth-mailer` | inline closures (unauthenticated utilities) |
| `/admin/panel/*` (`admin` namespace, `adminAuth`) | login, dashboard, blogs, authors, case-studies (`CaseStudyController`: index/load/create/edit/update/delete), chat-dashboard (`ChatDashboardController`), seo/meta, seo/snippet, seo/pagespeed, newsletter |

Legacy (non-`New`) methods in `WebController`/`BlogController` and `ServiceController-old.php` are kept but unrouted.

### `routes/api.php`
- `/api/v1/*` (`verify.api.token`): blogs (CRUD, publish, lookup), meta-tags (lookup/upsert/bulk-upsert/CRUD), services + sections (CRUD, reorder, deleted, revisions/restore), redirects (CRUD, revisions/undo, check, audit). Controllers: `app/Http/Controllers/Api/*`.
- `/api/mcp/{key?}` → `Mcp\McpServerController` (config `claude_mcp.php`).
- `routes/dms_admin.php` (token `DMS_ADMIN_API_TOKEN`, controllers `Api/DmsAdmin/{Template,FileRedirect,Ops}Controller`): template read/edit/revisions (allow-list in `config/dms_admin.php`), file redirects, cache purge (LiteSpeed), IndexNow, sitemap audit/rebuild, page inspect, duplicate meta, blogs hidden by redirect.

## Service pages (most of the site)
**Content workflow, environments, API access, snippets and per-page state: [`.claude/service-pages-db.md`](service-pages-db.md)** — read it before changing any service page content.
- `ServiceController`: one method per URL; loads `Services` by slug (`mainservice`/`service`/`subservice` + `subservices`) and 3 `Blogs`, returns `web.services-new.master-service`.
- That name resolves to `resources/views/_v2-overrides/web/services-new/master-service.blade.php` → `@include('web.services-v2.page')`.
- `web/services-v2/page.blade.php` (~560 lines) renders the DB rows `service_sections` (active, `sort_order`) inside the V2 design; sets `v2lite/v2crit/v2form/v2keep`.
- The V2 renderer owns selected row types (clients, case studies, blogs, FAQ) rather than rendering their Blade unchanged; the clients heading has a title-case override for Influencer Marketing. Guide cards come from the controller's `$blogs` (some pages pin three slugs with `whereIn` + `FIELD`).
- Section HTML is Blade stored in the DB (edit via MCP/API, revisions kept). Old per-service views remain in `web/services-new/<category>/`.
- `renderService()` (→ `web.services-new.db-page`) is used by one method only; that view file does not exist.

- **DB sections that reuse home blocks** (all inside `.sv2-legacy`, so `service-v2.css` re-applies the home sizes): `what-our-clients-say` (testimonial slider, same `.hv2-q-*` markup driven by `home-v2.js`), `outdoor-advertising-dubai-faqs` (type `faq`: cards `h5.faq-title` + `.card-body`; the template renders H2 + H3 accordion, one FAQPage schema per page, ids carry the row id), `outdoor-advertising-quote-cta` (home "Schedule Your Appointment Today" block, `#hv2-cta`, button `data-sv2-open` opens the quote modal). The same 10 outdoor FAQs are also rows of the home FAQ array (topic `outdoor`).
- **Quote modal** (DB section `speak-with-our-planning-team`): the section is centered copy + a `[data-sv2-open="sv2-quote-modal"]` button; the compact form (2 fields per row, placeholders, hero-form styling via `.hv2-field`) sits in `.sv2-modal`. `service-v2.js` moves the modal to the end of `#hv2` (out of the legacy wrapper), traps focus, closes on Esc/backdrop/`[data-sv2-close]`; after a successful send the modal switches to `.is-sent` (thank-you state with reference). Any DB section can reuse the modal pattern.

## Views (`resources/views`)
- `web/home-v2/`: `master.blade.php` (layout; sections `v2lite`, `v2crit`, `v2form`, `v2keep`, `metaAddition`, `addStyle`, `content`, `addScript`), `header`, `footer`, `popups`, floating call button (`web/includes/call-button.blade.php`, also in the old masters; above the WhatsApp button), `schema` (JSON-LD), `breadcrumbs`, `clients-marquee`, `contact-cards`, `helpers.php`.
- Pages: `web/{home,about,faq,contact,privacy,terms,case-studies,services-landing,blogs,blogs-categories,blog-detail}-v2.blade.php`.
- `partials/service-schema`; `web/emails/*`; `admin/*` (blogs, claude-chat, seo, newsletter, users, layout).
- Legacy, unused by routes: `web/index*.blade.php`, `web/{about,faq,contact,services,terms,privacy-policy,case-studies}.blade.php`, `web/includes/*` (old master/header/footer), `web/blogs/*`, `datamysite-revamp 5.html`.

## Helpers (`resources/views/web/home-v2/helpers.php`)
`v2_url` (internal link → local URL), `v2_links` (rewrite links in stored HTML), `v2_blog_url`, `v2_asset` (serves `.min` via md5 `public/assets/min-manifest.json`, adds `?v=`), `v2_img` (WebP + width/height + srcset + `?v=`), `v2_clients`, `seo_canonical`, `v2_faq_schema`, `v2_snippet_has` (avoid duplicate snippet schema), `v2_biz` (reads `config/business.php`), `v2_wa_url` (WhatsApp link), `v2_case_studies`, `v2_reviews` (client reviews shared by the home slider and the service "What Our Clients Say" section), `v2_google_score` (rating/total/stars from `GooglePlaces::cached()`).

## Assets (`public/assets`)
- Per page: `css/<page>-v2.css` + `js/<page>-v2.js` and `.min` siblings (pages: about, blog-detail, blogs, blogs-categories, case-studies, contact, faq, privacy, service, services-landing, terms).
- Shared: `home-v2.css/js` (design system), `home-v2-shell.css/js`, `v2-fonts.css`, `enquiry.js`, `input.js` (phone), `newsletter.js`, `aside.js`.
- `css/*.critical.css` (only used when `V2_CRITICAL_CSS=true`). Legacy: `main`, `custom`, `responsive`, `header`, `service.css`.
- Images: `img/` (WebP siblings `-w480/960/1440`), `vendor/` (Bootstrap, Swiper, intl-tel-input).

## Data (models in `app/Models` → table)
`Services`→services, `CaseStudy`→case_studies (linked to services many-to-many through case_study_service; SQL: `database/sql/case_studies.sql`), `ServiceSection`→service_sections, `ServiceSectionRevision`, `Blogs`→blogs, `Author`→authors, `Categories`, `BlogTags`→blogs_tags, `TagData`→blog_tags_data, `MetaTags`→meta_tags, `SnippetCode`→snippet_code, `Redirect`/`RedirectRevision`, `DmsAdminRevision`, `Enquiry`→enquiries (columns beyond the migration, added directly in the DB: `website_link`, `budget`, `preferred_dates`; `photo_path` exists but is unused), `Newsletter`, `Publications`→media_publications, `ChatEvent`, `Admin`, `User`. (`Blogs-old.php` is dead.)

## Backend services
- `app/Services/CaseStudySelector.php` (which case studies a page shows; cached list + hourly random fill-ins) and `CaseStudyFiles.php` (admin uploads to `public/storage/case-studies/`, cover crop + WebP sizes, needs PHP `gd`).
- `app/Services/PageSpeedService.php` (PSI client, `TARGETS_MOBILE/DESKTOP`), `GooglePlaces.php` (reviews; `GooglePlaces::cached()` is the one loader for footer, score badge and home: fetches on an empty cache from any page, last good copy in `storage/app/private/google-reviews.json`, 10 min pause after a failure).
- `app/Services/DmsAdmin/`: `IndexNow`, `LiteSpeedPurge`, `PageInspector`, `SitemapBuilder`, `TemplateGuard`.
- `app/Support/Redirects/`: `RedirectMap`, `RedirectRules`. `app/Helpers/Mailer.php` (`sendMail(subject, to, name, view, data, attachments = [])`, never throws). `app/Observers/DmsAdminPublishObserver.php`.
- `app/Mcp/ApiBridge.php` + `WebsiteTools.php`: the 47 tools of the "DMS - Connector" MCP (meta, services/sections, blogs, redirects, templates, file redirects, cache, IndexNow, sitemap, inspect).
- Commands: `app:generate-sitemap`, `seo:pagespeed` (`--base=staging --strategy=both --path=/ --fresh`).
  The sitemap leaves out URLs with an active database redirect and is rebuilt when a redirect is created, switched on/off or deleted (`app/Models/Redirect.php`; `SitemapRedirectsTest`).

## Config worth knowing
`v2.php` (critical CSS switch; `fast_pages` = service slugs that use the icon subset + non-blocking custom/responsive CSS, icons verified by a test; `clean_groups`; `quiet_marquee` = page slugs whose logo marquee stays still and lazy until the page goes live, `main.sv2-quiet-mq` + `.sv2-live`), `business.php` (name/phone/WhatsApp/social for V2 + schema), `services.php` (anthropic, hubspot, `chatbot.enabled` = `CHATBOT_ENABLED`, default off; blog_api), `clients.php`/`clients_featured.php`, `seo.php`, `sitemap.php`, `redirects.php`, `claude_mcp.php`, `dms_admin.php`.
Env key names (values in `.env`, never copy): `APP_URL`, `DB_*`, `GOOGLE_PLACES_*`, `ANTHROPIC_API_KEY`, `HUBSPOT_TOKEN`, `BLOG_API_*`, `CLAUDE_MCP_*`, `DMS_ADMIN_*`, `DMS_SITE_URL`, `INDEXNOW_KEY`, `PAGESPEED_*`, `V2_CRITICAL_CSS`, `CHATBOT_ENABLED`.

## Tests (`tests/Feature`)
Run: `D:\xampp\php\php.exe artisan test` (PHP is not on PATH).
`Seo/`: `AssetPipelineTest` (minify, critical CSS, loading policy, pins perf fixes), `ScrollPerformanceTest`, `PageSpeedTest` (live PSI, skipped by default), `H1Test`, `HeadTagsTest`, `StructuredDataTest`, `AltTextAndHeadingsTest`, `LinksTest`, `HostLinksTest` (staging/local link rewriting), `HeaderMenuTest`, `SharedSourcesTest`, `CaseStudiesTest`, `EnquiryValidationTest`. Plus `ChatWidgetTest` and `ChatTrackTest` (`/api/track`).

## Tools (`tools/`, PowerShell)
`build-assets.ps1` (esbuild → `.min` + manifest), `make-critical-all.ps1` / `make-critical.ps1`, `png-to-webp.ps1`, `webp-batch.ps1`; `esbuild/` is git-ignored.

## Other top-level items
- `beta/`: a separate older copy of the Laravel app (not used by the main site). `clients/`: static client microsites (`dgnova`, `wholefoods`). `perf-report/pages.txt`: page list for perf runs.
- Root: `index.php` + `.htaccess` (Apache serves from the project root), `sitemap.xml`, `robots.txt`/`robots-staging.txt`, `llms.txt` (must stay lowercase: Linux hosting is case-sensitive; `/LLMs.txt` is rewritten to it in `.htaccess`; `LlmsTxtTest`), `llms-full.txt`, `indexnow_submit.php`.
- Ignore: `*-old.php`, `error_log`, `bash.exe.stackdump`, `.phpunit.result.cache`, README (Laravel stock).

## Gotchas
- `git` is not on the PowerShell PATH: use the Bash tool (Git Bash).
- Stored DB content has absolute `https://datamysite.com` links; the middleware rewrites them — don't "fix" the data.
- **No migration files for schema changes**: tables are altered directly in the DB (local and production), so `database/migrations` is out of date (e.g. `enquiries`). Give the SQL to the user; deploy code only after the columns exist.
- Local `.env` uses the real SMTP: a valid enquiry submit emails the actual team. Test with `Mail::fake()` (feature tests) or send invalid input.
- New web routes must go above the `/{blog_slug}` catch-all.
- After any CSS/JS edit: run `tools/build-assets.ps1` (else the manifest serves the old `.min`).

## Release flow
Work locally → commit on branch `staging` → push `origin staging` (staging server pulls it, `APP_URL=https://staging.datamysite.com`) → user verifies → user merges/pushes to `main` (production). Never push `main` without the user's go-ahead. **Database content (service sections, meta tags, blogs) is NOT in git**: it is changed locally through the local API (`/api/v1`, bearer `BLOG_API_TOKEN` from `.env`, never print it) and on production/staging through the "DMS - Connector" MCP tools (`update_service_section`, `create_service_section`, `purge_cache`, `inspect_page`). Order for a release that needs new DB structure: SQL on the server DB → deploy code → create/update DB sections → `purge_cache` → test.

## Structural changes log (newest first; read this when setting up a new session or machine)
**2026-12-28 · /digital-advertising/dooh-advertising content brief (live on staging and production 2026-12-28, code `66a98c7`):** rows `dooh-*` updated + new `dooh-campaigns`, CSS `.sv2-dh-budget` / `.sv2-dh-screenwall`, new pinned guides and `img/guides/` pictures. Details: `production-rollout.md` section 39b.

**2026-12-28 · CRO fixes (code only, local, not committed):** lead events to `dataLayer` (`generate_lead`, `cta_click`, `form_start`, `view_service`; blocks at the end of `home-v2-shell.js`; Tag Manager steps in [`gtm-changes.md`](gtm-changes.md)); popup focus/Esc there too; one popup submit handler in `enquiry.js`; name rule `EnquiryRequest::NAME_RULES`; team email shows source page and campaign (cookie `dms_src`, excluded from encryption in `bootstrap/app.php`); Google rating partial `web/home-v2/form-proof.blade.php` under the main forms; hero quote line links to the form (service template); exit popup removed; test `ConversionTest`.

**2026-12-25 · /celebrity-marketing/sport-personalities SEO brief (local DB only):** rows changed/added by `section_key`, CSS `.sv2-sp-*` at the end of `service-v2.css` (cost lead + stat cards, activity tiles), test `SportPersonalitiesPageTest` rewritten; link URLs from the brief still placeholders. Details: `production-rollout.md` section 13.

**2026-12-29 · /outdoor-advertising/human-billboards SEO edit pack (live 2026-12-29):** 5 new rows, own CSS `.sv2-hbb-*` in `service-v2.css`, booking steps as a process book. Details: `production-rollout.md` section 8.

**2026-12-29 · new child page /outdoor-advertising/billboards-advertising/abu-dhabi (live 2026-12-29):** route + `ServiceController@outdoorAdvertisingBillboardsAbuDhabi` (row looked up by parent), `services` row from `database/sql/billboards_abu_dhabi_service.sql`, `Services::page_key` = `billboards-abu-dhabi` (config lists), own CSS `.sv2-bad-*` in `service-v2.css`, followed by the shared glass/animation block for both billboard pages; test `BillboardsAbuDhabiPageTest`. Details: `production-rollout.md` section 2b.

**2026-12-23 · new child page /outdoor-advertising/flyers-distribution/sharjah (local only):** route + `ServiceController@outdoorAdvertisingFlyersSharjah` (row looked up by parent), `services` row from `database/sql/flyers_sharjah_service.sql`, `Services::page_key` = `flyers-sharjah` (config lists), DB rows `fsh-*`, own CSS `.sv2-fsh-*` at the end of `service-v2.css` (district finder, two-pane bento, approval band, metric ribbon, route + liquid glass checklist; `.min` rebuilt), photo stand-in `public/assets/img/flyers-sharjah/`, test `FlyersSharjahPageTest`. Details: `production-rollout.md` section 46.

**2026-12-22 · new child page /outdoor-advertising/flyers-distribution/abu-dhabi (local only):** route + `ServiceController@outdoorAdvertisingFlyersAbuDhabi` (row looked up by parent: slug `abu-dhabi` is shared with the SEO and outdoor pages), `services` row from `database/sql/flyers_abu_dhabi_service.sql`, `Services::page_key` = `flyers-abu-dhabi` (config lists), DB rows `fad-*`, CSS `.sv2-fad-*` at the end of `service-v2.css` (coverage stage, dark lanes band, permit card with emirate status pills, cost panel beside the rate table, photo plate; `.min` rebuilt), test `FlyersAbuDhabiPageTest` (layout hooks, image, icon subset). Details: `production-rollout.md` section 45.

**2026-12-16 · /public-relations-pr-coverage/arabian-news rebuilt from the content brief (live 2026-12-16):** rows `an-*`, CSS `.sv2-an-*` at the end of `service-v2.css`, `process-art.php` key `an-process`, hero photo `public/assets/img/arabian-news/` (the old `service-new/arabian-news` photo has an "arab news" masthead), test `ArabianNewsPageTest`. Details: `production-rollout.md` section 43.

**2026-12-16 · /digital-advertising/elevator-advertising: final content applied (live 2026-12-16):** rows `el-*`, CSS `.sv2-el-*` in `service-v2.css` (replaces the `.sv2-elevator-services` block), area picker reuses `[data-sv2-reveal]`, `process-art.php` key `el-process`, drawn stand-in pictures inline in the rows. Details: `production-rollout.md` section 41.

**2026-12-16 · /public-relations-pr-coverage/forbes rebuilt from the page brief (local):** rows `forbes-*`, CSS `.sv2-fb-*` at the end of `service-v2.css` (base type from `.sv2-gn`, proof cards reuse `.sv2-gn-story`), `process-art.php` key `forbes-process`, images `public/assets/img/forbes/`, test `ForbesPrPageTest`. Details: `production-rollout.md` section 42.

**2026-12-16 · /public-relations-pr-coverage/khaleej-time rebuilt from the page brief (live 2026-12-16):** rows `kt-*`, CSS `.sv2-kt-*` at the end of `service-v2.css` (proof cards reuse `.sv2-gn-story`), `process-art.php` key `kt-process`, images `public/assets/img/khaleej-time/`, test `KhaleejTimesPageTest`. Details: `production-rollout.md` "22b".

**2026-12-16 · /public-relations-pr-coverage/gulf-news rebuilt from the page brief (local):** rows `gn-*`, CSS `.sv2-gn-*` at the end of `service-v2.css` (route picker reuses `[data-sv2-reveal]`), `process-art.php` key `gn-process`, test `GulfNewsPageTest`. Details: `production-rollout.md` section 40.

**2026-12-16 · /digital-advertising/dooh-advertising rebuilt from the final copy (live 2026-12-16):** rows `dooh-*`, CSS `.sv2-dh-*` at the end of `service-v2.css` (screen picker reuses `[data-sv2-reveal]`), `process-art.php` key `dooh-process`, images `public/assets/img/dooh/`, test `DoohAdvertisingPageTest`. Details: `production-rollout.md` section 39.

**2026-12-16 · city page slugs are the bare city (`abu-dhabi`, `sharjah`, `ajman`):** looked up under the hub with `Services::outdoorCity()` (old `outdoor-<city>` still accepted); `config/v2.php` lists keep `outdoor-<city>` via `$page->page_key`.

**2026-12-16 · new child page /outdoor-advertising/ajman (live 2026-12-16):** route + `ServiceController@outdoorAdvertisingAjman`, `services` row slug `outdoor-ajman` (`Services::PATH_SLUGS`) from `database/sql/outdoor_ajman_service.sql`, DB rows `aj-*`, CSS `.sv2-aj-*` at the end of `service-v2.css`, `process-art.php` key `aj-process`, test `OutdoorAjmanPageTest`. Details: `production-rollout.md` section 38.

**2026-12-16 · new child page /outdoor-advertising/sharjah (local only):** route + `ServiceController@outdoorAdvertisingSharjah`, `services` row slug `outdoor-sharjah` (URL segment via `Services::PATH_SLUGS`) from `database/sql/outdoor_sharjah_service.sql`, DB rows `sh-*`, CSS `.sv2-sh-*` at the end of `service-v2.css`, map script reads `data-fit`, `process-art.php` key `sh-process`, test `OutdoorSharjahPageTest`. Details: `production-rollout.md` section 37.

**2026-12-15 · new child page /outdoor-advertising/abu-dhabi (local only):** route in the `outdoor-advertising` group + `ServiceController@outdoorAdvertisingAbuDhabi`, `services` row slug `outdoor-abu-dhabi` (slug `abu-dhabi` is the SEO page) from `database/sql/outdoor_abu_dhabi_service.sql`, DB rows `ad-*`, no new CSS, test `OutdoorAbuDhabiPageTest`. Details: `production-rollout.md` section 36.

**2026-12-14 · new child page /whatsapp-marketing/whatsapp-chatbot (local only):** route + `ServiceController@whatsappChatbot`, `services` row from `database/sql/whatsapp_chatbot_service.sql`, DB rows `bot-*`, CSS `.sv2-wa-bot*` at the end of `service-v2.css`, test `WhatsappChatbotPageTest`. Details: `production-rollout.md` section 34.

**2026-12-14 · /creative-and-cgi-advertising rebuilt from the CGI brief (local DB):** V2 rows `cgi-*`, one layout per section (`.sv2-cgi-*` in `service-v2.css`); `ServiceController@cgiAdvertising` pins four guides; the service template overrides this page's breadcrumb and watermark names and uses `public/assets/img/guides/<blog-slug>.webp` for a blog card when present; footer reviews popup title is now a `<p>`; test `CgiAdvertisingPageTest`. Details: `production-rollout.md` section 32.
**2026-12-15 · /creative-and-cgi-advertising/creative rebuilt from the Tech Team brief (local DB):** rows `cgi-creative-*` (`.sv2-cgi-cr-*` in `service-v2.css`), process as open book (`process-art.php` key `cgi-creative-process`), `ServiceController@cgiAdvertisingCreative` pins three guides, test `CgiCreativePageTest`. Details: `production-rollout.md` section 36.

**2026-12-14 · new hub page /whatsapp-marketing (local only):** route + `ServiceController@whatsappMarketing` (404 until the `services` row exists: `database/sql/whatsapp_marketing_service.sql`), DB rows `wa-*`, footer link, `.sv2-wa-*` CSS, images `public/assets/img/whatsapp-marketing/`, test `WhatsappMarketingPageTest`. Sub-pages (API, chatbot) linked but not built. Details: `production-rollout.md` section 31.

**2026-12-14 · new child page /whatsapp-marketing/whatsapp-business-api (local only):** route + `ServiceController@whatsappBusinessApi`, `services` row from `database/sql/whatsapp_business_api_service.sql`, DB rows `api-*`, CSS at the end of `service-v2.css`, test `WhatsappBusinessApiPageTest`. Details: `production-rollout.md` section 33.

**2026-12-14 · /seo-services/seo-audit rebuilt from the SEO brief (local DB):** hub blocks plus card layouts `.sv2-au-*` at the end of `service-v2.css` (the shared coral bullet rule skips those lists); `ServiceController::seoAudit()` pins three guides; `config/v2.php` `fast_pages` + `quiet_marquee` += seo-audit; images `public/assets/img/seo-audit/`; test `SeoAuditPageTest`. Details: `production-rollout.md` section 30.

**2026-12-11 · /digital-advertising rebuilt from the owner brief (local + staging DB; code `4360a18`):** service 2, `da-*` rows; `config/v2.php` `fast_pages` += digital-advertising; `home-v2.js` turns the H3 of repeated case-study cards into a `p`; test `DigitalAdvertisingPageTest`. Details: `production-rollout.md` section 29.

**2026-12-11 · open-book process block on /outdoor-advertising (local only):** new `public/assets/{css,js}/book-v2.*` (loaded by `services-v2/page.blade.php` only when a row has `data-sv2-book`), local row `how-we-run-your-outdoor-campaign` rebuilt (same copy), test `OutdoorProcessBookTest`. Scroll drives the page turns while the whole section is held; no buttons; the back-to-top button hides while the book is on screen. Rollout: `production-rollout.md` section 1.
- 2026-12-11 · process book on all pages: `app/Support/ProcessBook.php` + `process-art.php` turn stored `.hv2-steps` into the book at render time, switched by `config('v2.process_book')` / `V2_PROCESS_BOOK` (off by default, forced off in `phpunit.xml`).

**2026-12-10 · OTT Advertising production sync:** pushed staging merge `96b61a0` to `main` and verified the merged stylesheet is live. Synced seven production content rows, including the requested Blogs heading/order and exact hero encoding; created the platform/cost rows, synced metadata and purged the page cache. Reviews/CTA rows were preserved. Staging and production now match on all OTT section fields except `service-schema.is_active`. The cost block measures 1320px with 1224px copy at 1440px, and 380px/340px at the shared 390px mobile viewport. Live H1, sections, eight-question FAQPage and breadcrumb verified. The new Service row remains inactive because the production-only snippet still emits stale Service JSON-LD (`OTT Advertising`, old service type/provider, no AED offer); update/remove it in the authenticated admin panel, then activate the row, purge and verify.

**2026-12-10 · OTT Advertising UX (staging):** replaced the clipped service-card strip with a four-card initial grid and a native See More/See Less disclosure for the remaining three; rebuilt the impact section as four responsive cards and tightened cost-section spacing. Updated the three staging rows by `section_key`, cleared the page cache and verified the desktop/mobile layouts and disclosure states. Follow-up `4625024` makes the cost container match the other sections and its description full width. Production unchanged.

**2026-12-10 · OTT Advertising (staging):** reconciled the page brief across local and staging database rows: exact metadata and H1, H2/H3 structure, revised copy, platform and cost sections, eight ordered FAQs and Service JSON-LD. Patched the remaining impact subheadings from H5 to H3 and removed straight quote marks from the five existing FAQ answers. Staging cache cleared; title/H1/platform/cost sections and one Service plus one eight-question FAQPage verified. Production unchanged.

**2026-12-10 · Mall Activations (staging + production):** applied the owner brief to `/experiential-marketing/mall-activations-dubai`: exact metadata, H1/headings/copy, dedicated cost table, eight FAQs, schema, three blog cards and adjusted image alt text. Synced full active rows/meta/redirects to staging by `section_key`; both 301 redirects resolve to the page. Replaced the clipped fixed-height process strip with a native 3-card/See More/3-card disclosure. The first 3 cards remain visible outside `<details>` in closed state; the next 3 reveal below on open and `See Less` sits below all 6. Verified closed/open at desktop and mobile widths, and added focused assertions. The staging WebP image/performance regression passes. Main `9e017c6` was deployed to Hostinger; 13 production rows updated and three active rows created by `section_key`, legacy `clients` hidden, metadata synced, and cache purged. Live page/schema and both redirects verified.

**2026-12-09 · DOOH section UX (staging + main):** split the screen-network content into a separate `dooh-screen-network` row; replaced the fixed-height service-card strip with a responsive grid and native `<details>` disclosure. Follow-up commit `d96f9a0` moves the open-state toggle below the expanded cards; production code is deployed from `main` at `7c26dce`. Production rows/meta are synced except `service-schema`, temporarily inactive to prevent a duplicate with the old live-only `Rating Schema - DOOH Advertising` snippet. The page now has one legacy Service JSON-LD; update the snippet in admin, then reactivate `service-schema` and purge cache before marking the schema release complete. Styles in `public/assets/css/service-v2.css`; minified bundle/manifest rebuilt; focused assertions in `tests/Feature/Seo/ThreeServicePagesUpdateTest.php`.

**2026-12-09 · DOOH section UX (staging):** split the screen-network content into a separate `dooh-screen-network` row; replaced the fixed-height service-card strip with a responsive grid and native `<details>` disclosure. Follow-up commit `d96f9a0` moves the open-state toggle below the expanded cards; the versioned staging CSS and page were verified after cache clear. Original code `7615741` added the section split and disclosure; the three section rows were synced by `section_key`. Styles in `public/assets/css/service-v2.css`; minified bundle/manifest rebuilt; focused assertions in `tests/Feature/Seo/ThreeServicePagesUpdateTest.php`. Production unchanged.

**2026-12-07 · airline / airport / Dubai Airport / Sharjah Airport rebuilt (local DB only):** services 30, 67, 69, 70; `config/v2.php` `fast_pages` + `quiet_marquee` += the four slugs; test `tests/Feature/Seo/TransitAirPagesTest.php`; `RewrittenPagesPerfTest` PAGES += the four paths. Rows and hide lists: `production-rollout.md` sections 16-19.

**2026-12-07 · transit PageSpeed round (code only):** `quiet_marquee` (config + template class + `service-v2.js` `.sv2-live` trigger + `home-v2.js` lazy logos + CSS), section tone read per row near view (`service-v2.js` `toneRows`/`toneRow`), self-hosted YouTube thumbnails `public/assets/img/video/<id>.webp` (template uses them when present). Tests in `AssetPipelineTest`. Details: `production-rollout.md` section 15, playbook "Transit media".

**2026-12-07 · /transit-media rebuilt in the hub design (local + staging DB; code: `config/v2.php` fast_pages + clean_groups += transit-media)**
- Service 7 (name unchanged: local shows "Transit Media", production keeps the long name). 19 new rows, hero rewritten, 12 old rows hidden, snippet #18 (old FAQPage) deleted locally. Test `tests/Feature/Seo/TransitMediaPageTest.php`; `RewrittenPagesPerfTest` PAGES += transit-media. Staging and production not touched. Details and open items: `production-rollout.md` section 15.

**2026-12-04 · brand shown as "DataMySite Marketing"** everywhere visitors read it (live views, `config/business.php`, emails, chat widget, local DB; staging sections + meta). Write the full name in new copy, not "DMS" or "DataMySite". Status, exceptions and pending SQL: `production-rollout.md` "Site-wide brand rename".

**2026-12-04 · PR page UX changes (live; code `main` = `056e900`, tag `prod-before-pr-ux`):** logo strip after the hero, 2021 stat like the others, industry icon tiles (`ul.sv2-pr-ind`), case studies in the large slider. Rows identical on local, staging and production: `production-rollout.md` section 14 and "Release 4".

**2026-12-04 · /public-relations-pr-coverage rebuilt from the "PR Agency Dubai" copy (local + staging DB; code `c4614f6`)**
- Service 3 (name now "Public Relations"; id 21 now "Khaleej Times"). 18 new rows + hero rewritten, old rows hidden. New CSS `.sv2-pr-*` in `service-v2.css`; `public/assets/img/pr/` icons; `fast_pages` and `clean_groups` += public-relations-pr-coverage; test `tests/Feature/Seo/PrCoveragePageTest.php`. Rows, SQL and open items: `production-rollout.md` section 14.

**2026-12-01 · production release 2 (celebrity, 3 pages):** code `main` = `a7f874a`; rows and meta copied from staging through the production API. Record: `production-rollout.md` "Release 2".

**2026-12-01 · production release 1 (outdoor advertising, 10 pages):** `main` = `1b1c4ea`, rollback tag `prod-before-outdoor`; rows and meta copied from staging through the production API. Record and pending items: `production-rollout.md` "Release 1". Note: `GET /api/v1/blogs/lookup` answers 404 because `blogs/{blog}` is declared before it in `routes/api.php`.

**2026-12-01 · owner changes to the Bollywood and Sports Personalities pages (LOCAL DB; code not committed)**
- Bollywood: fee table is Tier + AED ("approx."), UAE Media Council unlinked. Sports: "How Signing an Athlete Works" is a text + picture split (`.sv2-sp-signing`), fee section is heading + table only. Details: `production-rollout.md` sections 12 and 13.

**2026-12-01 · /celebrity-marketing/sport-personalities rebuilt in the hub design (local + staging DB; code `dd3d1ac`)**
- Service 23. Hero row rewritten (same photo, owner's choice), 12 new keys, old rows hidden. Same blocks as the Bollywood page (guides slider too) plus the Wallscapes comparison table; no new CSS or template change. Section photo `celebrity-marketing/sports-running-track-dubai-*` (CC0, source in the rollout file); hero line reads "Find an Athlete for Your Brand". `fast_pages` += sport-personalities; test `tests/Feature/Seo/SportPersonalitiesPageTest.php`. Banner copies and open items: `production-rollout.md` section 13.

**2026-12-01 · /celebrity-marketing/bollywood-celebrities rebuilt in the hub design (local + staging DB; code `a4c20c7`)**
- Service 24. Hero row rewritten (crowd photo `service-new/entertainment`), 10 new keys, old rows hidden. Guides = static blog cards with the posts' banners (copy their WebP files by hand). New CSS `.sv2-cel-answer`, `.sv2-bw-*`, `.sv2-process--six`; `fast_pages` += bollywood-celebrities; test `tests/Feature/Seo/BollywoodCelebritiesPageTest.php`. Details and open items: `production-rollout.md` section 12.
- Same day, local + staging (`4bb2192`): fee footnote removed (`.sv2-bw-note` CSS deleted); guides are a slider (existing `[data-sv2-carousel]` + `.sv2-guides-actions` CSS).

**2026-11-30 · permanent noindex off the live site (code `70547a9`, live on staging)** (reverses `a416d01`)
- **Rule:** every host except datamysite.com / www gets `noindex, nofollow`: `StagingNoindex` header + meta tag in the three layouts; `.htaccess` adds the header to static files on staging.datamysite.com. No config or `.env` switch. `robots.txt` stays open so crawlers can read the noindex. PageSpeed on staging now reports "blocked from indexing" (expected; `PageSpeedTest` allows it).
- `RewriteProductionUrls` does nothing for a request on the live host, so a staging `APP_URL` copied to live cannot change live canonicals. Never put a robots meta tag in database content or snippets.
- Same day: final unipole prices, Building Wraps counter, no em dashes in shared lines (local + staging DB; list in `production-rollout.md`).

**2026-11-30 · /celebrity-marketing rebuilt in the hub design (local + staging DB; code `8806caa`, `e9bc9df`, `0b1547d`)**
- Service 4. No blog block (owner; the page ends with the final CTA). 17 new rows + hero rewritten; details, stand-in photos and open items: `production-rollout.md` section 11.
- **Standing rule from the owner for every rebuilt service page:** no 3D pieces and the same hero as the outdoor pages (quote line, no hero buttons). 3D removal is now `config/v2.php` `clean_groups` (main service slugs: outdoor-advertising, celebrity-marketing): the template adds `.sv2-clean` to `<main>`; `service-v2.js` and the CSS read that class (replaces `DECO.TEXT_ONLY_GROUPS` and the group-attribute selectors named in the entry below).
- New: `v2_case_studies_named()` (fixed case-study cards in a row), `clients-marquee` option `cmFirst` (logo numbers moved to the start of row 1), `.sv2-cel-*` CSS, images `public/assets/img/celebrity-marketing/`, test `tests/Feature/Seo/CelebrityMarketingPageTest.php`.

**2026-11-30 · same hero quote line on all `/outdoor-advertising/*` pages (local + staging DB):** 9 hero rows patched through the API on both; hero buttons (Billboards, Bridge Banners) and Billboards chips removed. Details: `production-rollout.md`. Staging checked the same day (all 10 pages).

**2026-11-30 · outdoor hero without 3D pieces:** `services-v2/page.blade.php` prints no `.sv2h-deco` when the main service is `outdoor-advertising` (that page and all under it); other groups keep their pair. Later the same day all other 3D / side-filling pieces were removed there too: `service-v2.js` `DECO.TEXT_ONLY_GROUPS` (the `.sv2-deco` layer keeps only the large page-name text `.sv2-amb-mark`, which the user wants to keep; no 3D objects, glow or dots), and CSS at the end of `service-v2.css` hides the quote-block globe, `.hv2-process-fx` rings and the `.sv2-legacy::after` glow (quote block = one centred column). Other service groups keep them. Found: `/outdoor-advertising/billboards-advertising/bridge-panels` answers 500 on live, staging and local (older bug, not fixed).

**2026-11-30 · /services PageSpeed round (UI report: mobile 83, LCP 4.5 s; first part is commit `9f1aec3`)**
- Cause: the hero photo was a CSS background that loaded the 2400 px file (298 KB) on phones. It is now an `<img>` with `srcset` (new `title/services-w720.webp`); cards have `-w720` files in `service-new/`; image URLs on this page carry `?v=filemtime`; the view uses `v2icons` + `v2cssasync` (service icons come from the DB and must be in `bi-v2.css`). Test: `tests/Feature/Seo/ServicesLandingPerfTest.php`.
- Staging API runs on `9f1aec3`: mobile 99 / 99 / 97, FCP 1.2, LCP 1.8 / 1.8 / 2.5 s, TBT 0, CLS 0, SI 3.2 / 3.2 / 2.8 s (the first two are probably one cached result). Follow-up: `megaphone-240.webp` 11.4 -> 9.1 KB.

**2026-11-27 · /outdoor-advertising/unipoles rebuilt in the hub design (local + staging DB; code `4d6e904`)**
- Service 51 (name stays "Unipoles"; it is the controller's `$subservice`, `$service` is the parent, so the hero background is still the hub photo). URL/canonical unchanged, new meta title/description. Hero row 83 rewritten, 14 new keys; old rows hidden incl. `scripts` (old FAQPage), `blogs`, `faq`. Service JSON-LD = row `unipole-schema` (areaServed: Country United Arab Emirates).
- Code: `service-v2.css` (`.sv2-uni-wontdo`, links in `.sv2-uni-cost` / `.sv2-uni-vs`), `fast_pages` += unipoles, test `UnipolesPageTest`, `RewrittenPagesPerfTest`, LinksTest `$withoutBlogs`.
- User decisions: keep the hero photo; prices changed on this page only; case-study slider shows all. Open items and price conflicts: `production-rollout.md` section 10.

**2026-11-27 · /outdoor-advertising/lamp-post rebuilt in the hub design (local + staging DB; code `674add3`)**
- Service 52 (name stays "Lamp Post"). URL/canonical unchanged, new meta title/description. Hero row 96 rewritten (same background photo; it shows another brand's ads), 14 new keys; old rows hidden incl. `schema` (old FAQPage), `mobile-hero-clamp`, `blogs`, `faq`. Service JSON-LD = row `lamp-post-schema` (areaServed: Country United Arab Emirates).
- Code: `service-v2.css` (`.sv2-route-plan`, `.sv2-lamp-*`), `fast_pages` += lamp-post, test `LampPostPageTest`, `RewrittenPagesPerfTest`, LinksTest `$withoutBlogs`.
- Open items and the blog price conflicts: `production-rollout.md` section 9.

**2026-11-27 · /outdoor-advertising/human-billboards rebuilt in the hub design (local + staging DB; code `b2f9ccd`)**
- Service 18 (name stays "Human Billboards"; it is the controller's `$subservice`). URL/canonical unchanged, new meta title/description. Hero row 72 rewritten (same background photo, user's choice: it shows another brand's ad, replace with a real DMS photo), 12 new keys; old rows 73-81 hidden (incl. `blogs` and the old FAQ). Service JSON-LD = row `human-billboard-schema` (areaServed: Country United Arab Emirates).
- Related guides = static row `human-billboard-guides` (blog 8, blog 924, mall activations page): the `blogs` row type only shows the latest posts of one category. Blog images are in the git-ignored `public/storage/blogs/`: copy `8290125011943.webp`, `-w480.webp`, `924070826044454.webp`, `-w480.webp` (and the originals) to a server that lacks them.
- Format cards: DMS-drawn mockups `public/assets/img/human-billboards/*-w480/w720/w960.webp` (swap for real photos later). New CSS `.sv2-wrap-card--media`, `.sv2-wrap-media`, `.sv2-guides` in `service-v2.css`; `fast_pages` += human-billboards; test `HumanBillboardsPageTest`.
- Open for the DMS team: pick 6 case studies (slider shows all), real photos, confirm permit / supervisor / GPS-log / AED 300 claims. Logo strip has no case-study links; testimonials = `v2_reviews()`.

**2026-11-27 · /outdoor-advertising/flyers-distribution rebuilt in the hub design (local + staging DB; code `5c3d1e6`)**
- Staging 2026-11-27: same rows/meta as local, page checked; PageSpeed 3 runs: mobile 97-98 (FCP 1.4, LCP 2.0, TBT 0-100 ms, CLS 0, SI 3.0-3.5), desktop 97-100 (SI 1.0-1.3). Still to do on staging: copy the 7 blog WebP files, set the alt text of post 759.
- Service 17 (`flyers-distribution`; name stays "Flyers Distribution"; it is the controller's `$subservice`, `$service` is the parent, so rows use `($subservice ?? $service)->name`). URL/canonical unchanged, new meta title/description. Hero row 61 and blog row 69 rewritten, 14 new keys (`flyer-*`, `how-a-flyer-campaign-runs`, `why-dms-for-flyers`, `brands-we-work-with`, `what-our-clients-say`); the old rows incl. `faq` and `schema` (old FAQPage) hidden. Service JSON-LD = row `flyer-distribution-schema` (areaServed: 3 City objects). Local snippet #25 (Dubai-only Service) deleted.
- Code: `service-v2.css` (`.sv2-process--five`, `.sv2-wrap-grid--5`, `.sv2-wrap-foot`, `.sv2-wrap-sub`, `.sv2-wontdo`), `fast_pages` += flyers-distribution, test `FlyersDistributionPageTest`, `RewrittenPagesPerfTest`.
- The quote modal has no budget field: `EnquiryPlannerRequest::BUDGETS` is fixed and starts at "Under AED 20,000" (the field is optional).
- User decisions: no new photos yet (no GPS report screenshot / team photos; sections 3 and 4 are text blocks); logo strip without links; case-study slider shows all until the DMS team picks 6. No reviewer Person schema (no public author page).
- Blog guide cards (local DB has the production blogs): posts 924, 759, 532. 2026-11-27: WebP copies in `public/storage/blogs/` for 759 (`759190226053806.webp`, `-w480`, `-w960`) and 532 (`532031125112100.webp`, `-w480`, `-w960`, `-w1440`); alt text of 759 fixed (was its slug). **The folder is git-ignored**: copy the 7 files to each server by hand and set the alt text there. Change local blog fields with `DB::table` (the model observer submits published posts to IndexNow for the live domain). `FlyersDistributionPageTest` checks card images and alt text.

**2026-11-27 · /outdoor-advertising/bridge-banners rebuilt in the hub design (local + staging DB; code `00c053a`)**
- Service 126 (name stays "Bridge Banners", URL/canonical unchanged: the page ranks). Hero row rewritten; 14 new rows (matched by `section_key`); old rows and `mobile-hero-clamp` hidden; new meta title/description. All mega banner copy removed; no blog block. 2026-11-27: the logo strip moved up to sit right after the hero (sort 22; locations 24), like the other outdoor pages (local + staging DB; the brief had locations first).
- The quote modal `#sv2-quote-modal` lives in the final CTA row `bridge-banner-quote-cta` (no planner section). Service JSON-LD (LocalBusiness provider, areaServed Dubai/Abu Dhabi/Sharjah) is the static row `bridge-banner-schema` (the section API refuses new `@php` blocks).
- Code: `service-v2.css` (`.sv2-wrap-ico`, `.sv2-process-sub`, `p.sv2-step-title`, `.sv2-process-foot`, `.sv2-cta-more`), `fast_pages` += bridge-banners, test `tests/Feature/Seo/BridgeBannersPageTest.php`, LinksTest `$withoutBlogs`, `RewrittenPagesPerfTest`.
- User decisions: stand-in hero (Sheikh Zayed Road unipole photo) and no photo of Aan until real ones arrive (the hero is a CSS background: the brief's alt text needs a small template change with the real photo); case-study slider shows all until the DMS team picks 6; no logo links; testimonials = `v2_reviews()` headed "What our customers say".
- The road link `/al-khail-road-e311-and-al-ittihad-road-advertising-2026-rates` is live on production; the post is not in the local DB.

**2026-11-26 · /outdoor-advertising/billboards-advertising/wallscapes rebuilt in the hub design (local + staging DB)**
- Service 50 (name stays "Wallscapes", URL/canonical unchanged: the page ranked first before the rebuild). Rows cloned from the Building Wraps rows; hero 49 rewritten, rows 50–59 hidden; new meta title/description. Building Wraps row `building-wrap-formats`: the "Facade Banner" card links to this page.
- New CSS in `service-v2.css`: `.sv2-wrap-grid--3`, `.sv2-wrap-card--link` + `.sv2-wrap-more` (whole card clickable; the legacy h3 must be `position: static`), `.sv2-compare` / `.sv2-compare-table` (comparison table). `fast_pages` += wallscapes; hero WebP re-encoded; test `tests/Feature/Seo/WallscapesPageTest.php`; LinksTest `$withoutBlogs`; `RewrittenPagesPerfTest`.
- Code is in commits `44fca4d` to `3d86166`; the staging DB got the rows, meta, location photos and Facade Banner link on 2026-11-26.
- User decisions: testimonials = the shared review slider (`v2_reviews()`) until the DMS team supplies three; case-study slider shows all case studies with the brief's "walls we have put brands on" sentence (DMS team to confirm). Agency photo is a stand-in. The location cards use the user's photos (`wallscape-location-*-w*.webp`, local DB row `wallscape-locations-in-dubai`).

**2026-11-26 · /outdoor-advertising/billboards-advertising/hoarding rebuilt in the hub design (local + staging DB; code `ee3db48`)**
- Service 49 (`hoarding`, name stays "Hoarding"). Rows cloned from the Building Wraps rows; no new CSS or template change (`.sv2-wrap-types` reused for the 4 types). `fast_pages` += hoarding; test `tests/Feature/Seo/HoardingPageTest.php`; LinksTest `$withoutBlogs`; also listed in `RewrittenPagesPerfTest`.
- User decisions: logo marquee has no case-study links; the slider shows all case studies; cost guide link = `/how-much-does-hoarding-advertising-cost-in-dubai-in-2026` (post exists on live, not in the local DB). Stats: "2010" has no `data-count` (the counter would print "2,010").
- Photos are stand-ins, except Dubai Media City (`hoarding-location-dubai-media-city-w*.webp`, added later; local + staging DB). Testimonials = `v2_reviews()` until the DMS team supplies three.

**2026-11-30 · case studies in the database, linked to services (many-to-many):** tables `case_studies` + `case_study_service` (`database/sql/case_studies.sql`, run by hand on each server; no migration). Admin: `/admin/panel/case-studies`. `v2_case_studies()` now reads the DB; `services-v2/page.blade.php` sets the request attribute `v2_case_service`, so both the shared `case-studies` block and the rebuilt rows that call the helper show that page’s studies (no `service_sections` edits). **Rule:** all of the service’s own studies by priority (no maximum); fewer than 4 are topped up to 4 at random from the parent, then grandparent, then all others (pick cached 1 h, new after any change). A parent does not take its children’s studies first. Home, About and `/client-case-studies` show all active ones. `home-v2.js` repeats the cards when a carousel has fewer than 8. After changing the tables with SQL, use Clear Cache. `config/case_studies.php` is no longer read.

**2026-11-26 · redesigned case-study covers** (the list was `config/case_studies.php`; now the database)
- `public/case-studies/v2/cover/`: per cover `{name}.jpg` + `{name}.webp` (1080x605) + `{name}-w480.webp` + `{name}-w960.webp`; both widths are needed because `v2_img()` builds the `srcset` from them. Lenskart KSA and UAE share `lenskart`. The `*-dms-cover*.png` files there are the 1920x1080 design sources, not used by any page; old covers are in `v2/cover-old/`.
- New cover: centre-crop the 1920x1080 source to the 1080x605 ratio, export the four files, add the line in the config (`CaseStudiesTest` checks them).

**2026-11-26 · /outdoor-advertising/billboards-advertising/building-wraps rebuilt in the hub design (local + staging DB)**
- Service 48. Rows cloned from the Billboards rows (see `service-pages-db.md` §6). New block `.sv2-wrap-types` (4 text-only format cards) and hero `p.sv2-hero-sub` in `service-v2.css`; `fast_pages` += building-wraps; test `tests/Feature/Seo/BuildingWrapsPageTest.php`; LinksTest `$withoutBlogs`.
- Photos are stand-ins (area views): no real wrap photos yet. 2026-11-27: the agency block shows the user's wrap image (`building-wrap-dubai-tower-w480/960/1408.webp`, made from the upload `public/storage/blogs/951121026124715.webp`; crop rule in `service-v2.css`; local + staging DB row `why-brands-choose-us-for-building-wraps`). Case-study slider shows all case studies (user's choice); testimonials = `v2_reviews()`.

**2026-11-26 · /outdoor-advertising/billboards-advertising rebuilt in the hub design (LOCAL DB only so far)**
- Service 16 renamed "Billboard Advertising" (breadcrumb/schema). New rows cloned from the hub rows: 1357 brands(22) → 1358 stats(24) → 1359 how-billboard-advertising-in-dubai-works(26) → 1360 agency(28) → 1361 locations, hub map block `[data-sv2-locations]` with 5 markers/cards(32) → 1362 latest-billboard-campaigns(34) → 1363 sizes-and-prices, 3-col table(36) → 1364 process(38) → 1365 speak-with-our-planning-team + Abhishek quote + quote modal(39) → 1366 what-our-clients-say(40) → 1367 FAQs, 10 Q, type faq(41) → 1368 quote CTA(42). Hero row 13 rewritten (h1 "Billboard Advertising Dubai", `sv2-hero-title-first`, `.sv2-hero-ctas` buttons + `.sv2-hero-chips`). Hidden: 14–23, 1306, 1307 (old FAQPage), 1369 (spare Service schema row, unused).
- **Snippets (table `snippet_code`, shown only when the host is datamysite.com):** #24 Head = Service + LocalBusiness for this URL (kept, name updated); #63 Body = old 4-question FAQPage → deleted locally so the template builds FAQPage from row 1367. Snippets can hide template schema and old copy from local curl checks: test with the production host (`CrawlsPages::html()`).
- Code: `service-v2.css` (hero CTA/chips, planner quote), `config/v2.php` fast_pages += billboards-advertising, `tests/Feature/Seo/BillboardsPageTest.php`, LinksTest `$withoutBlogs`.
- Production rollout needs: hub rows first, then these rows via MCP, meta description, services.name, snippet #24 edit + #63 removal in /admin/panel/seo/snippet (no MCP tool for snippets), `purge_cache`.

**2026-11 · /outdoor-advertising redesign (DB-driven page) + quote form**
- **Page = DB rows of service 1** (`service_sections`, ordered by `sort_order`, Blade stored in the DB). Visible order: `hero`(20) → brands-we-work-with(22) → our-successful-projects(24, 4 stat boxes) → dubai-outdoor-advertising-explained(26) → your-outdoor-advertising-agency-in-dubai(28) → outdoor-advertising-formats-in-dubai(30, carousel) → prime-outdoor-advertising-locations-in-dubai(32, Leaflet map) → latest-ooh-campaigns(34, home case-study slider) → outdoor-advertising-dubai-prices-2026(36, table) → how-we-run-your-outdoor-campaign(38, home process) → speak-with-our-planning-team(39, CTA + quote modal) → what-our-clients-say(40, home testimonials) → outdoor-advertising-dubai-faqs(41, type `faq`) → outdoor-advertising-quote-cta(42, home "Schedule Your Appointment Today"). Old rows kept but hidden (`is_active=false`): why-outdoor-advertising-works-in-dubai, practice, clients, case-studies, our-outdoor-advertising-services, prime-locations-we-cover, blogs, old faq. `styles`(1) and `scripts`(11) stay active.
- **Template** `web/services-v2/page.blade.php`: hero flag class `sv2-hero-title-first`; keeps ONE extra form (`form.sv2-lead-form`, all other forms in DB content are stripped); FAQ rows: unique ids per row (`sv2-faq<rowId>-q<k>`), one FAQPage schema per page; legacy `service.css` is versioned.
- **Reusable blocks in DB sections** (`.sv2-legacy` wrapper re-skinned by scoped rules in `service-v2.css`): carousel `[data-sv2-carousel]`, locations map (vendored Leaflet 1.9.4 in `public/assets/vendor/leaflet/`, lazy init), price table, home slider/process/stat/testimonial/CTA markup reused as-is so `home-v2.js` drives them, modal `.sv2-modal` opened by `[data-sv2-open="<id>"]` (focus trap, Esc, page behind `inert`, z-index 10090). New helpers: `v2_reviews()`, `v2_google_score()` (`web/home-v2/helpers.php`; home now reads reviews from there).
- **Quote form**: `POST /enquiry/planner` → `EnquiryController@planner` + `EnquiryPlannerRequest`; saves `enquiries` (+ `budget`, `preferred_dates`, set by hand in the DB; `photo_path` exists but unused, the photo upload was dropped), mails visitor + team (`web/emails/enquiry.blade.php` shows budget/dates), JSON `{success,message,reference,emailed}`, throttled 10/min. Production SQL: `ALTER TABLE enquiries ADD COLUMN budget VARCHAR(60) NULL, ADD COLUMN preferred_dates VARCHAR(120) NULL;`.
- **PageSpeed round (staging mobile 85 → fixes)**: hero photo re-encoded (1440 px 162 KB, `-w960` 91 KB for phones; the template now finds the `-w960` sibling of a `.webp` hero and adds `?v=filemtime` because images are cached a year), skyline recompressed, CTA background has width/height, `config/v2.php` `fast_pages` = [outdoor-advertising] → `@section(v2icons, v2cssasync)` (icon subset `bi-v2.css`: only use icons that are in it — process steps use `bi-calendar2-week`, `bi-clipboard-data` for that reason), decoration measuring pass in `service-v2.js` (forced reflow) now waits for first scroll/touch/key or 8 s. Not changed on purpose: client logos 300 px notice, unused Bootstrap CSS (see performance playbook).
- **Home FAQ**: the 10 outdoor FAQs are also rows of the home FAQ array (topic `outdoor`) — keep both copies in sync.
- Earlier in the same stretch: blogs listing/detail redesign (sticky consultation form), chatbot hidden by default (`CHATBOT_ENABLED`), global-marketing images hidden on phones, hub-guides pseudo-element hidden on mobile, bullets fix in legacy sections.
- Tests: `AssetPipelineTest` pins every one of these (modal, carousels, map, FAQ ids, shared helpers); `EnquiryValidationTest` covers `/enquiry/planner`; `LinksTest` exempts `/outdoor-advertising` from the "See All Blogs" rule.
- **Purge AFTER the deploy**: staging/production cache the rendered HTML (LiteSpeed). A purge sent before the new code is live re-caches the OLD page (PageSpeed then reports the old numbers). Order: push → wait until the new file is served (check a `?v=` URL) → `POST /api/v1/admin/cache/purge` (or connector `purge_cache`) → run `MSYS_NO_PATHCONV=1 php artisan seo:pagespeed --base=staging --path=/x --fresh` (Git Bash needs MSYS_NO_PATHCONV) 2-3 times, ~60 s apart.
- 2026-12-14 · the home page process section is `web/home-v2/process.blade.php`; with `V2_PROCESS_BOOK` on it shows as the book inside a `.sv2 > .sv2-legacy` wrapper, which `home-motion-v2.js` layers in the card deck without pinning it.

**2026-12-23 · areas coverflow (Abu Dhabi flyers):** `public/assets/js/service-areas-v2.js` (+ `.min`) drives `section.sv2-fad-areas[data-fad-cf]` (DB row `fad-areas`, script row `fad-areas-js`); CSS in the `.sv2-fad-*` block at the end of `service-v2.css`.

**2026-12-24 · home "Best Solutions" spin-in:** `public/assets/js/home-best-v2.js` (+ `.min`) plays the Abu Dhabi areas intro (cluster spin, hold, travel to the normal grid places) on `.hv2-best`; layout unchanged. **Hero typing (home only):** `public/assets/js/home-type-v2.js` types the H1 letter by letter after the loader curtain (`.hv2-ch` + caret CSS at the end of `home-v2.css`).

**2026-12-28 · home hero form → modal (local, not committed):** `public/assets/js/home-form-modal-v2.js` + `css/home-form-modal-v2.css` (`.hfm*`). The hero card (same element) opens once after 10% of the page height is scrolled (`TRIGGER_AT`; zoom length `OPEN_MS` 1200 ms) as a centred modal that zooms out of the middle of the screen, desktop and phones, no scroll lock. Closed stays closed for the browser session (`sessionStorage`).

> **Form responses:** a successful `/enquiry*` submit swaps the form for an in-place thank-you panel (`.hv2-sent*` in `home-v2.css`; built in `home-v2.js` for `#hv2-enquiry-form`, `showSentPanel()` in `enquiry.js` for the popups/aside forms). Errors show inline (`.hv2-form-err`). No toast, no page reload. Pinned by `AssetPipelineTest`.

## Load (2026-12-28)
- `ViewServiceProvider` composes `*` views, but reads its data once per request (kept on the request as `dms_view_shared`).
- `app/Database/RetryingMySqlConnector.php` (bound as `db.connector.mysql`) retries a refused MySQL connection.

**2026-12-30 · PR edit pack:** 7 child pages under `/public-relations-pr-coverage` (press-release-distribution, digital-pr, abu-dhabi, real-estate-pr, healthcare-pr, finance-fintech-pr, hospitality-pr): routes + `ServiceController::prChild()` (row looked up by parent), `services` rows from `database/sql/pr_children_service.sql`, `Services::page_key` = `pr-abu-dhabi` for the Abu Dhabi page, DB rows, CSS `.sv2-prc-*` at the end of `service-v2.css`, test `PrChildPagesTest`; updated blog bodies in `database/content/pr-blogs/`. Details: `production-rollout.md` section 50.

**2026-12-30 · Elevator SEO edit pack (released 2026-12-30):** 3 elevator service pages + 3 blogs rewritten, 14 redirects. CSS `.sv2-elx-*` at the end of `service-v2.css`; guide pins in `ServiceController`; related-card pins in `BlogController::PINNED_RELATED` (+ `blog-detail-v2.blade.php`); test `ElevatorAdvertisingPageTest`. Details: `production-rollout.md` section 51.

**2026-12-31 · Taxi SEO edit pack (released 2026-12-31):** 6 taxi pages + taxi vs bus blog rewritten, 13 redirects. Rows reuse the `.sv2-prc` / `.sv2-odx` glass blocks, extras `.sv2-tx` at the end of `service-v2.css`; guide cards `ServiceController::taxiGuides()`; related cards `BlogController::PINNED_RELATED`; test `TaxiAdvertisingPageTest`. Details: `production-rollout.md` section 53.

**2026-12-30 · Outdoor Advertising SEO edit pack (live):** hub, Sharjah, Ajman and Abu Dhabi rows/meta, `.sv2-odx` CSS at the end of `service-v2.css`, 17 blogs, formats post renamed to `types-of-outdoor-advertising`, 43 redirects. Details: `production-rollout.md` section 52.

**2026-12-31 · Boat SEO edit pack (released 2026-12-31):** `/transit-media/boat-advertising` rebuilt from rows (`.sv2-boat` extras at the end of `service-v2.css`, photo in `public/assets/img/boat/`), 5 old boat posts redirected. A row with `<p data-sv2-case-note>` in `case-studies` prints that line above the slider. Details: `production-rollout.md` section 54.

## Airport SEO edit pack (2026-12-31)
- Services 67, 68, 70, 71; blogs `how-much-does-airport-advertising-cost-in-dubai-dxb-2026` and `jetour-g700-car-display-dubai-airport-case-study`; the Dubai airport page (69) 301s to the main page. CSS `.sv2-airx`; images `public/assets/img/airport/`; PDF and banner rules in `.htaccess`; `<a data-sv2-card>` in a blogs row adds a page card; test `AirportAdvertisingPageTest`. Details: `production-rollout.md` section 56.
