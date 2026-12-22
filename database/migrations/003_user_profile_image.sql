-- Add shared profile image storage for patient, doctor and admin accounts.
-- Safe to run once; if profile_image already exists in users, skip this ALTER.
ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) NULL AFTER email;
