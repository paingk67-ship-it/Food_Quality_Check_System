-- ==========================================================================
-- Food Quality Check System - MySQL database script (structure + data)
-- Database : food_quality_db        Engine: MySQL 5.7+ / 8.x / MariaDB 10.3+
-- Import   : phpMyAdmin > Import > choose this file > Go
--            (or)  mysql -u root -p < food_quality_db.sql
-- ==========================================================================

CREATE DATABASE IF NOT EXISTS `food_quality_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `food_quality_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `inspections`;
DROP TABLE IF EXISTS `products`;
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------------------------
-- Table: products  (Business Process 1 - Food Product Management)
-- --------------------------------------------------------------------------
CREATE TABLE `products` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(100) NOT NULL,
  `category`    VARCHAR(50)  NOT NULL,
  `batch_no`    VARCHAR(50)  NOT NULL,
  `description` TEXT,
  `created_at`  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `batch_no` (`batch_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- Table: inspections  (Business Processes 2 and 3 - Inspection, Result, Summary)
-- result = 'Pass' when average >= 3, otherwise 'Fail'
-- --------------------------------------------------------------------------
CREATE TABLE `inspections` (
  `id`              INT NOT NULL AUTO_INCREMENT,
  `product_id`      INT NOT NULL,
  `inspection_date` DATE NOT NULL,
  `appearance`      TINYINT NOT NULL,
  `color`           TINYINT NOT NULL,
  `smell`           TINYINT NOT NULL,
  `packaging`       TINYINT NOT NULL,
  `average`         DECIMAL(3,2) NOT NULL,
  `result`          ENUM('Pass','Fail') NOT NULL,
  `note`            TEXT,
  `created_at`      TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `inspections_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- Data
-- --------------------------------------------------------------------------
INSERT INTO `products` (`id`, `name`, `category`, `batch_no`, `description`) VALUES
(1, 'Fresh Milk 1L',         'Dairy',    'BCH-2026-001', 'Pasteurized full-cream milk, 1 litre carton, chilled storage.'),
(2, 'Wholemeal Bread',       'Bakery',   'BCH-2026-014', 'Sliced wholemeal loaf, 500 g.'),
(3, 'Orange Juice 500ml',    'Beverage', 'BCH-2026-022', '100% orange juice, 500 ml bottle.'),
(4, 'Chicken Sausage Pack',  'Meat',     'BCH-2026-031', 'Chicken sausages, pack of 8, refrigerated.'),
(5, 'Plain Yogurt Cup',      'Dairy',    'BCH-2026-037', 'Plain yogurt, 150 g cup.');

INSERT INTO `inspections` (`id`, `product_id`, `inspection_date`, `appearance`, `color`, `smell`, `packaging`, `average`, `result`, `note`) VALUES
(1, 1, '2026-11-14', 4, 4, 3, 5, 4.00, 'Pass', 'Slight smell variation; packaging intact.'),
(2, 2, '2026-11-13', 2, 3, 2, 2, 2.25, 'Fail', 'Dry texture and damaged packaging seal.'),
(3, 3, '2026-11-12', 5, 4, 5, 4, 4.50, 'Pass', 'Fresh and well packaged.'),
(4, 4, '2026-11-11', 3, 3, 3, 3, 3.00, 'Pass', 'Acceptable, borderline quality.'),
(5, 5, '2026-11-10', 2, 2, 3, 2, 2.25, 'Fail', 'Watery texture; lid slightly loose.');
