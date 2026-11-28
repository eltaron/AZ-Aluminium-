-- Quote products: show on customer quote request + link to several systems
ALTER TABLE `configurator_groups` ADD `show_in_customer_quote` TINYINT(1) NOT NULL DEFAULT 1 AFTER `is_active`;

CREATE TABLE `configurator_group_product` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `configurator_group_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  UNIQUE KEY `cg_product_unique` (`configurator_group_id`, `product_id`),
  CONSTRAINT `cgp_group_fk` FOREIGN KEY (`configurator_group_id`) REFERENCES `configurator_groups` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cgp_product_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `configurator_group_product` (`configurator_group_id`, `product_id`)
SELECT `id`, `product_id` FROM `configurator_groups` WHERE `product_id` IS NOT NULL;

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_11_09_000001_add_customer_visibility_and_systems_to_quote_products', COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`;
