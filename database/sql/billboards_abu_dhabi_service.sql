-- /outdoor-advertising/billboards-advertising/abu-dhabi: the services row of the Abu Dhabi billboard page. Run once on each
-- database (safe to run twice), BEFORE the page's service_sections rows are created. The row sits under "Billboard
-- Advertising" with slug "abu-dhabi" (other pages use the same slug under other parents, so always look it up by parent_id).
-- No API can create a services row. Afterwards clear the cache (/clear-cache).
INSERT INTO services (name, sudo, slug, img_alt, description, icon, parent_id, created_at, updated_at)
SELECT 'Abu Dhabi', 'Abu Dhabi', 'abu-dhabi', 'Billboard Advertising in Abu Dhabi',
       'Billboard advertising in Abu Dhabi: unipoles, bridge banners, hoardings, building wraps and digital billboards, with the permit, printing and photos handled.',
       'bi bi-geo-alt', p.id, NOW(), NOW()
FROM services p
WHERE p.slug = 'billboards-advertising'
  AND NOT EXISTS (SELECT 1 FROM (SELECT slug, parent_id FROM services) s WHERE s.parent_id = p.id AND s.slug = 'abu-dhabi');
