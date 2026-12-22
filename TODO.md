# Small Clinic Delivery TODO

## Patient module

- [ ] Medical History: a signed-in patient can view dated medical records with doctor, diagnosis, allergies, blood group, and notes.
- [ ] Medical Record Download: each patient-owned medical record can be downloaded as a CSV file without exposing another patient's data.
- [ ] Appointment Reminder: upcoming appointments create reminder records and due reminders appear in the patient's notification center.
- [ ] Doctor Review & Rating: a patient can rate a completed appointment from 1 to 5 and leave optional feedback; duplicate reviews for the same appointment are prevented.
- [ ] Notification Center: a patient can see unread/read notifications and mark an item or all items as read.

## Doctor module

- [ ] Doctor Availability / Schedule: a doctor can add and remove active weekly availability windows.
- [ ] Patient Medical History: a doctor can open the history of a patient connected through an appointment.
- [ ] Diagnosis Management: a doctor can record diagnosis entries against a patient/appointment.
- [ ] Treatment Notes: a doctor can save dated clinical treatment notes.
- [ ] Digital Prescription: the existing prescription workflow remains available and is linked from the new patient-history flow.
- [ ] Appointment Calendar: a doctor can review upcoming appointments in date/time order with patient and status.
- [ ] Patient Follow-up Management: a doctor can schedule follow-up dates and notes and notify the patient.

## Admin module

- [ ] Revenue Dashboard: an admin can record payment status/amount for appointments and see paid, pending, refunded, and total revenue summaries.
- [ ] Reports & Analytics: an admin can see appointment status, monthly volume, doctor workload, patient count, and prescription/record counts.
- [ ] Staff Management: an admin can review the admin/doctor staff directory and reach doctor management tools.
- [ ] System Settings: an admin can update clinic name, contact details, address, and opening hours.
- [ ] Activity Logs: important module actions are logged with actor, action, entity, and timestamp.
- [ ] Notification Management: an admin can broadcast a notification to a role/user and delete notifications.
- [ ] Backup Management: an admin can download a SQL snapshot of original and enhancement tables; the project documentation preserves migration order.

## Compatibility and design

- [ ] Existing authentication, dashboards, CRUD pages, and routes remain available.
- [ ] Bootstrap 5/Icons provide responsive navigation, cards, badges, forms, tables, and mobile layout improvements while retaining existing clinic styling.
- [ ] Database additions are additive and safe to run after the existing migrations.
