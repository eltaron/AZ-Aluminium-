-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 01, 2026 at 03:26 AM
-- Server version: 11.8.9-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u697617541_azaluminum`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `log_name` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `event` varchar(255) DEFAULT NULL,
  `causer_type` varchar(255) DEFAULT NULL,
  `causer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `attribute_changes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attribute_changes`)),
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `log_name`, `description`, `subject_type`, `subject_id`, `event`, `causer_type`, `causer_id`, `attribute_changes`, `properties`, `created_at`, `updated_at`) VALUES
(1, 'default', 'created', 'App\\Models\\Quote', 1, 'created', NULL, NULL, '{\"attributes\":{\"id\":1,\"customer_id\":1,\"quote_number\":\"Q-2026-0001\",\"status\":\"draft\",\"notes\":null,\"configurator_data\":null,\"subtotal\":\"78797.34\",\"discount_percent\":\"5.00\",\"discount_amount\":\"3939.87\",\"total\":\"74857.47\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":null,\"viewed_at\":null,\"accepted_at\":null,\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:49.000000Z\",\"updated_at\":\"2026-05-23T06:20:49.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(2, 'default', 'created', 'App\\Models\\Quote', 2, 'created', NULL, NULL, '{\"attributes\":{\"id\":2,\"customer_id\":2,\"quote_number\":\"Q-2026-0002\",\"status\":\"accepted\",\"notes\":\"Iusto quasi natus saepe.\",\"configurator_data\":null,\"subtotal\":\"67148.45\",\"discount_percent\":\"5.00\",\"discount_amount\":\"3357.42\",\"total\":\"63791.03\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":\"2026-05-22T06:20:50.000000Z\",\"viewed_at\":\"2026-05-24T06:20:50.000000Z\",\"accepted_at\":\"2026-05-27T06:20:50.000000Z\",\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:50.000000Z\",\"updated_at\":\"2026-05-23T06:20:50.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(3, 'default', 'created', 'App\\Models\\Order', 1, 'created', NULL, NULL, '{\"attributes\":{\"id\":1,\"quote_id\":2,\"customer_id\":2,\"order_number\":\"ORD-2026-0001\",\"status\":\"in_production\",\"subtotal\":\"67148.45\",\"discount\":\"3357.42\",\"total\":\"63791.03\",\"paid_amount\":\"31895.52\",\"payment_status\":\"partial\",\"payment_method\":null,\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"shipping_address\":{\"address\":\"354 Keizersgracht\",\"city\":\"Rotterdam\",\"country\":\"Netherlands\"},\"billing_address\":{\"address\":\"354 Keizersgracht\",\"city\":\"Rotterdam\",\"country\":\"Netherlands\"},\"notes\":null,\"internal_notes\":null,\"installation_date\":\"2026-07-08T00:00:00.000000Z\",\"assigned_to\":1,\"created_at\":\"2026-05-23T06:20:50.000000Z\",\"updated_at\":\"2026-05-23T06:20:50.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(4, 'default', 'created', 'App\\Models\\Quote', 3, 'created', NULL, NULL, '{\"attributes\":{\"id\":3,\"customer_id\":2,\"quote_number\":\"Q-2026-0003\",\"status\":\"sent\",\"notes\":\"Consequatur cum sapiente facilis.\",\"configurator_data\":null,\"subtotal\":\"7936.06\",\"discount_percent\":\"0.00\",\"discount_amount\":\"0.00\",\"total\":\"7936.06\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":\"2026-04-28T06:20:50.000000Z\",\"viewed_at\":null,\"accepted_at\":null,\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:50.000000Z\",\"updated_at\":\"2026-05-23T06:20:50.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(5, 'default', 'created', 'App\\Models\\Quote', 4, 'created', NULL, NULL, '{\"attributes\":{\"id\":4,\"customer_id\":2,\"quote_number\":\"Q-2026-0004\",\"status\":\"viewed\",\"notes\":null,\"configurator_data\":null,\"subtotal\":\"132365.52\",\"discount_percent\":\"5.00\",\"discount_amount\":\"6618.28\",\"total\":\"125747.24\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":\"2026-05-01T06:20:50.000000Z\",\"viewed_at\":\"2026-05-03T06:20:50.000000Z\",\"accepted_at\":null,\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:50.000000Z\",\"updated_at\":\"2026-05-23T06:20:50.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(6, 'default', 'created', 'App\\Models\\Quote', 5, 'created', NULL, NULL, '{\"attributes\":{\"id\":5,\"customer_id\":3,\"quote_number\":\"Q-2026-0005\",\"status\":\"viewed\",\"notes\":null,\"configurator_data\":null,\"subtotal\":\"80760.25\",\"discount_percent\":\"5.00\",\"discount_amount\":\"4038.01\",\"total\":\"76722.24\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":\"2026-04-26T06:20:50.000000Z\",\"viewed_at\":\"2026-04-28T01:20:50.000000Z\",\"accepted_at\":null,\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:50.000000Z\",\"updated_at\":\"2026-05-23T06:20:50.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(7, 'default', 'created', 'App\\Models\\Quote', 6, 'created', NULL, NULL, '{\"attributes\":{\"id\":6,\"customer_id\":3,\"quote_number\":\"Q-2026-0006\",\"status\":\"accepted\",\"notes\":\"Esse porro doloribus nihil quam quam in.\",\"configurator_data\":null,\"subtotal\":\"103563.00\",\"discount_percent\":\"5.00\",\"discount_amount\":\"5178.15\",\"total\":\"98384.85\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":\"2026-05-11T06:20:50.000000Z\",\"viewed_at\":\"2026-05-11T15:20:50.000000Z\",\"accepted_at\":\"2026-05-17T06:20:50.000000Z\",\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:50.000000Z\",\"updated_at\":\"2026-05-23T06:20:50.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(8, 'default', 'created', 'App\\Models\\Order', 2, 'created', NULL, NULL, '{\"attributes\":{\"id\":2,\"quote_id\":6,\"customer_id\":3,\"order_number\":\"ORD-2026-0002\",\"status\":\"pending\",\"subtotal\":\"103563.00\",\"discount\":\"5178.15\",\"total\":\"98384.85\",\"paid_amount\":\"0.00\",\"payment_status\":\"unpaid\",\"payment_method\":null,\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"shipping_address\":{\"address\":\"33 Leidsestraat\",\"city\":\"Den Haag\",\"country\":\"Netherlands\"},\"billing_address\":{\"address\":\"33 Leidsestraat\",\"city\":\"Den Haag\",\"country\":\"Netherlands\"},\"notes\":null,\"internal_notes\":null,\"installation_date\":null,\"assigned_to\":1,\"created_at\":\"2026-05-23T06:20:50.000000Z\",\"updated_at\":\"2026-05-23T06:20:50.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(9, 'default', 'created', 'App\\Models\\Quote', 7, 'created', NULL, NULL, '{\"attributes\":{\"id\":7,\"customer_id\":3,\"quote_number\":\"Q-2026-0007\",\"status\":\"accepted\",\"notes\":null,\"configurator_data\":null,\"subtotal\":\"94097.49\",\"discount_percent\":\"5.00\",\"discount_amount\":\"4704.87\",\"total\":\"89392.62\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":\"2026-04-24T06:20:51.000000Z\",\"viewed_at\":\"2026-04-25T05:20:51.000000Z\",\"accepted_at\":\"2026-04-25T06:20:51.000000Z\",\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:51.000000Z\",\"updated_at\":\"2026-05-23T06:20:51.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(10, 'default', 'created', 'App\\Models\\Order', 3, 'created', NULL, NULL, '{\"attributes\":{\"id\":3,\"quote_id\":7,\"customer_id\":3,\"order_number\":\"ORD-2026-0003\",\"status\":\"installed\",\"subtotal\":\"94097.49\",\"discount\":\"4704.87\",\"total\":\"89392.62\",\"paid_amount\":\"44696.31\",\"payment_status\":\"partial\",\"payment_method\":null,\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"shipping_address\":{\"address\":\"33 Leidsestraat\",\"city\":\"Den Haag\",\"country\":\"Netherlands\"},\"billing_address\":{\"address\":\"33 Leidsestraat\",\"city\":\"Den Haag\",\"country\":\"Netherlands\"},\"notes\":null,\"internal_notes\":null,\"installation_date\":\"2026-07-21T00:00:00.000000Z\",\"assigned_to\":1,\"created_at\":\"2026-05-23T06:20:51.000000Z\",\"updated_at\":\"2026-05-23T06:20:51.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(11, 'default', 'created', 'App\\Models\\Quote', 8, 'created', NULL, NULL, '{\"attributes\":{\"id\":8,\"customer_id\":4,\"quote_number\":\"Q-2026-0008\",\"status\":\"draft\",\"notes\":null,\"configurator_data\":null,\"subtotal\":\"41293.97\",\"discount_percent\":\"5.00\",\"discount_amount\":\"2064.70\",\"total\":\"39229.27\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":null,\"viewed_at\":null,\"accepted_at\":null,\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:51.000000Z\",\"updated_at\":\"2026-05-23T06:20:51.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(12, 'default', 'created', 'App\\Models\\Quote', 9, 'created', NULL, NULL, '{\"attributes\":{\"id\":9,\"customer_id\":4,\"quote_number\":\"Q-2026-0009\",\"status\":\"sent\",\"notes\":\"Rem aliquam reiciendis qui magni tempora.\",\"configurator_data\":null,\"subtotal\":\"44069.84\",\"discount_percent\":\"5.00\",\"discount_amount\":\"2203.49\",\"total\":\"41866.35\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":\"2026-05-14T06:20:51.000000Z\",\"viewed_at\":null,\"accepted_at\":null,\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:51.000000Z\",\"updated_at\":\"2026-05-23T06:20:51.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(13, 'default', 'created', 'App\\Models\\Quote', 10, 'created', NULL, NULL, '{\"attributes\":{\"id\":10,\"customer_id\":5,\"quote_number\":\"Q-2026-0010\",\"status\":\"sent\",\"notes\":null,\"configurator_data\":null,\"subtotal\":\"16298.37\",\"discount_percent\":\"0.00\",\"discount_amount\":\"0.00\",\"total\":\"16298.37\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":\"2026-05-14T06:20:51.000000Z\",\"viewed_at\":null,\"accepted_at\":null,\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:51.000000Z\",\"updated_at\":\"2026-05-23T06:20:51.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(14, 'default', 'created', 'App\\Models\\Quote', 11, 'created', NULL, NULL, '{\"attributes\":{\"id\":11,\"customer_id\":5,\"quote_number\":\"Q-2026-0011\",\"status\":\"accepted\",\"notes\":\"Impedit vitae blanditiis nostrum iusto.\",\"configurator_data\":null,\"subtotal\":\"130978.13\",\"discount_percent\":\"5.00\",\"discount_amount\":\"6548.91\",\"total\":\"124429.22\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":\"2026-05-05T06:20:51.000000Z\",\"viewed_at\":\"2026-05-06T13:20:51.000000Z\",\"accepted_at\":\"2026-05-10T06:20:51.000000Z\",\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:51.000000Z\",\"updated_at\":\"2026-05-23T06:20:51.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(15, 'default', 'created', 'App\\Models\\Order', 4, 'created', NULL, NULL, '{\"attributes\":{\"id\":4,\"quote_id\":11,\"customer_id\":5,\"order_number\":\"ORD-2026-0004\",\"status\":\"completed\",\"subtotal\":\"130978.13\",\"discount\":\"6548.91\",\"total\":\"124429.22\",\"paid_amount\":\"124429.22\",\"payment_status\":\"paid\",\"payment_method\":null,\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"shipping_address\":{\"address\":\"360 Damrak\",\"city\":\"Eindhoven\",\"country\":\"Netherlands\"},\"billing_address\":{\"address\":\"360 Damrak\",\"city\":\"Eindhoven\",\"country\":\"Netherlands\"},\"notes\":null,\"internal_notes\":null,\"installation_date\":\"2026-06-25T00:00:00.000000Z\",\"assigned_to\":1,\"created_at\":\"2026-05-23T06:20:51.000000Z\",\"updated_at\":\"2026-05-23T06:20:51.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(16, 'default', 'created', 'App\\Models\\Quote', 12, 'created', NULL, NULL, '{\"attributes\":{\"id\":12,\"customer_id\":5,\"quote_number\":\"Q-2026-0012\",\"status\":\"accepted\",\"notes\":\"Nemo natus corporis laborum quaerat omnis dolorem.\",\"configurator_data\":null,\"subtotal\":\"30952.49\",\"discount_percent\":\"5.00\",\"discount_amount\":\"1547.62\",\"total\":\"29404.87\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":\"2026-05-04T06:20:51.000000Z\",\"viewed_at\":\"2026-05-05T17:20:51.000000Z\",\"accepted_at\":\"2026-05-08T06:20:51.000000Z\",\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:51.000000Z\",\"updated_at\":\"2026-05-23T06:20:51.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(17, 'default', 'created', 'App\\Models\\Order', 5, 'created', NULL, NULL, '{\"attributes\":{\"id\":5,\"quote_id\":12,\"customer_id\":5,\"order_number\":\"ORD-2026-0005\",\"status\":\"installed\",\"subtotal\":\"30952.49\",\"discount\":\"1547.62\",\"total\":\"29404.87\",\"paid_amount\":\"14702.44\",\"payment_status\":\"partial\",\"payment_method\":null,\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"shipping_address\":{\"address\":\"360 Damrak\",\"city\":\"Eindhoven\",\"country\":\"Netherlands\"},\"billing_address\":{\"address\":\"360 Damrak\",\"city\":\"Eindhoven\",\"country\":\"Netherlands\"},\"notes\":null,\"internal_notes\":null,\"installation_date\":\"2026-07-18T00:00:00.000000Z\",\"assigned_to\":1,\"created_at\":\"2026-05-23T06:20:51.000000Z\",\"updated_at\":\"2026-05-23T06:20:51.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(18, 'default', 'created', 'App\\Models\\Quote', 13, 'created', NULL, NULL, '{\"attributes\":{\"id\":13,\"customer_id\":6,\"quote_number\":\"Q-2026-0013\",\"status\":\"sent\",\"notes\":\"Perspiciatis minima totam fugiat consequatur officia.\",\"configurator_data\":null,\"subtotal\":\"8603.70\",\"discount_percent\":\"0.00\",\"discount_amount\":\"0.00\",\"total\":\"8603.70\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":\"2026-04-28T06:20:51.000000Z\",\"viewed_at\":null,\"accepted_at\":null,\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:51.000000Z\",\"updated_at\":\"2026-05-23T06:20:51.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(19, 'default', 'created', 'App\\Models\\Quote', 14, 'created', NULL, NULL, '{\"attributes\":{\"id\":14,\"customer_id\":7,\"quote_number\":\"Q-2026-0014\",\"status\":\"viewed\",\"notes\":\"Dicta soluta facere distinctio eligendi deserunt velit doloremque.\",\"configurator_data\":null,\"subtotal\":\"39956.61\",\"discount_percent\":\"5.00\",\"discount_amount\":\"1997.83\",\"total\":\"37958.78\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":\"2026-05-21T06:20:51.000000Z\",\"viewed_at\":\"2026-05-22T01:20:51.000000Z\",\"accepted_at\":null,\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:51.000000Z\",\"updated_at\":\"2026-05-23T06:20:51.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(20, 'default', 'created', 'App\\Models\\Quote', 15, 'created', NULL, NULL, '{\"attributes\":{\"id\":15,\"customer_id\":7,\"quote_number\":\"Q-2026-0015\",\"status\":\"draft\",\"notes\":null,\"configurator_data\":null,\"subtotal\":\"77690.46\",\"discount_percent\":\"5.00\",\"discount_amount\":\"3884.52\",\"total\":\"73805.94\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":null,\"viewed_at\":null,\"accepted_at\":null,\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:51.000000Z\",\"updated_at\":\"2026-05-23T06:20:51.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(21, 'default', 'created', 'App\\Models\\Quote', 16, 'created', NULL, NULL, '{\"attributes\":{\"id\":16,\"customer_id\":7,\"quote_number\":\"Q-2026-0016\",\"status\":\"viewed\",\"notes\":null,\"configurator_data\":null,\"subtotal\":\"202264.33\",\"discount_percent\":\"5.00\",\"discount_amount\":\"10113.22\",\"total\":\"192151.11\",\"valid_until\":\"2026-06-22T00:00:00.000000Z\",\"shipping_address\":null,\"currency\":\"EUR\",\"coupon_id\":null,\"coupon_discount\":\"0.00\",\"sent_at\":\"2026-05-08T06:20:51.000000Z\",\"viewed_at\":\"2026-05-09T03:20:51.000000Z\",\"accepted_at\":null,\"rejected_at\":null,\"rejection_reason\":null,\"created_by\":1,\"created_at\":\"2026-05-23T06:20:51.000000Z\",\"updated_at\":\"2026-05-23T06:20:51.000000Z\",\"deleted_at\":null}}', '[]', '2026-05-23 03:20:51', '2026-05-23 03:20:51');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'survey',
  `status` varchar(255) NOT NULL DEFAULT 'scheduled',
  `scheduled_at` datetime NOT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `customer_message` text DEFAULT NULL,
  `internal_notes` text DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `customer_id`, `order_id`, `type`, `status`, `scheduled_at`, `started_at`, `completed_at`, `location`, `latitude`, `longitude`, `notes`, `customer_message`, `internal_notes`, `assigned_to`, `start_time`, `title`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 1, 'survey', 'completed', '2026-05-15 22:20:50', NULL, '2026-05-20 16:20:50', '354 Keizersgracht, Rotterdam', NULL, NULL, 'Site survey completed. All measurements taken.', NULL, NULL, 1, NULL, NULL, '2026-05-23 03:20:50', '2026-09-03 12:48:25', '2026-09-03 12:48:25'),
(2, 2, 1, 'installation', 'scheduled', '2026-06-10 06:20:50', NULL, NULL, '354 Keizersgracht, Rotterdam', NULL, NULL, 'Installation scheduled.', NULL, NULL, 1, NULL, NULL, '2026-05-23 03:20:50', '2026-09-03 12:49:40', '2026-09-03 12:49:40'),
(3, 3, 3, 'survey', 'completed', '2026-05-13 17:20:51', NULL, '2026-05-21 18:20:51', '33 Leidsestraat, Den Haag', NULL, NULL, 'Site survey completed. All measurements taken.', NULL, NULL, 1, NULL, NULL, '2026-05-23 03:20:51', '2026-09-03 12:48:17', '2026-09-03 12:48:17'),
(4, 3, 3, 'installation', 'scheduled', '2026-06-11 06:20:51', NULL, NULL, '33 Leidsestraat, Den Haag', NULL, NULL, 'Installation scheduled.', NULL, NULL, 1, NULL, NULL, '2026-05-23 03:20:51', '2026-09-03 12:49:42', '2026-09-03 12:49:42'),
(5, 5, 4, 'survey', 'completed', '2026-04-27 19:20:51', NULL, '2026-05-21 20:20:51', '360 Damrak, Eindhoven', NULL, NULL, 'Site survey completed. All measurements taken.', NULL, NULL, 1, NULL, NULL, '2026-05-23 03:20:51', '2026-09-03 12:47:29', '2026-09-03 12:47:29'),
(6, 5, 4, 'installation', 'completed', '2026-05-13 06:20:51', NULL, '2026-05-21 06:20:51', '360 Damrak, Eindhoven', NULL, NULL, 'Installation completed successfully.', NULL, NULL, 1, NULL, NULL, '2026-05-23 03:20:51', '2026-09-03 12:47:32', '2026-09-03 12:47:32'),
(7, 5, 5, 'survey', 'completed', '2026-05-15 20:20:51', NULL, '2026-05-19 16:20:51', '360 Damrak, Eindhoven', NULL, NULL, 'Site survey completed. All measurements taken.', NULL, NULL, 1, NULL, NULL, '2026-05-23 03:20:51', '2026-09-03 12:48:20', '2026-09-03 12:48:20'),
(8, 5, 5, 'installation', 'scheduled', '2026-05-29 06:20:51', NULL, NULL, '360 Damrak, Eindhoven', NULL, NULL, 'Installation scheduled.', NULL, NULL, 1, NULL, NULL, '2026-05-23 03:20:51', '2026-09-03 12:49:37', '2026-09-03 12:49:37'),
(9, 1, NULL, 'installation', 'in_progress', '2026-05-22 08:00:00', NULL, NULL, 'Sloten', NULL, NULL, 'Work in progress. Framework installation underway.', NULL, NULL, 5, NULL, NULL, '2026-05-23 03:20:51', '2026-09-03 12:49:27', '2026-09-03 12:49:27'),
(10, 2, NULL, 'installation', 'pending', '2026-05-22 10:30:00', NULL, NULL, 'Antwerp, BE', NULL, NULL, 'Scheduled for site visit.', NULL, NULL, 5, NULL, NULL, '2026-05-23 03:20:51', '2026-09-03 12:49:30', '2026-09-03 12:49:30'),
(11, 3, NULL, 'inspection', 'completed', '2026-05-22 14:00:00', NULL, '2026-05-22 16:00:00', 'Berlin, DE', NULL, NULL, 'All work completed successfully. Client signed off.', NULL, NULL, 5, NULL, NULL, '2026-05-23 03:20:51', '2026-09-03 12:49:32', '2026-09-03 12:49:32'),
(12, 4, NULL, 'survey', 'scheduled', '2026-05-25 09:00:00', NULL, NULL, 'Rotterdam, NL', NULL, NULL, 'Scheduled for site visit.', NULL, NULL, 5, NULL, NULL, '2026-05-23 03:20:51', '2026-09-03 12:48:28', '2026-09-03 12:48:28'),
(13, 5, NULL, 'installation', 'scheduled', '2026-05-27 13:00:00', NULL, NULL, 'Haarlem', NULL, NULL, 'Scheduled for site visit.', NULL, NULL, 5, NULL, NULL, '2026-05-23 03:20:51', '2026-09-03 12:49:35', '2026-09-03 12:49:35'),
(14, 6, NULL, 'survey', 'cancelled', '2026-05-30 08:00:00', NULL, NULL, 'Amsterdam', NULL, NULL, 'Cancelled at client request.', NULL, NULL, 5, NULL, NULL, '2026-05-23 03:20:51', '2026-09-03 12:48:31', '2026-09-03 12:48:31'),
(15, 1, 1, 'survey', 'in_progress', '2026-06-17 16:22:30', NULL, '2026-06-25 16:22:34', 'الدور الارضي - المبني الرئيسي', NULL, NULL, NULL, NULL, NULL, 3, NULL, NULL, '2026-06-17 10:22:41', '2026-09-03 12:48:34', '2026-09-03 12:48:34'),
(16, 2, 1, 'survey', 'scheduled', '2026-07-06 01:16:14', NULL, NULL, 'ca', 61.0666922, -107.9917070, '{\"en\":\"\"}', NULL, NULL, NULL, NULL, NULL, '2026-07-05 19:16:26', '2026-09-03 12:48:37', '2026-09-03 12:48:37'),
(17, 9, 7, 'survey', 'scheduled', '2026-07-06 01:19:05', NULL, NULL, 'ca', 61.0666922, -107.9917070, '{\"en\":\"\"}', NULL, NULL, NULL, NULL, NULL, '2026-07-05 19:19:17', '2026-09-03 12:48:40', '2026-09-03 12:48:40'),
(18, 9, 8, 'survey', 'scheduled', '2026-07-06 08:47:22', NULL, NULL, NULL, NULL, NULL, '{\"en\":\"\"}', NULL, NULL, NULL, NULL, NULL, '2026-07-06 02:47:46', '2026-09-03 12:48:42', '2026-09-03 12:48:42'),
(19, 20, NULL, 'survey', 'cancelled', '2026-09-18 11:52:22', NULL, NULL, 'Surinamestraat 6', 52.0892907, 4.3076991, '{\"nl\":\"\"}', NULL, NULL, NULL, NULL, NULL, '2026-09-03 11:52:29', '2026-09-03 12:48:45', '2026-09-03 12:48:45'),
(20, 20, 3, 'maintenance', 'scheduled', '2026-09-18 15:00:00', NULL, NULL, 'Surinamestraat 62', 52.0931761, 5.0891696, '{\"nl\":\"\"}', NULL, NULL, NULL, NULL, NULL, '2026-09-03 12:43:29', '2026-09-03 12:44:08', '2026-09-03 12:44:08'),
(21, 20, 9, 'maintenance', 'scheduled', '2026-09-18 12:00:00', NULL, NULL, NULL, NULL, NULL, '{\"en\":\"موعد أخذ القياسات والمعاينة\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', NULL, '{\"en\":\"انتبه الى ارتفاع الحائط\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', 4, NULL, NULL, '2026-09-03 12:51:22', '2026-09-09 13:05:01', '2026-09-09 13:05:01'),
(22, 20, 3, 'maintenance', 'scheduled', '2026-09-10 12:58:53', NULL, NULL, 'Surinamestraat 62', 52.0931761, 5.0891696, '{\"nl\":\"\"}', NULL, NULL, NULL, NULL, NULL, '2026-09-03 12:58:57', '2026-09-09 13:04:59', '2026-09-09 13:04:59'),
(23, 23, 17, 'survey', 'issue_reported', '2026-09-26 14:48:12', NULL, '2026-09-11 12:12:53', 'Surinamestrrat 630', NULL, NULL, '{\"en\":null,\"ar\":\"[ISSUE: مخاوف العميل] مشكلة\",\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', NULL, '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', 5, NULL, NULL, '2026-09-10 14:48:32', '2026-09-11 12:28:41', NULL),
(24, 9, 18, 'survey', 'scheduled', '2026-09-18 19:47:17', NULL, NULL, 'Elmoalmeen street', NULL, NULL, '{\"nl\":\"\"}', NULL, NULL, NULL, NULL, NULL, '2026-09-18 18:47:44', '2026-09-18 18:47:44', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('az-aluminium-cache-0ade7c2cf97f75d009975f4d720d1fa6c19f4897', 'i:1;', 1789044465),
('az-aluminium-cache-0ade7c2cf97f75d009975f4d720d1fa6c19f4897:timer', 'i:1789044465;', 1789044465),
('az-aluminium-cache-17ba0791499db908433b80f37c5fbc89b870084b', 'i:1;', 1789749259),
('az-aluminium-cache-17ba0791499db908433b80f37c5fbc89b870084b:timer', 'i:1789749259;', 1789749259),
('az-aluminium-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1790330136),
('az-aluminium-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1790330136;', 1790330136),
('az-aluminium-cache-livewire-rate-limiter:0318336daf7a0a2c50bda5534096a468cf2b8b57', 'i:1;', 1788294491),
('az-aluminium-cache-livewire-rate-limiter:0318336daf7a0a2c50bda5534096a468cf2b8b57:timer', 'i:1788294491;', 1788294491),
('az-aluminium-cache-livewire-rate-limiter:0a1fd6ce14aabc4bef22a499a27daca4d85082b2', 'i:1;', 1788013899),
('az-aluminium-cache-livewire-rate-limiter:0a1fd6ce14aabc4bef22a499a27daca4d85082b2:timer', 'i:1788013899;', 1788013899),
('az-aluminium-cache-livewire-rate-limiter:1661ea7babc120460d12ddec01a059fc951b735d', 'i:1;', 1789574071),
('az-aluminium-cache-livewire-rate-limiter:1661ea7babc120460d12ddec01a059fc951b735d:timer', 'i:1789574071;', 1789574071),
('az-aluminium-cache-livewire-rate-limiter:1fd4e777a24af1e38e4a6293581ca2eed085c2a4', 'i:1;', 1785691994),
('az-aluminium-cache-livewire-rate-limiter:1fd4e777a24af1e38e4a6293581ca2eed085c2a4:timer', 'i:1785691994;', 1785691994),
('az-aluminium-cache-livewire-rate-limiter:32ed177fd35ec7653fd9dff217207e9d8d06e35f', 'i:1;', 1788313372),
('az-aluminium-cache-livewire-rate-limiter:32ed177fd35ec7653fd9dff217207e9d8d06e35f:timer', 'i:1788313372;', 1788313372),
('az-aluminium-cache-livewire-rate-limiter:4a4a5a556190e89208ea9bbb51032f1398ed7337', 'i:1;', 1790064226),
('az-aluminium-cache-livewire-rate-limiter:4a4a5a556190e89208ea9bbb51032f1398ed7337:timer', 'i:1790064226;', 1790064226),
('az-aluminium-cache-livewire-rate-limiter:4df16fd5bf3b58eb48bae419501b3b594d25750d', 'i:1;', 1789818531),
('az-aluminium-cache-livewire-rate-limiter:4df16fd5bf3b58eb48bae419501b3b594d25750d:timer', 'i:1789818531;', 1789818531),
('az-aluminium-cache-livewire-rate-limiter:5594efa983b98d7c2943034e143b3d2e24d18f8a', 'i:1;', 1790679987),
('az-aluminium-cache-livewire-rate-limiter:5594efa983b98d7c2943034e143b3d2e24d18f8a:timer', 'i:1790679987;', 1790679987),
('az-aluminium-cache-livewire-rate-limiter:6f9d1ca18b388cab7816de7e7bd45eb4f2f782ea', 'i:1;', 1788807995),
('az-aluminium-cache-livewire-rate-limiter:6f9d1ca18b388cab7816de7e7bd45eb4f2f782ea:timer', 'i:1788807995;', 1788807995),
('az-aluminium-cache-livewire-rate-limiter:74efbf5923b7093f999aa77276d1a271d25b3244', 'i:1;', 1788120954),
('az-aluminium-cache-livewire-rate-limiter:74efbf5923b7093f999aa77276d1a271d25b3244:timer', 'i:1788120954;', 1788120954),
('az-aluminium-cache-livewire-rate-limiter:85ef3cc4af84e2a9fc6a7681651003524342166d', 'i:1;', 1788817746),
('az-aluminium-cache-livewire-rate-limiter:85ef3cc4af84e2a9fc6a7681651003524342166d:timer', 'i:1788817746;', 1788817746),
('az-aluminium-cache-livewire-rate-limiter:a0493b93b59a26db3c77024673a3db3dce60734b', 'i:1;', 1790329805),
('az-aluminium-cache-livewire-rate-limiter:a0493b93b59a26db3c77024673a3db3dce60734b:timer', 'i:1790329805;', 1790329805),
('az-aluminium-cache-livewire-rate-limiter:a17961fa74e9275d529f489537f179c05d50c2f3', 'i:1;', 1785525139),
('az-aluminium-cache-livewire-rate-limiter:a17961fa74e9275d529f489537f179c05d50c2f3:timer', 'i:1785525139;', 1785525139),
('az-aluminium-cache-livewire-rate-limiter:c9842d77afb9881a1d55e12d6fb31883c364b9f0', 'i:1;', 1788289311),
('az-aluminium-cache-livewire-rate-limiter:c9842d77afb9881a1d55e12d6fb31883c364b9f0:timer', 'i:1788289311;', 1788289311),
('az-aluminium-cache-livewire-rate-limiter:edcb392af5ac8f6b97759f5e4632b160f3e71f36', 'i:1;', 1788975553),
('az-aluminium-cache-livewire-rate-limiter:edcb392af5ac8f6b97759f5e4632b160f3e71f36:timer', 'i:1788975553;', 1788975553),
('az-aluminium-cache-livewire-rate-limiter:edd3b1b5d1838cc36caa77b2e05a08c84f90b9eb', 'i:1;', 1789624118),
('az-aluminium-cache-livewire-rate-limiter:edd3b1b5d1838cc36caa77b2e05a08c84f90b9eb:timer', 'i:1789624118;', 1789624118),
('az-aluminium-cache-livewire-rate-limiter:ef41f88d96283f9dc7cb03633b507263b62a8705', 'i:1;', 1787391546),
('az-aluminium-cache-livewire-rate-limiter:ef41f88d96283f9dc7cb03633b507263b62a8705:timer', 'i:1787391546;', 1787391546),
('az-aluminium-cache-livewire-rate-limiter:f0e6dff0468fa9166a14fad27acbff6242bbc95a', 'i:1;', 1788883549),
('az-aluminium-cache-livewire-rate-limiter:f0e6dff0468fa9166a14fad27acbff6242bbc95a:timer', 'i:1788883549;', 1788883549),
('az-aluminium-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:47:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:14:\"view-dashboard\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:14:\"view-customers\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:16:\"create-customers\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:14:\"edit-customers\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:16:\"delete-customers\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:11:\"view-quotes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:13:\"create-quotes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:11:\"edit-quotes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:13:\"delete-quotes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:11:\"view-orders\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:13:\"create-orders\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:11:\"edit-orders\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:13:\"delete-orders\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:13:\"view-products\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:15:\"create-products\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:13:\"edit-products\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:15:\"delete-products\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:17:\"view-appointments\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:19:\"create-appointments\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:17:\"edit-appointments\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:19:\"delete-appointments\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:13:\"view-projects\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:15:\"create-projects\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:13:\"edit-projects\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:15:\"delete-projects\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:20:\"view-warranty-claims\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:20:\"edit-warranty-claims\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:21:\"view-contact-messages\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:22:\"reply-contact-messages\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:12:\"view-gallery\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:14:\"manage-gallery\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:9:\"view-faqs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:11:\"manage-faqs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:13:\"view-settings\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:15:\"update-settings\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:9:\"view-team\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:11:\"manage-team\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:17:\"view-testimonials\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:19:\"manage-testimonials\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:10:\"view-pages\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:40;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:12:\"manage-pages\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:41;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:15:\"view-newsletter\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:42;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:17:\"manage-newsletter\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:43;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:12:\"view-coupons\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:44;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:14:\"manage-coupons\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:45;a:4:{s:1:\"a\";i:46;s:1:\"b\";s:12:\"view-reviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:46;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:14:\"manage-reviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}}s:5:\"roles\";a:4:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:11:\"super-admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:7:\"manager\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";i:4;s:1:\"b\";s:5:\"staff\";s:1:\"c\";s:3:\"web\";}}}', 1790864727);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `configurator_groups`
--

CREATE TABLE `configurator_groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `step_number` int(11) NOT NULL,
  `min_selections` int(11) NOT NULL DEFAULT 1,
  `max_selections` int(11) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `configurator_groups`
--

INSERT INTO `configurator_groups` (`id`, `name`, `slug`, `description`, `icon`, `step_number`, `min_selections`, `max_selections`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(17, 'Kleur van het aluminium', 'Kleur van het aluminium', NULL, NULL, 1, 1, 1, 1, 0, '2026-09-24 12:38:33', '2026-09-24 12:38:33');

-- --------------------------------------------------------

--
-- Table structure for table `configurator_options`
--

CREATE TABLE `configurator_options` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `group_id` bigint(20) UNSIGNED DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `technical_specs` longtext DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price_adjustment` decimal(10,2) NOT NULL DEFAULT 0.00,
  `color_code` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `configurator_options`
--

INSERT INTO `configurator_options` (`id`, `group_id`, `parent_id`, `technical_specs`, `name`, `description`, `image`, `price_adjustment`, `color_code`, `is_default`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(79, 17, NULL, '[{\"label\":\"Kleur\",\"value\":\"Raal\",\"show_in_pdf\":true}]', 'Antraciet', 'RAL7016', 'configurator-options/01M39G0SS3W7QG0Z86ETWTAQW6.png', 0.00, NULL, 1, 1, 0, '2026-09-24 12:40:14', '2026-09-24 12:40:14'),
(80, 17, NULL, '[]', 'Zwart', 'RAL9005', 'configurator-options/01M39G8A4J7QQSFRK6H08TGA2R.png', 100.00, '#7a1818', 0, 1, 0, '2026-09-24 12:44:20', '2026-09-24 12:44:20');

-- --------------------------------------------------------

--
-- Table structure for table `configurator_pricing`
--

CREATE TABLE `configurator_pricing` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `min_width` decimal(5,2) NOT NULL,
  `max_width` decimal(5,2) NOT NULL,
  `min_depth` decimal(5,2) NOT NULL,
  `max_depth` decimal(5,2) NOT NULL,
  `base_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `price_per_m2` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `configurator_pricing`
--

INSERT INTO `configurator_pricing` (`id`, `min_width`, `max_width`, `min_depth`, `max_depth`, `base_price`, `price_per_m2`, `created_at`, `updated_at`) VALUES
(13, 2.00, 4.00, 2.00, 3.00, 2800.00, 0.00, '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(14, 2.00, 4.00, 3.00, 4.00, 3200.00, 0.00, '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(15, 2.00, 4.00, 4.00, 6.00, 3600.00, 180.00, '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(16, 4.00, 6.00, 2.00, 3.00, 3400.00, 0.00, '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(17, 4.00, 6.00, 3.00, 4.00, 3900.00, 0.00, '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(18, 4.00, 6.00, 4.00, 6.00, 4500.00, 200.00, '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(19, 6.00, 8.00, 2.00, 3.00, 4200.00, 0.00, '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(20, 6.00, 8.00, 3.00, 4.00, 4800.00, 0.00, '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(21, 6.00, 8.00, 4.00, 6.00, 5500.00, 220.00, '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(22, 8.00, 12.00, 2.00, 3.00, 5200.00, 0.00, '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(23, 8.00, 12.00, 3.00, 4.00, 6000.00, 0.00, '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(24, 8.00, 12.00, 4.00, 6.00, 7000.00, 250.00, '2026-08-17 13:59:34', '2026-08-17 13:59:34');

-- --------------------------------------------------------

--
-- Table structure for table `configurator_settings`
--

CREATE TABLE `configurator_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `configurator_settings`
--

INSERT INTO `configurator_settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(13, 'min_width', '2', '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(14, 'max_width', '12', '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(15, 'min_depth', '2', '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(16, 'max_depth', '6', '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(17, 'default_width', '4', '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(18, 'default_depth', '3', '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(19, 'width_step', '0.5', '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(20, 'depth_step', '0.5', '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(21, 'company_name', 'AZ Aluminium', '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(22, 'vat_rate', '21', '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(23, 'currency', 'EUR', '2026-08-17 13:59:34', '2026-08-17 13:59:34'),
(24, 'currency_symbol', '€', '2026-08-17 13:59:34', '2026-08-17 13:59:34');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `replied_at` timestamp NULL DEFAULT NULL,
  `reply` text DEFAULT NULL,
  `replied_by` bigint(20) UNSIGNED DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `company`, `subject`, `message`, `is_read`, `replied_at`, `reply`, `replied_by`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 'Robert Klaassen', 'robert@example.com', '+31 6 98765432', NULL, 'Pergola Installation Inquiry', 'I am interested in a bioclimatic pergola for my garden in Haarlem. Could you provide a quote for a 5x4m structure with LED lighting and rain sensors?', 1, '2026-06-17 10:23:03', '<p>test</p>', 1, NULL, '2026-05-23 03:20:51', '2026-06-17 10:23:03'),
(2, 'Maria Fernandez', 'maria@example.com', '+34 612 345 678', 'Costa del Sol Properties', 'Commercial Project', 'We are developing a luxury apartment complex in Marbella and need aluminium sliding glass walls for 24 units. Please send your commercial pricing and lead times.', 0, NULL, NULL, NULL, NULL, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(3, 'Henk de Vries', 'henk@example.com', '+31 6 54321098', 'De Vries Renovations', 'Replacement Windows', 'We need to replace 12 old windows in a historic building in Leiden with modern aluminium frames that match the original style. Is this something you can help with?', 0, NULL, NULL, NULL, NULL, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(4, 'ahmed eltaroun', 'eltaroon1082000@gmail.com', '01507666569', NULL, NULL, 'قفليثغف ثسقفغفيقغفثق  فبا', 0, NULL, NULL, NULL, NULL, '2026-07-05 06:14:13', '2026-07-05 06:14:13'),
(5, 'ahmed eltaroun', 'eltaroon1082000@gmail.com', '01507666569', NULL, NULL, 'قفليثغف ثسقفغفيقغفثق  فبا', 0, NULL, NULL, NULL, NULL, '2026-07-05 06:15:04', '2026-07-05 06:15:04'),
(6, 'ahmed eltaroun', 'eltaroon1082000@gmail.com', '01507666569', NULL, NULL, 'فثسفث  سيلبءل بل يبئلسئسئ  سئب لءل سل', 0, NULL, NULL, NULL, NULL, '2026-07-05 06:16:40', '2026-07-05 06:16:40');

-- --------------------------------------------------------

--
-- Table structure for table `conversations`
--

CREATE TABLE `conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `channel` varchar(255) NOT NULL,
  `contact_identifier` varchar(255) NOT NULL,
  `contact_name` varchar(255) DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `lifecycle_stage` varchar(255) NOT NULL DEFAULT 'lead',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `conversations`
--

INSERT INTO `conversations` (`id`, `channel`, `contact_identifier`, `contact_name`, `customer_id`, `assigned_to`, `status`, `lifecycle_stage`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'whatsapp', '+201234567890', 'Ahmed Ali', NULL, 1, 'open', 'lead', '2026-06-17 13:19:53', '2026-06-17 13:19:53', NULL),
(2, 'email', 'ahaaa@gmail.com', 'Aylavia', 24, NULL, 'active', 'contacted', '2026-09-25 14:43:12', '2026-09-25 14:43:12', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `min_order_amount` decimal(10,2) DEFAULT NULL,
  `max_uses` int(11) DEFAULT NULL,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `starts_at` date DEFAULT NULL,
  `expires_at` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `description`, `type`, `value`, `min_order_amount`, `max_uses`, `used_count`, `starts_at`, `expires_at`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'WELCOME10', '{\"en\":\"10% off for new customers\",\"ar\":\"خصم 10% للعملاء الجدد\"}', 'percentage', 10.00, NULL, 50, 0, '2026-04-23', '2026-07-27', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(2, 'SUMMER2026', '{\"en\":\"Summer sale - 15% off orders over €5,000\",\"ar\":\"تخفيضات الصيف - خصم 15% على الطلبات فوق 5,000 يورو\"}', 'percentage', 15.00, 5000.00, 100, 0, '2026-04-23', '2026-07-24', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(3, 'FLAT500', '{\"en\":\"€500 off orders over €10,000\",\"ar\":\"خصم 500 يورو على الطلبات فوق 10,000 يورو\"}', 'fixed', 500.00, 10000.00, 20, 0, '2026-04-23', '2026-09-13', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(4, 'PROJECT1000', '{\"en\":\"€1,000 off large projects over €25,000\",\"ar\":\"خصم 1,000 يورو على المشاريع الكبيرة فوق 25,000 يورو\"}', 'fixed', 1000.00, 25000.00, 10, 0, '2026-04-23', '2026-08-27', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(5, 'WELCOME15', '{\"en\":null}', 'percentage', 30.00, NULL, NULL, 0, '2026-06-17', '2026-06-19', 0, '2026-06-17 10:43:31', '2026-06-17 10:43:31');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `contact_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `vat_number` varchar(255) DEFAULT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'EUR',
  `language` varchar(5) NOT NULL DEFAULT 'en',
  `notes` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `priority` varchar(20) NOT NULL DEFAULT 'medium',
  `lifecycle_stage` varchar(50) NOT NULL DEFAULT 'lead',
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `company_name`, `avatar`, `contact_name`, `email`, `phone`, `mobile`, `address`, `city`, `country`, `postal_code`, `vat_number`, `currency`, `language`, `notes`, `status`, `priority`, `lifecycle_stage`, `assigned_to`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Amsterdam Residence BV', NULL, 'Pieter van Dam', 'pieter@amsterdamresidence.nl', '+31 20 5550101', '+31 6 60104283', '310 Prinsengracht', 'Amsterdam', 'Netherlands', '4411 SS', 'NL1926927356B01', 'EUR', 'en', 'Harum quia sunt in dolor nostrum et et.', 'active', 'medium', 'won', NULL, '2026-05-23 03:20:48', '2026-09-25 14:20:38', '2026-09-25 14:20:38'),
(2, 'Berg Architects', NULL, 'Peter van den Berg', 'peter@bergarchitects.nl', '+31 20 5550102', '+31 6 96444481', '354 Keizersgracht', 'Rotterdam', 'Netherlands', '1277 XI', 'NL8972518791B01', 'EUR', 'en', NULL, 'active', 'medium', 'won', NULL, '2026-05-23 03:20:48', '2026-09-25 14:20:44', '2026-09-25 14:20:44'),
(3, 'The Hague Luxury Homes', NULL, 'Sophie de Wit', 'sophie@hagueluxury.nl', '+31 70 5550103', '+31 6 34899163', '33 Leidsestraat', 'Den Haag', 'Netherlands', '2476 SE', 'NL2952896223B01', 'EUR', 'en', 'Omnis molestiae eius quis deleniti.', 'active', 'medium', 'won', NULL, '2026-05-23 03:20:48', '2026-09-25 14:20:50', '2026-09-25 14:20:50'),
(4, 'Utrecht Design Studio', NULL, 'Jan Jansen', 'jan@utrechtstudio.nl', '+31 30 5550104', '+31 6 86930761', '49 Herengracht', 'Utrecht', 'Netherlands', '7043 JS', 'NL1244552095B01', 'EUR', 'en', NULL, 'active', 'medium', 'won', NULL, '2026-05-23 03:20:48', '2026-09-25 14:20:59', '2026-09-25 14:20:59'),
(5, 'Eindhoven Tech Park', NULL, 'Emma Philips', 'emma@eindhovenpark.nl', '+31 40 5550105', '+31 6 25651789', '360 Damrak', 'Eindhoven', 'Netherlands', '6691 OG', 'NL4097558040B01', 'EUR', 'en', NULL, 'active', 'medium', 'won', NULL, '2026-05-23 03:20:48', '2026-09-25 14:21:06', '2026-09-25 14:21:06'),
(6, 'Maastricht Heritage Homes', NULL, 'Luc Dubois', 'luc@maastrichthomes.nl', '+31 43 5550106', '+31 6 18334706', '263 Leidsestraat', 'Maastricht', 'Netherlands', '3947 VS', 'NL4793151826B01', 'EUR', 'en', 'Nostrum perspiciatis laudantium dolor ullam est.', 'active', 'medium', 'won', NULL, '2026-05-23 03:20:48', '2026-09-25 14:22:06', '2026-09-25 14:22:06'),
(7, 'Groningen Modern Living', NULL, 'Anna de Jong', 'anna@groningenmodern.nl', '+31 50 5550107', '+31 6 10801391', '24 Herengracht', 'Groningen', 'Netherlands', '7616 DP', 'NL2922211845B01', 'EUR', 'en', 'Labore debitis et nisi porro officiis.', 'active', 'medium', 'won', NULL, '2026-05-23 03:20:48', '2026-09-25 14:22:14', '2026-09-25 14:22:14'),
(8, 'test', NULL, 'test', 'Samehbahnasy78@gmail.com', '01001929178', '01001929178', 'Elmoalmeen street\nTakseem 2 Kafr elsheikh Egypt', 'kafr el sheikh', 'Egypt', '33512', 't11', 'EUR', 'fr', 'test', 'inactive', 'medium', 'lead', NULL, '2026-06-17 10:23:24', '2026-09-25 14:21:12', '2026-09-25 14:21:12'),
(9, 'ahmed eltaroun', NULL, 'ahmed eltaroun', 'eltaroon1082000@gmail.com', '+201507666569', NULL, 'Elmoalmeen street', 'kafr el sheikh', 'NL', '33512', NULL, 'EUR', 'nl', NULL, 'lead', 'medium', 'won', NULL, '2026-07-05 06:11:11', '2026-09-20 18:17:59', NULL),
(10, 'Test Customer BV', NULL, 'Test Customer', 'customer@azaluminium.com', '+31 6 11223344', '+31 6 11223344', 'Keizersgracht 100', 'Amsterdam', 'Netherlands', '1015 CW', 'NL001234567B01', 'EUR', 'en', NULL, 'active', 'medium', 'qualified', NULL, '2026-07-22 18:13:02', '2026-07-31 18:21:15', NULL),
(15, 'TT5', NULL, 'TT5', 'tt5-6a6ca57b1c008@test.dev', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EUR', 'en', NULL, 'active', 'medium', 'lead', NULL, '2026-07-31 12:39:07', '2026-09-25 14:27:33', '2026-09-25 14:27:33'),
(20, 'AZ Alu', 'avatars/brvCeFZHhpkfWljVq6hwpRYN1GtADyBuciU4cU35.jpg', 'Anas Abojamil', 'anasabojamilnl@gmail.com', '+31685653564', NULL, 'Surinamestraat 6', 'Utrecht', 'NL', '3531KL', NULL, 'EUR', 'en', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', 'lead', 'medium', 'lead', NULL, '2026-09-03 10:36:00', '2026-09-11 23:51:16', NULL),
(21, 'aaaaaaaabod', NULL, 'aaaaaaaabod', 'abodalahmd9696@gmail.com', '+963938324111', NULL, NULL, NULL, NULL, NULL, NULL, 'EUR', 'en', NULL, 'lead', 'medium', 'lead', NULL, '2026-09-03 11:50:47', '2026-09-03 11:50:47', NULL),
(23, 'Anas', 'avatars/PY7MOFTiRdyBIIncpX0xuRoVwgIf4YtGq4BseMrz.jpg', 'Anas', 'anasabojamil@gmail.com', '0685653564', NULL, 'Surinamestraat 6', 'Utrecht', 'NL', '3531KL', NULL, 'EUR', 'en', NULL, 'active', 'medium', 'lost', NULL, '2026-09-06 19:41:14', '2026-09-10 14:41:46', NULL),
(24, 'Aylavia', NULL, 'Anaaaas', 'ahaaa@gmail.com', '+31685653564', NULL, 'AWDDD', 'سوريا', 'NL', '', NULL, 'EUR', 'en', NULL, 'lead', 'medium', 'contacted', NULL, '2026-09-06 21:12:59', '2026-09-25 14:42:17', NULL),
(25, 'test', NULL, 'ahmed eltaroun', 'eltaroon1082@gmail.com', '01532565454', NULL, 'cairo 1', 'cairo', 'NL', '33512', NULL, 'EUR', 'en', NULL, 'lead', 'medium', 'lead', NULL, '2026-09-16 13:10:34', '2026-09-25 14:32:26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`question`)),
  `answer` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`answer`)),
  `category` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '{\"en\":\"How long does installation typically take?\",\"ar\":\"كم من الوقت يستغرق التركيب عادة؟\"}', '{\"en\":\"Most standard installations (doors or windows) take 1-2 days. Larger projects like pergolas or winter gardens may take 3-7 days depending on complexity and site conditions.\",\"ar\":\"معظم التركيبات القياسية (الأبواب أو النوافذ) تستغرق 1-2 يوم. المشاريع الأكبر مثل البرجولات أو الحدائق الشتوية قد تستغرق 3-7 أيام حسب التعقيد وظروف الموقع.\"}', 'installation', 0, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(2, '{\"en\":\"What is your warranty coverage?\",\"ar\":\"ما هو تغطية الضمان؟\"}', '{\"en\":\"We offer up to 10 years warranty on aluminium profiles and hardware against manufacturing defects. Installation workmanship is covered by a 2-year warranty. Glass and motorised components carry their own manufacturer warranties.\",\"ar\":\"نقدم ضماناً يصل إلى 10 سنوات على مقاطع الألومنيوم والتجهيزات ضد عيوب التصنيع. أعمال التركيب مغطاة بضمان لمدة عامين. الزجاج والمكونات الآلية تحمل ضمانات الشركة المصنعة الخاصة بها.\"}', 'warranty', 1, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(3, '{\"en\":\"How do I clean my aluminium products?\",\"ar\":\"كيف أنظف منتجات الألومنيوم الخاصة بي؟\"}', '{\"en\":\"Use mild soap and warm water with a soft cloth. Avoid harsh chemicals, bleach, or abrasive cleaners. Rinse thoroughly and dry with a clean cloth. For glass surfaces, use standard glass cleaner.\",\"ar\":\"استخدم صابون معتدل وماء دافئ مع قطعة قماش ناعمة. تجنب المواد الكيميائية القاسية والمبيضات والمنظفات الكاشفة. اشطف جيداً وجفف بقطعة قماش نظيفة. للأسطح الزجاجية، استخدم منظف زجاج عادي.\"}', 'maintenance', 2, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(4, '{\"en\":\"Can I customise the colour of my aluminium products?\",\"ar\":\"هل يمكنني تخصيص لون منتجات الألومنيوم؟\"}', '{\"en\":\"Yes! We offer a wide range of colours including standard RAL colours, anodised finishes, and wood-effect textures. Our powder coating facility can match virtually any colour you need.\",\"ar\":\"نعم! نقدم مجموعة واسعة من الألوان بما في ذلك ألوان RAL القياسية والتشطيبات المؤكسدة وتأثيرات الخشب. يمكن لمنشأة الطلاء بالبودرة الخاصة بنا مطابقة أي لون تحتاجه تقريباً.\"}', 'products', 3, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(5, '{\"en\":\"Do I need to prepare anything before installation?\",\"ar\":\"هل أحتاج لتجهيز أي شيء قبل التركيب؟\"}', '{\"en\":\"We recommend clearing the work area of furniture and decorations. Ensure there is clear access to the installation site. Our team will advise on any specific preparations during the site survey.\",\"ar\":\"نوصي بتفريغ منطقة العمل من الأثاث والديكورات. تأكد من وجود وصول واضح لموقع التركيب. سينصح فريقنا بأي تجهيزات محددة أثناء المسح الموقعي.\"}', 'installation', 4, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(6, '{\"en\":\"Is installation covered under warranty?\",\"ar\":\"هل التركيب مغطى بالضمان؟\"}', '{\"en\":\"Yes, all installations performed by AZ Aluminium certified teams come with a 2-year workmanship warranty. This covers fitting defects and ensures your products perform as intended.\",\"ar\":\"نعم، جميع التركيبات التي تقوم بها فرق AZ Aluminium المعتمدة تأتي مع ضمان صنعة لمدة عامين. يغطي هذا عيوب التركيب ويضمن أداء منتجاتك كما هو مقصود.\"}', 'warranty', 5, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(7, '{\"en\":\"What is a bioclimatic pergola?\",\"ar\":\"ما هي البرجولة المناخية الحيوية؟\"}', '{\"en\":\"A bioclimatic pergola features adjustable aluminium louvres that can be angled to control sunlight, ventilation, and temperature. It can include integrated LED lighting, rain sensors, and motorised operation for year-round comfort.\",\"ar\":\"تتميز البرجولة المناخية الحيوية بشرائح ألومنيوم قابلة للتعديل يمكن زاويتها للتحكم في ضوء الشمس والتهوية ودرجة الحرارة. يمكن أن تشمل إضاءة LED مدمجة وأجهزة استشعار المطر وتشغيل آلي للراحة على مدار العام.\"}', 'products', 6, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(8, '{\"en\":\"How often should I lubricate moving parts?\",\"ar\":\"كم مرة يجب تزييت الأجزاء المتحركة؟\"}', '{\"en\":\"We recommend lubricating hinges, tracks, and locking mechanisms twice a year with a silicone-based lubricant. Avoid oil-based products that attract dust. Schedule professional servicing every 2 years for motorised systems.\",\"ar\":\"نوصي بتزييت المفصلات والمسارات وآليات القفل مرتين في السنة باستخدام مادة تشحيم قائمة على السيليكون. تجنب المنتجات الزيتية التي تجذب الغبار. حدد موعد خدمة احترافية كل سنتين للأنظمة الآلية.\"}', 'maintenance', 7, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48');

-- --------------------------------------------------------

--
-- Table structure for table `form_definitions`
--

CREATE TABLE `form_definitions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `file` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `form_definitions`
--

INSERT INTO `form_definitions` (`id`, `slug`, `name`, `file`, `description`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'bestelformulier', 'Overkapping Bestelformulier', 'Bestelformulier.html', 'Canopy order form with customer details, dimensions, roof, profile color, LED, sides configuration.', 1, 1, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(2, 'plisseegordijn', 'Plisségordijn Bestelformulier', 'Plisségordijn.html', 'Pleated curtain order form with dimensions, opening direction, profile, curtain color, and blackout options.', 1, 2, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(3, 'plissehor', 'Plissé hor Bestelformulier', 'Plisséhor.html', 'Pleated insect screen order form with dimensions, quality, type, opening direction, profile, and threshold options.', 1, 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(4, 'pvc', 'PVC Fiyat Teklifi Talebi', 'PVC.html', 'PVC price quote request form with position, dimensions, series, color, glass layer, and glass type.', 1, 4, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(5, 'zip-perde', 'Zip-perde Fiyat Teklifi Talebi', 'Zip-perde.html', 'Zip screen price quote request form with curtain type, dimensions, aluminum color, fabric, and motor options.', 1, 5, '2026-07-31 06:55:13', '2026-07-31 06:55:13');

-- --------------------------------------------------------

--
-- Table structure for table `form_fields`
--

CREATE TABLE `form_fields` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_definition_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `key` varchar(255) NOT NULL,
  `field_type` varchar(255) NOT NULL,
  `label` varchar(255) DEFAULT NULL,
  `labels` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`labels`)),
  `placeholder` varchar(255) DEFAULT NULL,
  `helper` varchar(255) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options`)),
  `depends_on` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`depends_on`)),
  `required` tinyint(1) NOT NULL DEFAULT 0,
  `is_multiple` tinyint(1) NOT NULL DEFAULT 0,
  `default_value` varchar(255) DEFAULT NULL,
  `attributes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attributes`)),
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `form_fields`
--

INSERT INTO `form_fields` (`id`, `form_definition_id`, `parent_id`, `key`, `field_type`, `label`, `labels`, `placeholder`, `helper`, `unit`, `options`, `depends_on`, `required`, `is_multiple`, `default_value`, `attributes`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'klantgegevens', 'section', 'frontend.pdf_forms.bestelformulier.section_klantgegevens', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(2, 1, 1, 'datum', 'date', 'frontend.pdf_forms.bestelformulier.field_datum', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(3, 1, 1, 'naam', 'text', 'frontend.pdf_forms.bestelformulier.field_naam', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 2, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(4, 1, 1, 'telefoon', 'text', 'frontend.pdf_forms.bestelformulier.field_telefoon', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 3, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(5, 1, 1, 'email', 'text', 'frontend.pdf_forms.bestelformulier.field_email', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 4, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(6, 1, 1, 'adres', 'text', 'frontend.pdf_forms.bestelformulier.field_adres', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 5, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(7, 1, NULL, 'breedte', 'number', 'frontend.pdf_forms.bestelformulier.field_1_breedte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 2, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(8, 1, NULL, 'diepte', 'number', 'frontend.pdf_forms.bestelformulier.field_2_diepte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 3, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(9, 1, 8, 'inclusief_paal', 'radio', 'frontend.pdf_forms.bestelformulier.opt_inclusief_paal', NULL, NULL, NULL, NULL, '[{\"value\":\"Ja\",\"label\":\"Ja\"},{\"value\":\"Nee\",\"label\":\"Nee\"}]', '{\"key\":\"diepte\",\"value\":\"*\"}', 0, 0, NULL, NULL, 1, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(10, 1, 8, 'standaard', 'radio', 'frontend.pdf_forms.bestelformulier.opt_standaard', NULL, NULL, NULL, NULL, '[{\"value\":\"Ja\",\"label\":\"Ja\"},{\"value\":\"Nee\",\"label\":\"Nee\"}]', '{\"key\":\"diepte\",\"value\":\"*\"}', 0, 0, NULL, NULL, 2, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(11, 1, NULL, 'hoogte', 'section', 'frontend.pdf_forms.bestelformulier.field_3_hoogte', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 4, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(12, 1, 11, 'muurplaat', 'number', 'frontend.pdf_forms.bestelformulier.subfield_muurplaat', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 1, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(13, 1, 11, 'doorloophoogte', 'number', 'frontend.pdf_forms.bestelformulier.subfield_doorloophoogte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 2, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(14, 1, NULL, 'dak', 'radio', 'frontend.pdf_forms.bestelformulier.field_4_dak', NULL, NULL, NULL, NULL, '[{\"value\":\"Polycarbonaat\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_polycarbonaat\"},{\"value\":\"Glas\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_glas\"}]', NULL, 0, 0, NULL, NULL, 5, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(15, 1, 14, 'dak_poly', 'radio', NULL, '{\"en\":\"Polycarbonate colour\",\"nl\":\"Polycarbonaat kleur\",\"de\":\"Polycarbonat-Farbe\",\"fr\":\"Couleur du polycarbonate\",\"es\":\"Color del policarbonato\",\"ar\":\"\\u0644\\u0648\\u0646 \\u0627\\u0644\\u0628\\u0648\\u0644\\u064a \\u0643\\u0631\\u0628\\u0648\\u0646\\u0627\\u062a\"}', NULL, NULL, NULL, '[{\"value\":\"Helder\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_helder\"},{\"value\":\"Opaal\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_opaal\"},{\"value\":\"Antraciet\",\"label\":\"Antraciet\",\"labels\":{\"en\":\"Anthracite\",\"nl\":\"Antraciet\",\"de\":\"Anthrazit\",\"fr\":\"Anthracite\",\"es\":\"Antracita\",\"ar\":\"\\u0623\\u0646\\u062b\\u0631\\u0627\\u0633\\u064a\\u062a\"}},{\"value\":\"Anders\",\"label\":\"Anders\",\"labels\":{\"en\":\"Other\",\"nl\":\"Anders\",\"de\":\"Anders\",\"fr\":\"Autre\",\"es\":\"Otro\",\"ar\":\"\\u0622\\u062e\\u0631\"}}]', '{\"key\":\"dak\",\"value\":\"Polycarbonaat\"}', 0, 0, NULL, NULL, 1, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(16, 1, 14, 'dak_glas', 'radio', NULL, '{\"en\":\"Glass colour\",\"nl\":\"Glas kleur\",\"de\":\"Glasfarbe\",\"fr\":\"Couleur du verre\",\"es\":\"Color del vidrio\",\"ar\":\"\\u0644\\u0648\\u0646 \\u0627\\u0644\\u0632\\u062c\\u0627\\u062c\"}', NULL, NULL, NULL, '[{\"value\":\"Helder\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_helder\"},{\"value\":\"Opaal\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_opaal\"},{\"value\":\"Rookzwart\",\"label\":\"Rookzwart\",\"labels\":{\"en\":\"Black smoked\",\"nl\":\"Rookzwart\",\"de\":\"Schwarzrauch\",\"fr\":\"Fum\\u00e9 noir\",\"es\":\"Ahumado negro\",\"ar\":\"\\u0623\\u0633\\u0648\\u062f \\u0645\\u062f\\u062e\\u0646\"}},{\"value\":\"Anders\",\"label\":\"Anders\",\"labels\":{\"en\":\"Other\",\"nl\":\"Anders\",\"de\":\"Anders\",\"fr\":\"Autre\",\"es\":\"Otro\",\"ar\":\"\\u0622\\u062e\\u0631\"}}]', '{\"key\":\"dak\",\"value\":\"Glas\"}', 0, 0, NULL, NULL, 2, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(17, 1, NULL, 'voorkant', 'radio', NULL, '{\"en\":\"Front appearance\",\"nl\":\"Voorkant\",\"de\":\"Vorderseite\",\"fr\":\"Face avant\",\"es\":\"Parte delantera\",\"ar\":\"\\u0627\\u0644\\u0648\\u0627\\u062c\\u0647\\u0629 \\u0627\\u0644\\u0623\\u0645\\u0627\\u0645\\u064a\\u0629\"}', NULL, NULL, NULL, '[{\"value\":\"Modern Strak\",\"label\":\"Modern Strak\",\"labels\":{\"en\":\"Modern sleek\",\"nl\":\"Modern Strak\",\"de\":\"Modern schlicht\",\"fr\":\"Moderne \\u00e9pur\\u00e9e\",\"es\":\"Moderno elegante\",\"ar\":\"\\u0639\\u0635\\u0631\\u064a \\u0623\\u0646\\u064a\\u0642\"}},{\"value\":\"Klassiek\",\"label\":\"Klassiek\",\"labels\":{\"en\":\"Classic\",\"nl\":\"Klassiek\",\"de\":\"Klassisch\",\"fr\":\"Classique\",\"es\":\"Cl\\u00e1sico\",\"ar\":\"\\u0643\\u0644\\u0627\\u0633\\u064a\\u0643\\u064a\"}},{\"value\":\"Glazen schuifwanden\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_glazen_schuifwanden\"},{\"value\":\"Schuifpui\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_schuifpui\"}]', NULL, 0, 0, NULL, NULL, 6, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(18, 1, 17, 'voorkant_glas', 'radio', NULL, '{\"en\":\"Glass\",\"nl\":\"Glas\",\"de\":\"Glas\",\"fr\":\"Verre\",\"es\":\"Vidrio\",\"ar\":\"\\u0627\\u0644\\u0632\\u062c\\u0627\\u062c\"}', NULL, NULL, NULL, '[{\"value\":\"Helder\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_helder\"},{\"value\":\"Getint\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_getint\"}]', '{\"key\":\"voorkant\",\"value\":\"Glazen schuifwanden\"}', 0, 0, NULL, NULL, 1, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(19, 1, NULL, 'profiel_kleur', 'checkbox', 'frontend.pdf_forms.bestelformulier.field_6_profiel_kleur', NULL, NULL, NULL, NULL, '[{\"value\":\"Antraciet\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_antraciet\",\"sub\":\"RAL 7016\",\"swatch\":\"anthracite\"},{\"value\":\"Creme\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_creme\",\"sub\":\"RAL 9001\",\"swatch\":\"creme\"},{\"value\":\"Zwart\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_zwart\",\"sub\":\"RAL 9005\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 7, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(20, 1, NULL, 'leds', 'checkbox', 'frontend.pdf_forms.bestelformulier.field_7_leds_kleur', NULL, NULL, NULL, NULL, '[{\"value\":\"Koud\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_koud\",\"swatch\":\"blue\"},{\"value\":\"Warm\",\"label\":\"frontend.pdf_forms.bestelformulier.opt_warm\",\"swatch\":\"orange\"}]', NULL, 0, 1, NULL, NULL, 8, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(21, 1, NULL, 'extras', 'textarea', 'frontend.pdf_forms.bestelformulier.section_extras', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, '{\"rows\":4}', 9, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(22, 1, NULL, 'werkfotos', 'photo', NULL, '{\"en\":\"Worksite photos\",\"nl\":\"Werkfoto\'s\",\"de\":\"Arbeitsfotos\",\"fr\":\"Photos de chantier\",\"es\":\"Fotos de la obra\",\"ar\":\"\\u0635\\u0648\\u0631 \\u0645\\u0648\\u0642\\u0639 \\u0627\\u0644\\u0639\\u0645\\u0644\"}', NULL, 'frontend.pdf_forms.common.photos_helper', NULL, NULL, NULL, 0, 0, NULL, NULL, 10, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(23, 2, NULL, 'kolom_1', 'section', 'Kolom 1', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(24, 2, 23, 'kolom_1_afmetingen', 'section', 'frontend.pdf_forms.plisseegordijn.section_afmetingen', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:12', '2026-07-31 06:55:12'),
(25, 2, 24, 'kolom_1_breedte', 'text', 'frontend.pdf_forms.plisseegordijn.field_breedte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(26, 2, 24, 'kolom_1_lengte', 'text', 'frontend.pdf_forms.plisseegordijn.field_lengte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(27, 2, 23, 'kolom_1_opening', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_openingsrichting', NULL, NULL, NULL, NULL, '[{\"value\":\"Horizontaal\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_horizontaal\",\"arrow\":\"\\u2192\"},{\"value\":\"Verticaal\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_verticaal\",\"arrow\":\"\\u2193\"}]', NULL, 0, 1, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(28, 2, 23, 'kolom_1_profiel_kleur', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_kleur_profiel', NULL, NULL, NULL, NULL, '[{\"value\":\"Antraciet\",\"label\":\"Antraciet\",\"sub\":\"RAL 7016\",\"swatch\":\"anthracite\"},{\"value\":\"Creme\",\"label\":\"Creme\",\"sub\":\"RAL 9001\",\"swatch\":\"creme\"},{\"value\":\"Zwart\",\"label\":\"Zwart\",\"sub\":\"RAL 9005\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(29, 2, 23, 'kolom_1_profiel_breedte', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_profiel_breedte', NULL, NULL, NULL, NULL, '[{\"value\":\"Normaal\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_normaal\"},{\"value\":\"Smal\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_smal\"}]', NULL, 0, 1, NULL, NULL, 4, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(30, 2, 23, 'kolom_1_gordijn_kleur', 'textarea', 'frontend.pdf_forms.plisseegordijn.section_kleur_gordijn', NULL, 'frontend.pdf_forms.plisseegordijn.placeholder_schrijf', NULL, NULL, NULL, NULL, 0, 0, NULL, '{\"rows\":2}', 5, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(31, 2, 23, 'kolom_1_verduistering', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_verduistering', NULL, NULL, NULL, NULL, '[{\"value\":\"Hoge drempel\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_hoge_drempel\",\"swatch\":\"gray\"},{\"value\":\"Lage drempel\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_lage_drempel\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 6, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(32, 2, NULL, 'kolom_2', 'section', 'Kolom 2', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(33, 2, 32, 'kolom_2_afmetingen', 'section', 'frontend.pdf_forms.plisseegordijn.section_afmetingen', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(34, 2, 33, 'kolom_2_breedte', 'text', 'frontend.pdf_forms.plisseegordijn.field_breedte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(35, 2, 33, 'kolom_2_lengte', 'text', 'frontend.pdf_forms.plisseegordijn.field_lengte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(36, 2, 32, 'kolom_2_opening', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_openingsrichting', NULL, NULL, NULL, NULL, '[{\"value\":\"Horizontaal\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_horizontaal\",\"arrow\":\"\\u2192\"},{\"value\":\"Verticaal\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_verticaal\",\"arrow\":\"\\u2193\"}]', NULL, 0, 1, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(37, 2, 32, 'kolom_2_profiel_kleur', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_kleur_profiel', NULL, NULL, NULL, NULL, '[{\"value\":\"Antraciet\",\"label\":\"Antraciet\",\"sub\":\"RAL 7016\",\"swatch\":\"anthracite\"},{\"value\":\"Creme\",\"label\":\"Creme\",\"sub\":\"RAL 9001\",\"swatch\":\"creme\"},{\"value\":\"Zwart\",\"label\":\"Zwart\",\"sub\":\"RAL 9005\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(38, 2, 32, 'kolom_2_profiel_breedte', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_profiel_breedte', NULL, NULL, NULL, NULL, '[{\"value\":\"Normaal\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_normaal\"},{\"value\":\"Smal\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_smal\"}]', NULL, 0, 1, NULL, NULL, 4, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(39, 2, 32, 'kolom_2_gordijn_kleur', 'textarea', 'frontend.pdf_forms.plisseegordijn.section_kleur_gordijn', NULL, 'frontend.pdf_forms.plisseegordijn.placeholder_schrijf', NULL, NULL, NULL, NULL, 0, 0, NULL, '{\"rows\":2}', 5, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(40, 2, 32, 'kolom_2_verduistering', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_verduistering', NULL, NULL, NULL, NULL, '[{\"value\":\"Hoge drempel\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_hoge_drempel\",\"swatch\":\"gray\"},{\"value\":\"Lage drempel\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_lage_drempel\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 6, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(41, 2, NULL, 'kolom_3', 'section', 'Kolom 3', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(42, 2, 41, 'kolom_3_afmetingen', 'section', 'frontend.pdf_forms.plisseegordijn.section_afmetingen', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(43, 2, 42, 'kolom_3_breedte', 'text', 'frontend.pdf_forms.plisseegordijn.field_breedte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(44, 2, 42, 'kolom_3_lengte', 'text', 'frontend.pdf_forms.plisseegordijn.field_lengte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(45, 2, 41, 'kolom_3_opening', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_openingsrichting', NULL, NULL, NULL, NULL, '[{\"value\":\"Horizontaal\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_horizontaal\",\"arrow\":\"\\u2192\"},{\"value\":\"Verticaal\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_verticaal\",\"arrow\":\"\\u2193\"}]', NULL, 0, 1, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(46, 2, 41, 'kolom_3_profiel_kleur', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_kleur_profiel', NULL, NULL, NULL, NULL, '[{\"value\":\"Antraciet\",\"label\":\"Antraciet\",\"sub\":\"RAL 7016\",\"swatch\":\"anthracite\"},{\"value\":\"Creme\",\"label\":\"Creme\",\"sub\":\"RAL 9001\",\"swatch\":\"creme\"},{\"value\":\"Zwart\",\"label\":\"Zwart\",\"sub\":\"RAL 9005\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(47, 2, 41, 'kolom_3_profiel_breedte', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_profiel_breedte', NULL, NULL, NULL, NULL, '[{\"value\":\"Normaal\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_normaal\"},{\"value\":\"Smal\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_smal\"}]', NULL, 0, 1, NULL, NULL, 4, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(48, 2, 41, 'kolom_3_gordijn_kleur', 'textarea', 'frontend.pdf_forms.plisseegordijn.section_kleur_gordijn', NULL, 'frontend.pdf_forms.plisseegordijn.placeholder_schrijf', NULL, NULL, NULL, NULL, 0, 0, NULL, '{\"rows\":2}', 5, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(49, 2, 41, 'kolom_3_verduistering', 'checkbox', 'frontend.pdf_forms.plisseegordijn.section_verduistering', NULL, NULL, NULL, NULL, '[{\"value\":\"Hoge drempel\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_hoge_drempel\",\"swatch\":\"gray\"},{\"value\":\"Lage drempel\",\"label\":\"frontend.pdf_forms.plisseegordijn.opt_lage_drempel\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 6, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(50, 2, NULL, 'extras', 'textarea', 'frontend.pdf_forms.plisseegordijn.section_extras', NULL, 'frontend.pdf_forms.plisseegordijn.placeholder_extras', NULL, NULL, NULL, NULL, 0, 0, NULL, '{\"rows\":4}', 4, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(51, 3, NULL, 'kolom_1', 'section', 'Kolom 1', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(52, 3, 51, 'kolom_1_afmetingen', 'section', 'frontend.pdf_forms.plissehor.section_afmetingen', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(53, 3, 52, 'kolom_1_breedte', 'text', 'frontend.pdf_forms.plissehor.field_breedte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(54, 3, 52, 'kolom_1_lengte', 'text', 'frontend.pdf_forms.plissehor.field_lengte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(55, 3, 51, 'kolom_1_kwaliteit', 'checkbox', 'frontend.pdf_forms.plissehor.section_kwaliteit', NULL, NULL, NULL, NULL, '[{\"value\":\"Standaard\",\"label\":\"frontend.pdf_forms.plissehor.opt_standaard\"},{\"value\":\"Kedi\",\"label\":\"frontend.pdf_forms.plissehor.opt_kedi\"}]', NULL, 0, 1, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(56, 3, 51, 'kolom_1_type', 'checkbox', 'frontend.pdf_forms.plissehor.section_type', NULL, NULL, NULL, NULL, '[{\"value\":\"Enkel\",\"label\":\"frontend.pdf_forms.plissehor.opt_enkel\"},{\"value\":\"Dubbel\",\"label\":\"frontend.pdf_forms.plissehor.opt_dubbel\"}]', NULL, 0, 1, NULL, NULL, 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(57, 3, 51, 'kolom_1_opening', 'checkbox', 'frontend.pdf_forms.plissehor.section_openingsrichting', NULL, NULL, NULL, NULL, '[{\"value\":\"Horizontaal\",\"label\":\"frontend.pdf_forms.plissehor.opt_horizontaal\",\"arrow\":\"\\u2192\"},{\"value\":\"Verticaal\",\"label\":\"frontend.pdf_forms.plissehor.opt_verticaal\",\"arrow\":\"\\u2193\"}]', NULL, 0, 1, NULL, NULL, 4, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(58, 3, 51, 'kolom_1_profiel_kleur', 'checkbox', 'frontend.pdf_forms.plissehor.section_kleur_profiel', NULL, NULL, NULL, NULL, '[{\"value\":\"Antraciet\",\"label\":\"Antraciet\",\"sub\":\"RAL 7016\",\"swatch\":\"anthracite\"},{\"value\":\"Creme\",\"label\":\"Creme\",\"sub\":\"RAL 9001\",\"swatch\":\"creme\"},{\"value\":\"Zwart\",\"label\":\"Zwart\",\"sub\":\"RAL 9005\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 5, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(59, 3, 51, 'kolom_1_drempeltype', 'checkbox', 'frontend.pdf_forms.plissehor.section_drempeltype', NULL, NULL, NULL, NULL, '[{\"value\":\"Met drempel\",\"label\":\"frontend.pdf_forms.plissehor.opt_met_drempel\"},{\"value\":\"Zonder drempel\",\"label\":\"frontend.pdf_forms.plissehor.opt_zonder_drempel\"}]', NULL, 0, 1, NULL, NULL, 6, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(60, 3, 51, 'kolom_1_drempel_kleur', 'checkbox', 'frontend.pdf_forms.plissehor.section_kleur_drempel', NULL, NULL, NULL, NULL, '[{\"value\":\"Creme\",\"label\":\"Creme\",\"sub\":\"RAL 9001\",\"swatch\":\"creme\"},{\"value\":\"Zwart\",\"label\":\"Zwart\",\"sub\":\"RAL 9005\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 7, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(61, 3, 51, 'kolom_1_profiel_breedte', 'checkbox', 'frontend.pdf_forms.plissehor.section_profiel_breedte', NULL, NULL, NULL, NULL, '[{\"value\":\"Normaal\",\"label\":\"frontend.pdf_forms.plissehor.opt_normaal\"},{\"value\":\"Smal\",\"label\":\"frontend.pdf_forms.plissehor.opt_smal\"}]', NULL, 0, 1, NULL, NULL, 8, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(62, 3, NULL, 'kolom_2', 'section', 'Kolom 2', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(63, 3, 62, 'kolom_2_afmetingen', 'section', 'frontend.pdf_forms.plissehor.section_afmetingen', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(64, 3, 63, 'kolom_2_breedte', 'text', 'frontend.pdf_forms.plissehor.field_breedte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(65, 3, 63, 'kolom_2_lengte', 'text', 'frontend.pdf_forms.plissehor.field_lengte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(66, 3, 62, 'kolom_2_kwaliteit', 'checkbox', 'frontend.pdf_forms.plissehor.section_kwaliteit', NULL, NULL, NULL, NULL, '[{\"value\":\"Standaard\",\"label\":\"frontend.pdf_forms.plissehor.opt_standaard\"},{\"value\":\"Kedi\",\"label\":\"frontend.pdf_forms.plissehor.opt_kedi\"}]', NULL, 0, 1, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(67, 3, 62, 'kolom_2_type', 'checkbox', 'frontend.pdf_forms.plissehor.section_type', NULL, NULL, NULL, NULL, '[{\"value\":\"Enkel\",\"label\":\"frontend.pdf_forms.plissehor.opt_enkel\"},{\"value\":\"Dubbel\",\"label\":\"frontend.pdf_forms.plissehor.opt_dubbel\"}]', NULL, 0, 1, NULL, NULL, 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(68, 3, 62, 'kolom_2_opening', 'checkbox', 'frontend.pdf_forms.plissehor.section_openingsrichting', NULL, NULL, NULL, NULL, '[{\"value\":\"Horizontaal\",\"label\":\"frontend.pdf_forms.plissehor.opt_horizontaal\",\"arrow\":\"\\u2192\"},{\"value\":\"Verticaal\",\"label\":\"frontend.pdf_forms.plissehor.opt_verticaal\",\"arrow\":\"\\u2193\"}]', NULL, 0, 1, NULL, NULL, 4, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(69, 3, 62, 'kolom_2_profiel_kleur', 'checkbox', 'frontend.pdf_forms.plissehor.section_kleur_profiel', NULL, NULL, NULL, NULL, '[{\"value\":\"Antraciet\",\"label\":\"Antraciet\",\"sub\":\"RAL 7016\",\"swatch\":\"anthracite\"},{\"value\":\"Creme\",\"label\":\"Creme\",\"sub\":\"RAL 9001\",\"swatch\":\"creme\"},{\"value\":\"Zwart\",\"label\":\"Zwart\",\"sub\":\"RAL 9005\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 5, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(70, 3, 62, 'kolom_2_drempeltype', 'checkbox', 'frontend.pdf_forms.plissehor.section_drempeltype', NULL, NULL, NULL, NULL, '[{\"value\":\"Met drempel\",\"label\":\"frontend.pdf_forms.plissehor.opt_met_drempel\"},{\"value\":\"Zonder drempel\",\"label\":\"frontend.pdf_forms.plissehor.opt_zonder_drempel\"}]', NULL, 0, 1, NULL, NULL, 6, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(71, 3, 62, 'kolom_2_drempel_kleur', 'checkbox', 'frontend.pdf_forms.plissehor.section_kleur_drempel', NULL, NULL, NULL, NULL, '[{\"value\":\"Creme\",\"label\":\"Creme\",\"sub\":\"RAL 9001\",\"swatch\":\"creme\"},{\"value\":\"Zwart\",\"label\":\"Zwart\",\"sub\":\"RAL 9005\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 7, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(72, 3, 62, 'kolom_2_profiel_breedte', 'checkbox', 'frontend.pdf_forms.plissehor.section_profiel_breedte', NULL, NULL, NULL, NULL, '[{\"value\":\"Normaal\",\"label\":\"frontend.pdf_forms.plissehor.opt_normaal\"},{\"value\":\"Smal\",\"label\":\"frontend.pdf_forms.plissehor.opt_smal\"}]', NULL, 0, 1, NULL, NULL, 8, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(73, 3, NULL, 'kolom_3', 'section', 'Kolom 3', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(74, 3, 73, 'kolom_3_afmetingen', 'section', 'frontend.pdf_forms.plissehor.section_afmetingen', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(75, 3, 74, 'kolom_3_breedte', 'text', 'frontend.pdf_forms.plissehor.field_breedte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(76, 3, 74, 'kolom_3_lengte', 'text', 'frontend.pdf_forms.plissehor.field_lengte', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(77, 3, 73, 'kolom_3_kwaliteit', 'checkbox', 'frontend.pdf_forms.plissehor.section_kwaliteit', NULL, NULL, NULL, NULL, '[{\"value\":\"Standaard\",\"label\":\"frontend.pdf_forms.plissehor.opt_standaard\"},{\"value\":\"Kedi\",\"label\":\"frontend.pdf_forms.plissehor.opt_kedi\"}]', NULL, 0, 1, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(78, 3, 73, 'kolom_3_type', 'checkbox', 'frontend.pdf_forms.plissehor.section_type', NULL, NULL, NULL, NULL, '[{\"value\":\"Enkel\",\"label\":\"frontend.pdf_forms.plissehor.opt_enkel\"},{\"value\":\"Dubbel\",\"label\":\"frontend.pdf_forms.plissehor.opt_dubbel\"}]', NULL, 0, 1, NULL, NULL, 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(79, 3, 73, 'kolom_3_opening', 'checkbox', 'frontend.pdf_forms.plissehor.section_openingsrichting', NULL, NULL, NULL, NULL, '[{\"value\":\"Horizontaal\",\"label\":\"frontend.pdf_forms.plissehor.opt_horizontaal\",\"arrow\":\"\\u2192\"},{\"value\":\"Verticaal\",\"label\":\"frontend.pdf_forms.plissehor.opt_verticaal\",\"arrow\":\"\\u2193\"}]', NULL, 0, 1, NULL, NULL, 4, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(80, 3, 73, 'kolom_3_profiel_kleur', 'checkbox', 'frontend.pdf_forms.plissehor.section_kleur_profiel', NULL, NULL, NULL, NULL, '[{\"value\":\"Antraciet\",\"label\":\"Antraciet\",\"sub\":\"RAL 7016\",\"swatch\":\"anthracite\"},{\"value\":\"Creme\",\"label\":\"Creme\",\"sub\":\"RAL 9001\",\"swatch\":\"creme\"},{\"value\":\"Zwart\",\"label\":\"Zwart\",\"sub\":\"RAL 9005\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 5, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(81, 3, 73, 'kolom_3_drempeltype', 'checkbox', 'frontend.pdf_forms.plissehor.section_drempeltype', NULL, NULL, NULL, NULL, '[{\"value\":\"Met drempel\",\"label\":\"frontend.pdf_forms.plissehor.opt_met_drempel\"},{\"value\":\"Zonder drempel\",\"label\":\"frontend.pdf_forms.plissehor.opt_zonder_drempel\"}]', NULL, 0, 1, NULL, NULL, 6, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(82, 3, 73, 'kolom_3_drempel_kleur', 'checkbox', 'frontend.pdf_forms.plissehor.section_kleur_drempel', NULL, NULL, NULL, NULL, '[{\"value\":\"Creme\",\"label\":\"Creme\",\"sub\":\"RAL 9001\",\"swatch\":\"creme\"},{\"value\":\"Zwart\",\"label\":\"Zwart\",\"sub\":\"RAL 9005\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 7, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(83, 3, 73, 'kolom_3_profiel_breedte', 'checkbox', 'frontend.pdf_forms.plissehor.section_profiel_breedte', NULL, NULL, NULL, NULL, '[{\"value\":\"Normaal\",\"label\":\"frontend.pdf_forms.plissehor.opt_normaal\"},{\"value\":\"Smal\",\"label\":\"frontend.pdf_forms.plissehor.opt_smal\"}]', NULL, 0, 1, NULL, NULL, 8, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(84, 3, NULL, 'extras', 'textarea', 'frontend.pdf_forms.plissehor.section_extras', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, '{\"rows\":4}', 4, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(85, 4, NULL, 'kolom_1', 'section', 'Kolom 1', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(86, 4, 85, 'kolom_1_poz', 'text', 'frontend.pdf_forms.pvc.field_poz', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(87, 4, 85, 'kolom_1_genislik', 'number', 'frontend.pdf_forms.pvc.field_1_genislik', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(88, 4, 85, 'kolom_1_yukseklik', 'number', 'frontend.pdf_forms.pvc.field_2_yukseklik', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(89, 4, 85, 'kolom_1_adet', 'number', 'frontend.pdf_forms.pvc.field_3_adet', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 4, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(90, 4, 85, 'kolom_1_seri', 'checkbox', 'frontend.pdf_forms.pvc.section_4_seri', NULL, NULL, NULL, NULL, '[{\"value\":\"70lik seri\",\"label\":\"frontend.pdf_forms.pvc.opt_70lik_seri\"},{\"value\":\"Surme seri zenia\",\"label\":\"frontend.pdf_forms.pvc.opt_surme_seri_zenia\"},{\"value\":\"elegance\",\"label\":\"frontend.pdf_forms.pvc.opt_elegance\"},{\"value\":\"Klasik surme\",\"label\":\"frontend.pdf_forms.pvc.opt_klasik_surme\"}]', NULL, 0, 1, NULL, NULL, 5, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(91, 4, 85, 'kolom_1_bakis', 'checkbox', 'frontend.pdf_forms.pvc.section_5_bakis', NULL, NULL, NULL, NULL, '[{\"value\":\"icten\",\"label\":\"frontend.pdf_forms.pvc.opt_iceten\"}]', NULL, 0, 1, NULL, NULL, 6, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(92, 4, 85, 'kolom_1_acilma', 'checkbox', 'frontend.pdf_forms.pvc.section_6_acilma', NULL, NULL, NULL, NULL, '[{\"value\":\"ice acilim\",\"label\":\"frontend.pdf_forms.pvc.opt_ice_acilim\"},{\"value\":\"disa acilim\",\"label\":\"frontend.pdf_forms.pvc.opt_disa_acilim\"}]', NULL, 0, 1, NULL, NULL, 7, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(93, 4, 85, 'kolom_1_renk', 'section', 'frontend.pdf_forms.pvc.section_7_renk', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 8, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(94, 4, 93, 'kolom_1_renk_ic', 'checkbox', 'frontend.pdf_forms.pvc.subsection_renk_ic', NULL, NULL, NULL, NULL, '[{\"value\":\"Beyaz\",\"label\":\"frontend.pdf_forms.pvc.opt_beyaz\"},{\"value\":\"Antrasit RAL7016\",\"label\":\"frontend.pdf_forms.pvc.opt_antrasit_ral\"},{\"value\":\"Altinmese\",\"label\":\"frontend.pdf_forms.pvc.opt_altinmese\"}]', NULL, 0, 1, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(95, 4, 93, 'kolom_1_renk_dis', 'checkbox', 'frontend.pdf_forms.pvc.subsection_renk_dis', NULL, NULL, NULL, NULL, '[{\"value\":\"Beyaz\",\"label\":\"frontend.pdf_forms.pvc.opt_beyaz\"},{\"value\":\"Antrasit RAL7016\",\"label\":\"frontend.pdf_forms.pvc.opt_antrasit_ral\"},{\"value\":\"Altinmese\",\"label\":\"frontend.pdf_forms.pvc.opt_altinmese\"}]', NULL, 0, 1, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(96, 4, 85, 'kolom_1_cam_katmani', 'checkbox', 'frontend.pdf_forms.pvc.section_8_cam_katmani', NULL, NULL, NULL, NULL, '[{\"value\":\"Ikili\",\"label\":\"frontend.pdf_forms.pvc.opt_ikili\"},{\"value\":\"Uclu\",\"label\":\"frontend.pdf_forms.pvc.opt_uclu\"}]', NULL, 0, 1, NULL, NULL, 9, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(97, 4, 85, 'kolom_1_cam_turu', 'checkbox', 'frontend.pdf_forms.pvc.section_9_cam_turu', NULL, NULL, NULL, NULL, '[{\"value\":\"Klasik Argonlu isi cam\",\"label\":\"frontend.pdf_forms.pvc.opt_klasik_argonlu\"},{\"value\":\"Temperli Argonlu isi cam\",\"label\":\"frontend.pdf_forms.pvc.opt_temperli_argonlu\"}]', NULL, 0, 1, NULL, NULL, 10, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(98, 4, NULL, 'kolom_2', 'section', 'Kolom 2', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(99, 4, 98, 'kolom_2_poz', 'text', 'frontend.pdf_forms.pvc.field_poz', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(100, 4, 98, 'kolom_2_genislik', 'number', 'frontend.pdf_forms.pvc.field_1_genislik', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(101, 4, 98, 'kolom_2_yukseklik', 'number', 'frontend.pdf_forms.pvc.field_2_yukseklik', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(102, 4, 98, 'kolom_2_adet', 'number', 'frontend.pdf_forms.pvc.field_3_adet', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 4, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(103, 4, 98, 'kolom_2_seri', 'checkbox', 'frontend.pdf_forms.pvc.section_4_seri', NULL, NULL, NULL, NULL, '[{\"value\":\"70lik seri\",\"label\":\"frontend.pdf_forms.pvc.opt_70lik_seri\"},{\"value\":\"Surme seri zenia\",\"label\":\"frontend.pdf_forms.pvc.opt_surme_seri_zenia\"},{\"value\":\"elegance\",\"label\":\"frontend.pdf_forms.pvc.opt_elegance\"},{\"value\":\"Klasik surme\",\"label\":\"frontend.pdf_forms.pvc.opt_klasik_surme\"}]', NULL, 0, 1, NULL, NULL, 5, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(104, 4, 98, 'kolom_2_bakis', 'checkbox', 'frontend.pdf_forms.pvc.section_5_bakis', NULL, NULL, NULL, NULL, '[{\"value\":\"icten\",\"label\":\"frontend.pdf_forms.pvc.opt_iceten\"}]', NULL, 0, 1, NULL, NULL, 6, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(105, 4, 98, 'kolom_2_acilma', 'checkbox', 'frontend.pdf_forms.pvc.section_6_acilma', NULL, NULL, NULL, NULL, '[{\"value\":\"ice acilim\",\"label\":\"frontend.pdf_forms.pvc.opt_ice_acilim\"},{\"value\":\"disa acilim\",\"label\":\"frontend.pdf_forms.pvc.opt_disa_acilim\"}]', NULL, 0, 1, NULL, NULL, 7, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(106, 4, 98, 'kolom_2_renk', 'section', 'frontend.pdf_forms.pvc.section_7_renk', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 8, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(107, 4, 106, 'kolom_2_renk_ic', 'checkbox', 'frontend.pdf_forms.pvc.subsection_renk_ic', NULL, NULL, NULL, NULL, '[{\"value\":\"Beyaz\",\"label\":\"frontend.pdf_forms.pvc.opt_beyaz\"},{\"value\":\"Antrasit RAL7016\",\"label\":\"frontend.pdf_forms.pvc.opt_antrasit_ral\"},{\"value\":\"Altinmese\",\"label\":\"frontend.pdf_forms.pvc.opt_altinmese\"}]', NULL, 0, 1, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(108, 4, 106, 'kolom_2_renk_dis', 'checkbox', 'frontend.pdf_forms.pvc.subsection_renk_dis', NULL, NULL, NULL, NULL, '[{\"value\":\"Beyaz\",\"label\":\"frontend.pdf_forms.pvc.opt_beyaz\"},{\"value\":\"Antrasit RAL7016\",\"label\":\"frontend.pdf_forms.pvc.opt_antrasit_ral\"},{\"value\":\"Altinmese\",\"label\":\"frontend.pdf_forms.pvc.opt_altinmese\"}]', NULL, 0, 1, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(109, 4, 98, 'kolom_2_cam_katmani', 'checkbox', 'frontend.pdf_forms.pvc.section_8_cam_katmani', NULL, NULL, NULL, NULL, '[{\"value\":\"Ikili\",\"label\":\"frontend.pdf_forms.pvc.opt_ikili\"},{\"value\":\"Uclu\",\"label\":\"frontend.pdf_forms.pvc.opt_uclu\"}]', NULL, 0, 1, NULL, NULL, 9, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(110, 4, 98, 'kolom_2_cam_turu', 'checkbox', 'frontend.pdf_forms.pvc.section_9_cam_turu', NULL, NULL, NULL, NULL, '[{\"value\":\"Klasik Argonlu isi cam\",\"label\":\"frontend.pdf_forms.pvc.opt_klasik_argonlu\"},{\"value\":\"Temperli Argonlu isi cam\",\"label\":\"frontend.pdf_forms.pvc.opt_temperli_argonlu\"}]', NULL, 0, 1, NULL, NULL, 10, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(111, 4, NULL, 'notlar', 'textarea', NULL, NULL, 'frontend.pdf_forms.pvc.placeholder_notlar', NULL, NULL, NULL, NULL, 0, 0, NULL, '{\"rows\":4}', 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(112, 5, NULL, 'kolom_1', 'section', 'Kolom 1', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(113, 5, 112, 'kolom_1_perde_turu', 'checkbox', 'frontend.pdf_forms.zip_perde.section_1_perde_turu', NULL, NULL, NULL, NULL, '[{\"value\":\"Tavan perdes\",\"label\":\"frontend.pdf_forms.zip_perde.opt_tavan_perdes\"},{\"value\":\"Yan perde\",\"label\":\"frontend.pdf_forms.zip_perde.opt_yan_perde\"}]', NULL, 0, 1, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(114, 5, 112, 'kolom_1_genislik', 'number', 'frontend.pdf_forms.zip_perde.section_2_genislik', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(115, 5, 112, 'kolom_1_yukseklik', 'number', 'frontend.pdf_forms.zip_perde.section_3_yukseklik', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(116, 5, 112, 'kolom_1_adet', 'number', 'frontend.pdf_forms.zip_perde.section_4_adet', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 4, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(117, 5, 112, 'kolom_1_aluminyum', 'checkbox', 'frontend.pdf_forms.zip_perde.section_5_aluminyum', NULL, NULL, NULL, NULL, '[{\"value\":\"Antrasit\",\"label\":\"frontend.pdf_forms.zip_perde.opt_antrasit\",\"swatch\":\"anthracite\"},{\"value\":\"Krem\",\"label\":\"frontend.pdf_forms.zip_perde.opt_krem\",\"swatch\":\"creme\"},{\"value\":\"Siyah\",\"label\":\"frontend.pdf_forms.zip_perde.opt_siyah\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 5, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(118, 5, 117, 'kolom_1_aluminyum_other', 'text', NULL, '{\"en\":\"Other colour\",\"nl\":\"Andere kleur\",\"de\":\"Andere Farbe\",\"fr\":\"Autre couleur\",\"es\":\"Otro color\",\"ar\":\"\\u0644\\u0648\\u0646 \\u0622\\u062e\\u0631\"}', NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(119, 5, 112, 'kolom_1_kumas_turu', 'checkbox', 'frontend.pdf_forms.zip_perde.section_6_kumas_turu', NULL, NULL, NULL, NULL, '[{\"value\":\"Copaco\",\"label\":\"frontend.pdf_forms.zip_perde.opt_copaco\"},{\"value\":\"Serge Ferrari\",\"label\":\"frontend.pdf_forms.zip_perde.opt_serge_ferrari\"}]', NULL, 0, 1, NULL, NULL, 6, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(120, 5, 112, 'kolom_1_kumas_rengi', 'text', 'frontend.pdf_forms.zip_perde.section_7_kumas_rengi', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 7, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(121, 5, 112, 'kolom_1_motor_tipi', 'text', 'frontend.pdf_forms.zip_perde.section_8_motor_tipi', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 8, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(122, 5, 112, 'kolom_1_motor_yonu', 'checkbox', 'frontend.pdf_forms.zip_perde.section_9_motor_yonu', NULL, NULL, NULL, NULL, '[{\"value\":\"Sag\",\"label\":\"frontend.pdf_forms.zip_perde.opt_sag\"},{\"value\":\"Sol\",\"label\":\"frontend.pdf_forms.zip_perde.opt_sol\"}]', NULL, 0, 1, NULL, NULL, 9, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(123, 5, NULL, 'kolom_2', 'section', 'Kolom 2', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(124, 5, 123, 'kolom_2_perde_turu', 'checkbox', 'frontend.pdf_forms.zip_perde.section_1_perde_turu', NULL, NULL, NULL, NULL, '[{\"value\":\"Tavan perdes\",\"label\":\"frontend.pdf_forms.zip_perde.opt_tavan_perdes\"},{\"value\":\"Yan perde\",\"label\":\"frontend.pdf_forms.zip_perde.opt_yan_perde\"}]', NULL, 0, 1, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(125, 5, 123, 'kolom_2_genislik', 'number', 'frontend.pdf_forms.zip_perde.section_2_genislik', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 2, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(126, 5, 123, 'kolom_2_yukseklik', 'number', 'frontend.pdf_forms.zip_perde.section_3_yukseklik', NULL, NULL, NULL, 'cm', NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(127, 5, 123, 'kolom_2_adet', 'number', 'frontend.pdf_forms.zip_perde.section_4_adet', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, '{\"min\":0,\"step\":1}', 4, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(128, 5, 123, 'kolom_2_aluminyum', 'checkbox', 'frontend.pdf_forms.zip_perde.section_5_aluminyum', NULL, NULL, NULL, NULL, '[{\"value\":\"Antrasit\",\"label\":\"frontend.pdf_forms.zip_perde.opt_antrasit\",\"swatch\":\"anthracite\"},{\"value\":\"Krem\",\"label\":\"frontend.pdf_forms.zip_perde.opt_krem\",\"swatch\":\"creme\"},{\"value\":\"Siyah\",\"label\":\"frontend.pdf_forms.zip_perde.opt_siyah\",\"swatch\":\"black\"}]', NULL, 0, 1, NULL, NULL, 5, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(129, 5, 128, 'kolom_2_aluminyum_other', 'text', NULL, '{\"en\":\"Other colour\",\"nl\":\"Andere kleur\",\"de\":\"Andere Farbe\",\"fr\":\"Autre couleur\",\"es\":\"Otro color\",\"ar\":\"\\u0644\\u0648\\u0646 \\u0622\\u062e\\u0631\"}', NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 1, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(130, 5, 123, 'kolom_2_kumas_turu', 'checkbox', 'frontend.pdf_forms.zip_perde.section_6_kumas_turu', NULL, NULL, NULL, NULL, '[{\"value\":\"Copaco\",\"label\":\"frontend.pdf_forms.zip_perde.opt_copaco\"},{\"value\":\"Serge Ferrari\",\"label\":\"frontend.pdf_forms.zip_perde.opt_serge_ferrari\"}]', NULL, 0, 1, NULL, NULL, 6, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(131, 5, 123, 'kolom_2_kumas_rengi', 'text', 'frontend.pdf_forms.zip_perde.section_7_kumas_rengi', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 7, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(132, 5, 123, 'kolom_2_motor_tipi', 'text', 'frontend.pdf_forms.zip_perde.section_8_motor_tipi', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 8, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(133, 5, 123, 'kolom_2_motor_yonu', 'checkbox', 'frontend.pdf_forms.zip_perde.section_9_motor_yonu', NULL, NULL, NULL, NULL, '[{\"value\":\"Sag\",\"label\":\"frontend.pdf_forms.zip_perde.opt_sag\"},{\"value\":\"Sol\",\"label\":\"frontend.pdf_forms.zip_perde.opt_sol\"}]', NULL, 0, 1, NULL, NULL, 9, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(134, 5, NULL, 'notlar', 'textarea', NULL, NULL, 'frontend.pdf_forms.zip_perde.placeholder_notlar', NULL, NULL, NULL, NULL, 0, 0, NULL, '{\"rows\":4}', 3, '2026-07-31 06:55:13', '2026-07-31 06:55:13'),
(135, 1, NULL, 'site_logo', 'text', NULL, '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', NULL, NULL, NULL, NULL, '[]', 0, 0, NULL, '[]', 11, '2026-07-31 09:11:49', '2026-07-31 09:11:49');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_items`
--

CREATE TABLE `gallery_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`title`)),
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `category` varchar(255) DEFAULT NULL,
  `gallery_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery_images`)),
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `show_on_homepage` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery_items`
--

INSERT INTO `gallery_items` (`id`, `project_id`, `product_id`, `title`, `description`, `category`, `gallery_images`, `sort_order`, `is_featured`, `is_active`, `show_on_homepage`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, NULL, '{\"en\":\"Berg Architects - After\",\"ar\":\"Berg Architects - بعد\"}', '{\"en\":\"Completed installation at Berg Architects, Rotterdam.\",\"ar\":\"التركيب النهائي في Berg Architects، Rotterdam.\"}', 'residential', NULL, 0, 1, 1, 0, '2026-05-23 03:20:50', '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(2, 2, NULL, '{\"en\":\"The Hague Luxury Homes - After\",\"ar\":\"The Hague Luxury Homes - بعد\"}', '{\"en\":\"Completed installation at The Hague Luxury Homes, Den Haag.\",\"ar\":\"التركيب النهائي في The Hague Luxury Homes، Den Haag.\"}', 'residential', NULL, 0, 1, 1, 0, '2026-05-23 03:20:51', '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(3, 3, NULL, '{\"en\":\"Eindhoven Tech Park - After\",\"ar\":\"Eindhoven Tech Park - بعد\"}', '{\"en\":\"Completed installation at Eindhoven Tech Park, Eindhoven.\",\"ar\":\"التركيب النهائي في Eindhoven Tech Park، Eindhoven.\"}', 'residential', NULL, 0, 0, 1, 0, '2026-05-23 03:20:51', '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(4, 4, NULL, '{\"en\":\"Eindhoven Tech Park - After\",\"ar\":\"Eindhoven Tech Park - بعد\"}', '{\"en\":\"Completed installation at Eindhoven Tech Park, Eindhoven.\",\"ar\":\"التركيب النهائي في Eindhoven Tech Park، Eindhoven.\"}', 'residential', NULL, 0, 0, 1, 0, '2026-05-23 03:20:51', '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(5, 1, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(6, 1, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(7, 1, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(8, 1, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(9, 2, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(10, 2, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(11, 2, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(12, 2, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(13, 3, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(14, 3, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(15, 3, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(16, 3, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(17, 4, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(18, 4, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(19, 4, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(20, 4, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(21, 5, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(22, 5, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(23, 5, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(24, 5, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(25, 6, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:14', '2026-07-31 08:45:14', NULL),
(26, 6, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(27, 6, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(28, 6, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(29, 7, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(30, 7, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(31, 7, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(32, 7, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(33, 8, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(34, 8, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(35, 8, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(36, 8, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(37, 9, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(38, 9, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(39, 9, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(40, 9, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(41, 10, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(42, 10, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(43, 10, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(44, 10, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(45, 11, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(46, 11, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(47, 11, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(48, 11, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(49, 12, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(50, 12, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(51, 12, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(52, 12, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(53, 13, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(54, 13, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(55, 13, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(56, 13, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(57, 14, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(58, 14, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(59, 14, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(60, 14, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(61, 15, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(62, 15, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(63, 15, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(64, 15, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(65, 16, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(66, 16, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(67, 16, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(68, 16, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(69, 17, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(70, 17, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(71, 17, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(72, 17, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:15', '2026-07-31 08:45:15', NULL),
(73, 18, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:16', '2026-07-31 08:45:16', NULL),
(74, 18, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:16', '2026-07-31 08:45:16', NULL),
(75, 18, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:16', '2026-07-31 08:45:16', NULL),
(76, 18, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:16', '2026-07-31 08:45:16', NULL),
(77, 19, NULL, '{\"en\":\"Installation view 1\"}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-07-31 08:45:16', '2026-07-31 08:45:16', NULL),
(78, 19, NULL, '{\"en\":\"Installation view 2\"}', NULL, NULL, NULL, 1, 0, 1, 0, '2026-07-31 08:45:16', '2026-07-31 08:45:16', NULL),
(79, 19, NULL, '{\"en\":\"Installation view 3\"}', NULL, NULL, NULL, 2, 0, 1, 0, '2026-07-31 08:45:16', '2026-07-31 08:45:16', NULL),
(80, 19, NULL, '{\"en\":\"Installation view 4\"}', NULL, NULL, NULL, 3, 0, 1, 0, '2026-07-31 08:45:16', '2026-07-31 08:45:16', NULL),
(81, 30, NULL, '{\"ar\":null}', NULL, NULL, NULL, 0, 0, 1, 0, '2026-09-03 11:57:50', '2026-09-03 11:57:50', NULL),
(82, 30, NULL, '{\"ar\":null}', NULL, NULL, NULL, 0, 0, 1, 0, '2026-09-03 11:58:12', '2026-09-03 11:58:12', NULL),
(83, 30, NULL, '{\"ar\":null}', NULL, 'exterior', NULL, 0, 0, 1, 0, '2026-09-03 12:42:31', '2026-09-03 12:42:31', NULL),
(84, 32, NULL, '{\"nl\":null}', NULL, NULL, NULL, 0, 1, 1, 0, '2026-09-07 16:59:40', '2026-09-07 16:59:40', NULL),
(85, 35, NULL, '{\"ar\":null}', NULL, NULL, NULL, 0, 0, 1, 0, '2026-09-10 14:46:59', '2026-09-10 14:46:59', NULL),
(86, 36, NULL, '{\"ar\":\"Week 1: Introduction\"}', NULL, 'exterior', NULL, 0, 1, 1, 0, '2026-09-18 18:33:21', '2026-09-18 18:33:21', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `hero_sliders`
--

CREATE TABLE `hero_sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `media_type` varchar(255) NOT NULL DEFAULT 'image',
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `tag` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `btn_text` varchar(255) DEFAULT NULL,
  `btn_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hero_sliders`
--

INSERT INTO `hero_sliders` (`id`, `media_type`, `title`, `subtitle`, `description`, `tag`, `image`, `btn_text`, `btn_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'video', '{\"en\":\"Crafting Your Perfect Outdoor Vision\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":\"Verandas\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":\"From architectural glass walls to high-end veranda systems. We bring precision engineering to your home investment.\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":\"Premium Aluminum Systems\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=2000', '{\"en\":\"Discover More\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '/products', 0, 1, '2026-07-05 04:06:47', '2026-08-08 14:44:58'),
(2, 'image', 'Infinity View Sliding Glass Walls', 'Glass Walls', 'Seamlessly merge your interior with the garden using our ultralight aluminum sliding systems.', 'Glazen Schuifwanden', 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=2000', 'View Products', '/products', 1, 1, '2026-07-05 04:06:47', '2026-07-05 04:06:47'),
(3, 'image', 'Modern Minimal Internal Doors', 'Inside Doors', 'Industrial style steel-look aluminum doors for the contemporary home office and living space.', 'Binnendeuren', 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=2000', 'Explore', '/products', 2, 1, '2026-07-05 04:06:48', '2026-07-05 04:06:48'),
(4, 'image', '{\"en\":\"Automated Shading Intelligent Comfort\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":\"Pergola\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":\"Smart sun protection systems that adapt to your weather and lifestyle automatically.\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":\"Smart Zonwering\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?q=80&w=2000', '{\"en\":\"Learn More\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '/products', 3, 1, '2026-07-05 04:06:48', '2026-08-03 18:51:42');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `subtotal` decimal(12,2) DEFAULT NULL,
  `tax_rate` decimal(5,2) NOT NULL DEFAULT 21.00,
  `tax_amount` decimal(12,2) DEFAULT NULL,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL,
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `issue_date` date NOT NULL,
  `due_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `customer_can_view_details` tinyint(1) NOT NULL DEFAULT 1,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_number`, `order_id`, `customer_id`, `subtotal`, `tax_rate`, `tax_amount`, `discount`, `total`, `paid_amount`, `status`, `issue_date`, `due_date`, `notes`, `customer_can_view_details`, `paid_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '55', 1, 1, 49.00, 10.00, 50.00, 50.00, 500.00, 10.00, 'pending', '2026-06-17', '2026-06-30', NULL, 1, NULL, '2026-06-17 10:41:10', '2026-09-03 12:53:14', '2026-09-03 12:53:14'),
(2, '1', 11, 23, 1000.00, 21.00, 250.00, 0.00, 1250.00, 0.00, 'pending', '2026-09-24', '2026-09-23', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', 1, NULL, '2026-09-07 17:05:30', '2026-09-09 13:04:17', '2026-09-09 13:04:17'),
(3, '565', 18, 9, NULL, 21.00, NULL, 0.00, 200.00, 0.00, 'draft', '2026-09-18', '2026-09-19', NULL, 1, NULL, '2026-09-18 18:43:28', '2026-09-18 18:43:28', NULL),
(4, 'INV-20260919-0004', 16, 9, 3000.00, 21.00, 630.00, 0.00, 3630.00, 0.00, 'pending', '2026-09-19', '2026-10-19', NULL, 1, NULL, '2026-09-19 13:48:52', '2026-09-19 13:48:52', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `description` varchar(255) NOT NULL,
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options`)),
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `description`, `options`, `quantity`, `unit_price`, `total`, `created_at`, `updated_at`) VALUES
(1, 4, 'Custom Veranda', NULL, 1, 3000.00, 3000.00, '2026-09-19 13:48:52', '2026-09-19 13:48:52');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(1, 'default', '{\"uuid\":\"b80ec105-9084-4db0-a563-1bc09ee28fb0\",\"displayName\":\"App\\\\Notifications\\\\TicketAssigned\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:1;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:32:\\\"App\\\\Notifications\\\\TicketAssigned\\\":2:{s:6:\\\"ticket\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:17:\\\"App\\\\Models\\\\Ticket\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"074e5608-e120-4071-841b-529fbcee0720\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\",\"batchId\":null},\"createdAt\":1781703607,\"telescope_uuid\":null,\"delay\":null}', 0, NULL, 1781703607, 1781703607),
(2, 'default', '{\"uuid\":\"8631b8a6-63b8-4c44-ba2b-7f56b203f1aa\",\"displayName\":\"App\\\\Notifications\\\\TicketAssigned\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:1;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:32:\\\"App\\\\Notifications\\\\TicketAssigned\\\":2:{s:6:\\\"ticket\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:17:\\\"App\\\\Models\\\\Ticket\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"074e5608-e120-4071-841b-529fbcee0720\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\",\"batchId\":null},\"createdAt\":1781703607,\"telescope_uuid\":null,\"delay\":null}', 0, NULL, 1781703607, 1781703607),
(3, 'default', '{\"uuid\":\"57723dc6-1a47-4edc-aef6-72a4784fa4f5\",\"displayName\":\"App\\\\Notifications\\\\ContactMessageNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:44:\\\"App\\\\Notifications\\\\ContactMessageNotification\\\":2:{s:7:\\\"message\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:25:\\\"App\\\\Models\\\\ContactMessage\\\";s:2:\\\"id\\\";i:5;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"b28ccb78-9230-4ac8-ae55-69caac5e0f7d\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\",\"batchId\":null},\"createdAt\":1783242906,\"telescope_uuid\":\"a22f5bff-9f2d-4b7b-813e-6d64eb7d0e65\",\"delay\":null}', 0, NULL, 1783242906, 1783242906),
(4, 'default', '{\"uuid\":\"0aeedd0d-2890-4837-9f40-c379f1385491\",\"displayName\":\"App\\\\Notifications\\\\ContactMessageNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:44:\\\"App\\\\Notifications\\\\ContactMessageNotification\\\":2:{s:7:\\\"message\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:25:\\\"App\\\\Models\\\\ContactMessage\\\";s:2:\\\"id\\\";i:5;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"b28ccb78-9230-4ac8-ae55-69caac5e0f7d\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\",\"batchId\":null},\"createdAt\":1783242906,\"telescope_uuid\":\"a22f5bff-cb10-469f-ad2f-8c5810c85529\",\"delay\":null}', 0, NULL, 1783242906, 1783242906),
(5, 'default', '{\"uuid\":\"47bc9126-be47-4a53-8641-a17ac0205391\",\"displayName\":\"App\\\\Notifications\\\\ContactMessageNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:44:\\\"App\\\\Notifications\\\\ContactMessageNotification\\\":2:{s:7:\\\"message\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:25:\\\"App\\\\Models\\\\ContactMessage\\\";s:2:\\\"id\\\";i:6;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"cc223ced-26a1-4fba-8a9c-08d8cf31aa67\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\",\"batchId\":null},\"createdAt\":1783243000,\"telescope_uuid\":\"a22f5c8f-ce63-4914-887b-777702d37ff2\",\"delay\":null}', 0, NULL, 1783243000, 1783243000),
(6, 'default', '{\"uuid\":\"6fbada8d-905d-465e-879c-65d517592c4c\",\"displayName\":\"App\\\\Notifications\\\\ContactMessageNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:44:\\\"App\\\\Notifications\\\\ContactMessageNotification\\\":2:{s:7:\\\"message\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:25:\\\"App\\\\Models\\\\ContactMessage\\\";s:2:\\\"id\\\";i:6;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"cc223ced-26a1-4fba-8a9c-08d8cf31aa67\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\",\"batchId\":null},\"createdAt\":1783243000,\"telescope_uuid\":\"a22f5c8f-d107-4102-b34b-7e3a38d0fdea\",\"delay\":null}', 0, NULL, 1783243000, 1783243000),
(7, 'default', '{\"uuid\":\"d46d95ab-b0e2-4da4-b9a5-b808effddf12\",\"displayName\":\"App\\\\Notifications\\\\PdfSubmissionNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:43:\\\"App\\\\Notifications\\\\PdfSubmissionNotification\\\":2:{s:10:\\\"submission\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:24:\\\"App\\\\Models\\\\PdfSubmission\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"7145ac7c-4811-443f-93f6-dab4c983fc24\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\",\"batchId\":null},\"createdAt\":1784758339,\"telescope_uuid\":\"a252a4ae-66f0-4e31-a13b-09f5b47e8708\",\"delay\":null}', 0, NULL, 1784758339, 1784758339),
(8, 'default', '{\"uuid\":\"de4c8a47-317b-449b-8cb8-812683ee44cf\",\"displayName\":\"App\\\\Notifications\\\\PdfSubmissionNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:43:\\\"App\\\\Notifications\\\\PdfSubmissionNotification\\\":2:{s:10:\\\"submission\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:24:\\\"App\\\\Models\\\\PdfSubmission\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"7145ac7c-4811-443f-93f6-dab4c983fc24\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\",\"batchId\":null},\"createdAt\":1784758339,\"telescope_uuid\":\"a252a4ae-7140-46ce-8bf3-9389906b493b\",\"delay\":null}', 0, NULL, 1784758339, 1784758339),
(9, 'default', '{\"uuid\":\"272b8e80-8c19-4c83-b370-48a4776f37af\",\"displayName\":\"App\\\\Notifications\\\\PdfSubmissionNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:43:\\\"App\\\\Notifications\\\\PdfSubmissionNotification\\\":2:{s:10:\\\"submission\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:24:\\\"App\\\\Models\\\\PdfSubmission\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"cbed0db0-aba6-4a7e-9826-f4be4a4b775e\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\",\"batchId\":null},\"createdAt\":1784785984,\"telescope_uuid\":\"a2534975-c813-4655-acc5-923f336d49f3\",\"delay\":null}', 0, NULL, 1784785984, 1784785984),
(10, 'default', '{\"uuid\":\"9bda8216-b3a6-451f-9c4d-6d66d4897b3c\",\"displayName\":\"App\\\\Notifications\\\\PdfSubmissionNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:43:\\\"App\\\\Notifications\\\\PdfSubmissionNotification\\\":2:{s:10:\\\"submission\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:24:\\\"App\\\\Models\\\\PdfSubmission\\\";s:2:\\\"id\\\";i:3;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"cbed0db0-aba6-4a7e-9826-f4be4a4b775e\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\",\"batchId\":null},\"createdAt\":1784785984,\"telescope_uuid\":\"a2534975-cb89-430c-8509-b914995075dc\",\"delay\":null}', 0, NULL, 1784785984, 1784785984),
(11, 'default', '{\"uuid\":\"e8916099-fae4-4c22-b73b-3b9f07eb776f\",\"displayName\":\"App\\\\Notifications\\\\PdfSubmissionNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:43:\\\"App\\\\Notifications\\\\PdfSubmissionNotification\\\":2:{s:10:\\\"submission\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:24:\\\"App\\\\Models\\\\PdfSubmission\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"4bb10a7d-2946-491c-ad5f-dd4f07ad5730\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\",\"batchId\":null},\"createdAt\":1784790687,\"telescope_uuid\":\"a253657e-c2bd-4d7e-99e7-68e79c286649\",\"delay\":null}', 0, NULL, 1784790687, 1784790687),
(12, 'default', '{\"uuid\":\"36bbe350-3d1e-4044-8698-28d1274b71d3\",\"displayName\":\"App\\\\Notifications\\\\PdfSubmissionNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:43:\\\"App\\\\Notifications\\\\PdfSubmissionNotification\\\":2:{s:10:\\\"submission\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:24:\\\"App\\\\Models\\\\PdfSubmission\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"4bb10a7d-2946-491c-ad5f-dd4f07ad5730\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\",\"batchId\":null},\"createdAt\":1784790687,\"telescope_uuid\":\"a253657e-c6f9-4f63-81c0-abc213f53fc5\",\"delay\":null}', 0, NULL, 1784790687, 1784790687),
(13, 'default', '{\"uuid\":\"19689124-02fa-4076-bfd3-2a12a3181c6d\",\"displayName\":\"App\\\\Notifications\\\\PdfSubmissionNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:43:\\\"App\\\\Notifications\\\\PdfSubmissionNotification\\\":2:{s:10:\\\"submission\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:24:\\\"App\\\\Models\\\\PdfSubmission\\\";s:2:\\\"id\\\";i:5;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"8cc9c89d-9452-4524-90ec-5218308cb6a0\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\",\"batchId\":null},\"createdAt\":1784795946,\"telescope_uuid\":\"a25384d6-36d3-4482-806a-03fd2a293e00\",\"delay\":null}', 0, NULL, 1784795946, 1784795946),
(14, 'default', '{\"uuid\":\"d6f0d2fd-8071-446d-a472-455b1e79cdd8\",\"displayName\":\"App\\\\Notifications\\\\PdfSubmissionNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:43:\\\"App\\\\Notifications\\\\PdfSubmissionNotification\\\":2:{s:10:\\\"submission\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:24:\\\"App\\\\Models\\\\PdfSubmission\\\";s:2:\\\"id\\\";i:5;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"8cc9c89d-9452-4524-90ec-5218308cb6a0\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\",\"batchId\":null},\"createdAt\":1784795946,\"telescope_uuid\":\"a25384d6-3c8f-453e-a0d3-3a1f9bc8781c\",\"delay\":null}', 0, NULL, 1784795946, 1784795946),
(15, 'default', '{\"uuid\":\"a2f6781f-7aa8-462f-8cf1-b85831487404\",\"displayName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"command\":\"O:69:\\\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\\\":2:{s:8:\\\"\\u0000*\\u0000media\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:49:\\\"Spatie\\\\MediaLibrary\\\\MediaCollections\\\\Models\\\\Media\\\";s:2:\\\"id\\\";i:1;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:10:\\\"connection\\\";s:8:\\\"database\\\";}\",\"batchId\":null},\"createdAt\":1785497298,\"telescope_uuid\":\"a263d938-f26d-48a4-b207-e4286718c876\",\"delay\":null}', 0, NULL, 1785497298, 1785497298),
(16, 'default', '{\"uuid\":\"0e728b66-b68a-4760-bf7f-8f442c141491\",\"displayName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"command\":\"O:69:\\\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\\\":2:{s:8:\\\"\\u0000*\\u0000media\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:49:\\\"Spatie\\\\MediaLibrary\\\\MediaCollections\\\\Models\\\\Media\\\";s:2:\\\"id\\\";i:2;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:10:\\\"connection\\\";s:8:\\\"database\\\";}\",\"batchId\":null},\"createdAt\":1785497496,\"telescope_uuid\":\"a263da67-33e4-4e3e-a648-b992ac2145ca\",\"delay\":null}', 0, NULL, 1785497496, 1785497496),
(17, 'default', '{\"uuid\":\"440fb29e-8ee5-46f3-bd03-88119125e5fb\",\"displayName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"command\":\"O:69:\\\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\\\":2:{s:8:\\\"\\u0000*\\u0000media\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:49:\\\"Spatie\\\\MediaLibrary\\\\MediaCollections\\\\Models\\\\Media\\\";s:2:\\\"id\\\";i:4;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:10:\\\"connection\\\";s:8:\\\"database\\\";}\",\"batchId\":null},\"createdAt\":1785497496,\"telescope_uuid\":\"a263da67-4157-4878-8bad-59a35b90d86f\",\"delay\":null}', 0, NULL, 1785497496, 1785497496),
(18, 'default', '{\"uuid\":\"e2920771-4a62-4208-8891-ce835d53fb54\",\"displayName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"command\":\"O:69:\\\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\\\":2:{s:8:\\\"\\u0000*\\u0000media\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:49:\\\"Spatie\\\\MediaLibrary\\\\MediaCollections\\\\Models\\\\Media\\\";s:2:\\\"id\\\";i:6;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:10:\\\"connection\\\";s:8:\\\"database\\\";}\",\"batchId\":null},\"createdAt\":1785497496,\"telescope_uuid\":\"a263da67-501d-4abe-8029-b650194dd566\",\"delay\":null}', 0, NULL, 1785497496, 1785497496),
(19, 'default', '{\"uuid\":\"a9419a42-cbb8-498c-8bac-5509fe63f853\",\"displayName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"command\":\"O:69:\\\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\\\":2:{s:8:\\\"\\u0000*\\u0000media\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:49:\\\"Spatie\\\\MediaLibrary\\\\MediaCollections\\\\Models\\\\Media\\\";s:2:\\\"id\\\";i:8;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:10:\\\"connection\\\";s:8:\\\"database\\\";}\",\"batchId\":null},\"createdAt\":1785497496,\"telescope_uuid\":\"a263da67-5ffc-40ba-b210-0ffb776905de\",\"delay\":null}', 0, NULL, 1785497496, 1785497496),
(20, 'default', '{\"uuid\":\"2a427c96-be3b-4315-bb9e-a434f4a256f4\",\"displayName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"command\":\"O:69:\\\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\\\":2:{s:8:\\\"\\u0000*\\u0000media\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:49:\\\"Spatie\\\\MediaLibrary\\\\MediaCollections\\\\Models\\\\Media\\\";s:2:\\\"id\\\";i:10;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:10:\\\"connection\\\";s:8:\\\"database\\\";}\",\"batchId\":null},\"createdAt\":1785497496,\"telescope_uuid\":\"a263da67-712f-44e7-aa76-03b68229f50b\",\"delay\":null}', 0, NULL, 1785497496, 1785497496),
(21, 'default', '{\"uuid\":\"ad19328c-67ba-4e83-9f81-66fa40923408\",\"displayName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"command\":\"O:69:\\\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\\\":2:{s:8:\\\"\\u0000*\\u0000media\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:49:\\\"Spatie\\\\MediaLibrary\\\\MediaCollections\\\\Models\\\\Media\\\";s:2:\\\"id\\\";i:12;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:10:\\\"connection\\\";s:8:\\\"database\\\";}\",\"batchId\":null},\"createdAt\":1785497496,\"telescope_uuid\":\"a263da67-8737-4725-82ef-0a7d3aa3ff93\",\"delay\":null}', 0, NULL, 1785497496, 1785497496),
(22, 'default', '{\"uuid\":\"7d85b31c-82b4-4091-b8ca-fdc7c67a5d23\",\"displayName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"command\":\"O:69:\\\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\\\":2:{s:8:\\\"\\u0000*\\u0000media\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:49:\\\"Spatie\\\\MediaLibrary\\\\MediaCollections\\\\Models\\\\Media\\\";s:2:\\\"id\\\";i:14;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:10:\\\"connection\\\";s:8:\\\"database\\\";}\",\"batchId\":null},\"createdAt\":1785497496,\"telescope_uuid\":\"a263da67-96a0-4889-9390-35cea6eb12d3\",\"delay\":null}', 0, NULL, 1785497496, 1785497496),
(23, 'default', '{\"uuid\":\"bc72d6b8-72f2-4c57-80b5-8842e25e8174\",\"displayName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"command\":\"O:69:\\\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\\\":2:{s:8:\\\"\\u0000*\\u0000media\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:49:\\\"Spatie\\\\MediaLibrary\\\\MediaCollections\\\\Models\\\\Media\\\";s:2:\\\"id\\\";i:16;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:10:\\\"connection\\\";s:8:\\\"database\\\";}\",\"batchId\":null},\"createdAt\":1785497496,\"telescope_uuid\":\"a263da67-a4ed-402c-b98c-767e63eedafa\",\"delay\":null}', 0, NULL, 1785497496, 1785497496),
(24, 'default', '{\"uuid\":\"5a23e3b1-0ef4-416d-b7aa-3e1c5c64cd23\",\"displayName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"command\":\"O:69:\\\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\\\":2:{s:8:\\\"\\u0000*\\u0000media\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:49:\\\"Spatie\\\\MediaLibrary\\\\MediaCollections\\\\Models\\\\Media\\\";s:2:\\\"id\\\";i:18;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:10:\\\"connection\\\";s:8:\\\"database\\\";}\",\"batchId\":null},\"createdAt\":1785497496,\"telescope_uuid\":\"a263da67-b321-4da7-81be-068c74dc5deb\",\"delay\":null}', 0, NULL, 1785497496, 1785497496),
(25, 'default', '{\"uuid\":\"8ef63325-8c1d-4bcf-ade5-7b3c4bc16fd0\",\"displayName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"command\":\"O:69:\\\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\\\":2:{s:8:\\\"\\u0000*\\u0000media\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:49:\\\"Spatie\\\\MediaLibrary\\\\MediaCollections\\\\Models\\\\Media\\\";s:2:\\\"id\\\";i:20;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:10:\\\"connection\\\";s:8:\\\"database\\\";}\",\"batchId\":null},\"createdAt\":1785497496,\"telescope_uuid\":\"a263da67-c1e8-4401-ab62-b55eb2adbecb\",\"delay\":null}', 0, NULL, 1785497496, 1785497496),
(26, 'default', '{\"uuid\":\"2665458c-ca98-4cd3-a791-1374234c2036\",\"displayName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"command\":\"O:69:\\\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\\\":2:{s:8:\\\"\\u0000*\\u0000media\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:49:\\\"Spatie\\\\MediaLibrary\\\\MediaCollections\\\\Models\\\\Media\\\";s:2:\\\"id\\\";i:22;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:10:\\\"connection\\\";s:8:\\\"database\\\";}\",\"batchId\":null},\"createdAt\":1785497496,\"telescope_uuid\":\"a263da67-d19b-4c87-b876-735d6862ac23\",\"delay\":null}', 0, NULL, 1785497496, 1785497496),
(27, 'default', '{\"uuid\":\"d4e34c12-2a53-47e1-b0a4-c619e14d0b5b\",\"displayName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"command\":\"O:69:\\\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\\\":2:{s:8:\\\"\\u0000*\\u0000media\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:49:\\\"Spatie\\\\MediaLibrary\\\\MediaCollections\\\\Models\\\\Media\\\";s:2:\\\"id\\\";i:24;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:10:\\\"connection\\\";s:8:\\\"database\\\";}\",\"batchId\":null},\"createdAt\":1785497497,\"telescope_uuid\":\"a263da67-dfa3-4420-8825-dc1f7993f568\",\"delay\":null}', 0, NULL, 1785497497, 1785497497),
(28, 'default', '{\"uuid\":\"a1800a31-003b-4943-8858-164eb3afaf6a\",\"displayName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\",\"command\":\"O:69:\\\"Spatie\\\\MediaLibrary\\\\ResponsiveImages\\\\Jobs\\\\GenerateResponsiveImagesJob\\\":2:{s:8:\\\"\\u0000*\\u0000media\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:49:\\\"Spatie\\\\MediaLibrary\\\\MediaCollections\\\\Models\\\\Media\\\";s:2:\\\"id\\\";i:26;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:10:\\\"connection\\\";s:8:\\\"database\\\";}\",\"batchId\":null},\"createdAt\":1785497619,\"telescope_uuid\":\"a263db22-41b1-4d33-a2c7-023d519037d1\",\"delay\":null}', 0, NULL, 1785497619, 1785497619),
(29, 'default', '{\"uuid\":\"fac91e7d-fcdc-44a4-ac46-3e276cc42177\",\"displayName\":\"App\\\\Notifications\\\\QuoteStatusNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:41:\\\"App\\\\Notifications\\\\QuoteStatusNotification\\\":4:{s:5:\\\"quote\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:16:\\\"App\\\\Models\\\\Quote\\\";s:2:\\\"id\\\";i:29;s:9:\\\"relations\\\";a:2:{i:0;s:8:\\\"customer\\\";i:1;s:9:\\\"createdBy\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:9:\\\"oldStatus\\\";s:7:\\\"pending\\\";s:9:\\\"newStatus\\\";s:6:\\\"active\\\";s:2:\\\"id\\\";s:36:\\\"1eb3b8d3-dea3-460b-bbeb-72a339e72feb\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\",\"batchId\":null},\"createdAt\":1788689429,\"telescope_uuid\":null,\"delay\":null}', 0, NULL, 1788689429, 1788689429),
(30, 'default', '{\"uuid\":\"205fcb86-ba97-4d3b-bf4e-3e55c91aba75\",\"displayName\":\"App\\\\Notifications\\\\QuoteStatusNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:41:\\\"App\\\\Notifications\\\\QuoteStatusNotification\\\":4:{s:5:\\\"quote\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:16:\\\"App\\\\Models\\\\Quote\\\";s:2:\\\"id\\\";i:29;s:9:\\\"relations\\\";a:2:{i:0;s:8:\\\"customer\\\";i:1;s:9:\\\"createdBy\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:9:\\\"oldStatus\\\";s:7:\\\"pending\\\";s:9:\\\"newStatus\\\";s:6:\\\"active\\\";s:2:\\\"id\\\";s:36:\\\"1eb3b8d3-dea3-460b-bbeb-72a339e72feb\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\",\"batchId\":null},\"createdAt\":1788689429,\"telescope_uuid\":null,\"delay\":null}', 0, NULL, 1788689429, 1788689429),
(31, 'default', '{\"uuid\":\"3c67f38d-b74c-453f-83e9-2b20b86998ed\",\"displayName\":\"App\\\\Notifications\\\\QuoteStatusNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:41:\\\"App\\\\Notifications\\\\QuoteStatusNotification\\\":4:{s:5:\\\"quote\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:16:\\\"App\\\\Models\\\\Quote\\\";s:2:\\\"id\\\";i:29;s:9:\\\"relations\\\";a:3:{i:0;s:8:\\\"customer\\\";i:1;s:5:\\\"items\\\";i:2;s:9:\\\"createdBy\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:9:\\\"oldStatus\\\";s:6:\\\"active\\\";s:9:\\\"newStatus\\\";s:9:\\\"completed\\\";s:2:\\\"id\\\";s:36:\\\"e0fe1fc5-9898-4046-8034-6f321e58516c\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\",\"batchId\":null},\"createdAt\":1788689547,\"telescope_uuid\":\"a2ae2c82-3ac1-4dde-8975-028372ec3ff9\",\"delay\":null}', 0, NULL, 1788689547, 1788689547),
(32, 'default', '{\"uuid\":\"41553fc1-973d-44d4-b7a9-96426802564b\",\"displayName\":\"App\\\\Notifications\\\\QuoteStatusNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:2;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:41:\\\"App\\\\Notifications\\\\QuoteStatusNotification\\\":4:{s:5:\\\"quote\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:16:\\\"App\\\\Models\\\\Quote\\\";s:2:\\\"id\\\";i:29;s:9:\\\"relations\\\";a:3:{i:0;s:8:\\\"customer\\\";i:1;s:5:\\\"items\\\";i:2;s:9:\\\"createdBy\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:9:\\\"oldStatus\\\";s:6:\\\"active\\\";s:9:\\\"newStatus\\\";s:9:\\\"completed\\\";s:2:\\\"id\\\";s:36:\\\"e0fe1fc5-9898-4046-8034-6f321e58516c\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\",\"batchId\":null},\"createdAt\":1788689547,\"telescope_uuid\":\"a2ae2c82-3b77-4b0f-96c3-629a16e5ca6f\",\"delay\":null}', 0, NULL, 1788689547, 1788689547);

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `maintenance_reports`
--

CREATE TABLE `maintenance_reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ticket_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'repair',
  `findings` text DEFAULT NULL,
  `actions_taken` text DEFAULT NULL,
  `parts_used` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`parts_used`)),
  `costs` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `report_date` date NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `maintenance_reports`
--

INSERT INTO `maintenance_reports` (`id`, `ticket_id`, `customer_id`, `order_id`, `title`, `description`, `type`, `findings`, `actions_taken`, `parts_used`, `costs`, `status`, `report_date`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, NULL, 'test', NULL, 'repair', NULL, NULL, '[]', 500.00, 'pending', '2026-06-17', 3, '2026-06-17 10:12:51', '2026-06-17 10:12:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `measurements`
--

CREATE TABLE `measurements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `appointment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quote_id` bigint(20) UNSIGNED DEFAULT NULL,
  `measured_by` bigint(20) UNSIGNED DEFAULT NULL,
  `measurement_type` varchar(255) NOT NULL DEFAULT 'onsite',
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`data`)),
  `notes` text DEFAULT NULL,
  `status` varchar(255) DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `measurements`
--

INSERT INTO `measurements` (`id`, `customer_id`, `appointment_id`, `quote_id`, `measured_by`, `measurement_type`, `data`, `notes`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, NULL, 1, 1, 'onsite', '[]', NULL, NULL, '2026-06-17 10:22:16', '2026-06-17 10:22:16', NULL),
(2, 1, NULL, NULL, 1, 'onsite', '{\"\\u0627\\u0644\\u0637\\u0648\\u0644\":null,\"\\u0627\\u0644\\u0639\\u0631\\u0636\":null,\"\\u0627\\u0644\\u0627\\u0631\\u062a\\u0641\\u0627\\u0639\":null,\"\\u0627\\u0644\\u0644\\u0648\\u0646\":null}', NULL, NULL, '2026-06-17 16:24:15', '2026-06-17 16:24:15', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) DEFAULT NULL,
  `collection_name` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `disk` varchar(255) NOT NULL,
  `conversions_disk` varchar(255) DEFAULT NULL,
  `size` bigint(20) UNSIGNED NOT NULL,
  `manipulations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`manipulations`)),
  `custom_properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`custom_properties`)),
  `generated_conversions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`generated_conversions`)),
  `responsive_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`responsive_images`)),
  `order_column` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `model_type`, `model_id`, `uuid`, `collection_name`, `name`, `file_name`, `mime_type`, `disk`, `conversions_disk`, `size`, `manipulations`, `custom_properties`, `generated_conversions`, `responsive_images`, `order_column`, `created_at`, `updated_at`) VALUES
(2, 'App\\Models\\Product', 1, '0301722e-b160-4d6e-9070-c7760830ac71', 'product_images', '01-pergola', '01-pergola.jpg', 'image/jpeg', 'public', 'public', 113751, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(3, 'App\\Models\\Product', 1, '0435036c-b223-4017-8422-609a6ab4792c', 'product_thumbnails', '01-pergola', '01-pergola.jpg', 'image/jpeg', 'public', 'public', 113751, '[]', '[]', '[]', '[]', 2, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(4, 'App\\Models\\Product', 2, '42430dca-7e04-41bb-bb61-a30ec4acbdb6', 'product_images', '02-roller-shutter', '02-roller-shutter.jpg', 'image/jpeg', 'public', 'public', 70528, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(5, 'App\\Models\\Product', 2, '72520878-fff7-4b53-9ee9-874e7d7b7cbd', 'product_thumbnails', '02-roller-shutter', '02-roller-shutter.jpg', 'image/jpeg', 'public', 'public', 70528, '[]', '[]', '[]', '[]', 2, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(6, 'App\\Models\\Product', 3, '2ba82b42-0c33-4b51-8dc5-0ee40cf24689', 'product_images', '03-sliding-glass-wall', '03-sliding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 67490, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(7, 'App\\Models\\Product', 3, '8ca2219e-6f37-44db-b908-a5d8c268c71f', 'product_thumbnails', '03-sliding-glass-wall', '03-sliding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 67490, '[]', '[]', '[]', '[]', 2, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(10, 'App\\Models\\Product', 5, '3c833dfd-8290-4fc9-88cc-9e1c6a51f5f0', 'product_images', '05-sliding-door', '05-sliding-door.jpg', 'image/jpeg', 'public', 'public', 68893, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(11, 'App\\Models\\Product', 5, '32f2a878-d787-4d55-a295-74c250f5e44a', 'product_thumbnails', '05-sliding-door', '05-sliding-door.jpg', 'image/jpeg', 'public', 'public', 68893, '[]', '[]', '[]', '[]', 2, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(12, 'App\\Models\\Product', 6, 'f8690415-e62c-48e3-9458-fe5f31566efb', 'product_images', '06-winter-garden', '06-winter-garden.jpg', 'image/jpeg', 'public', 'public', 99247, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(13, 'App\\Models\\Product', 6, 'a941bb75-aa0f-4e84-b56f-c83d907c6835', 'product_thumbnails', '06-winter-garden', '06-winter-garden.jpg', 'image/jpeg', 'public', 'public', 99247, '[]', '[]', '[]', '[]', 2, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(14, 'App\\Models\\Product', 7, 'daaf93d8-e123-483e-91ee-f905255ad193', 'product_images', '07-security-shutter', '07-security-shutter.jpg', 'image/jpeg', 'public', 'public', 91335, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(15, 'App\\Models\\Product', 7, '6cc74a3c-e6d5-42dd-b52d-1cefa9601cae', 'product_thumbnails', '07-security-shutter', '07-security-shutter.jpg', 'image/jpeg', 'public', 'public', 91335, '[]', '[]', '[]', '[]', 2, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(16, 'App\\Models\\Product', 8, 'cf686231-b002-4a6b-9706-e4bbd7fda898', 'product_images', '08-folding-glass-wall', '08-folding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 60989, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(17, 'App\\Models\\Product', 8, '2779d3b4-773c-4051-af72-d9e72b3e827a', 'product_thumbnails', '08-folding-glass-wall', '08-folding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 60989, '[]', '[]', '[]', '[]', 2, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(18, 'App\\Models\\Product', 9, '8234802b-a125-406a-b374-dad9d60f0551', 'product_images', '09-casement-window', '09-casement-window.jpg', 'image/jpeg', 'public', 'public', 106305, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(19, 'App\\Models\\Product', 9, 'f4a2ffe4-09de-48b5-a3a9-b92b1f7d6c09', 'product_thumbnails', '09-casement-window', '09-casement-window.jpg', 'image/jpeg', 'public', 'public', 106305, '[]', '[]', '[]', '[]', 2, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(20, 'App\\Models\\Product', 10, '2e212045-c464-49eb-b53d-1a4d922ad887', 'product_images', '10-winter-garden-compact', '10-winter-garden-compact.jpg', 'image/jpeg', 'public', 'public', 146433, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(21, 'App\\Models\\Product', 10, 'c9a4247a-a74b-4d64-8848-455296cd02fc', 'product_thumbnails', '10-winter-garden-compact', '10-winter-garden-compact.jpg', 'image/jpeg', 'public', 'public', 146433, '[]', '[]', '[]', '[]', 2, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(22, 'App\\Models\\Product', 11, 'f4637b2a-ea4e-413e-9ad6-604541461360', 'product_images', '11-led-pergola', '11-led-pergola.jpg', 'image/jpeg', 'public', 'public', 71406, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(23, 'App\\Models\\Product', 11, 'bfb3d3a4-4616-4be4-ae6f-1e79b59b9f4f', 'product_thumbnails', '11-led-pergola', '11-led-pergola.jpg', 'image/jpeg', 'public', 'public', 71406, '[]', '[]', '[]', '[]', 2, '2026-07-31 08:31:36', '2026-07-31 08:31:36'),
(24, 'App\\Models\\Product', 12, '4cd00124-59c6-4e2b-ab7c-a3ee1148b175', 'product_images', '12-compact-shutter', '12-compact-shutter.jpg', 'image/jpeg', 'public', 'public', 82024, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:31:37', '2026-07-31 08:31:37'),
(25, 'App\\Models\\Product', 12, '82704d4a-4f1a-4b17-a75a-fd7ce1e2f80b', 'product_thumbnails', '12-compact-shutter', '12-compact-shutter.jpg', 'image/jpeg', 'public', 'public', 82024, '[]', '[]', '[]', '[]', 2, '2026-07-31 08:31:37', '2026-07-31 08:31:37'),
(26, 'App\\Models\\Product', 4, '08c8a2ea-ffc2-47a6-adbd-fa47b3f99932', 'product_images', '04-aluminium-door', '04-aluminium-door.jpg', 'image/jpeg', 'public', 'public', 101940, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:33:39', '2026-07-31 08:33:39'),
(27, 'App\\Models\\Product', 4, '7a087e2e-3097-4f6b-a46d-77345b82a1d3', 'product_thumbnails', '04-aluminium-door', '04-aluminium-door.jpg', 'image/jpeg', 'public', 'public', 101940, '[]', '[]', '[]', '[]', 2, '2026-07-31 08:33:39', '2026-07-31 08:33:39'),
(28, 'App\\Models\\GalleryItem', 5, '4d956ef7-b010-4ca7-8999-13fb6f558748', 'gallery_images', '02-roller-shutter', '02-roller-shutter.jpg', 'image/jpeg', 'public', 'public', 70528, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(29, 'App\\Models\\GalleryItem', 6, '8c2f4a46-7ef5-4362-94da-77070213593b', 'gallery_images', '04-aluminium-door', '04-aluminium-door.jpg', 'image/jpeg', 'public', 'public', 101940, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(30, 'App\\Models\\GalleryItem', 7, '6303d405-06b4-4d7b-8e8c-9c9fac4d8e74', 'gallery_images', '06-winter-garden', '06-winter-garden.jpg', 'image/jpeg', 'public', 'public', 99247, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(31, 'App\\Models\\GalleryItem', 8, 'd23d8795-6ec7-44ec-8fde-58ab691e12bd', 'gallery_images', '08-folding-glass-wall', '08-folding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 60989, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(32, 'App\\Models\\GalleryItem', 9, '55a7020a-d8db-47cf-8c34-c52ab964980b', 'gallery_images', '03-sliding-glass-wall', '03-sliding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 67490, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(33, 'App\\Models\\GalleryItem', 10, '72c73e73-5194-4e61-848f-edabc98b8f14', 'gallery_images', '05-sliding-door', '05-sliding-door.jpg', 'image/jpeg', 'public', 'public', 68893, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(34, 'App\\Models\\GalleryItem', 11, '5476688d-cfe1-43c1-bc64-f26ce957d247', 'gallery_images', '07-security-shutter', '07-security-shutter.jpg', 'image/jpeg', 'public', 'public', 91335, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(35, 'App\\Models\\GalleryItem', 12, '6507075c-4044-4442-89a1-3a0aad1d7e53', 'gallery_images', '09-casement-window', '09-casement-window.jpg', 'image/jpeg', 'public', 'public', 106305, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(36, 'App\\Models\\GalleryItem', 13, 'a1574a23-f7eb-4c07-9ca7-3ccb6a4d3dca', 'gallery_images', '04-aluminium-door', '04-aluminium-door.jpg', 'image/jpeg', 'public', 'public', 101940, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(37, 'App\\Models\\GalleryItem', 14, '563f21bb-ab7c-4d6a-bfac-55b533f66797', 'gallery_images', '06-winter-garden', '06-winter-garden.jpg', 'image/jpeg', 'public', 'public', 99247, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(38, 'App\\Models\\GalleryItem', 15, '598e1465-1649-4155-b286-2ab65cbb41df', 'gallery_images', '08-folding-glass-wall', '08-folding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 60989, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(39, 'App\\Models\\GalleryItem', 16, '8b99c95a-3cc6-4bf5-8882-dad619a37dad', 'gallery_images', '10-winter-garden-compact', '10-winter-garden-compact.jpg', 'image/jpeg', 'public', 'public', 146433, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(40, 'App\\Models\\GalleryItem', 17, 'a397d532-c0cf-4cb9-850a-fffb2843472f', 'gallery_images', '05-sliding-door', '05-sliding-door.jpg', 'image/jpeg', 'public', 'public', 68893, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(41, 'App\\Models\\GalleryItem', 18, '54351acf-1a8e-4f79-80a9-0254bc70fa70', 'gallery_images', '07-security-shutter', '07-security-shutter.jpg', 'image/jpeg', 'public', 'public', 91335, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(42, 'App\\Models\\GalleryItem', 19, 'c6931c65-3a75-4d06-a62b-88536d9f8581', 'gallery_images', '09-casement-window', '09-casement-window.jpg', 'image/jpeg', 'public', 'public', 106305, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(43, 'App\\Models\\GalleryItem', 20, 'c3b73300-617c-402b-9339-a4bc93c7026c', 'gallery_images', '11-led-pergola', '11-led-pergola.jpg', 'image/jpeg', 'public', 'public', 71406, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(44, 'App\\Models\\GalleryItem', 21, 'd883d793-c35f-4253-9955-70f23914b21d', 'gallery_images', '06-winter-garden', '06-winter-garden.jpg', 'image/jpeg', 'public', 'public', 99247, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(45, 'App\\Models\\GalleryItem', 22, '50b8a83a-3c3f-4fec-bae1-e6de32274e93', 'gallery_images', '08-folding-glass-wall', '08-folding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 60989, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(46, 'App\\Models\\GalleryItem', 23, '36ad4226-d3a3-4999-93e0-61139653b585', 'gallery_images', '10-winter-garden-compact', '10-winter-garden-compact.jpg', 'image/jpeg', 'public', 'public', 146433, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(47, 'App\\Models\\GalleryItem', 24, '827b2096-154a-4294-b3d3-7f673276af50', 'gallery_images', '12-compact-shutter', '12-compact-shutter.jpg', 'image/jpeg', 'public', 'public', 82024, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:14', '2026-07-31 08:45:14'),
(48, 'App\\Models\\GalleryItem', 25, 'a91e6889-5067-46e1-bb61-0983a09ba0d2', 'gallery_images', '07-security-shutter', '07-security-shutter.jpg', 'image/jpeg', 'public', 'public', 91335, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(49, 'App\\Models\\GalleryItem', 26, '86054a6b-5848-4480-8cb1-5da5d2f9f669', 'gallery_images', '09-casement-window', '09-casement-window.jpg', 'image/jpeg', 'public', 'public', 106305, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(50, 'App\\Models\\GalleryItem', 27, '4465e406-b4f6-452e-b63d-ebaa508ae1e1', 'gallery_images', '11-led-pergola', '11-led-pergola.jpg', 'image/jpeg', 'public', 'public', 71406, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(51, 'App\\Models\\GalleryItem', 28, '13afdc28-fd4a-4dcf-b835-7dc2c2bd3150', 'gallery_images', '01-pergola', '01-pergola.jpg', 'image/jpeg', 'public', 'public', 113751, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(52, 'App\\Models\\GalleryItem', 29, '19fc7e6f-d1ba-43a1-9860-8e1a24d5a594', 'gallery_images', '08-folding-glass-wall', '08-folding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 60989, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(53, 'App\\Models\\GalleryItem', 30, '936eb7be-4a9e-40f1-8cd0-af501ea7d260', 'gallery_images', '10-winter-garden-compact', '10-winter-garden-compact.jpg', 'image/jpeg', 'public', 'public', 146433, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(54, 'App\\Models\\GalleryItem', 31, 'b8501369-946e-4bc8-823b-d8b8ba55baac', 'gallery_images', '12-compact-shutter', '12-compact-shutter.jpg', 'image/jpeg', 'public', 'public', 82024, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(55, 'App\\Models\\GalleryItem', 32, '5a6aac53-672b-4842-8f9c-1945527d3956', 'gallery_images', '02-roller-shutter', '02-roller-shutter.jpg', 'image/jpeg', 'public', 'public', 70528, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(56, 'App\\Models\\GalleryItem', 33, '62ee2a98-caf4-42e6-ac80-db14d820b4f9', 'gallery_images', '09-casement-window', '09-casement-window.jpg', 'image/jpeg', 'public', 'public', 106305, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(57, 'App\\Models\\GalleryItem', 34, '61774c82-e7bf-48c4-a1b2-ddab8355d7b7', 'gallery_images', '11-led-pergola', '11-led-pergola.jpg', 'image/jpeg', 'public', 'public', 71406, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(58, 'App\\Models\\GalleryItem', 35, '120deb9b-0e41-4e77-8233-b46331d9aa8e', 'gallery_images', '01-pergola', '01-pergola.jpg', 'image/jpeg', 'public', 'public', 113751, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(59, 'App\\Models\\GalleryItem', 36, '0900ff10-c74f-4738-92c6-abcab006419d', 'gallery_images', '03-sliding-glass-wall', '03-sliding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 67490, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(60, 'App\\Models\\GalleryItem', 37, '36ea4507-48e4-4854-a0d2-eeb217f0f71d', 'gallery_images', '10-winter-garden-compact', '10-winter-garden-compact.jpg', 'image/jpeg', 'public', 'public', 146433, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(61, 'App\\Models\\GalleryItem', 38, '8a58f65c-87e6-43dd-94c3-c396862bf19d', 'gallery_images', '12-compact-shutter', '12-compact-shutter.jpg', 'image/jpeg', 'public', 'public', 82024, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(62, 'App\\Models\\GalleryItem', 39, '9184c424-69ec-4acd-a14d-fbfabb2b0720', 'gallery_images', '02-roller-shutter', '02-roller-shutter.jpg', 'image/jpeg', 'public', 'public', 70528, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(63, 'App\\Models\\GalleryItem', 40, 'f2bf902f-d334-40c3-9a08-838cc3f9ea27', 'gallery_images', '04-aluminium-door', '04-aluminium-door.jpg', 'image/jpeg', 'public', 'public', 101940, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(64, 'App\\Models\\GalleryItem', 41, 'a2971896-be66-4341-a2fc-780fa480b28b', 'gallery_images', '11-led-pergola', '11-led-pergola.jpg', 'image/jpeg', 'public', 'public', 71406, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(65, 'App\\Models\\GalleryItem', 42, 'bda6439a-f1d6-41ca-b089-d496c289251b', 'gallery_images', '01-pergola', '01-pergola.jpg', 'image/jpeg', 'public', 'public', 113751, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(66, 'App\\Models\\GalleryItem', 43, '386440f6-b417-475b-b6b3-7b2f6f5a56a7', 'gallery_images', '03-sliding-glass-wall', '03-sliding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 67490, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(67, 'App\\Models\\GalleryItem', 44, '69aaa4e4-b6be-490b-a8ab-6c907635f44e', 'gallery_images', '05-sliding-door', '05-sliding-door.jpg', 'image/jpeg', 'public', 'public', 68893, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(68, 'App\\Models\\GalleryItem', 45, '659fb562-8557-4009-ba67-616263b74ebb', 'gallery_images', '12-compact-shutter', '12-compact-shutter.jpg', 'image/jpeg', 'public', 'public', 82024, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(69, 'App\\Models\\GalleryItem', 46, '592d443e-e776-47e7-a68f-d16074f8b98c', 'gallery_images', '02-roller-shutter', '02-roller-shutter.jpg', 'image/jpeg', 'public', 'public', 70528, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(70, 'App\\Models\\GalleryItem', 47, 'f7320dd6-968a-47f9-ae54-b03eef828964', 'gallery_images', '04-aluminium-door', '04-aluminium-door.jpg', 'image/jpeg', 'public', 'public', 101940, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(71, 'App\\Models\\GalleryItem', 48, '3c839910-feab-4669-af5b-e91f2c81313e', 'gallery_images', '06-winter-garden', '06-winter-garden.jpg', 'image/jpeg', 'public', 'public', 99247, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(72, 'App\\Models\\GalleryItem', 49, '4098f99f-d387-4ea0-b9e4-3380f885bebb', 'gallery_images', '01-pergola', '01-pergola.jpg', 'image/jpeg', 'public', 'public', 113751, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(73, 'App\\Models\\GalleryItem', 50, '69406c71-ce99-4969-84fa-a23abf39413b', 'gallery_images', '03-sliding-glass-wall', '03-sliding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 67490, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(74, 'App\\Models\\GalleryItem', 51, '245f817d-33b6-49f6-98ad-a082602526a2', 'gallery_images', '05-sliding-door', '05-sliding-door.jpg', 'image/jpeg', 'public', 'public', 68893, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(75, 'App\\Models\\GalleryItem', 52, '6b8c40a1-32a3-4370-8c62-8a8772671f71', 'gallery_images', '07-security-shutter', '07-security-shutter.jpg', 'image/jpeg', 'public', 'public', 91335, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(76, 'App\\Models\\GalleryItem', 53, '831811e4-d70f-45e7-ae91-2391cbef2420', 'gallery_images', '02-roller-shutter', '02-roller-shutter.jpg', 'image/jpeg', 'public', 'public', 70528, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(77, 'App\\Models\\GalleryItem', 54, '665f04c2-f403-47f9-8554-c69403901376', 'gallery_images', '04-aluminium-door', '04-aluminium-door.jpg', 'image/jpeg', 'public', 'public', 101940, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(78, 'App\\Models\\GalleryItem', 55, '29d2b510-91fc-45bf-882a-0cc7c6724e1f', 'gallery_images', '06-winter-garden', '06-winter-garden.jpg', 'image/jpeg', 'public', 'public', 99247, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(79, 'App\\Models\\GalleryItem', 56, '86c3ede9-89d1-44ae-96ac-bd1677532adb', 'gallery_images', '08-folding-glass-wall', '08-folding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 60989, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(80, 'App\\Models\\GalleryItem', 57, '72b55f8c-c2ef-499a-a779-956da667bc97', 'gallery_images', '03-sliding-glass-wall', '03-sliding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 67490, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(81, 'App\\Models\\GalleryItem', 58, 'ea420526-a8ca-4d02-9c96-3e56bf4f97d4', 'gallery_images', '05-sliding-door', '05-sliding-door.jpg', 'image/jpeg', 'public', 'public', 68893, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(82, 'App\\Models\\GalleryItem', 59, '4bb0b83c-d6be-4d75-94a9-07f27be2f458', 'gallery_images', '07-security-shutter', '07-security-shutter.jpg', 'image/jpeg', 'public', 'public', 91335, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(83, 'App\\Models\\GalleryItem', 60, 'f93c297c-fac9-4781-9598-48e5d570c959', 'gallery_images', '09-casement-window', '09-casement-window.jpg', 'image/jpeg', 'public', 'public', 106305, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(84, 'App\\Models\\GalleryItem', 61, 'c8f5e72a-203d-4100-9d5b-ee3058be6b3d', 'gallery_images', '04-aluminium-door', '04-aluminium-door.jpg', 'image/jpeg', 'public', 'public', 101940, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(85, 'App\\Models\\GalleryItem', 62, 'f6476af5-9d14-46c0-b939-4e95b4dd269d', 'gallery_images', '06-winter-garden', '06-winter-garden.jpg', 'image/jpeg', 'public', 'public', 99247, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(86, 'App\\Models\\GalleryItem', 63, '7c660bff-502b-47c8-a584-9337b4e7dbde', 'gallery_images', '08-folding-glass-wall', '08-folding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 60989, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(87, 'App\\Models\\GalleryItem', 64, '51e99f97-d161-4e71-81ba-a667d82810c1', 'gallery_images', '10-winter-garden-compact', '10-winter-garden-compact.jpg', 'image/jpeg', 'public', 'public', 146433, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(88, 'App\\Models\\GalleryItem', 65, '1c3195bf-d833-4ab4-b363-d7f07e27d73c', 'gallery_images', '05-sliding-door', '05-sliding-door.jpg', 'image/jpeg', 'public', 'public', 68893, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(89, 'App\\Models\\GalleryItem', 66, '0c24a015-3e56-4b85-95b7-3742838ed2c2', 'gallery_images', '07-security-shutter', '07-security-shutter.jpg', 'image/jpeg', 'public', 'public', 91335, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(90, 'App\\Models\\GalleryItem', 67, '7812d59d-65e5-42d1-acd3-154f79f70245', 'gallery_images', '09-casement-window', '09-casement-window.jpg', 'image/jpeg', 'public', 'public', 106305, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(91, 'App\\Models\\GalleryItem', 68, 'e348942e-6aa0-4cff-adf8-ca0705f9767d', 'gallery_images', '11-led-pergola', '11-led-pergola.jpg', 'image/jpeg', 'public', 'public', 71406, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(92, 'App\\Models\\GalleryItem', 69, '47d02063-1e34-4801-b1ce-69ca4c3a6005', 'gallery_images', '06-winter-garden', '06-winter-garden.jpg', 'image/jpeg', 'public', 'public', 99247, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(93, 'App\\Models\\GalleryItem', 70, '3f28ddfe-fcfb-47d1-9e2e-54193e4227ac', 'gallery_images', '08-folding-glass-wall', '08-folding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 60989, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(94, 'App\\Models\\GalleryItem', 71, '852bcbc0-af82-47ab-b6b8-35daab7e55ea', 'gallery_images', '10-winter-garden-compact', '10-winter-garden-compact.jpg', 'image/jpeg', 'public', 'public', 146433, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(95, 'App\\Models\\GalleryItem', 72, '90361a7a-9c3a-4f89-bed7-8a19601800ba', 'gallery_images', '12-compact-shutter', '12-compact-shutter.jpg', 'image/jpeg', 'public', 'public', 82024, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:15', '2026-07-31 08:45:15'),
(96, 'App\\Models\\GalleryItem', 73, 'e14fe887-64ec-409c-8d28-f565da0ee2fb', 'gallery_images', '07-security-shutter', '07-security-shutter.jpg', 'image/jpeg', 'public', 'public', 91335, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:16', '2026-07-31 08:45:16'),
(97, 'App\\Models\\GalleryItem', 74, '5401cd2a-e1b9-45ee-93ca-ccd77ea37196', 'gallery_images', '09-casement-window', '09-casement-window.jpg', 'image/jpeg', 'public', 'public', 106305, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:16', '2026-07-31 08:45:16'),
(98, 'App\\Models\\GalleryItem', 75, '94e25c61-748d-4f8b-96c2-2d2215cf219a', 'gallery_images', '11-led-pergola', '11-led-pergola.jpg', 'image/jpeg', 'public', 'public', 71406, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:16', '2026-07-31 08:45:16'),
(99, 'App\\Models\\GalleryItem', 76, '4f40252d-e8be-4ef1-a1c9-8823ab7ad375', 'gallery_images', '01-pergola', '01-pergola.jpg', 'image/jpeg', 'public', 'public', 113751, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:16', '2026-07-31 08:45:16'),
(100, 'App\\Models\\GalleryItem', 77, 'b3b1067f-ac64-4cfd-9d99-ec039dce6158', 'gallery_images', '08-folding-glass-wall', '08-folding-glass-wall.jpg', 'image/jpeg', 'public', 'public', 60989, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:16', '2026-07-31 08:45:16'),
(101, 'App\\Models\\GalleryItem', 78, '016fd271-67ca-4640-b01f-44544a9a207c', 'gallery_images', '10-winter-garden-compact', '10-winter-garden-compact.jpg', 'image/jpeg', 'public', 'public', 146433, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:16', '2026-07-31 08:45:16'),
(102, 'App\\Models\\GalleryItem', 79, 'ab4db0ac-efcc-4a27-845d-888163c4891d', 'gallery_images', '12-compact-shutter', '12-compact-shutter.jpg', 'image/jpeg', 'public', 'public', 82024, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:16', '2026-07-31 08:45:16'),
(103, 'App\\Models\\GalleryItem', 80, 'f4a0c8f1-4461-4c4e-84a8-4fdd42e8438b', 'gallery_images', '02-roller-shutter', '02-roller-shutter.jpg', 'image/jpeg', 'public', 'public', 70528, '[]', '[]', '[]', '[]', 1, '2026-07-31 08:45:16', '2026-07-31 08:45:16'),
(109, 'App\\Models\\HeroSlider', 3, '94dcffce-61e6-4c9b-961c-abe407e811f1', 'hero_images', 'hero 2', '01KZ41568K4S4A5QAW4S6D8EKS.png', 'image/png', 'public', 'public', 3944905, '[]', '[]', '[]', '[]', 1, '2026-08-03 16:41:29', '2026-08-03 16:41:29'),
(114, 'App\\Models\\HeroSlider', 4, 'b5a24696-ee9d-4b17-b130-724259aa0d1e', 'hero_images', 'pergola', '01KZ48F59GP319HSJ52QYG2CM7.jpeg', 'image/jpeg', 'public', 'public', 3229536, '[]', '[]', '[]', '[]', 1, '2026-08-03 18:49:16', '2026-08-03 18:49:16'),
(117, 'App\\Models\\HeroSlider', 2, '20e1e66f-e3c7-4754-a34a-68291ead611e', 'hero_images', 'Gemini_Generated_Image_x6kacdx6kacdx6ka', '01KZ48M7XKCH8JP1TJZ1GC5FTB.png', 'image/png', 'public', 'public', 5912186, '[]', '[]', '[]', '[]', 1, '2026-08-03 18:52:03', '2026-08-03 18:52:03'),
(125, 'App\\Models\\Project', 10, '2e489385-cf58-468c-b49a-9aa3e7fa322f', 'default', '202608030118', '01KZBE94RCTBW9N6118Q2696QM.jpeg', 'image/jpeg', 'public', 'public', 2556478, '[]', '[]', '[]', '[]', 1, '2026-08-06 13:45:31', '2026-08-06 13:45:31'),
(126, 'App\\Models\\Project', 10, '36d7e535-ae03-4044-8920-e48c90f52236', 'default', '2', '01KZBE94S9NARGAKNW48ZG1GNK.webp', 'image/webp', 'public', 'public', 140324, '[]', '[]', '[]', '[]', 2, '2026-08-06 13:45:31', '2026-08-06 13:45:31'),
(127, 'App\\Models\\Project', 10, '54e6b33c-25d5-4573-a4de-9782c61fd5aa', 'default', '1', '01KZBE94SF9PEZ09QDNP8BCHP4.webp', 'image/webp', 'public', 'public', 131968, '[]', '[]', '[]', '[]', 3, '2026-08-06 13:45:31', '2026-08-06 13:45:31'),
(128, 'App\\Models\\Project', 10, '07806828-3d0d-46c7-a8c2-175529cd1bfb', 'default', '3', '01KZBE94SMQWWVE9P7GJNX5VTF.webp', 'image/webp', 'public', 'public', 114118, '[]', '[]', '[]', '[]', 4, '2026-08-06 13:45:31', '2026-08-06 13:45:31'),
(129, 'App\\Models\\Project', 10, 'b1baed78-b97f-4cb4-a65a-cae5804c5c0b', 'default', '4', '01KZBE94SRT6JKTWVWJ7WQP67V.webp', 'image/webp', 'public', 'public', 148918, '[]', '[]', '[]', '[]', 5, '2026-08-06 13:45:31', '2026-08-06 13:45:31'),
(130, 'App\\Models\\Project', 10, 'cdce2a52-e469-454e-8f38-eda76c35337e', 'default', '5', '01KZBE94SW8NP7V31BFR47PBEB.webp', 'image/webp', 'public', 'public', 186742, '[]', '[]', '[]', '[]', 6, '2026-08-06 13:45:31', '2026-08-06 13:45:31'),
(131, 'App\\Models\\Project', 10, 'dccd0d41-b1e2-4f95-9647-71675fed2b4a', 'default', '6', '01KZBE94T1GMC97CT1T623SPG2.webp', 'image/webp', 'public', 'public', 164288, '[]', '[]', '[]', '[]', 7, '2026-08-06 13:45:31', '2026-08-06 13:45:31'),
(137, 'App\\Models\\Product', 1, '735443e4-4edc-4749-9139-49dabebcaf9e', 'default', 'IMG-20260511-WA0014 (2)', '01KZBFT8M8XPG2MF6G9JJ4XVCS.jpg', 'image/jpeg', 'public', 'public', 371862, '[]', '[]', '[]', '[]', 3, '2026-08-06 14:12:21', '2026-08-06 14:12:21'),
(146, 'App\\Models\\HeroSlider', 1, '432d6f64-3d8e-4420-8a77-d187b34f6f07', 'hero_videos', 'Hero', '01KZGPFDKXCJ2ZC50ZVAV75TT7.mp4', 'video/mp4', 'public', 'public', 9398972, '[]', '[]', '[]', '[]', 2, '2026-08-08 14:44:58', '2026-08-08 14:44:58'),
(154, 'App\\Models\\Project', 6, 'd436c9c2-a11a-4786-8f5e-a82db93ee6f6', 'default', 'AA02132', '01M0GHZDX3QDMZZMXN85VRQ87P.jpeg', 'image/jpeg', 'public', 'public', 1479437, '[]', '[]', '[]', '[]', 1, '2026-08-20 23:42:01', '2026-08-20 23:42:01'),
(155, 'App\\Models\\Product', 3, '4a09843e-1c00-47b5-afa3-ef8c98685882', 'default', 'AA02157', '01M0K32RZQQZCPEZBP0FYC43A4.webp', 'image/webp', 'public', 'public', 2622458, '[]', '[]', '[]', '[]', 3, '2026-08-21 23:19:26', '2026-08-21 23:19:26'),
(157, 'App\\Models\\Product', 12, '680a81fb-9428-458c-98e7-d251911eecc5', 'default', 'AA02190', '01M1F5WQRSHTK63B00Y091JRZC.jpg', 'image/jpeg', 'public', 'public', 829615, '[]', '[]', '[]', '[]', 3, '2026-09-01 21:07:18', '2026-09-01 21:07:18'),
(158, 'App\\Models\\Product', 12, '9d5a052d-7dd3-4518-99ee-2719fd674b69', 'default', 'AA02191', '01M1F5WQSXSCNHTC63KTJT735E.jpg', 'image/jpeg', 'public', 'public', 3373815, '[]', '[]', '[]', '[]', 4, '2026-09-01 21:07:18', '2026-09-01 21:07:18'),
(159, 'App\\Models\\Product', 12, 'bd443360-b97a-4cd8-aaf8-19aa7d532848', 'default', 'AA02192', '01M1F5WQTHW43TG8EKASWKC2D1.jpg', 'image/jpeg', 'public', 'public', 3213780, '[]', '[]', '[]', '[]', 5, '2026-09-01 21:07:18', '2026-09-01 21:07:18'),
(160, 'App\\Models\\Product', 12, '718079a4-4bd0-47fb-8c2d-101efcf88728', 'default', 'AA02193', '01M1F5WQV3NJGMRJJR47FHTRX7.jpg', 'image/jpeg', 'public', 'public', 3415329, '[]', '[]', '[]', '[]', 6, '2026-09-01 21:07:18', '2026-09-01 21:07:18'),
(161, 'App\\Models\\Project', 1, '62032e83-c4c3-4a08-b671-8774f72f11a4', 'default', '1', '01M1FWWJ32RYMXMYG6K6G220BV.webp', 'image/webp', 'public', 'public', 131968, '[]', '[]', '[]', '[]', 1, '2026-09-02 03:49:09', '2026-09-02 03:49:09'),
(162, 'App\\Models\\Project', 1, '9c448a4f-52f1-4472-9cfc-b99b8e588e6d', 'default', '2', '01M1FWWJ3P886QGJAG4GC1BCNN.webp', 'image/webp', 'public', 'public', 140324, '[]', '[]', '[]', '[]', 2, '2026-09-02 03:49:09', '2026-09-02 03:49:09'),
(163, 'App\\Models\\Project', 1, 'b38054e7-4cb8-428b-b33b-77da299c1daf', 'default', '3', '01M1FWWJ3T9KB8YPFC1EGPN10J.webp', 'image/webp', 'public', 'public', 114118, '[]', '[]', '[]', '[]', 3, '2026-09-02 03:49:09', '2026-09-02 03:49:09'),
(164, 'App\\Models\\Project', 1, '7fdf59bc-7732-462f-a9df-bfa1f3c4bcbc', 'default', '4', '01M1FWWJ3Y6WXFYR0784G69J8S.webp', 'image/webp', 'public', 'public', 148918, '[]', '[]', '[]', '[]', 4, '2026-09-02 03:49:09', '2026-09-02 03:49:09'),
(165, 'App\\Models\\Project', 1, '1f25c642-53f1-42de-b81d-bd3a671047cc', 'default', '5', '01M1FWWJ41PXGPSFRSAPBYW1P1.webp', 'image/webp', 'public', 'public', 186742, '[]', '[]', '[]', '[]', 5, '2026-09-02 03:49:09', '2026-09-02 03:49:09'),
(166, 'App\\Models\\Project', 1, '334cbf4e-0c99-48b9-9862-85c913f69905', 'default', '6', '01M1FWWJ45JCW5NQQ11C9GW5N6.webp', 'image/webp', 'public', 'public', 164288, '[]', '[]', '[]', '[]', 6, '2026-09-02 03:49:09', '2026-09-02 03:49:09'),
(167, 'App\\Models\\GalleryItem', 81, 'e61b18b0-369a-4fa1-af63-4af991247a8c', 'default', 'AZ0043', '01M1KB82JN3X2FKFZH2HKYXS8N.png', 'image/png', 'public', 'public', 1664857, '[]', '[]', '[]', '[]', 1, '2026-09-03 11:57:50', '2026-09-03 11:57:50'),
(168, 'App\\Models\\GalleryItem', 82, 'e69e2f5e-fc27-4a05-9538-2f0e5653c2e7', 'default', 'AZ0028', '01M1KB8RQ58PBF00VMYDAN325A.png', 'image/png', 'public', 'public', 1616240, '[]', '[]', '[]', '[]', 1, '2026-09-03 11:58:12', '2026-09-03 11:58:12'),
(169, 'App\\Models\\Project', 30, '9a19c5ad-376c-428b-9929-0ab72edec7df', 'default', 'AZ0038', '01M1KCHVJSEPS6J544G6M2R42Y.png', 'image/png', 'public', 'public', 1882927, '[]', '[]', '[]', '[]', 1, '2026-09-03 12:20:39', '2026-09-03 12:20:39'),
(170, 'App\\Models\\Project', 30, '5b23ea58-eeba-4301-8e59-bcdeeb411b97', 'default', 'Quotation - S03028', '01M1KCHVK4VNSYGWVERE78ZZ1F.pdf', 'application/pdf', 'public', 'public', 77400, '[]', '[]', '[]', '[]', 2, '2026-09-03 12:20:39', '2026-09-03 12:20:39'),
(171, 'App\\Models\\GalleryItem', 83, '805c47cf-7800-468f-82e5-7cf13576f2ce', 'default', 'isowandr7016', '01M1KDSXDVBH5ZSWMGH56DF7QV.jpg', 'image/jpeg', 'public', 'public', 81705, '[]', '[]', '[]', '[]', 1, '2026-09-03 12:42:32', '2026-09-03 12:42:32'),
(172, 'App\\Models\\Project', 32, 'cdda9fce-5b5d-4fec-90a5-409056e89f49', 'project_photos', 'WhatsApp Image 2026-08-21 at 12.44.25 PM', 'WhatsApp-Image-2026-08-21-at-12.44.25-PM.jpeg', 'image/jpeg', 'public', 'public', 153091, '[]', '[]', '[]', '[]', 1, '2026-09-06 21:31:53', '2026-09-06 21:31:53'),
(173, 'App\\Models\\Project', 32, '0daa4be0-fedb-4c03-9603-a45245f05144', 'project_photos', '2025-ADS2', '2025-ADS2.png', 'image/png', 'public', 'public', 2149564, '[]', '[]', '[]', '[]', 2, '2026-09-06 21:32:01', '2026-09-06 21:32:01'),
(174, 'App\\Models\\GalleryItem', 84, 'd17aad8e-0767-48c7-b11b-9265fe918864', 'default', '2025-ADS-5', '01M1Y63MT82TF8XMEHKH1ZF8P9.png', 'image/png', 'public', 'public', 1971171, '[]', '[]', '[]', '[]', 1, '2026-09-07 16:59:41', '2026-09-07 16:59:41'),
(175, 'App\\Models\\Project', 32, '289c0a2b-3188-4f95-aa59-990bf4c07720', 'default', '2025-ADS4', '01M1Y659BAPBXFTBB3N0J34P9C.png', 'image/png', 'public', 'public', 1917209, '[]', '[]', '[]', '[]', 3, '2026-09-07 17:00:34', '2026-09-07 17:00:34'),
(176, 'App\\Models\\Project', 32, '3e8813b5-cd92-4a7c-92c1-543b7cad1a93', 'default', '2025-ADS', '01M1Y659BPGCPJ00F5D276FG32.png', 'image/png', 'public', 'public', 1842195, '[]', '[]', '[]', '[]', 4, '2026-09-07 17:00:34', '2026-09-07 17:00:34'),
(177, 'App\\Models\\Project', 34, '90e55d83-c71d-4297-8608-ef35c9b8b04f', 'project_photos', '60899', '60899.jpg', 'image/jpeg', 'public', 'public', 234905, '[]', '[]', '[]', '[]', 1, '2026-09-09 21:25:05', '2026-09-09 21:25:05'),
(178, 'App\\Models\\Project', 34, 'd1b4e505-a3bd-4286-ac2e-6e2759a0229c', 'project_photos', '75310', '75310.jpg', 'image/jpeg', 'public', 'public', 85655, '[]', '[]', '[]', '[]', 2, '2026-09-09 21:25:23', '2026-09-09 21:25:23'),
(179, 'App\\Models\\Project', 35, '51466927-df5d-4fde-bba2-e53841c78efd', 'project_photos', '2025-ADS4', '2025-ADS4.png', 'image/png', 'public', 'public', 1917209, '[]', '[]', '[]', '[]', 1, '2026-09-10 14:43:25', '2026-09-10 14:43:25'),
(180, 'App\\Models\\Project', 35, 'ada0dc5c-1d71-476e-9669-8e820c0dcb73', 'default', '2025-ADS1', '01M25NJGNKHF91C929BHAH10NH.png', 'image/png', 'public', 'public', 2633157, '[]', '[]', '[]', '[]', 2, '2026-09-10 14:44:37', '2026-09-10 14:44:37'),
(181, 'App\\Models\\Project', 35, 'd2c6fe6c-d548-47cb-ad80-1ec713853bf3', 'default', 'EG - Bestelformulieren NL', '01M25NJGP1V8YN5AAT4T41S6M6.pdf', 'application/pdf', 'public', 'public', 1276440, '[]', '[]', '[]', '[]', 3, '2026-09-10 14:44:37', '2026-09-10 14:44:37'),
(182, 'App\\Models\\GalleryItem', 85, '5ca8a6f1-24e2-4565-8333-f2248f3625a3', 'default', 'WhatsApp Image 2026-08-21 at 12.44.25 PM', '01M25NPTZZBDJWH2PEFPV48M3Z.jpeg', 'image/jpeg', 'public', 'public', 153091, '[]', '[]', '[]', '[]', 1, '2026-09-10 14:46:59', '2026-09-10 14:46:59'),
(183, 'App\\Models\\Project', 35, '6b6f9d3f-f53d-4e99-931d-81887d995b82', 'project_photos', 'WhatsApp Image 2026-09-08 at 9.40.22 AM (1)', 'WhatsApp-Image-2026-09-08-at-9.40.22-AM-(1).jpeg', 'image/jpeg', 'public', 'public', 250631, '[]', '[]', '[]', '[]', 4, '2026-09-17 07:55:42', '2026-09-17 07:55:42'),
(184, 'App\\Models\\Project', 36, '3d65b8bc-88c3-49a9-97ef-4a35a7b3cc56', 'project_photos', 'ChatGPT Image Sep 16, 2026, 09_45_19 AM', 'ChatGPT-Image-Sep-16,-2026,-09_45_19-AM.png', 'image/png', 'public', 'public', 908313, '[]', '[]', '[]', '[]', 1, '2026-09-18 18:20:54', '2026-09-18 18:20:54'),
(185, 'App\\Models\\GalleryItem', 86, '2ae109da-d36c-4a64-a573-08c49ce3e637', 'default', 'ChatGPT Image Sep 14, 2026, 01_37_13 AM', '01M2TNV2Z6C0F22CKA0Y3GGAHR.png', 'image/png', 'public', 'public', 2057124, '[]', '[]', '[]', '[]', 1, '2026-09-18 18:33:21', '2026-09-18 18:33:21'),
(190, 'App\\Models\\Product', 14, '2f90d095-ebc4-4fe1-a086-d0d593ced26c', 'default', 'WhatsApp Image 2026-05-15 at 2.49.24 PM', '01M34A5PM5NJ0Z801XVY9E10RT.jpeg', 'image/jpeg', 'public', 'public', 84168, '[]', '[]', '[]', '[]', 1, '2026-09-22 12:21:51', '2026-09-22 12:21:51'),
(191, 'App\\Models\\Product', 15, '6b534dec-b3e7-40e4-970a-db826d2b950f', 'default', 'AA0158', '01M34RE8MAVWR33ANXV2ABWD6S.png', 'image/png', 'public', 'public', 1182435, '[]', '[]', '[]', '[]', 1, '2026-09-22 16:31:11', '2026-09-22 16:31:11'),
(204, 'App\\Models\\HeroSlider', 1, 'ba34b98b-b341-4543-8d4c-c9af83b91a6e', 'hero_images', 'AA02204', '01M3BZV0WQ9YYD88NFSBJWHDMT.jpeg', 'image/jpeg', 'public', 'public', 3538081, '[]', '[]', '[]', '[]', 3, '2026-09-25 11:55:10', '2026-09-25 11:55:10');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `channel` varchar(255) DEFAULT NULL,
  `body` text NOT NULL,
  `direction` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'sent',
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `from` varchar(255) DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2022_12_14_083707_create_settings_table', 1),
(5, '2026_05_22_152544_create_telescope_entries_table', 1),
(6, '2026_05_22_152554_create_media_table', 1),
(7, '2026_05_22_152554_create_permission_tables', 1),
(8, '2026_05_22_152556_create_activity_log_table', 1),
(9, '2026_05_22_160219_create_notifications_table', 1),
(10, '2026_05_22_160403_create_customers_table', 1),
(11, '2026_05_22_160404_create_product_categories_table', 1),
(12, '2026_05_22_160405_create_products_table', 1),
(13, '2026_05_22_160406_create_quotes_table', 1),
(14, '2026_05_22_160407_create_quote_items_table', 1),
(15, '2026_05_22_160408_create_orders_table', 1),
(16, '2026_05_22_160409_create_order_items_table', 1),
(17, '2026_05_22_160410_create_appointments_table', 1),
(18, '2026_05_22_160411_create_projects_table', 1),
(19, '2026_05_22_160412_create_project_milestones_table', 1),
(20, '2026_05_22_160413_create_gallery_items_table', 1),
(21, '2026_05_22_160415_create_faqs_table', 1),
(22, '2026_05_22_160416_create_contact_messages_table', 1),
(23, '2026_05_22_160417_create_warranty_claims_table', 1),
(24, '2026_05_22_160418_create_services_table', 1),
(25, '2026_05_22_160419_create_team_members_table', 1),
(26, '2026_05_22_160420_create_testimonials_table', 1),
(27, '2026_05_22_170000_create_pages_table', 1),
(28, '2026_05_22_170001_create_newsletter_subscribers_table', 1),
(29, '2026_05_22_170002_create_coupons_table', 1),
(30, '2026_05_22_170003_create_product_reviews_table', 1),
(31, '2026_05_22_171000_add_coupon_foreign_keys', 1),
(32, '2026_05_23_160000_add_progress_priority_location_to_projects', 1),
(33, '2026_06_16_061639_add_image_columns_to_tables', 2),
(34, '2018_11_06_222923_create_transactions_table', 3),
(35, '2018_11_07_192923_create_transfers_table', 3),
(36, '2018_11_15_124230_create_wallets_table', 3),
(37, '2021_11_02_202021_update_wallets_uuid_table', 3),
(38, '2023_12_30_113122_extra_columns_removed', 3),
(39, '2023_12_30_204610_soft_delete', 3),
(40, '2024_01_24_185401_add_extra_column_in_transfer', 3),
(41, '2026_06_17_000001_create_suppliers_table', 3),
(42, '2026_06_17_000002_create_supplier_quotes_table', 3),
(43, '2026_06_17_000003_create_conversations_table', 3),
(44, '2026_06_17_000004_create_messages_table', 3),
(45, '2026_06_17_000005_create_supplier_purchase_orders_table', 3),
(46, '2026_06_17_000006_create_invoices_table', 3),
(47, '2026_06_17_000007_create_invoice_items_table', 3),
(48, '2026_06_17_000008_create_tickets_table', 3),
(49, '2026_06_17_000009_create_ticket_messages_table', 3),
(50, '2026_06_17_000010_create_measurements_table', 3),
(51, '2026_06_17_000011_add_customer_lifecycle_stages', 4),
(52, '2026_06_17_000012_create_maintenance_reports_table', 5),
(53, '2026_06_27_092042_add_scheduling_to_orders_table', 6),
(54, '2026_07_05_070230_create_hero_sliders_table', 7),
(55, '2026_07_05_071852_create_system_types_table', 8),
(56, '2026_07_05_071900_create_system_type_finishes_table', 8),
(57, '2026_07_05_071902_create_system_type_addons_table', 8),
(58, '2026_07_05_113000_add_lat_lng_to_appointments_table', 9),
(59, '2025_07_21_000001_add_socialite_fields_to_users_table', 10),
(60, '2026_07_23_000001_create_pdf_submissions_table', 11),
(61, '2026_07_23_065148_add_customer_id_and_language_to_pdf_submissions_table', 12),
(62, '2026_07_23_000001_add_workflow_fields_to_orders_table', 13),
(63, '2026_07_23_000002_add_tax_fields_to_order_items_table', 13),
(64, '2026_07_31_000001_add_media_type_to_hero_sliders_table', 14),
(65, '2026_07_31_000002_add_product_id_to_gallery_items_table', 15),
(66, '2026_07_31_000010_create_form_definitions_table', 16),
(67, '2026_07_31_000011_create_form_fields_table', 16),
(68, '2026_07_31_000012_add_status_to_pdf_submissions_table', 16),
(69, '2026_07_31_000013_add_faqs_and_success_stories_to_products_table', 17),
(70, '2026_07_31_000014_add_project_details_columns', 18),
(71, '2026_07_31_000015_create_project_tracking_tables', 19),
(72, '2026_07_31_000016_add_customer_board_fields', 20),
(73, '2026_07_31_000017_add_channel_fields_to_messages_table', 21),
(74, '2026_07_31_000018_add_read_at_to_contact_messages_table', 22),
(75, '2026_08_17_000001_create_configurator_groups_table', 23),
(76, '2026_08_17_000002_create_configurator_options_table', 23),
(77, '2026_08_17_000003_create_configurator_pricing_table', 23),
(78, '2026_08_17_000004_create_configurator_settings_table', 23),
(79, '2026_09_04_000001_add_quote_lifecycle_columns_to_quotes_table', 23),
(80, '2026_09_04_165216_add_quote_id_to_projects_table', 23),
(81, '2026_09_04_183341_make_company_name_nullable_in_customers_table', 23),
(82, '2026_09_04_183921_add_title_and_start_time_to_appointments_table', 23),
(83, '2026_09_04_190000_add_avatar_to_customers_table', 23);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3),
(4, 'App\\Models\\User', 4),
(5, 'App\\Models\\User', 5),
(6, 'App\\Models\\User', 6),
(7, 'App\\Models\\User', 7),
(6, 'App\\Models\\User', 8),
(6, 'App\\Models\\User', 9),
(6, 'App\\Models\\User', 10),
(6, 'App\\Models\\User', 11);

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `locale` varchar(5) NOT NULL DEFAULT 'en',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `subscribed_at` timestamp NULL DEFAULT NULL,
  `unsubscribed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `name`, `locale`, `is_active`, `subscribed_at`, `unsubscribed_at`, `created_at`, `updated_at`) VALUES
(1, 'info@archdaily.com', 'ArchDaily', 'en', 1, '2025-08-26 03:20:51', NULL, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(2, 'contact@architectenweb.nl', 'Architectenweb', 'nl', 1, '2026-02-16 04:20:51', NULL, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(3, 'info@constructionweek.com', 'Construction Week', 'en', 1, '2025-12-11 04:20:51', NULL, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(4, 'info@byggindustrin.se', 'Byggindustrin', 'sv', 1, '2026-04-14 04:20:51', NULL, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(5, 'contact@batiment.fr', 'Le Bâtiment', 'fr', 1, '2025-12-13 04:20:51', NULL, '2026-05-23 03:20:51', '2026-05-23 03:20:51');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('010b2437-dd6e-4e84-93c5-99dfdb6712d6', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 9, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0040 is now Active.\",\"quote_id\":40,\"quote_number\":\"Q-20260909-0040\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"3388.00\"}', NULL, '2026-09-09 20:05:40', '2026-09-09 20:05:40'),
('06abc80d-3de8-4034-84ec-2b951985b2fc', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\User', 2, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0039 is now Completed.\",\"quote_id\":39,\"quote_number\":\"Q-20260909-0039\",\"old_status\":\"active\",\"new_status\":\"completed\",\"total\":\"3630.00\"}', NULL, '2026-09-09 19:39:17', '2026-09-09 19:39:17'),
('0ffe124a-3067-40bc-bec5-0b04bd46446f', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\User', 2, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0041 is now Active.\",\"quote_id\":41,\"quote_number\":\"Q-20260909-0041\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"18876.00\"}', NULL, '2026-09-09 21:20:16', '2026-09-09 21:20:16'),
('111df28c-110b-448d-b3f7-49c5d1e76b5c', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260909-0041\",\"message\":\"Anas heeft een offerte aangevraagd (\\u20ac18,876.00).\"}', NULL, '2026-09-09 21:18:06', '2026-09-09 21:18:06'),
('13fc5af1-f1fe-4073-9a09-27efc583845b', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"\\u062a\\u0630\\u0643\\u0631\\u0629 \\u062f\\u0639\\u0645 \\u062c\\u062f\\u064a\\u062f\\u0629: \",\"message\":\"\\u062a\\u0645 \\u0641\\u062a\\u062d \\u062a\\u0630\\u0643\\u0631\\u0629 \\u062c\\u062f\\u064a\\u062f\\u0629 \\u0628\\u0627\\u0644\\u0623\\u0648\\u0644\\u0648\\u064a\\u0629: low. \\u064a\\u0631\\u062c\\u0649 \\u0645\\u0631\\u0627\\u062c\\u0639\\u0629 \\u0627\\u0644\\u062a\\u0641\\u0627\\u0635\\u064a\\u0644.\"}', NULL, '2026-06-17 10:40:06', '2026-06-17 10:40:06'),
('1f502846-33be-4fc7-b3d4-4a182ec4ce59', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260916-0106\",\"message\":\"ahmed eltaroun heeft een offerte aangevraagd (\\u20ac3,388.00).\"}', NULL, '2026-09-16 16:32:22', '2026-09-16 16:32:22'),
('21168ce9-bed0-4bdb-bb81-4152d8273708', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 23, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0034 is now Active.\",\"quote_id\":37,\"quote_number\":\"Q-20260909-0034\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"5324.00\"}', '2026-09-09 13:10:47', '2026-09-09 13:09:26', '2026-09-09 13:10:47'),
('22b8cac1-87bf-4e9b-87d1-397a1d9fb2d8', 'App\\Notifications\\CustomerNoticeNotification', 'App\\Models\\Customer', 23, '{\"title\":\"Project Created\",\"message\":\"A new project \\\"Custom Veranda\\\" was created from your quote Q-20260909-0041.\",\"type\":\"project\",\"url\":\"https:\\/\\/orangered-ibis-253857.hostingersite.com\\/customer\\/projects\"}', '2026-09-10 13:01:20', '2026-09-09 21:22:36', '2026-09-10 13:01:20'),
('246268a1-47da-4dc5-a9d4-02bb9e166399', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 9, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0039 is now Active.\",\"quote_id\":39,\"quote_number\":\"Q-20260909-0039\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"3630.00\"}', '2026-09-09 19:39:03', '2026-09-09 19:38:33', '2026-09-09 19:39:03'),
('246620e8-7192-4370-829f-df7cc0b05443', 'App\\Notifications\\CustomerNoticeNotification', 'App\\Models\\Customer', 9, '{\"title\":\"Project Created\",\"message\":\"A new project \\\"Custom Veranda\\\" was created from your quote Q-20260909-0039.\",\"type\":\"project\",\"url\":\"https:\\/\\/orangered-ibis-253857.hostingersite.com\\/customer\\/projects\"}', NULL, '2026-09-09 19:40:37', '2026-09-09 19:40:37'),
('29e02c85-bc9d-4bb0-8f4e-53eddd687646', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260908-0033\",\"message\":\"ahmed eltaroun heeft een offerte aangevraagd (\\u20ac3,630.00).\"}', NULL, '2026-09-08 18:03:55', '2026-09-08 18:03:55'),
('3179ec42-6091-47dd-946f-4ed37a915162', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 9, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260918-0108 is now Active.\",\"quote_id\":108,\"quote_number\":\"Q-20260918-0108\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"8530.50\"}', NULL, '2026-09-18 18:06:31', '2026-09-18 18:06:31'),
('3443aabb-8d7c-4139-a52b-298db7ce1401', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260918-0108\",\"message\":\"ahmed eltaroun heeft een offerte aangevraagd (\\u20ac8,530.50).\"}', NULL, '2026-09-18 17:58:14', '2026-09-18 17:58:14'),
('34a13706-5ed5-4323-bd6e-9917a0b5b867', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\User', 2, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0039 is now Active.\",\"quote_id\":39,\"quote_number\":\"Q-20260909-0039\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"3630.00\"}', NULL, '2026-09-09 19:38:34', '2026-09-09 19:38:34'),
('35f8b122-ea05-4ead-9e19-53a70211032a', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 23, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0041 is now Active.\",\"quote_id\":41,\"quote_number\":\"Q-20260909-0041\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"18876.00\"}', '2026-09-10 13:01:21', '2026-09-09 21:20:15', '2026-09-10 13:01:21'),
('36665805-b97b-4ac0-b678-2984362e288a', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 24, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260906-0032 is now Active.\",\"quote_id\":32,\"quote_number\":\"Q-20260906-0032\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"11858.00\"}', NULL, '2026-09-08 18:09:14', '2026-09-08 18:09:14'),
('369b3709-d356-4e25-bbcb-60b0f7829358', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260909-0034\",\"message\":\"Anas heeft een offerte aangevraagd (\\u20ac5,324.00).\"}', NULL, '2026-09-09 13:08:25', '2026-09-09 13:08:25'),
('3ca080ba-fcac-44b9-ae66-0c9b0b427ffc', 'App\\Notifications\\CustomerNoticeNotification', 'App\\Models\\Customer', 23, '{\"title\":\"Appointment Scheduled\",\"message\":\"Your Survey appointment is scheduled for 26 Sep 2026, 14:48.\",\"type\":\"appointment\",\"url\":\"https:\\/\\/orangered-ibis-253857.hostingersite.com\\/customer\\/appointments\"}', '2026-09-10 15:13:52', '2026-09-10 14:48:32', '2026-09-10 15:13:52'),
('417f3cd7-b699-4536-8259-96063ffe2ee0', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\User', 2, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260918-0108 is now Active.\",\"quote_id\":108,\"quote_number\":\"Q-20260918-0108\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"8530.50\"}', NULL, '2026-09-18 18:06:31', '2026-09-18 18:06:31'),
('46f14004-2908-46e9-9d30-253271ac23e2', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260911-0102\",\"message\":\"Anas Abojamil heeft een offerte aangevraagd (\\u20ac3,388.00).\"}', NULL, '2026-09-11 23:52:49', '2026-09-11 23:52:49'),
('47b76462-1eb2-4e93-9906-75a6028eff41', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 9, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0039 is now Completed.\",\"quote_id\":39,\"quote_number\":\"Q-20260909-0039\",\"old_status\":\"active\",\"new_status\":\"completed\",\"total\":\"3630.00\"}', NULL, '2026-09-09 19:39:16', '2026-09-09 19:39:16'),
('484e3bb0-79a5-4be7-984e-654a32f0fa47', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 23, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260908-0034 is now Active.\",\"quote_id\":34,\"quote_number\":\"Q-20260908-0034\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"5082.00\"}', '2026-09-08 23:51:09', '2026-09-08 23:50:21', '2026-09-08 23:51:09'),
('4b1b881a-4626-4a19-abed-c84cc9c3fdf0', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\User', 2, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260908-0034 is now Active.\",\"quote_id\":34,\"quote_number\":\"Q-20260908-0034\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"5082.00\"}', NULL, '2026-09-08 23:50:21', '2026-09-08 23:50:21'),
('4be97a4f-d0a6-49a4-91f8-5b8efc118dc8', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260910-0042\",\"message\":\"Anas Abojamil heeft een offerte aangevraagd (\\u20ac13,068.00).\"}', NULL, '2026-09-10 13:04:18', '2026-09-10 13:04:18'),
('5829b5e4-7a9b-427a-97b8-bc493831c28a', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"New Quote Request Q-20260920-0109\",\"message\":\"ahmed eltaroun requested a quote (\\u20ac9,982.50).\",\"url\":\"https:\\/\\/orangered-ibis-253857.hostingersite.com\\/admin\\/quotes\\/109\",\"icon\":\"heroicon-o-bell\",\"iconColor\":\"warning\",\"status\":\"warning\",\"format\":\"filament\",\"body\":\"ahmed eltaroun requested a quote (\\u20ac9,982.50).\",\"color\":null,\"duration\":null,\"actions\":[]}', NULL, '2026-09-20 18:18:02', '2026-09-20 18:18:02'),
('59bbe44e-181f-4396-a27e-ae4fa45135d2', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\User', 2, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0040 is now Active.\",\"quote_id\":40,\"quote_number\":\"Q-20260909-0040\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"3388.00\"}', NULL, '2026-09-09 20:05:41', '2026-09-09 20:05:41'),
('5f0d46de-c9a5-4a9d-8a76-eb5b5af98040', 'App\\Notifications\\CustomerNoticeNotification', 'App\\Models\\Customer', 9, '{\"title\":\"Invoice Created\",\"message\":\"An invoice INV-20260919-0004 for 3630.00 EUR is now available.\",\"type\":\"invoice\",\"url\":\"https:\\/\\/orangered-ibis-253857.hostingersite.com\\/customer\\/invoices\"}', NULL, '2026-09-19 13:48:53', '2026-09-19 13:48:53'),
('618c2f08-b05e-443c-8178-54c4a06e71f8', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 23, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260908-0034 is now Completed.\",\"quote_id\":34,\"quote_number\":\"Q-20260908-0034\",\"old_status\":\"active\",\"new_status\":\"completed\",\"total\":\"5082.00\"}', '2026-09-09 00:05:23', '2026-09-08 23:51:26', '2026-09-09 00:05:23'),
('662431af-4163-4851-9eb0-8bedb7e864e4', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 23, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0041 is now Completed.\",\"quote_id\":41,\"quote_number\":\"Q-20260909-0041\",\"old_status\":\"active\",\"new_status\":\"completed\",\"total\":\"18876.00\"}', '2026-09-10 13:01:21', '2026-09-09 21:21:26', '2026-09-10 13:01:21'),
('66ac9e14-faf7-4da3-b7e0-1f94d833a76c', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260918-0107\",\"message\":\"ahmed eltaroun heeft een offerte aangevraagd (\\u20ac8,530.50).\"}', NULL, '2026-09-18 17:58:10', '2026-09-18 17:58:10'),
('66b616e5-5547-461b-85ba-2ab7be774dc5', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260916-0104\",\"message\":\"ahmed eltaroun heeft een offerte aangevraagd (\\u20ac3,388.00).\"}', NULL, '2026-09-16 13:10:37', '2026-09-16 13:10:37'),
('6e1240e8-05c9-42eb-a40a-bec7d621737e', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"\\u062a\\u0630\\u0643\\u0631\\u0629 \\u062f\\u0639\\u0645 \\u062c\\u062f\\u064a\\u062f\\u0629 TKT-00005\",\"message\":\"\\u0641\\u062a\\u062d Anas \\u0627\\u0644\\u062a\\u0630\\u0643\\u0631\\u0629 \\\"\\u0627\\u0633\\u062a\\u0641\\u0633\\u0627\\u0631 \\u0639\\u0646 \\u0637\\u0644\\u0628 \\/ \\u062a\\u0633\\u0644\\u064a\\u0645\\\" (\\u0627\\u0644\\u0623\\u0648\\u0644\\u0648\\u064a\\u0629: urgent).\"}', NULL, '2026-09-10 15:44:38', '2026-09-10 15:44:38'),
('6f145b8b-7667-44af-90b8-c140104bd1ec', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260909-0036\",\"message\":\"Anas heeft een offerte aangevraagd (\\u20ac17,303.00).\"}', NULL, '2026-09-09 00:04:55', '2026-09-09 00:04:55'),
('7a4cde5e-d12b-4890-ae2f-37448517aebd', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 23, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260906-0031 is now Completed.\",\"quote_id\":31,\"quote_number\":\"Q-20260906-0031\",\"old_status\":\"active\",\"new_status\":\"completed\",\"total\":\"18936.50\"}', '2026-09-08 23:48:03', '2026-09-08 23:46:52', '2026-09-08 23:48:03'),
('82d6e4ab-6719-48bd-8406-455382760719', 'App\\Notifications\\CustomerNoticeNotification', 'App\\Models\\Customer', 25, '{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u0627\\u0644\\u0645\\u0631\\u062d\\u0644\\u0629\",\"message\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u0645\\u0631\\u062d\\u0644\\u0629 \\u0645\\u0634\\u0631\\u0648\\u0639\\u0643 \\u0625\\u0644\\u0649 \\\"lead\\\".\",\"type\":\"project\",\"url\":null}', NULL, '2026-09-25 14:19:47', '2026-09-25 14:19:47'),
('88cc97a3-a520-4834-a946-a924448c0b46', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 23, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260906-0031 is now Active.\",\"quote_id\":31,\"quote_number\":\"Q-20260906-0031\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"18936.50\"}', '2026-09-08 23:48:07', '2026-09-08 18:10:12', '2026-09-08 23:48:07'),
('90eac8aa-5c22-49f0-8590-43f931121cda', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 9, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260908-0033 is now Completed.\",\"quote_id\":33,\"quote_number\":\"Q-20260908-0033\",\"old_status\":\"active\",\"new_status\":\"completed\",\"total\":\"3630.00\"}', NULL, '2026-09-08 18:10:58', '2026-09-08 18:10:58'),
('9943a283-2483-4f0f-bde7-3e2c6289d51f', 'App\\Notifications\\CustomerNoticeNotification', 'App\\Models\\Customer', 24, '{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u0627\\u0644\\u0645\\u0631\\u062d\\u0644\\u0629\",\"message\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u0645\\u0631\\u062d\\u0644\\u0629 \\u0645\\u0634\\u0631\\u0648\\u0639\\u0643 \\u0625\\u0644\\u0649 \\\"contacted\\\".\",\"type\":\"project\",\"url\":null}', NULL, '2026-09-25 14:42:17', '2026-09-25 14:42:17'),
('abbac297-6114-448b-b7ef-43e5e5b07183', 'App\\Notifications\\CustomerNoticeNotification', 'App\\Models\\Customer', 9, '{\"title\":\"Appointment Scheduled\",\"message\":\"Your Survey appointment is scheduled for 18 Sep 2026, 19:47.\",\"type\":\"appointment\",\"url\":\"https:\\/\\/orangered-ibis-253857.hostingersite.com\\/customer\\/appointments\"}', '2026-09-18 18:50:08', '2026-09-18 18:47:45', '2026-09-18 18:50:08'),
('b18e3f26-e707-4a84-9f86-370355269557', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260909-0039\",\"message\":\"ahmed eltaroun heeft een offerte aangevraagd (\\u20ac3,630.00).\"}', NULL, '2026-09-09 19:36:49', '2026-09-09 19:36:49'),
('b4e54459-288b-4c39-9c8c-7e5906774e2d', 'App\\Notifications\\CustomerNoticeNotification', 'App\\Models\\Customer', 23, '{\"title\":\"Project Created\",\"message\":\"A new project \\\"Custom Veranda\\\" was created from your quote Q-20260909-0041.\",\"type\":\"project\",\"url\":\"https:\\/\\/orangered-ibis-253857.hostingersite.com\\/customer\\/projects\"}', '2026-09-10 14:43:14', '2026-09-10 14:42:45', '2026-09-10 14:43:14'),
('b807e92a-1099-4cf8-b1a2-a8b7d78b8ce5', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 23, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0034 is now Completed.\",\"quote_id\":37,\"quote_number\":\"Q-20260909-0034\",\"old_status\":\"active\",\"new_status\":\"completed\",\"total\":\"5324.00\"}', '2026-09-09 13:10:46', '2026-09-09 13:10:02', '2026-09-09 13:10:46'),
('b99e1f8e-9ce9-42e1-ba54-e78f9c16c353', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\User', 2, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0034 is now Active.\",\"quote_id\":37,\"quote_number\":\"Q-20260909-0034\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"5324.00\"}', NULL, '2026-09-09 13:09:27', '2026-09-09 13:09:27'),
('bdb9a9aa-1f10-4dce-a1e9-e1a4f518fb39', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\User', 2, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0041 is now Completed.\",\"quote_id\":41,\"quote_number\":\"Q-20260909-0041\",\"old_status\":\"active\",\"new_status\":\"completed\",\"total\":\"18876.00\"}', NULL, '2026-09-09 21:21:27', '2026-09-09 21:21:27'),
('c6a154b6-8efd-4ae4-879e-d9b41ad4189e', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\User', 2, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0041 is now Rejected.\",\"quote_id\":41,\"quote_number\":\"Q-20260909-0041\",\"old_status\":\"completed\",\"new_status\":\"rejected\",\"total\":\"18876.00\"}', NULL, '2026-09-10 14:41:50', '2026-09-10 14:41:50'),
('c9fdd4e1-776e-4024-b6b4-00eab1ef2cf7', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260911-0103\",\"message\":\"Anas heeft een offerte aangevraagd (\\u20ac13,552.00).\"}', NULL, '2026-09-11 23:53:26', '2026-09-11 23:53:26'),
('ca48fcc4-85e0-4892-a007-6aefd4ef4d82', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 23, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260909-0041 is now Rejected.\",\"quote_id\":41,\"quote_number\":\"Q-20260909-0041\",\"old_status\":\"completed\",\"new_status\":\"rejected\",\"total\":\"18876.00\"}', '2026-09-10 14:42:20', '2026-09-10 14:41:49', '2026-09-10 14:42:20'),
('caa9a1c7-d49e-40af-8f57-903c51541a44', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260911-0042\",\"message\":\"Anas heeft een offerte aangevraagd (\\u20ac3,630.00).\"}', NULL, '2026-09-11 23:49:23', '2026-09-11 23:49:23'),
('cc0e1fb5-8764-4cd3-9dd8-27687a9f85f8', 'App\\Notifications\\CustomerNoticeNotification', 'App\\Models\\Customer', 9, '{\"title\":\"Project Created\",\"message\":\"A new project \\\"Custom Veranda\\\" was created from your quote Q-20260918-0108.\",\"type\":\"project\",\"url\":\"https:\\/\\/orangered-ibis-253857.hostingersite.com\\/customer\\/projects\"}', NULL, '2026-09-18 18:17:10', '2026-09-18 18:17:10'),
('cccf5e31-6b34-44f0-b5af-d76e66909416', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260916-0105\",\"message\":\"ahmed eltaroun heeft een offerte aangevraagd (\\u20ac3,388.00).\"}', NULL, '2026-09-16 16:32:19', '2026-09-16 16:32:19'),
('cd900060-691b-4cb1-8130-6636ecc810a5', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260909-0038\",\"message\":\"ahmed eltaroun heeft een offerte aangevraagd (\\u20ac3,630.00).\"}', NULL, '2026-09-09 19:36:45', '2026-09-09 19:36:45'),
('d143b19f-eb24-479e-86fd-63e0810e4c8f', 'App\\Notifications\\CustomerNoticeNotification', 'App\\Models\\Customer', 25, '{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u0627\\u0644\\u0645\\u0631\\u062d\\u0644\\u0629\",\"message\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u0645\\u0631\\u062d\\u0644\\u0629 \\u0645\\u0634\\u0631\\u0648\\u0639\\u0643 \\u0625\\u0644\\u0649 \\\"contacted\\\".\",\"type\":\"project\",\"url\":null}', NULL, '2026-09-25 14:32:19', '2026-09-25 14:32:19'),
('dc4fe20e-74ef-465e-b7b6-fe13663970ad', 'App\\Notifications\\CustomerNoticeNotification', 'App\\Models\\Customer', 25, '{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u0627\\u0644\\u0645\\u0631\\u062d\\u0644\\u0629\",\"message\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u0645\\u0631\\u062d\\u0644\\u0629 \\u0645\\u0634\\u0631\\u0648\\u0639\\u0643 \\u0625\\u0644\\u0649 \\\"contacted\\\".\",\"type\":\"project\",\"url\":null}', NULL, '2026-09-25 14:19:45', '2026-09-25 14:19:45'),
('dc77d21b-2b29-47db-b346-36f78b034639', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260909-0035\",\"message\":\"Anas heeft een offerte aangevraagd (\\u20ac17,303.00).\"}', NULL, '2026-09-09 00:04:52', '2026-09-09 00:04:52'),
('dfdb106a-7e28-4f6f-bd11-0829338ddbed', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260909-0040\",\"message\":\"ahmed eltaroun heeft een offerte aangevraagd (\\u20ac3,388.00).\"}', NULL, '2026-09-09 20:05:15', '2026-09-09 20:05:15'),
('ea58c08a-5f92-4fb2-8cda-a5895c5db088', 'App\\Notifications\\CustomerNoticeNotification', 'App\\Models\\Customer', 25, '{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u0627\\u0644\\u0645\\u0631\\u062d\\u0644\\u0629\",\"message\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u0645\\u0631\\u062d\\u0644\\u0629 \\u0645\\u0634\\u0631\\u0648\\u0639\\u0643 \\u0625\\u0644\\u0649 \\\"lead\\\".\",\"type\":\"project\",\"url\":null}', NULL, '2026-09-25 14:32:26', '2026-09-25 14:32:26'),
('efcb6be0-62dc-4ad9-8d31-5b2ff9b69a63', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 9, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260908-0033 is now Active.\",\"quote_id\":33,\"quote_number\":\"Q-20260908-0033\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"3630.00\"}', '2026-09-08 18:10:36', '2026-09-08 18:06:58', '2026-09-08 18:10:36'),
('f6be6429-10d2-41fe-8a93-8326af07c78c', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260911-0101\",\"message\":\"Anas Abojamil heeft een offerte aangevraagd (\\u20ac3,388.00).\"}', NULL, '2026-09-11 23:51:19', '2026-09-11 23:51:19'),
('f947d142-4477-4386-a35c-d4e06a21eb7a', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\User', 2, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260906-0031 is now Active.\",\"quote_id\":31,\"quote_number\":\"Q-20260906-0031\",\"old_status\":\"pending\",\"new_status\":\"active\",\"total\":\"18936.50\"}', NULL, '2026-09-08 18:10:13', '2026-09-08 18:10:13'),
('f9c1cc35-8e2f-49df-b57b-d4b71ea35f96', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\Customer', 9, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260918-0108 is now Completed.\",\"quote_id\":108,\"quote_number\":\"Q-20260918-0108\",\"old_status\":\"active\",\"new_status\":\"completed\",\"total\":\"8530.50\"}', NULL, '2026-09-18 18:17:12', '2026-09-18 18:17:12'),
('fe1c8268-5543-4016-9612-c3ec43f3950d', 'App\\Notifications\\QuoteStatusNotification', 'App\\Models\\User', 2, '{\"title\":\"Quote Status Updated\",\"message\":\"Quote Q-20260918-0108 is now Completed.\",\"quote_id\":108,\"quote_number\":\"Q-20260918-0108\",\"old_status\":\"active\",\"new_status\":\"completed\",\"total\":\"8530.50\"}', NULL, '2026-09-18 18:17:13', '2026-09-18 18:17:13'),
('feecb0c9-60e0-4aa7-b03c-fbbbfafdf72e', 'App\\Notifications\\AdminAlertNotification', 'App\\Models\\User', 2, '{\"title\":\"Nieuwe offerteaanvraag Q-20260908-0034\",\"message\":\"Anas heeft een offerte aangevraagd (\\u20ac5,082.00).\"}', NULL, '2026-09-08 23:47:46', '2026-09-08 23:47:46');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quote_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_status` varchar(255) NOT NULL DEFAULT 'unpaid',
  `payment_method` varchar(255) DEFAULT NULL,
  `coupon_id` bigint(20) UNSIGNED DEFAULT NULL,
  `coupon_discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `shipping_address` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`shipping_address`)),
  `billing_address` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`billing_address`)),
  `notes` text DEFAULT NULL,
  `internal_notes` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `installation_date` date DEFAULT NULL,
  `quote_expiry_date` date DEFAULT NULL,
  `price_list` varchar(255) DEFAULT NULL,
  `payment_terms` varchar(255) DEFAULT NULL,
  `language` varchar(5) NOT NULL DEFAULT 'en',
  `customer_notes` text DEFAULT NULL,
  `installation_time_start` time DEFAULT NULL,
  `installation_time_end` time DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `quote_id`, `customer_id`, `order_number`, `status`, `subtotal`, `discount`, `total`, `paid_amount`, `payment_status`, `payment_method`, `coupon_id`, `coupon_discount`, `shipping_address`, `billing_address`, `notes`, `internal_notes`, `start_date`, `end_date`, `installation_date`, `quote_expiry_date`, `price_list`, `payment_terms`, `language`, `customer_notes`, `installation_time_start`, `installation_time_end`, `assigned_to`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 2, 'ORD-2026-0001', 'in_production', 67148.45, 3357.42, 63791.03, 31895.52, 'partial', NULL, NULL, 0.00, '{\"address\":\"354 Keizersgracht\",\"city\":\"Rotterdam\",\"country\":\"Netherlands\"}', '{\"address\":\"354 Keizersgracht\",\"city\":\"Rotterdam\",\"country\":\"Netherlands\"}', NULL, NULL, NULL, NULL, '2026-07-08', NULL, NULL, NULL, 'en', NULL, NULL, NULL, 1, '2026-05-23 03:20:50', '2026-09-03 12:52:58', '2026-09-03 12:52:58'),
(2, 6, 3, 'ORD-2026-0002', 'pending', 103563.00, 5178.15, 98384.85, 0.00, 'unpaid', NULL, NULL, 0.00, '{\"address\":\"33 Leidsestraat\",\"city\":\"Den Haag\",\"country\":\"Netherlands\"}', '{\"address\":\"33 Leidsestraat\",\"city\":\"Den Haag\",\"country\":\"Netherlands\"}', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', NULL, NULL, NULL, 1, '2026-05-23 03:20:50', '2026-09-03 12:53:00', '2026-09-03 12:53:00'),
(3, 7, 3, 'ORD-2026-0003', 'installed', 94097.49, 4704.87, 89392.62, 44696.31, 'partial', NULL, NULL, 0.00, '{\"address\":\"33 Leidsestraat\",\"city\":\"Den Haag\",\"country\":\"Netherlands\"}', '{\"address\":\"33 Leidsestraat\",\"city\":\"Den Haag\",\"country\":\"Netherlands\"}', NULL, NULL, NULL, NULL, '2026-07-21', NULL, NULL, NULL, 'en', NULL, NULL, NULL, 1, '2026-05-23 03:20:51', '2026-09-03 12:52:52', '2026-09-03 12:52:52'),
(4, 11, 5, 'ORD-2026-0004', 'completed', 130978.13, 6548.91, 124429.22, 124429.22, 'paid', NULL, NULL, 0.00, '{\"address\":\"360 Damrak\",\"city\":\"Eindhoven\",\"country\":\"Netherlands\"}', '{\"address\":\"360 Damrak\",\"city\":\"Eindhoven\",\"country\":\"Netherlands\"}', NULL, NULL, NULL, NULL, '2026-06-25', NULL, NULL, NULL, 'en', NULL, NULL, NULL, 1, '2026-05-23 03:20:51', '2026-09-03 12:52:53', '2026-09-03 12:52:53'),
(5, 12, 5, 'ORD-2026-0005', 'installed', 30952.49, 1547.62, 29404.87, 14702.44, 'partial', NULL, NULL, 0.00, '{\"address\":\"360 Damrak\",\"city\":\"Eindhoven\",\"country\":\"Netherlands\"}', '{\"address\":\"360 Damrak\",\"city\":\"Eindhoven\",\"country\":\"Netherlands\"}', NULL, NULL, NULL, NULL, '2026-07-18', NULL, NULL, NULL, 'en', NULL, NULL, NULL, 1, '2026-05-23 03:20:51', '2026-09-03 12:52:55', '2026-09-03 12:52:55'),
(6, 2, 1, 'ORD-20260617-0006', 'confirmed', 500.00, 20.00, 12.00, 15.00, 'unpaid', 'credit_card', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-09', NULL, NULL, NULL, 'en', NULL, NULL, NULL, 5, '2026-06-17 10:41:39', '2026-09-03 12:52:50', '2026-09-03 12:52:50'),
(7, NULL, 9, 'ORD-20260705-0007', 'pending', 0.00, 0.00, 0.00, 0.00, 'unpaid', NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', NULL, NULL, NULL, NULL, '2026-07-05 08:20:02', '2026-09-03 12:52:48', '2026-09-03 12:52:48'),
(8, NULL, 9, 'ORD-20260706-0008', 'pending', 0.00, 0.00, 0.00, 0.00, 'unpaid', NULL, NULL, 0.00, NULL, NULL, NULL, '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', NULL, NULL, NULL, NULL, NULL, NULL, 'ar', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', NULL, NULL, NULL, '2026-07-06 02:46:39', '2026-09-03 12:52:46', '2026-09-03 12:52:46'),
(9, NULL, 1, 'ORD-20260723-0009', 'pending', 0.00, 0.00, 0.00, 0.00, 'unpaid', NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', NULL, NULL, NULL, NULL, '2026-07-23 05:49:03', '2026-09-03 12:52:44', '2026-09-03 12:52:44'),
(10, 29, 9, 'ORD-20260906-0001', 'confirmed', 2800.00, 0.00, 3388.00, 0.00, 'unpaid', NULL, NULL, 0.00, NULL, '\"Elmoalmeen street\"', '{\"nl\":\"Auto-converted from Quote #Q-20260906-0028\"}', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', NULL, NULL, NULL, NULL, '2026-09-06 12:12:25', '2026-09-06 12:12:25', NULL),
(11, 4, 23, 'ORD-20260907-0011', 'pending', 0.00, 0.00, 0.00, 0.00, 'unpaid', NULL, NULL, 0.00, NULL, NULL, NULL, '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', NULL, NULL, NULL, '2026-09-25', NULL, 'due_on_receipt', 'ar', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', NULL, NULL, NULL, '2026-09-07 17:01:05', '2026-09-09 13:03:26', '2026-09-09 13:03:26'),
(12, 33, 9, 'ORD-20260908-0012', 'confirmed', 3000.00, 0.00, 3630.00, 0.00, 'unpaid', NULL, NULL, 0.00, NULL, '\"Elmoalmeen street\"', '{\"nl\":\"Auto-converted from Quote #Q-20260908-0033\"}', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', NULL, NULL, NULL, NULL, '2026-09-08 18:10:56', '2026-09-08 18:10:56', NULL),
(13, 31, 23, 'ORD-20260908-0013', 'confirmed', 15650.00, 0.00, 18936.50, 0.00, 'unpaid', NULL, NULL, 0.00, NULL, '\"Surinamestraat 6\"', '{\"nl\":\"Auto-converted from Quote #Q-20260906-0031\"}', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', NULL, NULL, NULL, NULL, '2026-09-08 23:46:50', '2026-09-09 13:03:33', '2026-09-09 13:03:33'),
(14, 34, 23, 'ORD-20260908-0014', 'confirmed', 4200.00, 0.00, 5082.00, 0.00, 'unpaid', NULL, NULL, 0.00, NULL, '\"Surinamestraat 6\"', '{\"nl\":\"Auto-converted from Quote #Q-20260908-0034\"}', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', NULL, NULL, NULL, NULL, '2026-09-08 23:51:24', '2026-09-09 13:03:35', '2026-09-09 13:03:35'),
(15, 37, 23, 'ORD-20260909-0013', 'confirmed', 4400.00, 0.00, 5324.00, 0.00, 'unpaid', NULL, NULL, 0.00, NULL, '\"Surinamestraat 6\"', '{\"nl\":\"Auto-converted from Quote #Q-20260909-0034\"}', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', NULL, NULL, NULL, NULL, '2026-09-09 13:10:00', '2026-09-09 13:10:00', NULL),
(16, 39, 9, 'ORD-20260909-0016', 'confirmed', 3000.00, 0.00, 3630.00, 0.00, 'unpaid', NULL, NULL, 0.00, NULL, '\"Elmoalmeen street\"', '{\"nl\":\"Auto-converted from Quote #Q-20260909-0039\"}', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'en', NULL, NULL, NULL, NULL, '2026-09-09 19:39:13', '2026-09-09 19:39:13', NULL),
(17, 41, 23, 'ORD-20260909-0017', 'confirmed', 15600.00, 0.00, 18876.00, 0.00, 'partial', 'ideal', NULL, 0.00, NULL, '\"Surinamestraat 6\"', '{\"nl\":\"Auto-converted from Quote #Q-20260909-0041\"}', '{\"en\":\"Heelloo\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '2026-09-20', '2026-09-30', '2026-09-24', NULL, NULL, 'due_on_receipt', 'en', '{\"en\":\"Hello allemaal\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', NULL, NULL, 2, '2026-09-09 21:21:24', '2026-09-10 13:57:06', NULL),
(18, 108, 9, 'ORD-20260918-0018', 'confirmed', 7050.00, 0.00, 5896.00, 0.00, 'unpaid', NULL, NULL, 0.00, NULL, '\"Elmoalmeen street\"', '{\"nl\":\"Auto-converted from Quote #Q-20260918-0108\"}', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', NULL, NULL, NULL, NULL, NULL, NULL, 'en', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', NULL, NULL, NULL, '2026-09-18 18:17:10', '2026-09-18 18:36:25', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quote_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_rate` decimal(5,2) NOT NULL DEFAULT 21.00,
  `tax_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options`)),
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quote_item_id`, `product_name`, `sku`, `description`, `quantity`, `unit_price`, `tax_rate`, `tax_amount`, `subtotal`, `options`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 4, 'Security Roller Shutter 3×2.5m', NULL, NULL, 2, 4505.88, 21.00, 0.00, 9011.77, NULL, 'pending', '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(2, 1, NULL, 5, 'Sliding Glass Wall 6m', NULL, NULL, 2, 17554.30, 21.00, 0.00, 35108.60, NULL, 'pending', '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(3, 1, NULL, 6, 'Bioclimatic Pergola 4×3m', NULL, NULL, 1, 14147.56, 21.00, 0.00, 14147.56, NULL, 'pending', '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(4, 1, NULL, 7, 'Security Roller Shutter 3×2.5m', NULL, NULL, 2, 4440.26, 21.00, 0.00, 8880.53, NULL, 'pending', '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(5, 2, NULL, 16, 'Compact Roller Shutter 1.5×1.5m', NULL, NULL, 1, 1860.65, 21.00, 0.00, 1860.65, NULL, 'pending', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(6, 2, NULL, 17, 'Winter Garden 5×4m', NULL, NULL, 3, 29147.15, 21.00, 0.00, 87441.45, NULL, 'pending', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(7, 2, NULL, 18, 'Sliding Door System 5m', NULL, NULL, 2, 7130.45, 21.00, 0.00, 14260.90, NULL, 'pending', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(8, 3, NULL, 19, 'Pergola with LED System 4×5m', NULL, NULL, 1, 15539.26, 21.00, 0.00, 15539.26, NULL, 'pending', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(9, 3, NULL, 20, 'Aluminium Casement Window', NULL, NULL, 2, 2021.24, 21.00, 0.00, 4042.48, NULL, 'pending', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(10, 3, NULL, 21, 'Winter Garden 5×4m', NULL, NULL, 3, 24838.58, 21.00, 0.00, 74515.75, NULL, 'pending', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(11, 4, NULL, 31, 'Winter Garden Compact 3×3m', NULL, NULL, 1, 22170.21, 21.00, 0.00, 22170.21, NULL, 'completed', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(12, 4, NULL, 32, 'Winter Garden 5×4m', NULL, NULL, 2, 26188.12, 21.00, 0.00, 52376.24, NULL, 'completed', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(13, 4, NULL, 33, 'Sliding Glass Wall 6m', NULL, NULL, 3, 18810.56, 21.00, 0.00, 56431.67, NULL, 'completed', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(14, 5, NULL, 34, 'Bioclimatic Pergola 4×3m', NULL, NULL, 3, 10317.50, 21.00, 0.00, 30952.49, NULL, 'pending', '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(15, 10, NULL, NULL, 'Custom Veranda', NULL, NULL, 1, 2800.00, 21.00, 0.00, 0.00, NULL, 'pending', '2026-09-06 12:12:25', '2026-09-06 12:12:25'),
(16, 12, NULL, NULL, 'Custom Veranda', NULL, NULL, 1, 3000.00, 21.00, 0.00, 0.00, NULL, 'pending', '2026-09-08 18:10:56', '2026-09-08 18:10:56'),
(17, 13, NULL, NULL, 'Custom Veranda', NULL, NULL, 1, 15650.00, 21.00, 0.00, 0.00, NULL, 'pending', '2026-09-08 23:46:50', '2026-09-08 23:46:50'),
(18, 14, NULL, NULL, 'Custom Veranda', NULL, NULL, 1, 4200.00, 21.00, 0.00, 0.00, NULL, 'pending', '2026-09-08 23:51:24', '2026-09-08 23:51:24'),
(19, 15, NULL, NULL, 'Custom Veranda', NULL, NULL, 1, 4400.00, 21.00, 0.00, 0.00, NULL, 'pending', '2026-09-09 13:10:00', '2026-09-09 13:10:00'),
(20, 16, NULL, NULL, 'Custom Veranda', NULL, NULL, 1, 3000.00, 21.00, 0.00, 0.00, NULL, 'pending', '2026-09-09 19:39:13', '2026-09-09 19:39:13'),
(21, 17, NULL, NULL, 'Custom Veranda', NULL, NULL, 1, 15600.00, 21.00, 0.00, 0.00, NULL, 'pending', '2026-09-09 21:21:24', '2026-09-09 21:21:24'),
(22, 18, NULL, NULL, 'Custom Veranda', NULL, NULL, 1, 7050.00, 21.00, 0.00, 0.00, NULL, 'pending', '2026-09-18 18:17:10', '2026-09-18 18:17:10');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(255) NOT NULL,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`title`)),
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`content`)),
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_description`)),
  `template` varchar(255) NOT NULL DEFAULT 'default',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `slug`, `title`, `content`, `meta_title`, `meta_description`, `template`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'about', '{\"en\":\"About Us\",\"ar\":\"من نحن\",\"nl\":\"Over ons\",\"de\":\"Über uns\",\"fr\":\"À propos de nous\",\"tr\":\"Hakkımızda\"}', '{\"en\":\"<p><strong>Our Story<\\/strong><br>AZ Aluminium specializes in custom-made aluminium, glass and PVC solutions for homes and outdoor spaces. Based in the Netherlands, we serve customers across the Netherlands, Germany and Belgium with solutions tailored to the dimensions and requirements of each project.<\\/p><p><strong>Our Mission<\\/strong><br>Our goal is to create practical, stylish and durable spaces that suit each customer’s home, needs and vision — from the initial consultation and measurement to installation and final delivery.<\\/p><p><strong>Why Choose AZ Aluminium?<\\/strong><\\/p><ul><li>Custom-made solutions<\\/li><li>Complete measurement and installation service<\\/li><li>Expertise in aluminium, glass and PVC<\\/li><li>Clear communication throughout the project<\\/li><li>Service across the Netherlands, Germany and Belgium<\\/li><\\/ul>\",\"ar\":\"<h2 dir=\\\"rtl\\\">قصتنا<\\/h2><p dir=\\\"rtl\\\">تتخصص AZ Aluminium في تصميم وتنفيذ حلول الألمنيوم والزجاج وPVC حسب المقاس للمنازل والمساحات الخارجية. من مقرنا في هولندا، نخدم عملاءنا في هولندا وألمانيا وبلجيكا، ونقدم حلولًا مصممة وفق احتياجات وقياسات كل مشروع.<\\/p><h2 dir=\\\"rtl\\\">مهمتنا<\\/h2><p dir=\\\"rtl\\\">هدفنا هو إنشاء مساحات عملية وأنيقة ومتينة تناسب منزل العميل واحتياجاته ورؤيته، بدءًا من الاستشارة والقياس وحتى التركيب والتسليم.<\\/p><h2 dir=\\\"rtl\\\"><strong>لماذا AZ Aluminium؟<\\/strong><\\/h2><ul dir=\\\"rtl\\\"><li>حلول مصممة حسب المقاس<\\/li><li>خدمة قياس وتركيب متكاملة<\\/li><li>خبرة في أنظمة الألمنيوم والزجاج وPVC<\\/li><li>تواصل واضح خلال مراحل المشروع<\\/li><li>خدمة في هولندا وألمانيا وبلجيكا<\\/li><\\/ul>\",\"nl\":\"<p><strong>Ons verhaal<\\/strong><br>AZ Aluminium is gespecialiseerd in aluminium-, glas- en PVC-oplossingen op maat voor woningen en buitenruimtes. Vanuit Nederland bedienen wij klanten in Nederland, Duitsland en België met oplossingen die worden afgestemd op de afmetingen en wensen van ieder project.<\\/p><p><strong>Onze missie<\\/strong><br>Ons doel is om praktische, stijlvolle en duurzame ruimtes te creëren die aansluiten bij de woning, wensen en visie van onze klanten — van het eerste advies en de inmeting tot de montage en oplevering.<\\/p><p><strong>Waarom AZ Aluminium?<\\/strong><\\/p><ul><li>Maatwerkoplossingen<\\/li><li>Complete inmeet- en montageservice<\\/li><li>Expertise in aluminium, glas en PVC<\\/li><li>Duidelijke communicatie tijdens het hele project<\\/li><li>Service in Nederland, Duitsland en België<\\/li><\\/ul>\",\"de\":\"<p><strong>Unsere Geschichte<\\/strong><br>AZ Aluminium ist auf maßgefertigte Aluminium-, Glas- und PVC-Lösungen für Wohn- und Außenbereiche spezialisiert. Von unserem Standort in den Niederlanden aus betreuen wir Kunden in den Niederlanden, Deutschland und Belgien und entwickeln Lösungen, die auf die Maße und Anforderungen jedes Projekts abgestimmt sind.<\\/p><p><strong>Unsere Mission<\\/strong><br>Unser Ziel ist es, praktische, stilvolle und langlebige Räume zu schaffen, die zum Zuhause, zu den Bedürfnissen und Vorstellungen unserer Kunden passen — von der ersten Beratung und Aufmaßnahme bis zur Montage und Übergabe.<\\/p><p><strong>Warum AZ Aluminium?<\\/strong><\\/p><ul><li>Maßgefertigte Lösungen<\\/li><li>Komplettservice für Aufmaß und Montage<\\/li><li>Erfahrung mit Aluminium, Glas und PVC<\\/li><li>Klare Kommunikation während des gesamten Projekts<\\/li><li>Service in Deutschland, den Niederlanden und Belgien<\\/li><\\/ul>\",\"fr\":\"<p><strong>Notre histoire<\\/strong><br>AZ Aluminium est spécialisée dans les solutions sur mesure en aluminium, verre et PVC pour les habitations et les espaces extérieurs. Basés aux Pays-Bas, nous accompagnons nos clients aux Pays-Bas, en Allemagne et en Belgique avec des solutions adaptées aux dimensions et aux besoins de chaque projet.<\\/p><p><strong>Notre mission<\\/strong><br>Notre objectif est de créer des espaces pratiques, élégants et durables, adaptés à l’habitation, aux besoins et aux attentes de chaque client — du premier conseil et de la prise de mesures jusqu’à l’installation et à la livraison.<\\/p><p><strong>Pourquoi choisir AZ Aluminium ?<\\/strong><\\/p><ul><li>Solutions sur mesure<\\/li><li>Service complet de prise de mesures et d’installation<\\/li><li>Expertise en aluminium, verre et PVC<\\/li><li>Communication claire tout au long du projet<\\/li><li>Service aux Pays-Bas, en Allemagne et en Belgique<\\/li><\\/ul>\",\"tr\":\"<p><strong>Hikâyemiz<\\/strong><br>AZ Aluminium, evler ve dış yaşam alanları için ölçüye özel alüminyum, cam ve PVC çözümleri konusunda uzmanlaşmıştır. Hollanda merkezli olarak Hollanda, Almanya ve Belçika’daki müşterilerimize, her projenin ölçülerine ve ihtiyaçlarına göre özel çözümler sunuyoruz.<\\/p><p><strong>Misyonumuz<\\/strong><br>Amacımız; müşterilerimizin evine, ihtiyaçlarına ve beklentilerine uygun, kullanışlı, şık ve dayanıklı yaşam alanları oluşturmaktır. İlk danışmanlık ve ölçümden montaj ve teslimata kadar tüm süreçte müşterilerimizin yanındayız.<\\/p><p><strong>Neden AZ Aluminium?<\\/strong><\\/p><ul><li>Ölçüye özel çözümler<\\/li><li>Komple ölçüm ve montaj hizmeti<\\/li><li>Alüminyum, cam ve PVC konusunda uzmanlık<\\/li><li>Proje boyunca açık iletişim<\\/li><li>Hollanda, Almanya ve Belçika’da hizmet<\\/li><\\/ul>\"}', 'About AZ Aluminium | Aluminium & Glass Solutions', '{\"en\":\"Discover AZ Aluminium, specialist in custom aluminium, glass and PVC solutions with measurement and installation services across the Netherlands, Germany and Belgium.\",\"ar\":\"تعرّف على AZ Aluminium المتخصصة في حلول الألمنيوم والزجاج وPVC حسب المقاس، وخدمات القياس والتركيب في هولندا وألمانيا وبلجيكا.\",\"nl\":\"Ontdek AZ Aluminium, specialist in aluminium-, glas- en PVC-oplossingen op maat, met inmeet- en montageservice in Nederland, Duitsland en België.\",\"de\":\"Entdecken Sie AZ Aluminium, Spezialist für maßgefertigte Aluminium-, Glas- und PVC-Lösungen mit Aufmaß und Montage in Deutschland, den Niederlanden und Belgien.\",\"fr\":null,\"tr\":\"AZ Aluminium’u keşfedin. Ölçüye özel alüminyum, cam ve PVC çözümleri ile Hollanda, Almanya ve Belçika’da ölçüm ve montaj hizmeti sunuyoruz.\"}', 'default', 0, 1, '2026-05-23 03:20:49', '2026-09-25 12:11:25'),
(2, 'privacy-policy', '{\"en\":\"Privacybeleid\",\"ar\":\"سياسة الخصوصية\",\"nl\":null,\"de\":null,\"fr\":null,\"tr\":null}', '{\"en\":\"<p><br><\\/p><h1>Privacybeleid<\\/h1><p><strong>Laatst bijgewerkt: 25 september 2026<\\/strong><\\/p><p>AZ Aluminium respecteert uw privacy en gaat zorgvuldig om met persoonsgegevens. In dit privacybeleid leggen wij uit welke persoonsgegevens wij verzamelen, waarom wij deze gebruiken, met wie wij deze eventueel delen en welke rechten u heeft.<\\/p><p>Wij verwerken persoonsgegevens in overeenstemming met de Algemene Verordening Gegevensbescherming (AVG).<\\/p><h2>1. Wie is verantwoordelijk voor uw persoonsgegevens?<\\/h2><p><strong>AZ Aluminium<\\/strong><br>KvK-nummer: <strong>94342814<\\/strong><br>Lupinestraat 9 3<br>6841 GB Arnhem<br>Nederland&nbsp;<\\/p><p>E-mail: <a href=\\\"mailto:info@azaluminium.nl\\\"><strong>info@azaluminium.nl<\\/strong><\\/a><br>Website: <a href=\\\"http:\\/\\/www.azaluminium.nl\\/\\\"><strong>www.azaluminium.nl<\\/strong><\\/a><\\/p><p>AZ Aluminium is verantwoordelijk voor de verwerking van persoonsgegevens zoals beschreven in dit privacybeleid.<\\/p><h2>2. Welke persoonsgegevens verwerken wij?<\\/h2><p>Afhankelijk van uw contact met ons kunnen wij onder andere de volgende gegevens verwerken:<\\/p><ul><li>Naam<\\/li><li>Telefoonnummer<\\/li><li>E-mailadres<\\/li><li>Woonplaats, adres of locatie van het project<\\/li><li>Gegevens en afmetingen van uw project<\\/li><li>Producten en diensten waarin u geïnteresseerd bent<\\/li><li>Foto’s, tekeningen en andere bestanden die u aan ons verstrekt<\\/li><li>Offertes en communicatie over uw aanvraag<\\/li><li>Afspraken en informatie over inmetingen en montage<\\/li><li>Factuur- en betalingsgegevens bij een bestelling<\\/li><li>Communicatie via WhatsApp, e-mail, onze website of andere contactkanalen<\\/li><li>Technische websitegegevens voor zover deze door onze website worden verwerkt<\\/li><\\/ul><p>Wij verzamelen alleen gegevens die relevant zijn voor onze dienstverlening.<\\/p><h2>3. Waarvoor gebruiken wij uw persoonsgegevens?<\\/h2><p>Wij gebruiken persoonsgegevens onder andere voor:<\\/p><ul><li>Het beantwoorden van vragen en aanvragen<\\/li><li>Het opstellen en opvolgen van offertes<\\/li><li>Het beoordelen van de mogelijkheden van een project<\\/li><li>Het plannen van afspraken en inmetingen<\\/li><li>Het uitvoeren en organiseren van bestellingen en projecten<\\/li><li>Communicatie tijdens het project<\\/li><li>Facturatie en administratie<\\/li><li>Service, onderhoud en garantie<\\/li><li>Klantenbeheer via ons CRM-systeem<\\/li><li>Het verbeteren van onze dienstverlening<\\/li><li>Het voldoen aan wettelijke en administratieve verplichtingen<\\/li><li>Marketing wanneer daarvoor een geldige wettelijke grondslag bestaat<\\/li><\\/ul><p>Afhankelijk van de situatie baseren wij de verwerking op de voorbereiding of uitvoering van een overeenkomst, een wettelijke verplichting, een gerechtvaardigd belang of uw toestemming. De AVG vereist dat voor iedere verwerking een geldige grondslag bestaat.<\\/p><h2>4. Offerteaanvragen en contact<\\/h2><p>Wanneer u via onze website, WhatsApp, e-mail, sociale media of een ander kanaal contact met ons opneemt, gebruiken wij de informatie die u verstrekt om uw aanvraag te behandelen.<\\/p><p>Voor het maken van een prijsindicatie of offerte kunnen wij bijvoorbeeld vragen naar:<\\/p><ul><li>Uw woonplaats of projectlocatie<\\/li><li>De gewenste afmetingen<\\/li><li>Het gewenste product of model<\\/li><li>Technische wensen en specificaties<\\/li><li>Foto’s van de bestaande situatie<\\/li><\\/ul><p>Uw aanvraag kan worden geregistreerd in ons CRM-systeem zodat wij uw aanvraag kunnen opvolgen.<\\/p><h2>5. CRM en klantadministratie<\\/h2><p>AZ Aluminium gebruikt digitale systemen voor het beheren van klantaanvragen, offertes, projecten en administratie, waaronder <strong>Odoo<\\/strong>.<\\/p><p>Hierin kunnen contactgegevens, projectinformatie, offertes, afspraken en communicatie worden opgeslagen voor zover dat noodzakelijk is voor onze dienstverlening.<\\/p><h2>6. Met wie delen wij persoonsgegevens?<\\/h2><p>AZ Aluminium verkoopt uw persoonsgegevens niet.<\\/p><p>Wanneer dit noodzakelijk is, kunnen persoonsgegevens worden gedeeld met partijen die betrokken zijn bij onze bedrijfsvoering of de uitvoering van uw project, bijvoorbeeld:<\\/p><ul><li>Hosting- en IT-dienstverleners<\\/li><li>CRM- en bedrijfssoftwareleveranciers<\\/li><li>WhatsApp en Meta wanneer u via deze diensten met ons communiceert<\\/li><li>Boekhouders en administratieve dienstverleners<\\/li><li>Leveranciers<\\/li><li>Montage- of uitvoeringspartners<\\/li><li>Betaal- en financiële dienstverleners<\\/li><li>Overheidsinstanties wanneer wij wettelijk verplicht zijn gegevens te verstrekken<\\/li><\\/ul><p>Wij beperken de gedeelde informatie zoveel mogelijk tot wat voor het betreffende doel noodzakelijk is.<\\/p><h2>7. Doorgifte buiten de Europese Economische Ruimte<\\/h2><p>Sommige externe dienstverleners kunnen persoonsgegevens geheel of gedeeltelijk buiten de Europese Economische Ruimte verwerken.<\\/p><p>Wanneer hiervoor aanvullende wettelijke waarborgen vereist zijn, dient de doorgifte plaats te vinden volgens de regels van de AVG.<\\/p><h2>8. Hoe lang bewaren wij persoonsgegevens?<\\/h2><p>Wij bewaren persoonsgegevens niet langer dan noodzakelijk voor het doel waarvoor zij zijn verzameld.<\\/p><p>De bewaartermijn hangt onder andere af van:<\\/p><ul><li>Of een aanvraag tot een project heeft geleid<\\/li><li>De duur van de klant- of projectrelatie<\\/li><li>Garantie- en serviceverplichtingen<\\/li><li>Wettelijke en administratieve bewaarplichten<\\/li><li>Eventuele lopende geschillen of verplichtingen<\\/li><\\/ul><p>Wanneer gegevens niet langer noodzakelijk zijn, worden deze verwijderd of waar mogelijk geanonimiseerd.<\\/p><h2>9. Cookies en websiteanalyse<\\/h2><p>Onze website kan functionele cookies gebruiken die noodzakelijk zijn voor het functioneren van de website.<\\/p><p><strong>Meta Pixel en Google Analytics zijn op dit moment niet actief op onze website.<\\/strong><\\/p><p>Wanneer wij in de toekomst analytische of marketingtools zoals Google Analytics of Meta Pixel activeren, zullen wij ons cookiebeleid en de cookie-instellingen daarop aanpassen.<\\/p><p>Voor cookies en vergelijkbare technieken waarvoor toestemming wettelijk vereist is, vragen wij de bezoeker vooraf om toestemming. Trackingcookies en privacygevoelige analytische cookies mogen in Nederland niet zonder vereiste toestemming worden geplaatst. <\\/p><h2>10. Beveiliging<\\/h2><p>Wij nemen passende technische en organisatorische maatregelen om persoonsgegevens te beschermen tegen ongeautoriseerde toegang, verlies, misbruik of ongeoorloofde verwerking.<\\/p><p>Toegang tot klantinformatie wordt zoveel mogelijk beperkt tot personen die deze informatie nodig hebben voor hun werkzaamheden.<\\/p><h2>11. Uw rechten<\\/h2><p>Onder de AVG kunt u, afhankelijk van uw situatie, onder andere verzoeken om:<\\/p><ul><li>Inzage in uw persoonsgegevens<\\/li><li>Correctie van onjuiste persoonsgegevens<\\/li><li>Verwijdering van persoonsgegevens<\\/li><li>Beperking van de verwerking<\\/li><li>Overdracht van uw gegevens<\\/li><li>Bezwaar tegen bepaalde verwerkingen<\\/li><li>Intrekking van eerder gegeven toestemming<\\/li><\\/ul><p>Wanneer een verwerking op toestemming is gebaseerd, kunt u die toestemming intrekken.<\\/p><p>Voor een privacyverzoek kunt u contact met ons opnemen via:<\\/p><p><a href=\\\"mailto:info@azaluminium.nl\\\"><strong>info@azaluminium.nl<\\/strong><\\/a><\\/p><p>De AVG vereist dat organisaties betrokkenen duidelijk informeren over onder meer de doeleinden, grondslagen, ontvangers, bewaartermijnen en privacyrechten. <\\/p><h2>12. Klachten<\\/h2><p>Heeft u vragen of klachten over de manier waarop AZ Aluminium met uw persoonsgegevens omgaat? Neem dan contact met ons op via:<\\/p><p><a href=\\\"mailto:info@azaluminium.nl\\\"><strong>info@azaluminium.nl<\\/strong><\\/a><\\/p><h2>13. Wijzigingen in dit privacybeleid<\\/h2><p>AZ Aluminium kan dit privacybeleid wijzigen wanneer onze dienstverlening, website, systemen of wettelijke verplichtingen veranderen.<\\/p><p>De meest actuele versie wordt op onze website gepubliceerd met de datum van de laatste wijziging.<\\/p><p><strong>Belangrijk voor later:<\\/strong> zodra Meta Pixel en Google Analytics daadwerkelijk op het nieuwe AZ Aluminium-web­site worden geïnstalleerd, moeten we vóór livegang nog één keer <strong>Privacybeleid + Cookiebeleid + Cookie Banner<\\/strong> samen controleren. Alleen de tekst aanpassen is dan niet voldoende; ook technisch moet worden voorkomen dat tracking die toestemming vereist al vóór de keuze van de bezoeker start. <\\/p>\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"tr\":null}', 'Privacy Policy | AZ Aluminium', '{\"en\":\"AZ Aluminium privacy policy — how we collect, use, and protect your personal data.\",\"ar\":\"سياسة الخصوصية لـ AZ Aluminium — كيف نجمع ونستخدم ونحمي بياناتك الشخصية.\",\"nl\":null,\"de\":null,\"fr\":null,\"tr\":null}', 'default', 0, 1, '2026-05-23 03:20:49', '2026-09-25 12:32:26'),
(3, 'terms-of-service', '{\"en\":\"Terms of Service\",\"ar\":\"شروط الخدمة\"}', '{\"en\":\"<h2>General Terms<\\/h2><p>These terms govern the sale and installation of AZ Aluminium products. By purchasing our products, you agree to these terms and conditions.<\\/p><h2>Orders & Quotations<\\/h2><p>All quotes are valid for 30 days unless otherwise stated. Orders are confirmed upon receipt of deposit payment. Prices include standard installation but exclude VAT and applicable taxes.<\\/p><h2>Installation<\\/h2><p>Installation is carried out by our certified teams. Site access must be provided by the customer. Any structural modifications required are the responsibility of the customer unless agreed otherwise.<\\/p><h2>Warranty<\\/h2><p>Products are covered by our standard warranty as specified on the product page. Warranty claims must be submitted within 14 days of discovering a defect.<\\/p>\",\"ar\":\"<h2>الشروط العامة<\\/h2><p>تحكم هذه الشروط بيع وتركيب منتجات AZ Aluminium. بشرائك منتجاتنا، فإنك توافق على هذه الشروط والأحكام.<\\/p><h2>الطلبات وعروض الأسعار<\\/h2><p>جميع عروض الأسعار صالحة لمدة 30 يوماً ما لم ينص على خلاف ذلك. يتم تأكيد الطلبات عند استلام دفعة التأمين. الأسعار تشمل التركيب القياسي ولكنها تستثني ضريبة القيمة المضافة والضرائب المطبقة.<\\/p><h2>التركيب<\\/h2><p>يتم التركيب بواسطة فرقنا المعتمدة. يجب توفير الوصول إلى الموقع من قبل العميل. أي تعديلات هيكلية مطلوبة هي مسؤولية العميل ما لم يتم الاتفاق على خلاف ذلك.<\\/p><h2>الضمان<\\/h2><p>المنتجات مغطاة بضماننا القياسي كما هو محدد في صفحة المنتج. يجب تقديم مطالبات الضمان في غضون 14 يوماً من اكتشاف العيب.<\\/p>\"}', 'Terms of Service | AZ Aluminium', '{\"en\":\"AZ Aluminium terms of service — terms and conditions for product sales and installation.\",\"ar\":\"شروط خدمة AZ Aluminium — الشروط والأحكام لبيع المنتجات وتركيبها.\"}', 'default', 0, 1, '2026-05-23 03:20:49', '2026-07-05 06:32:04'),
(4, 'maintenance-guide', '{\"en\":\"Maintenance Guide\",\"ar\":\"دليل الصيانة\"}', '{\"en\":\"<h2>General Care<\\/h2><p>Regular cleaning with mild soap and water will keep your aluminium products looking new. Avoid abrasive cleaners and pressure washers.<\\/p><h2>Seasonal Checklist<\\/h2><p>Spring: Clean tracks and test motors. Summer: Clean glass and check screens. Autumn: Clear drainage and check seals. Winter: Remove snow gently and avoid forcing frozen parts.<\\/p><h2>Professional Servicing<\\/h2><p>We recommend annual professional inspection for motorised systems and biennial servicing for all products. Contact our support team to schedule.<\\/p>\",\"ar\":\"<h2>العناية العامة<\\/h2><p>التنظيف المنتظم بصابون معتدل وماء سيحافظ على منتجات الألومنيوم جديدة. تجنب المنظفات الكاشطة ومكنسات الضغط.<\\/p><h2>قائمة موسمية<\\/h2><p>الربيع: نظف المسارات واختبر المحركات. الصيف: نظف الزجاج وتأكد من الشبكات. الخريف: نظف التصريف وتأكد من الأختام. الشتاء: أزل الثلج بلطف وتجنب إجبار الأجزاء المتجمدة.<\\/p><h2>الصيانة الاحترافية<\\/h2><p>نوصي بفحص احترافي سنوي للأنظمة الآلية وخدمة كل سنتين لجميع المنتجات. اتصل بفريق الدعم لدينا لتحديد موعد.<\\/p>\"}', 'Maintenance Guide | AZ Aluminium', '{\"en\":\"Expert care instructions to keep your aluminium systems looking pristine and performing at their best for decades.\",\"ar\":\"تعليمات العناية الخبيرة للحفاظ على أنظمة الألومنيوم الخاصة بك نقية وأدائها بأفضل شكل لعقود.\"}', 'default', 0, 1, '2026-05-23 03:20:49', '2026-07-05 06:32:04'),
(5, 'installation-support', '{\"en\":\"Professional Installation Support\",\"ar\":\"دعم التركيب الاحترافي\"}', '{\"en\":\"<h2>Our Installation Process<\\/h2><p>We follow a proven four-step approach: site survey, preparation, installation, and quality check. Each step is carried out by certified professionals.<\\/p><h2>Site Survey<\\/h2><p>Our engineer visits your property to take precise measurements, assess structural requirements, and discuss your design preferences.<\\/p><h2>Quality Assurance<\\/h2><p>Every installation is tested for smooth operation, water tightness, and thermal performance before handover. We walk you through all features and provide maintenance documentation.<\\/p>\",\"ar\":\"<h2>عملية التركيب لدينا<\\/h2><p>نتبع نهجاً مثبتاً من أربع خطوات: المسح الموقعي، التحضير، التركيب، وفحص الجودة. كل خطوة يقوم بها محترفون معتمدون.<\\/p><h2>المسح الموقعي<\\/h2><p>يزور مهندسنا ممتلكاتك لأخذ قياسات دقيقة وتقييم المتطلبات الهيكلية ومناقشة تفضيلات التصميم الخاصة بك.<\\/p><h2>ضمان الجودة<\\/h2><p>يتم اختبار كل تركيب للتشغيل السلس وإحكام الغلق المائي والأداء الحراري قبل التسليم. نشرح لك جميع الميزات ونقدم وثائق الصيانة.<\\/p>\"}', 'Installation Support | AZ Aluminium', '{\"en\":\"From precision measurement to final handover — our certified installers ensure every product fits perfectly and performs flawlessly.\",\"ar\":\"من القياس الدقيق إلى التسليم النهائي — يضمن القائمون بالتركيب المعتمدون لدينا أن كل منتج يناسب تماماً ويعمل بشكل لا تشوبه شائبة.\"}', 'default', 0, 1, '2026-05-23 03:20:49', '2026-07-05 06:32:04'),
(8, 'warranty', '{\"en\":\"Warranty\",\"ar\":\"الضمان\"}', '{\"en\":\"\",\"ar\":\"<h2>قصتنا<\\/h2><p>تأسست AZ Aluminium في عام 2008، ونمت من ورشة عمل صغيرة في أمستردام إلى مزود رائد لأنظمة الألومنيوم الفاخرة في جميع أنحاء أوروبا. التزامنا بالهندسة الدقيقة والتميز المعماري يدفع كل ما نقوم به.<\\/p><h2>مهمتنا<\\/h2><p>تحويل الرؤى المعمارية إلى واقع من خلال حلول الألومنيوم المبتكرة التي تجمع بين الجمال والمتانة والاستدامة.<\\/p><h2>لماذا تختارنا<\\/h2><ul><li>أكثر من 25 عاماً من الخبرة الصناعية<\\/li><li>تصنيع معتمد أوروبي<\\/li><li>ضمان شامل لمدة 10 سنوات<\\/li><li>فرق تركيب معتمدة<\\/li><li>إدارة مشاريع شاملة<\\/li><\\/ul>\"}', 'Warranty | AZ Aluminium', '{\"en\":\"Built to last — backed by our comprehensive warranty coverage for complete peace of mind.\",\"ar\":\"مبني ليدوم — مدعوم بتغطية الضمان الشامل لدينا لراحة البال الكاملة.\"}', 'default', 0, 1, '2026-06-27 06:14:40', '2026-07-05 06:32:04'),
(9, 'tech-specs', '{\"en\":\"Technical Specifications\",\"ar\":\"المواصفات الفنية\"}', '{\"en\":\"<h2>Materials & Standards<\\/h2><p>All AZ Aluminium products are manufactured from EN AW-6060 T6 aluminium alloy, meeting European standards EN 12020-2 and EN 755-9. Surface finishing options include anodising (AA15\\/AA20) and powder coating (Qualicoat Class 1).<\\/p><h2>Thermal Performance<\\/h2><p>Our thermally broken systems achieve U-values as low as 1.1 W\\/m²K, depending on configuration and glazing specifications. All systems are tested in accordance with EN ISO 10077-1.<\\/p><h2>Wind Load Resistance<\\/h2><p>Systems are tested to withstand wind loads up to Class C5 (EN 12210) for residential and light commercial applications, with custom reinforcement available for high-rise installations.<\\/p><h2>Acoustic Performance<\\/h2><p>Depending on glazing and configuration, our systems achieve sound reduction values (Rw) from 32 dB up to 45 dB for enhanced acoustic insulation.<\\/p><h2>Fire Safety<\\/h2><p>Aluminium is naturally non-combustible (Euroclass A1). Our systems comply with local fire safety regulations and can be integrated with fire-rated glazing solutions.<\\/p>\",\"ar\":\"<h2>المواد والمعايير<\\/h2><p>جميع منتجات AZ Aluminium مصنوعة من سبائك الألومنيوم EN AW-6060 T6، وتلبي المعايير الأوروبية EN 12020-2 و EN 755-9. تشمل خيارات التشطيب السطحي الأنودة (AA15\\/AA20) والطلاء المسحوق (Qualicoat Class 1).<\\/p><h2>الأداء الحراري<\\/h2><p>تحقق أنظمتنا المكسورة حرارياً قيم U تصل إلى 1.1 واط\\/م²ك، اعتماداً على التكوين ومواصفات الزجاج. جميع الأنظمة مختبرة وفقاً لـ EN ISO 10077-1.<\\/p><h2>مقاومة حمل الرياح<\\/h2><p>تم اختبار الأنظمة لتحمل أحمال الرياح حتى الفئة C5 (EN 12210) للتطبيقات السكنية والتجارية الخفيفة، مع توفر تعزيزات مخصصة لتركيبات المباني الشاهقة.<\\/p><h2>الأداء الصوتي<\\/h2><p>اعتماداً على الزجاج والتكوين، تحقق أنظمتنا قيم تقليل الصوت (Rw) من 32 ديسيبل حتى 45 ديسيبل لعزل صوتي محسّن.<\\/p><h2>السلامة من الحرائق<\\/h2><p>الألومنيوم غير قابل للاشتعال طبيعياً (الفئة الأوروبية A1). تتوافق أنظمتنا مع لوائح السلامة من الحرائق المحلية ويمكن دمجها مع حلول الزجاج المقاوم للحريق.<\\/p>\"}', 'Technical Specifications | AZ Aluminium', '{\"en\":\"Detailed technical specifications for AZ Aluminium systems. Engineering data, dimensions, materials, and certifications for pergolas, verandas, doors, and glass walls.\",\"ar\":\"المواصفات الفنية التفصيلية لأنظمة AZ Aluminium. البيانات الهندسية والأبعاد والمواد والشهادات للبرجولات والفيراندات والأبواب والجدران الزجاجية.\"}', 'default', 0, 1, '2026-07-05 04:40:42', '2026-07-05 06:32:04'),
(10, 'contact', '{\"en\":\"Contact Us\",\"ar\":\"اتصل بنا\"}', '{\"en\":\"\"}', 'Contact Us | AZ Aluminium', '{\"en\":\"Get in touch with AZ Aluminium for quotes, technical consultation, or support.\",\"ar\":\"تواصل مع AZ Aluminium للحصول على عروض الأسعار أو الاستشارة الفنية أو الدعم.\"}', 'default', 0, 1, '2026-07-05 04:40:42', '2026-07-05 06:32:04'),
(11, 'faq', '{\"en\":\"Frequently Asked Questions\",\"ar\":\"الأسئلة الشائعة\"}', '{\"en\":\"<h2>How do I request a quote?<\\/h2><p>You can request a quote through our online quote builder, by email, or by phone. Our team typically responds within 24 hours with a detailed quotation.<\\/p><h2>What is the typical lead time?<\\/h2><p>Standard lead times range from 4 to 8 weeks depending on the product complexity and current production schedule. Custom projects may require additional time.<\\/p><h2>Do you offer installation services?<\\/h2><p>Yes, all our products can be installed by our certified installation teams. We provide professional fitting with a 2-year workmanship warranty.<\\/p><h2>What warranty do you offer?<\\/h2><p>We offer up to 10 years warranty on aluminium profiles and hardware against manufacturing defects. Terms and conditions apply depending on the product type.<\\/p><h2>Can I get a custom size or finish?<\\/h2><p>Absolutely. We specialise in custom-made solutions. Our technical team will work with you to design and manufacture products to your exact specifications.<\\/p><h2>What payment methods do you accept?<\\/h2><p>We accept bank transfers, credit cards, and financing options for qualified customers. Payment terms are discussed during the quotation process.<\\/p>\",\"ar\":\"<h2>كيف يمكنني طلب عرض سعر؟<\\/h2><p>يمكنك طلب عرض سعر من خلال أداة إنشاء عروض الأسعار عبر الإنترنت، أو عن طريق البريد الإلكتروني، أو الهاتف. يستجيب فريقنا عادةً في غضون 24 ساعة بعرض سعر مفصل.<\\/p><h2>ما هي المهلة الزمنية النموذجية؟<\\/h2><p>تتراوح المهل الزمنية القياسية من 4 إلى 8 أسابيع اعتماداً على تعقيد المنتج وجدول الإنتاج الحالي. قد تتطلب المشاريع المخصصة وقتاً إضافياً.<\\/p><h2>هل تقدمون خدمات التركيب؟<\\/h2><p>نعم، يمكن تركيب جميع منتجاتنا بواسطة فرق التركيب المعتمدة لدينا. نقدم تركيباً احترافياً مع ضمان لمدة سنتين على الصنعة.<\\/p><h2>ما هو الضمان الذي تقدمونه؟<\\/h2><p>نقدم ضماناً يصل إلى 10 سنوات على مقاطع الألومنيوم والأجهزة ضد عيوب التصنيع. تنطبق الشروط والأحكام حسب نوع المنتج.<\\/p><h2>هل يمكنني الحصول على حجم أو تشطيب مخصص؟<\\/h2><p>بالتأكيد. نحن متخصصون في الحلول المخصصة. سيعمل فريقنا الفني معك لتصميم وتصنيع منتجات وفقاً لمواصفاتك الدقيقة.<\\/p><h2>ما هي طرق الدفع التي تقبلونها؟<\\/h2><p>نقبل التحويلات المصرفية وبطاقات الائتمان وخيارات التمويل للعملاء المؤهلين. تتم مناقشة شروط الدفع أثناء عملية عرض السعر.<\\/p>\"}', 'FAQ | AZ Aluminium', '{\"en\":\"Frequently asked questions about AZ Aluminium products, services, quotes, installation, and warranties.\",\"ar\":\"الأسئلة المتداولة حول منتجات AZ Aluminium وخدماتها وعروض الأسعار والتركيب والضمانات.\"}', 'default', 0, 1, '2026-07-05 04:40:42', '2026-07-05 06:32:04');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('anasabojamil@gmail.com', '$2y$12$jkGgaGQujrFk0oskCx/V4uJuuUzujEjChOVuRbbEnCg4ppxwMY8oC', '2026-09-20 16:06:30');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `method` varchar(255) NOT NULL DEFAULT 'online',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `reference` varchar(255) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `invoice_id`, `amount`, `method`, `status`, `reference`, `paid_at`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 4, 3630.00, 'online', 'pending', 'PGW-ZB4CN4ISRC', NULL, 'Online payment initiated by customer.', NULL, '2026-09-20 02:46:57', '2026-09-20 02:46:57');

-- --------------------------------------------------------

--
-- Table structure for table `pdf_submissions`
--

CREATE TABLE `pdf_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `pdf_type` varchar(255) NOT NULL,
  `form_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`form_data`)),
  `project_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `language` varchar(5) NOT NULL DEFAULT 'en',
  `status` varchar(255) NOT NULL DEFAULT 'draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pdf_submissions`
--

INSERT INTO `pdf_submissions` (`id`, `user_id`, `pdf_type`, `form_data`, `project_id`, `order_id`, `created_at`, `updated_at`, `customer_id`, `language`, `status`) VALUES
(4, 6, 'bestelformulier', '{\"datum\":\"\\u0621\\u0624\\u0631\\u0621\\u0624\\u0631\\u0621\\u0624\\u0631\",\"naam\":\"\\u0628\\u064a\\u0621\\u0644\",\"telefoon\":\"\\u064a\\u0628\\u0644\\u064a\\u0628\\u0644\",\"email\":\"\\u064a\\u0628\\u0621\\u0644\\u064a\\u0628\\u0621\\u0644\",\"adres\":\"\\u064a\\u0628\\u0644\\u064a\\u0628\\u0644\",\"breedte\":\"\\u0628\\u064a\\u0644\\u0628\\u0624\\u064a\\u0644\",\"diepte\":\"\\u064a\\u0628\\u0644\\u064a\\u0628\\u0644\",\"inclusief_paal\":[\"Ja\"],\"muurplaat\":\"\\u064a\\u0628\\u0644\\u064a\\u0628\\u0644\",\"doorloophoogte\":\"\\u0628\\u064a\\u0644\\u064a\\u0628\\u0644\",\"dak\":[\"Helder\",\"Helder\"],\"profiel_kleur\":\"Antraciet\",\"leds\":[\"Koud\"],\"links\":[\"Glas\",\"Getint\"],\"voorkant_helder\":\"\\u064a\\u0628\\u0621\\u0644\\u064a\\u0628\\u0621\\u0644\",\"voorkant\":[\"schuifpui\"],\"voorkant_getint\":\"\\u064a\\u0628\\u0644\",\"rechts\":[\"Polycarbonaat\",\"Sandwich panelen\"],\"extras\":\"\\u064a\\u0628\\u0644\\u064a\\u0628\\u0644\\u064a\"}', NULL, NULL, '2026-07-23 04:11:27', '2026-07-23 04:11:27', 9, 'en', 'draft'),
(5, 5, 'bestelformulier', '{\"datum\":null,\"naam\":\"ahmed\",\"telefoon\":\"010545454\",\"email\":\"eltaroon1082000@gmail.com\",\"adres\":null,\"breedte\":null,\"diepte\":null,\"standaard\":[\"Ja\"],\"muurplaat\":null,\"doorloophoogte\":null,\"dak\":[\"Polycarbonaat\",\"Opaal\",\"Opaal\"],\"profiel_kleur\":\"Zwart\",\"links\":[\"Polycarbonaat\",\"Sandwich panelen\",\"Getint\",\"Helder\"],\"voorkant_helder\":\"ererer\",\"voorkant\":[\"Doubleglas 4.15.5\"],\"voorkant_getint\":\"ererergtd\",\"rechts\":[\"Glazen schuifwanden\",\"Getint\"],\"extras\":\"extra\"}', NULL, NULL, '2026-07-23 05:39:06', '2026-07-23 05:39:06', 9, 'en', 'draft'),
(6, 1, 'bestelformulier', '{\"datum\":null,\"naam\":null,\"telefoon\":null,\"email\":null,\"adres\":null,\"breedte\":null,\"diepte\":null,\"muurplaat\":\"-2\",\"doorloophoogte\":null,\"voorkant\":\"Glazen schuifwanden\",\"profiel_kleur\":[\"Creme\"],\"extras\":null,\"site_logo\":null}', NULL, NULL, '2026-07-31 07:03:31', '2026-07-31 19:40:51', NULL, 'nl', 'draft');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view-dashboard', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(2, 'view-customers', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(3, 'create-customers', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(4, 'edit-customers', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(5, 'delete-customers', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(6, 'view-quotes', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(7, 'create-quotes', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(8, 'edit-quotes', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(9, 'delete-quotes', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(10, 'view-orders', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(11, 'create-orders', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(12, 'edit-orders', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(13, 'delete-orders', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(14, 'view-products', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(15, 'create-products', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(16, 'edit-products', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(17, 'delete-products', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(18, 'view-appointments', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(19, 'create-appointments', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(20, 'edit-appointments', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(21, 'delete-appointments', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(22, 'view-projects', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(23, 'create-projects', 'web', '2026-05-23 03:20:42', '2026-05-23 03:20:42'),
(24, 'edit-projects', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(25, 'delete-projects', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(26, 'view-warranty-claims', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(27, 'edit-warranty-claims', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(28, 'view-contact-messages', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(29, 'reply-contact-messages', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(30, 'view-gallery', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(31, 'manage-gallery', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(32, 'view-faqs', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(33, 'manage-faqs', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(34, 'view-settings', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(35, 'update-settings', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(36, 'view-team', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(37, 'manage-team', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(38, 'view-testimonials', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(39, 'manage-testimonials', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(40, 'view-pages', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(41, 'manage-pages', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(42, 'view-newsletter', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(43, 'manage-newsletter', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(44, 'view-coupons', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(45, 'manage-coupons', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(46, 'view-reviews', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(47, 'manage-reviews', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`name`)),
  `slug` varchar(255) NOT NULL,
  `short_description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`short_description`)),
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `technical_specs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`technical_specs`)),
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Available configurator options as JSON' CHECK (json_valid(`options`)),
  `faqs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`faqs`)),
  `success_stories` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`success_stories`)),
  `product_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`product_images`)),
  `product_thumbnails` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`product_thumbnails`)),
  `base_price` decimal(10,2) DEFAULT 0.00,
  `warranty_years` int(11) NOT NULL DEFAULT 10,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `technical_specs`, `options`, `faqs`, `success_stories`, `product_images`, `product_thumbnails`, `base_price`, `warranty_years`, `is_active`, `sort_order`, `created_at`, `updated_at`, `deleted_at`) VALUES
(13, 6, '{\"en\":\"Patio Cover\",\"ar\":\"مظلة تراس\",\"nl\":\"Terrasoverkapping\",\"de\":\"Terrassenüberdachung\",\"fr\":\"Couverture de terrasse\",\"tr\":\"Teras Kapatma Sistemi\"}', 'terrasoverkapping', '{\"en\":\"Patio Cover\\n\\nShort description\\nA stylish, custom-made patio cover that lets you enjoy your outdoor space in comfort and protection throughout the year.\",\"ar\":\"مظلة تراس عصرية مصممة حسب المقاس، تمنحك مساحة خارجية مريحة ومحمية للاستمتاع بها طوال العام.\",\"nl\":\"Een stijlvolle terrasoverkapping op maat waarmee u het hele jaar door comfortabel en beschut van uw terras kunt genieten.\",\"de\":\"Eine moderne Terrassenüberdachung nach Maß für einen geschützten und komfortablen Außenbereich zu jeder Jahreszeit.\",\"fr\":\"Une couverture de terrasse élégante et sur mesure pour profiter confortablement de votre espace extérieur tout au long de l’année.\",\"tr\":\"Dış alanınızı yıl boyunca daha konforlu ve korunaklı kullanmanızı sağlayan, ölçüye özel modern teras kapatma sistemi.\"}', '{\"en\":\"<p>Create a comfortable and sheltered outdoor space with a custom-made aluminium patio cover. Choose from different roof options, including glass or polycarbonate, to match the style of your home. A practical and modern solution that protects your terrace from rain and changing weather while keeping the space bright and open.<\\/p>\",\"ar\":\"<p dir=\\\"rtl\\\">حوّل التراس إلى مساحة مريحة ومحمية مع مظلة ألمنيوم مصممة خصيصًا حسب المقاس. يمكنك الاختيار بين عدة أنواع من الأسقف، مثل الزجاج أو البولي كربونات، بما يتناسب مع تصميم منزلك. حل عملي وعصري يوفر الحماية من المطر وتقلبات الطقس مع الحفاظ على الإضاءة الطبيعية والشعور بالمساحة المفتوحة.<\\/p>\",\"nl\":\"<p>Maak van uw terras een comfortabele en beschutte buitenruimte met een aluminium terrasoverkapping op maat. Kies uit verschillende dakopties, zoals <strong>glas <\\/strong>of <strong>polycarbonaat<\\/strong>, passend bij de stijl van uw woning. Een moderne en praktische oplossing die bescherming biedt tegen regen en wisselende weersomstandigheden, zonder het open en lichte karakter van uw terras te verliezen.<\\/p>\",\"de\":\"<p>Schaffen Sie mit einer maßgefertigten Aluminium-Terrassenüberdachung einen komfortablen und geschützten Außenbereich. Je nach Wunsch stehen verschiedene Dacheindeckungen wie Glas oder Polycarbonat zur Verfügung. Eine moderne und praktische Lösung, die Ihre Terrasse vor Regen und wechselhaftem Wetter schützt und gleichzeitig für viel Licht und ein offenes Raumgefühl sorgt.<\\/p>\",\"fr\":\"<p>Transformez votre terrasse en un espace extérieur confortable et protégé grâce à une structure en aluminium réalisée sur mesure. Plusieurs types de toiture sont disponibles, notamment en verre ou en polycarbonate, afin de s’adapter au style de votre maison. Une solution moderne et pratique qui protège votre terrasse de la pluie et des intempéries tout en conservant luminosité et sensation d’espace.<\\/p>\",\"tr\":\"<p>Ölçüye özel alüminyum teras kapatma sistemiyle terasınızı konforlu ve korunaklı bir yaşam alanına dönüştürün. Evinizin tarzına uygun olarak cam veya polikarbon gibi farklı çatı seçenekleri arasından tercih yapabilirsiniz. Yağmur ve değişken hava koşullarına karşı koruma sağlarken alanın aydınlık ve ferah yapısını koruyan modern ve kullanışlı bir çözümdür.<\\/p>\"}', '{\"kleur\":\"RAL7016\",\"Paal\":\"\\u0639\\u0631\\u0636 13.9 \\u0633\\u0645\"}', NULL, '[{\"question\":\"\\u0647\\u0644 \\u062a\\u062d\\u062c\\u0628 \\u0623\\u0634\\u0639\\u0629 \\u0627\\u0644\\u0634\\u0645\\u0633\",\"answer\":\"\\u0630\\u0644\\u0643 \\u064a\\u0639\\u062a\\u0645\\u062f \\u0641\\u0639\\u0644\\u064a\\u0627 \\u0639\\u0644\\u0649 \\u0645\\u0627\\u062f\\u0629 \\u0627\\u0644\\u0633\\u0642\\u0641 \\u0644\\u0648 \\u0643\\u0627\\u0646 \\u0628\\u0648\\u0644\\u064a \\u0643\\u0631\\u0628\\u0648\\u0646\\u0627\\u062a \\u062d\\u0644\\u064a\\u0628\\u064a \\u0641\\u0647\\u0648 \\u064a\\u062d\\u062c\\u0628 \\u0623\\u0634\\u0639\\u0629 \\u0627\\u0644\\u0634\\u0645\\u0633 \\u0628\\u0645\\u0642\\u062f\\u0627\\u0631 90%\\n\"},{\"question\":\"\\u0647\\u0644 \\u062a\\u062d\\u062a\\u0627\\u062c \\u0635\\u064a\\u0627\\u0646\\u0629\",\"answer\":\"\\u0644\\u0627 \"}]', '[{\"image\":\"products\\/stories\\/01M39AARSH875QAYAGCE4HN8P4.png\",\"title\":\"\\u062a\\u063a\\u0637\\u064a\\u0629 \\u0628\\u0644\\u0643\\u0648\\u0646\",\"location\":\"\\u0623\\u0645\\u0633\\u062a\\u0631\\u062f\\u0627\\u0645\"},{\"image\":\"products\\/stories\\/01M39AART8QE8D80RM35624FMF.png\",\"title\":\"\\u062a\\u063a\\u0637\\u064a\\u0629 \\u0627\\u0644\\u0628\\u0627\\u0628 \\u0627\\u0644\\u0627\\u0645\\u0627\\u0645\\u064a\",\"location\":\"\\u0633\\u0648\\u0631\\u064a\\u0627\"},{\"image\":\"products\\/stories\\/01M39AER1CK39MXGGFQG3647G8.png\",\"title\":\"\\u062a\\u063a\\u0637\\u064a\\u0629 \\u062c\\u0632\\u0621 \\u0645\\u0646 \\u0627\\u0644\\u062d\\u062f\\u064a\\u0642\\u0629\",\"location\":\"Utrecht\"},{\"image\":\"products\\/stories\\/01M39AER1TZJBQ6SK97QP5EDX9.png\",\"title\":\"Duer terrasoverkapping\",\"location\":\"Duitsland\"},{\"image\":\"products\\/stories\\/01M39AG81GNP96N7775YD3Q0T9.png\",\"title\":\"Glas terrasoverkaping\",\"location\":\"Frankrijk\"}]', NULL, NULL, 1500.00, 5, 1, 0, '2026-09-20 15:47:54', '2026-09-24 11:03:48', NULL),
(15, 6, '{\"en\":\"verandas\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"tr\":null}', 'verandas', '{\"en\":\"Beschermd tegen regen en kou, het hele jaar door.\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"tr\":null}', '{\"en\":\"<p dir=\\\"rtl\\\">حديقة شتوية أنيقة تحميك من مطر وبرد الشتاء. استمتع بمساحتك الخارجية على مدار السنة، براحة تامة وفي مأمن من تقلبات الطقس.<\\/p>\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"tr\":null}', '{\"Antraciet RAL 7016\":\"3\"}', NULL, '[{\"question\":\"\\u0647\\u0644 \\u0647\\u0630\\u0627 \\u0627\\u0644\\u0645\\u0646\\u062a\\u062c \\u0645\\u0646\\u0627\\u0633\\u0628 \\u0644\\u0644\\u0635\\u064a\\u0641 \\u0648\\u0627\\u0644\\u0634\\u062a\\u0627\\u0621\",\"answer\":\"\\u0646\\u0639\\u0645 \\u0645\\u0646\\u0627\\u0633\\u0628\"}]', '[{\"image\":\"products\\/stories\\/01M37D9W10SZ90FWWE03ZZW8WT.jpeg\",\"title\":\"Amsterdam\",\"location\":\"Amsterdam\"}]', NULL, NULL, 1500.00, 10, 1, 0, '2026-09-22 16:31:11', '2026-09-24 10:41:50', '2026-09-24 10:41:50');

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`name`)),
  `slug` varchar(255) NOT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `name`, `slug`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(6, '{\"en\":\"Winter Gardens\",\"ar\":\"الحدائق الشتوية (الـفيرندا)\",\"nl\":\"Wintertuinen (Veranda’s)\",\"de\":\"Wintergärten\",\"fr\":\"Jardins d’hiver\",\"tr\":\"Kış Bahçeleri\"}', 'verandas', '{\"en\":\"<p>Create a comfortable outdoor living space you can enjoy all year round. Our custom-made verandas and winter gardens combine modern design, natural light and protection from the weather.<\\/p>\",\"ar\":\"<p dir=\\\"rtl\\\">حوّل مساحتك الخارجية إلى مكان مريح يمكنك الاستمتاع به طوال العام. نصمم ونركّب حدائق شتوية وفيرندا عصرية حسب المقاس، تجمع بين الأناقة والإضاءة الطبيعية والحماية من تقلبات الطقس.<\\/p>\",\"nl\":\"<p>Geniet het hele jaar door van uw buitenruimte. Onze veranda’s en wintertuinen worden volledig op maat gemaakt en combineren een moderne uitstraling met veel daglicht en optimale bescherming tegen het weer.<\\/p>\",\"de\":\"<p>Genießen Sie Ihren Außenbereich das ganze Jahr über. Unsere maßgefertigten Terrassenüberdachungen und Wintergärten verbinden modernes Design, viel Tageslicht und zuverlässigen Schutz vor Wind und Wetter.<\\/p>\",\"fr\":\"<p>Profitez de votre espace extérieur tout au long de l’année. Nos vérandas et jardins d’hiver sur mesure allient design moderne, luminosité naturelle et protection optimale contre les intempéries.<\\/p>\",\"tr\":\"<p>Dış alanınızı yıl boyunca keyifle kullanabileceğiniz konforlu bir yaşam alanına dönüştürün. Ölçüye özel veranda ve kış bahçesi çözümlerimiz modern tasarımı, doğal ışığı ve hava koşullarına karşı korumayı bir araya getirir.<\\/p>\"}', 1, 1, '2026-09-20 15:38:05', '2026-09-20 15:38:49'),
(8, '{\"en\":\"Window & Door Frames\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"tr\":null}', 'Window & Door Frames', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"tr\":null}', 3, 1, '2026-09-24 10:35:06', '2026-09-24 10:38:37'),
(9, '{\"en\":\"Patio Cover\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"tr\":null}', 'Patio Cover', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"tr\":null}', 2, 1, '2026-09-24 10:37:21', '2026-09-24 10:40:47');

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `rating` int(11) NOT NULL,
  `review` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`review`)),
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_reviews`
--

INSERT INTO `product_reviews` (`id`, `product_id`, `customer_name`, `email`, `rating`, `review`, `is_approved`, `created_at`, `updated_at`) VALUES
(8, 13, 'Joy', 'joy@gmail.com', 4, '{\"en\":\"aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"tr\":null}', 1, '2026-09-20 15:59:34', '2026-09-24 12:14:26');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quote_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`name`)),
  `status` varchar(255) NOT NULL DEFAULT 'planned',
  `progress` int(11) NOT NULL DEFAULT 0,
  `priority` varchar(255) NOT NULL DEFAULT 'medium',
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `tasks` longtext DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `technical_specs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`technical_specs`)),
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `challenge` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`challenge`)),
  `solution` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`solution`)),
  `result` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`result`)),
  `project_photos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`project_photos`)),
  `project_documents` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`project_documents`)),
  `location` varchar(255) DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `show_on_homepage` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `order_id`, `quote_id`, `customer_id`, `name`, `status`, `progress`, `priority`, `description`, `start_date`, `end_date`, `tasks`, `notes`, `technical_specs`, `features`, `challenge`, `solution`, `result`, `project_photos`, `project_documents`, `location`, `assigned_to`, `show_on_homepage`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, NULL, 2, '{\"en\":\"luxe veranda\",\"ar\":\"تركيب - Berg Architects\",\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', 'in_progress', 0, 'medium', '{\"en\":\"Installation project for Berg Architects. Scope includes Security Roller Shutter 3×2.5m, Sliding Glass Wall 6m, Bioclimatic Pergola 4×3m, Security Roller Shutter 3×2.5m.\",\"ar\":\"مشروع تركيب لـ Berg Architects. النطاق يشمل Security Roller Shutter 3×2.5m, Sliding Glass Wall 6m, Bioclimatic Pergola 4×3m, Security Roller Shutter 3×2.5m.\",\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '2026-04-16', '2026-06-10', NULL, '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Triple-Glazed, Solar-Protective\",\"Thermal Insulation\":\"Uf 1.1 W\\/m\\u00b2K\",\"Wind Load Class\":\"C5 \\/ B5\",\"Surface Finish\":\"Textured Powder Coating, RAL\",\"Gaskets\":\"EPDM, Colour-Matched\"}', '[{\"text\":\"Slim sightlines for maximum daylight\"},{\"text\":\"Weather-proof EPDM gaskets\"},{\"text\":\"Easy-to-clean surfaces\"},{\"text\":\"Integrated ventilation options\"}]', '{\"en\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"ar\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"nl\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"ar\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"nl\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":\"A seamless installation that increased natural light and added significant value to the property.\",\"ar\":\"A seamless installation that increased natural light and added significant value to the property.\",\"nl\":\"A seamless installation that increased natural light and added significant value to the property.\",\"de\":null,\"fr\":null,\"es\":null}', NULL, NULL, NULL, 1, 0, '2026-05-23 03:20:50', '2026-09-03 12:39:27', '2026-09-03 12:39:27'),
(2, 3, NULL, 3, '{\"en\":\"Installation - The Hague Luxury Homes\",\"ar\":\"تركيب - The Hague Luxury Homes\"}', 'in_progress', 0, 'medium', '{\"en\":\"Installation project for The Hague Luxury Homes. Scope includes Pergola with LED System 4×5m, Aluminium Casement Window, Winter Garden 5×4m.\",\"ar\":\"مشروع تركيب لـ The Hague Luxury Homes. النطاق يشمل Pergola with LED System 4×5m, Aluminium Casement Window, Winter Garden 5×4m.\"}', '2026-04-14', '2026-06-12', NULL, NULL, '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Laminated Safety Glass 44.2\",\"Thermal Insulation\":\"Uf 1.3 W\\/m\\u00b2K\",\"Sound Insulation\":\"Rw 42 dB\",\"Colour Options\":\"Anthracite, White, Custom RAL\",\"Gaskets\":\"EPDM, Colour-Matched\"}', '[{\"text\":\"Superior thermal insulation\"},{\"text\":\"Shatter-proof safety glass\"},{\"text\":\"Sleek minimalist design\"},{\"text\":\"Durable 25-year structural warranty\"}]', '{\"en\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\",\"ar\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\",\"nl\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\"}', '{\"en\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\",\"ar\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\",\"nl\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\"}', '{\"en\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\",\"ar\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\",\"nl\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\"}', NULL, NULL, NULL, 1, 0, '2026-05-23 03:20:51', '2026-09-03 12:39:30', '2026-09-03 12:39:30'),
(3, 4, NULL, 5, '{\"en\":\"Installation - Eindhoven Tech Park\",\"ar\":\"تركيب - Eindhoven Tech Park\"}', 'completed', 0, 'medium', '{\"en\":\"Installation project for Eindhoven Tech Park. Scope includes Winter Garden Compact 3×3m, Winter Garden 5×4m, Sliding Glass Wall 6m.\",\"ar\":\"مشروع تركيب لـ Eindhoven Tech Park. النطاق يشمل Winter Garden Compact 3×3m, Winter Garden 5×4m, Sliding Glass Wall 6m.\"}', '2026-05-13', '2026-05-18', NULL, NULL, '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Double-Glazed, Low-E (4-16-4)\",\"Thermal Insulation\":\"Uf 1.4 W\\/m\\u00b2K\",\"Wind Load Class\":\"C5 \\/ B5\",\"Surface Finish\":\"Textured Powder Coating, RAL\",\"Colour Options\":\"Anthracite, White, Silver, Custom RAL\"}', '[{\"text\":\"Energy-efficient thermal break profiles\"},{\"text\":\"Custom RAL powder coating\"},{\"text\":\"Certified by European standards\"},{\"text\":\"Low-maintenance aluminium finish\"}]', '{\"en\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\",\"ar\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\",\"nl\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\"}', '{\"en\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\",\"ar\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\",\"nl\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\"}', '{\"en\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\",\"ar\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\",\"nl\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\"}', NULL, NULL, NULL, 1, 0, '2026-05-23 03:20:51', '2026-09-03 12:39:32', '2026-09-03 12:39:32'),
(4, 5, NULL, 5, '{\"en\":\"Installation - Eindhoven Tech Park\",\"ar\":\"تركيب - Eindhoven Tech Park\"}', 'in_progress', 0, 'medium', '{\"en\":\"Installation project for Eindhoven Tech Park. Scope includes Bioclimatic Pergola 4×3m.\",\"ar\":\"مشروع تركيب لـ Eindhoven Tech Park. النطاق يشمل Bioclimatic Pergola 4×3m.\"}', '2026-04-29', '2026-06-18', NULL, NULL, '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Triple-Glazed, Solar-Protective\",\"Thermal Insulation\":\"Uf 1.1 W\\/m\\u00b2K\",\"Wind Load Class\":\"C5 \\/ B5\",\"Surface Finish\":\"Textured Powder Coating, RAL\",\"Gaskets\":\"EPDM, Colour-Matched\"}', '[{\"text\":\"Slim sightlines for maximum daylight\"},{\"text\":\"Weather-proof EPDM gaskets\"},{\"text\":\"Easy-to-clean surfaces\"},{\"text\":\"Integrated ventilation options\"}]', '{\"en\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"ar\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"nl\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\"}', '{\"en\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"ar\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"nl\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\"}', '{\"en\":\"A seamless installation that increased natural light and added significant value to the property.\",\"ar\":\"A seamless installation that increased natural light and added significant value to the property.\",\"nl\":\"A seamless installation that increased natural light and added significant value to the property.\"}', NULL, NULL, NULL, 1, 0, '2026-05-23 03:20:51', '2026-09-03 12:39:34', '2026-09-03 12:39:34'),
(5, NULL, NULL, 1, '{\"en\":\"Private Luxury Villa Pergola\",\"ar\":\"فيلا خاصة فاخرة - برجولة\"}', 'in_progress', 65, 'high', NULL, '2026-03-01', '2026-06-15', NULL, NULL, '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Laminated Safety Glass 44.2\",\"Thermal Insulation\":\"Uf 1.3 W\\/m\\u00b2K\",\"Sound Insulation\":\"Rw 42 dB\",\"Colour Options\":\"Anthracite, White, Custom RAL\",\"Gaskets\":\"EPDM, Colour-Matched\"}', '[{\"text\":\"Superior thermal insulation\"},{\"text\":\"Shatter-proof safety glass\"},{\"text\":\"Sleek minimalist design\"},{\"text\":\"Durable 25-year structural warranty\"}]', '{\"en\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\",\"ar\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\",\"nl\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\"}', '{\"en\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\",\"ar\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\",\"nl\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\"}', '{\"en\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\",\"ar\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\",\"nl\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\"}', NULL, NULL, 'Amsterdam', 5, 0, '2026-05-23 03:20:51', '2026-09-03 12:39:38', '2026-09-03 12:39:38'),
(6, NULL, NULL, 2, '{\"en\":\"Modern Lakefront Winter Garden\",\"ar\":\"حديقة شتوية حديثة على البحيرة\",\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', 'in_progress', 40, 'high', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '2026-02-15', '2026-07-01', NULL, '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Double-Glazed, Low-E (4-16-4)\",\"Thermal Insulation\":\"Uf 1.4 W\\/m\\u00b2K\",\"Wind Load Class\":\"C5 \\/ B5\",\"Surface Finish\":\"Textured Powder Coating, RAL\",\"Colour Options\":\"Anthracite, White, Silver, Custom RAL\"}', '[{\"text\":\"Energy-efficient thermal break profiles\"},{\"text\":\"Custom RAL powder coating\"},{\"text\":\"Certified by European standards\"},{\"text\":\"Low-maintenance aluminium finish\"}]', '{\"en\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\",\"ar\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\",\"nl\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\",\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\",\"ar\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\",\"nl\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\",\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\",\"ar\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\",\"nl\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\",\"de\":null,\"fr\":null,\"es\":null}', NULL, NULL, 'Antwerp, BE', 5, 0, '2026-05-23 03:20:51', '2026-09-03 12:39:40', '2026-09-03 12:39:40'),
(7, NULL, NULL, 3, '{\"en\":\"Corporate Executive Garden\",\"ar\":\"حديقة تنفيذية للشركات\"}', 'completed', 100, 'low', NULL, '2026-04-01', '2026-05-15', NULL, NULL, '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Triple-Glazed, Solar-Protective\",\"Thermal Insulation\":\"Uf 1.1 W\\/m\\u00b2K\",\"Wind Load Class\":\"C5 \\/ B5\",\"Surface Finish\":\"Textured Powder Coating, RAL\",\"Gaskets\":\"EPDM, Colour-Matched\"}', '[{\"text\":\"Slim sightlines for maximum daylight\"},{\"text\":\"Weather-proof EPDM gaskets\"},{\"text\":\"Easy-to-clean surfaces\"},{\"text\":\"Integrated ventilation options\"}]', '{\"en\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"ar\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"nl\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\"}', '{\"en\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"ar\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"nl\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\"}', '{\"en\":\"A seamless installation that increased natural light and added significant value to the property.\",\"ar\":\"A seamless installation that increased natural light and added significant value to the property.\",\"nl\":\"A seamless installation that increased natural light and added significant value to the property.\"}', NULL, NULL, 'Berlin, DE', 5, 0, '2026-05-23 03:20:51', '2026-09-03 12:39:43', '2026-09-03 12:39:43'),
(8, NULL, NULL, 4, '{\"en\":\"Sustainable Home Garage Set\",\"ar\":\"مجموعة جراج منزل مستدام\"}', 'on_hold', 15, 'medium', NULL, '2026-05-01', '2026-08-30', NULL, NULL, '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Laminated Safety Glass 44.2\",\"Thermal Insulation\":\"Uf 1.3 W\\/m\\u00b2K\",\"Sound Insulation\":\"Rw 42 dB\",\"Colour Options\":\"Anthracite, White, Custom RAL\",\"Gaskets\":\"EPDM, Colour-Matched\"}', '[{\"text\":\"Superior thermal insulation\"},{\"text\":\"Shatter-proof safety glass\"},{\"text\":\"Sleek minimalist design\"},{\"text\":\"Durable 25-year structural warranty\"}]', '{\"en\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\",\"ar\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\",\"nl\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\"}', '{\"en\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\",\"ar\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\",\"nl\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\"}', '{\"en\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\",\"ar\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\",\"nl\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\"}', NULL, NULL, 'Rotterdam, NL', 5, 0, '2026-05-23 03:20:51', '2026-09-03 12:39:46', '2026-09-03 12:39:46'),
(9, NULL, NULL, 5, '{\"en\":\"Smart Zonwering Pergola\",\"ar\":\"برجولة ذكية للتظليل\"}', 'in_progress', 80, 'high', NULL, '2026-04-20', '2026-06-01', NULL, NULL, '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Double-Glazed, Low-E (4-16-4)\",\"Thermal Insulation\":\"Uf 1.4 W\\/m\\u00b2K\",\"Wind Load Class\":\"C5 \\/ B5\",\"Surface Finish\":\"Textured Powder Coating, RAL\",\"Colour Options\":\"Anthracite, White, Silver, Custom RAL\"}', '[{\"text\":\"Energy-efficient thermal break profiles\"},{\"text\":\"Custom RAL powder coating\"},{\"text\":\"Certified by European standards\"},{\"text\":\"Low-maintenance aluminium finish\"}]', '{\"en\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\",\"ar\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\",\"nl\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\"}', '{\"en\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\",\"ar\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\",\"nl\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\"}', '{\"en\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\",\"ar\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\",\"nl\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\"}', NULL, NULL, 'Utrecht, NL', 5, 0, '2026-05-23 03:20:51', '2026-09-03 12:39:50', '2026-09-03 12:39:50'),
(10, NULL, NULL, 6, '{\"en\":\"Family Garden Veranda\",\"ar\":\"فيرندا حديقة عائلية\",\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', 'scheduled', 0, 'medium', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '2026-06-01', '2026-07-15', NULL, '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Triple-Glazed, Solar-Protective\",\"Thermal Insulation\":\"Uf 1.1 W\\/m\\u00b2K\",\"Wind Load Class\":\"C5 \\/ B5\",\"Surface Finish\":\"Textured Powder Coating, RAL\",\"Gaskets\":\"EPDM, Colour-Matched\"}', '[{\"text\":\"Slim sightlines for maximum daylight\"},{\"text\":\"Weather-proof EPDM gaskets\"},{\"text\":\"Easy-to-clean surfaces\"},{\"text\":\"Integrated ventilation options\"}]', '{\"en\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"ar\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"nl\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"ar\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"nl\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":\"A seamless installation that increased natural light and added significant value to the property.\",\"ar\":\"A seamless installation that increased natural light and added significant value to the property.\",\"nl\":\"A seamless installation that increased natural light and added significant value to the property.\",\"de\":null,\"fr\":null,\"es\":null}', NULL, NULL, 'Eindhoven, NL', 5, 0, '2026-05-23 03:20:51', '2026-09-03 12:44:54', '2026-09-03 12:44:54'),
(11, NULL, NULL, 7, '{\"en\":\"Canal House Renovation\",\"ar\":\"ترميم منزل على القناة\"}', 'on_hold', 15, 'medium', NULL, '2026-05-01', '2026-08-30', NULL, NULL, '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Laminated Safety Glass 44.2\",\"Thermal Insulation\":\"Uf 1.3 W\\/m\\u00b2K\",\"Sound Insulation\":\"Rw 42 dB\",\"Colour Options\":\"Anthracite, White, Custom RAL\",\"Gaskets\":\"EPDM, Colour-Matched\"}', '[{\"text\":\"Superior thermal insulation\"},{\"text\":\"Shatter-proof safety glass\"},{\"text\":\"Sleek minimalist design\"},{\"text\":\"Durable 25-year structural warranty\"}]', '{\"en\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\",\"ar\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\",\"nl\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\"}', '{\"en\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\",\"ar\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\",\"nl\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\"}', '{\"en\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\",\"ar\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\",\"nl\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\"}', NULL, NULL, 'Amsterdam', 5, 0, '2026-05-23 03:20:51', '2026-09-03 12:44:57', '2026-09-03 12:44:57'),
(12, NULL, NULL, 1, '{\"en\":\"Shopfront Installation\",\"ar\":\"تركيب واجهة محل\"}', 'in_progress', 80, 'high', NULL, '2026-04-20', '2026-06-01', NULL, NULL, '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Double-Glazed, Low-E (4-16-4)\",\"Thermal Insulation\":\"Uf 1.4 W\\/m\\u00b2K\",\"Wind Load Class\":\"C5 \\/ B5\",\"Surface Finish\":\"Textured Powder Coating, RAL\",\"Colour Options\":\"Anthracite, White, Silver, Custom RAL\"}', '[{\"text\":\"Energy-efficient thermal break profiles\"},{\"text\":\"Custom RAL powder coating\"},{\"text\":\"Certified by European standards\"},{\"text\":\"Low-maintenance aluminium finish\"}]', '{\"en\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\",\"ar\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\",\"nl\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\"}', '{\"en\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\",\"ar\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\",\"nl\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\"}', '{\"en\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\",\"ar\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\",\"nl\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\"}', NULL, NULL, 'Haarlem', 5, 0, '2026-05-23 03:20:51', '2026-09-03 12:44:59', '2026-09-03 12:44:59'),
(13, NULL, NULL, 2, '{\"en\":\"Glass Roof Repair\",\"ar\":\"إصلاح سقف زجاجي\"}', 'scheduled', 0, 'medium', NULL, '2026-06-01', '2026-07-15', NULL, NULL, '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Triple-Glazed, Solar-Protective\",\"Thermal Insulation\":\"Uf 1.1 W\\/m\\u00b2K\",\"Wind Load Class\":\"C5 \\/ B5\",\"Surface Finish\":\"Textured Powder Coating, RAL\",\"Gaskets\":\"EPDM, Colour-Matched\"}', '[{\"text\":\"Slim sightlines for maximum daylight\"},{\"text\":\"Weather-proof EPDM gaskets\"},{\"text\":\"Easy-to-clean surfaces\"},{\"text\":\"Integrated ventilation options\"}]', '{\"en\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"ar\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"nl\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\"}', '{\"en\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"ar\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"nl\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\"}', '{\"en\":\"A seamless installation that increased natural light and added significant value to the property.\",\"ar\":\"A seamless installation that increased natural light and added significant value to the property.\",\"nl\":\"A seamless installation that increased natural light and added significant value to the property.\"}', NULL, NULL, 'Amsterdam', 5, 0, '2026-05-23 03:20:51', '2026-09-03 12:45:03', '2026-09-03 12:45:03'),
(14, NULL, NULL, 1, '{\"en\":\"Project from Q-2026-0001\"}', 'pending', 0, 'medium', '{\"en\":\"Project created from quote Q-2026-0001\"}', '2026-07-05', NULL, NULL, '{\"en\":\"Converted from quote.\"}', '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Laminated Safety Glass 44.2\",\"Thermal Insulation\":\"Uf 1.3 W\\/m\\u00b2K\",\"Sound Insulation\":\"Rw 42 dB\",\"Colour Options\":\"Anthracite, White, Custom RAL\",\"Gaskets\":\"EPDM, Colour-Matched\"}', '[{\"text\":\"Superior thermal insulation\"},{\"text\":\"Shatter-proof safety glass\"},{\"text\":\"Sleek minimalist design\"},{\"text\":\"Durable 25-year structural warranty\"}]', '{\"en\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\",\"ar\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\",\"nl\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\"}', '{\"en\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\",\"ar\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\",\"nl\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\"}', '{\"en\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\",\"ar\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\",\"nl\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\"}', NULL, NULL, NULL, NULL, 0, '2026-07-05 08:13:12', '2026-09-03 12:44:33', '2026-09-03 12:44:33'),
(15, 7, NULL, 9, '{\"en\":\"Project from Q-20260705-0021\"}', 'pending', 0, 'medium', '{\"en\":\"Project created from quote Q-20260705-0021\"}', '2026-07-05', NULL, NULL, '{\"en\":\"Converted from quote.\"}', '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Double-Glazed, Low-E (4-16-4)\",\"Thermal Insulation\":\"Uf 1.4 W\\/m\\u00b2K\",\"Wind Load Class\":\"C5 \\/ B5\",\"Surface Finish\":\"Textured Powder Coating, RAL\",\"Colour Options\":\"Anthracite, White, Silver, Custom RAL\"}', '[{\"text\":\"Energy-efficient thermal break profiles\"},{\"text\":\"Custom RAL powder coating\"},{\"text\":\"Certified by European standards\"},{\"text\":\"Low-maintenance aluminium finish\"}]', '{\"en\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\",\"ar\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\",\"nl\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\"}', '{\"en\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\",\"ar\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\",\"nl\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\"}', '{\"en\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\",\"ar\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\",\"nl\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\"}', NULL, NULL, NULL, NULL, 0, '2026-07-05 08:14:11', '2026-09-03 12:44:35', '2026-09-03 12:44:35'),
(16, NULL, NULL, 1, '{\"en\":\"Project from Q-2026-0001\"}', 'pending', 0, 'medium', '{\"en\":\"Project created from quote Q-2026-0001\"}', '2026-07-05', NULL, NULL, '{\"en\":\"Converted from quote.\"}', '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Triple-Glazed, Solar-Protective\",\"Thermal Insulation\":\"Uf 1.1 W\\/m\\u00b2K\",\"Wind Load Class\":\"C5 \\/ B5\",\"Surface Finish\":\"Textured Powder Coating, RAL\",\"Gaskets\":\"EPDM, Colour-Matched\"}', '[{\"text\":\"Slim sightlines for maximum daylight\"},{\"text\":\"Weather-proof EPDM gaskets\"},{\"text\":\"Easy-to-clean surfaces\"},{\"text\":\"Integrated ventilation options\"}]', '{\"en\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"ar\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"nl\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\"}', '{\"en\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"ar\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"nl\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\"}', '{\"en\":\"A seamless installation that increased natural light and added significant value to the property.\",\"ar\":\"A seamless installation that increased natural light and added significant value to the property.\",\"nl\":\"A seamless installation that increased natural light and added significant value to the property.\"}', NULL, NULL, NULL, NULL, 0, '2026-07-05 17:29:46', '2026-09-03 12:44:37', '2026-09-03 12:44:37'),
(17, NULL, NULL, 1, '{\"en\":\"Project from Q-2026-0001\"}', 'pending', 0, 'medium', '{\"en\":\"Project created from quote Q-2026-0001\"}', '2026-07-05', NULL, NULL, '{\"en\":\"Converted from quote.\"}', '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Laminated Safety Glass 44.2\",\"Thermal Insulation\":\"Uf 1.3 W\\/m\\u00b2K\",\"Sound Insulation\":\"Rw 42 dB\",\"Colour Options\":\"Anthracite, White, Custom RAL\",\"Gaskets\":\"EPDM, Colour-Matched\"}', '[{\"text\":\"Superior thermal insulation\"},{\"text\":\"Shatter-proof safety glass\"},{\"text\":\"Sleek minimalist design\"},{\"text\":\"Durable 25-year structural warranty\"}]', '{\"en\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\",\"ar\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\",\"nl\":\"The installation had to withstand harsh coastal weather while keeping interior comfort consistent year-round.\"}', '{\"en\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\",\"ar\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\",\"nl\":\"We specified corrosion-resistant profiles, enhanced wind-load engineering and high-grade insulation for durability in exposed conditions.\"}', '{\"en\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\",\"ar\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\",\"nl\":\"Years later the installation performs flawlessly with zero maintenance issues reported by the owner.\"}', NULL, NULL, NULL, NULL, 0, '2026-07-05 17:58:31', '2026-09-03 12:44:39', '2026-09-03 12:44:39'),
(18, 8, NULL, 9, '{\"en\":\"Project from Q-20260706-0024\"}', 'pending', 0, 'medium', '{\"en\":\"Project created from quote Q-20260706-0024\"}', '2026-07-06', NULL, NULL, '{\"en\":\"Converted from quote.\"}', '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Double-Glazed, Low-E (4-16-4)\",\"Thermal Insulation\":\"Uf 1.4 W\\/m\\u00b2K\",\"Wind Load Class\":\"C5 \\/ B5\",\"Surface Finish\":\"Textured Powder Coating, RAL\",\"Colour Options\":\"Anthracite, White, Silver, Custom RAL\"}', '[{\"text\":\"Energy-efficient thermal break profiles\"},{\"text\":\"Custom RAL powder coating\"},{\"text\":\"Certified by European standards\"},{\"text\":\"Low-maintenance aluminium finish\"}]', '{\"en\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\",\"ar\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\",\"nl\":\"The client required a large-scale aluminium installation that would fit seamlessly into a modern architectural design while meeting strict energy-efficiency targets.\"}', '{\"en\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\",\"ar\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\",\"nl\":\"AZ designed and delivered a fully bespoke aluminium system with thermal-break profiles and high-performance glazing, manufactured and installed by our certified team.\"}', '{\"en\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\",\"ar\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\",\"nl\":\"The project was completed on schedule, achieving excellent thermal performance and a modern aesthetic the client was delighted with.\"}', NULL, NULL, NULL, NULL, 0, '2026-07-06 02:45:23', '2026-09-03 12:44:41', '2026-09-03 12:44:41'),
(19, 9, NULL, 1, '{\"en\":\"Project from Q-2026-0001\"}', 'pending', 0, 'medium', '{\"en\":\"Project created from quote Q-2026-0001\"}', '2026-07-23', NULL, NULL, '{\"en\":\"Converted from quote. Configurator data: null\"}', '{\"Frame Material\":\"High-Grade Extruded Aluminium 6063-T6\",\"Glass Type\":\"Triple-Glazed, Solar-Protective\",\"Thermal Insulation\":\"Uf 1.1 W\\/m\\u00b2K\",\"Wind Load Class\":\"C5 \\/ B5\",\"Surface Finish\":\"Textured Powder Coating, RAL\",\"Gaskets\":\"EPDM, Colour-Matched\"}', '[{\"text\":\"Slim sightlines for maximum daylight\"},{\"text\":\"Weather-proof EPDM gaskets\"},{\"text\":\"Easy-to-clean surfaces\"},{\"text\":\"Integrated ventilation options\"}]', '{\"en\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"ar\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\",\"nl\":\"Space constraints and a challenging building envelope demanded a custom-engineered solution with minimal visual impact.\"}', '{\"en\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"ar\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\",\"nl\":\"Our engineers developed a tailored configuration using slim-profile sections and custom-fabricated components to maximise usable space.\"}', '{\"en\":\"A seamless installation that increased natural light and added significant value to the property.\",\"ar\":\"A seamless installation that increased natural light and added significant value to the property.\",\"nl\":\"A seamless installation that increased natural light and added significant value to the property.\"}', NULL, NULL, NULL, NULL, 0, '2026-07-23 05:48:14', '2026-09-03 12:44:44', '2026-09-03 12:44:44'),
(24, NULL, NULL, 15, '{\"en\":\"TT Project\"}', 'planned', 0, 'medium', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-31 12:39:07', '2026-09-03 12:44:46', '2026-09-03 12:44:46'),
(29, NULL, NULL, 1, '{\"nl\":\"Project from Q-2026-0001\"}', 'pending', 0, 'medium', '{\"nl\":\"Project created from quote Q-2026-0001\"}', '2026-07-31', NULL, NULL, '{\"en\":\"Converted from quote.\"}', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-07-31 19:48:38', '2026-09-03 12:44:48', '2026-09-03 12:44:48'),
(30, 3, NULL, 20, '{\"en\":\"Veranda\",\"ar\":null,\"nl\":\"Project from Q-20260903-0026\",\"de\":null,\"fr\":null,\"es\":null}', 'in_progress', 23, 'medium', '{\"en\":null,\"ar\":null,\"nl\":\"Project created from quote Q-20260903-0026\",\"de\":null,\"fr\":null,\"es\":null}', '2026-09-03', '2026-09-30', NULL, '{\"en\":\"Converted from quote.\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '[]', '[]', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', NULL, NULL, 'Surinamestraat 62', 2, 0, '2026-09-03 11:22:29', '2026-09-06 21:37:42', '2026-09-06 21:37:42'),
(31, NULL, NULL, 20, '{\"nl\":\"Project from Q-20260903-0026\"}', 'pending', 0, 'medium', '{\"nl\":\"Project created from quote Q-20260903-0026\"}', '2026-09-03', NULL, NULL, '{\"en\":\"Converted from quote.\"}', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-09-03 12:55:19', '2026-09-06 21:37:40', '2026-09-06 21:37:40'),
(32, 11, 30, 23, '{\"en\":\"Veramda\",\"ar\":null,\"nl\":\"Custom Veranda\",\"de\":null,\"fr\":null,\"es\":null}', 'active', 13, 'high', '{\"en\":null,\"ar\":null,\"nl\":\"Project created from quote Q-20260906-0030\",\"de\":null,\"fr\":null,\"es\":null}', '2026-09-06', NULL, NULL, '{\"en\":\"Converted from quote. Configurator data: {\\\"width\\\":4,\\\"depth\\\":3,\\\"area\\\":12,\\\"selections\\\":{\\\"gutter\\\":{\\\"group_name\\\":\\\"Gutter\\\",\\\"option_id\\\":40,\\\"option_name\\\":\\\"Premium Gutter\\\",\\\"price_adjustment\\\":\\\"350.00\\\",\\\"color_code\\\":null},\\\"colour\\\":{\\\"group_name\\\":\\\"Colour\\\",\\\"option_id\\\":47,\\\"option_name\\\":\\\"RAL 1019 Beige Grey\\\",\\\"price_adjustment\\\":\\\"200.00\\\",\\\"color_code\\\":\\\"#C2B6A4\\\"},\\\"roof\\\":{\\\"group_name\\\":\\\"Roof Material\\\",\\\"option_id\\\":54,\\\"option_name\\\":\\\"Tempered Glass Tinted\\\",\\\"price_adjustment\\\":\\\"1500.00\\\",\\\"color_code\\\":null},\\\"left_side\\\":{\\\"group_name\\\":\\\"Left Side\\\",\\\"option_id\\\":59,\\\"option_name\\\":\\\"Sliding Glass\\\",\\\"price_adjustment\\\":\\\"2200.00\\\",\\\"color_code\\\":null},\\\"right_side\\\":{\\\"group_name\\\":\\\"Right Side\\\",\\\"option_id\\\":64,\\\"option_name\\\":\\\"Sliding Glass\\\",\\\"price_adjustment\\\":\\\"2200.00\\\",\\\"color_code\\\":null},\\\"front\\\":{\\\"group_name\\\":\\\"Front\\\",\\\"option_id\\\":68,\\\"option_name\\\":\\\"Sliding Glass\\\",\\\"price_adjustment\\\":\\\"3500.00\\\",\\\"color_code\\\":null},\\\"sun_protection\\\":{\\\"group_name\\\":\\\"Sun Protection\\\",\\\"option_id\\\":72,\\\"option_name\\\":\\\"Outdoor Awning\\\",\\\"price_adjustment\\\":\\\"1800.00\\\",\\\"color_code\\\":null},\\\"lighting\\\":{\\\"group_name\\\":\\\"Lighting\\\",\\\"option_id\\\":76,\\\"option_name\\\":\\\"Premium LED System\\\",\\\"price_adjustment\\\":\\\"1100.00\\\",\\\"color_code\\\":null}},\\\"base_price\\\":2800,\\\"options_adjustment\\\":12850,\\\"subtotal\\\":15650,\\\"vat\\\":3286.5,\\\"total\\\":18936.5}\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '[]', '[]', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', NULL, NULL, 'Surinamestraat 6', NULL, 0, '2026-09-06 21:27:45', '2026-09-09 13:04:38', '2026-09-09 13:04:38'),
(33, 16, 39, 9, '{\"nl\":\"Custom Veranda\"}', 'completed', 0, 'medium', '{\"nl\":\"Project created from quote Q-20260909-0039\"}', '2026-09-09', NULL, NULL, '{\"en\":\"Converted from quote.\"}', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Elmoalmeen street', NULL, 0, '2026-09-09 19:40:37', '2026-09-16 17:56:38', NULL),
(34, 17, 41, 23, '{\"nl\":\"Custom Veranda\"}', 'active', 0, 'medium', '{\"nl\":\"Project created from quote Q-20260909-0041\"}', '2026-09-09', NULL, NULL, '{\"en\":\"Converted from quote.\"}', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Surinamestraat 6', NULL, 0, '2026-09-09 21:22:36', '2026-09-09 21:22:36', NULL),
(35, 17, 41, 23, '{\"en\":\"Veranda\",\"ar\":null,\"nl\":\"Custom Veranda\",\"de\":null,\"fr\":null,\"es\":null}', 'active', 5, 'medium', '{\"en\":null,\"ar\":null,\"nl\":\"Project created from quote Q-20260909-0041\",\"de\":null,\"fr\":null,\"es\":null}', '2026-09-10', '2026-09-24', NULL, '{\"en\":\"Converted from quote.\",\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null,\"0\":{\"text\":\"سيسي\",\"created_at\":\"2026-09-17 09:50:21\"},\"1\":{\"text\":\"سيسي\",\"created_at\":\"2026-09-17 09:50:24\"}}', '{\"kleur\":\"zwart\"}', '[]', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', NULL, NULL, 'Surinamestraat 6', 1, 0, '2026-09-10 14:42:45', '2026-09-17 09:50:40', NULL),
(36, 18, 108, 9, '{\"nl\":\"Custom Veranda\"}', 'active', 50, 'medium', '{\"nl\":\"Project created from quote Q-20260918-0108\"}', '2026-09-18', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Elmoalmeen street', NULL, 0, '2026-09-18 18:17:10', '2026-09-18 18:29:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `project_activities`
--

CREATE TABLE `project_activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `old_value` varchar(255) DEFAULT NULL,
  `new_value` varchar(255) DEFAULT NULL,
  `happened_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_activities`
--

INSERT INTO `project_activities` (`id`, `project_id`, `user_id`, `action`, `label`, `description`, `old_value`, `new_value`, `happened_at`, `created_at`, `updated_at`) VALUES
(7, 24, NULL, 'created', 'Project created', NULL, NULL, NULL, '2026-07-31 12:39:07', '2026-07-31 12:39:07', '2026-07-31 12:39:07'),
(14, 29, 1, 'created', 'Project created', NULL, NULL, NULL, '2026-07-31 19:48:38', '2026-07-31 19:48:38', '2026-07-31 19:48:38'),
(15, 30, 1, 'created', 'Project created', NULL, NULL, NULL, '2026-09-03 11:22:29', '2026-09-03 11:22:29', '2026-09-03 11:22:29'),
(16, 30, 1, 'stage_started', 'Stage started', 'طلب عرض السعر', NULL, NULL, '2026-09-03 11:23:39', '2026-09-03 11:23:39', '2026-09-03 11:23:39'),
(17, 30, 1, 'stage_completed', 'Stage completed', 'طلب عرض السعر', NULL, NULL, '2026-09-03 11:23:44', '2026-09-03 11:23:44', '2026-09-03 11:23:44'),
(18, 30, 1, 'progress_changed', 'Progress changed', NULL, '0', '8', '2026-09-03 11:23:44', '2026-09-03 11:23:44', '2026-09-03 11:23:44'),
(19, 30, 1, 'stage_started', 'Stage started', 'إرسال العرض', NULL, NULL, '2026-09-03 11:24:55', '2026-09-03 11:24:55', '2026-09-03 11:24:55'),
(20, 30, 1, 'stage_completed', 'Stage completed', 'إرسال العرض', NULL, NULL, '2026-09-03 11:24:57', '2026-09-03 11:24:57', '2026-09-03 11:24:57'),
(21, 30, 1, 'progress_changed', 'Progress changed', NULL, '8', '15', '2026-09-03 11:24:57', '2026-09-03 11:24:57', '2026-09-03 11:24:57'),
(22, 30, 1, 'stage_started', 'Stage started', 'قبول العرض', NULL, NULL, '2026-09-03 11:25:13', '2026-09-03 11:25:13', '2026-09-03 11:25:13'),
(23, 30, 1, 'stage_completed', 'Stage completed', 'قبول العرض', NULL, NULL, '2026-09-03 11:25:15', '2026-09-03 11:25:15', '2026-09-03 11:25:15'),
(24, 30, 1, 'progress_changed', 'Progress changed', NULL, '15', '23', '2026-09-03 11:25:15', '2026-09-03 11:25:15', '2026-09-03 11:25:15'),
(25, 30, 1, 'stage_started', 'Stage started', 'التعاقد / الطلب', NULL, NULL, '2026-09-03 11:25:26', '2026-09-03 11:25:26', '2026-09-03 11:25:26'),
(26, 30, 1, 'stage_completed', 'Stage completed', 'التعاقد / الطلب', NULL, NULL, '2026-09-03 11:25:28', '2026-09-03 11:25:28', '2026-09-03 11:25:28'),
(27, 30, 1, 'progress_changed', 'Progress changed', NULL, '23', '31', '2026-09-03 11:25:28', '2026-09-03 11:25:28', '2026-09-03 11:25:28'),
(28, 30, 1, 'stage_skipped', 'Stage skipped', 'معاينة الموقع', NULL, NULL, '2026-09-03 11:25:32', '2026-09-03 11:25:32', '2026-09-03 11:25:32'),
(29, 30, 1, 'stage_started', 'Stage started', 'التركيب', NULL, NULL, '2026-09-03 11:50:38', '2026-09-03 11:50:38', '2026-09-03 11:50:38'),
(30, 30, 1, 'progress_changed', 'Progress changed', NULL, '31', '0', '2026-09-03 11:50:38', '2026-09-03 11:50:38', '2026-09-03 11:50:38'),
(31, 30, 1, 'stage_completed', 'Stage completed', 'التركيب', NULL, NULL, '2026-09-03 11:50:43', '2026-09-03 11:50:43', '2026-09-03 11:50:43'),
(32, 30, 1, 'progress_changed', 'Progress changed', NULL, '0', '8', '2026-09-03 11:50:43', '2026-09-03 11:50:43', '2026-09-03 11:50:43'),
(33, 30, 1, 'location_changed', 'Location changed', NULL, NULL, 'Surinamestraat 62', '2026-09-03 12:01:20', '2026-09-03 12:01:20', '2026-09-03 12:01:20'),
(34, 30, 1, 'status_changed', 'Status changed', NULL, 'pending', 'planned', '2026-09-03 12:16:50', '2026-09-03 12:16:50', '2026-09-03 12:16:50'),
(35, 30, 1, 'status_changed', 'Status changed', NULL, 'planned', 'on_hold', '2026-09-03 12:16:59', '2026-09-03 12:16:59', '2026-09-03 12:16:59'),
(36, 30, 1, 'stage_skipped', 'Stage skipped', 'طلب عرض السعر', NULL, NULL, '2026-09-03 12:17:17', '2026-09-03 12:17:17', '2026-09-03 12:17:17'),
(37, 30, 1, 'stage_skipped', 'Stage skipped', 'إرسال العرض', NULL, NULL, '2026-09-03 12:17:18', '2026-09-03 12:17:18', '2026-09-03 12:17:18'),
(38, 30, 1, 'stage_skipped', 'Stage skipped', 'قبول العرض', NULL, NULL, '2026-09-03 12:17:19', '2026-09-03 12:17:19', '2026-09-03 12:17:19'),
(39, 30, 1, 'stage_skipped', 'Stage skipped', 'التعاقد / الطلب', NULL, NULL, '2026-09-03 12:17:22', '2026-09-03 12:17:22', '2026-09-03 12:17:22'),
(40, 30, 1, 'stage_started', 'Stage started', 'معاينة الموقع', NULL, NULL, '2026-09-03 12:17:23', '2026-09-03 12:17:23', '2026-09-03 12:17:23'),
(41, 30, 1, 'stage_completed', 'Stage completed', 'معاينة الموقع', NULL, NULL, '2026-09-03 12:17:30', '2026-09-03 12:17:30', '2026-09-03 12:17:30'),
(42, 30, 1, 'progress_changed', 'Progress changed', NULL, '8', '15', '2026-09-03 12:17:30', '2026-09-03 12:17:30', '2026-09-03 12:17:30'),
(43, 30, 1, 'assigned_to_changed', 'Assigned To changed', NULL, NULL, '2', '2026-09-03 12:18:13', '2026-09-03 12:18:13', '2026-09-03 12:18:13'),
(44, 30, 1, 'stage_reset', 'Stage reset', 'التركيب', NULL, NULL, '2026-09-03 12:18:55', '2026-09-03 12:18:55', '2026-09-03 12:18:55'),
(45, 30, 1, 'progress_changed', 'Progress changed', NULL, '15', '8', '2026-09-03 12:18:55', '2026-09-03 12:18:55', '2026-09-03 12:18:55'),
(46, 30, 1, 'progress_changed', 'Progress changed', NULL, '8', '15', '2026-09-03 12:19:02', '2026-09-03 12:19:02', '2026-09-03 12:19:02'),
(47, 30, 1, 'stage_started', 'Stage started', 'القياس', NULL, NULL, '2026-09-03 12:25:08', '2026-09-03 12:25:08', '2026-09-03 12:25:08'),
(48, 30, 1, 'progress_changed', 'Progress changed', NULL, '15', '8', '2026-09-03 12:25:08', '2026-09-03 12:25:08', '2026-09-03 12:25:08'),
(49, 30, 1, 'stage_completed', 'Stage completed', 'القياس', NULL, NULL, '2026-09-03 12:25:11', '2026-09-03 12:25:11', '2026-09-03 12:25:11'),
(50, 30, 1, 'progress_changed', 'Progress changed', NULL, '8', '15', '2026-09-03 12:25:11', '2026-09-03 12:25:11', '2026-09-03 12:25:11'),
(51, 30, 1, 'status_changed', 'Status changed', NULL, 'on_hold', 'scheduled', '2026-09-03 12:42:11', '2026-09-03 12:42:11', '2026-09-03 12:42:11'),
(52, 30, 1, 'stage_started', 'Stage started', 'توريد المواد', NULL, NULL, '2026-09-03 12:54:36', '2026-09-03 12:54:36', '2026-09-03 12:54:36'),
(53, 30, 1, 'status_changed', 'Status changed', NULL, 'scheduled', 'in_progress', '2026-09-03 12:54:36', '2026-09-03 12:54:36', '2026-09-03 12:54:36'),
(54, 30, 1, 'stage_completed', 'Stage completed', 'توريد المواد', NULL, NULL, '2026-09-03 12:54:39', '2026-09-03 12:54:39', '2026-09-03 12:54:39'),
(55, 30, 1, 'progress_changed', 'Progress changed', NULL, '15', '23', '2026-09-03 12:54:39', '2026-09-03 12:54:39', '2026-09-03 12:54:39'),
(56, 31, 1, 'created', 'Project created', NULL, NULL, NULL, '2026-09-03 12:55:19', '2026-09-03 12:55:19', '2026-09-03 12:55:19'),
(57, 32, 1, 'created', 'Project created', NULL, NULL, NULL, '2026-09-06 21:27:45', '2026-09-06 21:27:45', '2026-09-06 21:27:45'),
(58, 32, 1, 'status_changed', 'Status changed', NULL, 'active', 'completed', '2026-09-07 16:58:06', '2026-09-07 16:58:06', '2026-09-07 16:58:06'),
(59, 32, 1, 'status_changed', 'Status changed', NULL, 'completed', 'active', '2026-09-07 16:58:14', '2026-09-07 16:58:14', '2026-09-07 16:58:14'),
(60, 32, 1, 'progress_changed', 'Progress changed', NULL, '0', '13', '2026-09-07 16:58:23', '2026-09-07 16:58:23', '2026-09-07 16:58:23'),
(61, 32, 1, 'priority_changed', 'Priority changed', NULL, 'medium', 'high', '2026-09-07 16:58:30', '2026-09-07 16:58:30', '2026-09-07 16:58:30'),
(62, 33, 1, 'created', 'Project created', NULL, NULL, NULL, '2026-09-09 19:40:37', '2026-09-09 19:40:37', '2026-09-09 19:40:37'),
(63, 34, 9, 'created', 'Project created', NULL, NULL, NULL, '2026-09-09 21:22:36', '2026-09-09 21:22:36', '2026-09-09 21:22:36'),
(64, 35, 9, 'created', 'Project created', NULL, NULL, NULL, '2026-09-10 14:42:45', '2026-09-10 14:42:45', '2026-09-10 14:42:45'),
(65, 35, 9, 'assigned_to_changed', 'Assigned To changed', NULL, NULL, '1', '2026-09-10 14:47:28', '2026-09-10 14:47:28', '2026-09-10 14:47:28'),
(66, 33, 1, 'stage_started', 'Stage started', 'fdgdf', NULL, NULL, '2026-09-16 17:56:32', '2026-09-16 17:56:32', '2026-09-16 17:56:32'),
(67, 33, 1, 'stage_completed', 'Stage completed', 'fdgdf', NULL, NULL, '2026-09-16 17:56:35', '2026-09-16 17:56:35', '2026-09-16 17:56:35'),
(68, 33, 1, 'status_changed', 'Status changed', NULL, 'active', 'completed', '2026-09-16 17:56:35', '2026-09-16 17:56:35', '2026-09-16 17:56:35'),
(69, 33, 1, 'progress_changed', 'Progress changed', NULL, '0', '100', '2026-09-16 17:56:35', '2026-09-16 17:56:35', '2026-09-16 17:56:35'),
(70, 33, 1, 'stage_reset', 'Stage reset', 'fdgdf', NULL, NULL, '2026-09-16 17:56:38', '2026-09-16 17:56:38', '2026-09-16 17:56:38'),
(71, 33, 1, 'progress_changed', 'Progress changed', NULL, '100', '0', '2026-09-16 17:56:38', '2026-09-16 17:56:38', '2026-09-16 17:56:38'),
(72, 33, 1, 'stage_skipped', 'Stage skipped', 'fdgdf', NULL, NULL, '2026-09-16 17:56:41', '2026-09-16 17:56:41', '2026-09-16 17:56:41'),
(73, 35, 1, 'progress_changed', 'Progress changed', NULL, '0', '5', '2026-09-17 09:50:40', '2026-09-17 09:50:40', '2026-09-17 09:50:40'),
(74, 36, 11, 'created', 'Project created', NULL, NULL, NULL, '2026-09-18 18:17:10', '2026-09-18 18:17:10', '2026-09-18 18:17:10'),
(75, 36, 11, 'stage_started', 'Stage started', 'first stage', NULL, NULL, '2026-09-18 18:29:02', '2026-09-18 18:29:02', '2026-09-18 18:29:02'),
(76, 36, 11, 'stage_skipped', 'Stage skipped', 'first stage', NULL, NULL, '2026-09-18 18:29:10', '2026-09-18 18:29:10', '2026-09-18 18:29:10'),
(77, 36, 11, 'stage_reset', 'Stage reset', 'first stage', NULL, NULL, '2026-09-18 18:29:17', '2026-09-18 18:29:17', '2026-09-18 18:29:17'),
(78, 36, 11, 'stage_started', 'Stage started', 'first stage', NULL, NULL, '2026-09-18 18:29:18', '2026-09-18 18:29:18', '2026-09-18 18:29:18'),
(79, 36, 11, 'stage_completed', 'Stage completed', 'first stage', NULL, NULL, '2026-09-18 18:29:19', '2026-09-18 18:29:19', '2026-09-18 18:29:19'),
(80, 36, 11, 'progress_changed', 'Progress changed', NULL, '0', '50', '2026-09-18 18:29:19', '2026-09-18 18:29:19', '2026-09-18 18:29:19');

-- --------------------------------------------------------

--
-- Table structure for table `project_milestones`
--

CREATE TABLE `project_milestones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `completed_date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_milestones`
--

INSERT INTO `project_milestones` (`id`, `project_id`, `title`, `description`, `due_date`, `completed_date`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Site Survey Completed', NULL, '2026-04-23', '2026-04-25', 'completed', 1, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(2, 1, 'Materials Delivered', NULL, '2026-05-03', '2026-05-05', 'completed', 2, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(3, 1, 'Installation Started', NULL, '2026-05-08', NULL, 'in_progress', 3, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(4, 1, 'Quality Inspection', NULL, '2026-06-02', NULL, 'pending', 4, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(5, 1, 'Project Handover', NULL, '2026-06-07', NULL, 'pending', 5, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(6, 2, 'Site Survey Completed', NULL, '2026-04-23', '2026-04-25', 'completed', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(7, 2, 'Materials Delivered', NULL, '2026-05-03', '2026-05-05', 'completed', 2, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(8, 2, 'Installation Started', NULL, '2026-05-08', NULL, 'in_progress', 3, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(9, 2, 'Quality Inspection', NULL, '2026-06-02', NULL, 'pending', 4, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(10, 2, 'Project Handover', NULL, '2026-06-07', NULL, 'pending', 5, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(11, 3, 'Site Survey Completed', NULL, '2026-04-23', '2026-04-25', 'completed', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(12, 3, 'Materials Delivered', NULL, '2026-05-03', '2026-05-05', 'completed', 2, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(13, 3, 'Installation Started', NULL, '2026-05-08', '2026-05-11', 'completed', 3, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(14, 3, 'Quality Inspection', NULL, '2026-05-18', '2026-05-20', 'completed', 4, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(15, 3, 'Project Handover', NULL, '2026-05-21', '2026-05-23', 'completed', 5, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(16, 4, 'Site Survey Completed', NULL, '2026-04-23', '2026-04-25', 'completed', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(17, 4, 'Materials Delivered', NULL, '2026-05-03', '2026-05-05', 'completed', 2, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(18, 4, 'Installation Started', NULL, '2026-05-08', NULL, 'in_progress', 3, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(19, 4, 'Quality Inspection', NULL, '2026-06-02', NULL, 'pending', 4, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(20, 4, 'Project Handover', NULL, '2026-06-07', NULL, 'pending', 5, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(21, 5, 'Site Survey', NULL, '2026-03-10', '2026-03-10', 'completed', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(22, 5, 'Materials Ordered', NULL, '2026-04-05', '2026-04-05', 'completed', 2, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(23, 5, 'Installation Start', NULL, '2026-05-01', '2026-05-01', 'completed', 3, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(24, 5, 'Final Inspection', NULL, '2026-06-15', NULL, 'pending', 4, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(25, 6, 'Site Survey', NULL, '2026-02-20', '2026-02-20', 'completed', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(26, 6, 'Materials Ordered', NULL, '2026-03-15', '2026-03-15', 'completed', 2, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(27, 6, 'Installation Start', NULL, '2026-04-10', NULL, 'in_progress', 3, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(28, 6, 'Final Inspection', NULL, '2026-07-01', NULL, 'pending', 4, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(29, 7, 'Site Survey', NULL, '2026-04-05', '2026-04-05', 'completed', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(30, 7, 'Materials Ordered', NULL, '2026-04-15', '2026-04-15', 'completed', 2, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(31, 7, 'Installation Start', NULL, '2026-04-25', '2026-04-25', 'completed', 3, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(32, 7, 'Final Inspection', NULL, '2026-05-15', '2026-05-15', 'completed', 4, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(33, 8, 'Site Survey', NULL, '2026-05-05', '2026-05-05', 'completed', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(34, 8, 'Materials Ordered', NULL, '2026-06-01', NULL, 'pending', 2, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(35, 8, 'Installation Start', NULL, '2026-07-01', NULL, 'in_progress', 3, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(36, 8, 'Final Inspection', NULL, '2026-08-30', NULL, 'pending', 4, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(37, 9, 'Site Survey', NULL, '2026-04-22', '2026-04-22', 'completed', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(38, 9, 'Materials Ordered', NULL, '2026-04-28', '2026-04-28', 'completed', 2, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(39, 9, 'Installation Start', NULL, '2026-05-05', '2026-05-05', 'completed', 3, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(40, 9, 'Final Inspection', NULL, '2026-06-01', NULL, 'pending', 4, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(41, 10, 'Site Survey', NULL, '2026-06-01', NULL, 'pending', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(42, 10, 'Materials Ordered', NULL, '2026-06-10', NULL, 'pending', 2, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(43, 10, 'Installation Start', NULL, '2026-06-20', NULL, 'in_progress', 3, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(44, 10, 'Final Inspection', NULL, '2026-07-15', NULL, 'pending', 4, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(45, 11, 'Site Survey', NULL, '2026-05-05', '2026-05-05', 'completed', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(46, 11, 'Permits Approved', NULL, '2026-06-01', NULL, 'pending', 2, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(47, 11, 'Renovation Start', NULL, '2026-07-01', NULL, 'in_progress', 3, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(48, 11, 'Final Handover', NULL, '2026-08-30', NULL, 'pending', 4, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(49, 12, 'Site Survey', NULL, '2026-04-22', '2026-04-22', 'completed', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(50, 12, 'Materials Ordered', NULL, '2026-04-28', '2026-04-28', 'completed', 2, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(51, 12, 'Framework Installed', NULL, '2026-05-10', '2026-05-10', 'completed', 3, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(52, 12, 'Final Inspection', NULL, '2026-06-01', NULL, 'pending', 4, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(53, 13, 'Site Inspection', NULL, '2026-06-01', NULL, 'pending', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(54, 13, 'Custom Glass Order', NULL, '2026-06-10', NULL, 'pending', 2, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(55, 13, 'Repair Work', NULL, '2026-06-25', NULL, 'in_progress', 3, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(56, 13, 'Quality Check', NULL, '2026-07-15', NULL, 'pending', 4, '2026-05-23 03:20:51', '2026-05-23 03:20:51');

-- --------------------------------------------------------

--
-- Table structure for table `project_stages`
--

CREATE TABLE `project_stages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `label` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`label`)),
  `description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_stages`
--

INSERT INTO `project_stages` (`id`, `project_id`, `key`, `label`, `description`, `status`, `assigned_to`, `started_at`, `completed_at`, `sort_order`, `created_at`, `updated_at`) VALUES
(53, 24, 'quote_requested', '\"{\\\"en\\\":\\\"Quote Requested\\\",\\\"ar\\\":\\\"\\u0637\\u0644\\u0628 \\u0639\\u0631\\u0636 \\u0627\\u0644\\u0633\\u0639\\u0631\\\",\\\"nl\\\":\\\"Offerte Aangevraagd\\\",\\\"de\\\":\\\"Angebot Angefragt\\\",\\\"fr\\\":\\\"Demande de Devis\\\",\\\"es\\\":\\\"Solicitud de Presupuesto\\\"}\"', NULL, 'pending', NULL, NULL, NULL, 0, '2026-07-31 12:39:07', '2026-07-31 12:39:07'),
(54, 24, 'quote_sent', '\"{\\\"en\\\":\\\"Quote Sent\\\",\\\"ar\\\":\\\"\\u0625\\u0631\\u0633\\u0627\\u0644 \\u0627\\u0644\\u0639\\u0631\\u0636\\\",\\\"nl\\\":\\\"Offerte Verzonden\\\",\\\"de\\\":\\\"Angebot Gesendet\\\",\\\"fr\\\":\\\"Devis Envoy\\u00e9\\\",\\\"es\\\":\\\"Presupuesto Enviado\\\"}\"', NULL, 'pending', NULL, NULL, NULL, 1, '2026-07-31 12:39:07', '2026-07-31 12:39:07'),
(55, 24, 'quote_accepted', '\"{\\\"en\\\":\\\"Quote Accepted\\\",\\\"ar\\\":\\\"\\u0642\\u0628\\u0648\\u0644 \\u0627\\u0644\\u0639\\u0631\\u0636\\\",\\\"nl\\\":\\\"Offerte Geaccepteerd\\\",\\\"de\\\":\\\"Angebot Akzeptiert\\\",\\\"fr\\\":\\\"Devis Accept\\u00e9\\\",\\\"es\\\":\\\"Presupuesto Aceptado\\\"}\"', NULL, 'pending', NULL, NULL, NULL, 2, '2026-07-31 12:39:07', '2026-07-31 12:39:07'),
(56, 24, 'order_placed', '\"{\\\"en\\\":\\\"Order Placed\\\",\\\"ar\\\":\\\"\\u0627\\u0644\\u062a\\u0639\\u0627\\u0642\\u062f \\\\\\/ \\u0627\\u0644\\u0637\\u0644\\u0628\\\",\\\"nl\\\":\\\"Order Geplaatst\\\",\\\"de\\\":\\\"Auftrag Erteilt\\\",\\\"fr\\\":\\\"Commande Pass\\u00e9e\\\",\\\"es\\\":\\\"Pedido Realizado\\\"}\"', NULL, 'pending', NULL, NULL, NULL, 3, '2026-07-31 12:39:07', '2026-07-31 12:39:07'),
(57, 24, 'site_survey', '\"{\\\"en\\\":\\\"Site Survey\\\",\\\"ar\\\":\\\"\\u0645\\u0639\\u0627\\u064a\\u0646\\u0629 \\u0627\\u0644\\u0645\\u0648\\u0642\\u0639\\\",\\\"nl\\\":\\\"Locatie Opmeting\\\",\\\"de\\\":\\\"Standortbesichtigung\\\",\\\"fr\\\":\\\"Visite du Site\\\",\\\"es\\\":\\\"Visita al Sitio\\\"}\"', NULL, 'pending', NULL, NULL, NULL, 4, '2026-07-31 12:39:07', '2026-07-31 12:39:07'),
(58, 24, 'measurement', '\"{\\\"en\\\":\\\"Measurement\\\",\\\"ar\\\":\\\"\\u0627\\u0644\\u0642\\u064a\\u0627\\u0633\\\",\\\"nl\\\":\\\"Opmeting\\\",\\\"de\\\":\\\"Ausmessung\\\",\\\"fr\\\":\\\"Prise de Mesures\\\",\\\"es\\\":\\\"Toma de Medidas\\\"}\"', NULL, 'pending', NULL, NULL, NULL, 5, '2026-07-31 12:39:07', '2026-07-31 12:39:07'),
(59, 24, 'material_procurement', '\"{\\\"en\\\":\\\"Material Procurement\\\",\\\"ar\\\":\\\"\\u062a\\u0648\\u0631\\u064a\\u062f \\u0627\\u0644\\u0645\\u0648\\u0627\\u062f\\\",\\\"nl\\\":\\\"Materialinkoop\\\",\\\"de\\\":\\\"Materialbeschaffung\\\",\\\"fr\\\":\\\"Approvisionnement Mat\\u00e9riaux\\\",\\\"es\\\":\\\"Adquisici\\u00f3n de Materiales\\\"}\"', NULL, 'pending', NULL, NULL, NULL, 6, '2026-07-31 12:39:07', '2026-07-31 12:39:07'),
(60, 24, 'manufacturing', '\"{\\\"en\\\":\\\"Manufacturing\\\",\\\"ar\\\":\\\"\\u0627\\u0644\\u062a\\u0635\\u0646\\u064a\\u0639\\\",\\\"nl\\\":\\\"Productie\\\",\\\"de\\\":\\\"Fertigung\\\",\\\"fr\\\":\\\"Fabrication\\\",\\\"es\\\":\\\"Fabricaci\\u00f3n\\\"}\"', NULL, 'pending', NULL, NULL, NULL, 7, '2026-07-31 12:39:07', '2026-07-31 12:39:07'),
(61, 24, 'quality_inspection', '\"{\\\"en\\\":\\\"Quality Inspection\\\",\\\"ar\\\":\\\"\\u0627\\u0644\\u0641\\u062d\\u0635 \\\\\\/ \\u0627\\u0644\\u062c\\u0648\\u062f\\u0629\\\",\\\"nl\\\":\\\"Kwaliteitscontrole\\\",\\\"de\\\":\\\"Qualit\\u00e4tskontrolle\\\",\\\"fr\\\":\\\"Contr\\u00f4le Qualit\\u00e9\\\",\\\"es\\\":\\\"Control de Calidad\\\"}\"', NULL, 'pending', NULL, NULL, NULL, 8, '2026-07-31 12:39:07', '2026-07-31 12:39:07'),
(62, 24, 'installation', '\"{\\\"en\\\":\\\"Installation\\\",\\\"ar\\\":\\\"\\u0627\\u0644\\u062a\\u0631\\u0643\\u064a\\u0628\\\",\\\"nl\\\":\\\"Installatie\\\",\\\"de\\\":\\\"Montage\\\",\\\"fr\\\":\\\"Installation\\\",\\\"es\\\":\\\"Instalaci\\u00f3n\\\"}\"', NULL, 'pending', NULL, NULL, NULL, 9, '2026-07-31 12:39:07', '2026-07-31 12:39:07'),
(63, 24, 'handover', '\"{\\\"en\\\":\\\"Handover\\\",\\\"ar\\\":\\\"\\u0627\\u0644\\u062a\\u0633\\u0644\\u064a\\u0645 \\\\\\/ \\u0627\\u0644\\u0627\\u0633\\u062a\\u0644\\u0627\\u0645\\\",\\\"nl\\\":\\\"Oplevering\\\",\\\"de\\\":\\\"\\u00dcbergabe\\\",\\\"fr\\\":\\\"Remise des Cl\\u00e9s\\\",\\\"es\\\":\\\"Entrega\\\"}\"', NULL, 'pending', NULL, NULL, NULL, 10, '2026-07-31 12:39:07', '2026-07-31 12:39:07'),
(64, 24, 'warranty', '\"{\\\"en\\\":\\\"Warranty Period\\\",\\\"ar\\\":\\\"\\u0627\\u0644\\u0636\\u0645\\u0627\\u0646\\\",\\\"nl\\\":\\\"Garantieperiode\\\",\\\"de\\\":\\\"Garantiezeit\\\",\\\"fr\\\":\\\"P\\u00e9riode de Garantie\\\",\\\"es\\\":\\\"Per\\u00edodo de Garant\\u00eda\\\"}\"', NULL, 'pending', NULL, NULL, NULL, 11, '2026-07-31 12:39:07', '2026-07-31 12:39:07'),
(65, 24, 'completed', '\"{\\\"en\\\":\\\"Execution Completed\\\",\\\"ar\\\":\\\"\\u0627\\u0643\\u062a\\u0645\\u0627\\u0644 \\u0627\\u0644\\u062a\\u0646\\u0641\\u064a\\u0630\\\",\\\"nl\\\":\\\"Uitvoering Voltooid\\\",\\\"de\\\":\\\"Ausf\\u00fchrung Abgeschlossen\\\",\\\"fr\\\":\\\"Ex\\u00e9cution Termin\\u00e9e\\\",\\\"es\\\":\\\"Ejecuci\\u00f3n Completada\\\"}\"', NULL, 'pending', NULL, NULL, NULL, 12, '2026-07-31 12:39:07', '2026-07-31 12:39:07'),
(118, 29, 'quote_requested', '{\"en\":\"Quote Requested\",\"ar\":\"طلب عرض السعر\",\"nl\":\"Offerte Aangevraagd\",\"de\":\"Angebot Angefragt\",\"fr\":\"Demande de Devis\",\"es\":\"Solicitud de Presupuesto\"}', NULL, 'pending', NULL, NULL, NULL, 0, '2026-07-31 19:48:38', '2026-07-31 19:48:38'),
(119, 29, 'quote_sent', '{\"en\":\"Quote Sent\",\"ar\":\"إرسال العرض\",\"nl\":\"Offerte Verzonden\",\"de\":\"Angebot Gesendet\",\"fr\":\"Devis Envoyé\",\"es\":\"Presupuesto Enviado\"}', NULL, 'pending', NULL, NULL, NULL, 1, '2026-07-31 19:48:38', '2026-07-31 19:48:38'),
(120, 29, 'quote_accepted', '{\"en\":\"Quote Accepted\",\"ar\":\"قبول العرض\",\"nl\":\"Offerte Geaccepteerd\",\"de\":\"Angebot Akzeptiert\",\"fr\":\"Devis Accepté\",\"es\":\"Presupuesto Aceptado\"}', NULL, 'pending', NULL, NULL, NULL, 2, '2026-07-31 19:48:38', '2026-07-31 19:48:38'),
(121, 29, 'order_placed', '{\"en\":\"Order Placed\",\"ar\":\"التعاقد \\/ الطلب\",\"nl\":\"Order Geplaatst\",\"de\":\"Auftrag Erteilt\",\"fr\":\"Commande Passée\",\"es\":\"Pedido Realizado\"}', NULL, 'pending', NULL, NULL, NULL, 3, '2026-07-31 19:48:38', '2026-07-31 19:48:38'),
(122, 29, 'site_survey', '{\"en\":\"Site Survey\",\"ar\":\"معاينة الموقع\",\"nl\":\"Locatie Opmeting\",\"de\":\"Standortbesichtigung\",\"fr\":\"Visite du Site\",\"es\":\"Visita al Sitio\"}', NULL, 'pending', NULL, NULL, NULL, 4, '2026-07-31 19:48:38', '2026-07-31 19:48:38'),
(123, 29, 'measurement', '{\"en\":\"Measurement\",\"ar\":\"القياس\",\"nl\":\"Opmeting\",\"de\":\"Ausmessung\",\"fr\":\"Prise de Mesures\",\"es\":\"Toma de Medidas\"}', NULL, 'pending', NULL, NULL, NULL, 5, '2026-07-31 19:48:38', '2026-07-31 19:48:38'),
(124, 29, 'material_procurement', '{\"en\":\"Material Procurement\",\"ar\":\"توريد المواد\",\"nl\":\"Materialinkoop\",\"de\":\"Materialbeschaffung\",\"fr\":\"Approvisionnement Matériaux\",\"es\":\"Adquisición de Materiales\"}', NULL, 'pending', NULL, NULL, NULL, 6, '2026-07-31 19:48:38', '2026-07-31 19:48:38'),
(125, 29, 'manufacturing', '{\"en\":\"Manufacturing\",\"ar\":\"التصنيع\",\"nl\":\"Productie\",\"de\":\"Fertigung\",\"fr\":\"Fabrication\",\"es\":\"Fabricación\"}', NULL, 'pending', NULL, NULL, NULL, 7, '2026-07-31 19:48:38', '2026-07-31 19:48:38'),
(126, 29, 'quality_inspection', '{\"en\":\"Quality Inspection\",\"ar\":\"الفحص \\/ الجودة\",\"nl\":\"Kwaliteitscontrole\",\"de\":\"Qualitätskontrolle\",\"fr\":\"Contrôle Qualité\",\"es\":\"Control de Calidad\"}', NULL, 'pending', NULL, NULL, NULL, 8, '2026-07-31 19:48:38', '2026-07-31 19:48:38'),
(127, 29, 'installation', '{\"en\":\"Installation\",\"ar\":\"التركيب\",\"nl\":\"Installatie\",\"de\":\"Montage\",\"fr\":\"Installation\",\"es\":\"Instalación\"}', NULL, 'pending', NULL, NULL, NULL, 9, '2026-07-31 19:48:38', '2026-07-31 19:48:38'),
(128, 29, 'handover', '{\"en\":\"Handover\",\"ar\":\"التسليم \\/ الاستلام\",\"nl\":\"Oplevering\",\"de\":\"Übergabe\",\"fr\":\"Remise des Clés\",\"es\":\"Entrega\"}', NULL, 'pending', NULL, NULL, NULL, 10, '2026-07-31 19:48:38', '2026-07-31 19:48:38'),
(129, 29, 'warranty', '{\"en\":\"Warranty Period\",\"ar\":\"الضمان\",\"nl\":\"Garantieperiode\",\"de\":\"Garantiezeit\",\"fr\":\"Période de Garantie\",\"es\":\"Período de Garantía\"}', NULL, 'pending', NULL, NULL, NULL, 11, '2026-07-31 19:48:38', '2026-07-31 19:48:38'),
(130, 29, 'completed', '{\"en\":\"Execution Completed\",\"ar\":\"اكتمال التنفيذ\",\"nl\":\"Uitvoering Voltooid\",\"de\":\"Ausführung Abgeschlossen\",\"fr\":\"Exécution Terminée\",\"es\":\"Ejecución Completada\"}', NULL, 'pending', NULL, NULL, NULL, 12, '2026-07-31 19:48:38', '2026-07-31 19:48:38'),
(144, 30, 'quote_requested', '{\"en\":\"Quote Requested\",\"ar\":\"طلب عرض السعر\",\"nl\":\"Offerte Aangevraagd\",\"de\":\"Angebot Angefragt\",\"fr\":\"Demande de Devis\",\"es\":\"Solicitud de Presupuesto\"}', NULL, 'skipped', NULL, NULL, NULL, 0, '2026-09-03 11:43:18', '2026-09-03 12:17:17'),
(145, 30, 'quote_sent', '{\"en\":\"Quote Sent\",\"ar\":\"إرسال العرض\",\"nl\":\"Offerte Verzonden\",\"de\":\"Angebot Gesendet\",\"fr\":\"Devis Envoyé\",\"es\":\"Presupuesto Enviado\"}', NULL, 'skipped', NULL, NULL, NULL, 1, '2026-09-03 11:43:18', '2026-09-03 12:17:18'),
(146, 30, 'quote_accepted', '{\"en\":\"Quote Accepted\",\"ar\":\"قبول العرض\",\"nl\":\"Offerte Geaccepteerd\",\"de\":\"Angebot Akzeptiert\",\"fr\":\"Devis Accepté\",\"es\":\"Presupuesto Aceptado\"}', NULL, 'skipped', NULL, NULL, NULL, 2, '2026-09-03 11:43:18', '2026-09-03 12:17:19'),
(147, 30, 'order_placed', '{\"en\":\"Order Placed\",\"ar\":\"التعاقد \\/ الطلب\",\"nl\":\"Order Geplaatst\",\"de\":\"Auftrag Erteilt\",\"fr\":\"Commande Passée\",\"es\":\"Pedido Realizado\"}', NULL, 'skipped', NULL, NULL, NULL, 3, '2026-09-03 11:43:18', '2026-09-03 12:17:22'),
(148, 30, 'site_survey', '{\"en\":\"Site Survey\",\"ar\":\"معاينة الموقع\",\"nl\":\"Locatie Opmeting\",\"de\":\"Standortbesichtigung\",\"fr\":\"Visite du Site\",\"es\":\"Visita al Sitio\"}', NULL, 'completed', NULL, '2026-09-03 12:17:23', '2026-09-03 12:17:30', 4, '2026-09-03 11:43:18', '2026-09-03 12:17:30'),
(149, 30, 'measurement', '{\"en\":\"Measurement\",\"ar\":\"القياس\",\"nl\":\"Opmeting\",\"de\":\"Ausmessung\",\"fr\":\"Prise de Mesures\",\"es\":\"Toma de Medidas\"}', NULL, 'completed', NULL, '2026-09-03 12:25:08', '2026-09-03 12:25:11', 5, '2026-09-03 11:43:18', '2026-09-03 12:25:11'),
(150, 30, 'material_procurement', '{\"en\":\"Material Procurement\",\"ar\":\"توريد المواد\",\"nl\":\"Materialinkoop\",\"de\":\"Materialbeschaffung\",\"fr\":\"Approvisionnement Matériaux\",\"es\":\"Adquisición de Materiales\"}', NULL, 'completed', NULL, '2026-09-03 12:54:36', '2026-09-03 12:54:39', 6, '2026-09-03 11:43:18', '2026-09-03 12:54:39'),
(151, 30, 'manufacturing', '{\"en\":\"Manufacturing\",\"ar\":\"التصنيع\",\"nl\":\"Productie\",\"de\":\"Fertigung\",\"fr\":\"Fabrication\",\"es\":\"Fabricación\"}', NULL, 'pending', NULL, NULL, NULL, 7, '2026-09-03 11:43:18', '2026-09-03 11:43:18'),
(152, 30, 'quality_inspection', '{\"en\":\"Quality Inspection\",\"ar\":\"الفحص \\/ الجودة\",\"nl\":\"Kwaliteitscontrole\",\"de\":\"Qualitätskontrolle\",\"fr\":\"Contrôle Qualité\",\"es\":\"Control de Calidad\"}', NULL, 'pending', NULL, NULL, NULL, 8, '2026-09-03 11:43:18', '2026-09-03 11:43:18'),
(153, 30, 'installation', '{\"en\":\"Installation\",\"ar\":\"التركيب\",\"nl\":\"Installatie\",\"de\":\"Montage\",\"fr\":\"Installation\",\"es\":\"Instalación\"}', NULL, 'pending', NULL, NULL, NULL, 9, '2026-09-03 11:43:18', '2026-09-03 12:18:55'),
(154, 30, 'handover', '{\"en\":\"Handover\",\"ar\":\"التسليم \\/ الاستلام\",\"nl\":\"Oplevering\",\"de\":\"Übergabe\",\"fr\":\"Remise des Clés\",\"es\":\"Entrega\"}', NULL, 'pending', NULL, NULL, NULL, 10, '2026-09-03 11:43:18', '2026-09-03 11:43:18'),
(155, 30, 'warranty', '{\"en\":\"Warranty Period\",\"ar\":\"الضمان\",\"nl\":\"Garantieperiode\",\"de\":\"Garantiezeit\",\"fr\":\"Période de Garantie\",\"es\":\"Período de Garantía\"}', NULL, 'pending', NULL, NULL, NULL, 11, '2026-09-03 11:43:18', '2026-09-03 11:43:18'),
(156, 30, 'completed', '{\"en\":\"Execution Completed\",\"ar\":\"اكتمال التنفيذ\",\"nl\":\"Uitvoering Voltooid\",\"de\":\"Ausführung Abgeschlossen\",\"fr\":\"Exécution Terminée\",\"es\":\"Ejecución Completada\"}', NULL, 'pending', NULL, NULL, NULL, 12, '2026-09-03 11:43:18', '2026-09-03 11:43:18'),
(157, 31, 'quote_requested', '{\"en\":\"Quote Requested\",\"ar\":\"طلب عرض السعر\",\"nl\":\"Offerte Aangevraagd\",\"de\":\"Angebot Angefragt\",\"fr\":\"Demande de Devis\",\"es\":\"Solicitud de Presupuesto\"}', NULL, 'pending', NULL, NULL, NULL, 0, '2026-09-03 12:55:19', '2026-09-03 12:55:19'),
(158, 31, 'quote_sent', '{\"en\":\"Quote Sent\",\"ar\":\"إرسال العرض\",\"nl\":\"Offerte Verzonden\",\"de\":\"Angebot Gesendet\",\"fr\":\"Devis Envoyé\",\"es\":\"Presupuesto Enviado\"}', NULL, 'pending', NULL, NULL, NULL, 1, '2026-09-03 12:55:19', '2026-09-03 12:55:19'),
(159, 31, 'quote_accepted', '{\"en\":\"Quote Accepted\",\"ar\":\"قبول العرض\",\"nl\":\"Offerte Geaccepteerd\",\"de\":\"Angebot Akzeptiert\",\"fr\":\"Devis Accepté\",\"es\":\"Presupuesto Aceptado\"}', NULL, 'pending', NULL, NULL, NULL, 2, '2026-09-03 12:55:19', '2026-09-03 12:55:19'),
(160, 31, 'order_placed', '{\"en\":\"Order Placed\",\"ar\":\"التعاقد \\/ الطلب\",\"nl\":\"Order Geplaatst\",\"de\":\"Auftrag Erteilt\",\"fr\":\"Commande Passée\",\"es\":\"Pedido Realizado\"}', NULL, 'pending', NULL, NULL, NULL, 3, '2026-09-03 12:55:19', '2026-09-03 12:55:19'),
(161, 31, 'site_survey', '{\"en\":\"Site Survey\",\"ar\":\"معاينة الموقع\",\"nl\":\"Locatie Opmeting\",\"de\":\"Standortbesichtigung\",\"fr\":\"Visite du Site\",\"es\":\"Visita al Sitio\"}', NULL, 'pending', NULL, NULL, NULL, 4, '2026-09-03 12:55:19', '2026-09-03 12:55:19'),
(162, 31, 'measurement', '{\"en\":\"Measurement\",\"ar\":\"القياس\",\"nl\":\"Opmeting\",\"de\":\"Ausmessung\",\"fr\":\"Prise de Mesures\",\"es\":\"Toma de Medidas\"}', NULL, 'pending', NULL, NULL, NULL, 5, '2026-09-03 12:55:19', '2026-09-03 12:55:19'),
(163, 31, 'material_procurement', '{\"en\":\"Material Procurement\",\"ar\":\"توريد المواد\",\"nl\":\"Materialinkoop\",\"de\":\"Materialbeschaffung\",\"fr\":\"Approvisionnement Matériaux\",\"es\":\"Adquisición de Materiales\"}', NULL, 'pending', NULL, NULL, NULL, 6, '2026-09-03 12:55:19', '2026-09-03 12:55:19'),
(164, 31, 'manufacturing', '{\"en\":\"Manufacturing\",\"ar\":\"التصنيع\",\"nl\":\"Productie\",\"de\":\"Fertigung\",\"fr\":\"Fabrication\",\"es\":\"Fabricación\"}', NULL, 'pending', NULL, NULL, NULL, 7, '2026-09-03 12:55:19', '2026-09-03 12:55:19'),
(165, 31, 'quality_inspection', '{\"en\":\"Quality Inspection\",\"ar\":\"الفحص \\/ الجودة\",\"nl\":\"Kwaliteitscontrole\",\"de\":\"Qualitätskontrolle\",\"fr\":\"Contrôle Qualité\",\"es\":\"Control de Calidad\"}', NULL, 'pending', NULL, NULL, NULL, 8, '2026-09-03 12:55:19', '2026-09-03 12:55:19'),
(166, 31, 'installation', '{\"en\":\"Installation\",\"ar\":\"التركيب\",\"nl\":\"Installatie\",\"de\":\"Montage\",\"fr\":\"Installation\",\"es\":\"Instalación\"}', NULL, 'pending', NULL, NULL, NULL, 9, '2026-09-03 12:55:19', '2026-09-03 12:55:19'),
(167, 31, 'handover', '{\"en\":\"Handover\",\"ar\":\"التسليم \\/ الاستلام\",\"nl\":\"Oplevering\",\"de\":\"Übergabe\",\"fr\":\"Remise des Clés\",\"es\":\"Entrega\"}', NULL, 'pending', NULL, NULL, NULL, 10, '2026-09-03 12:55:19', '2026-09-03 12:55:19'),
(168, 31, 'warranty', '{\"en\":\"Warranty Period\",\"ar\":\"الضمان\",\"nl\":\"Garantieperiode\",\"de\":\"Garantiezeit\",\"fr\":\"Période de Garantie\",\"es\":\"Período de Garantía\"}', NULL, 'pending', NULL, NULL, NULL, 11, '2026-09-03 12:55:19', '2026-09-03 12:55:19'),
(169, 31, 'completed', '{\"en\":\"Execution Completed\",\"ar\":\"اكتمال التنفيذ\",\"nl\":\"Uitvoering Voltooid\",\"de\":\"Ausführung Abgeschlossen\",\"fr\":\"Exécution Terminée\",\"es\":\"Ejecución Completada\"}', NULL, 'pending', NULL, NULL, NULL, 12, '2026-09-03 12:55:19', '2026-09-03 12:55:19'),
(170, 33, 'fdgdf', '{\"ar\":\"fdgdf\"}', NULL, 'skipped', 9, NULL, NULL, 1, '2026-09-16 17:54:36', '2026-09-16 17:56:41'),
(171, 36, 'first_stage', '{\"en\":\"first stage\"}', 'first stage', 'completed', 11, '2026-09-18 18:29:18', '2026-09-18 18:29:19', 1, '2026-09-18 18:25:11', '2026-09-18 18:29:19'),
(172, 36, 'second_stage', '{\"en\":\"second stage\"}', 'second stage', 'pending', 11, '2026-09-18 19:27:24', '2026-09-19 19:27:26', 2, '2026-09-18 18:27:01', '2026-09-18 18:27:01');

-- --------------------------------------------------------

--
-- Table structure for table `quotes`
--

CREATE TABLE `quotes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `quote_number` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `notes` text DEFAULT NULL,
  `configurator_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`configurator_data`)),
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_percent` decimal(5,2) DEFAULT 0.00,
  `discount_amount` decimal(12,2) DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `valid_until` date DEFAULT NULL,
  `shipping_address` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`shipping_address`)),
  `currency` varchar(3) NOT NULL DEFAULT 'EUR',
  `coupon_id` bigint(20) UNSIGNED DEFAULT NULL,
  `coupon_discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sent_at` timestamp NULL DEFAULT NULL,
  `viewed_at` timestamp NULL DEFAULT NULL,
  `accepted_at` timestamp NULL DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `activated_at` timestamp NULL DEFAULT NULL,
  `review_started_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `submitted_availability` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`submitted_availability`)),
  `rejection_alternatives` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quotes`
--

INSERT INTO `quotes` (`id`, `customer_id`, `quote_number`, `status`, `notes`, `configurator_data`, `subtotal`, `discount_percent`, `discount_amount`, `total`, `valid_until`, `shipping_address`, `currency`, `coupon_id`, `coupon_discount`, `sent_at`, `viewed_at`, `accepted_at`, `rejected_at`, `activated_at`, `review_started_at`, `rejection_reason`, `submitted_availability`, `rejection_alternatives`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Q-2026-0001', 'sent', NULL, NULL, 78797.34, 5.00, 3939.87, 74857.47, '2026-06-22', NULL, 'EUR', NULL, 0.00, '2026-07-23 05:47:29', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:49', '2026-07-23 05:47:29', NULL),
(2, 2, 'Q-2026-0002', 'accepted', 'Iusto quasi natus saepe.', NULL, 67148.45, 5.00, 3357.42, 63791.03, '2026-06-22', NULL, 'EUR', NULL, 0.00, '2026-05-22 03:20:50', '2026-05-24 03:20:50', '2026-05-27 03:20:50', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:50', '2026-05-23 03:20:50', NULL),
(3, 2, 'Q-2026-0003', 'sent', 'Consequatur cum sapiente facilis.', NULL, 7936.06, 0.00, 0.00, 7936.06, '2026-06-22', NULL, 'EUR', NULL, 0.00, '2026-04-28 03:20:50', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:50', '2026-05-23 03:20:50', NULL),
(4, 2, 'Q-2026-0004', 'viewed', NULL, NULL, 132365.52, 5.00, 6618.28, 125747.24, '2026-06-22', NULL, 'EUR', NULL, 0.00, '2026-05-01 03:20:50', '2026-05-03 03:20:50', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:50', '2026-05-23 03:20:50', NULL),
(5, 3, 'Q-2026-0005', 'viewed', NULL, NULL, 80760.25, 5.00, 4038.01, 76722.24, '2026-06-22', NULL, 'EUR', NULL, 0.00, '2026-04-26 03:20:50', '2026-04-27 22:20:50', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:50', '2026-05-23 03:20:50', NULL),
(6, 3, 'Q-2026-0006', 'accepted', 'Esse porro doloribus nihil quam quam in.', NULL, 103563.00, 5.00, 5178.15, 98384.85, '2026-06-22', NULL, 'EUR', NULL, 0.00, '2026-05-11 03:20:50', '2026-05-11 12:20:50', '2026-05-17 03:20:50', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:50', '2026-05-23 03:20:50', NULL),
(7, 3, 'Q-2026-0007', 'accepted', NULL, NULL, 94097.49, 5.00, 4704.87, 89392.62, '2026-06-22', NULL, 'EUR', NULL, 0.00, '2026-04-24 03:20:51', '2026-04-25 02:20:51', '2026-04-25 03:20:51', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51', NULL),
(8, 4, 'Q-2026-0008', 'draft', NULL, NULL, 41293.97, 5.00, 2064.70, 39229.27, '2026-06-22', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51', NULL),
(9, 4, 'Q-2026-0009', 'sent', 'Rem aliquam reiciendis qui magni tempora.', NULL, 44069.84, 5.00, 2203.49, 41866.35, '2026-06-22', NULL, 'EUR', NULL, 0.00, '2026-05-14 03:20:51', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51', NULL),
(10, 5, 'Q-2026-0010', 'sent', NULL, NULL, 16298.37, 0.00, 0.00, 16298.37, '2026-06-22', NULL, 'EUR', NULL, 0.00, '2026-05-14 03:20:51', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51', NULL),
(11, 5, 'Q-2026-0011', 'accepted', 'Impedit vitae blanditiis nostrum iusto.', NULL, 130978.13, 5.00, 6548.91, 124429.22, '2026-06-22', NULL, 'EUR', NULL, 0.00, '2026-05-05 03:20:51', '2026-05-06 10:20:51', '2026-05-10 03:20:51', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51', NULL),
(12, 5, 'Q-2026-0012', 'accepted', 'Nemo natus corporis laborum quaerat omnis dolorem.', NULL, 30952.49, 5.00, 1547.62, 29404.87, '2026-06-22', NULL, 'EUR', NULL, 0.00, '2026-05-04 03:20:51', '2026-05-05 14:20:51', '2026-05-08 03:20:51', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51', NULL),
(13, 6, 'Q-2026-0013', 'sent', 'Perspiciatis minima totam fugiat consequatur officia.', NULL, 8603.70, 0.00, 0.00, 8603.70, '2026-06-22', NULL, 'EUR', NULL, 0.00, '2026-04-28 03:20:51', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51', NULL),
(14, 7, 'Q-2026-0014', 'viewed', 'Dicta soluta facere distinctio eligendi deserunt velit doloremque.', NULL, 39956.61, 5.00, 1997.83, 37958.78, '2026-06-22', NULL, 'EUR', NULL, 0.00, '2026-05-21 03:20:51', '2026-05-21 22:20:51', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51', NULL),
(15, 7, 'Q-2026-0015', 'draft', NULL, NULL, 77690.46, 5.00, 3884.52, 73805.94, '2026-06-22', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51', NULL),
(16, 7, 'Q-2026-0016', 'viewed', NULL, NULL, 202264.33, 5.00, 10113.22, 192151.11, '2026-06-22', NULL, 'EUR', NULL, 0.00, '2026-05-08 03:20:51', '2026-05-09 00:20:51', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51', NULL),
(17, 1, 'Q-20260617-0017', 'sent', NULL, NULL, 48.00, NULL, NULL, 100.00, NULL, NULL, 'usd', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-17 10:43:04', '2026-06-17 10:43:04', NULL),
(18, 9, 'Q-20260705-0018', 'draft', 'Project: ahmed test \nAddress: Elmoalmeen street, القاهرة 33512\nCountry: NL\nNotes: ', '{\"system_type_id\":1,\"system_type_name\":\"Bioclimatic Pergola\",\"finish_id\":2,\"finish_name\":\"Black\",\"addon_ids\":[1],\"addon_names\":[\"LED Integration Kit\"],\"width\":4,\"depth\":3,\"area\":12,\"size_surcharge\":0,\"discount\":0}', 14750.00, 0.00, 0.00, 14750.00, '2026-08-04', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-05 06:11:11', '2026-07-05 06:11:11', NULL),
(19, 9, 'Q-20260705-0019', 'draft', 'Project: ahmed test \nAddress: Elmoalmeen street, القاهرة 33512\nCountry: NL\nNotes: ', '{\"system_type_id\":1,\"system_type_name\":\"Bioclimatic Pergola\",\"finish_id\":2,\"finish_name\":\"Black\",\"addon_ids\":[1],\"addon_names\":[\"LED Integration Kit\"],\"width\":4,\"depth\":3,\"area\":12,\"size_surcharge\":0,\"discount\":0}', 14750.00, 0.00, 0.00, 14750.00, '2026-08-04', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-05 06:11:15', '2026-07-05 06:11:15', NULL),
(20, 9, 'Q-20260705-0020', 'draft', 'Project: ahmed test \nAddress: Elmoalmeen street, القاهرة 33512\nCountry: NL\nNotes: ', '{\"system_type_id\":1,\"system_type_name\":\"Bioclimatic Pergola\",\"finish_id\":2,\"finish_name\":\"Black\",\"addon_ids\":[1],\"addon_names\":[\"LED Integration Kit\"],\"width\":4,\"depth\":3,\"area\":12,\"size_surcharge\":0,\"discount\":0}', 14750.00, 0.00, 0.00, 14750.00, '2026-08-04', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-05 06:11:23', '2026-07-05 06:11:23', NULL),
(21, 9, 'Q-20260705-0021', 'draft', 'Project: test\nAddress: Elmoalmeen street, القاهرة 33512\nCountry: NL\nNotes: ', '{\"system_type_id\":1,\"system_type_name\":\"Bioclimatic Pergola\",\"finish_id\":1,\"finish_name\":\"White\",\"addon_ids\":[1],\"addon_names\":[\"LED Integration Kit\"],\"width\":4,\"depth\":3,\"area\":12,\"size_surcharge\":0,\"discount\":0}', 14300.00, 0.00, 0.00, 14300.00, '2026-08-04', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-05 06:15:14', '2026-07-05 06:15:14', NULL),
(22, 9, 'Q-20260705-0022', 'draft', '{\"ar\":\"Project: مشروع احمد\\nAddress: Elmoalmeen street, القاهرة 33512\\nCountry: NL\\nNotes: \"}', '{\"system_type_id\":1,\"system_type_name\":\"Bioclimatic Pergola\",\"finish_id\":1,\"finish_name\":\"White\",\"addon_ids\":[1,2,3],\"addon_names\":[\"LED Integration Kit\",\"Motorised Screens (x4)\",\"Infrared Heating\"],\"width\":4,\"depth\":3,\"area\":12,\"size_surcharge\":0,\"discount\":1072.5}', 21450.00, 0.00, 0.00, 20377.50, '2026-08-04', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-05 17:29:12', '2026-07-05 17:29:12', NULL),
(23, 9, 'Q-20260705-0023', 'draft', '{\"ar\":\"Project: فيل احمد الطارون\\nAddress: cairo 1, cairo 33512\\nCountry: NL\\nNotes: \"}', '{\"system_type_id\":1,\"system_type_name\":\"Bioclimatic Pergola\",\"finish_id\":1,\"finish_name\":\"White\",\"addon_ids\":[1,2],\"addon_names\":[\"LED Integration Kit\",\"Motorised Screens (x4)\"],\"width\":4,\"depth\":3,\"area\":12,\"size_surcharge\":0,\"discount\":925}', 18500.00, 0.00, 0.00, 17575.00, '2026-08-04', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-05 17:57:13', '2026-07-05 17:57:13', NULL),
(24, 9, 'Q-20260706-0024', 'draft', '{\"en\":\"Project: test ahmed test\\nAddress: Elmoalmeen street, القاهرة 33512\\nCountry: NL\\nNotes: \"}', '{\"system_type_id\":1,\"system_type_name\":\"Bioclimatic Pergola\",\"finish_id\":2,\"finish_name\":\"Black\",\"addon_ids\":[1,2],\"addon_names\":[\"LED Integration Kit\",\"Motorised Screens (x4)\"],\"width\":9,\"depth\":9,\"area\":81,\"size_surcharge\":28980,\"discount\":2396.5}', 47930.00, 0.00, 0.00, 45533.50, '2026-08-05', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-06 02:42:50', '2026-07-06 02:42:50', NULL),
(25, 9, 'Q-20260829-0025', 'draft', '{\"nl\":\"Veranda Configurator\\nDimensions: 8.5m × 4.5m (38.25 m²)\\nGutter: Premium Gutter\\nColour: RAL 7016 Anthracite Grey\\nRoof Material: Tempered Glass Clear\\nLeft Side: Aluminium Wall\\nRight Side: Open\\nFront: Sliding Glass\\nSun Protection: Integrated Blind\\nLighting: Premium LED System\\nAddress: cairo 1, cairo 33512\\nCountry: NL\\nNotes: \"}', '{\"width\":8.5,\"depth\":4.5,\"area\":38.25,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":44,\"option_name\":\"RAL 7016 Anthracite Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#35383D\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":53,\"option_name\":\"Tempered Glass Clear\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":58,\"option_name\":\"Aluminium Wall\",\"price_adjustment\":\"600.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":68,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"3500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":71,\"option_name\":\"Integrated Blind\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":76,\"option_name\":\"Premium LED System\",\"price_adjustment\":\"1100.00\",\"color_code\":null}},\"base_price\":7000,\"options_adjustment\":8150,\"subtotal\":15150,\"vat\":3181.5,\"total\":18331.5}', 15150.00, 0.00, 0.00, 18331.50, '2026-09-28', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-29 16:26:18', '2026-08-29 16:26:18', NULL),
(26, 20, 'Q-20260903-0026', 'draft', '{\"ar\":\"Veranda Configurator\\nDimensions: 5m × 3m (15 m²)\\nGutter: Premium Gutter\\nColour: RAL 7035 Light Grey\\nRoof Material: Polycarbonate Bronze\\nLeft Side: Glass Panel\\nRight Side: Sliding Glass\\nFront: Sliding Glass\\nSun Protection: Outdoor Awning\\nLighting: LED Spot Lights\\nAddress: Surinamestraat 6, ‏أوترخت‏، ‏هولندا‏ 3531KL\\nCountry: NL\\nNotes: \"}', '{\"width\":5,\"depth\":3,\"area\":15,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":46,\"option_name\":\"RAL 7035 Light Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#C8C8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":52,\"option_name\":\"Polycarbonate Bronze\",\"price_adjustment\":\"200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":56,\"option_name\":\"Glass Panel\",\"price_adjustment\":\"800.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":64,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":68,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"3500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":74,\"option_name\":\"LED Spot Lights\",\"price_adjustment\":\"450.00\",\"color_code\":null}},\"base_price\":3400,\"options_adjustment\":9500,\"subtotal\":12900,\"vat\":2709,\"total\":15609}', 12900.00, 0.00, 0.00, 15609.00, '2026-10-03', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-03 10:36:00', '2026-09-03 10:36:00', NULL),
(27, 21, 'Q-20260903-0027', 'draft', '{\"ar\":\"Veranda Configurator\\nDimensions: 8m × 4.5m (36 m²)\\nGutter: Premium Gutter\\nColour: RAL 7016 Anthracite Grey\\nRoof Material: Tempered Glass Clear\\nLeft Side: Open\\nRight Side: Open\\nFront: Glass Panel\\nSun Protection: Integrated Blind\\nLighting: LED Strip Light\\nAddress: F38V+2GR, تل رفعت \\nCountry: NL\\nNotes: abodsa199696@gmail.com\"}', '{\"width\":8,\"depth\":4.5,\"area\":36,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":44,\"option_name\":\"RAL 7016 Anthracite Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#35383D\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":53,\"option_name\":\"Tempered Glass Clear\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":66,\"option_name\":\"Glass Panel\",\"price_adjustment\":\"1500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":71,\"option_name\":\"Integrated Blind\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":75,\"option_name\":\"LED Strip Light\",\"price_adjustment\":\"650.00\",\"color_code\":null}},\"base_price\":5500,\"options_adjustment\":5100,\"subtotal\":10600,\"vat\":2226,\"total\":12826}', 10600.00, 0.00, 0.00, 12826.00, '2026-10-03', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-03 11:50:47', '2026-09-03 11:50:47', NULL),
(28, 20, 'Q-20260903-0028', 'draft', '{\"en\":null,\"ar\":null,\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '[]', 1000.00, 0.00, NULL, 1200.00, '2026-09-24', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-03 13:01:04', '2026-09-03 13:01:37', '2026-09-03 13:01:37'),
(29, 9, 'Q-20260906-0028', 'completed', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Standard Gutter\\nColour: RAL 9010 Pure White\\nRoof Material: Polycarbonate Clear\\nLeft Side: Open\\nRight Side: Open\\nFront: Open\\nSun Protection: None\\nLighting: None\\nAddress: Elmoalmeen street, kafr el sheikh 33512\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":0,\"subtotal\":2800,\"vat\":588,\"total\":3388}', 2800.00, 0.00, 0.00, 3388.00, '2026-10-06', NULL, 'EUR', NULL, 0.00, '2026-09-06 12:10:27', NULL, '2026-09-06 12:12:25', NULL, '2026-09-06 12:10:27', NULL, NULL, NULL, NULL, NULL, '2026-09-06 11:58:03', '2026-09-06 12:12:25', NULL),
(30, 23, 'Q-20260906-0030', 'sent', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Premium Gutter\\nColour: RAL 1019 Beige Grey\\nRoof Material: Tempered Glass Tinted\\nLeft Side: Sliding Glass\\nRight Side: Sliding Glass\\nFront: Sliding Glass\\nSun Protection: Outdoor Awning\\nLighting: Premium LED System\\nAddress: Surinamestraat 6, Utrecht 3531KL\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":47,\"option_name\":\"RAL 1019 Beige Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#C2B6A4\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":54,\"option_name\":\"Tempered Glass Tinted\",\"price_adjustment\":\"1500.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":59,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":64,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":68,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"3500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":76,\"option_name\":\"Premium LED System\",\"price_adjustment\":\"1100.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":12850,\"subtotal\":15650,\"vat\":3286.5,\"total\":18936.5}', 15650.00, 0.00, 0.00, 18936.50, '2026-10-06', NULL, 'EUR', NULL, 0.00, '2026-09-06 21:27:30', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-06 19:43:42', '2026-09-09 13:07:56', '2026-09-09 13:07:56'),
(31, 23, 'Q-20260906-0031', 'completed', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Premium Gutter\\nColour: RAL 1019 Beige Grey\\nRoof Material: Tempered Glass Tinted\\nLeft Side: Sliding Glass\\nRight Side: Sliding Glass\\nFront: Sliding Glass\\nSun Protection: Outdoor Awning\\nLighting: Premium LED System\\nAddress: Surinamestraat 6, Utrecht 3531KL\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":47,\"option_name\":\"RAL 1019 Beige Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#C2B6A4\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":54,\"option_name\":\"Tempered Glass Tinted\",\"price_adjustment\":\"1500.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":59,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":64,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":68,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"3500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":76,\"option_name\":\"Premium LED System\",\"price_adjustment\":\"1100.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":12850,\"subtotal\":15650,\"vat\":3286.5,\"total\":18936.5}', 15650.00, 0.00, 0.00, 18936.50, '2026-10-08', NULL, 'EUR', NULL, 0.00, '2026-09-08 18:10:10', NULL, '2026-09-08 23:46:50', NULL, '2026-09-08 18:10:10', NULL, NULL, NULL, NULL, NULL, '2026-09-06 19:43:44', '2026-09-09 13:07:47', '2026-09-09 13:07:47'),
(32, 24, 'Q-20260906-0032', 'active', '{\"ar\":\"Veranda Configurator\\nDimensions: 8m × 3m (24 m²)\\nGutter: Standard Gutter\\nColour: RAL 9001 Cream\\nRoof Material: Polycarbonate Bronze\\nLeft Side: Aluminium Wall\\nRight Side: Glass Panel\\nFront: Half Glass Panel\\nSun Protection: Outdoor Awning\\nLighting: Premium LED System\\nAddress: AWDDD, سوريا \\nCountry: NL\\nNotes: \"}', '{\"width\":8,\"depth\":3,\"area\":24,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":45,\"option_name\":\"RAL 9001 Cream\",\"price_adjustment\":\"200.00\",\"color_code\":\"#F4E8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":52,\"option_name\":\"Polycarbonate Bronze\",\"price_adjustment\":\"200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":58,\"option_name\":\"Aluminium Wall\",\"price_adjustment\":\"600.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":61,\"option_name\":\"Glass Panel\",\"price_adjustment\":\"800.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":67,\"option_name\":\"Half Glass Panel\",\"price_adjustment\":\"900.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":76,\"option_name\":\"Premium LED System\",\"price_adjustment\":\"1100.00\",\"color_code\":null}},\"base_price\":4200,\"options_adjustment\":5600,\"subtotal\":9800,\"vat\":2058,\"total\":11858}', 9800.00, 0.00, 0.00, 11858.00, '2026-10-08', NULL, 'EUR', NULL, 0.00, '2026-09-08 18:09:10', NULL, NULL, NULL, '2026-09-08 18:09:10', NULL, NULL, NULL, NULL, NULL, '2026-09-06 21:12:59', '2026-09-08 18:09:10', NULL),
(33, 9, 'Q-20260908-0033', 'completed', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Standard Gutter\\nColour: RAL 1019 Beige Grey\\nRoof Material: Polycarbonate Clear\\nLeft Side: Open\\nRight Side: Open\\nFront: Open\\nSun Protection: None\\nLighting: None\\nAddress: Kf, Ssss 1234\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":47,\"option_name\":\"RAL 1019 Beige Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#C2B6A4\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":200,\"subtotal\":3000,\"vat\":630,\"total\":3630}', 3000.00, 0.00, 0.00, 3630.00, '2026-10-08', NULL, 'EUR', NULL, 0.00, '2026-09-08 18:06:56', NULL, '2026-09-08 18:10:56', NULL, '2026-09-08 18:06:56', NULL, NULL, NULL, NULL, NULL, '2026-09-08 18:03:51', '2026-09-08 18:10:56', NULL),
(34, 23, 'Q-20260908-0034', 'completed', '{\"nl\":\"Veranda Configurator\\nDimensions: 8m × 3m (24 m²)\\nGutter: Standard Gutter\\nColour: RAL 9010 Pure White\\nRoof Material: Polycarbonate Clear\\nLeft Side: Open\\nRight Side: Open\\nFront: Open\\nSun Protection: None\\nLighting: None\\nAddress: Surinamestraat 6, Utrecht 3531KL\\nCountry: NL\\nNotes: \"}', '{\"width\":8,\"depth\":3,\"area\":24,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":4200,\"options_adjustment\":0,\"subtotal\":4200,\"vat\":882,\"total\":5082}', 4200.00, 0.00, 0.00, 5082.00, '2026-10-08', NULL, 'EUR', NULL, 0.00, '2026-09-08 23:50:19', NULL, '2026-09-08 23:51:24', NULL, '2026-09-08 23:50:19', NULL, NULL, NULL, NULL, NULL, '2026-09-08 23:47:43', '2026-09-09 13:07:35', '2026-09-09 13:07:35'),
(35, 23, 'Q-20260909-0035', 'pending', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Premium Gutter\\nColour: RAL 6009 Moss Green\\nRoof Material: Tempered Glass Clear\\nLeft Side: Aluminium Wall\\nRight Side: Sliding Glass\\nFront: Folding Glass\\nSun Protection: Outdoor Awning\\nLighting: LED Strip Light\\nAddress: Surinamestraat 6, Utrecht 3531KL\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":48,\"option_name\":\"RAL 6009 Moss Green\",\"price_adjustment\":\"200.00\",\"color_code\":\"#2E4A36\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":53,\"option_name\":\"Tempered Glass Clear\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":58,\"option_name\":\"Aluminium Wall\",\"price_adjustment\":\"600.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":64,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":69,\"option_name\":\"Folding Glass\",\"price_adjustment\":\"4500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":75,\"option_name\":\"LED Strip Light\",\"price_adjustment\":\"650.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":11500,\"subtotal\":14300,\"vat\":3003,\"total\":17303}', 14300.00, 0.00, 0.00, 17303.00, '2026-10-09', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-09 00:04:49', '2026-09-09 13:07:30', '2026-09-09 13:07:30'),
(36, 23, 'Q-20260909-0036', 'pending', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Premium Gutter\\nColour: RAL 6009 Moss Green\\nRoof Material: Tempered Glass Clear\\nLeft Side: Aluminium Wall\\nRight Side: Sliding Glass\\nFront: Folding Glass\\nSun Protection: Outdoor Awning\\nLighting: LED Strip Light\\nAddress: Surinamestraat 6, Utrecht 3531KL\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":48,\"option_name\":\"RAL 6009 Moss Green\",\"price_adjustment\":\"200.00\",\"color_code\":\"#2E4A36\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":53,\"option_name\":\"Tempered Glass Clear\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":58,\"option_name\":\"Aluminium Wall\",\"price_adjustment\":\"600.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":64,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":69,\"option_name\":\"Folding Glass\",\"price_adjustment\":\"4500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":75,\"option_name\":\"LED Strip Light\",\"price_adjustment\":\"650.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":11500,\"subtotal\":14300,\"vat\":3003,\"total\":17303}', 14300.00, 0.00, 0.00, 17303.00, '2026-10-09', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-09 00:04:53', '2026-09-09 13:07:27', '2026-09-09 13:07:27'),
(37, 23, 'Q-20260909-0034', 'completed', '{\"nl\":\"Veranda Configurator\\nDimensions: 8m × 3m (24 m²)\\nGutter: Standard Gutter\\nColour: RAL 9001 Cream\\nRoof Material: Polycarbonate Clear\\nLeft Side: Open\\nRight Side: Open\\nFront: Open\\nSun Protection: None\\nLighting: None\\nAddress: Surinamestraat 6, Utrecht 3531KL\\nCountry: NL\\nNotes: \"}', '{\"width\":8,\"depth\":3,\"area\":24,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":45,\"option_name\":\"RAL 9001 Cream\",\"price_adjustment\":\"200.00\",\"color_code\":\"#F4E8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":4200,\"options_adjustment\":200,\"subtotal\":4400,\"vat\":924,\"total\":5324}', 4400.00, 0.00, 0.00, 5324.00, '2026-10-09', NULL, 'EUR', NULL, 0.00, '2026-09-09 13:09:24', NULL, '2026-09-09 13:10:00', NULL, '2026-09-09 13:09:24', NULL, NULL, NULL, NULL, NULL, '2026-09-09 13:08:22', '2026-09-09 13:10:00', NULL),
(38, 9, 'Q-20260909-0038', 'pending', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Standard Gutter\\nColour: RAL 9001 Cream\\nRoof Material: Polycarbonate Clear\\nLeft Side: Open\\nRight Side: Open\\nFront: Open\\nSun Protection: None\\nLighting: None\\nAddress: Test, Test 12e4\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":45,\"option_name\":\"RAL 9001 Cream\",\"price_adjustment\":\"200.00\",\"color_code\":\"#F4E8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":200,\"subtotal\":3000,\"vat\":630,\"total\":3630}', 3000.00, 0.00, 0.00, 3630.00, '2026-10-09', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-09 19:36:42', '2026-09-09 19:36:42', NULL),
(39, 9, 'Q-20260909-0039', 'completed', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Standard Gutter\\nColour: RAL 9001 Cream\\nRoof Material: Polycarbonate Clear\\nLeft Side: Open\\nRight Side: Open\\nFront: Open\\nSun Protection: None\\nLighting: None\\nAddress: Test, Test 12e4\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":45,\"option_name\":\"RAL 9001 Cream\",\"price_adjustment\":\"200.00\",\"color_code\":\"#F4E8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":200,\"subtotal\":3000,\"vat\":630,\"total\":3630}', 3000.00, 0.00, 0.00, 3630.00, '2026-10-09', NULL, 'EUR', NULL, 0.00, '2026-09-09 19:38:31', NULL, '2026-09-09 19:39:13', NULL, '2026-09-09 19:38:31', NULL, NULL, NULL, NULL, NULL, '2026-09-09 19:36:46', '2026-09-09 19:39:13', NULL),
(40, 9, 'Q-20260909-0040', 'active', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Standard Gutter\\nColour: RAL 9010 Pure White\\nRoof Material: Polycarbonate Clear\\nLeft Side: Open\\nRight Side: Open\\nFront: Open\\nSun Protection: None\\nLighting: None\\nAddress: Elmoalmeen street, kafr el sheikh 33512\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":0,\"subtotal\":2800,\"vat\":588,\"total\":3388}', 2800.00, 0.00, 0.00, 3388.00, '2026-10-09', NULL, 'EUR', NULL, 0.00, '2026-09-09 20:05:38', NULL, NULL, NULL, '2026-09-09 20:05:38', NULL, NULL, NULL, NULL, NULL, '2026-09-09 20:05:12', '2026-09-09 20:05:38', NULL),
(41, 23, 'Q-20260909-0041', 'rejected', '{\"nl\":\"Veranda Configurator\\nDimensions: 3m × 5m (15 m²)\\nGutter: Standard Gutter\\nColour: RAL 7016 Anthracite Grey\\nRoof Material: Polycarbonate Clear\\nLeft Side: Sliding Glass\\nRight Side: Sliding Glass\\nFront: Folding Glass\\nSun Protection: Outdoor Awning\\nLighting: Premium LED System\\nAddress: Surinamestraat 6, Utrecht 3531KL\\nCountry: NL\\nNotes: \"}', '{\"width\":3,\"depth\":5,\"area\":15,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":44,\"option_name\":\"RAL 7016 Anthracite Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#35383D\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":59,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":64,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":69,\"option_name\":\"Folding Glass\",\"price_adjustment\":\"4500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":76,\"option_name\":\"Premium LED System\",\"price_adjustment\":\"1100.00\",\"color_code\":null}},\"base_price\":3600,\"options_adjustment\":12000,\"subtotal\":15600,\"vat\":3276,\"total\":18876}', 15600.00, 0.00, 0.00, 18876.00, '2026-10-09', NULL, 'EUR', NULL, 0.00, '2026-09-09 21:20:13', NULL, '2026-09-09 21:21:24', '2026-09-10 14:41:46', '2026-09-09 21:20:13', NULL, 'لم تعد صالحة', NULL, 'لا يوجد', NULL, '2026-09-09 21:18:03', '2026-09-10 14:41:46', NULL),
(42, 20, 'Q-20260910-0042', 'pending', '{\"nl\":\"Veranda Configurator\\nDimensions: 6m × 3m (18 m²)\\nGutter: Premium Gutter\\nColour: RAL 9001 Cream\\nRoof Material: Polycarbonate Opal\\nLeft Side: Glass Panel\\nRight Side: Aluminium Wall\\nFront: Sliding Glass\\nSun Protection: Outdoor Awning\\nLighting: None\\nAddress: Surinamestraat 6, Utrecht 3531KL\\nCountry: NL\\nNotes: \"}', '{\"width\":6,\"depth\":3,\"area\":18,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":45,\"option_name\":\"RAL 9001 Cream\",\"price_adjustment\":\"200.00\",\"color_code\":\"#F4E8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":51,\"option_name\":\"Polycarbonate Opal\",\"price_adjustment\":\"150.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":56,\"option_name\":\"Glass Panel\",\"price_adjustment\":\"800.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":63,\"option_name\":\"Aluminium Wall\",\"price_adjustment\":\"600.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":68,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"3500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":3400,\"options_adjustment\":7400,\"subtotal\":10800,\"vat\":2268,\"total\":13068}', 10800.00, 0.00, 0.00, 13068.00, '2026-10-10', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-10 13:04:15', '2026-09-10 13:10:17', '2026-09-10 13:10:17'),
(100, 23, 'Q-20260911-0042', 'pending', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Standard Gutter\\nColour: RAL 7035 Light Grey\\nRoof Material: Polycarbonate Clear\\nLeft Side: Open\\nRight Side: Open\\nFront: Open\\nSun Protection: None\\nLighting: None\\nAddress: Surinamestraat 6, ‏أوترخت‏، ‏هولندا‏ 3531KL\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":46,\"option_name\":\"RAL 7035 Light Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#C8C8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":200,\"subtotal\":3000,\"vat\":630,\"total\":3630}', 3000.00, 0.00, 0.00, 3630.00, '2026-10-11', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-11 23:49:20', '2026-09-11 23:49:20', NULL),
(101, 20, 'Q-20260911-0101', 'pending', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Standard Gutter\\nColour: RAL 9010 Pure White\\nRoof Material: Polycarbonate Clear\\nLeft Side: Open\\nRight Side: Open\\nFront: Open\\nSun Protection: None\\nLighting: None\\nAddress: Surinamestraat 6, ‏أوترخت‏، ‏هولندا‏ 3531KL\\nCountry: NL\\nNotes: Hell\"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":0,\"subtotal\":2800,\"vat\":588,\"total\":3388}', 2800.00, 0.00, 0.00, 3388.00, '2026-10-11', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-11 23:51:16', '2026-09-11 23:51:16', NULL),
(102, 20, 'Q-20260911-0102', 'pending', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Standard Gutter\\nColour: RAL 9010 Pure White\\nRoof Material: Polycarbonate Clear\\nLeft Side: Open\\nRight Side: Open\\nFront: Open\\nSun Protection: None\\nLighting: None\\nAddress: Surinamestraat 6, Utrecht 3531KL\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":0,\"subtotal\":2800,\"vat\":588,\"total\":3388}', 2800.00, 0.00, 0.00, 3388.00, '2026-10-11', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-11 23:52:46', '2026-09-11 23:52:46', NULL),
(103, 23, 'Q-20260911-0103', 'pending', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Standard Gutter\\nColour: RAL 1019 Beige Grey\\nRoof Material: Tempered Glass Clear\\nLeft Side: Open\\nRight Side: Aluminium Wall\\nFront: Sliding Glass\\nSun Protection: Outdoor Awning\\nLighting: Premium LED System\\nAddress: Surinamestraat 6, Utrecht 3531KL\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":47,\"option_name\":\"RAL 1019 Beige Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#C2B6A4\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":53,\"option_name\":\"Tempered Glass Clear\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":63,\"option_name\":\"Aluminium Wall\",\"price_adjustment\":\"600.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":68,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"3500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":76,\"option_name\":\"Premium LED System\",\"price_adjustment\":\"1100.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":8400,\"subtotal\":11200,\"vat\":2352,\"total\":13552}', 11200.00, 0.00, 0.00, 13552.00, '2026-10-11', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-11 23:53:23', '2026-09-11 23:53:23', NULL);
INSERT INTO `quotes` (`id`, `customer_id`, `quote_number`, `status`, `notes`, `configurator_data`, `subtotal`, `discount_percent`, `discount_amount`, `total`, `valid_until`, `shipping_address`, `currency`, `coupon_id`, `coupon_discount`, `sent_at`, `viewed_at`, `accepted_at`, `rejected_at`, `activated_at`, `review_started_at`, `rejection_reason`, `submitted_availability`, `rejection_alternatives`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(104, 25, 'Q-20260916-0104', 'pending', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Standard Gutter\\nColour: RAL 9010 Pure White\\nRoof Material: Polycarbonate Clear\\nLeft Side: Open\\nRight Side: Open\\nFront: Open\\nSun Protection: None\\nLighting: None\\nAddress: cairo 1, cairo 33512\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":0,\"subtotal\":2800,\"vat\":588,\"total\":3388}', 2800.00, 0.00, 0.00, 3388.00, '2026-10-16', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-16 13:10:34', '2026-09-16 13:10:34', NULL),
(105, 9, 'Q-20260916-0105', 'pending', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Standard Gutter\\nColour: RAL 9010 Pure White\\nRoof Material: Polycarbonate Clear\\nLeft Side: Open\\nRight Side: Open\\nFront: Open\\nSun Protection: None\\nLighting: None\\nAddress: تست, تست \\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":0,\"subtotal\":2800,\"vat\":588,\"total\":3388}', 2800.00, 0.00, 0.00, 3388.00, '2026-10-16', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-16 16:32:14', '2026-09-16 16:32:14', NULL),
(106, 9, 'Q-20260916-0106', 'pending', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Standard Gutter\\nColour: RAL 9010 Pure White\\nRoof Material: Polycarbonate Clear\\nLeft Side: Open\\nRight Side: Open\\nFront: Open\\nSun Protection: None\\nLighting: None\\nAddress: تست, تست \\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":0,\"subtotal\":2800,\"vat\":588,\"total\":3388}', 2800.00, 0.00, 0.00, 3388.00, '2026-10-16', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-16 16:32:19', '2026-09-16 16:32:19', NULL),
(107, 9, 'Q-20260918-0107', 'pending', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Standard Gutter\\nColour: RAL 9001 Cream\\nRoof Material: Polycarbonate Bronze\\nLeft Side: Half Glass Panel\\nRight Side: Glass Panel\\nFront: Half Glass Panel\\nSun Protection: Integrated Blind\\nLighting: LED Spot Lights\\nAddress: cairo 1, cairo 33512\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":45,\"option_name\":\"RAL 9001 Cream\",\"price_adjustment\":\"200.00\",\"color_code\":\"#F4E8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":52,\"option_name\":\"Polycarbonate Bronze\",\"price_adjustment\":\"200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":57,\"option_name\":\"Half Glass Panel\",\"price_adjustment\":\"500.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":61,\"option_name\":\"Glass Panel\",\"price_adjustment\":\"800.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":67,\"option_name\":\"Half Glass Panel\",\"price_adjustment\":\"900.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":71,\"option_name\":\"Integrated Blind\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":74,\"option_name\":\"LED Spot Lights\",\"price_adjustment\":\"450.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":4250,\"subtotal\":7050,\"vat\":1480.5,\"total\":8530.5}', 7050.00, 0.00, 0.00, 8530.50, '2026-10-18', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-18 17:58:05', '2026-09-18 17:58:05', NULL),
(108, 9, 'Q-20260918-0108', 'completed', '{\"nl\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Standard Gutter\\nColour: RAL 9001 Cream\\nRoof Material: Polycarbonate Bronze\\nLeft Side: Half Glass Panel\\nRight Side: Glass Panel\\nFront: Half Glass Panel\\nSun Protection: Integrated Blind\\nLighting: LED Spot Lights\\nAddress: cairo 1, cairo 33512\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":45,\"option_name\":\"RAL 9001 Cream\",\"price_adjustment\":\"200.00\",\"color_code\":\"#F4E8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":52,\"option_name\":\"Polycarbonate Bronze\",\"price_adjustment\":\"200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":57,\"option_name\":\"Half Glass Panel\",\"price_adjustment\":\"500.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":61,\"option_name\":\"Glass Panel\",\"price_adjustment\":\"800.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":67,\"option_name\":\"Half Glass Panel\",\"price_adjustment\":\"900.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":71,\"option_name\":\"Integrated Blind\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":74,\"option_name\":\"LED Spot Lights\",\"price_adjustment\":\"450.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":4250,\"subtotal\":7050,\"vat\":1480.5,\"total\":8530.5}', 7050.00, 0.00, 0.00, 8530.50, '2026-10-18', NULL, 'EUR', NULL, 0.00, '2026-09-18 18:06:29', NULL, '2026-09-18 18:17:10', NULL, '2026-09-18 18:06:29', NULL, NULL, NULL, NULL, NULL, '2026-09-18 17:58:11', '2026-09-18 18:17:10', NULL),
(109, 9, 'Q-20260920-0109', 'pending', '{\"en\":\"Veranda Configurator\\nDimensions: 4m × 3m (12 m²)\\nGutter: Premium Gutter\\nColour: Anodized Silver\\nRoof Material: Polycarbonate Clear (clear)\\nLeft Side: Open\\nRight Side: Open\\nFront: Folding Glass\\nSun Protection: None\\nLighting: None\\nAddress: cairo 1, cairo 33512\\nCountry: NL\\nNotes: \"}', '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":350,\"color_code\":null,\"technical_specs\":[],\"sub_option_id\":null,\"sub_option_name\":null,\"sub_option_price_adjustment\":null,\"sub_technical_specs\":[]},\"colour\":{\"group_name\":\"Colour\",\"option_id\":49,\"option_name\":\"Anodized Silver\",\"price_adjustment\":400,\"color_code\":\"#B0B0B0\",\"technical_specs\":[],\"sub_option_id\":null,\"sub_option_name\":null,\"sub_option_price_adjustment\":null,\"sub_technical_specs\":[]},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":200,\"color_code\":null,\"technical_specs\":[],\"sub_option_id\":77,\"sub_option_name\":\"clear\",\"sub_option_price_adjustment\":\"200.00\",\"sub_technical_specs\":[]},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":0,\"color_code\":null,\"technical_specs\":[],\"sub_option_id\":null,\"sub_option_name\":null,\"sub_option_price_adjustment\":null,\"sub_technical_specs\":[]},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":0,\"color_code\":null,\"technical_specs\":[],\"sub_option_id\":null,\"sub_option_name\":null,\"sub_option_price_adjustment\":null,\"sub_technical_specs\":[]},\"front\":{\"group_name\":\"Front\",\"option_id\":69,\"option_name\":\"Folding Glass\",\"price_adjustment\":4500,\"color_code\":null,\"technical_specs\":[],\"sub_option_id\":null,\"sub_option_name\":null,\"sub_option_price_adjustment\":null,\"sub_technical_specs\":[]},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":0,\"color_code\":null,\"technical_specs\":[],\"sub_option_id\":null,\"sub_option_name\":null,\"sub_option_price_adjustment\":null,\"sub_technical_specs\":[]},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":0,\"color_code\":null,\"technical_specs\":[],\"sub_option_id\":null,\"sub_option_name\":null,\"sub_option_price_adjustment\":null,\"sub_technical_specs\":[]}},\"base_price\":2800,\"options_adjustment\":5450,\"subtotal\":8250,\"vat\":1732.5,\"total\":9982.5}', 8250.00, 0.00, 0.00, 9982.50, '2026-10-20', NULL, 'EUR', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-20 18:17:59', '2026-09-20 18:17:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `quote_items`
--

CREATE TABLE `quote_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quote_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options`)),
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quote_items`
--

INSERT INTO `quote_items` (`id`, `quote_id`, `product_id`, `product_name`, `sku`, `description`, `quantity`, `unit_price`, `subtotal`, `options`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Winter Garden Compact 3×3m', NULL, NULL, 1, 18378.27, 18378.27, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(2, 1, NULL, 'Sliding Door System 5m', NULL, NULL, 3, 9261.59, 27784.77, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(3, 1, NULL, 'Sliding Glass Wall 6m', NULL, NULL, 2, 16317.15, 32634.30, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(4, 2, NULL, 'Security Roller Shutter 3×2.5m', NULL, NULL, 2, 4505.88, 9011.77, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(5, 2, NULL, 'Sliding Glass Wall 6m', NULL, NULL, 2, 17554.30, 35108.60, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(6, 2, NULL, 'Bioclimatic Pergola 4×3m', NULL, NULL, 1, 14147.56, 14147.56, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(7, 2, NULL, 'Security Roller Shutter 3×2.5m', NULL, NULL, 2, 4440.26, 8880.53, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(8, 3, NULL, 'Motorised Roller Shutter 2.5×2m', NULL, NULL, 1, 3387.15, 3387.15, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(9, 3, NULL, 'Motorised Roller Shutter 2.5×2m', NULL, NULL, 1, 4548.91, 4548.91, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(10, 4, NULL, 'Winter Garden Compact 3×3m', NULL, NULL, 1, 17021.92, 17021.92, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(11, 4, NULL, 'Bioclimatic Pergola 4×3m', NULL, NULL, 1, 12252.95, 12252.95, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(12, 4, NULL, 'Winter Garden Compact 3×3m', NULL, NULL, 3, 21064.03, 63192.09, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(13, 4, NULL, 'Bioclimatic Pergola 4×3m', NULL, NULL, 3, 13299.52, 39898.56, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(14, 5, NULL, 'Security Roller Shutter 3×2.5m', NULL, NULL, 2, 5621.92, 11243.84, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(15, 5, NULL, 'Folding Glass Wall 8m', NULL, NULL, 3, 23172.14, 69516.41, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(16, 6, NULL, 'Compact Roller Shutter 1.5×1.5m', NULL, NULL, 1, 1860.65, 1860.65, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(17, 6, NULL, 'Winter Garden 5×4m', NULL, NULL, 3, 29147.15, 87441.45, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(18, 6, NULL, 'Sliding Door System 5m', NULL, NULL, 2, 7130.45, 14260.90, NULL, 0, '2026-05-23 03:20:50', '2026-05-23 03:20:50'),
(19, 7, NULL, 'Pergola with LED System 4×5m', NULL, NULL, 1, 15539.26, 15539.26, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(20, 7, NULL, 'Aluminium Casement Window', NULL, NULL, 2, 2021.24, 4042.48, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(21, 7, NULL, 'Winter Garden 5×4m', NULL, NULL, 3, 24838.58, 74515.75, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(22, 8, NULL, 'Sliding Glass Wall 6m', NULL, NULL, 2, 14375.02, 28750.04, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(23, 8, NULL, 'Aluminium Casement Window', NULL, NULL, 3, 1976.65, 5929.96, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(24, 8, NULL, 'Compact Roller Shutter 1.5×1.5m', NULL, NULL, 1, 2309.00, 2309.00, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(25, 8, NULL, 'Security Roller Shutter 3×2.5m', NULL, NULL, 1, 4304.97, 4304.97, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(26, 9, NULL, 'Sliding Door System 5m', NULL, NULL, 2, 10534.85, 21069.70, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(27, 9, NULL, 'Winter Garden Compact 3×3m', NULL, NULL, 1, 19424.35, 19424.35, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(28, 9, NULL, 'Aluminium Casement Window', NULL, NULL, 2, 1787.90, 3575.79, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(29, 10, NULL, 'Aluminium Casement Window', NULL, NULL, 1, 1864.60, 1864.60, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(30, 10, NULL, 'Sliding Door System 5m', NULL, NULL, 2, 7216.88, 14433.77, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(31, 11, NULL, 'Winter Garden Compact 3×3m', NULL, NULL, 1, 22170.21, 22170.21, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(32, 11, NULL, 'Winter Garden 5×4m', NULL, NULL, 2, 26188.12, 52376.24, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(33, 11, NULL, 'Sliding Glass Wall 6m', NULL, NULL, 3, 18810.56, 56431.67, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(34, 12, NULL, 'Bioclimatic Pergola 4×3m', NULL, NULL, 3, 10317.50, 30952.49, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(35, 13, NULL, 'Security Roller Shutter 3×2.5m', NULL, NULL, 2, 4301.85, 8603.70, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(36, 14, NULL, 'Winter Garden Compact 3×3m', NULL, NULL, 2, 19978.30, 39956.61, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(37, 15, NULL, 'Sliding Door System 5m', NULL, NULL, 3, 7656.05, 22968.15, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(38, 15, NULL, 'Winter Garden Compact 3×3m', NULL, NULL, 3, 17016.80, 51050.40, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(39, 15, NULL, 'Motorised Roller Shutter 2.5×2m', NULL, NULL, 1, 3671.91, 3671.91, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(40, 16, NULL, 'Winter Garden Compact 3×3m', NULL, NULL, 3, 22163.49, 66490.48, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(41, 16, NULL, 'Folding Glass Wall 8m', NULL, NULL, 1, 26030.84, 26030.84, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(42, 16, NULL, 'Winter Garden 5×4m', NULL, NULL, 3, 33248.15, 99744.45, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(43, 16, NULL, 'Motorised Roller Shutter 2.5×2m', NULL, NULL, 3, 3332.85, 9998.56, NULL, 0, '2026-05-23 03:20:51', '2026-05-23 03:20:51'),
(44, 18, NULL, 'Bioclimatic Pergola', NULL, 'Bioclimatic Pergola - Black Finish\nDimensions: 4m × 3m', 1, 14750.00, 14750.00, '{\"system_type_id\":1,\"system_type_name\":\"Bioclimatic Pergola\",\"finish_id\":2,\"finish_name\":\"Black\",\"addon_ids\":[1],\"addon_names\":[\"LED Integration Kit\"],\"width\":4,\"depth\":3,\"area\":12,\"size_surcharge\":0,\"discount\":0}', 0, '2026-07-05 06:11:11', '2026-07-05 06:11:11'),
(45, 19, NULL, 'Bioclimatic Pergola', NULL, 'Bioclimatic Pergola - Black Finish\nDimensions: 4m × 3m', 1, 14750.00, 14750.00, '{\"system_type_id\":1,\"system_type_name\":\"Bioclimatic Pergola\",\"finish_id\":2,\"finish_name\":\"Black\",\"addon_ids\":[1],\"addon_names\":[\"LED Integration Kit\"],\"width\":4,\"depth\":3,\"area\":12,\"size_surcharge\":0,\"discount\":0}', 0, '2026-07-05 06:11:15', '2026-07-05 06:11:15'),
(46, 20, NULL, 'Bioclimatic Pergola', NULL, 'Bioclimatic Pergola - Black Finish\nDimensions: 4m × 3m', 1, 14750.00, 14750.00, '{\"system_type_id\":1,\"system_type_name\":\"Bioclimatic Pergola\",\"finish_id\":2,\"finish_name\":\"Black\",\"addon_ids\":[1],\"addon_names\":[\"LED Integration Kit\"],\"width\":4,\"depth\":3,\"area\":12,\"size_surcharge\":0,\"discount\":0}', 0, '2026-07-05 06:11:23', '2026-07-05 06:11:23'),
(47, 21, NULL, 'Bioclimatic Pergola', NULL, 'Bioclimatic Pergola - White Finish\nDimensions: 4m × 3m', 1, 14300.00, 14300.00, '{\"system_type_id\":1,\"system_type_name\":\"Bioclimatic Pergola\",\"finish_id\":1,\"finish_name\":\"White\",\"addon_ids\":[1],\"addon_names\":[\"LED Integration Kit\"],\"width\":4,\"depth\":3,\"area\":12,\"size_surcharge\":0,\"discount\":0}', 0, '2026-07-05 06:15:14', '2026-07-05 06:15:14'),
(48, 22, NULL, 'Bioclimatic Pergola', NULL, 'Bioclimatic Pergola - White Finish\nDimensions: 4m × 3m', 1, 21450.00, 21450.00, '{\"system_type_id\":1,\"system_type_name\":\"Bioclimatic Pergola\",\"finish_id\":1,\"finish_name\":\"White\",\"addon_ids\":[1,2,3],\"addon_names\":[\"LED Integration Kit\",\"Motorised Screens (x4)\",\"Infrared Heating\"],\"width\":4,\"depth\":3,\"area\":12,\"size_surcharge\":0,\"discount\":1072.5}', 0, '2026-07-05 17:29:12', '2026-07-05 17:29:12'),
(49, 23, NULL, 'Bioclimatic Pergola', NULL, 'Bioclimatic Pergola - White Finish\nDimensions: 4m × 3m', 1, 18500.00, 18500.00, '{\"system_type_id\":1,\"system_type_name\":\"Bioclimatic Pergola\",\"finish_id\":1,\"finish_name\":\"White\",\"addon_ids\":[1,2],\"addon_names\":[\"LED Integration Kit\",\"Motorised Screens (x4)\"],\"width\":4,\"depth\":3,\"area\":12,\"size_surcharge\":0,\"discount\":925}', 0, '2026-07-05 17:57:13', '2026-07-05 17:57:13'),
(50, 24, NULL, 'Bioclimatic Pergola', NULL, 'Bioclimatic Pergola - Black Finish\nDimensions: 9m × 9m', 1, 47930.00, 47930.00, '{\"system_type_id\":1,\"system_type_name\":\"Bioclimatic Pergola\",\"finish_id\":2,\"finish_name\":\"Black\",\"addon_ids\":[1,2],\"addon_names\":[\"LED Integration Kit\",\"Motorised Screens (x4)\"],\"width\":9,\"depth\":9,\"area\":81,\"size_surcharge\":28980,\"discount\":2396.5}', 0, '2026-07-06 02:42:50', '2026-07-06 02:42:50'),
(51, 25, NULL, 'Custom Veranda', NULL, 'Veranda 8.5m × 4.5m — Gutter: Premium Gutter, Colour: RAL 7016 Anthracite Grey, Roof Material: Tempered Glass Clear, Left Side: Aluminium Wall, Right Side: Open, Front: Sliding Glass, Sun Protection: Integrated Blind, Lighting: Premium LED System', 1, 15150.00, 15150.00, '{\"width\":8.5,\"depth\":4.5,\"area\":38.25,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":44,\"option_name\":\"RAL 7016 Anthracite Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#35383D\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":53,\"option_name\":\"Tempered Glass Clear\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":58,\"option_name\":\"Aluminium Wall\",\"price_adjustment\":\"600.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":68,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"3500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":71,\"option_name\":\"Integrated Blind\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":76,\"option_name\":\"Premium LED System\",\"price_adjustment\":\"1100.00\",\"color_code\":null}},\"base_price\":7000,\"options_adjustment\":8150,\"subtotal\":15150,\"vat\":3181.5,\"total\":18331.5}', 0, '2026-08-29 16:26:18', '2026-08-29 16:26:18'),
(52, 26, NULL, 'Custom Veranda', NULL, 'Veranda 5m × 3m — Gutter: Premium Gutter, Colour: RAL 7035 Light Grey, Roof Material: Polycarbonate Bronze, Left Side: Glass Panel, Right Side: Sliding Glass, Front: Sliding Glass, Sun Protection: Outdoor Awning, Lighting: LED Spot Lights', 1, 12900.00, 12900.00, '{\"width\":5,\"depth\":3,\"area\":15,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":46,\"option_name\":\"RAL 7035 Light Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#C8C8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":52,\"option_name\":\"Polycarbonate Bronze\",\"price_adjustment\":\"200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":56,\"option_name\":\"Glass Panel\",\"price_adjustment\":\"800.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":64,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":68,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"3500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":74,\"option_name\":\"LED Spot Lights\",\"price_adjustment\":\"450.00\",\"color_code\":null}},\"base_price\":3400,\"options_adjustment\":9500,\"subtotal\":12900,\"vat\":2709,\"total\":15609}', 0, '2026-09-03 10:36:00', '2026-09-03 10:36:00'),
(53, 27, NULL, 'Custom Veranda', NULL, 'Veranda 8m × 4.5m — Gutter: Premium Gutter, Colour: RAL 7016 Anthracite Grey, Roof Material: Tempered Glass Clear, Left Side: Open, Right Side: Open, Front: Glass Panel, Sun Protection: Integrated Blind, Lighting: LED Strip Light', 1, 10600.00, 10600.00, '{\"width\":8,\"depth\":4.5,\"area\":36,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":44,\"option_name\":\"RAL 7016 Anthracite Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#35383D\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":53,\"option_name\":\"Tempered Glass Clear\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":66,\"option_name\":\"Glass Panel\",\"price_adjustment\":\"1500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":71,\"option_name\":\"Integrated Blind\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":75,\"option_name\":\"LED Strip Light\",\"price_adjustment\":\"650.00\",\"color_code\":null}},\"base_price\":5500,\"options_adjustment\":5100,\"subtotal\":10600,\"vat\":2226,\"total\":12826}', 0, '2026-09-03 11:50:47', '2026-09-03 11:50:47'),
(54, 29, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Standard Gutter, Colour: RAL 9010 Pure White, Roof Material: Polycarbonate Clear, Left Side: Open, Right Side: Open, Front: Open, Sun Protection: None, Lighting: None', 1, 2800.00, 2800.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":0,\"subtotal\":2800,\"vat\":588,\"total\":3388}', 0, '2026-09-06 11:58:03', '2026-09-06 11:58:03'),
(55, 30, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Premium Gutter, Colour: RAL 1019 Beige Grey, Roof Material: Tempered Glass Tinted, Left Side: Sliding Glass, Right Side: Sliding Glass, Front: Sliding Glass, Sun Protection: Outdoor Awning, Lighting: Premium LED System', 1, 15650.00, 15650.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":47,\"option_name\":\"RAL 1019 Beige Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#C2B6A4\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":54,\"option_name\":\"Tempered Glass Tinted\",\"price_adjustment\":\"1500.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":59,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":64,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":68,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"3500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":76,\"option_name\":\"Premium LED System\",\"price_adjustment\":\"1100.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":12850,\"subtotal\":15650,\"vat\":3286.5,\"total\":18936.5}', 0, '2026-09-06 19:43:42', '2026-09-06 19:43:42'),
(56, 31, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Premium Gutter, Colour: RAL 1019 Beige Grey, Roof Material: Tempered Glass Tinted, Left Side: Sliding Glass, Right Side: Sliding Glass, Front: Sliding Glass, Sun Protection: Outdoor Awning, Lighting: Premium LED System', 1, 15650.00, 15650.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":47,\"option_name\":\"RAL 1019 Beige Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#C2B6A4\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":54,\"option_name\":\"Tempered Glass Tinted\",\"price_adjustment\":\"1500.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":59,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":64,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":68,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"3500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":76,\"option_name\":\"Premium LED System\",\"price_adjustment\":\"1100.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":12850,\"subtotal\":15650,\"vat\":3286.5,\"total\":18936.5}', 0, '2026-09-06 19:43:44', '2026-09-06 19:43:44'),
(57, 32, NULL, 'Custom Veranda', NULL, 'Veranda 8m × 3m — Gutter: Standard Gutter, Colour: RAL 9001 Cream, Roof Material: Polycarbonate Bronze, Left Side: Aluminium Wall, Right Side: Glass Panel, Front: Half Glass Panel, Sun Protection: Outdoor Awning, Lighting: Premium LED System', 1, 9800.00, 9800.00, '{\"width\":8,\"depth\":3,\"area\":24,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":45,\"option_name\":\"RAL 9001 Cream\",\"price_adjustment\":\"200.00\",\"color_code\":\"#F4E8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":52,\"option_name\":\"Polycarbonate Bronze\",\"price_adjustment\":\"200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":58,\"option_name\":\"Aluminium Wall\",\"price_adjustment\":\"600.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":61,\"option_name\":\"Glass Panel\",\"price_adjustment\":\"800.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":67,\"option_name\":\"Half Glass Panel\",\"price_adjustment\":\"900.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":76,\"option_name\":\"Premium LED System\",\"price_adjustment\":\"1100.00\",\"color_code\":null}},\"base_price\":4200,\"options_adjustment\":5600,\"subtotal\":9800,\"vat\":2058,\"total\":11858}', 0, '2026-09-06 21:12:59', '2026-09-06 21:12:59'),
(58, 30, NULL, 'A balk', '1', NULL, 2, 100.00, 250.00, '{\"Kleur\":\"Antaciet\"}', 0, '2026-09-07 16:56:04', '2026-09-07 16:56:45'),
(59, 33, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Standard Gutter, Colour: RAL 1019 Beige Grey, Roof Material: Polycarbonate Clear, Left Side: Open, Right Side: Open, Front: Open, Sun Protection: None, Lighting: None', 1, 3000.00, 3000.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":47,\"option_name\":\"RAL 1019 Beige Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#C2B6A4\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":200,\"subtotal\":3000,\"vat\":630,\"total\":3630}', 0, '2026-09-08 18:03:51', '2026-09-08 18:03:51'),
(60, 34, NULL, 'Custom Veranda', NULL, 'Veranda 8m × 3m — Gutter: Standard Gutter, Colour: RAL 9010 Pure White, Roof Material: Polycarbonate Clear, Left Side: Open, Right Side: Open, Front: Open, Sun Protection: None, Lighting: None', 1, 4200.00, 4200.00, '{\"width\":8,\"depth\":3,\"area\":24,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":4200,\"options_adjustment\":0,\"subtotal\":4200,\"vat\":882,\"total\":5082}', 0, '2026-09-08 23:47:43', '2026-09-08 23:47:43'),
(61, 35, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Premium Gutter, Colour: RAL 6009 Moss Green, Roof Material: Tempered Glass Clear, Left Side: Aluminium Wall, Right Side: Sliding Glass, Front: Folding Glass, Sun Protection: Outdoor Awning, Lighting: LED Strip Light', 1, 14300.00, 14300.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":48,\"option_name\":\"RAL 6009 Moss Green\",\"price_adjustment\":\"200.00\",\"color_code\":\"#2E4A36\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":53,\"option_name\":\"Tempered Glass Clear\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":58,\"option_name\":\"Aluminium Wall\",\"price_adjustment\":\"600.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":64,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":69,\"option_name\":\"Folding Glass\",\"price_adjustment\":\"4500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":75,\"option_name\":\"LED Strip Light\",\"price_adjustment\":\"650.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":11500,\"subtotal\":14300,\"vat\":3003,\"total\":17303}', 0, '2026-09-09 00:04:49', '2026-09-09 00:04:49'),
(62, 36, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Premium Gutter, Colour: RAL 6009 Moss Green, Roof Material: Tempered Glass Clear, Left Side: Aluminium Wall, Right Side: Sliding Glass, Front: Folding Glass, Sun Protection: Outdoor Awning, Lighting: LED Strip Light', 1, 14300.00, 14300.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":48,\"option_name\":\"RAL 6009 Moss Green\",\"price_adjustment\":\"200.00\",\"color_code\":\"#2E4A36\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":53,\"option_name\":\"Tempered Glass Clear\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":58,\"option_name\":\"Aluminium Wall\",\"price_adjustment\":\"600.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":64,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":69,\"option_name\":\"Folding Glass\",\"price_adjustment\":\"4500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":75,\"option_name\":\"LED Strip Light\",\"price_adjustment\":\"650.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":11500,\"subtotal\":14300,\"vat\":3003,\"total\":17303}', 0, '2026-09-09 00:04:53', '2026-09-09 00:04:53'),
(63, 37, NULL, 'Custom Veranda', NULL, 'Veranda 8m × 3m — Gutter: Standard Gutter, Colour: RAL 9001 Cream, Roof Material: Polycarbonate Clear, Left Side: Open, Right Side: Open, Front: Open, Sun Protection: None, Lighting: None', 1, 4400.00, 4400.00, '{\"width\":8,\"depth\":3,\"area\":24,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":45,\"option_name\":\"RAL 9001 Cream\",\"price_adjustment\":\"200.00\",\"color_code\":\"#F4E8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":4200,\"options_adjustment\":200,\"subtotal\":4400,\"vat\":924,\"total\":5324}', 0, '2026-09-09 13:08:22', '2026-09-09 13:08:22'),
(64, 38, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Standard Gutter, Colour: RAL 9001 Cream, Roof Material: Polycarbonate Clear, Left Side: Open, Right Side: Open, Front: Open, Sun Protection: None, Lighting: None', 1, 3000.00, 3000.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":45,\"option_name\":\"RAL 9001 Cream\",\"price_adjustment\":\"200.00\",\"color_code\":\"#F4E8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":200,\"subtotal\":3000,\"vat\":630,\"total\":3630}', 0, '2026-09-09 19:36:42', '2026-09-09 19:36:42'),
(65, 39, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Standard Gutter, Colour: RAL 9001 Cream, Roof Material: Polycarbonate Clear, Left Side: Open, Right Side: Open, Front: Open, Sun Protection: None, Lighting: None', 1, 3000.00, 3000.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":45,\"option_name\":\"RAL 9001 Cream\",\"price_adjustment\":\"200.00\",\"color_code\":\"#F4E8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":200,\"subtotal\":3000,\"vat\":630,\"total\":3630}', 0, '2026-09-09 19:36:46', '2026-09-09 19:36:46'),
(66, 40, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Standard Gutter, Colour: RAL 9010 Pure White, Roof Material: Polycarbonate Clear, Left Side: Open, Right Side: Open, Front: Open, Sun Protection: None, Lighting: None', 1, 2800.00, 2800.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":0,\"subtotal\":2800,\"vat\":588,\"total\":3388}', 0, '2026-09-09 20:05:12', '2026-09-09 20:05:12'),
(67, 41, NULL, 'Custom Veranda', NULL, 'Veranda 3m × 5m — Gutter: Standard Gutter, Colour: RAL 7016 Anthracite Grey, Roof Material: Polycarbonate Clear, Left Side: Sliding Glass, Right Side: Sliding Glass, Front: Folding Glass, Sun Protection: Outdoor Awning, Lighting: Premium LED System', 1, 15600.00, 15600.00, '{\"width\":3,\"depth\":5,\"area\":15,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":44,\"option_name\":\"RAL 7016 Anthracite Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#35383D\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":59,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":64,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"2200.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":69,\"option_name\":\"Folding Glass\",\"price_adjustment\":\"4500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":76,\"option_name\":\"Premium LED System\",\"price_adjustment\":\"1100.00\",\"color_code\":null}},\"base_price\":3600,\"options_adjustment\":12000,\"subtotal\":15600,\"vat\":3276,\"total\":18876}', 0, '2026-09-09 21:18:03', '2026-09-09 21:18:03'),
(68, 42, NULL, 'Custom Veranda', NULL, 'Veranda 6m × 3m — Gutter: Premium Gutter, Colour: RAL 9001 Cream, Roof Material: Polycarbonate Opal, Left Side: Glass Panel, Right Side: Aluminium Wall, Front: Sliding Glass, Sun Protection: Outdoor Awning, Lighting: None', 1, 10800.00, 10800.00, '{\"width\":6,\"depth\":3,\"area\":18,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":\"350.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":45,\"option_name\":\"RAL 9001 Cream\",\"price_adjustment\":\"200.00\",\"color_code\":\"#F4E8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":51,\"option_name\":\"Polycarbonate Opal\",\"price_adjustment\":\"150.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":56,\"option_name\":\"Glass Panel\",\"price_adjustment\":\"800.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":63,\"option_name\":\"Aluminium Wall\",\"price_adjustment\":\"600.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":68,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"3500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":3400,\"options_adjustment\":7400,\"subtotal\":10800,\"vat\":2268,\"total\":13068}', 0, '2026-09-10 13:04:15', '2026-09-10 13:04:15'),
(69, 100, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Standard Gutter, Colour: RAL 7035 Light Grey, Roof Material: Polycarbonate Clear, Left Side: Open, Right Side: Open, Front: Open, Sun Protection: None, Lighting: None', 1, 3000.00, 3000.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":46,\"option_name\":\"RAL 7035 Light Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#C8C8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":200,\"subtotal\":3000,\"vat\":630,\"total\":3630}', 0, '2026-09-11 23:49:20', '2026-09-11 23:49:20'),
(70, 101, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Standard Gutter, Colour: RAL 9010 Pure White, Roof Material: Polycarbonate Clear, Left Side: Open, Right Side: Open, Front: Open, Sun Protection: None, Lighting: None', 1, 2800.00, 2800.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":0,\"subtotal\":2800,\"vat\":588,\"total\":3388}', 0, '2026-09-11 23:51:16', '2026-09-11 23:51:16'),
(71, 102, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Standard Gutter, Colour: RAL 9010 Pure White, Roof Material: Polycarbonate Clear, Left Side: Open, Right Side: Open, Front: Open, Sun Protection: None, Lighting: None', 1, 2800.00, 2800.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":0,\"subtotal\":2800,\"vat\":588,\"total\":3388}', 0, '2026-09-11 23:52:46', '2026-09-11 23:52:46'),
(72, 103, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Standard Gutter, Colour: RAL 1019 Beige Grey, Roof Material: Tempered Glass Clear, Left Side: Open, Right Side: Aluminium Wall, Front: Sliding Glass, Sun Protection: Outdoor Awning, Lighting: Premium LED System', 1, 11200.00, 11200.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":47,\"option_name\":\"RAL 1019 Beige Grey\",\"price_adjustment\":\"200.00\",\"color_code\":\"#C2B6A4\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":53,\"option_name\":\"Tempered Glass Clear\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":63,\"option_name\":\"Aluminium Wall\",\"price_adjustment\":\"600.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":68,\"option_name\":\"Sliding Glass\",\"price_adjustment\":\"3500.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":72,\"option_name\":\"Outdoor Awning\",\"price_adjustment\":\"1800.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":76,\"option_name\":\"Premium LED System\",\"price_adjustment\":\"1100.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":8400,\"subtotal\":11200,\"vat\":2352,\"total\":13552}', 0, '2026-09-11 23:53:23', '2026-09-11 23:53:23'),
(73, 104, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Standard Gutter, Colour: RAL 9010 Pure White, Roof Material: Polycarbonate Clear, Left Side: Open, Right Side: Open, Front: Open, Sun Protection: None, Lighting: None', 1, 2800.00, 2800.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":0,\"subtotal\":2800,\"vat\":588,\"total\":3388}', 0, '2026-09-16 13:10:34', '2026-09-16 13:10:34'),
(74, 105, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Standard Gutter, Colour: RAL 9010 Pure White, Roof Material: Polycarbonate Clear, Left Side: Open, Right Side: Open, Front: Open, Sun Protection: None, Lighting: None', 1, 2800.00, 2800.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":0,\"subtotal\":2800,\"vat\":588,\"total\":3388}', 0, '2026-09-16 16:32:14', '2026-09-16 16:32:14'),
(75, 106, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Standard Gutter, Colour: RAL 9010 Pure White, Roof Material: Polycarbonate Clear, Left Side: Open, Right Side: Open, Front: Open, Sun Protection: None, Lighting: None', 1, 2800.00, 2800.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":42,\"option_name\":\"RAL 9010 Pure White\",\"price_adjustment\":\"0.00\",\"color_code\":\"#F5F5F0\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":65,\"option_name\":\"Open\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":\"0.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":0,\"subtotal\":2800,\"vat\":588,\"total\":3388}', 0, '2026-09-16 16:32:19', '2026-09-16 16:32:19');
INSERT INTO `quote_items` (`id`, `quote_id`, `product_id`, `product_name`, `sku`, `description`, `quantity`, `unit_price`, `subtotal`, `options`, `sort_order`, `created_at`, `updated_at`) VALUES
(76, 107, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Standard Gutter, Colour: RAL 9001 Cream, Roof Material: Polycarbonate Bronze, Left Side: Half Glass Panel, Right Side: Glass Panel, Front: Half Glass Panel, Sun Protection: Integrated Blind, Lighting: LED Spot Lights', 1, 7050.00, 7050.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":45,\"option_name\":\"RAL 9001 Cream\",\"price_adjustment\":\"200.00\",\"color_code\":\"#F4E8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":52,\"option_name\":\"Polycarbonate Bronze\",\"price_adjustment\":\"200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":57,\"option_name\":\"Half Glass Panel\",\"price_adjustment\":\"500.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":61,\"option_name\":\"Glass Panel\",\"price_adjustment\":\"800.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":67,\"option_name\":\"Half Glass Panel\",\"price_adjustment\":\"900.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":71,\"option_name\":\"Integrated Blind\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":74,\"option_name\":\"LED Spot Lights\",\"price_adjustment\":\"450.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":4250,\"subtotal\":7050,\"vat\":1480.5,\"total\":8530.5}', 0, '2026-09-18 17:58:05', '2026-09-18 17:58:05'),
(77, 108, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Standard Gutter, Colour: RAL 9001 Cream, Roof Material: Polycarbonate Bronze, Left Side: Half Glass Panel, Right Side: Glass Panel, Front: Half Glass Panel, Sun Protection: Integrated Blind, Lighting: LED Spot Lights', 1, 7050.00, 7050.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":39,\"option_name\":\"Standard Gutter\",\"price_adjustment\":\"0.00\",\"color_code\":null},\"colour\":{\"group_name\":\"Colour\",\"option_id\":45,\"option_name\":\"RAL 9001 Cream\",\"price_adjustment\":\"200.00\",\"color_code\":\"#F4E8C8\"},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":52,\"option_name\":\"Polycarbonate Bronze\",\"price_adjustment\":\"200.00\",\"color_code\":null},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":57,\"option_name\":\"Half Glass Panel\",\"price_adjustment\":\"500.00\",\"color_code\":null},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":61,\"option_name\":\"Glass Panel\",\"price_adjustment\":\"800.00\",\"color_code\":null},\"front\":{\"group_name\":\"Front\",\"option_id\":67,\"option_name\":\"Half Glass Panel\",\"price_adjustment\":\"900.00\",\"color_code\":null},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":71,\"option_name\":\"Integrated Blind\",\"price_adjustment\":\"1200.00\",\"color_code\":null},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":74,\"option_name\":\"LED Spot Lights\",\"price_adjustment\":\"450.00\",\"color_code\":null}},\"base_price\":2800,\"options_adjustment\":4250,\"subtotal\":7050,\"vat\":1480.5,\"total\":8530.5}', 0, '2026-09-18 17:58:11', '2026-09-18 17:58:11'),
(78, 109, NULL, 'Custom Veranda', NULL, 'Veranda 4m × 3m — Gutter: Premium Gutter, Colour: Anodized Silver, Roof Material: Polycarbonate Clear (clear), Left Side: Open, Right Side: Open, Front: Folding Glass, Sun Protection: None, Lighting: None', 1, 8250.00, 8250.00, '{\"width\":4,\"depth\":3,\"area\":12,\"selections\":{\"gutter\":{\"group_name\":\"Gutter\",\"option_id\":40,\"option_name\":\"Premium Gutter\",\"price_adjustment\":350,\"color_code\":null,\"technical_specs\":[],\"sub_option_id\":null,\"sub_option_name\":null,\"sub_option_price_adjustment\":null,\"sub_technical_specs\":[]},\"colour\":{\"group_name\":\"Colour\",\"option_id\":49,\"option_name\":\"Anodized Silver\",\"price_adjustment\":400,\"color_code\":\"#B0B0B0\",\"technical_specs\":[],\"sub_option_id\":null,\"sub_option_name\":null,\"sub_option_price_adjustment\":null,\"sub_technical_specs\":[]},\"roof\":{\"group_name\":\"Roof Material\",\"option_id\":50,\"option_name\":\"Polycarbonate Clear\",\"price_adjustment\":200,\"color_code\":null,\"technical_specs\":[],\"sub_option_id\":77,\"sub_option_name\":\"clear\",\"sub_option_price_adjustment\":\"200.00\",\"sub_technical_specs\":[]},\"left_side\":{\"group_name\":\"Left Side\",\"option_id\":55,\"option_name\":\"Open\",\"price_adjustment\":0,\"color_code\":null,\"technical_specs\":[],\"sub_option_id\":null,\"sub_option_name\":null,\"sub_option_price_adjustment\":null,\"sub_technical_specs\":[]},\"right_side\":{\"group_name\":\"Right Side\",\"option_id\":60,\"option_name\":\"Open\",\"price_adjustment\":0,\"color_code\":null,\"technical_specs\":[],\"sub_option_id\":null,\"sub_option_name\":null,\"sub_option_price_adjustment\":null,\"sub_technical_specs\":[]},\"front\":{\"group_name\":\"Front\",\"option_id\":69,\"option_name\":\"Folding Glass\",\"price_adjustment\":4500,\"color_code\":null,\"technical_specs\":[],\"sub_option_id\":null,\"sub_option_name\":null,\"sub_option_price_adjustment\":null,\"sub_technical_specs\":[]},\"sun_protection\":{\"group_name\":\"Sun Protection\",\"option_id\":70,\"option_name\":\"None\",\"price_adjustment\":0,\"color_code\":null,\"technical_specs\":[],\"sub_option_id\":null,\"sub_option_name\":null,\"sub_option_price_adjustment\":null,\"sub_technical_specs\":[]},\"lighting\":{\"group_name\":\"Lighting\",\"option_id\":73,\"option_name\":\"None\",\"price_adjustment\":0,\"color_code\":null,\"technical_specs\":[],\"sub_option_id\":null,\"sub_option_name\":null,\"sub_option_price_adjustment\":null,\"sub_technical_specs\":[]}},\"base_price\":2800,\"options_adjustment\":5450,\"subtotal\":8250,\"vat\":1732.5,\"total\":9982.5}', 0, '2026-09-20 18:17:59', '2026-09-20 18:17:59');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'super-admin', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(2, 'admin', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(3, 'manager', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(4, 'staff', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(5, 'technician', 'web', '2026-05-23 03:20:43', '2026-05-23 03:20:43'),
(6, 'customer', 'web', '2026-07-22 18:12:59', '2026-07-22 18:12:59'),
(7, 'vendor', 'web', '2026-07-22 18:12:59', '2026-07-22 18:12:59');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(43, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(1, 2),
(2, 2),
(3, 2),
(4, 2),
(5, 2),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(10, 2),
(11, 2),
(12, 2),
(13, 2),
(14, 2),
(15, 2),
(16, 2),
(17, 2),
(18, 2),
(19, 2),
(20, 2),
(21, 2),
(22, 2),
(23, 2),
(24, 2),
(25, 2),
(26, 2),
(27, 2),
(28, 2),
(29, 2),
(30, 2),
(31, 2),
(32, 2),
(33, 2),
(34, 2),
(35, 2),
(36, 2),
(37, 2),
(38, 2),
(39, 2),
(40, 2),
(41, 2),
(42, 2),
(43, 2),
(44, 2),
(45, 2),
(46, 2),
(47, 2),
(1, 3),
(2, 3),
(3, 3),
(4, 3),
(6, 3),
(7, 3),
(8, 3),
(10, 3),
(11, 3),
(12, 3),
(14, 3),
(15, 3),
(16, 3),
(18, 3),
(19, 3),
(20, 3),
(22, 3),
(23, 3),
(24, 3),
(26, 3),
(27, 3),
(28, 3),
(29, 3),
(30, 3),
(31, 3),
(32, 3),
(33, 3),
(36, 3),
(37, 3),
(38, 3),
(39, 3),
(40, 3),
(41, 3),
(42, 3),
(44, 3),
(46, 3),
(47, 3),
(1, 4),
(2, 4),
(6, 4),
(10, 4),
(18, 4),
(22, 4),
(28, 4);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`name`)),
  `slug` varchar(255) NOT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `icon` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `service_images` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `slug`, `description`, `icon`, `sort_order`, `service_images`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '{\"en\":\"Door & Window Fitting\",\"ar\":\"تركيب الأبواب والنوافذ\"}', 'door-window-fitting', '{\"en\":\"Precision installation of aluminium doors, sliding systems, and windows with airtight sealing and smooth operation.\",\"ar\":\"تركيب دقيق للأبواب الألومنيوم والأنظمة المنزلقة والنوافذ مع إحكام غلق الهواء وتشغيل سلس.\"}', 'fa-building', 0, NULL, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(2, '{\"en\":\"Pergola & Veranda Assembly\",\"ar\":\"تجميع البرجولات والشرفات\"}', 'pergola-veranda-assembly', '{\"en\":\"Full assembly of bioclimatic pergolas, winter gardens, and verandas with electrical integration and smart home connectivity.\",\"ar\":\"تجميع كامل للبرجولات المناخية والحدائق الشتوية والشرفات مع التكامل الكهربائي والاتصال بالمنزل الذكي.\"}', 'fa-umbrella', 1, NULL, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(3, '{\"en\":\"Glass Wall Systems\",\"ar\":\"أنظمة الجدران الزجاجية\"}', 'glass-wall-systems', '{\"en\":\"Expert installation of sliding and folding glass wall systems for seamless indoor-outdoor transitions in residential and commercial spaces.\",\"ar\":\"تركيب خبير لأنظمة الجدران الزجاجية المنزلقة والقابلة للطي للانتقال السلس بين الداخل والخارج في المساحات السكنية والتجارية.\"}', 'fa-window-restore', 2, NULL, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(4, '{\"en\":\"Roller Shutter Mounting\",\"ar\":\"تركيب الستائر الدوارة\"}', 'roller-shutter-mounting', '{\"en\":\"Professional mounting of manual and motorised roller shutters with security testing, insulation verification, and remote control setup.\",\"ar\":\"تركيب احترافي للستائر الدوارة اليدوية والآلية مع اختبار الأمان والتحقق من العزل وإعداد التحكم عن بعد.\"}', 'fa-shield', 3, NULL, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(5, '{\"en\":\"Electrical Integration\",\"ar\":\"التكامل الكهربائي\"}', 'electrical-integration', '{\"en\":\"Complete wiring and configuration of motorised systems, smart home integration (HomeKit, Alexa, Google Home), and centralized remote control.\",\"ar\":\"أسلاك كاملة وتكوين للأنظمة الآلية والتكامل مع المنزل الذكي والتحكم المركزي عن بعد.\"}', 'fa-bolt', 4, NULL, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(6, '{\"en\":\"Custom Modifications\",\"ar\":\"التعديلات المخصصة\"}', 'custom-modifications', '{\"en\":\"On-site adjustments, custom fitting solutions, and adaptations for non-standard openings to ensure perfect integration with your architecture.\",\"ar\":\"تعديلات في الموقع وحلول تركيب مخصصة وتكييف للفتحات غير القياسية لضمان التكامل المثالي مع هندسة المباني الخاصة بك.\"}', 'fa-ruler-combined', 5, NULL, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(7, '{\"en\":\"Powder Coating Services\",\"ar\":\"خدمات الطلاء بالبودرة\"}', 'powder-coating-services', '{\"en\":\"In-house powder coating facility offering a wide range of RAL colours, textured finishes, and wood-effect coatings with durability guarantees.\",\"ar\":\"منشأة طلاء بودرة داخلية تقدم مجموعة واسعة من ألوان RAL والتشطيبات المحببة وطلاءات تأثير الخشب مع ضمانات المتانة.\"}', 'fa-paint-roller', 6, NULL, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(8, '{\"en\":\"Maintenance & Repairs\",\"ar\":\"الصيانة والإصلاحات\"}', 'maintenance-repairs', '{\"en\":\"Scheduled maintenance programs and rapid repair services for all aluminium products, including motor diagnostics, seal replacement, and hardware adjustment.\",\"ar\":\"برامج صيانة مجدولة وخدمات إصلاح سريعة لجميع منتجات الألومنيوم بما في ذلك تشخيص المحركات واستبدال الأختام وضبط التجهيزات.\"}', 'fa-toolbox', 7, NULL, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(9, '{\"en\":\"test\"}', 'test', '{\"en\":\"<p>test<\\/p>\"}', 'fas fa-building', 4, NULL, 1, '2026-06-17 10:16:07', '2026-06-17 10:16:07');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0ZO5SlHGeVQUjqPDjZcw6uRk6eE2ybAVzcqRWbwx', NULL, '31.20.152.252', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSXVBcTk3dUpaOGpIdlFWNUdLeFdwREZ3SkxrTkZkV2xwckVoamJ6bSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDc6Imh0dHBzOi8vb3JhbmdlcmVkLWliaXMtMjUzODU3Lmhvc3RpbmdlcnNpdGUuY29tIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1790769920),
('50Pfcxaroq3PmJspEtJl7E0ZIj9WXAnJOvm4Prnh', NULL, '31.20.152.252', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiVGxvUW5hWVFkMUVMMzVCcURFNzM3aWpkQldQbTJLSW9IREZlckZHZSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1790759697),
('eidIS0HvReyv1X6ncrPA3wbpT9ok6SC2ZtwbkeuJ', 11, '156.192.127.66', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWnhHNzVjMjU2eFVYdTdGYjFUVXIyRVJzVUdPYWFKZVN3U1VhTG1kNiI7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTE7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDc6Imh0dHBzOi8vb3JhbmdlcmVkLWliaXMtMjUzODU3Lmhvc3RpbmdlcnNpdGUuY29tIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1790824583),
('gVXnWY4gpcAPZL79k44IPp4asbxzBHn4OZ4LmRxu', 1, '176.88.168.104', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRk5WR2xTdEpTeWNnSHplRm9wb3U3Zlh6SVBpaG5PR1YxZkQzbG1YTSI7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNGI0N2NlNzM2MTczY2M3MzUwZGVjMTBiMjQ2OGMxMWEzMDc2M2QyZWE2OWNkMjIxOGU5ZWE5OWRhM2Y2NWY0MyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTEyOiJodHRwczovL29yYW5nZXJlZC1pYmlzLTI1Mzg1Ny5ob3N0aW5nZXJzaXRlLmNvbS9hZG1pbi90aWNrZXRzP3RhYmxlU29ydENvbHVtbj1jcmVhdGVkX2F0JnRhYmxlU29ydERpcmVjdGlvbj1kZXNjIjtzOjU6InJvdXRlIjtzOjM4OiJmaWxhbWVudC5hZG1pbi5yZXNvdXJjZXMudGlja2V0cy5pbmRleCI7fX0=', 1790778328),
('LZ0wpxqL7JNuXUFpTrHipdERnvtc3kdxTw1WCXgl', NULL, '31.20.152.252', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiSk1uZVRrbTBXRjMxaHJIWU9YQmF1RElaVndISmFySDIwWldIbENTRSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1790722078),
('PlmaXFzs9id0SPbFrf4YVRq03YD8dRSD84iU6Eup', 1, '31.20.152.252', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoidzhhRTZXZGp2SGZocjRVa1VyTnZyOUNmWExXdFh0R1A2Z2o5aUE0eCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjYwOiJodHRwczovL29yYW5nZXJlZC1pYmlzLTI1Mzg1Ny5ob3N0aW5nZXJzaXRlLmNvbS9hZG1pbi9xdW90ZXMiO3M6NToicm91dGUiO3M6Mzc6ImZpbGFtZW50LmFkbWluLnJlc291cmNlcy5xdW90ZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI0YjQ3Y2U3MzYxNzNjYzczNTBkZWMxMGIyNDY4YzExYTMwNzYzZDJlYTY5Y2QyMjE4ZTllYTk5ZGEzZjY1ZjQzIjt9', 1790695379),
('vLXomVSNH2GrJqqnlHom3mas6BTnEhOwFPpzjisj', NULL, '31.20.152.252', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYTJVSVpzVTE1c1piRDd2cWFiUGwxUTJXQmExUkYyWXE3RHB3VXFMcyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDc6Imh0dHBzOi8vb3JhbmdlcmVkLWliaXMtMjUzODU3Lmhvc3RpbmdlcnNpdGUuY29tIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1790784923),
('WgfTKKoc04OhvFovjO4LQu3f2cfiJuqkk5PXuf92', 1, '176.88.168.104', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiZUtTNTZjaFphU2ZYM2taaHZsUTNEVkN5aHgxWTJrNFRGMmZtNDdGWCI7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNGI0N2NlNzM2MTczY2M3MzUwZGVjMTBiMjQ2OGMxMWEzMDc2M2QyZWE2OWNkMjIxOGU5ZWE5OWRhM2Y2NWY0MyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTEyOiJodHRwczovL29yYW5nZXJlZC1pYmlzLTI1Mzg1Ny5ob3N0aW5nZXJzaXRlLmNvbS9hZG1pbi90aWNrZXRzP3RhYmxlU29ydENvbHVtbj1jcmVhdGVkX2F0JnRhYmxlU29ydERpcmVjdGlvbj1kZXNjIjtzOjU6InJvdXRlIjtzOjM4OiJmaWxhbWVudC5hZG1pbi5yZXNvdXJjZXMudGlja2V0cy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NjoibG9jYWxlIjtzOjI6ImFyIjt9', 1790701574);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `group` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `locked` tinyint(1) NOT NULL DEFAULT 0,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`payload`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `group`, `name`, `locked`, `payload`, `created_at`, `updated_at`) VALUES
(1, 'general', 'site_name', 0, '\"AZ Aluminium\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(2, 'general', 'site_description', 0, '\"Precision engineering meeting architectural elegance.\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(3, 'general', 'contact_email', 0, '\"info@azaluminium.com\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(4, 'general', 'contact_phone', 0, '\"+31 (0) 20 123 4567\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(5, 'general', 'address', 0, '\"Precision Square 42\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(6, 'general', 'city', 0, '\"Amsterdam\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(7, 'general', 'country', 0, '\"Netherlands\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(8, 'general', 'postal_code', 0, '\"1011 NL\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(9, 'general', 'working_hours', 0, '\"Mon-Fri: 08:00 - 17:00\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(10, 'general', 'currency', 0, '\"EUR\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(11, 'general', 'locale', 0, '\"en\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(12, 'general', 'quote_validity_days', 0, '\"30\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(13, 'general', 'default_warranty_years', 0, '\"10\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(14, 'general', 'tax_rate', 0, '\"21\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(15, 'general', 'social_facebook', 0, '\"\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(16, 'general', 'social_instagram', 0, '\"\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(17, 'general', 'social_linkedin', 0, '\"\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(18, 'general', 'social_youtube', 0, '\"\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(19, 'general', 'maintenance_mode_message', 0, '\"\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(20, 'general', 'maintenance_mode', 0, '\"0\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(21, 'general', 'site_logo', 0, '\"\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(22, 'general', 'site_logo_white', 0, '\"\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(23, 'general', 'site_favicon', 0, '\"\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(24, 'general', 'admin_logo', 0, '\"\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(25, 'general', 'admin_primary_color', 0, '\"Amber\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(26, 'general', 'og_image', 0, '\"\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(27, 'general', 'seo_meta_title', 0, '\"AZ Aluminium | Precision & Architectural Elegance\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(28, 'general', 'seo_meta_description', 0, '\"Premium Aluminium and Glass solutions. Precision engineering for doors, windows, and facades.\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(29, 'general', 'seo_meta_keywords', 0, '\"Aluminium, Windows, Doors, Glass, Construction, Architecture\"', '2026-06-16 05:31:32', '2026-06-16 05:31:32'),
(30, 'general', 'site_email', 0, '\"info@azaluminium.com\"', '2026-06-27 06:14:40', '2026-06-27 06:14:40'),
(31, 'general', 'site_phone', 0, '\"+31 20 555 0100\"', '2026-06-27 06:14:40', '2026-06-27 06:14:40'),
(32, 'general', 'site_address', 0, '\"123 Industrial Zone, Amman, Jordan 11190\"', '2026-06-27 06:14:40', '2026-06-27 06:14:40'),
(33, 'social', 'facebook', 0, '\"#\"', '2026-06-27 06:14:40', '2026-06-27 06:14:40'),
(34, 'social', 'instagram', 0, '\"#\"', '2026-06-27 06:14:40', '2026-06-27 06:14:40'),
(35, 'social', 'linkedin', 0, '\"#\"', '2026-06-27 06:14:40', '2026-06-27 06:14:40'),
(36, 'social', 'youtube', 0, '\"#\"', '2026-06-27 06:14:40', '2026-06-27 06:14:40');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `contact_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `vat_number` varchar(255) DEFAULT NULL,
  `payment_terms` varchar(255) DEFAULT NULL,
  `currency` varchar(255) NOT NULL DEFAULT 'EUR',
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `company_name`, `contact_name`, `email`, `phone`, `mobile`, `address`, `city`, `country`, `vat_number`, `payment_terms`, `currency`, `notes`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Test Supplier BV', 'Test Vendor', 'vendor@azaluminium.com', '+31 6 55667788', '+31 6 55667788', 'Industrieweg 42', 'Rotterdam', 'Netherlands', 'NL009876543B01', '{\"en\":\"30 days\"}', 'EUR', NULL, 1, '2026-07-22 18:13:03', '2026-07-22 18:13:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `supplier_purchase_orders`
--

CREATE TABLE `supplier_purchase_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `po_number` varchar(255) NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `total` decimal(12,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `expected_date` date DEFAULT NULL,
  `received_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier_purchase_orders`
--

INSERT INTO `supplier_purchase_orders` (`id`, `po_number`, `supplier_id`, `order_id`, `total`, `status`, `notes`, `expected_date`, `received_date`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '1250', 1, 17, 5000.00, 'confirmed', NULL, NULL, NULL, '2026-09-10 13:58:38', '2026-09-10 13:58:38', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `supplier_quotes`
--

CREATE TABLE `supplier_quotes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quote_id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_types`
--

CREATE TABLE `system_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `base_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `price_per_m2` decimal(10,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_types`
--

INSERT INTO `system_types` (`id`, `name`, `description`, `image`, `base_price`, `price_per_m2`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Bioclimatic Pergola', 'Adjustable louvered roof system for outdoor comfort', 'system-types/01KWRQW8GY27MTP94ZRZHMK4F3.webp', 12500.00, 420.00, 1, 0, '2026-07-05 04:21:03', '2026-07-05 05:56:17'),
(2, 'Winter Garden', 'Fully enclosed glass room for year-round enjoyment', 'system-types/01KWRR20SP7ZSXSAVQR87AC376.webp', 18500.00, 550.00, 1, 1, '2026-07-05 04:21:03', '2026-07-05 05:59:26'),
(3, 'Sliding Glass Wall', 'Ultralight aluminum sliding systems for seamless indoor-outdoor flow', 'system-types/01KWRR2MS44W0AVB422XQQJ47K.jpg', 15800.00, 480.00, 1, 2, '2026-07-05 04:21:03', '2026-07-05 05:59:46');

-- --------------------------------------------------------

--
-- Table structure for table `system_type_addons`
--

CREATE TABLE `system_type_addons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `system_type_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_type_addons`
--

INSERT INTO `system_type_addons` (`id`, `system_type_id`, `name`, `description`, `price`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'LED Integration Kit', 'Integrated LED lighting strips', 1800.00, 1, 0, '2026-07-05 04:21:03', '2026-07-05 04:21:03'),
(2, 1, 'Motorised Screens (x4)', 'Electric screens on all sides', 4200.00, 1, 1, '2026-07-05 04:21:03', '2026-07-05 04:21:03'),
(3, 1, 'Infrared Heating', 'Ceiling-mounted infrared heating panels', 2950.00, 1, 2, '2026-07-05 04:21:03', '2026-07-05 04:21:03'),
(4, 1, 'Rain Sensor + Auto-Close', 'Automatic closure on rain detection', 680.00, 1, 3, '2026-07-05 04:21:03', '2026-07-05 04:21:03');

-- --------------------------------------------------------

--
-- Table structure for table `system_type_finishes`
--

CREATE TABLE `system_type_finishes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `system_type_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `color_code` varchar(255) DEFAULT NULL,
  `price_adjustment` decimal(10,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_type_finishes`
--

INSERT INTO `system_type_finishes` (`id`, `system_type_id`, `name`, `color_code`, `price_adjustment`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'White', '#ffffff', 0.00, 1, 0, '2026-07-05 04:21:03', '2026-07-05 04:21:03'),
(2, 1, 'Black', '#1a1a1a', 450.00, 1, 1, '2026-07-05 04:21:03', '2026-07-05 04:21:03'),
(3, 1, 'Grey', '#6b7280', 350.00, 1, 2, '2026-07-05 04:21:03', '2026-07-05 04:21:03'),
(4, 1, 'Wood Effect', '#8b6914', 950.00, 1, 3, '2026-07-05 04:21:03', '2026-07-05 04:21:03');

-- --------------------------------------------------------

--
-- Table structure for table `team_members`
--

CREATE TABLE `team_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `position` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`position`)),
  `bio` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`bio`)),
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `profile_photos` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `team_members`
--

INSERT INTO `team_members` (`id`, `name`, `position`, `bio`, `email`, `phone`, `sort_order`, `profile_photos`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Ahmed Hassan', '{\"en\":\"CEO & Founder\",\"ar\":\"الرئيس التنفيذي والمؤسس\"}', '{\"en\":\"Over 25 years of experience in the aluminium and construction industry. Founded AZ Aluminium with a vision to bring European precision to every project.\",\"ar\":\"أكثر من 25 عاماً من الخبرة في صناعة الألومنيوم والبناء. أسس AZ Aluminium برؤية لجلب الدقة الأوروبية لكل مشروع.\"}', 'ahmed.hassan@azaluminium.com', '+31 6 60013773', 0, NULL, 1, '2026-05-23 03:20:48', '2026-05-23 03:20:48'),
(2, 'Lina de Vries', '{\"en\":\"{\\\"en\\\":\\\"Head of Design\\\",\\\"ar\\\":\\\"رئيسة قسم التصميم\\\"}\",\"ar\":\"رئيسة قسم التصميم\"}', '{\"en\":\"{\\\"en\\\":\\\"Award-winning architect with 15 years of experience specialising in aluminium facade systems and sustainable building envelopes.\\\",\\\"ar\\\":\\\"مهندسة معمارية حاصلة على جوائز مع 15 عاماً من الخبرة متخصصة في أنظمة واجهات الألومنيوم وأغلفة المباني المستدامة.\\\"}\",\"ar\":\"مهندسة معمارية حاصلة على جوائز مع 15 عاماً من الخبرة متخصصة في أنظمة واجهات الألومنيوم وأغلفة المباني المستدامة.\"}', 'lina.de.vries@azaluminium.com', '+31 6 27757856', 1, NULL, 0, '2026-05-23 03:20:49', '2026-06-17 16:47:05'),
(3, 'Marco Rossi', '{\"en\":\"Operations Director\",\"ar\":\"مدير العمليات\"}', '{\"en\":\"Expert in supply chain management and project logistics. Ensures every installation is delivered on time and within budget.\",\"ar\":\"خبير في إدارة سلسلة التوريد ولوجستيات المشاريع. يضمن تسليم كل تركيب في الوقت المحدد وضمن الميزانية.\"}', 'marco.rossi@azaluminium.com', '+31 6 36663337', 2, NULL, 1, '2026-05-23 03:20:49', '2026-05-23 03:20:49'),
(4, 'Sara Bakker', '{\"en\":\"Customer Relations Manager\",\"ar\":\"مديرة علاقات العملاء\"}', '{\"en\":\"Dedicated to providing exceptional customer experiences from first contact to post-installation support.\",\"ar\":\"مكرسة لتقديم تجارب استثنائية للعملاء من أول اتصال إلى دعم ما بعد التركيب.\"}', 'sara.bakker@azaluminium.com', '+31 6 24270493', 3, NULL, 1, '2026-05-23 03:20:49', '2026-05-23 03:20:49'),
(5, 'Thomas de Groot', '{\"en\":\"Senior Installation Engineer\",\"ar\":\"مهندس تركيب أول\"}', '{\"en\":\"Certified master installer with expertise in complex glass wall systems and large-scale commercial projects.\",\"ar\":\"مركب رئيسي معتمد بخبرة في أنظمة الجدران الزجاجية المعقدة والمشاريع التجارية واسعة النطاق.\"}', 'thomas.de.groot@azaluminium.com', '+31 6 73439909', 4, NULL, 1, '2026-05-23 03:20:49', '2026-05-23 03:20:49'),
(6, 'Fatima El-Amrani', '{\"en\":\"Quality Control Manager\",\"ar\":\"مديرة مراقبة الجودة\"}', '{\"en\":\"Ensures every product meets our strict quality standards through rigorous testing and inspection protocols.\",\"ar\":\"تضمن أن كل منتج يلبي معايير الجودة الصارمة من خلال بروتوكولات اختبار وتفتيش دقيقة.\"}', 'fatima.el.amrani@azaluminium.com', '+31 6 85011627', 5, NULL, 1, '2026-05-23 03:20:49', '2026-05-23 03:20:49');

-- --------------------------------------------------------

--
-- Table structure for table `telescope_entries`
--

CREATE TABLE `telescope_entries` (
  `sequence` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `batch_id` char(36) NOT NULL,
  `family_hash` varchar(255) DEFAULT NULL,
  `should_display_on_index` tinyint(1) NOT NULL DEFAULT 1,
  `type` varchar(20) NOT NULL,
  `content` longtext NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `telescope_entries_tags`
--

CREATE TABLE `telescope_entries_tags` (
  `entry_uuid` char(36) NOT NULL,
  `tag` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `telescope_monitoring`
--

CREATE TABLE `telescope_monitoring` (
  `tag` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `company` varchar(255) DEFAULT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`content`)),
  `rating` int(11) NOT NULL DEFAULT 5,
  `company_logos` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `customer_name`, `company`, `content`, `rating`, `company_logos`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'John & Maria S.', 'Amsterdam Residence', '{\"en\":\"AZ Aluminium transformed our home with their beautiful glass wall system. The quality and service exceeded our expectations. Our living room now opens completely to the garden — it is magical.\",\"ar\":\"قامت AZ Aluminium بتحويل منزلنا بنظام الجدار الزجاجي الجميل. الجودة والخدمة تجاوزتا توقعاتنا. غرفة المعيشة لدينا تفتح الآن بالكامل على الحديقة - إنه ساحر.\"}', 5, NULL, 1, '2026-05-23 03:20:49', '2026-05-23 03:20:49'),
(2, 'Peter van den Berg', 'Berg Architects', '{\"en\":\"We have specified AZ Aluminium products on multiple commercial projects. Their precision engineering, reliable delivery, and technical support are unmatched in the industry.\",\"ar\":\"لقد حددنا منتجات AZ Aluminium في مشاريع تجارية متعددة. هندستهم الدقيقة والتسليم الموثوق به والدعم الفني لا مثيل لها في الصناعة.\"}', 5, NULL, 1, '2026-05-23 03:20:49', '2026-05-23 03:20:49'),
(3, 'Sophie de Wit', 'Haagse Luxury Development', '{\"en\":\"The bioclimatic pergola we installed has been a game-changer for our outdoor space. The motorised louvres respond automatically to rain and sun. Highly recommended!\",\"ar\":\"البرجولة المناخية الحيوية التي قمنا بتركيبها كانت بمثابة نقلة نوعية لمساحتنا الخارجية. تستجيب الشرائح الآلية تلقائياً للمطر والشمس. أوصي بها بشدة!\"}', 5, NULL, 1, '2026-05-23 03:20:49', '2026-05-23 03:20:49'),
(4, 'Jan & Elise Jansen', 'Utrecht Residence', '{\"en\":\"From the initial consultation to the final installation, the team was professional and courteous. Our new aluminium windows have significantly improved our home\'s insulation and noise reduction.\",\"ar\":\"من الاستشارة الأولية إلى التركيب النهائي، كان الفريق محترفاً ومهذباً. نوافذ الألومنيوم الجديدة لدينا حسنت بشكل كبير عزل المنزل وتقليل الضوضاء.\"}', 4, NULL, 1, '2026-05-23 03:20:49', '2026-05-23 03:20:49'),
(5, 'Emma Philips', 'Eindhoven Tech Campus', '{\"en\":\"The glass wall installation for our office lobby created an impressive entrance. AZ Aluminium managed the entire project flawlessly. We are extremely satisfied.\",\"ar\":\"تركيب الجدار الزجاجي لبهو مكتبنا خلق مدخلاً مثيراً للإعجاب. أدارت AZ Aluminium المشروع بأكمله بشكل لا تشوبه شائبة. نحن راضون للغاية.\"}', 5, NULL, 1, '2026-05-23 03:20:49', '2026-05-23 03:20:49'),
(6, 'Super Admin', 'test', '{\"en\":\"test\"}', 5, NULL, 1, '2026-06-17 10:15:45', '2026-06-17 10:15:45');

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ticket_number` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `priority` varchar(255) NOT NULL DEFAULT 'medium',
  `status` varchar(255) NOT NULL DEFAULT 'open',
  `resolved_at` timestamp NULL DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `ticket_number`, `subject`, `description`, `customer_id`, `order_id`, `assigned_to`, `priority`, `status`, `resolved_at`, `closed_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '5', 'test', 'test test', 1, 1, 1, 'low', 'open', NULL, NULL, '2026-06-17 10:09:14', '2026-06-17 10:09:14', NULL),
(2, '56', 'test6', 'test test', 1, 1, 1, 'low', 'open', NULL, NULL, '2026-06-17 10:17:50', '2026-06-17 10:17:50', NULL),
(3, '565', 'test65', 'test test', 1, 1, 1, 'low', 'open', NULL, NULL, '2026-06-17 10:39:55', '2026-06-17 10:39:55', NULL),
(4, 'TKT-00004', '{\"ar\":\"مشكلة في التركيب\"}', '{\"ar\":\"مرحبا\"}', 23, NULL, NULL, 'medium', 'open', NULL, NULL, '2026-09-07 18:49:19', '2026-09-07 18:49:19', NULL),
(5, 'TKT-00005', '{\"en\":\"vragen\",\"ar\":\"استفسار عن طلب \\/ تسليم\",\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', '{\"en\":\"over montage\",\"ar\":\"مشكلة في التركيب خطيرة\",\"nl\":null,\"de\":null,\"fr\":null,\"es\":null}', 23, NULL, 2, 'urgent', 'resolved', NULL, NULL, '2026-09-10 15:44:36', '2026-09-10 15:51:11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ticket_messages`
--

CREATE TABLE `ticket_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ticket_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_internal` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ticket_messages`
--

INSERT INTO `ticket_messages` (`id`, `ticket_id`, `message`, `user_id`, `is_internal`, `created_at`, `updated_at`) VALUES
(3, 5, 'مشكلة في التركيب خطيرة', NULL, 0, '2026-09-10 15:44:36', '2026-09-10 15:44:36'),
(4, 5, 'سيتم تحليل المشكلة والرد بأسرع وقت ممكن', 2, 0, '2026-09-10 15:47:58', '2026-09-10 15:47:58');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payable_type` varchar(255) NOT NULL,
  `payable_id` bigint(20) UNSIGNED NOT NULL,
  `wallet_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('deposit','withdraw') NOT NULL,
  `amount` decimal(64,0) NOT NULL,
  `confirmed` tinyint(1) NOT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `uuid` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transfers`
--

CREATE TABLE `transfers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `from_id` bigint(20) UNSIGNED NOT NULL,
  `to_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('exchange','transfer','paid','refund','gift') NOT NULL DEFAULT 'transfer',
  `status_last` enum('exchange','transfer','paid','refund','gift') DEFAULT NULL,
  `deposit_id` bigint(20) UNSIGNED NOT NULL,
  `withdraw_id` bigint(20) UNSIGNED NOT NULL,
  `discount` decimal(64,0) NOT NULL DEFAULT 0,
  `fee` decimal(64,0) NOT NULL DEFAULT 0,
  `extra` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extra`)),
  `uuid` char(36) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `provider_id` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `employee_id` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `vehicle_plate` varchar(255) DEFAULT NULL,
  `notification_preferences` longtext DEFAULT NULL,
  `api_token` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `provider`, `provider_id`, `avatar`, `email_verified_at`, `password`, `phone`, `employee_id`, `department`, `vehicle_plate`, `notification_preferences`, `api_token`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Ahmed Hassan', 'admin@azaluminium.com', NULL, NULL, NULL, NULL, '$2y$12$7gLnTd7g/0Y7DsW5IdX.keWOnlgnDHSbHYpdbTif/svd7BBDVYYum', '+31 6 12345678', NULL, NULL, NULL, NULL, NULL, 1, 'QpqJ4F2qJeS5wMD3ttWFvLjxTXmc9G2Aor2GeEQN8SHlOoyH3Laa98JiIM20', '2026-05-23 03:20:44', '2026-05-23 03:20:44'),
(2, 'Lina de Vries', 'lina@azaluminium.com', NULL, NULL, NULL, NULL, '$2y$12$k5zp2KwBLZ4ul2ZHPlhZUejggxAvArzhGIHJjVTE.osT5CV/JomVy', '+31 6 91665303', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2026-05-23 03:20:45', '2026-05-23 03:20:45'),
(3, 'Marco Rossi', 'marco@azaluminium.com', NULL, NULL, NULL, NULL, '$2y$12$tm2JCtlrNYUBb591jEk4Euz3G4QydPvUh9b/zf.wyO7RXsq2FvOnW', '+31 6 49042329', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2026-05-23 03:20:45', '2026-05-23 03:20:45'),
(4, 'Sara Bakker', 'sara@azaluminium.com', NULL, NULL, NULL, NULL, '$2y$12$jiEcG7pADyEov54QnNzqje8A45Zs4.Kwclya/2jV4wRX4.dVLyH4C', '+31 6 63693194', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2026-05-23 03:20:46', '2026-05-23 03:20:46'),
(5, '{\"en\":\"Technician\"}', 'marco.vandijk@azaluminium.com', NULL, NULL, NULL, NULL, '$2y$12$y3PZ.efKM7L39yQgbYCEP.th.N.nif0MTwfdYVmwi9cxVAq6WnRQ6', '+31 6 11998877', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2026-05-23 03:20:46', '2026-07-22 18:22:54'),
(6, '{\"en\":\"Test Customer\"}', 'customer@azaluminium.com', NULL, NULL, NULL, NULL, '$2y$12$.dk2J5cg.c0CV8hobhE7Ouoy/hc0CHFHEfpwDACNPI4uNcMx45TKG', '+31 6 11223344', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2026-07-22 18:13:01', '2026-07-22 18:13:01'),
(7, '{\"en\":\"Test Vendor\"}', 'vendor@azaluminium.com', NULL, NULL, NULL, NULL, '$2y$12$mKItWEk.Wvb0NFLdMCL2cuZrCKXEpLfn3LdpGx3ZLeWE4JmhxMlXa', '+31 6 55667788', NULL, NULL, NULL, NULL, NULL, 1, NULL, '2026-07-22 18:13:03', '2026-07-22 18:13:03'),
(8, '{\"nl\":\"Anas Abojamil\"}', 'anasabojamilnl@gmail.com', NULL, NULL, NULL, NULL, '$2y$12$ElZTlH/XDx./KvYkTyV/te25TKH4Rma.lYRr5Bsxyd9vC0TOPmd1S', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '2026-09-06 19:29:45', '2026-09-06 20:59:12'),
(9, '{\"nl\":\"Anas\"}', 'anasabojamil@gmail.com', NULL, NULL, NULL, NULL, '$2y$12$jBCWFyJ2QP1v6pFHg1O3A.wWA1vg5y5opYjDZQaudkPXsXzX0R1MG', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '2026-09-06 19:41:14', '2026-09-20 16:06:11'),
(10, '{\"nl\":\"ahmed eltaroun\"}', 'eltaroon1082@gmail.com', NULL, NULL, NULL, NULL, '$2y$12$LQUKTfqg4OqGMm.fLRMxcuUWuIuzxNad3wcTwpvyRnOirmUI9OizG', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '2026-09-16 13:11:00', '2026-09-16 13:11:00'),
(11, '{\"nl\":\"احمد محمد جمعه الطارون \"}', 'eltaroon1082000@gmail.com', 'google', '116851757727578220835', 'https://lh3.googleusercontent.com/a/ACg8ocL6uVQU-oAgSoBGzFnqgutr8MsaYI8hg8vImzmugtK4qsgEWkEn=s96-c', NULL, '$2y$12$Ufg6aQnlVxvbCUuzFgTrsuttrA4R6aEuZfDMR0NkPPGUc8swmuJP.', NULL, NULL, NULL, NULL, NULL, NULL, 1, 'HGBBL1eJ1yU1RNTUJUAyPZgoReEaq6dQQ3XvAUUxUAgsU9qaqrwTFQSbAnYx', '2026-09-16 16:32:39', '2026-09-19 14:26:43');

-- --------------------------------------------------------

--
-- Table structure for table `wallets`
--

CREATE TABLE `wallets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `holder_type` varchar(255) NOT NULL,
  `holder_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `uuid` char(36) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `balance` decimal(64,0) NOT NULL DEFAULT 0,
  `decimal_places` smallint(5) UNSIGNED NOT NULL DEFAULT 2,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `warranty_claims`
--

CREATE TABLE `warranty_claims` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `claim_number` varchar(255) NOT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `defect_description` text NOT NULL,
  `defect_date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'submitted',
  `resolution_notes` text DEFAULT NULL,
  `resolved_date` date DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warranty_claims`
--

INSERT INTO `warranty_claims` (`id`, `customer_id`, `order_id`, `product_id`, `claim_number`, `product_name`, `defect_description`, `defect_date`, `status`, `resolution_notes`, `resolved_date`, `reviewed_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 3, NULL, NULL, 'WC-2026-001', 'Sliding Door System', 'Odit aperiam et optio accusantium fugit sint quaerat enim temporibus.', '2026-05-03', 'submitted', NULL, NULL, NULL, '2026-05-23 03:20:51', '2026-05-23 03:20:51', NULL),
(2, 3, NULL, NULL, 'WC-2026-002', 'Casement Window', 'Sunt suscipit perspiciatis aspernatur voluptas et nihil quas pariatur inventore sit qui pariatur autem qui quo consectetur dolorum.', '2026-03-22', 'reviewing', NULL, NULL, 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51', NULL),
(3, 5, NULL, NULL, 'WC-2026-003', 'Roller Shutter Motor', 'Voluptatem et id cupiditate ut aperiam nesciunt officia.', '2026-03-19', 'approved', 'Issue resolved. Component replaced under warranty.', NULL, 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51', NULL),
(4, 1, NULL, NULL, 'WC-2026-004', 'Pergola Louvre Mechanism', 'Commodi rem quae temporibus ea nihil ea et est illum itaque quis.', '2026-03-09', 'resolved', 'Issue resolved. Component replaced under warranty.', '2026-05-19', 1, '2026-05-23 03:20:51', '2026-05-23 03:20:51', NULL),
(5, 1, 1, NULL, '5', 'Digital X-Ray System', 'des', '2026-06-17', 'approved', NULL, '2026-06-17', 5, '2026-06-17 10:40:39', '2026-06-17 10:40:39', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject` (`subject_type`,`subject_id`),
  ADD KEY `causer` (`causer_type`,`causer_id`),
  ADD KEY `activity_log_log_name_index` (`log_name`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointments_customer_id_foreign` (`customer_id`),
  ADD KEY `appointments_order_id_foreign` (`order_id`),
  ADD KEY `appointments_assigned_to_foreign` (`assigned_to`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `configurator_groups`
--
ALTER TABLE `configurator_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `configurator_groups_slug_unique` (`slug`);

--
-- Indexes for table `configurator_options`
--
ALTER TABLE `configurator_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `configurator_options_group_id_foreign` (`group_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `configurator_pricing`
--
ALTER TABLE `configurator_pricing`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `configurator_settings`
--
ALTER TABLE `configurator_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `configurator_settings_key_unique` (`key`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_messages_replied_by_foreign` (`replied_by`);

--
-- Indexes for table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conversations_customer_id_foreign` (`customer_id`),
  ADD KEY `conversations_assigned_to_foreign` (`assigned_to`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `coupons_code_unique` (`code`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_email_unique` (`email`),
  ADD KEY `customers_assigned_to_foreign` (`assigned_to`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `form_definitions`
--
ALTER TABLE `form_definitions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `form_definitions_slug_unique` (`slug`);

--
-- Indexes for table `form_fields`
--
ALTER TABLE `form_fields`
  ADD PRIMARY KEY (`id`),
  ADD KEY `form_fields_parent_id_foreign` (`parent_id`),
  ADD KEY `form_fields_form_definition_id_sort_order_index` (`form_definition_id`,`sort_order`);

--
-- Indexes for table `gallery_items`
--
ALTER TABLE `gallery_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gallery_items_project_id_foreign` (`project_id`),
  ADD KEY `gallery_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `hero_sliders`
--
ALTER TABLE `hero_sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  ADD KEY `invoices_order_id_foreign` (`order_id`),
  ADD KEY `invoices_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_items_invoice_id_foreign` (`invoice_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `maintenance_reports`
--
ALTER TABLE `maintenance_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `maintenance_reports_ticket_id_foreign` (`ticket_id`),
  ADD KEY `maintenance_reports_customer_id_foreign` (`customer_id`),
  ADD KEY `maintenance_reports_order_id_foreign` (`order_id`),
  ADD KEY `maintenance_reports_created_by_foreign` (`created_by`);

--
-- Indexes for table `measurements`
--
ALTER TABLE `measurements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `measurements_customer_id_foreign` (`customer_id`),
  ADD KEY `measurements_appointment_id_foreign` (`appointment_id`),
  ADD KEY `measurements_quote_id_foreign` (`quote_id`),
  ADD KEY `measurements_measured_by_foreign` (`measured_by`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `media_uuid_unique` (`uuid`),
  ADD KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  ADD KEY `media_order_column_index` (`order_column`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_conversation_id_foreign` (`conversation_id`),
  ADD KEY `messages_created_by_foreign` (`created_by`),
  ADD KEY `messages_channel_direction_index` (`channel`,`direction`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `newsletter_subscribers_email_unique` (`email`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_quote_id_foreign` (`quote_id`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`),
  ADD KEY `orders_assigned_to_foreign` (`assigned_to`),
  ADD KEY `orders_coupon_id_foreign` (`coupon_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`),
  ADD KEY `order_items_quote_item_id_foreign` (`quote_item_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_invoice_id_foreign` (`invoice_id`),
  ADD KEY `payments_created_by_foreign` (`created_by`);

--
-- Indexes for table `pdf_submissions`
--
ALTER TABLE `pdf_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pdf_submissions_user_id_foreign` (`user_id`),
  ADD KEY `pdf_submissions_project_id_foreign` (`project_id`),
  ADD KEY `pdf_submissions_order_id_foreign` (`order_id`),
  ADD KEY `pdf_submissions_pdf_type_index` (`pdf_type`),
  ADD KEY `pdf_submissions_customer_id_foreign` (`customer_id`),
  ADD KEY `pdf_submissions_status_index` (`status`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_categories_slug_unique` (`slug`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_reviews_product_id_foreign` (`product_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `projects_order_id_foreign` (`order_id`),
  ADD KEY `projects_customer_id_foreign` (`customer_id`),
  ADD KEY `projects_assigned_to_foreign` (`assigned_to`),
  ADD KEY `projects_quote_id_foreign` (`quote_id`);

--
-- Indexes for table `project_activities`
--
ALTER TABLE `project_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_activities_user_id_foreign` (`user_id`),
  ADD KEY `project_activities_project_id_index` (`project_id`);

--
-- Indexes for table `project_milestones`
--
ALTER TABLE `project_milestones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_milestones_project_id_foreign` (`project_id`);

--
-- Indexes for table `project_stages`
--
ALTER TABLE `project_stages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_stages_project_id_key_unique` (`project_id`,`key`),
  ADD KEY `project_stages_assigned_to_foreign` (`assigned_to`);

--
-- Indexes for table `quotes`
--
ALTER TABLE `quotes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `quotes_quote_number_unique` (`quote_number`),
  ADD KEY `quotes_customer_id_foreign` (`customer_id`),
  ADD KEY `quotes_created_by_foreign` (`created_by`),
  ADD KEY `quotes_coupon_id_foreign` (`coupon_id`);

--
-- Indexes for table `quote_items`
--
ALTER TABLE `quote_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quote_items_quote_id_foreign` (`quote_id`),
  ADD KEY `quote_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `services_slug_unique` (`slug`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_group_name_unique` (`group`,`name`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_purchase_orders`
--
ALTER TABLE `supplier_purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `supplier_purchase_orders_po_number_unique` (`po_number`),
  ADD KEY `supplier_purchase_orders_supplier_id_foreign` (`supplier_id`),
  ADD KEY `supplier_purchase_orders_order_id_foreign` (`order_id`);

--
-- Indexes for table `supplier_quotes`
--
ALTER TABLE `supplier_quotes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_quotes_quote_id_foreign` (`quote_id`),
  ADD KEY `supplier_quotes_supplier_id_foreign` (`supplier_id`);

--
-- Indexes for table `system_types`
--
ALTER TABLE `system_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_type_addons`
--
ALTER TABLE `system_type_addons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `system_type_addons_system_type_id_foreign` (`system_type_id`);

--
-- Indexes for table `system_type_finishes`
--
ALTER TABLE `system_type_finishes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `system_type_finishes_system_type_id_foreign` (`system_type_id`);

--
-- Indexes for table `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `telescope_entries`
--
ALTER TABLE `telescope_entries`
  ADD PRIMARY KEY (`sequence`),
  ADD UNIQUE KEY `telescope_entries_uuid_unique` (`uuid`),
  ADD KEY `telescope_entries_batch_id_index` (`batch_id`),
  ADD KEY `telescope_entries_family_hash_index` (`family_hash`),
  ADD KEY `telescope_entries_created_at_index` (`created_at`),
  ADD KEY `telescope_entries_type_should_display_on_index_index` (`type`,`should_display_on_index`);

--
-- Indexes for table `telescope_entries_tags`
--
ALTER TABLE `telescope_entries_tags`
  ADD PRIMARY KEY (`entry_uuid`,`tag`),
  ADD KEY `telescope_entries_tags_tag_index` (`tag`);

--
-- Indexes for table `telescope_monitoring`
--
ALTER TABLE `telescope_monitoring`
  ADD PRIMARY KEY (`tag`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tickets_ticket_number_unique` (`ticket_number`),
  ADD KEY `tickets_customer_id_foreign` (`customer_id`),
  ADD KEY `tickets_order_id_foreign` (`order_id`),
  ADD KEY `tickets_assigned_to_foreign` (`assigned_to`);

--
-- Indexes for table `ticket_messages`
--
ALTER TABLE `ticket_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ticket_messages_ticket_id_foreign` (`ticket_id`),
  ADD KEY `ticket_messages_user_id_foreign` (`user_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transactions_uuid_unique` (`uuid`),
  ADD KEY `transactions_payable_type_payable_id_index` (`payable_type`,`payable_id`),
  ADD KEY `payable_type_payable_id_ind` (`payable_type`,`payable_id`),
  ADD KEY `payable_type_ind` (`payable_type`,`payable_id`,`type`),
  ADD KEY `payable_confirmed_ind` (`payable_type`,`payable_id`,`confirmed`),
  ADD KEY `payable_type_confirmed_ind` (`payable_type`,`payable_id`,`type`,`confirmed`),
  ADD KEY `transactions_type_index` (`type`),
  ADD KEY `transactions_wallet_id_foreign` (`wallet_id`);

--
-- Indexes for table `transfers`
--
ALTER TABLE `transfers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transfers_uuid_unique` (`uuid`),
  ADD KEY `transfers_deposit_id_foreign` (`deposit_id`),
  ADD KEY `transfers_withdraw_id_foreign` (`withdraw_id`),
  ADD KEY `transfers_from_id_index` (`from_id`),
  ADD KEY `transfers_to_id_index` (`to_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `wallets`
--
ALTER TABLE `wallets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wallets_holder_type_holder_id_slug_unique` (`holder_type`,`holder_id`,`slug`),
  ADD UNIQUE KEY `wallets_uuid_unique` (`uuid`),
  ADD KEY `wallets_holder_type_holder_id_index` (`holder_type`,`holder_id`),
  ADD KEY `wallets_slug_index` (`slug`);

--
-- Indexes for table `warranty_claims`
--
ALTER TABLE `warranty_claims`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `warranty_claims_claim_number_unique` (`claim_number`),
  ADD KEY `warranty_claims_customer_id_foreign` (`customer_id`),
  ADD KEY `warranty_claims_order_id_foreign` (`order_id`),
  ADD KEY `warranty_claims_product_id_foreign` (`product_id`),
  ADD KEY `warranty_claims_reviewed_by_foreign` (`reviewed_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `configurator_groups`
--
ALTER TABLE `configurator_groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `configurator_options`
--
ALTER TABLE `configurator_options`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `configurator_pricing`
--
ALTER TABLE `configurator_pricing`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `configurator_settings`
--
ALTER TABLE `configurator_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `form_definitions`
--
ALTER TABLE `form_definitions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `form_fields`
--
ALTER TABLE `form_fields`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT for table `gallery_items`
--
ALTER TABLE `gallery_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `hero_sliders`
--
ALTER TABLE `hero_sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `maintenance_reports`
--
ALTER TABLE `maintenance_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `measurements`
--
ALTER TABLE `measurements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=205;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pdf_submissions`
--
ALTER TABLE `pdf_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `project_activities`
--
ALTER TABLE `project_activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `project_milestones`
--
ALTER TABLE `project_milestones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `project_stages`
--
ALTER TABLE `project_stages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=173;

--
-- AUTO_INCREMENT for table `quotes`
--
ALTER TABLE `quotes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT for table `quote_items`
--
ALTER TABLE `quote_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `supplier_purchase_orders`
--
ALTER TABLE `supplier_purchase_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `supplier_quotes`
--
ALTER TABLE `supplier_quotes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_types`
--
ALTER TABLE `system_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `system_type_addons`
--
ALTER TABLE `system_type_addons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `system_type_finishes`
--
ALTER TABLE `system_type_finishes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `team_members`
--
ALTER TABLE `team_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `telescope_entries`
--
ALTER TABLE `telescope_entries`
  MODIFY `sequence` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1219340;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ticket_messages`
--
ALTER TABLE `ticket_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transfers`
--
ALTER TABLE `transfers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `wallets`
--
ALTER TABLE `wallets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `warranty_claims`
--
ALTER TABLE `warranty_claims`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `appointments_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `configurator_options`
--
ALTER TABLE `configurator_options`
  ADD CONSTRAINT `configurator_options_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `configurator_groups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `configurator_options_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `configurator_options` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `contact_messages_replied_by_foreign` FOREIGN KEY (`replied_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `conversations_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `conversations_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `form_fields`
--
ALTER TABLE `form_fields`
  ADD CONSTRAINT `form_fields_form_definition_id_foreign` FOREIGN KEY (`form_definition_id`) REFERENCES `form_definitions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `form_fields_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `form_fields` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `gallery_items`
--
ALTER TABLE `gallery_items`
  ADD CONSTRAINT `gallery_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `gallery_items_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoices_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD CONSTRAINT `invoice_items_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `maintenance_reports`
--
ALTER TABLE `maintenance_reports`
  ADD CONSTRAINT `maintenance_reports_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `maintenance_reports_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `maintenance_reports_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `maintenance_reports_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `measurements`
--
ALTER TABLE `measurements`
  ADD CONSTRAINT `measurements_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `measurements_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `measurements_measured_by_foreign` FOREIGN KEY (`measured_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `measurements_quote_id_foreign` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_quote_id_foreign` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_items_quote_item_id_foreign` FOREIGN KEY (`quote_item_id`) REFERENCES `quote_items` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pdf_submissions`
--
ALTER TABLE `pdf_submissions`
  ADD CONSTRAINT `pdf_submissions_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pdf_submissions_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pdf_submissions_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pdf_submissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `product_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `product_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `projects_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `projects_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `projects_quote_id_foreign` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `project_activities`
--
ALTER TABLE `project_activities`
  ADD CONSTRAINT `project_activities_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `project_milestones`
--
ALTER TABLE `project_milestones`
  ADD CONSTRAINT `project_milestones_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_stages`
--
ALTER TABLE `project_stages`
  ADD CONSTRAINT `project_stages_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `project_stages_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quotes`
--
ALTER TABLE `quotes`
  ADD CONSTRAINT `quotes_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `quotes_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `quotes_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quote_items`
--
ALTER TABLE `quote_items`
  ADD CONSTRAINT `quote_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `quote_items_quote_id_foreign` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `supplier_purchase_orders`
--
ALTER TABLE `supplier_purchase_orders`
  ADD CONSTRAINT `supplier_purchase_orders_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `supplier_purchase_orders_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `supplier_quotes`
--
ALTER TABLE `supplier_quotes`
  ADD CONSTRAINT `supplier_quotes_quote_id_foreign` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `supplier_quotes_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `system_type_addons`
--
ALTER TABLE `system_type_addons`
  ADD CONSTRAINT `system_type_addons_system_type_id_foreign` FOREIGN KEY (`system_type_id`) REFERENCES `system_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `system_type_finishes`
--
ALTER TABLE `system_type_finishes`
  ADD CONSTRAINT `system_type_finishes_system_type_id_foreign` FOREIGN KEY (`system_type_id`) REFERENCES `system_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `telescope_entries_tags`
--
ALTER TABLE `telescope_entries_tags`
  ADD CONSTRAINT `telescope_entries_tags_entry_uuid_foreign` FOREIGN KEY (`entry_uuid`) REFERENCES `telescope_entries` (`uuid`) ON DELETE CASCADE;

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tickets_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tickets_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `ticket_messages`
--
ALTER TABLE `ticket_messages`
  ADD CONSTRAINT `ticket_messages_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ticket_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_wallet_id_foreign` FOREIGN KEY (`wallet_id`) REFERENCES `wallets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transfers`
--
ALTER TABLE `transfers`
  ADD CONSTRAINT `transfers_deposit_id_foreign` FOREIGN KEY (`deposit_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transfers_withdraw_id_foreign` FOREIGN KEY (`withdraw_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `warranty_claims`
--
ALTER TABLE `warranty_claims`
  ADD CONSTRAINT `warranty_claims_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `warranty_claims_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `warranty_claims_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `warranty_claims_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
