# Schema (JSON-LD) on every page update and every new page

Owner rule (2026-12-25). Whenever a page is **updated or created**, its structured data is added or updated in the same task, **based on the latest state of the page**, not on the old text.

- Applies to: service pages (database `schema` row, area `head`), blog posts, and Blade pages (home, about, contact, location pages).
- Generate it from the final page content, after the copy is settled:
  - `Service` (or `Organization` / `LocalBusiness` / `Article` / `BlogPosting` where it fits) with the current name, description, URL, area served and price text (price wording as the page shows it).
  - `FAQPage` matching the visible FAQ word for word: same questions, same answers, same count. Edit the FAQ, edit the schema.
  - `BreadcrumbList` matching the page's real hierarchy and URLs.
- Drop anything the page no longer shows (removed FAQ, old prices, old URLs). Never leave stale schema behind.
- No second `Service` block: check the page's `scripts` row (`local-schema`) and the admin snippets before adding one (see `production-rollout.md`).
- Links: absolute live-site URLs are fine in stored schema (`RewriteProductionUrls` rewrites them on staging/local); in Blade/PHP use `url()` / `seo_canonical()`.
- Visible text rules still apply inside schema: write "DataMySite Marketing", never "DMS" (see `brand-name.md`).
- Check before handing over: the JSON parses, and FAQ / breadcrumb / name / URL in the schema match the rendered page. Add or update the page's test where one exists (e.g. `*PageTest`).
- Record it in `production-rollout.md` in the same task (the page's section: schema row added/changed).
