-- The 7 new pages under /public-relations-pr-coverage (PR SEO edit pack, 2026-12-30). Run once on each database (safe to run
-- twice), BEFORE their service_sections rows are created. No API can create a services row. Afterwards clear the cache (/clear-cache).
-- "abu-dhabi" is shared with other pages; the code looks every child up under its parent.

INSERT INTO services (name, sudo, slug, img_alt, description, icon, parent_id, created_at, updated_at)
SELECT 'Press Release Distribution', 'Press Release Distribution', 'press-release-distribution', 'Press Release Distribution',
       'Press release writing and distribution in Dubai, with a report of every link.',
       'bi bi-megaphone', p.id, NOW(), NOW()
FROM services p
WHERE p.slug = 'public-relations-pr-coverage' AND p.parent_id = 0
  AND NOT EXISTS (SELECT 1 FROM (SELECT slug, parent_id FROM services) s WHERE s.parent_id = p.id AND s.slug = 'press-release-distribution');

INSERT INTO services (name, sudo, slug, img_alt, description, icon, parent_id, created_at, updated_at)
SELECT 'Digital PR', 'Digital PR', 'digital-pr', 'Digital PR',
       'Stories and links from news sites, so your brand is found on Google and in AI answers.',
       'bi bi-globe-americas', p.id, NOW(), NOW()
FROM services p
WHERE p.slug = 'public-relations-pr-coverage' AND p.parent_id = 0
  AND NOT EXISTS (SELECT 1 FROM (SELECT slug, parent_id FROM services) s WHERE s.parent_id = p.id AND s.slug = 'digital-pr');

INSERT INTO services (name, sudo, slug, img_alt, description, icon, parent_id, created_at, updated_at)
SELECT 'PR in Abu Dhabi', 'PR in Abu Dhabi', 'abu-dhabi', 'PR in Abu Dhabi',
       'Media coverage and press releases for companies and public bodies in Abu Dhabi.',
       'bi bi-geo-alt', p.id, NOW(), NOW()
FROM services p
WHERE p.slug = 'public-relations-pr-coverage' AND p.parent_id = 0
  AND NOT EXISTS (SELECT 1 FROM (SELECT slug, parent_id FROM services) s WHERE s.parent_id = p.id AND s.slug = 'abu-dhabi');

INSERT INTO services (name, sudo, slug, img_alt, description, icon, parent_id, created_at, updated_at)
SELECT 'Real Estate PR', 'Real Estate PR', 'real-estate-pr', 'Real Estate PR',
       'PR for property developers, brokerages and property technology companies.',
       'bi bi-buildings', p.id, NOW(), NOW()
FROM services p
WHERE p.slug = 'public-relations-pr-coverage' AND p.parent_id = 0
  AND NOT EXISTS (SELECT 1 FROM (SELECT slug, parent_id FROM services) s WHERE s.parent_id = p.id AND s.slug = 'real-estate-pr');

INSERT INTO services (name, sudo, slug, img_alt, description, icon, parent_id, created_at, updated_at)
SELECT 'Healthcare PR', 'Healthcare PR', 'healthcare-pr', 'Healthcare PR',
       'PR for clinics, hospitals and health brands.',
       'bi bi-activity', p.id, NOW(), NOW()
FROM services p
WHERE p.slug = 'public-relations-pr-coverage' AND p.parent_id = 0
  AND NOT EXISTS (SELECT 1 FROM (SELECT slug, parent_id FROM services) s WHERE s.parent_id = p.id AND s.slug = 'healthcare-pr');

INSERT INTO services (name, sudo, slug, img_alt, description, icon, parent_id, created_at, updated_at)
SELECT 'Finance and Fintech PR', 'Finance and Fintech PR', 'finance-fintech-pr', 'Finance and Fintech PR',
       'PR for banks, brokers, fintech and crypto firms.',
       'bi bi-graph-up-arrow', p.id, NOW(), NOW()
FROM services p
WHERE p.slug = 'public-relations-pr-coverage' AND p.parent_id = 0
  AND NOT EXISTS (SELECT 1 FROM (SELECT slug, parent_id FROM services) s WHERE s.parent_id = p.id AND s.slug = 'finance-fintech-pr');

INSERT INTO services (name, sudo, slug, img_alt, description, icon, parent_id, created_at, updated_at)
SELECT 'Hospitality PR', 'Hospitality PR', 'hospitality-pr', 'Hospitality PR',
       'PR for hotels, restaurants, cafes and food brands.',
       'bi bi-stars', p.id, NOW(), NOW()
FROM services p
WHERE p.slug = 'public-relations-pr-coverage' AND p.parent_id = 0
  AND NOT EXISTS (SELECT 1 FROM (SELECT slug, parent_id FROM services) s WHERE s.parent_id = p.id AND s.slug = 'hospitality-pr');
