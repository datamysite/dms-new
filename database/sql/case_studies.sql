SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `case_studies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `cover` VARCHAR(255) NOT NULL,
  `pdf` VARCHAR(255) NOT NULL,
  `priority` INT UNSIGNED NOT NULL DEFAULT 100,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `case_studies_pdf_unique` (`pdf`),
  KEY `case_studies_active_priority_index` (`is_active`, `priority`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Link table: one row per (case study, service)
CREATE TABLE IF NOT EXISTS `case_study_service` (
  `case_study_id` BIGINT UNSIGNED NOT NULL,
  `service_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`case_study_id`, `service_id`),
  KEY `case_study_service_service_index` (`service_id`),
  CONSTRAINT `case_study_service_case_study_foreign` FOREIGN KEY (`case_study_id`)
    REFERENCES `case_studies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `case_study_service_service_foreign` FOREIGN KEY (`service_id`)
    REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- The 16 current case studies. Safe to re-run: rows already there (same pdf) are skipped.
INSERT IGNORE INTO `case_studies` (`name`, `cover`, `pdf`, `priority`, `created_at`, `updated_at`) VALUES
('Nike', 'public/case-studies/v2/cover/nike.jpg', 'public/case-studies/v2/NIKE FINAL CASE STUDY.pdf', 10, NOW(), NOW()),
('Dubai Holding', 'public/case-studies/v2/cover/dubai-holding.jpg', 'public/case-studies/v2/DUBAI HOLDING FINAL CASE STUDY.pdf', 20, NOW(), NOW()),
('JD Sports', 'public/case-studies/v2/cover/jd-sports.jpg', 'public/case-studies/v2/JD SPORTS FINAL CASE STUDY.pdf', 30, NOW(), NOW()),
('Lenskart KSA', 'public/case-studies/v2/cover/lenskart.jpg', 'public/case-studies/v2/LENSKART FINAL CASE STUDY.pdf', 40, NOW(), NOW()),
('Dubai Duty Free', 'public/case-studies/v2/cover/ddf.jpg', 'public/case-studies/v2/DDF FINAL CASE STUDY.pdf', 50, NOW(), NOW()),
('Lenskart UAE', 'public/case-studies/v2/cover/lenskart.jpg', 'public/case-studies/v2/LENSKART- UAE FINAL CASE STUDY.pdf', 60, NOW(), NOW()),
('Jetour', 'public/case-studies/v2/cover/jetour.jpg', 'public/case-studies/v2/JETOUR FINAL CASE STUDY.pdf', 70, NOW(), NOW()),
('Danube Properties', 'public/case-studies/v2/cover/danube.jpg', 'public/case-studies/v2/DANUBE FINAL CASE STUDY.pdf', 80, NOW(), NOW()),
('Géant', 'public/case-studies/v2/cover/geant.jpg', 'public/case-studies/v2/GEANT FINAL CASE STUDY.pdf', 90, NOW(), NOW()),
('ILG Luxury Group', 'public/case-studies/v2/cover/ilg-cerrutti.jpg', 'public/case-studies/v2/ILG CERRUTTI FINAL CASE STUDY.pdf', 100, NOW(), NOW()),
('Century Financial', 'public/case-studies/v2/cover/century.jpg', 'public/case-studies/v2/CENTURY FINAL CASE STUDY.pdf', 110, NOW(), NOW()),
('Aswaaq', 'public/case-studies/v2/cover/aswaaq.jpg', 'public/case-studies/v2/ASWAAQ FINAL CASE STUDY.pdf', 120, NOW(), NOW()),
('StoneX', 'public/case-studies/v2/cover/stonex.jpg', 'public/case-studies/v2/STONEX FINAL CASE STUDY.pdf', 130, NOW(), NOW()),
('Tranquil Developers', 'public/case-studies/v2/cover/tranquil.jpg', 'public/case-studies/v2/TRANQUIL FINAL CASE STUDY.pdf', 140, NOW(), NOW()),
('SKIN111', 'public/case-studies/v2/cover/skin111.jpg', 'public/case-studies/v2/SKIN111 FINAL CASE STUDY.pdf', 150, NOW(), NOW()),
('Oscar Luxury Auto', 'public/case-studies/v2/cover/oscar.jpg', 'public/case-studies/v2/OSCAR FINAL CASE STUDY.pdf', 160, NOW(), NOW());
