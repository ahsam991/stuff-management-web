-- Upgrade an existing v1.0.0 install to v1.1.0 (MySQL/MariaDB).
-- Back up your database first (phpMyAdmin > Export). Run once in phpMyAdmin > SQL.
SET NAMES utf8mb4;

ALTER TABLE `branches`
  ADD COLUMN `latitude` DECIMAL(11,8) NULL AFTER `address`,
  ADD COLUMN `longitude` DECIMAL(11,8) NULL AFTER `latitude`,
  ADD COLUMN `geofence_radius_m` INT NULL AFTER `longitude`,
  ADD COLUMN `geofence_enabled` TINYINT(1) NOT NULL DEFAULT 0 AFTER `geofence_radius_m`,
  ADD COLUMN `break_code_hash` VARCHAR(255) NULL AFTER `geofence_enabled`;

ALTER TABLE `workplaces`
  ADD COLUMN `latitude` DECIMAL(11,8) NULL AFTER `address`,
  ADD COLUMN `longitude` DECIMAL(11,8) NULL AFTER `latitude`,
  ADD COLUMN `geofence_radius_m` INT NULL AFTER `longitude`,
  ADD COLUMN `geofence_enabled` TINYINT(1) NOT NULL DEFAULT 0 AFTER `geofence_radius_m`;

ALTER TABLE `attendance_records`
  MODIFY COLUMN `gps_latitude` DECIMAL(11,8) NULL,
  MODIFY COLUMN `gps_longitude` DECIMAL(11,8) NULL,
  ADD COLUMN `gps_accuracy_m` DECIMAL(14,2) NULL AFTER `gps_longitude`,
  ADD COLUMN `clock_in_distance_m` INT NULL AFTER `gps_accuracy_m`,
  ADD COLUMN `clock_out_latitude` DECIMAL(11,8) NULL AFTER `clock_in_distance_m`,
  ADD COLUMN `clock_out_longitude` DECIMAL(11,8) NULL AFTER `clock_out_latitude`,
  ADD COLUMN `clock_out_accuracy_m` DECIMAL(14,2) NULL AFTER `clock_out_longitude`,
  ADD COLUMN `clock_out_distance_m` INT NULL AFTER `clock_out_accuracy_m`;

CREATE TABLE IF NOT EXISTS `break_requests` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `attendance_id` BIGINT UNSIGNED NULL,
  `reason` TEXT NULL,
  `requested_minutes` INT NULL,
  `status` VARCHAR(255) NULL,
  `requested_at` DATETIME NULL,
  `reviewed_by` BIGINT UNSIGNED NULL,
  `reviewed_at` DATETIME NULL,
  `review_notes` TEXT NULL,
  `break_started_at` DATETIME NULL,
  `break_ended_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_break_requests_employee_id` (`employee_id`),
  KEY `idx_break_requests_company_id` (`company_id`),
  KEY `idx_break_requests_branch_id` (`branch_id`),
  KEY `idx_break_requests_attendance_id` (`attendance_id`),
  KEY `idx_break_requests_organisation_id` (`organisation_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `attendance_breaks`
  ADD COLUMN `branch_id` BIGINT UNSIGNED NULL AFTER `company_id`,
  ADD COLUMN `break_request_id` BIGINT UNSIGNED NULL AFTER `branch_id`,
  ADD COLUMN `approved_via` VARCHAR(255) NULL AFTER `break_request_id`,
  ADD COLUMN `approved_by` BIGINT UNSIGNED NULL AFTER `approved_via`;

-- After running this: upload the v1.1.0 files over your v1.0.0 files (keep your .env),
-- then set each branch's latitude/longitude/geofence and manager break code in the app.
-- Note: existing Employee-role users keep old permissions until roles are re-seeded;
-- the app also hides/blocks admin sections for employee-only users automatically.
