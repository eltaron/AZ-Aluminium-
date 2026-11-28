-- 2026-10-26: 3D preview for quote products (same as migration 2026_10_26_000001_add_3d_preview_to_configurator).
-- Easiest on the server: run "php artisan migrate --force" instead of this file
-- (that also runs the two 2026_10_06 data fixes for option translations if they never ran).

ALTER TABLE `configurator_groups`
    ADD COLUMN `preview_type` VARCHAR(10) NOT NULL DEFAULT '2d' AFTER `image`,
    ADD COLUMN `model_3d` VARCHAR(255) NULL AFTER `preview_type`;

ALTER TABLE `configurator_options`
    ADD COLUMN `model_parts` JSON NULL AFTER `color_code`,
    ADD COLUMN `model_material` VARCHAR(255) NULL AFTER `model_parts`;

SELECT IFNULL(MAX(`batch`), 0) + 1 INTO @batch FROM `migrations`;
INSERT INTO `migrations` (`migration`, `batch`) VALUES
    ('2026_10_26_000001_add_3d_preview_to_configurator', @batch);
