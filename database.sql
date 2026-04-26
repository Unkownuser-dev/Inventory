-- ============================================================
-- Inventra — Inventory Product Management System
-- Database: inventory_db
-- Import this file in phpMyAdmin
-- ============================================================

CREATE DATABASE IF NOT EXISTS `inventory`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `inventory`;

-- -------------------------
-- Table: users
-- Stores admin / staff accounts.
-- New accounts can be created from the Sign Up page.
-- -------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT(11) NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(150) NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin account
-- Email   : admin@inventory.com
-- Password: password   (hashed with PASSWORD_DEFAULT / bcrypt)
INSERT INTO `users` (`name`, `email`, `password`) VALUES
(
  'Admin User',
  'admin@inventory.com',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
);

-- -------------------------
-- Table: categories
-- -------------------------
CREATE TABLE IF NOT EXISTS `categories` (
  `id`         INT(11) NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` (`name`) VALUES
('Electronics'),
('Clothing'),
('Food & Beverages'),
('Office Supplies'),
('Home & Garden');

-- -------------------------
-- Table: products
-- -------------------------
CREATE TABLE IF NOT EXISTS `products` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(150) NOT NULL,
  `description` TEXT,
  `category_id` INT(11) DEFAULT NULL,
  `price`       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `stock`       INT(11) NOT NULL DEFAULT 0,
  `sku`         VARCHAR(80) DEFAULT NULL,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sku` (`sku`),
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products` (`name`, `description`, `category_id`, `price`, `stock`, `sku`) VALUES
('Wireless Headphones',   'Premium noise-cancelling headphones',  1, 2999.00, 45,  'ELEC-001'),
('USB-C Hub',             '7-in-1 multiport adapter',             1, 1299.00, 120, 'ELEC-002'),
('Mechanical Keyboard',   'TKL layout, Blue switches',            1, 3500.00, 30,  'ELEC-003'),
('Polo Shirt',            '100% cotton, slim fit',                2,  599.00, 200, 'CLO-001'),
('Running Shoes',         'Lightweight mesh, sizes 6–12',         2, 2499.00, 85,  'CLO-002'),
('Arabica Coffee Beans',  '250g, medium roast',                   3,  349.00, 300, 'FOOD-001'),
('Green Tea Pack',        '20 tea bags, organic',                 3,  179.00, 500, 'FOOD-002'),
('Ballpoint Pens 12-pack','Blue ink, smooth writing',             4,   89.00, 450, 'OFF-001'),
('Sticky Notes 5 pads',   'Assorted neon colors',                 4,  125.00, 320, 'OFF-002'),
('Indoor Plant Pot',      'Ceramic, 6-inch diameter',             5,  399.00,  75, 'HOME-001');