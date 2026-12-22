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
SET @pda_review_index_exists := (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'reviews' AND INDEX_NAME = 'uq_reviews_appointment_patient'
);
SET @pda_review_duplicates := (
    SELECT COUNT(*) FROM (
        SELECT appointment_id, patient_id FROM reviews
        WHERE appointment_id IS NOT NULL
        GROUP BY appointment_id, patient_id HAVING COUNT(*) > 1
    ) AS duplicate_reviews
);
SET @pda_review_sql := IF(@pda_review_index_exists = 0 AND @pda_review_duplicates = 0,
    'ALTER TABLE reviews ADD UNIQUE KEY uq_reviews_appointment_patient (appointment_id, patient_id)',
    'SELECT 1');
PREPARE pda_review_stmt FROM @pda_review_sql;
EXECUTE pda_review_stmt;
DEALLOCATE PREPARE pda_review_stmt;

-- Add a reference code to existing payment records when the column is absent.
SET @pda_payment_ref_exists := (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'payments' AND COLUMN_NAME = 'reference_code'
);
SET @pda_payment_ref_sql := IF(@pda_payment_ref_exists = 0,
    'ALTER TABLE payments ADD COLUMN reference_code VARCHAR(120) NULL AFTER payment_status',
    'SELECT 1');
PREPARE pda_payment_ref_stmt FROM @pda_payment_ref_sql;
EXECUTE pda_payment_ref_stmt;
DEALLOCATE PREPARE pda_payment_ref_stmt;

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
