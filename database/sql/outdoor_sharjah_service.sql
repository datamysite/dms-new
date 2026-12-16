-- /outdoor-advertising/sharjah: the services row of the new city page. Run once on each database (safe to run twice),
-- BEFORE the page's service_sections rows are created. The slug is "sharjah"; the code looks it up under the hub
-- (Services::outdoorCity). No API can create a services row. Afterwards clear the cache (/clear-cache).
INSERT INTO services (name, sudo, slug, img_alt, description, icon, parent_id, created_at, updated_at)
SELECT 'Sharjah', 'Sharjah', 'sharjah', 'Outdoor Advertising in Sharjah',
       'Outdoor advertising in Sharjah: commuter roads, neighbourhood streets and malls, with permits handled for you.',
       'bi bi-geo-alt', p.id, NOW(), NOW()
FROM services p
WHERE p.slug = 'outdoor-advertising' AND p.parent_id = 0
  AND NOT EXISTS (SELECT 1 FROM (SELECT slug, parent_id FROM services) s WHERE s.parent_id = p.id AND s.slug IN ('sharjah', 'outdoor-sharjah'));
