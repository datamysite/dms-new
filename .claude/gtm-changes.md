# Tag Manager changes for GTM-NMBV9WZG (CRO release, 2026-12-28)

Publish these **after** the new code is live. Test in GTM Preview first.

## What the site now sends to `dataLayer`
| Event | Parameters | When |
|---|---|---|
| `generate_lead` | `form_type` (enquiry, quote, book_now, seo_audit), `service` | the server accepted a form |
| `formSubmitEvent` | none | same moment (existing event; the quote popup now sends it too) |
| `cta_click` | `cta_type` (whatsapp, phone, email, copy_email, book_now, quote, seo_audit), `cta_location` (hero, header, footer, floating, popup, thank_you, content) | every click |
| `form_start` | `form_type` | first typing in a form (use as `begin_checkout`) |
| `view_service` | `service_name`, `service_group` | service page view (use as `view_item`) |

## Steps
1. **Remove the GA4 `purchase` tag.** It fires on WhatsApp, phone, form, Book Now, copy email and chat clicks. Nothing on the site is a sale.
2. Variables: add Data Layer Variables `form_type`, `service`, `cta_type`, `cta_location`, `service_name`, `service_group`.
3. Triggers: add Custom Event triggers `generate_lead`, `cta_click`, `form_start`, `view_service`.
4. Forms: change the GA4 `form_submit` tag to event name `generate_lead`, trigger `generate_lead`, parameters `form_type`, `service`.
   (`form_submit` is also a GA4 automatic event, so the two get mixed.) Leave the Ads conversion on `formSubmitEvent`; do not also fire it on `generate_lead`.
5. WhatsApp (GA4 + Ads): trigger `cta_click` where `cta_type` equals `whatsapp`, instead of the element id `whatsapp-chat`. Keep the existing 30-minute condition and timer tag.
6. Phone: trigger `cta_click` where `cta_type` equals `phone`, instead of the class `webCellPhone`. There is no Ads conversion for calls today: create one in Google Ads and add it here.
7. Book Now and copy email: trigger on `cta_click` with `cta_type` `book_now` / `copy_email`. These are clicks, not leads: no Ads conversion.
8. GA4 events `begin_checkout` (trigger `form_start`) and `view_item` (trigger `view_service`), if you want those names.
9. Meta: Custom HTML tag on `generate_lead`: `<script>window.fbq && fbq('track', 'Lead');</script>`.
10. ChatGPT Ads: add its lead event on `generate_lead`, using the snippet shown in the OpenAI ads dashboard.
11. GA4 admin: mark `generate_lead` as a key event; remove `purchase` from key events. Past `purchase` figures are not real sales.

## To confirm
Three Google Ads accounts receive hits: `AW-16866299085` (inside GTM, holds the conversion labels), `AW-17815166062` and `AW-10994911017`
(page snippets in the admin panel). Check which are in use and remove the others.
