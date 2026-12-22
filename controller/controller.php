<?php
require_once __DIR__ . '/../model/config.php';
require_once __DIR__ . '/helpers.php';
require __DIR__ . '/rout.php';
if ($page === 'setup_admin') {
    $count = (int) $conn->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
    if ($count) {header('Location: index.php?page=login&role=admin');exit;}
    if (isset($_POST['create_admin'])) {$name = trim($_POST['name'] ?? '');
        $email                           = strtolower(trim($_POST['email'] ?? ''));
        $pass                               = $_POST['password'] ?? '';
        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
            $error = 'Name, valid email and password (8+ characters) are required.';
        } else { $q = $conn->prepare("INSERT INTO users(name,email,password,role,created_at) VALUES(?,?,?,'admin',NOW())");
            $q->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            go('login&role=admin');}}
}
if ($page === 'register' && isset($_POST['register'])) {
    $name  = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';
    if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
        $error = 'Please enter name, valid email and password with at least 8 characters.';
    } else {try {
        $conn->beginTransaction();
        $q = $conn->prepare("INSERT INTO users(name,email,password,role,created_at) VALUES(?,?,?,'patient',NOW())");
        $q->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
        $uid = (int) $conn->lastInsertId();
        $q   = $conn->prepare('INSERT INTO patients(user_id) VALUES(?)');
        $q->execute([$uid]);
        $conn->commit();
        go('login&role=patient&registered=1');
    } catch (Throwable $e) {if ($conn->inTransaction()) {
        $conn->rollBack();
    }

        $error = 'Registration failed. This email may already be used.';}}
}
if ($page === 'login' && isset($_POST['login'])) {
    $role  = $_POST['role'] ?? 'patient';
    if (!in_array($role, ['patient', 'admin'], true)) { $role = 'patient'; }
    $email = strtolower(trim($_POST['email'] ?? ''));
    $q     = $conn->prepare('SELECT * FROM users WHERE LOWER(email)=? AND role=? LIMIT 1');
    $q->execute([$email, $role]);
    $u = $q->fetch();
    if ($u && (password_verify($_POST['password'] ?? '', $u['password']) || hash_equals((string) $u['password'], (string) ($_POST['password'] ?? '')))) {
        if (! password_get_info($u['password'])['algo']) {$up = $conn->prepare('UPDATE users SET password=? WHERE user_id=?');
            $up->execute([password_hash($_POST['password'], PASSWORD_DEFAULT), $u['user_id']]);}
        $extra = [];if ($role === 'patient') {$q = $conn->prepare('SELECT patient_id AS id FROM patients WHERE user_id=?');
            $q->execute([$u['user_id']]);
            $extra = $q->fetch() ?: [];}
        if ($role === 'admin' || ! empty($extra['id'])) {session_regenerate_id(true);
            $_SESSION = ['user_id' => (int) $u['user_id'], 'name' => $u['name'], 'role' => $role];if ($role === 'patient') {
                $_SESSION['patient_id'] = (int) $extra['id'];
            }

            go('dashboard');}
        $error = 'Account profile is missing. Please contact the administrator.';
    } else {
        $error = 'Email or password is incorrect for the selected role.';
    }

}
require_once __DIR__ . '/modules.php';
if ($page === 'choose' && ! empty($_SESSION['user_id'])) {
    go('dashboard');
}

$role      = $_SESSION['role'] ?? '';
if ($role === 'doctor') { $_SESSION = []; session_destroy(); go('choose'); }
$pageRoles = [
    'doctors'             => 'patient', 'book'              => 'patient', 'myappointments'  => 'patient', 'edit_appointment' => 'patient', 'myprescriptions' => 'patient',
    'admin_patients'      => 'admin', 'admin_doctors'         => 'admin', 'departments'         => 'admin', 'appointments'      => 'admin', 'prescriptions'      => 'admin', 'schedules' => 'admin',
    'edit_doctor'         => 'admin', 'edit_patient'          => 'admin', 'edit_department'     => 'admin', 'edit_prescription' => 'admin', 'add_doctor'         => 'admin',
];
if (in_array($page, ['doctor_appointments','doctor_prescriptions','write_prescription','doctor_calendar','doctor_schedule','doctor_history'], true)) { go('dashboard'); }
if ($page === 'profile') { needRole(['patient', 'admin']); }
if ($page === 'dashboard') {
    needRole(['patient', 'admin']);
} elseif (isset($pageRoles[$page])) {
    needRole([$pageRoles[$page]]);
}

