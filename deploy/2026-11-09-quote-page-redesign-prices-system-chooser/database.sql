-- Per system: show prices on the customer quote request
ALTER TABLE `products` ADD `show_quote_prices` TINYINT(1) NOT NULL DEFAULT 1 AFTER `is_active`;

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_11_09_000002_add_show_quote_prices_to_products', COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`;
