SMALL CLINIC MANAGEMENT SYSTEM
================================
Project folder: smallclinic
Database name: smallclinic
SQL import file: database/smallclinic.sql

This version has ONLY TWO LOGIN ROLES: ADMIN and PATIENT.

PATIENT
- Register and log in
- View doctor information
- Submit an appointment booking request
- View booking status

ADMIN
- Log in and manage patients
- Add/edit doctor information and phone numbers
- View patient booking requests
- Call the selected doctor using the saved phone number
- Confirm or cancel the booking and update its status

DOCTOR
- No login page, account credentials, dashboard, or system access.
- Doctor details remain in the database so patients can choose a doctor and the admin can call them.
- A booking is initially Pending. The admin calls the doctor to check availability, then updates the status.

INSTALLATION
1. Extract this folder into htdocs.
2. Start Apache and MySQL.
3. Import database/smallclinic.sql in phpMyAdmin. It creates the smallclinic database.
4. Check model/database.php for MySQL connection settings.
5. Open http://localhost/smallclinic/
6. Choose Admin Portal and use the first-admin setup link to create the admin account.

Implementation note: the existing schema links doctor profiles to an internal users row. When the admin adds a doctor, the system creates an inaccessible internal row with a random password and internal-only email. Doctor authentication is blocked; no doctor credentials are shown or provided.
