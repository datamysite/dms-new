# Service page updates: shared sections

Use this reference when creating or updating any service page. It records the owner's site-wide section requirements for upcoming service page changes.

## Required sections and order

Every service page must include these three sections:

1. **Hero** — the first section in the page body.
2. **Brands** — place the client brand logo marquee immediately after the hero.
3. **Reviews** — include the client reviews/testimonials section in the lower part of the page, before the FAQ/final conversion area.
4. **Final CTA** — include a closing call-to-action on every page, after the FAQ and before related blogs/reading where present.

Typical order:

```text
Hero
Brands marquee
Page-specific content
Case studies / why choose us (as relevant)
Reviews
Related service links (optional)
FAQ (if present)
Final CTA
Blogs / related reading (if present)
Schema and scripts
```

The brands section is intentionally positioned directly after the hero, not lower in the page.

## Existing service-page implementation

For database-driven service pages, these are `service_sections` rows in `area=main`:

| Section | `section_key` | Expected placement |
|---|---|---|
| Brands marquee | `brands-we-work-with` | Sort immediately after `hero` (normally sort 21–22) |
| Reviews | `what-our-clients-say` | Lower page, before FAQ and final CTA (normally sort 40–50) |
| Final CTA | Page-specific key, e.g. `<page>-quote-cta` | After FAQ (normally sort 52) |

Keep the existing shared row keys for brands and reviews. The final CTA uses a page-specific key. Preserve the common row markup and design system from [the service page style guide](service-pages-style-guide.md), especially sections 5.2, 5.15, and 5.18. The guide's standard skeleton and block examples are the implementation source of truth for database-driven pages.

When the brands marquee follows the hero, add that page's main service slug to `config/v2.php`'s `quiet_marquee` list as described in the style guide.

## Review checklist for each upcoming page

- [ ] Hero is first.
- [ ] Brands marquee follows the hero directly.
- [ ] Reviews section is present.
- [ ] Final CTA is present after the FAQ when the page has an FAQ.
- [ ] CTA follows the shared pattern: **Get a Quote** opens the quote modal, plus a WhatsApp action.
- [ ] Existing page content, SEO intent, and database row history are preserved; hide superseded rows rather than deleting them.
- [ ] If service-section rows or other database content change, update [the production rollout tracker](production-rollout.md) in the same task.
