-- /whatsapp-marketing/whatsapp-business-api: the services row of the new child page. Run once on each database (safe to run twice),
-- AFTER whatsapp_marketing_service.sql (the parent) and BEFORE the page's service_sections rows are created.
-- No API can create a services row. Afterwards clear the cache (/clear-cache) so the menus pick it up.
INSERT INTO services (name, sudo, slug, img_alt, description, icon, parent_id, created_at, updated_at)
SELECT 'WhatsApp Business API', 'WhatsApp API', 'whatsapp-business-api', 'WhatsApp Business API Provider in Dubai',
       'Official WhatsApp Business API setup in Dubai, with English and Arabic templates, a shared team inbox and local support.',
       'bi bi-whatsapp', p.id, NOW(), NOW()
FROM services p
WHERE p.slug = 'whatsapp-marketing' AND p.parent_id = 0
  AND NOT EXISTS (SELECT 1 FROM (SELECT slug FROM services) s WHERE s.slug = 'whatsapp-business-api');
