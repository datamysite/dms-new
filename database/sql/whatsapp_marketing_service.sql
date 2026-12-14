-- /whatsapp-marketing: the services row of the new hub page. Run once on each database (safe to run twice),
-- BEFORE the page's service_sections rows are created. No API can create a services row.
-- Afterwards clear the cache (/clear-cache) so the menus pick it up.
INSERT INTO services (name, sudo, slug, img_alt, description, icon, parent_id, navOrder, created_at, updated_at)
SELECT 'WhatsApp Marketing', 'WhatsApp', 'whatsapp-marketing', 'WhatsApp Marketing Agency in Dubai',
       'WhatsApp campaigns, Click to WhatsApp ads, API setup and chatbots in English and Arabic for businesses across the UAE.',
       'bi bi-whatsapp', 0, 16, NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM services WHERE slug = 'whatsapp-marketing');
