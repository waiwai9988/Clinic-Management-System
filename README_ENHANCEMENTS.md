# Small Clinic - Admin and Patient Edition

This package is configured for a small-clinic workflow with only two login roles: **Admin** and **Patient**.

## Workflow

- Patients register, log in, choose a doctor, and submit a preferred appointment date and time.
- Every new booking is saved with `pending` status.
- Admin reviews the booking, uses the doctor's saved phone number to call and check availability, then updates the booking to `confirmed` or `cancelled`.
- Patients can sign in to view their booking status.
- Doctors do not have a login page, credentials, dashboard, or portal.

## Doctor records

The `doctors` table remains necessary because patients select a doctor when booking and appointments store a `doctor_id`. When Admin adds a doctor, the application creates an internal linked `users` row to preserve the current database relationship. It uses an internal-only email and a random password; these are never shown to users. Authentication accepts only `admin` and `patient` roles.

## Database

- Database name: `smallclinic`
- Import file: `database/smallclinic.sql`
- MySQL connection settings: `model/database.php`

## Setup

1. Extract the `smallclinic` folder into `htdocs`.
2. Start Apache and MySQL.
3. Import `database/smallclinic.sql` in phpMyAdmin.
4. Check `model/database.php` for the correct MySQL host, port, username, and password.
5. Open `http://localhost/smallclinic/`.
6. Create the first Admin account from the Admin Portal setup link.
7. Log in as Admin, create clinic departments, then add doctors with their phone numbers.
8. Patients can now register and submit booking requests.

## Important

A patient's selected date/time is a request, not a confirmed slot. Admin must call the doctor before changing the booking status to `confirmed`.
