-- =====================================================================
-- Sistem Informasi Manajemen Parkir Kendaraan
-- Database Schema (MySQL / MariaDB)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `parkir_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `parkir_db`;

-- ---------------------------------------------------------------------
-- Tabel: users
-- Menyimpan akun administrator dan petugas parkir
-- ---------------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL COMMENT 'bcrypt hash',
  `full_name` VARCHAR(100) NOT NULL,
  `role` ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabel: vehicle_types
-- Master jenis kendaraan beserta tarif
-- ---------------------------------------------------------------------
CREATE TABLE `vehicle_types` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `first_hour_rate` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `next_hour_rate` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_vehicle_types_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabel: parking_settings
-- Pengaturan umum sistem (key-value), termasuk kapasitas parkir
-- ---------------------------------------------------------------------
CREATE TABLE `parking_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(50) NOT NULL,
  `setting_value` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabel: parking_transactions
-- Transaksi parkir (kendaraan masuk s.d. keluar)
-- ---------------------------------------------------------------------
CREATE TABLE `parking_transactions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `police_number` VARCHAR(20) NOT NULL,
  `vehicle_type_id` INT UNSIGNED NOT NULL,
  `time_in` DATETIME NOT NULL,
  `time_out` DATETIME NULL DEFAULT NULL,
  `duration_hours` INT UNSIGNED NULL DEFAULT NULL COMMENT 'dibulatkan ke atas, minimal 1',
  `rate_first_hour` DECIMAL(10,2) NOT NULL COMMENT 'snapshot tarif jam pertama saat masuk',
  `rate_next_hour` DECIMAL(10,2) NOT NULL COMMENT 'snapshot tarif jam berikutnya saat masuk',
  `total_cost` DECIMAL(10,2) NULL DEFAULT NULL,
  `status` ENUM('active','completed') NOT NULL DEFAULT 'active',
  `created_by` INT UNSIGNED NOT NULL COMMENT 'petugas yang mencatat kendaraan masuk',
  `closed_by` INT UNSIGNED NULL DEFAULT NULL COMMENT 'petugas yang memproses kendaraan keluar',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_trans_police_number` (`police_number`),
  KEY `idx_trans_status` (`status`),
  KEY `idx_trans_time_in` (`time_in`),
  CONSTRAINT `fk_trans_vehicle_type` FOREIGN KEY (`vehicle_type_id`) REFERENCES `vehicle_types` (`id`),
  CONSTRAINT `fk_trans_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_trans_closed_by` FOREIGN KEY (`closed_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabel: payments
-- Pembayaran atas transaksi parkir (1 transaksi = 1 pembayaran)
-- ---------------------------------------------------------------------
CREATE TABLE `payments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `transaction_id` INT UNSIGNED NOT NULL,
  `total_cost` DECIMAL(10,2) NOT NULL,
  `amount_paid` DECIMAL(10,2) NOT NULL,
  `change_amount` DECIMAL(10,2) NOT NULL,
  `processed_by` INT UNSIGNED NOT NULL,
  `paid_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_payments_transaction` (`transaction_id`),
  CONSTRAINT `fk_pay_transaction` FOREIGN KEY (`transaction_id`) REFERENCES `parking_transactions` (`id`),
  CONSTRAINT `fk_pay_processed_by` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabel: activity_logs
-- Audit log aktivitas sistem (login/logout, CRUD, perubahan tarif, dsb)
-- ---------------------------------------------------------------------
CREATE TABLE `activity_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NULL DEFAULT NULL,
  `activity_type` VARCHAR(50) NOT NULL COMMENT 'LOGIN, LOGOUT, VEHICLE_IN, VEHICLE_OUT, TARIFF_UPDATE, USER_CREATE, dst',
  `description` TEXT NOT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_log_user` (`user_id`),
  KEY `idx_log_type` (`activity_type`),
  KEY `idx_log_created` (`created_at`),
  CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabel: login_logs
-- Riwayat login/logout pengguna
-- ---------------------------------------------------------------------
CREATE TABLE `login_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `login_time` DATETIME NULL DEFAULT NULL,
  `logout_time` DATETIME NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_loginlog_user` (`user_id`),
  CONSTRAINT `fk_loginlog_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- SEED DATA
-- =====================================================================

-- Akun default
-- admin   / admin123
-- petugas / petugas123
INSERT INTO `users` (`username`,`password`,`full_name`,`role`,`status`) VALUES
('admin', '$2y$10$pbRnpb/e1nqL3BfailXlgO8tpxMXRTI9joHzmf.4okfSkCPrdpute', 'Administrator', 'admin', 'active'),
('petugas', '$2y$10$3q/IzkgZuFn0YmWNoP/jme5ddzr96KGGwBCULlzWe6DsltyDjosLu', 'Petugas Parkir', 'petugas', 'active');

-- Jenis kendaraan & tarif awal
INSERT INTO `vehicle_types` (`name`,`first_hour_rate`,`next_hour_rate`,`status`) VALUES
('Motor', 2000.00, 1000.00, 'active'),
('Mobil', 5000.00, 2000.00, 'active');

-- Pengaturan sistem
INSERT INTO `parking_settings` (`setting_key`,`setting_value`,`description`) VALUES
('parking_capacity', '10', 'Kapasitas maksimal tempat parkir (jumlah kendaraan)');