if ($page === 'dashboard' && ! in_array($role, ['patient', 'admin'], true)) {
    go('choose');
}

try {
    if (isset($_POST['save_profile']) && in_array($role, ['patient', 'admin'], true)) {
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Valid name and email are required.';
        } else {
            try {
                $imagePath = null;
                if (!empty($_FILES['profile_image']['name'])) {
                    if ($_FILES['profile_image']['error'] !== UPLOAD_ERR_OK || $_FILES['profile_image']['size'] > 3 * 1024 * 1024) {
                        throw new Exception('Profile image must be JPG, PNG or WEBP and under 3 MB.');
                    }
                    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['profile_image']['tmp_name']);
                    $extensions = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
                    if (!isset($extensions[$mime]) || !getimagesize($_FILES['profile_image']['tmp_name'])) {
                        throw new Exception('Only valid JPG, PNG or WEBP images are allowed.');
                    }
                    $uploadDir = __DIR__ . '/../uploads/profiles';
                    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                        throw new Exception('Could not create profile upload folder.');
                    }
                    $filename = 'profile_' . (int)$_SESSION['user_id'] . '_' . bin2hex(random_bytes(6)) . '.' . $extensions[$mime];
                    if (!move_uploaded_file($_FILES['profile_image']['tmp_name'], $uploadDir . '/' . $filename)) {
                        throw new Exception('Could not upload profile image.');
                    }
                    $imagePath = 'uploads/profiles/' . $filename;
                }
                $conn->beginTransaction();
                $sql = 'UPDATE users SET name=?, email=?' . ($imagePath ? ', profile_image=?' : '') . ' WHERE user_id=?';
                $params = [$name, $email];
                if ($imagePath) $params[] = $imagePath;
                $params[] = (int)$_SESSION['user_id'];
                $q = $conn->prepare($sql);
                $q->execute($params);
                if ($role === 'patient') {
                    $q = $conn->prepare('UPDATE patients SET gender=?,date_of_birth=?,phone=?,address=? WHERE user_id=?');
                    $q->execute([$_POST['gender'] ?: null, $_POST['date_of_birth'] ?: null, trim($_POST['phone'] ?? ''), trim($_POST['address'] ?? ''), (int)$_SESSION['user_id']]);
                }
                $conn->commit();
                $_SESSION['name'] = $name;
                $success = 'Profile updated successfully.';
            } catch (Throwable $e) {
                if ($conn->inTransaction()) $conn->rollBack();
                $error = $e instanceof Exception ? $e->getMessage() : 'Could not update profile. Check that the email is unique.';
            }
        }
        $page = 'profile';
    }
    if (isset($_POST['book_appointment']) && $role === 'patient') {
        $date = $_POST['appointment_date'] ?? '';
        $time = $_POST['appointment_time'] ?? '';
        $doctorId = (int) ($_POST['doctor_id'] ?? 0);
        $validDate = DateTime::createFromFormat('Y-m-d', $date);
        if (!$validDate || $validDate->format('Y-m-d') !== $date) {
            $error = 'Please choose a valid appointment date.';
        } elseif ($date < date('Y-m-d')) {
            $error = 'Appointment date cannot be in the past.';
        } elseif (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $time)) {
            $error = 'Please choose a valid appointment time.';
        } else {
            $check = $conn->prepare('SELECT COUNT(*) FROM doctors WHERE doctor_id=?');
            $check->execute([$doctorId]);
            if (!(int) $check->fetchColumn()) {
                $error = 'Please select an available doctor.';
            } else {
                $weekday = (int) date('N', strtotime($date));
                $scheduleCheck = $conn->prepare('SELECT COUNT(*) FROM doctor_schedules WHERE doctor_id=? AND day_of_week=? AND is_active=1 AND start_time<=? AND end_time>?');
                $scheduleCheck->execute([$doctorId, $weekday, $time, $time]);
                if (!(int) $scheduleCheck->fetchColumn()) {
                    $error = 'This doctor is not available at the selected day and time. Please check the published schedule.';
                }
                // Continue only when the selected time is inside the doctor's published schedule.
                $slot = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND appointment_date=? AND appointment_time=? AND status IN ('pending','confirmed')");
                $slot->execute([$doctorId, $date, $time]);
                if (!$error && (int) $slot->fetchColumn() > 0) {
                    $error = 'A booking request already exists for that doctor, date and time. Please choose another time.';
                } elseif (!$error) {
                    $q = $conn->prepare("INSERT INTO appointments(patient_id,doctor_id,appointment_date,appointment_time,reason,status,created_at) VALUES(?,?,?,?,?,'pending',NOW())");
                    $q->execute([(int) $_SESSION['patient_id'], $doctorId, $date, $time, trim($_POST['reason'] ?? '')]);
                    $newAppointmentId = (int) $conn->lastInsertId();
                    ensure_appointment_reminder($conn, $newAppointmentId, (int) $_SESSION['user_id'], $date, $time);
                    $doctorUser = $conn->prepare('SELECT u.name FROM doctors d JOIN users u ON u.user_id=d.user_id WHERE d.doctor_id=? LIMIT 1');
                    $doctorUser->execute([$doctorId]);
                    $doctorName = (string) ($doctorUser->fetchColumn() ?: 'your selected doctor');
                    $appointmentLabel = date('d M Y', strtotime($date)) . ' at ' . substr($time, 0, 5);
                    create_notification($conn, (int) $_SESSION['user_id'], 'Appointment request submitted', 'Your appointment request with Dr. ' . $doctorName . ' for ' . $appointmentLabel . ' has been submitted. The clinic will contact you after checking with the doctor.', 'appointment');
                    notify_clinic_admins($conn, 'New appointment booked', (string) ($_SESSION['name'] ?? 'A patient') . ' booked an appointment for ' . $appointmentLabel . '.', 'appointment');
                    log_activity($conn, 'Booked appointment', 'appointment', $newAppointmentId);
                    $success = 'Booking request submitted. The admin will contact the doctor and update your booking status.';
                    $page = 'myappointments';
                }
            }
        }
    }
    if (isset($_POST['update_appointment']) && $role === 'patient') {
        $aid       = (int) ($_POST['appointment_id'] ?? 0);
        $doctorId  = (int) ($_POST['doctor_id'] ?? 0);
        $date      = $_POST['appointment_date'] ?? '';
        $time      = $_POST['appointment_time'] ?? '';
        $validDate = DateTime::createFromFormat('Y-m-d', $date);
        if (! $validDate || $validDate->format('Y-m-d') !== $date) {
            $error = 'Please choose a valid appointment date.';
        } elseif ($date < date('Y-m-d')) {
            $error = 'Appointment date cannot be in the past.';
        } elseif (! preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $time)) {
            $error = 'Please choose a valid appointment time.';
        } else {
            $doctorCheck = $conn->prepare('SELECT COUNT(*) FROM doctors WHERE doctor_id=?');
            $doctorCheck->execute([$doctorId]);
            if (! $doctorCheck->fetchColumn()) {
                $error = 'Please select an available doctor.';
            } else {
                $weekday = (int) date('N', strtotime($date));
                $scheduleCheck = $conn->prepare('SELECT COUNT(*) FROM doctor_schedules WHERE doctor_id=? AND day_of_week=? AND is_active=1 AND start_time<=? AND end_time>?');
                $scheduleCheck->execute([$doctorId, $weekday, $time, $time]);
                if (!(int) $scheduleCheck->fetchColumn()) {
                    $error = 'This doctor is not available at the selected day and time. Please check the published schedule.';
                }
                $slot = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND appointment_date=? AND appointment_time=? AND appointment_id<>? AND status IN ('pending','confirmed')");
                $slot->execute([$doctorId, $date, $time, $aid]);
                if (!$error && (int) $slot->fetchColumn() > 0) {
                    $error = 'That doctor is already booked for the selected date and time.';
                } elseif (!$error) {
                    $q = $conn->prepare("UPDATE appointments SET doctor_id=?,appointment_date=?,appointment_time=?,reason=? WHERE appointment_id=? AND patient_id=? AND status='pending'");
                    $q->execute([$doctorId, $date, $time, trim($_POST['reason'] ?? ''), $aid, $_SESSION['patient_id']]);
                    if ($q->rowCount()) {
                        $appointmentLabel = date('d M Y', strtotime($date)) . ' at ' . substr($time, 0, 5);
                        notify_clinic_admins($conn, 'Appointment updated', (string)($_SESSION['name'] ?? 'A patient') . ' updated an appointment to ' . $appointmentLabel . '.', 'appointment');
                        ensure_appointment_reminder($conn, $aid, (int) $_SESSION['user_id'], $date, $time);
                        $reminderAt = date('Y-m-d H:i:s', max(time(), strtotime($date . ' ' . $time) - 86400));
                        $reminder = $conn->prepare("UPDATE appointment_reminders SET user_id=?,remind_at=?,sent_at=NULL,status='pending' WHERE appointment_id=?");
                        $reminder->execute([(int) $_SESSION['user_id'], $reminderAt, $aid]);
                        $success = 'Appointment updated.';
                    } else {
                        $success = 'No changes were made, or this appointment is no longer editable.';
                    }
                }
            }
        }
        $page = 'myappointments';
    }
    if (isset($_POST['delete_appointment']) && $role === 'patient') {$appointmentId = (int) $_POST['appointment_id'];
        $detail = $conn->prepare("SELECT a.appointment_date,a.appointment_time FROM appointments a WHERE a.appointment_id=? AND a.patient_id=? AND a.status='pending' LIMIT 1");
        $detail->execute([$appointmentId, $_SESSION['patient_id']]);
        $appointmentDetail = $detail->fetch();
        $q = $conn->prepare("DELETE FROM appointments WHERE appointment_id=? AND patient_id=? AND status='pending'");
        $q->execute([$appointmentId, $_SESSION['patient_id']]);
        if ($q->rowCount()) {
            if ($appointmentDetail) {
                $appointmentLabel = date('d M Y', strtotime($appointmentDetail['appointment_date'])) . ' at ' . substr((string)$appointmentDetail['appointment_time'], 0, 5);
                notify_clinic_admins($conn, 'Appointment request cancelled', (string)($_SESSION['name'] ?? 'A patient') . ' cancelled an appointment request for ' . $appointmentLabel . '.', 'appointment');
            }
            $reminder = $conn->prepare("UPDATE appointment_reminders SET status='cancelled',sent_at=NULL WHERE appointment_id=?");
            $reminder->execute([$appointmentId]);
        }
        $success = $q->rowCount() ? 'Appointment deleted.' : 'Only your pending appointments can be deleted.';
        $page    = 'myappointments';}
    if (isset($_POST['update_status']) && $role === 'admin') {$aid = (int) $_POST['appointment_id'];
        $status = $_POST['status'] ?? '';
        $currentQuery = $conn->prepare('SELECT status FROM appointments WHERE appointment_id=?');
        $currentQuery->execute([$aid]);
        $currentStatus = $currentQuery->fetchColumn();
        $allowedTransitions = ['pending' => ['pending', 'confirmed', 'cancelled'], 'confirmed' => ['confirmed', 'completed', 'cancelled'], 'completed' => ['completed'], 'cancelled' => ['cancelled']];
        if (in_array($status, $allowedStatus, true) && $currentStatus !== false && in_array($status, $allowedTransitions[$currentStatus] ?? [], true)) {
            $q = $conn->prepare('UPDATE appointments SET status=? WHERE appointment_id=?');
            $q->execute([$status, $aid]);
            if (in_array($status, ['completed', 'cancelled'], true)) {
                $reminder = $conn->prepare("UPDATE appointment_reminders SET status='cancelled',sent_at=NULL WHERE appointment_id=? AND status='pending'");
                $reminder->execute([$aid]);
            }
            $recipientQuery = $conn->prepare('SELECT pu.user_id AS patient_user_id, pu.name AS patient_name, du.name AS doctor_name, a.appointment_date, a.appointment_time FROM appointments a JOIN patients p ON p.patient_id=a.patient_id JOIN users pu ON pu.user_id=p.user_id JOIN doctors d ON d.doctor_id=a.doctor_id JOIN users du ON du.user_id=d.user_id WHERE a.appointment_id=? LIMIT 1');
            $recipientQuery->execute([$aid]);
            $recipient = $recipientQuery->fetch();
            if ($recipient) {
                $dateLabel = date('d M Y', strtotime($recipient['appointment_date'])) . ' at ' . substr((string)$recipient['appointment_time'], 0, 5);
                create_notification($conn, (int)$recipient['patient_user_id'], 'Appointment status updated', 'Your appointment with Dr. ' . $recipient['doctor_name'] . ' on ' . $dateLabel . ' is now ' . ucfirst($status) . '.', 'appointment');

            }
            $success = 'Appointment status updated.';
        } else {
            $error = 'Invalid status transition.';
        }

        $page = 'appointments';}
    if (isset($_POST['add_doctor']) && $role === 'admin') {
        $name  = trim($_POST['name'] ?? '');
        try {if (! $name || trim($_POST['phone'] ?? '') === '') {
            throw new Exception('Enter the doctor name and phone number.');
        }

            $conn->beginTransaction();
            // Internal linked user row only: doctors do not receive login credentials or portal access.
            $internalEmail = 'doctor_' . bin2hex(random_bytes(8)) . '@internal.smallclinic';
            $internalPassword = password_hash(bin2hex(random_bytes(24)), PASSWORD_DEFAULT);
            $q = $conn->prepare("INSERT INTO users(name,email,password,role,created_at) VALUES(?,?,?,'doctor',NOW())");
            $q->execute([$name, $internalEmail, $internalPassword]);
            $uid = (int) $conn->lastInsertId();
            $q   = $conn->prepare('INSERT INTO doctors(user_id,department_id,specialization,phone,experience,profile_image) VALUES(?,?,?,?,?,?)');
            $q->execute([$uid, (int) $_POST['department_id'], trim($_POST['specialization'] ?? ''), trim($_POST['phone'] ?? ''), max(0, (int) $_POST['experience']), '']);
            $conn->commit();
            $success = 'Doctor information added. No doctor login account was created.';
            $page    = 'admin_doctors';} catch (Throwable $e) {if ($conn->inTransaction()) {
            $conn->rollBack();
        }

            $error = $e instanceof PDOException ? 'Could not add doctor. Check the department and required fields.' : $e->getMessage();
            $page  = 'add_doctor';}
    }
    if (isset($_POST['add_department']) && $role === 'admin') {$q = $conn->prepare('INSERT INTO departments(department_name,description) VALUES(?,?)');
        $q->execute([trim($_POST['department_name']), trim($_POST['description'] ?? '')]);
        $success = 'Department added.';
        $page    = 'departments';}
    if (isset($_POST['delete_department']) && $role === 'admin') {try { $q = $conn->prepare('DELETE FROM departments WHERE department_id=?');
        $q->execute([(int) $_POST['department_id']]);
        $success = 'Department deleted.';} catch (Throwable $e) {$error = 'Cannot delete a department assigned to a doctor.';}$page = 'departments';}
    if (isset($_POST['delete_doctor']) && $role === 'admin') {$id = (int) $_POST['doctor_id'];try { $conn->beginTransaction();
        $q = $conn->prepare('SELECT user_id FROM doctors WHERE doctor_id=?');
        $q->execute([$id]);
        $d = $q->fetch();if ($d) {$q = $conn->prepare('DELETE FROM doctors WHERE doctor_id=?');
            $q->execute([$id]);
            $q = $conn->prepare("DELETE FROM users WHERE user_id=? AND role='doctor'");
            $q->execute([$d['user_id']]);}
        $conn->commit();
        $success = 'Doctor deleted.';} catch (Throwable $e) {if ($conn->inTransaction()) {
        $conn->rollBack();
    }

        $error = 'Cannot delete doctor while appointments or prescriptions refer to this doctor.';}$page = 'admin_doctors';}
    if (isset($_POST['delete_patient']) && $role === 'admin') {$id = (int) $_POST['patient_id'];
    try { $conn->beginTransaction();
        $q = $conn->prepare('SELECT user_id FROM patients WHERE patient_id=?');
        $q->execute([$id]);
        $p = $q->fetch();if ($p) {$q = $conn->prepare('DELETE FROM patients WHERE patient_id=?');
            $q->execute([$id]);
            $q = $conn->prepare("DELETE FROM users WHERE user_id=? AND role='patient'");
            $q->execute([$p['user_id']]);}
        $conn->commit();
        $success = 'Patient deleted.';} catch (Throwable $e) {if ($conn->inTransaction()) {
        $conn->rollBack();
    }

        $error = 'Cannot delete patient while appointments or prescriptions refer to this patient.';}$page = 'admin_patients';}
    if (isset($_POST['update_admin_appointment']) && $role === 'admin') {
        $aid = (int)($_POST['appointment_id'] ?? 0);
        $date = $_POST['appointment_date'] ?? '';
        $time = $_POST['appointment_time'] ?? '';
        $validDate = DateTime::createFromFormat('Y-m-d', $date);
        if (!$validDate || $validDate->format('Y-m-d') !== $date || !preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $time)) {
            $error = 'Please enter a valid appointment date and time.';
        } else {
            $q = $conn->prepare('UPDATE appointments SET appointment_date=?, appointment_time=?, reason=? WHERE appointment_id=?');
            $q->execute([$date, $time, trim($_POST['reason'] ?? ''), $aid]);
            $success = 'Appointment updated.';
        }
        $page = 'appointments';
    }
    if (isset($_POST['delete_admin_appointment']) && $role === 'admin') {$q                                                                                                                 = $conn->prepare('DELETE FROM appointments WHERE appointment_id=?');try { $q->execute([(int) $_POST['appointment_id']]);
        $success = 'Appointment deleted.';} catch (Throwable $e) {$error = 'Could not delete appointment because a prescription refers to it.';}$page = 'appointments';}
    if (isset($_POST['save_prescription']) && in_array($role, ['doctor', 'admin'], true)) {$aid = (int) $_POST['appointment_id'];
        $doctorId                       = $role === 'doctor' ? $_SESSION['doctor_id'] : (int) ($_POST['doctor_id'] ?? 0);
        $q                              = $conn->prepare('SELECT patient_id FROM appointments WHERE appointment_id=? AND doctor_id=?');
        $q->execute([$aid, $doctorId]);
        $a = $q->fetch();if (! $a) {
            $error = 'Appointment not found for this doctor.';
        } elseif (trim($_POST['medicine'] ?? '') === '') {
            $error = 'Medicine is required.';
        } else { $q = $conn->prepare('INSERT INTO prescriptions(appointment_id,doctor_id,patient_id,medicine,dosage,instructions,created_at) VALUES(?,?,?,?,?,?,NOW())');
            $q->execute([$aid, $doctorId, $a['patient_id'], trim($_POST['medicine']), trim($_POST['dosage'] ?? ''), trim($_POST['instructions'] ?? '')]);
            $success = 'Prescription saved.';}
        $page = $role === 'doctor' ? 'doctor_prescriptions' : 'prescriptions';}
    if (isset($_POST['delete_prescription']) && $role === 'admin') {$q = $conn->prepare('DELETE FROM prescriptions WHERE prescription_id=?');
        $q->execute([(int) $_POST['prescription_id']]);
        $success = 'Prescription deleted.';
        $page    = 'prescriptions';}
    if (isset($_POST['update_department']) && $role === 'admin') {$q = $conn->prepare('UPDATE departments SET department_name=?,description=? WHERE department_id=?');
        $q->execute([trim($_POST['department_name']), trim($_POST['description'] ?? ''), (int) $_POST['department_id']]);
        $success = 'Department updated.';
        $page    = 'departments';}
    if (isset($_POST['update_doctor']) && $role === 'admin') {
        if (trim($_POST['name'] ?? '') === '' || trim($_POST['phone'] ?? '') === '') {
            $error = 'Doctor name and phone number are required.';
            $page = 'edit_doctor';
        } else {
            $q = $conn->prepare('UPDATE doctors d JOIN users u ON u.user_id=d.user_id SET u.name=?,d.department_id=?,d.specialization=?,d.phone=?,d.experience=? WHERE d.doctor_id=?');
            $q->execute([trim($_POST['name']), (int) $_POST['department_id'], trim($_POST['specialization'] ?? ''), trim($_POST['phone']), max(0, (int) $_POST['experience']), (int) $_POST['doctor_id']]);
            $success = 'Doctor information updated.';
            $page = 'admin_doctors';
        }
    }
    if (isset($_POST['update_patient']) && $role === 'admin') {$q = $conn->prepare('UPDATE patients p JOIN users u ON u.user_id=p.user_id SET u.name=?,u.email=?,p.gender=?,p.date_of_birth=?,p.phone=?,p.address=? WHERE p.patient_id=?');
        $q->execute([trim($_POST['name']), strtolower(trim($_POST['email'])), ($_POST['gender'] ?: null), ($_POST['date_of_birth'] ?: null), trim($_POST['phone'] ?? ''), trim($_POST['address'] ?? ''), (int) $_POST['patient_id']]);
        $success = 'Patient updated.';
        $page    = 'admin_patients';}
    if (isset($_POST['update_prescription']) && $role === 'admin') {$q = $conn->prepare('UPDATE prescriptions SET medicine=?,dosage=?,instructions=? WHERE prescription_id=?');
        $q->execute([trim($_POST['medicine']), trim($_POST['dosage'] ?? ''), trim($_POST['instructions'] ?? ''), (int) $_POST['prescription_id']]);
        $success = 'Prescription updated.';
        $page    = 'prescriptions';}
} catch (Throwable $e) {
    error_log('Small Clinic action error: ' . $e->getMessage());
    $error = 'လုပ်ဆောင်မှု မအောင်မြင်ပါ။ ဖြည့်သွင်းထားသောအချက်အလက်နှင့် Database table/column များကို စစ်ဆေးပါ။';
    $page  = $_GET['page'] ?? 'dashboard';
}