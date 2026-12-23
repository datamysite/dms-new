-- /outdoor-advertising/flyers-distribution/sharjah: the services row of the new flyer city page. Run once on each database
-- (safe to run twice), BEFORE the page's service_sections rows are created. The row sits under "Flyers Distribution" with
-- slug "sharjah" (other pages use the same slug under other parents, so always look it up by parent_id).
-- No API can create a services row. Afterwards clear the cache (/clear-cache).
INSERT INTO services (name, sudo, slug, img_alt, description, icon, parent_id, created_at, updated_at)
SELECT 'Sharjah', 'Sharjah', 'sharjah', 'Flyer Distribution in Sharjah',
       'Flyer and leaflet distribution in Sharjah: door to door and hand to hand, with the Sharjah permit included and GPS tracked delivery.',
       'bi bi-geo-alt', p.id, NOW(), NOW()
FROM services p
WHERE p.slug = 'flyers-distribution'
  AND NOT EXISTS (SELECT 1 FROM (SELECT slug, parent_id FROM services) s WHERE s.parent_id = p.id AND s.slug = 'sharjah');
