-- ============================================================================
--  STANDARD FIREWORKS — Purchase request tables
--  Run this once on an existing install (select your database first):
--    mysql -u root standard_fireworks < database/upgrade-orders.sql
--
--  The storefront records a purchase request; payment and delivery are
--  confirmed by phone or WhatsApp. No card data is ever collected.
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `orders` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_ref` VARCHAR(24) NOT NULL,
    `customer_name` VARCHAR(120) NOT NULL,
    `phone` VARCHAR(24) NOT NULL,
    `email` VARCHAR(160) DEFAULT NULL,
    `address` TEXT NOT NULL,
    `city` VARCHAR(80) NOT NULL,
    `pincode` VARCHAR(12) NOT NULL,
    `delivery_date` DATE DEFAULT NULL,
    `notes` TEXT DEFAULT NULL,
    `admin_notes` TEXT DEFAULT NULL,
    `subtotal` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `status` ENUM('new','confirmed','packed','delivered','cancelled') NOT NULL DEFAULT 'new',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_order_ref` (`order_ref`),
    KEY `idx_order_status` (`status`, `created_at`),
    KEY `idx_order_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_items` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id` INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED DEFAULT NULL,
    `product_name` VARCHAR(180) NOT NULL,
    `pack_size` VARCHAR(80) DEFAULT NULL,
    `unit_price` DECIMAL(10,2) NOT NULL,
    `qty` INT UNSIGNED NOT NULL DEFAULT 1,
    `line_total` DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_order_items_order` (`order_id`),
    CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`)
        REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
