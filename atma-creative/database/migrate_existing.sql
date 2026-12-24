-- =============================================================================
-- MIGRASI AMAN DATABASE LAMA (atma_creative_db) — ATMA CREATIVE
-- Kompatibel dengan MySQL 8.0+ dan MariaDB 10.4+ (tanpa menghapus data seed)
-- =============================================================================

USE `atma_creative_db`;

DELIMITER $$

DROP PROCEDURE IF EXISTS `atma_add_col_if_missing`$$
CREATE PROCEDURE `atma_add_col_if_missing`(
  IN p_table VARCHAR(64),
  IN p_column VARCHAR(64),
  IN p_definition TEXT
)
BEGIN
  IF NOT EXISTS (
    SELECT 1
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = p_table
      AND COLUMN_NAME = p_column
  ) THEN
    SET @ddl = CONCAT('ALTER TABLE `', p_table, '` ADD COLUMN `', p_column, '` ', p_definition);
    PREPARE stmt FROM @ddl;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
  END IF;
END$$

-- 1. Tabel services: visual, skema harga, & urutan tampil
CALL `atma_add_col_if_missing`('services', 'image_url', "VARCHAR(255) DEFAULT 'assets/images/portfolio/port-banking.svg' AFTER `icon`")$$
CALL `atma_add_col_if_missing`('services', 'pricing_type', "ENUM('paid', 'free') NOT NULL DEFAULT 'paid' AFTER `image_url`")$$
CALL `atma_add_col_if_missing`('services', 'price', "BIGINT UNSIGNED NOT NULL DEFAULT 0 AFTER `pricing_type`")$$
CALL `atma_add_col_if_missing`('services', 'price_unit', "VARCHAR(100) NOT NULL DEFAULT 'Mulai dari / proyek' AFTER `price`")$$
CALL `atma_add_col_if_missing`('services', 'display_order', "INT NOT NULL DEFAULT 1 AFTER `workflow`")$$

-- 2. Tabel site_profiles: ringkasan footer, aset visual brand, & Google Maps
CALL `atma_add_col_if_missing`('site_profiles', 'short_bio', "TEXT AFTER `tagline`")$$
CALL `atma_add_col_if_missing`('site_profiles', 'logo_url', "VARCHAR(255) DEFAULT 'assets/images/logo-atma.png' AFTER `core_values`")$$
CALL `atma_add_col_if_missing`('site_profiles', 'hero_photo_url', "VARCHAR(255) DEFAULT 'assets/images/team/team-hero.jpg' AFTER `logo_url`")$$
CALL `atma_add_col_if_missing`('site_profiles', 'favicon_url', "VARCHAR(255) DEFAULT 'assets/images/favicon.png' AFTER `hero_photo_url`")$$
CALL `atma_add_col_if_missing`('site_profiles', 'map_embed_url', "TEXT AFTER `address`")$$
CALL `atma_add_col_if_missing`('site_profiles', 'map_link_url', "VARCHAR(500) AFTER `map_embed_url`")$$

-- 3. Tabel portfolios, teams, & testimonials: kolom gambar/avatar & rating
CALL `atma_add_col_if_missing`('portfolios', 'image_url', "VARCHAR(255) NOT NULL DEFAULT 'assets/images/portfolio/port-banking.svg' AFTER `year`")$$
CALL `atma_add_col_if_missing`('teams', 'avatar_url', "VARCHAR(255) NOT NULL DEFAULT 'assets/images/team/team-arya.jpg' AFTER `role_title`")$$
CALL `atma_add_col_if_missing`('teams', 'display_order', "INT NOT NULL DEFAULT 1 AFTER `skill_tags`")$$
CALL `atma_add_col_if_missing`('testimonials', 'avatar_url', "VARCHAR(255) DEFAULT 'assets/images/team/team-arya.jpg' AFTER `company_title`")$$
CALL `atma_add_col_if_missing`('testimonials', 'rating', "TINYINT UNSIGNED NOT NULL DEFAULT 5 AFTER `quote`")$$

DROP PROCEDURE IF EXISTS `atma_add_col_if_missing`$$

DELIMITER ;
