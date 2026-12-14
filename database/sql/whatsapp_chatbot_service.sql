-- /whatsapp-marketing/whatsapp-chatbot: the services row of the new child page. Run once on each database (safe to run twice),
-- AFTER whatsapp_marketing_service.sql (the parent) and BEFORE the page's service_sections rows are created.
-- No API can create a services row. Afterwards clear the cache (/clear-cache) so the menus pick it up.
INSERT INTO services (name, sudo, slug, img_alt, description, icon, parent_id, created_at, updated_at)
SELECT 'WhatsApp Chatbot', 'WhatsApp Chatbot', 'whatsapp-chatbot', 'WhatsApp Chatbot and Automation Services in Dubai',
       'WhatsApp chatbots and automation in Dubai: flow and AI bots in English and Arabic that answer, qualify, book and hand over.',
       'bi bi-whatsapp', p.id, NOW(), NOW()
FROM services p
WHERE p.slug = 'whatsapp-marketing' AND p.parent_id = 0
  AND NOT EXISTS (SELECT 1 FROM (SELECT slug FROM services) s WHERE s.slug = 'whatsapp-chatbot');
