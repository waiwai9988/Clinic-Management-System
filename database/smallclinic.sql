-- Small Clinic original database schema
-- Database schema for the Small Clinic Admin + Patient workflow.
-- Doctor profiles remain as records for patient booking and admin phone contact.
-- This file contains no patient, doctor, login, appointment, or prescription data.
-- Safe import behavior: CREATE DATABASE/TABLE IF NOT EXISTS only; no DROP, DELETE, or ALTER.

CREATE DATABASE IF NOT EXISTS `smallclinic`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `smallclinic`;

-- 1. users
CREATE TABLE IF NOT EXISTS `users` (
    `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(120) NOT NULL,
    `email` VARCHAR(190) NOT NULL,
    `profile_image` VARCHAR(255) NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin','doctor','patient') NOT NULL DEFAULT 'patient',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`user_id`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. departments
CREATE TABLE IF NOT EXISTS `departments` (
    `department_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `department_name` VARCHAR(120) NOT NULL,
    `description` TEXT NULL,
    PRIMARY KEY (`department_id`),
    UNIQUE KEY `uq_departments_name` (`department_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. patients
CREATE TABLE IF NOT EXISTS `patients` (
    `patient_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `gender` VARCHAR(20) NULL,
    `date_of_birth` DATE NULL,
    `phone` VARCHAR(30) NULL,
    `address` VARCHAR(255) NULL,
    `profile_image` VARCHAR(255) NULL,
    PRIMARY KEY (`patient_id`),
    UNIQUE KEY `uq_patients_user` (`user_id`),
    KEY `idx_patients_phone` (`phone`),
    CONSTRAINT `fk_patients_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. doctors
CREATE TABLE IF NOT EXISTS `doctors` (
    `doctor_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `department_id` INT UNSIGNED NOT NULL,
    `specialization` VARCHAR(150) NULL,
    `phone` VARCHAR(30) NULL,
    `experience` INT UNSIGNED NOT NULL DEFAULT 0,
    `profile_image` VARCHAR(255) NULL,
    PRIMARY KEY (`doctor_id`),
    UNIQUE KEY `uq_doctors_user` (`user_id`),
    KEY `idx_doctors_department` (`department_id`),
    CONSTRAINT `fk_doctors_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `fk_doctors_department`
        FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. appointments
CREATE TABLE IF NOT EXISTS `appointments` (
    `appointment_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `patient_id` INT UNSIGNED NOT NULL,
    `doctor_id` INT UNSIGNED NOT NULL,
    `appointment_date` DATE NOT NULL,
    `appointment_time` TIME NOT NULL,
    `reason` TEXT NULL,
    `status` ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`appointment_id`),
    KEY `idx_appointments_patient` (`patient_id`),
    KEY `idx_appointments_doctor_date` (`doctor_id`, `appointment_date`, `appointment_time`),
    KEY `idx_appointments_status` (`status`),
    CONSTRAINT `fk_appointments_patient`
        FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `fk_appointments_doctor`
        FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. prescriptions
CREATE TABLE IF NOT EXISTS `prescriptions` (
    `prescription_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `appointment_id` INT UNSIGNED NOT NULL,
    `doctor_id` INT UNSIGNED NOT NULL,
    `patient_id` INT UNSIGNED NOT NULL,
    `medicine` VARCHAR(255) NOT NULL,
    `dosage` VARCHAR(255) NULL,
    `instructions` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`prescription_id`),
    KEY `idx_prescriptions_appointment` (`appointment_id`),
    KEY `idx_prescriptions_doctor` (`doctor_id`),
    KEY `idx_prescriptions_patient` (`patient_id`),
    CONSTRAINT `fk_prescriptions_appointment`
        FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `fk_prescriptions_doctor`
        FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `fk_prescriptions_patient`
        FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Quick verification after import:
-- SHOW TABLES;
-- DESCRIBE users;
-- DESCRIBE departments;
-- DESCRIBE doctors;
-- DESCRIBE patients;
-- DESCRIBE appointments;
-- DESCRIBE prescriptions;


-- Enhancement migration 001
-- Small Clinic additive migration
-- Safe to run against the existing `smallclinic` database. It only creates new tables.
-- Existing tables and data are intentionally untouched.

CREATE TABLE IF NOT EXISTS doctor_schedules (
    schedule_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    doctor_id INT NOT NULL,
    day_of_week TINYINT UNSIGNED NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_schedule_doctor_day (doctor_id, day_of_week, is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS notifications (
    notification_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(160) NOT NULL,
    message TEXT NOT NULL,
    type VARCHAR(40) NOT NULL DEFAULT 'general',
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_notifications_user (user_id, is_read, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS medical_records (
    record_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NULL,
    appointment_id INT NULL,
    diagnosis TEXT NULL,
    allergies TEXT NULL,
    blood_group VARCHAR(8) NULL,
    notes TEXT NULL,
    document_path VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_records_patient (patient_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS payments (
    payment_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    patient_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    currency CHAR(3) NOT NULL DEFAULT 'MMK',
    payment_status ENUM('unpaid','pending','paid','refunded') NOT NULL DEFAULT 'unpaid',
    reference_code VARCHAR(120) NULL,
    paid_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_payments_patient (patient_id, created_at),
    INDEX idx_payments_appointment (appointment_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reviews (
    review_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    doctor_id INT NOT NULL,
    patient_id INT NOT NULL,
    appointment_id INT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    review_text TEXT NULL,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_reviews_appointment_patient (appointment_id, patient_id),
    INDEX idx_reviews_doctor (doctor_id, is_published, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS activity_logs (
    log_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(120) NOT NULL,
    entity_type VARCHAR(60) NULL,
    entity_id BIGINT NULL,
    details TEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_activity_user (user_id, created_at),
    INDEX idx_activity_entity (entity_type, entity_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS clinic_settings (
    setting_key VARCHAR(80) PRIMARY KEY,
    setting_value TEXT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO clinic_settings (setting_key, setting_value) VALUES
('clinic_name', 'Small Clinic'),
('clinic_phone', ''),
('clinic_email', ''),
('clinic_address', ''),
('opening_hours', 'Monday - Saturday, 09:00 - 17:00');


-- Enhancement migration 002
-- Small Clinic operational modules migration
-- Run after pda_original_schema.sql and 001_professional_modules.sql.
-- Additive only: no DROP, DELETE, rename, or destructive ALTER statements.

CREATE TABLE IF NOT EXISTS appointment_reminders (
    reminder_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    remind_at DATETIME NOT NULL,
    sent_at DATETIME NULL,
    status ENUM('pending','sent','cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_reminders_appointment (appointment_id),
    KEY idx_reminders_due (user_id, status, sent_at, remind_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS diagnoses (
    diagnosis_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id INT UNSIGNED NOT NULL,
    doctor_id INT UNSIGNED NOT NULL,
    appointment_id INT UNSIGNED NULL,
    diagnosis_code VARCHAR(50) NULL,
    diagnosis VARCHAR(255) NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_diagnoses_patient (patient_id, created_at),
    KEY idx_diagnoses_doctor (doctor_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS treatment_notes (
    treatment_note_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id INT UNSIGNED NOT NULL,
    doctor_id INT UNSIGNED NOT NULL,
    appointment_id INT UNSIGNED NULL,
    note TEXT NOT NULL,
    follow_up_date DATE NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_treatment_patient (patient_id, created_at),
    KEY idx_treatment_doctor (doctor_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS follow_ups (
    follow_up_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id INT UNSIGNED NOT NULL,
    doctor_id INT UNSIGNED NOT NULL,
    appointment_id INT UNSIGNED NULL,
    follow_up_date DATE NOT NULL,
    notes TEXT NULL,
    status ENUM('scheduled','completed','cancelled') NOT NULL DEFAULT 'scheduled',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_followups_patient (patient_id, follow_up_date),
    KEY idx_followups_doctor (doctor_id, follow_up_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Enforce one review per appointment when the existing data has no duplicates.
-- If legacy duplicates exist, the migration leaves them intact for manual cleanup.
SET @smallclinic_review_index_exists := (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'reviews' AND INDEX_NAME = 'uq_reviews_appointment_patient'
);
SET @smallclinic_review_duplicates := (
    SELECT COUNT(*) FROM (
        SELECT appointment_id, patient_id FROM reviews
        WHERE appointment_id IS NOT NULL
        GROUP BY appointment_id, patient_id HAVING COUNT(*) > 1
    ) AS duplicate_reviews
);
SET @smallclinic_review_sql := IF(@smallclinic_review_index_exists = 0 AND @smallclinic_review_duplicates = 0,
    'ALTER TABLE reviews ADD UNIQUE KEY uq_reviews_appointment_patient (appointment_id, patient_id)',
    'SELECT 1');
PREPARE smallclinic_review_stmt FROM @smallclinic_review_sql;
EXECUTE smallclinic_review_stmt;
DEALLOCATE PREPARE smallclinic_review_stmt;

-- Add a reference code to existing payment records when the column is absent.
SET @smallclinic_payment_ref_exists := (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'payments' AND COLUMN_NAME = 'reference_code'
);
SET @smallclinic_payment_ref_sql := IF(@smallclinic_payment_ref_exists = 0,
    'ALTER TABLE payments ADD COLUMN reference_code VARCHAR(120) NULL AFTER payment_status',
    'SELECT 1');
PREPARE smallclinic_payment_ref_stmt FROM @smallclinic_payment_ref_sql;
EXECUTE smallclinic_payment_ref_stmt;
DEALLOCATE PREPARE smallclinic_payment_ref_stmt;

INSERT IGNORE INTO clinic_settings(setting_key, setting_value) VALUES
('clinic_name', 'Small Clinic'),
('clinic_phone', ''),
('clinic_email', ''),
('clinic_address', ''),
('opening_hours', 'Monday - Saturday, 09:00 - 17:00');

-- Verification examples:
-- SHOW TABLES;
-- SELECT * FROM appointment_reminders;
-- SELECT * FROM diagnoses;
-- SELECT * FROM treatment_notes;
-- SELECT * FROM follow_ups;

-- Enhancement migration 003: run only if users.profile_image does not exist.
-- ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) NULL AFTER email;
