# Small Clinic Module Expansion Plan

## Implementation approach

Extend the existing PHP MVC application additively. Existing authentication, original tables, controllers, routes, and views stay in place. New actions live in `controller/modules.php`, new pages are added to the existing `views` tree, and `main.php` maps the new page names. Existing actions continue to be handled by `controller/controller.php`.

The database changes are safe migrations: `001_professional_modules.sql` remains intact and `002_operational_modules.sql` adds the operational tables for diagnoses, treatment notes, follow-ups, reminders, and staff-facing workflows. No existing table is dropped, renamed, or deleted. The enhanced README documents migration order and backup use.

## Project structure

- `controller/controller.php`: existing authentication and CRUD actions; preserved.
- `controller/modules.php`: additive role-protected actions for schedules, medical history, diagnoses, notes, reviews, follow-ups, payments, settings, notifications, and backup downloads.
- `controller/helpers.php`: shared escaping, authorization, notifications, reminders, and activity logging helpers.
- `views/main.php`: Bootstrap shell, responsive role navigation, route map, and notification badge.
- `views/patient/`: medical history/download, reviews, and existing patient workflows.
- `views/doctor/`: availability, calendar, patient history, diagnosis, notes, prescription, and follow-up workflows.
- `views/admin/`: revenue, reports, staff, settings, activity logs, notification management, and backup management.
- `database/migrations/002_operational_modules.sql`: additive tables required by the new workflows.
- `assets/css/clinic.css`: existing visual language plus Bootstrap-compatible dashboard, table, form, and responsive refinements.

## Design direction

Three possible styles were considered: **Clinical Calm / 0.06**, **Editorial Wellness / 0.07**, and **Dark Command Center / 0.05**. The selected direction is **Clinical Calm**.

- **Design Movement:** modern healthcare SaaS with calm editorial spacing and confident operational cards.
- **Core Principles:** clear hierarchy, low-friction actions, trustworthy data density, and mobile-safe layouts.
- **Color Philosophy:** keep the existing deep navy for trust, teal for care/action, mint for positive states, and soft slate backgrounds for calm separation.
- **Layout Paradigm:** a responsive app shell with a compact top navigation and asymmetric content cards rather than a generic centered grid.
- **Signature Elements:** teal status accents, pill-shaped portal labels, and medical timeline cards.
- **Interaction Philosophy:** every workflow exposes a clear primary action, visible status, and safe back path.
- **Animation:** restrained hover lift and fade-in only; no distracting motion in clinical workflows.
- **Typography System:** existing Inter/Poppins-style system stack, strong navy headings, compact uppercase eyebrow labels, and readable table text.
- **Brand Essence:** dependable connected care for patients, doctors, and clinic operators; **calm, capable, human**.
- **Brand Voice:** “Care stays connected.” and “Make the next clinical step clear.”
- **Wordmark & Logo:** retain the existing plus-mark medical symbol and Small Clinic wordmark so the original identity remains recognizable.
- **Signature Brand Color:** PDA Teal `#0d9488`.

## Feature behavior

Patient pages cover medical history, CSV medical record downloads, due/upcoming appointment reminders, doctor reviews with 1–5 ratings for completed visits, and a personal notification center. Doctor pages cover weekly availability, appointment calendar, patient history, diagnoses, treatment notes, digital prescriptions through the existing prescription flow, and follow-up scheduling. Admin pages cover payment-backed revenue summaries, operational reports, staff directory, clinic settings, activity logs, notification broadcast/cleanup, and SQL backup download.

## Runtime and compatibility

The project remains a PHP/PDO/MySQL application. Bootstrap 5 and Bootstrap Icons are loaded from CDN in the existing layout while current custom classes remain supported. The migration is required before opening new data pages. Existing URLs and original tables remain unchanged.
