# Service page design rule: 3D liquid glass, interactive

Owner rule (2026-12-30). Applies to **service pages only** (not blogs, home, about or contact), to new pages **and every later edit, however small**, without being asked. A service page that reads as stacked text, plain lists or flat white cards is unfinished, even when the copy and schema are right.

## Scope
A redesign covers **only the pages of the task** (the page bundle being worked on). Scope the CSS to them (for example `.sv2[data-sv2-group="<parent slug>"]`) and do not restyle shared blocks in a way that changes other services (owner, 2026-12-30).

## Never
- A row of white cards with a coloured top line or left border (the owner rejected this layout on 2026-12-30).
- Long static stacks of text or bullets; the same layout in two sections of one page; a sibling page's custom layout copied.
- Tall sections, large empty areas, a phone view that is just everything stacked.

## Always
- **3D liquid glass surfaces** for cards and panels: painted frosted gradient face, white rim, inner highlights, soft floor shadow, 26-34px radius, a slow float with a small `perspective()` tilt, a "liquid" rounded square turning inside the card (card `overflow: hidden`), glass-sphere icon or number, two soft colour blobs behind the set. Brand green and coral only. Dark sections use clear glass.
- **Interaction:** tabs or a tile picker with one panel, a step picker, a walk-through, a self check, expanding panels, a carousel, or the process book. Phones get a swipe row instead of a tall stack.
- **One-shot staggered load-in** on card groups.
- **All text stays in the HTML**, and the page works without JavaScript, by keyboard and by touch.
- Standing blocks stay as they are: hero with quote line, brands row, price table, FAQ, reviews, final CTA.

## Use what exists first
| Need | Where |
|---|---|
| Card set | `.sv2-wrap-grid > .sv2-wrap-card` (glass on the PR pages: number sphere when there is no icon, swipe row on phones; add your page group to those selectors) |
| Glass recipe in full | `.sv2-fad-permit-card` (flyers Abu Dhabi), `.sv2-ad-stats3d` / `.sv2-s3-card` (city outdoor stats) |
| Tabs, step picker, walk-through, self check | `.sv2-prc-grid`, `ul.sv2-prc-numbers`, `ul.sv2-prc-order`, `.sv2-prc-pass ul.sv2-prc-ticks` / `ul.sv2-prc-cross` (built by `service-v2.js`, styles `.sv2-ux-*`) |
| Other hooks | `[data-sv2-reveal]`, `[data-sv2-xa]`, `[data-sv2-carousel]`, ProcessBook |

Page references: `/public-relations-pr-coverage` and its child pages, `/outdoor-advertising/abu-dhabi`, `/whatsapp-*`.

## Limits
Animate `transform`/`opacity`/`scale` only, no `backdrop-filter` or blur, endless loops paused off screen (`.hv2-asleep`) and off under `prefers-reduced-motion`, no new dependencies. See [`performance.md`](performance.md).

## Before handing over
Screenshot every changed section at 1440 and 390 px with scripts running, click through every interaction, check contrast on dark sections, and go through "Never" and "Always" above. If an old section on the same page breaks this rule, fix it in the same task and say so.
