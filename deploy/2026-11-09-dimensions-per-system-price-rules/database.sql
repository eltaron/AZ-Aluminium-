-- Dimensions per system, height ranges in price lists, price rules on quote products
-- (run AFTER the two earlier 2026-11-09 folders)
ALTER TABLE `products` ADD `dimensions` JSON NULL AFTER `show_quote_prices`;

ALTER TABLE `configurator_pricing`
  ADD `min_height` DECIMAL(6,2) NOT NULL DEFAULT 0 AFTER `max_depth`,
  ADD `max_height` DECIMAL(6,2) NOT NULL DEFAULT 999 AFTER `min_height`;

ALTER TABLE `configurator_groups` ADD `price_rules` JSON NULL AFTER `product_attributes`;

INSERT IGNORE INTO `configurator_settings` (`key`, `value`, `created_at`, `updated_at`) VALUES
  ('enabled_dimensions', 'width,depth', NOW(), NOW()),
  ('min_height', '1', NOW(), NOW()),
  ('max_height', '4', NOW(), NOW()),
  ('height_step', '0.1', NOW(), NOW()),
  ('default_height', '2.5', NOW(), NOW());

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_11_09_000003_add_dimensions_and_price_rules', COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`;
