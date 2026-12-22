-- Small Clinic: Admin-managed weekly doctor schedules
-- Run this only if doctor_schedules does not already exist.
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
