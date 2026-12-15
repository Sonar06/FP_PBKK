-- ============================================================================
-- Database Schema & Seeder: Kedai Teras Nya'i (fp_pbkk)
-- Generated from CodeIgniter 4 Migrations (000001 - 000007) & DatabaseSeeder
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- 1. Table: users (Migration 000001 + 000006)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'karyawan', 'customer') NOT NULL DEFAULT 'customer',
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 2. Table: categories (Migration 000002)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 3. Table: products (Migration 000003 + 000005)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT(11) UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(170) NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `stock` INT(11) UNSIGNED NOT NULL DEFAULT 0,
  `thumbnail` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Nama file foto utama di public/uploads/products/',
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = Tampil di Menu Terlaris beranda',
  `is_available` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = Tersedia, 0 = Habis',
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 4. Table: product_images (Migration 000004)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `product_images`;
CREATE TABLE `product_images` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT(11) UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_foreign` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 5. Table: orders (Migration 000007)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) UNSIGNED NULL DEFAULT NULL,
  `channel` VARCHAR(30) NOT NULL DEFAULT 'whatsapp',
  `total_items` INT(11) UNSIGNED NOT NULL DEFAULT 0,
  `total_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 6. Table: order_items (Migration 000007)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT(11) UNSIGNED NOT NULL,
  `product_id` INT(11) UNSIGNED NOT NULL,
  `product_name` VARCHAR(150) NOT NULL,
  `qty` INT(11) UNSIGNED NOT NULL,
  `price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================================
-- Seeder Data (DatabaseSeeder)
-- ============================================================================

-- 1. Seed Users (Password default: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
('Admin Teras Nyai', 'admin@terasnyai.com', '$2y$12$6ms3EXqxrQa5R.qGkBf.8u7abWVazFIc9LiDIaYeSv.eE23YjPjpa', 'admin', NOW(), NOW());

-- 2. Seed Categories
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Es Teler Signature', 'es-teler-signature', 'Varian es teler manis segar dengan topping melimpah dan kuah rahasia Nya''i.', NOW(), NOW()),
(2, 'Olahan Ayam Pedas', 'olahan-ayam-pedas', 'Ayam goreng rempah gurih dengan sambal korek pedas nagih.', NOW(), NOW()),
(3, 'Minuman Segar', 'minuman-segar', 'Aneka racikan minuman dingin pelepas dahaga.', NOW(), NOW()),
(4, 'Camilan Pedas', 'camilan-pedas', 'Teman santai dengan bumbu gurih dan pedas berlevel.', NOW(), NOW());

-- 3. Seed Products
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `thumbnail`, `is_featured`, `is_available`, `created_at`, `updated_at`) VALUES
(1, 1, 'Es Teler Sultan Nya''i', 'es-teler-sultan-nyai', 'Kombinasi buah segar, alpukat pulen, nangka wangi, keju parut, dan kuah racikan khas Nya''i.', 18000.00, 0, 'es-teler-sultan.jpg', 1, 1, NOW(), NOW()),
(2, 2, 'Ayam Goreng Bawang Putih', 'ayam-goreng-bawang-putih', 'Ayam marinasi rempah bawang putih yang gurih-wangi, renyah di luar dan juicy di dalam.', 22000.00, 0, 'ayam-bawang-putih.jpg', 1, 1, NOW(), NOW()),
(3, 2, 'Ayam Basah Sambal Korek', 'ayam-basah-sambal-korek', 'Potongan ayam empuk berpadu siraman sambal korek pedas nampol khas Teras Nya''i.', 23000.00, 0, 'ayam-sambal-korek.jpg', 1, 1, NOW(), NOW()),
(4, 3, 'Es Matcha Creamy Nya''i', 'es-matcha-creamy-nyai', 'Perpaduan bubuk matcha pilihan dengan susu segar creamy yang pas manisnya.', 15000.00, 0, 'es-matcha-creamy.jpg', 0, 1, NOW(), NOW());

-- 4. Seed Product Images
INSERT INTO `product_images` (`product_id`, `image_path`, `is_primary`, `created_at`) VALUES
(1, 'es-teler-sultan.jpg', 1, NOW()),
(2, 'ayam-bawang-putih.jpg', 1, NOW()),
(3, 'ayam-sambal-korek.jpg', 1, NOW());

SET FOREIGN_KEY_CHECKS = 1;
