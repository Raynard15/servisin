-- Servisin: skema awal MySQL, setara dengan database/migrations.
-- Import ke database kosong bernama `servisin` (MySQL 8+ / MariaDB).
-- Akun demo: admin@servisin.test dan kasir@servisin.test, password: password.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) NOT NULL DEFAULT 'kasir',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` TEXT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`), KEY `sessions_user_id_index` (`user_id`), KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `mechanics` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `name` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(255) NULL DEFAULT NULL,
  `commission_rate` DECIMAL(5,2) NOT NULL DEFAULT 20.00,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `mechanics_user_id_unique` (`user_id`),
  CONSTRAINT `mechanics_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `vehicles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `plate_number` VARCHAR(255) NOT NULL,
  `brand_model` VARCHAR(255) NOT NULL,
  `vehicle_type` VARCHAR(20) NOT NULL,
  `owner_name` VARCHAR(255) NOT NULL,
  `owner_phone` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `vehicles_plate_number_unique` (`plate_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `catalog_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(255) NOT NULL,
  `type` VARCHAR(20) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `unit` VARCHAR(255) NOT NULL,
  `cost_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `selling_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `stock` INT NOT NULL DEFAULT 0,
  `min_stock` INT NOT NULL DEFAULT 5,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `catalog_items_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `work_orders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `wo_number` VARCHAR(255) NOT NULL,
  `vehicle_id` BIGINT UNSIGNED NOT NULL,
  `mechanic_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `cashier_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `complaint` TEXT NULL,
  `odometer` INT UNSIGNED NULL DEFAULT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'antre',
  `payment_status` VARCHAR(20) NOT NULL DEFAULT 'unpaid',
  `payment_method` VARCHAR(20) NULL DEFAULT NULL,
  `total_service` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `total_part` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `grand_total` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `mechanic_commission` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `commission_rate_snapshot` DECIMAL(5,2) NULL DEFAULT NULL,
  `completed_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `work_orders_wo_number_unique` (`wo_number`),
  KEY `work_orders_vehicle_id_foreign` (`vehicle_id`), KEY `work_orders_mechanic_id_foreign` (`mechanic_id`), KEY `work_orders_cashier_id_foreign` (`cashier_id`),
  CONSTRAINT `work_orders_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `work_orders_mechanic_id_foreign` FOREIGN KEY (`mechanic_id`) REFERENCES `mechanics` (`id`) ON DELETE SET NULL,
  CONSTRAINT `work_orders_cashier_id_foreign` FOREIGN KEY (`cashier_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `work_order_status_histories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `work_order_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `from_status` VARCHAR(30) NOT NULL,
  `to_status` VARCHAR(30) NOT NULL,
  `reason` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `work_order_status_histories_work_order_id_foreign` (`work_order_id`), KEY `work_order_status_histories_user_id_foreign` (`user_id`),
  CONSTRAINT `work_order_status_histories_work_order_id_foreign` FOREIGN KEY (`work_order_id`) REFERENCES `work_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `work_order_status_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `work_order_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `work_order_id` BIGINT UNSIGNED NOT NULL,
  `catalog_item_id` BIGINT UNSIGNED NOT NULL,
  `item_type` VARCHAR(20) NOT NULL,
  `qty` INT UNSIGNED NOT NULL DEFAULT 1,
  `unit_price` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `cost_price_snapshot` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `work_order_items_work_order_id_foreign` (`work_order_id`), KEY `work_order_items_catalog_item_id_foreign` (`catalog_item_id`),
  CONSTRAINT `work_order_items_work_order_id_foreign` FOREIGN KEY (`work_order_id`) REFERENCES `work_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `work_order_items_catalog_item_id_foreign` FOREIGN KEY (`catalog_item_id`) REFERENCES `catalog_items` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `inventory_movements` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `catalog_item_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `work_order_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `type` VARCHAR(30) NOT NULL,
  `quantity` INT UNSIGNED NOT NULL,
  `stock_before` INT UNSIGNED NOT NULL,
  `stock_after` INT UNSIGNED NOT NULL,
  `note` VARCHAR(1000) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `inventory_movements_catalog_item_id_created_at_index` (`catalog_item_id`, `created_at`), KEY `inventory_movements_work_order_id_type_index` (`work_order_id`, `type`),
  CONSTRAINT `inventory_movements_catalog_item_id_foreign` FOREIGN KEY (`catalog_item_id`) REFERENCES `catalog_items` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `inventory_movements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inventory_movements_work_order_id_foreign` FOREIGN KEY (`work_order_id`) REFERENCES `work_orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `payments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `work_order_id` BIGINT UNSIGNED NOT NULL,
  `order_id` VARCHAR(255) NOT NULL,
  `payment_method` VARCHAR(20) NOT NULL,
  `amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `paid_amount` DECIMAL(14,2) NULL DEFAULT NULL,
  `change_amount` DECIMAL(14,2) NULL DEFAULT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
  `snap_token` VARCHAR(255) NULL DEFAULT NULL,
  `payload` JSON NULL,
  `paid_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `payments_order_id_unique` (`order_id`), KEY `payments_work_order_id_foreign` (`work_order_id`),
  CONSTRAINT `payments_work_order_id_foreign` FOREIGN KEY (`work_order_id`) REFERENCES `work_orders` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (`key` VARCHAR(255) NOT NULL, `value` MEDIUMTEXT NOT NULL, `expiration` INT NOT NULL, PRIMARY KEY (`key`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `cache_locks` (`key` VARCHAR(255) NOT NULL, `owner` VARCHAR(255) NOT NULL, `expiration` INT NOT NULL, PRIMARY KEY (`key`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `jobs` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, `queue` VARCHAR(255) NOT NULL, `payload` LONGTEXT NOT NULL, `attempts` TINYINT UNSIGNED NOT NULL, `reserved_at` INT UNSIGNED NULL, `available_at` INT UNSIGNED NOT NULL, `created_at` INT UNSIGNED NOT NULL, PRIMARY KEY (`id`), KEY `jobs_queue_index` (`queue`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `job_batches` (`id` VARCHAR(255) NOT NULL, `name` VARCHAR(255) NOT NULL, `total_jobs` INT NOT NULL, `pending_jobs` INT NOT NULL, `failed_jobs` INT NOT NULL, `failed_job_ids` LONGTEXT NOT NULL, `options` MEDIUMTEXT NULL, `cancelled_at` INT NULL, `created_at` INT NOT NULL, `finished_at` INT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `failed_jobs` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, `uuid` VARCHAR(255) NOT NULL, `connection` TEXT NOT NULL, `queue` TEXT NOT NULL, `payload` LONGTEXT NOT NULL, `exception` LONGTEXT NOT NULL, `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`id`), UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `migrations` (`id` INT UNSIGNED NOT NULL AUTO_INCREMENT, `migration` VARCHAR(255) NOT NULL, `batch` INT NOT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- Data demo. Password hash di bawah adalah bcrypt untuk string "password".
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Admin Servisin', 'admin@servisin.test', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, NOW(), NOW()),
(2, 'Kasir Demo', 'kasir@servisin.test', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'kasir', 1, NOW(), NOW());
INSERT INTO `mechanics` (`id`, `name`, `phone`, `commission_rate`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Budi Santoso', '081234567801', 20.00, 1, NOW(), NOW()),
(2, 'Andi Pratama', '081234567802', 20.00, 1, NOW(), NOW());
INSERT INTO `vehicles` (`id`, `plate_number`, `brand_model`, `vehicle_type`, `owner_name`, `owner_phone`, `created_at`, `updated_at`) VALUES
(1, 'B 1234 SVC', 'Honda Vario 160', 'motor', 'Pelanggan Demo', '081234567899', NOW(), NOW());
INSERT INTO `catalog_items` (`id`, `code`, `type`, `name`, `unit`, `cost_price`, `selling_price`, `stock`, `min_stock`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'SRV-OLI', 'service', 'Ganti Oli', 'jasa', 0.00, 25000.00, 0, 0, 1, NOW(), NOW()),
(2, 'PRT-OLI10W40', 'part', 'Oli Mesin 10W-40', 'botol', 45000.00, 60000.00, 20, 5, 1, NOW(), NOW());
INSERT INTO `work_orders` (`id`, `wo_number`, `vehicle_id`, `mechanic_id`, `cashier_id`, `complaint`, `odometer`, `status`, `payment_status`, `total_service`, `total_part`, `grand_total`, `mechanic_commission`, `commission_rate_snapshot`, `created_at`, `updated_at`) VALUES
(1, 'WO-DEMO-0001', 1, 1, 2, 'Servis berkala dan ganti oli', 12500, 'antre', 'unpaid', 25000.00, 60000.00, 85000.00, 0.00, NULL, NOW(), NOW());
INSERT INTO `work_order_items` (`work_order_id`, `catalog_item_id`, `item_type`, `qty`, `unit_price`, `cost_price_snapshot`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 'service', 1, 25000.00, 0.00, 25000.00, NOW(), NOW()),
(1, 2, 'part', 1, 60000.00, 45000.00, 60000.00, NOW(), NOW());

INSERT INTO `inventory_movements` (`catalog_item_id`, `user_id`, `work_order_id`, `type`, `quantity`, `stock_before`, `stock_after`, `note`, `created_at`, `updated_at`)
SELECT `id`, NULL, NULL, 'in', `stock`, 0, `stock`, 'Stok awal saat database demo diimpor.', NOW(), NOW()
FROM `catalog_items` WHERE `type` = 'part' AND `stock` > 0;

-- Tandai migrasi sebagai sudah diterapkan agar `php artisan migrate` setelah import tidak membuat ulang tabel.
INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('2026_12_07_000001_create_mechanics_table', 1),
('2026_12_07_000002_create_vehicles_table', 1),
('2026_12_07_000003_create_catalog_items_table', 1),
('2026_12_07_000004_create_work_orders_table', 1),
('2026_12_07_000005_create_work_order_items_table', 1),
('2026_12_07_000006_create_payments_table', 1),
('2026_12_07_000007_create_cache_and_jobs_tables', 1),
('2026_12_13_000001_add_unique_user_id_to_mechanics_table', 2),
('2026_12_15_000001_create_work_order_status_histories_table', 3),
('2026_12_20_000001_create_inventory_movements_table', 4),
('2026_12_21_000001_add_commission_rate_snapshot_to_work_orders_table', 5);
