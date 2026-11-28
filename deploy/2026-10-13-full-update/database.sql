-- AZ Aluminium update 2026-10-13
-- Run once on the server database (phpMyAdmin > SQL), AFTER uploading the files.
-- Same as the two new migrations; they are recorded in `migrations` so "php artisan migrate" will not run them again.

-- 1) Per-product feature blocks ("Op maat gemaakt", "Premium kwaliteit", ...)
ALTER TABLE `products`
    ADD COLUMN `features` LONGTEXT NULL AFTER `success_stories`;

-- 2) Price type of a quote-product choice: fixed / m2 / width / depth / percent
ALTER TABLE `configurator_options`
    ADD COLUMN `price_unit` VARCHAR(20) NOT NULL DEFAULT 'fixed' AFTER `price_adjustment`;

-- 3) Mark the migrations as done
SELECT IFNULL(MAX(`batch`), 0) + 1 INTO @batch FROM `migrations`;
INSERT INTO `migrations` (`migration`, `batch`) VALUES
    ('2026_10_13_000001_add_features_to_products_table', @batch),
    ('2026_10_13_000002_add_price_unit_to_configurator_options_table', @batch);
