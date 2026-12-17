-- Staff & Workforce Management System v1.1 — MySQL/MariaDB schema (72 tables)
-- Import via phpMyAdmin OR use the /install web installer (recommended).
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

CREATE TABLE IF NOT EXISTS `organisations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `registration_number` VARCHAR(255) NULL,
  `tax_number` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `phone` VARCHAR(255) NULL,
  `address` TEXT NULL,
  `logo_text` VARCHAR(255) NULL,
  `primary_color` VARCHAR(255) NULL,
  `subscription_status` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `settings` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `companies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `registration_number` VARCHAR(255) NULL,
  `tax_number` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `phone` VARCHAR(255) NULL,
  `address` TEXT NULL,
  `logo_text` VARCHAR(255) NULL,
  `primary_color` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `payroll_settings` TEXT NULL,
  `leave_policy` VARCHAR(255) NULL,
  `working_hours` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_companies_organisation_id` (`organisation_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `branches` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `code` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `phone` VARCHAR(255) NULL,
  `address` TEXT NULL,
  `latitude` DECIMAL(11,8) NULL,
  `longitude` DECIMAL(11,8) NULL,
  `geofence_radius_m` INT NULL,
  `geofence_enabled` TINYINT(1) NOT NULL DEFAULT 0,
  `break_code_hash` VARCHAR(255) NULL,
  `manager_id` BIGINT UNSIGNED NULL,
  `opening_time` TIME NULL,
  `closing_time` TIME NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_branches_organisation_id` (`organisation_id`),
  KEY `idx_branches_company_id` (`company_id`),
  KEY `idx_branches_manager_id` (`manager_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `departments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `code` VARCHAR(255) NULL,
  `manager_id` BIGINT UNSIGNED NULL,
  `description` TEXT NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_departments_organisation_id` (`organisation_id`),
  KEY `idx_departments_company_id` (`company_id`),
  KEY `idx_departments_branch_id` (`branch_id`),
  KEY `idx_departments_manager_id` (`manager_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `positions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `department_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NULL,
  `code` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_positions_organisation_id` (`organisation_id`),
  KEY `idx_positions_company_id` (`company_id`),
  KEY `idx_positions_department_id` (`department_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `password_hash` VARCHAR(255) NULL,
  `phone` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `must_change_password` TINYINT(1) NOT NULL DEFAULT 0,
  `last_login_at` DATETIME NULL,
  `failed_login_count` INT NULL,
  `locked_until` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_users_organisation_id` (`organisation_id`),
  KEY `idx_users_employee_id` (`employee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `roles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `slug` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `is_system` TINYINT(1) NOT NULL DEFAULT 0,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_roles_organisation_id` (`organisation_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `permissions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NULL,
  `slug` VARCHAR(255) NULL,
  `module` VARCHAR(255) NULL,
  `action` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `role_permissions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `role_id` BIGINT UNSIGNED NULL,
  `permission_id` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_role_permissions_organisation_id` (`organisation_id`),
  KEY `idx_role_permissions_role_id` (`role_id`),
  KEY `idx_role_permissions_permission_id` (`permission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_roles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `role_id` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_roles_organisation_id` (`organisation_id`),
  KEY `idx_user_roles_user_id` (`user_id`),
  KEY `idx_user_roles_role_id` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_company_access` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_company_access_organisation_id` (`organisation_id`),
  KEY `idx_user_company_access_user_id` (`user_id`),
  KEY `idx_user_company_access_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_branch_access` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_branch_access_organisation_id` (`organisation_id`),
  KEY `idx_user_branch_access_user_id` (`user_id`),
  KEY `idx_user_branch_access_branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_sessions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `session_token_hash` VARCHAR(255) NULL,
  `ip_address` TEXT NULL,
  `user_agent` VARCHAR(255) NULL,
  `expires_at` DATETIME NULL,
  `last_activity_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_sessions_organisation_id` (`organisation_id`),
  KEY `idx_user_sessions_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `email` VARCHAR(255) NULL,
  `token_hash` VARCHAR(255) NULL,
  `expires_at` DATETIME NULL,
  `used_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_password_resets_organisation_id` (`organisation_id`),
  KEY `idx_password_resets_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `action` VARCHAR(255) NULL,
  `entity_type` VARCHAR(255) NULL,
  `entity_id` BIGINT UNSIGNED NULL,
  `description` TEXT NULL,
  `ip_address` TEXT NULL,
  `user_agent` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_activity_logs_organisation_id` (`organisation_id`),
  KEY `idx_activity_logs_user_id` (`user_id`),
  KEY `idx_activity_logs_company_id` (`company_id`),
  KEY `idx_activity_logs_branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `email` VARCHAR(255) NULL,
  `ip_address` TEXT NULL,
  `success` TINYINT(1) NOT NULL DEFAULT 0,
  `attempted_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_login_attempts_organisation_id` (`organisation_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `employees` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `department_id` BIGINT UNSIGNED NULL,
  `position_id` BIGINT UNSIGNED NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `employee_code` VARCHAR(255) NULL,
  `first_name` VARCHAR(255) NULL,
  `last_name` VARCHAR(255) NULL,
  `date_of_birth` DATE NULL,
  `gender` VARCHAR(255) NULL,
  `nationality` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `phone` VARCHAR(255) NULL,
  `address` TEXT NULL,
  `employee_type` VARCHAR(255) NULL,
  `employment_type` VARCHAR(255) NULL,
  `employment_status` VARCHAR(255) NULL,
  `joining_date` DATE NULL,
  `leaving_date` DATE NULL,
  `reporting_manager_id` BIGINT UNSIGNED NULL,
  `profile_picture_path` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_employees_organisation_id` (`organisation_id`),
  KEY `idx_employees_company_id` (`company_id`),
  KEY `idx_employees_branch_id` (`branch_id`),
  KEY `idx_employees_department_id` (`department_id`),
  KEY `idx_employees_position_id` (`position_id`),
  KEY `idx_employees_user_id` (`user_id`),
  KEY `idx_employees_reporting_manager_id` (`reporting_manager_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `employee_contacts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `contact_type` VARCHAR(255) NULL,
  `value` VARCHAR(255) NULL,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_employee_contacts_organisation_id` (`organisation_id`),
  KEY `idx_employee_contacts_employee_id` (`employee_id`),
  KEY `idx_employee_contacts_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `employee_emergency_contacts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `relationship` VARCHAR(255) NULL,
  `phone` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `address` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_employee_emergency_contacts_organisation_id` (`organisation_id`),
  KEY `idx_employee_emergency_contacts_employee_id` (`employee_id`),
  KEY `idx_employee_emergency_contacts_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `employee_employment` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `department_id` BIGINT UNSIGNED NULL,
  `position_id` BIGINT UNSIGNED NULL,
  `job_title` VARCHAR(255) NULL,
  `employment_type` VARCHAR(255) NULL,
  `start_date` DATE NULL,
  `end_date` DATE NULL,
  `salary_amount` DECIMAL(14,2) NULL,
  `salary_type` DECIMAL(14,2) NULL,
  `status` VARCHAR(255) NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_employee_employment_organisation_id` (`organisation_id`),
  KEY `idx_employee_employment_employee_id` (`employee_id`),
  KEY `idx_employee_employment_company_id` (`company_id`),
  KEY `idx_employee_employment_branch_id` (`branch_id`),
  KEY `idx_employee_employment_department_id` (`department_id`),
  KEY `idx_employee_employment_position_id` (`position_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `employee_documents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `category` VARCHAR(255) NULL,
  `title` VARCHAR(255) NULL,
  `original_name` VARCHAR(255) NULL,
  `stored_path` VARCHAR(255) NULL,
  `mime_type` VARCHAR(255) NULL,
  `file_size` INT NULL,
  `issue_date` DATE NULL,
  `expiry_date` DATE NULL,
  `verification_status` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_employee_documents_organisation_id` (`organisation_id`),
  KEY `idx_employee_documents_employee_id` (`employee_id`),
  KEY `idx_employee_documents_company_id` (`company_id`),
  KEY `idx_employee_documents_branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `employee_document_versions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `document_id` BIGINT UNSIGNED NULL,
  `version_number` INT NULL,
  `original_name` VARCHAR(255) NULL,
  `stored_path` VARCHAR(255) NULL,
  `mime_type` VARCHAR(255) NULL,
  `file_size` INT NULL,
  `uploaded_by` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_employee_document_versions_organisation_id` (`organisation_id`),
  KEY `idx_employee_document_versions_document_id` (`document_id`),
  KEY `idx_employee_document_versions_uploaded_by` (`uploaded_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `attendance_records` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `shift_id` BIGINT UNSIGNED NULL,
  `work_date` DATE NULL,
  `clock_in_at` DATETIME NULL,
  `clock_out_at` DATETIME NULL,
  `break_minutes` INT NULL,
  `worked_minutes` INT NULL,
  `overtime_minutes` INT NULL,
  `scheduled_minutes` INT NULL,
  `is_late` TINYINT(1) NOT NULL DEFAULT 0,
  `is_early_departure` TINYINT(1) NOT NULL DEFAULT 0,
  `status` VARCHAR(255) NULL,
  `source` VARCHAR(255) NULL,
  `gps_latitude` DECIMAL(11,8) NULL,
  `gps_longitude` DECIMAL(11,8) NULL,
  `gps_accuracy_m` DECIMAL(14,2) NULL,
  `clock_in_distance_m` INT NULL,
  `clock_out_latitude` DECIMAL(11,8) NULL,
  `clock_out_longitude` DECIMAL(11,8) NULL,
  `clock_out_accuracy_m` DECIMAL(14,2) NULL,
  `clock_out_distance_m` INT NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_attendance_records_organisation_id` (`organisation_id`),
  KEY `idx_attendance_records_employee_id` (`employee_id`),
  KEY `idx_attendance_records_company_id` (`company_id`),
  KEY `idx_attendance_records_branch_id` (`branch_id`),
  KEY `idx_attendance_records_shift_id` (`shift_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `attendance_breaks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `attendance_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `break_request_id` BIGINT UNSIGNED NULL,
  `approved_via` VARCHAR(255) NULL,
  `approved_by` BIGINT UNSIGNED NULL,
  `break_start_at` DATETIME NULL,
  `break_end_at` DATETIME NULL,
  `is_paid` TINYINT(1) NOT NULL DEFAULT 0,
  `minutes` INT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_attendance_breaks_organisation_id` (`organisation_id`),
  KEY `idx_attendance_breaks_attendance_id` (`attendance_id`),
  KEY `idx_attendance_breaks_employee_id` (`employee_id`),
  KEY `idx_attendance_breaks_company_id` (`company_id`),
  KEY `idx_attendance_breaks_branch_id` (`branch_id`),
  KEY `idx_attendance_breaks_break_request_id` (`break_request_id`),
  KEY `idx_attendance_breaks_approved_by` (`approved_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  KEY `idx_break_requests_organisation_id` (`organisation_id`),
  KEY `idx_break_requests_employee_id` (`employee_id`),
  KEY `idx_break_requests_company_id` (`company_id`),
  KEY `idx_break_requests_branch_id` (`branch_id`),
  KEY `idx_break_requests_attendance_id` (`attendance_id`),
  KEY `idx_break_requests_reviewed_by` (`reviewed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `attendance_adjustments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `attendance_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `requested_by` BIGINT UNSIGNED NULL,
  `proposed_clock_in_at` DATETIME NULL,
  `proposed_clock_out_at` DATETIME NULL,
  `reason` TEXT NULL,
  `status` VARCHAR(255) NULL,
  `reviewed_by` BIGINT UNSIGNED NULL,
  `reviewed_at` DATETIME NULL,
  `review_notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_attendance_adjustments_organisation_id` (`organisation_id`),
  KEY `idx_attendance_adjustments_attendance_id` (`attendance_id`),
  KEY `idx_attendance_adjustments_employee_id` (`employee_id`),
  KEY `idx_attendance_adjustments_company_id` (`company_id`),
  KEY `idx_attendance_adjustments_branch_id` (`branch_id`),
  KEY `idx_attendance_adjustments_requested_by` (`requested_by`),
  KEY `idx_attendance_adjustments_reviewed_by` (`reviewed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `attendance_approvals` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `attendance_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `approved_by` BIGINT UNSIGNED NULL,
  `status` VARCHAR(255) NULL,
  `notes` TEXT NULL,
  `approved_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_attendance_approvals_organisation_id` (`organisation_id`),
  KEY `idx_attendance_approvals_attendance_id` (`attendance_id`),
  KEY `idx_attendance_approvals_employee_id` (`employee_id`),
  KEY `idx_attendance_approvals_company_id` (`company_id`),
  KEY `idx_attendance_approvals_approved_by` (`approved_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `shift_templates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `start_time` TIME NULL,
  `end_time` TIME NULL,
  `break_minutes` INT NULL,
  `description` TEXT NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_shift_templates_organisation_id` (`organisation_id`),
  KEY `idx_shift_templates_company_id` (`company_id`),
  KEY `idx_shift_templates_branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `shifts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `department_id` BIGINT UNSIGNED NULL,
  `template_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NULL,
  `shift_date` DATE NULL,
  `start_time` TIME NULL,
  `end_time` TIME NULL,
  `break_minutes` INT NULL,
  `location` VARCHAR(255) NULL,
  `required_staff` INT NULL,
  `status` VARCHAR(255) NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_shifts_organisation_id` (`organisation_id`),
  KEY `idx_shifts_company_id` (`company_id`),
  KEY `idx_shifts_branch_id` (`branch_id`),
  KEY `idx_shifts_department_id` (`department_id`),
  KEY `idx_shifts_template_id` (`template_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `shift_assignments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `shift_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `status` VARCHAR(255) NULL,
  `confirmed_at` DATETIME NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_shift_assignments_organisation_id` (`organisation_id`),
  KEY `idx_shift_assignments_shift_id` (`shift_id`),
  KEY `idx_shift_assignments_employee_id` (`employee_id`),
  KEY `idx_shift_assignments_company_id` (`company_id`),
  KEY `idx_shift_assignments_branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `shift_swap_requests` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `shift_assignment_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `requested_with_employee_id` BIGINT UNSIGNED NULL,
  `reason` TEXT NULL,
  `status` VARCHAR(255) NULL,
  `reviewed_by` BIGINT UNSIGNED NULL,
  `reviewed_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_shift_swap_requests_organisation_id` (`organisation_id`),
  KEY `idx_shift_swap_requests_shift_assignment_id` (`shift_assignment_id`),
  KEY `idx_shift_swap_requests_employee_id` (`employee_id`),
  KEY `idx_shift_swap_requests_company_id` (`company_id`),
  KEY `idx_shift_swap_requests_requested_with_employee_id` (`requested_with_employee_id`),
  KEY `idx_shift_swap_requests_reviewed_by` (`reviewed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `employee_availability` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `weekday` INT NULL,
  `start_time` TIME NULL,
  `end_time` TIME NULL,
  `is_available` TINYINT(1) NOT NULL DEFAULT 0,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_employee_availability_organisation_id` (`organisation_id`),
  KEY `idx_employee_availability_employee_id` (`employee_id`),
  KEY `idx_employee_availability_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `salary_structures` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `salary_type` DECIMAL(14,2) NULL,
  `amount` DECIMAL(14,2) NULL,
  `hourly_rate` DECIMAL(14,2) NULL,
  `overtime_rate` DECIMAL(14,2) NULL,
  `effective_from` DATE NULL,
  `effective_to` DATE NULL,
  `status` VARCHAR(255) NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_salary_structures_organisation_id` (`organisation_id`),
  KEY `idx_salary_structures_employee_id` (`employee_id`),
  KEY `idx_salary_structures_company_id` (`company_id`),
  KEY `idx_salary_structures_branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `salary_history` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `old_amount` DECIMAL(14,2) NULL,
  `new_amount` DECIMAL(14,2) NULL,
  `salary_type` DECIMAL(14,2) NULL,
  `effective_date` DATE NULL,
  `reason` TEXT NULL,
  `changed_by` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_salary_history_organisation_id` (`organisation_id`),
  KEY `idx_salary_history_employee_id` (`employee_id`),
  KEY `idx_salary_history_company_id` (`company_id`),
  KEY `idx_salary_history_changed_by` (`changed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payroll_periods` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `start_date` DATE NULL,
  `end_date` DATE NULL,
  `pay_date` DATE NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_payroll_periods_organisation_id` (`organisation_id`),
  KEY `idx_payroll_periods_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payroll_runs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `period_id` BIGINT UNSIGNED NULL,
  `status` VARCHAR(255) NULL,
  `total_gross` DECIMAL(14,2) NULL,
  `total_deductions` DECIMAL(14,2) NULL,
  `total_net` DECIMAL(14,2) NULL,
  `generated_by` BIGINT UNSIGNED NULL,
  `approved_by` BIGINT UNSIGNED NULL,
  `approved_at` DATETIME NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_payroll_runs_organisation_id` (`organisation_id`),
  KEY `idx_payroll_runs_company_id` (`company_id`),
  KEY `idx_payroll_runs_branch_id` (`branch_id`),
  KEY `idx_payroll_runs_period_id` (`period_id`),
  KEY `idx_payroll_runs_generated_by` (`generated_by`),
  KEY `idx_payroll_runs_approved_by` (`approved_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payroll_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `run_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `regular_minutes` INT NULL,
  `overtime_minutes` INT NULL,
  `hourly_rate` DECIMAL(14,2) NULL,
  `overtime_rate` DECIMAL(14,2) NULL,
  `regular_pay` DECIMAL(14,2) NULL,
  `overtime_pay` DECIMAL(14,2) NULL,
  `bonus` DECIMAL(14,2) NULL,
  `commission` DECIMAL(14,2) NULL,
  `holiday_pay` DECIMAL(14,2) NULL,
  `gross_pay` DECIMAL(14,2) NULL,
  `tax_amount` DECIMAL(14,2) NULL,
  `ni_amount` DECIMAL(14,2) NULL,
  `other_deductions` DECIMAL(14,2) NULL,
  `advance_deduction` DECIMAL(14,2) NULL,
  `net_pay` DECIMAL(14,2) NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_payroll_items_organisation_id` (`organisation_id`),
  KEY `idx_payroll_items_run_id` (`run_id`),
  KEY `idx_payroll_items_employee_id` (`employee_id`),
  KEY `idx_payroll_items_company_id` (`company_id`),
  KEY `idx_payroll_items_branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payslips` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `payroll_item_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `period_id` BIGINT UNSIGNED NULL,
  `payslip_number` VARCHAR(255) NULL,
  `gross_pay` DECIMAL(14,2) NULL,
  `total_deductions` DECIMAL(14,2) NULL,
  `net_pay` DECIMAL(14,2) NULL,
  `status` VARCHAR(255) NULL,
  `issued_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_payslips_organisation_id` (`organisation_id`),
  KEY `idx_payslips_payroll_item_id` (`payroll_item_id`),
  KEY `idx_payslips_employee_id` (`employee_id`),
  KEY `idx_payslips_company_id` (`company_id`),
  KEY `idx_payslips_period_id` (`period_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payroll_payments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `payroll_item_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `amount` DECIMAL(14,2) NULL,
  `payment_method` VARCHAR(255) NULL,
  `payment_reference` VARCHAR(255) NULL,
  `paid_at` DATETIME NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_payroll_payments_organisation_id` (`organisation_id`),
  KEY `idx_payroll_payments_payroll_item_id` (`payroll_item_id`),
  KEY `idx_payroll_payments_employee_id` (`employee_id`),
  KEY `idx_payroll_payments_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `leave_types` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `code` VARCHAR(255) NULL,
  `is_paid` TINYINT(1) NOT NULL DEFAULT 0,
  `default_days` DECIMAL(14,2) NULL,
  `requires_document` TINYINT(1) NOT NULL DEFAULT 0,
  `status` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_leave_types_organisation_id` (`organisation_id`),
  KEY `idx_leave_types_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `leave_policies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `leave_type_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `annual_days` DECIMAL(14,2) NULL,
  `accrual_method` VARCHAR(255) NULL,
  `carry_over_days` DECIMAL(14,2) NULL,
  `status` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_leave_policies_organisation_id` (`organisation_id`),
  KEY `idx_leave_policies_company_id` (`company_id`),
  KEY `idx_leave_policies_leave_type_id` (`leave_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `leave_balances` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `leave_type_id` BIGINT UNSIGNED NULL,
  `year` INT NULL,
  `entitled_days` DECIMAL(14,2) NULL,
  `used_days` DECIMAL(14,2) NULL,
  `pending_days` DECIMAL(14,2) NULL,
  `remaining_days` DECIMAL(14,2) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_leave_balances_organisation_id` (`organisation_id`),
  KEY `idx_leave_balances_employee_id` (`employee_id`),
  KEY `idx_leave_balances_company_id` (`company_id`),
  KEY `idx_leave_balances_leave_type_id` (`leave_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `leave_requests` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `leave_type_id` BIGINT UNSIGNED NULL,
  `start_date` DATE NULL,
  `end_date` DATE NULL,
  `days` DECIMAL(14,2) NULL,
  `reason` TEXT NULL,
  `document_path` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `reviewed_by` BIGINT UNSIGNED NULL,
  `reviewed_at` DATETIME NULL,
  `review_notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_leave_requests_organisation_id` (`organisation_id`),
  KEY `idx_leave_requests_employee_id` (`employee_id`),
  KEY `idx_leave_requests_company_id` (`company_id`),
  KEY `idx_leave_requests_branch_id` (`branch_id`),
  KEY `idx_leave_requests_leave_type_id` (`leave_type_id`),
  KEY `idx_leave_requests_reviewed_by` (`reviewed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `leave_approvals` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `leave_request_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `approved_by` BIGINT UNSIGNED NULL,
  `status` VARCHAR(255) NULL,
  `notes` TEXT NULL,
  `approved_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_leave_approvals_organisation_id` (`organisation_id`),
  KEY `idx_leave_approvals_leave_request_id` (`leave_request_id`),
  KEY `idx_leave_approvals_employee_id` (`employee_id`),
  KEY `idx_leave_approvals_company_id` (`company_id`),
  KEY `idx_leave_approvals_approved_by` (`approved_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_vacancies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `department_id` BIGINT UNSIGNED NULL,
  `position_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `requirements` TEXT NULL,
  `location` VARCHAR(255) NULL,
  `employment_type` VARCHAR(255) NULL,
  `salary_range` DECIMAL(14,2) NULL,
  `openings` INT NULL,
  `closing_date` DATE NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_job_vacancies_organisation_id` (`organisation_id`),
  KEY `idx_job_vacancies_company_id` (`company_id`),
  KEY `idx_job_vacancies_branch_id` (`branch_id`),
  KEY `idx_job_vacancies_department_id` (`department_id`),
  KEY `idx_job_vacancies_position_id` (`position_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `candidates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `first_name` VARCHAR(255) NULL,
  `last_name` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `phone` VARCHAR(255) NULL,
  `address` TEXT NULL,
  `source` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_candidates_organisation_id` (`organisation_id`),
  KEY `idx_candidates_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_applications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `vacancy_id` BIGINT UNSIGNED NULL,
  `candidate_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `stage` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `applied_at` DATETIME NULL,
  `cover_letter` TEXT NULL,
  `cv_path` VARCHAR(255) NULL,
  `rating` DECIMAL(14,2) NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_job_applications_organisation_id` (`organisation_id`),
  KEY `idx_job_applications_vacancy_id` (`vacancy_id`),
  KEY `idx_job_applications_candidate_id` (`candidate_id`),
  KEY `idx_job_applications_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `interviews` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `application_id` BIGINT UNSIGNED NULL,
  `candidate_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `interviewer_id` BIGINT UNSIGNED NULL,
  `scheduled_at` DATETIME NULL,
  `location` VARCHAR(255) NULL,
  `interview_type` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `notes` TEXT NULL,
  `outcome` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_interviews_organisation_id` (`organisation_id`),
  KEY `idx_interviews_application_id` (`application_id`),
  KEY `idx_interviews_candidate_id` (`candidate_id`),
  KEY `idx_interviews_company_id` (`company_id`),
  KEY `idx_interviews_interviewer_id` (`interviewer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `candidate_documents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `candidate_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `category` VARCHAR(255) NULL,
  `title` VARCHAR(255) NULL,
  `original_name` VARCHAR(255) NULL,
  `stored_path` VARCHAR(255) NULL,
  `mime_type` VARCHAR(255) NULL,
  `file_size` INT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_candidate_documents_organisation_id` (`organisation_id`),
  KEY `idx_candidate_documents_candidate_id` (`candidate_id`),
  KEY `idx_candidate_documents_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `onboarding_tasks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `candidate_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `due_date` DATE NULL,
  `assigned_to` BIGINT UNSIGNED NULL,
  `status` VARCHAR(255) NULL,
  `completed_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_onboarding_tasks_organisation_id` (`organisation_id`),
  KEY `idx_onboarding_tasks_employee_id` (`employee_id`),
  KEY `idx_onboarding_tasks_candidate_id` (`candidate_id`),
  KEY `idx_onboarding_tasks_company_id` (`company_id`),
  KEY `idx_onboarding_tasks_assigned_to` (`assigned_to`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `performance_reviews` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `reviewer_id` BIGINT UNSIGNED NULL,
  `review_date` DATE NULL,
  `period` VARCHAR(255) NULL,
  `score` DECIMAL(14,2) NULL,
  `strengths` TEXT NULL,
  `areas_to_improve` TEXT NULL,
  `goals` TEXT NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_performance_reviews_organisation_id` (`organisation_id`),
  KEY `idx_performance_reviews_employee_id` (`employee_id`),
  KEY `idx_performance_reviews_company_id` (`company_id`),
  KEY `idx_performance_reviews_branch_id` (`branch_id`),
  KEY `idx_performance_reviews_reviewer_id` (`reviewer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `disciplinary_records` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `record_type` VARCHAR(255) NULL,
  `incident_date` DATE NULL,
  `description` TEXT NULL,
  `action_taken` TEXT NULL,
  `issued_by` BIGINT UNSIGNED NULL,
  `status` VARCHAR(255) NULL,
  `expiry_date` DATE NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_disciplinary_records_organisation_id` (`organisation_id`),
  KEY `idx_disciplinary_records_employee_id` (`employee_id`),
  KEY `idx_disciplinary_records_company_id` (`company_id`),
  KEY `idx_disciplinary_records_branch_id` (`branch_id`),
  KEY `idx_disciplinary_records_issued_by` (`issued_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `grievance_records` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `submitted_at` DATETIME NULL,
  `status` VARCHAR(255) NULL,
  `handled_by` BIGINT UNSIGNED NULL,
  `outcome` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_grievance_records_organisation_id` (`organisation_id`),
  KEY `idx_grievance_records_employee_id` (`employee_id`),
  KEY `idx_grievance_records_company_id` (`company_id`),
  KEY `idx_grievance_records_branch_id` (`branch_id`),
  KEY `idx_grievance_records_handled_by` (`handled_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `policies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NULL,
  `category` VARCHAR(255) NULL,
  `body` TEXT NULL,
  `version` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `published_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_policies_organisation_id` (`organisation_id`),
  KEY `idx_policies_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `training_courses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `provider` VARCHAR(255) NULL,
  `duration_hours` DECIMAL(14,2) NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_training_courses_organisation_id` (`organisation_id`),
  KEY `idx_training_courses_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `employee_training` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `course_id` BIGINT UNSIGNED NULL,
  `start_date` DATE NULL,
  `completion_date` DATE NULL,
  `expiry_date` DATE NULL,
  `status` VARCHAR(255) NULL,
  `certificate_path` VARCHAR(255) NULL,
  `score` DECIMAL(14,2) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_employee_training_organisation_id` (`organisation_id`),
  KEY `idx_employee_training_employee_id` (`employee_id`),
  KEY `idx_employee_training_company_id` (`company_id`),
  KEY `idx_employee_training_course_id` (`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `clients` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `contact_name` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `phone` VARCHAR(255) NULL,
  `address` TEXT NULL,
  `status` VARCHAR(255) NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_clients_organisation_id` (`organisation_id`),
  KEY `idx_clients_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `client_contacts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `client_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `role` VARCHAR(255) NULL,
  `email` VARCHAR(255) NULL,
  `phone` VARCHAR(255) NULL,
  `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_client_contacts_organisation_id` (`organisation_id`),
  KEY `idx_client_contacts_client_id` (`client_id`),
  KEY `idx_client_contacts_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `workplaces` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `client_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `address` TEXT NULL,
  `latitude` DECIMAL(11,8) NULL,
  `longitude` DECIMAL(11,8) NULL,
  `geofence_radius_m` INT NULL,
  `geofence_enabled` TINYINT(1) NOT NULL DEFAULT 0,
  `site_manager_id` BIGINT UNSIGNED NULL,
  `email` VARCHAR(255) NULL,
  `phone` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_workplaces_organisation_id` (`organisation_id`),
  KEY `idx_workplaces_company_id` (`company_id`),
  KEY `idx_workplaces_client_id` (`client_id`),
  KEY `idx_workplaces_branch_id` (`branch_id`),
  KEY `idx_workplaces_site_manager_id` (`site_manager_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `client_contracts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `client_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `workplace_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NULL,
  `start_date` DATE NULL,
  `end_date` DATE NULL,
  `hourly_rate` DECIMAL(14,2) NULL,
  `terms` TEXT NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_client_contracts_organisation_id` (`organisation_id`),
  KEY `idx_client_contracts_client_id` (`client_id`),
  KEY `idx_client_contracts_company_id` (`company_id`),
  KEY `idx_client_contracts_workplace_id` (`workplace_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `employee_allocations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `workplace_id` BIGINT UNSIGNED NULL,
  `client_id` BIGINT UNSIGNED NULL,
  `start_date` DATE NULL,
  `end_date` DATE NULL,
  `role` VARCHAR(255) NULL,
  `hourly_rate` DECIMAL(14,2) NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_employee_allocations_organisation_id` (`organisation_id`),
  KEY `idx_employee_allocations_employee_id` (`employee_id`),
  KEY `idx_employee_allocations_company_id` (`company_id`),
  KEY `idx_employee_allocations_workplace_id` (`workplace_id`),
  KEY `idx_employee_allocations_client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tasks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `priority` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `due_date` DATE NULL,
  `created_by` BIGINT UNSIGNED NULL,
  `assigned_employee_id` BIGINT UNSIGNED NULL,
  `attachment_path` VARCHAR(255) NULL,
  `completed_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_tasks_organisation_id` (`organisation_id`),
  KEY `idx_tasks_company_id` (`company_id`),
  KEY `idx_tasks_branch_id` (`branch_id`),
  KEY `idx_tasks_created_by` (`created_by`),
  KEY `idx_tasks_assigned_employee_id` (`assigned_employee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `task_assignments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `task_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `assigned_by` BIGINT UNSIGNED NULL,
  `status` VARCHAR(255) NULL,
  `manager_comment` TEXT NULL,
  `completed_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_task_assignments_organisation_id` (`organisation_id`),
  KEY `idx_task_assignments_task_id` (`task_id`),
  KEY `idx_task_assignments_employee_id` (`employee_id`),
  KEY `idx_task_assignments_company_id` (`company_id`),
  KEY `idx_task_assignments_assigned_by` (`assigned_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `messages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `sender_id` BIGINT UNSIGNED NULL,
  `recipient_id` BIGINT UNSIGNED NULL,
  `subject` VARCHAR(255) NULL,
  `body` TEXT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `read_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_messages_organisation_id` (`organisation_id`),
  KEY `idx_messages_company_id` (`company_id`),
  KEY `idx_messages_sender_id` (`sender_id`),
  KEY `idx_messages_recipient_id` (`recipient_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `announcements` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `department_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NULL,
  `body` TEXT NULL,
  `audience` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `published_at` DATETIME NULL,
  `created_by` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_announcements_organisation_id` (`organisation_id`),
  KEY `idx_announcements_company_id` (`company_id`),
  KEY `idx_announcements_branch_id` (`branch_id`),
  KEY `idx_announcements_department_id` (`department_id`),
  KEY `idx_announcements_created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `expenses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `category_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `amount` DECIMAL(14,2) NULL,
  `expense_date` DATE NULL,
  `receipt_path` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `reviewed_by` BIGINT UNSIGNED NULL,
  `reviewed_at` DATETIME NULL,
  `reimbursed_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_expenses_organisation_id` (`organisation_id`),
  KEY `idx_expenses_employee_id` (`employee_id`),
  KEY `idx_expenses_company_id` (`company_id`),
  KEY `idx_expenses_branch_id` (`branch_id`),
  KEY `idx_expenses_category_id` (`category_id`),
  KEY `idx_expenses_reviewed_by` (`reviewed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `expense_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `code` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `status` VARCHAR(255) NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_expense_categories_organisation_id` (`organisation_id`),
  KEY `idx_expense_categories_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `expense_approvals` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `expense_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `approved_by` BIGINT UNSIGNED NULL,
  `status` VARCHAR(255) NULL,
  `notes` TEXT NULL,
  `approved_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_expense_approvals_organisation_id` (`organisation_id`),
  KEY `idx_expense_approvals_expense_id` (`expense_id`),
  KEY `idx_expense_approvals_employee_id` (`employee_id`),
  KEY `idx_expense_approvals_company_id` (`company_id`),
  KEY `idx_expense_approvals_approved_by` (`approved_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `assets` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(255) NULL,
  `asset_code` VARCHAR(255) NULL,
  `category` VARCHAR(255) NULL,
  `serial_number` VARCHAR(255) NULL,
  `condition_status` VARCHAR(255) NULL,
  `purchase_date` DATE NULL,
  `purchase_cost` DECIMAL(14,2) NULL,
  `status` VARCHAR(255) NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_assets_organisation_id` (`organisation_id`),
  KEY `idx_assets_company_id` (`company_id`),
  KEY `idx_assets_branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `asset_assignments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `asset_id` BIGINT UNSIGNED NULL,
  `employee_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `assigned_date` DATE NULL,
  `return_date` DATE NULL,
  `condition_on_assign` VARCHAR(255) NULL,
  `condition_on_return` VARCHAR(255) NULL,
  `status` VARCHAR(255) NULL,
  `notes` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_asset_assignments_organisation_id` (`organisation_id`),
  KEY `idx_asset_assignments_asset_id` (`asset_id`),
  KEY `idx_asset_assignments_employee_id` (`employee_id`),
  KEY `idx_asset_assignments_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `type` VARCHAR(255) NULL,
  `title` VARCHAR(255) NULL,
  `body` TEXT NULL,
  `link` VARCHAR(255) NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `read_at` DATETIME NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_notifications_organisation_id` (`organisation_id`),
  KEY `idx_notifications_user_id` (`user_id`),
  KEY `idx_notifications_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `system_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organisation_id` BIGINT UNSIGNED NULL,
  `company_id` BIGINT UNSIGNED NULL,
  `setting_key` VARCHAR(255) NULL,
  `setting_value` TEXT NULL,
  `description` TEXT NULL,
  `created_at` DATETIME NULL NOT NULL,
  `updated_at` DATETIME NULL NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_system_settings_organisation_id` (`organisation_id`),
  KEY `idx_system_settings_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `companies` ADD CONSTRAINT `fk_companies_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `branches` ADD CONSTRAINT `fk_branches_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `branches` ADD CONSTRAINT `fk_branches_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `branches` ADD CONSTRAINT `fk_branches_manager_id` FOREIGN KEY (`manager_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `departments` ADD CONSTRAINT `fk_departments_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `departments` ADD CONSTRAINT `fk_departments_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `departments` ADD CONSTRAINT `fk_departments_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `departments` ADD CONSTRAINT `fk_departments_manager_id` FOREIGN KEY (`manager_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `positions` ADD CONSTRAINT `fk_positions_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `positions` ADD CONSTRAINT `fk_positions_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `positions` ADD CONSTRAINT `fk_positions_department_id` FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `users` ADD CONSTRAINT `fk_users_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `users` ADD CONSTRAINT `fk_users_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `roles` ADD CONSTRAINT `fk_roles_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `role_permissions` ADD CONSTRAINT `fk_role_permissions_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `role_permissions` ADD CONSTRAINT `fk_role_permissions_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `role_permissions` ADD CONSTRAINT `fk_role_permissions_permission_id` FOREIGN KEY (`permission_id`) REFERENCES `permissions`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `user_roles` ADD CONSTRAINT `fk_user_roles_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `user_roles` ADD CONSTRAINT `fk_user_roles_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `user_roles` ADD CONSTRAINT `fk_user_roles_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `user_company_access` ADD CONSTRAINT `fk_user_company_access_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `user_company_access` ADD CONSTRAINT `fk_user_company_access_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `user_company_access` ADD CONSTRAINT `fk_user_company_access_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `user_branch_access` ADD CONSTRAINT `fk_user_branch_access_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `user_branch_access` ADD CONSTRAINT `fk_user_branch_access_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `user_branch_access` ADD CONSTRAINT `fk_user_branch_access_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `user_sessions` ADD CONSTRAINT `fk_user_sessions_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `user_sessions` ADD CONSTRAINT `fk_user_sessions_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `password_resets` ADD CONSTRAINT `fk_password_resets_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `password_resets` ADD CONSTRAINT `fk_password_resets_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `activity_logs` ADD CONSTRAINT `fk_activity_logs_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `activity_logs` ADD CONSTRAINT `fk_activity_logs_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `activity_logs` ADD CONSTRAINT `fk_activity_logs_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `activity_logs` ADD CONSTRAINT `fk_activity_logs_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `login_attempts` ADD CONSTRAINT `fk_login_attempts_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employees` ADD CONSTRAINT `fk_employees_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employees` ADD CONSTRAINT `fk_employees_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employees` ADD CONSTRAINT `fk_employees_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employees` ADD CONSTRAINT `fk_employees_department_id` FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employees` ADD CONSTRAINT `fk_employees_position_id` FOREIGN KEY (`position_id`) REFERENCES `positions`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employees` ADD CONSTRAINT `fk_employees_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employees` ADD CONSTRAINT `fk_employees_reporting_manager_id` FOREIGN KEY (`reporting_manager_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_contacts` ADD CONSTRAINT `fk_employee_contacts_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_contacts` ADD CONSTRAINT `fk_employee_contacts_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_contacts` ADD CONSTRAINT `fk_employee_contacts_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_emergency_contacts` ADD CONSTRAINT `fk_employee_emergency_contacts_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_emergency_contacts` ADD CONSTRAINT `fk_employee_emergency_contacts_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_emergency_contacts` ADD CONSTRAINT `fk_employee_emergency_contacts_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_employment` ADD CONSTRAINT `fk_employee_employment_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_employment` ADD CONSTRAINT `fk_employee_employment_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_employment` ADD CONSTRAINT `fk_employee_employment_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_employment` ADD CONSTRAINT `fk_employee_employment_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_employment` ADD CONSTRAINT `fk_employee_employment_department_id` FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_employment` ADD CONSTRAINT `fk_employee_employment_position_id` FOREIGN KEY (`position_id`) REFERENCES `positions`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_documents` ADD CONSTRAINT `fk_employee_documents_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_documents` ADD CONSTRAINT `fk_employee_documents_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_documents` ADD CONSTRAINT `fk_employee_documents_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_documents` ADD CONSTRAINT `fk_employee_documents_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_document_versions` ADD CONSTRAINT `fk_employee_document_versions_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_document_versions` ADD CONSTRAINT `fk_employee_document_versions_document_id` FOREIGN KEY (`document_id`) REFERENCES `employee_documents`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_document_versions` ADD CONSTRAINT `fk_employee_document_versions_uploaded_by` FOREIGN KEY (`uploaded_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_records` ADD CONSTRAINT `fk_attendance_records_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_records` ADD CONSTRAINT `fk_attendance_records_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_records` ADD CONSTRAINT `fk_attendance_records_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_records` ADD CONSTRAINT `fk_attendance_records_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_records` ADD CONSTRAINT `fk_attendance_records_shift_id` FOREIGN KEY (`shift_id`) REFERENCES `shifts`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_breaks` ADD CONSTRAINT `fk_attendance_breaks_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_breaks` ADD CONSTRAINT `fk_attendance_breaks_attendance_id` FOREIGN KEY (`attendance_id`) REFERENCES `attendance_records`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_breaks` ADD CONSTRAINT `fk_attendance_breaks_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_breaks` ADD CONSTRAINT `fk_attendance_breaks_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_breaks` ADD CONSTRAINT `fk_attendance_breaks_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_breaks` ADD CONSTRAINT `fk_attendance_breaks_break_request_id` FOREIGN KEY (`break_request_id`) REFERENCES `break_requests`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_breaks` ADD CONSTRAINT `fk_attendance_breaks_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `break_requests` ADD CONSTRAINT `fk_break_requests_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `break_requests` ADD CONSTRAINT `fk_break_requests_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `break_requests` ADD CONSTRAINT `fk_break_requests_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `break_requests` ADD CONSTRAINT `fk_break_requests_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `break_requests` ADD CONSTRAINT `fk_break_requests_attendance_id` FOREIGN KEY (`attendance_id`) REFERENCES `attendance_records`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `break_requests` ADD CONSTRAINT `fk_break_requests_reviewed_by` FOREIGN KEY (`reviewed_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_adjustments` ADD CONSTRAINT `fk_attendance_adjustments_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_adjustments` ADD CONSTRAINT `fk_attendance_adjustments_attendance_id` FOREIGN KEY (`attendance_id`) REFERENCES `attendance_records`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_adjustments` ADD CONSTRAINT `fk_attendance_adjustments_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_adjustments` ADD CONSTRAINT `fk_attendance_adjustments_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_adjustments` ADD CONSTRAINT `fk_attendance_adjustments_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_adjustments` ADD CONSTRAINT `fk_attendance_adjustments_requested_by` FOREIGN KEY (`requested_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_adjustments` ADD CONSTRAINT `fk_attendance_adjustments_reviewed_by` FOREIGN KEY (`reviewed_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_approvals` ADD CONSTRAINT `fk_attendance_approvals_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_approvals` ADD CONSTRAINT `fk_attendance_approvals_attendance_id` FOREIGN KEY (`attendance_id`) REFERENCES `attendance_records`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_approvals` ADD CONSTRAINT `fk_attendance_approvals_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_approvals` ADD CONSTRAINT `fk_attendance_approvals_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `attendance_approvals` ADD CONSTRAINT `fk_attendance_approvals_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shift_templates` ADD CONSTRAINT `fk_shift_templates_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shift_templates` ADD CONSTRAINT `fk_shift_templates_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shift_templates` ADD CONSTRAINT `fk_shift_templates_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shifts` ADD CONSTRAINT `fk_shifts_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shifts` ADD CONSTRAINT `fk_shifts_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shifts` ADD CONSTRAINT `fk_shifts_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shifts` ADD CONSTRAINT `fk_shifts_department_id` FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shifts` ADD CONSTRAINT `fk_shifts_template_id` FOREIGN KEY (`template_id`) REFERENCES `shift_templates`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shift_assignments` ADD CONSTRAINT `fk_shift_assignments_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shift_assignments` ADD CONSTRAINT `fk_shift_assignments_shift_id` FOREIGN KEY (`shift_id`) REFERENCES `shifts`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shift_assignments` ADD CONSTRAINT `fk_shift_assignments_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shift_assignments` ADD CONSTRAINT `fk_shift_assignments_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shift_assignments` ADD CONSTRAINT `fk_shift_assignments_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shift_swap_requests` ADD CONSTRAINT `fk_shift_swap_requests_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shift_swap_requests` ADD CONSTRAINT `fk_shift_swap_requests_shift_assignment_id` FOREIGN KEY (`shift_assignment_id`) REFERENCES `shift_assignments`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shift_swap_requests` ADD CONSTRAINT `fk_shift_swap_requests_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shift_swap_requests` ADD CONSTRAINT `fk_shift_swap_requests_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shift_swap_requests` ADD CONSTRAINT `fk_shift_swap_requests_requested_with_employee_id` FOREIGN KEY (`requested_with_employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `shift_swap_requests` ADD CONSTRAINT `fk_shift_swap_requests_reviewed_by` FOREIGN KEY (`reviewed_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_availability` ADD CONSTRAINT `fk_employee_availability_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_availability` ADD CONSTRAINT `fk_employee_availability_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_availability` ADD CONSTRAINT `fk_employee_availability_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `salary_structures` ADD CONSTRAINT `fk_salary_structures_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `salary_structures` ADD CONSTRAINT `fk_salary_structures_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `salary_structures` ADD CONSTRAINT `fk_salary_structures_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `salary_structures` ADD CONSTRAINT `fk_salary_structures_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `salary_history` ADD CONSTRAINT `fk_salary_history_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `salary_history` ADD CONSTRAINT `fk_salary_history_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `salary_history` ADD CONSTRAINT `fk_salary_history_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `salary_history` ADD CONSTRAINT `fk_salary_history_changed_by` FOREIGN KEY (`changed_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_periods` ADD CONSTRAINT `fk_payroll_periods_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_periods` ADD CONSTRAINT `fk_payroll_periods_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_runs` ADD CONSTRAINT `fk_payroll_runs_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_runs` ADD CONSTRAINT `fk_payroll_runs_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_runs` ADD CONSTRAINT `fk_payroll_runs_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_runs` ADD CONSTRAINT `fk_payroll_runs_period_id` FOREIGN KEY (`period_id`) REFERENCES `payroll_periods`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_runs` ADD CONSTRAINT `fk_payroll_runs_generated_by` FOREIGN KEY (`generated_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_runs` ADD CONSTRAINT `fk_payroll_runs_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_items` ADD CONSTRAINT `fk_payroll_items_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_items` ADD CONSTRAINT `fk_payroll_items_run_id` FOREIGN KEY (`run_id`) REFERENCES `payroll_runs`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_items` ADD CONSTRAINT `fk_payroll_items_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_items` ADD CONSTRAINT `fk_payroll_items_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_items` ADD CONSTRAINT `fk_payroll_items_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payslips` ADD CONSTRAINT `fk_payslips_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payslips` ADD CONSTRAINT `fk_payslips_payroll_item_id` FOREIGN KEY (`payroll_item_id`) REFERENCES `payroll_items`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payslips` ADD CONSTRAINT `fk_payslips_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payslips` ADD CONSTRAINT `fk_payslips_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payslips` ADD CONSTRAINT `fk_payslips_period_id` FOREIGN KEY (`period_id`) REFERENCES `payroll_periods`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_payments` ADD CONSTRAINT `fk_payroll_payments_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_payments` ADD CONSTRAINT `fk_payroll_payments_payroll_item_id` FOREIGN KEY (`payroll_item_id`) REFERENCES `payroll_items`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_payments` ADD CONSTRAINT `fk_payroll_payments_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `payroll_payments` ADD CONSTRAINT `fk_payroll_payments_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_types` ADD CONSTRAINT `fk_leave_types_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_types` ADD CONSTRAINT `fk_leave_types_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_policies` ADD CONSTRAINT `fk_leave_policies_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_policies` ADD CONSTRAINT `fk_leave_policies_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_policies` ADD CONSTRAINT `fk_leave_policies_leave_type_id` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_balances` ADD CONSTRAINT `fk_leave_balances_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_balances` ADD CONSTRAINT `fk_leave_balances_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_balances` ADD CONSTRAINT `fk_leave_balances_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_balances` ADD CONSTRAINT `fk_leave_balances_leave_type_id` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_requests` ADD CONSTRAINT `fk_leave_requests_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_requests` ADD CONSTRAINT `fk_leave_requests_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_requests` ADD CONSTRAINT `fk_leave_requests_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_requests` ADD CONSTRAINT `fk_leave_requests_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_requests` ADD CONSTRAINT `fk_leave_requests_leave_type_id` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_requests` ADD CONSTRAINT `fk_leave_requests_reviewed_by` FOREIGN KEY (`reviewed_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_approvals` ADD CONSTRAINT `fk_leave_approvals_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_approvals` ADD CONSTRAINT `fk_leave_approvals_leave_request_id` FOREIGN KEY (`leave_request_id`) REFERENCES `leave_requests`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_approvals` ADD CONSTRAINT `fk_leave_approvals_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_approvals` ADD CONSTRAINT `fk_leave_approvals_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `leave_approvals` ADD CONSTRAINT `fk_leave_approvals_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `job_vacancies` ADD CONSTRAINT `fk_job_vacancies_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `job_vacancies` ADD CONSTRAINT `fk_job_vacancies_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `job_vacancies` ADD CONSTRAINT `fk_job_vacancies_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `job_vacancies` ADD CONSTRAINT `fk_job_vacancies_department_id` FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `job_vacancies` ADD CONSTRAINT `fk_job_vacancies_position_id` FOREIGN KEY (`position_id`) REFERENCES `positions`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `candidates` ADD CONSTRAINT `fk_candidates_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `candidates` ADD CONSTRAINT `fk_candidates_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `job_applications` ADD CONSTRAINT `fk_job_applications_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `job_applications` ADD CONSTRAINT `fk_job_applications_vacancy_id` FOREIGN KEY (`vacancy_id`) REFERENCES `job_vacancies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `job_applications` ADD CONSTRAINT `fk_job_applications_candidate_id` FOREIGN KEY (`candidate_id`) REFERENCES `candidates`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `job_applications` ADD CONSTRAINT `fk_job_applications_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `interviews` ADD CONSTRAINT `fk_interviews_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `interviews` ADD CONSTRAINT `fk_interviews_application_id` FOREIGN KEY (`application_id`) REFERENCES `job_applications`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `interviews` ADD CONSTRAINT `fk_interviews_candidate_id` FOREIGN KEY (`candidate_id`) REFERENCES `candidates`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `interviews` ADD CONSTRAINT `fk_interviews_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `interviews` ADD CONSTRAINT `fk_interviews_interviewer_id` FOREIGN KEY (`interviewer_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `candidate_documents` ADD CONSTRAINT `fk_candidate_documents_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `candidate_documents` ADD CONSTRAINT `fk_candidate_documents_candidate_id` FOREIGN KEY (`candidate_id`) REFERENCES `candidates`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `candidate_documents` ADD CONSTRAINT `fk_candidate_documents_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `onboarding_tasks` ADD CONSTRAINT `fk_onboarding_tasks_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `onboarding_tasks` ADD CONSTRAINT `fk_onboarding_tasks_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `onboarding_tasks` ADD CONSTRAINT `fk_onboarding_tasks_candidate_id` FOREIGN KEY (`candidate_id`) REFERENCES `candidates`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `onboarding_tasks` ADD CONSTRAINT `fk_onboarding_tasks_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `onboarding_tasks` ADD CONSTRAINT `fk_onboarding_tasks_assigned_to` FOREIGN KEY (`assigned_to`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `performance_reviews` ADD CONSTRAINT `fk_performance_reviews_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `performance_reviews` ADD CONSTRAINT `fk_performance_reviews_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `performance_reviews` ADD CONSTRAINT `fk_performance_reviews_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `performance_reviews` ADD CONSTRAINT `fk_performance_reviews_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `performance_reviews` ADD CONSTRAINT `fk_performance_reviews_reviewer_id` FOREIGN KEY (`reviewer_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `disciplinary_records` ADD CONSTRAINT `fk_disciplinary_records_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `disciplinary_records` ADD CONSTRAINT `fk_disciplinary_records_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `disciplinary_records` ADD CONSTRAINT `fk_disciplinary_records_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `disciplinary_records` ADD CONSTRAINT `fk_disciplinary_records_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `disciplinary_records` ADD CONSTRAINT `fk_disciplinary_records_issued_by` FOREIGN KEY (`issued_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `grievance_records` ADD CONSTRAINT `fk_grievance_records_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `grievance_records` ADD CONSTRAINT `fk_grievance_records_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `grievance_records` ADD CONSTRAINT `fk_grievance_records_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `grievance_records` ADD CONSTRAINT `fk_grievance_records_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `grievance_records` ADD CONSTRAINT `fk_grievance_records_handled_by` FOREIGN KEY (`handled_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `policies` ADD CONSTRAINT `fk_policies_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `policies` ADD CONSTRAINT `fk_policies_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `training_courses` ADD CONSTRAINT `fk_training_courses_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `training_courses` ADD CONSTRAINT `fk_training_courses_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_training` ADD CONSTRAINT `fk_employee_training_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_training` ADD CONSTRAINT `fk_employee_training_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_training` ADD CONSTRAINT `fk_employee_training_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_training` ADD CONSTRAINT `fk_employee_training_course_id` FOREIGN KEY (`course_id`) REFERENCES `training_courses`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `clients` ADD CONSTRAINT `fk_clients_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `clients` ADD CONSTRAINT `fk_clients_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `client_contacts` ADD CONSTRAINT `fk_client_contacts_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `client_contacts` ADD CONSTRAINT `fk_client_contacts_client_id` FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `client_contacts` ADD CONSTRAINT `fk_client_contacts_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `workplaces` ADD CONSTRAINT `fk_workplaces_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `workplaces` ADD CONSTRAINT `fk_workplaces_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `workplaces` ADD CONSTRAINT `fk_workplaces_client_id` FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `workplaces` ADD CONSTRAINT `fk_workplaces_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `workplaces` ADD CONSTRAINT `fk_workplaces_site_manager_id` FOREIGN KEY (`site_manager_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `client_contracts` ADD CONSTRAINT `fk_client_contracts_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `client_contracts` ADD CONSTRAINT `fk_client_contracts_client_id` FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `client_contracts` ADD CONSTRAINT `fk_client_contracts_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `client_contracts` ADD CONSTRAINT `fk_client_contracts_workplace_id` FOREIGN KEY (`workplace_id`) REFERENCES `workplaces`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_allocations` ADD CONSTRAINT `fk_employee_allocations_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_allocations` ADD CONSTRAINT `fk_employee_allocations_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_allocations` ADD CONSTRAINT `fk_employee_allocations_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_allocations` ADD CONSTRAINT `fk_employee_allocations_workplace_id` FOREIGN KEY (`workplace_id`) REFERENCES `workplaces`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `employee_allocations` ADD CONSTRAINT `fk_employee_allocations_client_id` FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `tasks` ADD CONSTRAINT `fk_tasks_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `tasks` ADD CONSTRAINT `fk_tasks_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `tasks` ADD CONSTRAINT `fk_tasks_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `tasks` ADD CONSTRAINT `fk_tasks_created_by` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `tasks` ADD CONSTRAINT `fk_tasks_assigned_employee_id` FOREIGN KEY (`assigned_employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `task_assignments` ADD CONSTRAINT `fk_task_assignments_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `task_assignments` ADD CONSTRAINT `fk_task_assignments_task_id` FOREIGN KEY (`task_id`) REFERENCES `tasks`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `task_assignments` ADD CONSTRAINT `fk_task_assignments_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `task_assignments` ADD CONSTRAINT `fk_task_assignments_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `task_assignments` ADD CONSTRAINT `fk_task_assignments_assigned_by` FOREIGN KEY (`assigned_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `messages` ADD CONSTRAINT `fk_messages_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `messages` ADD CONSTRAINT `fk_messages_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `messages` ADD CONSTRAINT `fk_messages_sender_id` FOREIGN KEY (`sender_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `messages` ADD CONSTRAINT `fk_messages_recipient_id` FOREIGN KEY (`recipient_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `announcements` ADD CONSTRAINT `fk_announcements_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `announcements` ADD CONSTRAINT `fk_announcements_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `announcements` ADD CONSTRAINT `fk_announcements_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `announcements` ADD CONSTRAINT `fk_announcements_department_id` FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `announcements` ADD CONSTRAINT `fk_announcements_created_by` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `expenses` ADD CONSTRAINT `fk_expenses_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `expenses` ADD CONSTRAINT `fk_expenses_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `expenses` ADD CONSTRAINT `fk_expenses_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `expenses` ADD CONSTRAINT `fk_expenses_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `expenses` ADD CONSTRAINT `fk_expenses_category_id` FOREIGN KEY (`category_id`) REFERENCES `expense_categories`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `expenses` ADD CONSTRAINT `fk_expenses_reviewed_by` FOREIGN KEY (`reviewed_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `expense_categories` ADD CONSTRAINT `fk_expense_categories_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `expense_categories` ADD CONSTRAINT `fk_expense_categories_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `expense_approvals` ADD CONSTRAINT `fk_expense_approvals_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `expense_approvals` ADD CONSTRAINT `fk_expense_approvals_expense_id` FOREIGN KEY (`expense_id`) REFERENCES `expenses`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `expense_approvals` ADD CONSTRAINT `fk_expense_approvals_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `expense_approvals` ADD CONSTRAINT `fk_expense_approvals_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `expense_approvals` ADD CONSTRAINT `fk_expense_approvals_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `assets` ADD CONSTRAINT `fk_assets_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `assets` ADD CONSTRAINT `fk_assets_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `assets` ADD CONSTRAINT `fk_assets_branch_id` FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `asset_assignments` ADD CONSTRAINT `fk_asset_assignments_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `asset_assignments` ADD CONSTRAINT `fk_asset_assignments_asset_id` FOREIGN KEY (`asset_id`) REFERENCES `assets`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `asset_assignments` ADD CONSTRAINT `fk_asset_assignments_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `asset_assignments` ADD CONSTRAINT `fk_asset_assignments_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `notifications` ADD CONSTRAINT `fk_notifications_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `notifications` ADD CONSTRAINT `fk_notifications_user_id` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `notifications` ADD CONSTRAINT `fk_notifications_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `system_settings` ADD CONSTRAINT `fk_system_settings_organisation_id` FOREIGN KEY (`organisation_id`) REFERENCES `organisations`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE `system_settings` ADD CONSTRAINT `fk_system_settings_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE SET NULL ON UPDATE CASCADE;

SET FOREIGN_KEY_CHECKS=1;
