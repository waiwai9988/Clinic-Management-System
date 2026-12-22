Small Clinic Management System - MVC Structure
================================================

Project folder: smallclinic
Database name: smallclinic
SQL import file: database/smallclinic.sql

Only two roles can log in: Admin and Patient.

Admin workflow:
- Manage patient accounts and doctor information.
- Store each doctor's phone number.
- Review patient booking requests.
- Call the doctor to check the requested time.
- Update the appointment to Confirmed or Cancelled.

Patient workflow:
- Register and log in.
- View the doctor list.
- Submit a preferred appointment date and time.
- View the booking status.

Doctors do not log in and have no portal. Doctor records remain in the database for patient selection and admin phone contact. The doctor-linked users row is internal only and has no usable credentials.

Main code locations:
- controller/controller.php: authentication, booking, admin and patient actions.
- controller/modules.php: supporting modules.
- views/main.php: main layout and navigation.
- views/login.php: public pages and the Admin/Patient login choices.
- model/database.php: MySQL connection settings.
- database/smallclinic.sql: database schema.

Installation:
1. Extract smallclinic into htdocs.
2. Start Apache and MySQL.
3. Import database/smallclinic.sql in phpMyAdmin.
4. Check model/database.php for MySQL connection settings.
5. If the database was created before this update, run database/migrations/003_user_profile_image.sql once in phpMyAdmin (it adds users.profile_image required by the profile page). If the column already exists, do not run it again.
6. Open http://localhost/smallclinic/ and create the first Admin account.
