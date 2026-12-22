<?php
$moduleRole = (string) ($_SESSION['role'] ?? '');
$modulePages = [
    'medical_history' => ['patient'],
    'reviews' => ['patient'],
    'notifications' => ['patient', 'doctor', 'admin'],
    'doctor_schedule' => ['doctor'],
    'doctor_calendar' => ['doctor'],
    'doctor_history' => ['doctor'],
    'revenue' => ['admin'],
    'schedules' => ['admin'],
    'reports' => ['admin'],
    'staff' => ['admin'],
    'settings' => ['admin'],
    'activity_logs' => ['admin'],
    'admin_notifications' => ['admin'],
    'backups' => ['admin'],
    'download_record' => ['patient'],
    'backup_download' => ['admin'],
];
if (isset($modulePages[$page])) {
    needRole($modulePages[$page]);
    $moduleRole = (string) ($_SESSION['role'] ?? '');
}

function doctor_has_patient(PDO $conn, int $doctorId, int $patientId): bool
{
    $q = $conn->prepare('SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND patient_id=?');
    $q->execute([$doctorId, $patientId]);
    return (int) $q->fetchColumn() > 0;
}

function verify_doctor_appointment(PDO $conn, int $doctorId, int $appointmentId, int $patientId = 0): ?array
{
    $sql = 'SELECT a.*, p.user_id, u.name AS patient_name FROM appointments a JOIN patients p ON p.patient_id=a.patient_id JOIN users u ON u.user_id=p.user_id WHERE a.appointment_id=? AND a.doctor_id=?';
    $params = [$appointmentId, $doctorId];
    if ($patientId > 0) {
        $sql .= ' AND a.patient_id=?';
        $params[] = $patientId;
    }
    $q = $conn->prepare($sql . ' LIMIT 1');
    $q->execute($params);
    return $q->fetch() ?: null;
}

function sync_patient_reminders(PDO $conn, int $userId): void
{
    try {
        $q = $conn->prepare('SELECT a.appointment_id,a.appointment_date,a.appointment_time FROM appointments a JOIN patients p ON p.patient_id=a.patient_id WHERE p.user_id=? AND a.status IN (\'pending\',\'confirmed\') AND a.appointment_date >= CURDATE()');
        $q->execute([$userId]);
        foreach ($q->fetchAll() as $appointment) {
            ensure_appointment_reminder($conn, (int) $appointment['appointment_id'], $userId, $appointment['appointment_date'], $appointment['appointment_time']);
        }
        process_due_reminders($conn, $userId);
    } catch (Throwable $e) {
        error_log('PDA reminder sync error: ' . $e->getMessage());
    }
}

if ($moduleRole === 'patient' && in_array($page, ['notifications', 'myappointments', 'dashboard'], true)) {
    sync_patient_reminders($conn, (int) ($_SESSION['user_id'] ?? 0));
}

if ($page === 'download_record') {
    $recordId = (int) ($_GET['id'] ?? 0);
    $q = $conn->prepare('SELECT mr.record_id,mr.created_at,mr.diagnosis,mr.allergies,mr.blood_group,mr.notes,du.name AS doctor_name FROM medical_records mr LEFT JOIN doctors d ON d.doctor_id=mr.doctor_id LEFT JOIN users du ON du.user_id=d.user_id JOIN patients p ON p.patient_id=mr.patient_id WHERE mr.record_id=? AND p.user_id=? LIMIT 1');
    $q->execute([$recordId, (int) $_SESSION['user_id']]);
    $record = $q->fetch();
    if (! $record) { http_response_code(404); exit('Medical record not found.'); }
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="pda-medical-record-' . $recordId . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Field', 'Value']);
    foreach ($record as $key => $value) { fputcsv($out, [$key, $value]); }
    fclose($out);
    log_activity($conn, 'Downloaded medical record', 'medical_record', $recordId);
    exit;
}

if ($page === 'backup_download') {
    $tables = ['users', 'departments', 'patients', 'doctors', 'appointments', 'prescriptions', 'doctor_schedules', 'notifications', 'medical_records', 'payments', 'reviews', 'activity_logs', 'clinic_settings', 'appointment_reminders', 'diagnoses', 'treatment_notes', 'follow_ups'];
    $sql = "-- Small Clinic database backup\n-- Generated at " . date('c') . "\nSET FOREIGN_KEY_CHECKS=0;\n\n";
    foreach ($tables as $table) {
        try {
            $create = $conn->query('SHOW CREATE TABLE `' . $table . '`')->fetch();
            if (! $create) { continue; }
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n" . $create['Create Table'] . ";\n";
            $rows = $conn->query('SELECT * FROM `' . $table . '`')->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                $values = [];
                foreach ($row as $value) { $values[] = $value === null ? 'NULL' : $conn->quote((string) $value); }
                $sql .= 'INSERT INTO `' . $table . '` (`' . implode('`,`', array_keys($row)) . '`) VALUES (' . implode(',', $values) . ");\n";
            }
            $sql .= "\n";
        } catch (Throwable $e) {}
    }
    $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
    log_activity($conn, 'Downloaded database backup', 'database', null);
    header('Content-Type: application/sql; charset=utf-8');
    header('Content-Disposition: attachment; filename="pda-clinic-backup-' . date('Y-m-d-His') . '.sql"');
    echo $sql;
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_schedule']) && $moduleRole === 'doctor') {
        $day = (int) ($_POST['day_of_week'] ?? 0);
        $start = $_POST['start_time'] ?? '';
        $end = $_POST['end_time'] ?? '';
        if ($day < 1 || $day > 7 || ! preg_match('/^\d{2}:\d{2}$/', $start) || ! preg_match('/^\d{2}:\d{2}$/', $end) || $start >= $end) {
            $error = 'Choose a valid day and an end time after the start time.';
        } else {
            $q = $conn->prepare('INSERT INTO doctor_schedules(doctor_id,day_of_week,start_time,end_time,is_active) VALUES(?,?,?,?,1)');
            $q->execute([(int) $_SESSION['doctor_id'], $day, $start, $end]);
            log_activity($conn, 'Added doctor availability', 'doctor_schedule', (int) $conn->lastInsertId());
            $success = 'Availability window added.';
        }
        $page = 'doctor_schedule';
    }

    if (isset($_POST['delete_schedule']) && $moduleRole === 'doctor') {
        $q = $conn->prepare('DELETE FROM doctor_schedules WHERE schedule_id=? AND doctor_id=?');
        $q->execute([(int) $_POST['schedule_id'], (int) $_SESSION['doctor_id']]);
        log_activity($conn, 'Removed doctor availability', 'doctor_schedule', (int) $_POST['schedule_id']);
        $success = $q->rowCount() ? 'Availability window removed.' : 'Availability window not found.';
        $page = 'doctor_schedule';
    }

    if (isset($_POST['save_admin_schedule']) && $moduleRole === 'admin') {
        $scheduleId = (int)($_POST['schedule_id'] ?? 0);
        $doctorId = (int)($_POST['doctor_id'] ?? 0);
        $day = (int)($_POST['day_of_week'] ?? 0);
        $start = trim($_POST['start_time'] ?? '');
        $end = trim($_POST['end_time'] ?? '');
        $active = isset($_POST['is_active']) ? 1 : 0;
        $doctorCheck = $conn->prepare('SELECT COUNT(*) FROM doctors WHERE doctor_id=?');
        $doctorCheck->execute([$doctorId]);
        if (!(int)$doctorCheck->fetchColumn() || $day < 1 || $day > 7 || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $start) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $end) || $start >= $end) {
            $error = 'Choose a doctor, valid weekday, and an end time after the start time.';
        } else {
            if ($scheduleId > 0) {
                $q = $conn->prepare('UPDATE doctor_schedules SET doctor_id=?,day_of_week=?,start_time=?,end_time=?,is_active=? WHERE schedule_id=?');
                $q->execute([$doctorId,$day,$start,$end,$active,$scheduleId]);
                log_activity($conn, 'Updated doctor schedule', 'doctor_schedule', $scheduleId);
                $success = 'Doctor schedule updated.';
            } else {
                $q = $conn->prepare('INSERT INTO doctor_schedules(doctor_id,day_of_week,start_time,end_time,is_active) VALUES(?,?,?,?,?)');
                $q->execute([$doctorId,$day,$start,$end,$active]);
                log_activity($conn, 'Added doctor schedule', 'doctor_schedule', (int)$conn->lastInsertId());
                $success = 'Doctor schedule added.';
            }
        }
        $page = 'schedules';
    }

    if (isset($_POST['delete_admin_schedule']) && $moduleRole === 'admin') {
        $scheduleId = (int)($_POST['schedule_id'] ?? 0);
        $q = $conn->prepare('DELETE FROM doctor_schedules WHERE schedule_id=?');
        $q->execute([$scheduleId]);
        log_activity($conn, 'Deleted doctor schedule', 'doctor_schedule', $scheduleId);
        $success = $q->rowCount() ? 'Doctor schedule deleted.' : 'Schedule not found.';
        $page = 'schedules';
    }

    if (isset($_POST['save_review']) && $moduleRole === 'patient') {
        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        $rating = (int) ($_POST['rating'] ?? 0);
        $q = $conn->prepare("SELECT a.doctor_id FROM appointments a WHERE a.appointment_id=? AND a.patient_id=? AND a.status='completed'");
        $q->execute([$appointmentId, (int) $_SESSION['patient_id']]);
        $appointment = $q->fetch();
        if (! $appointment || $rating < 1 || $rating > 5) {
            $error = 'Only completed appointments can receive a rating from 1 to 5.';
        } else {
            $exists = $conn->prepare('SELECT COUNT(*) FROM reviews WHERE appointment_id=? AND patient_id=?');
            $exists->execute([$appointmentId, (int) $_SESSION['patient_id']]);
            if ((int) $exists->fetchColumn()) {
                $error = 'You have already reviewed this appointment.';
            } else {
                try {
                    $q = $conn->prepare('INSERT INTO reviews(doctor_id,patient_id,appointment_id,rating,review_text,is_published) VALUES(?,?,?,?,?,1)');
                    $q->execute([(int) $appointment['doctor_id'], (int) $_SESSION['patient_id'], $appointmentId, $rating, trim($_POST['review_text'] ?? '')]);
                    log_activity($conn, 'Submitted doctor review', 'review', (int) $conn->lastInsertId());
                    $success = 'Thank you. Your doctor review was saved.';
                } catch (PDOException $e) {
                    $error = $e->getCode() === '23000' ? 'You have already reviewed this appointment.' : 'Could not save the review.';
                }
            }
        }
        $page = 'reviews';
    }

    if (isset($_POST['save_medical_record']) && $moduleRole === 'doctor') {
        $patientId = (int) ($_POST['patient_id'] ?? 0);
        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        $appointment = verify_doctor_appointment($conn, (int) $_SESSION['doctor_id'], $appointmentId, $patientId);
        if (! $appointment) {
            $error = 'Choose a patient appointment connected to your doctor account.';
        } elseif (trim($_POST['diagnosis'] ?? '') === '' && trim($_POST['notes'] ?? '') === '') {
            $error = 'Add a diagnosis or clinical note before saving the record.';
        } else {
            $q = $conn->prepare('INSERT INTO medical_records(patient_id,doctor_id,appointment_id,diagnosis,allergies,blood_group,notes) VALUES(?,?,?,?,?,?,?)');
            $q->execute([$patientId, (int) $_SESSION['doctor_id'], $appointmentId, trim($_POST['diagnosis'] ?? ''), trim($_POST['allergies'] ?? ''), trim($_POST['blood_group'] ?? ''), trim($_POST['notes'] ?? '')]);
            log_activity($conn, 'Created medical record', 'medical_record', (int) $conn->lastInsertId(), 'Patient ' . $patientId);
            $success = 'Medical record saved.';
        }
        $page = 'doctor_history';
        $_GET['patient_id'] = $patientId;
    }

    if (isset($_POST['save_diagnosis']) && $moduleRole === 'doctor') {
        $patientId = (int) ($_POST['patient_id'] ?? 0);
        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        $appointment = verify_doctor_appointment($conn, (int) $_SESSION['doctor_id'], $appointmentId, $patientId);
        if (! $appointment || trim($_POST['diagnosis'] ?? '') === '') {
            $error = 'Choose a valid appointment and enter the diagnosis.';
        } else {
            $q = $conn->prepare('INSERT INTO diagnoses(patient_id,doctor_id,appointment_id,diagnosis_code,diagnosis,description) VALUES(?,?,?,?,?,?)');
            $q->execute([$patientId, (int) $_SESSION['doctor_id'], $appointmentId, trim($_POST['diagnosis_code'] ?? ''), trim($_POST['diagnosis']), trim($_POST['description'] ?? '')]);
            log_activity($conn, 'Added diagnosis', 'diagnosis', (int) $conn->lastInsertId(), 'Patient ' . $patientId);
            $success = 'Diagnosis saved.';
        }
        $page = 'doctor_history';
        $_GET['patient_id'] = $patientId;
    }

    if (isset($_POST['save_treatment_note']) && $moduleRole === 'doctor') {
        $patientId = (int) ($_POST['patient_id'] ?? 0);
        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        $appointment = verify_doctor_appointment($conn, (int) $_SESSION['doctor_id'], $appointmentId, $patientId);
        if (! $appointment || trim($_POST['note'] ?? '') === '') {
            $error = 'Choose a valid appointment and enter a treatment note.';
        } else {
            $q = $conn->prepare('INSERT INTO treatment_notes(patient_id,doctor_id,appointment_id,note,follow_up_date) VALUES(?,?,?,?,?)');
            $q->execute([$patientId, (int) $_SESSION['doctor_id'], $appointmentId, trim($_POST['note']), ($_POST['follow_up_date'] ?? '') ?: null]);
            log_activity($conn, 'Added treatment note', 'treatment_note', (int) $conn->lastInsertId(), 'Patient ' . $patientId);
            $success = 'Treatment note saved.';
        }
        $page = 'doctor_history';
        $_GET['patient_id'] = $patientId;
    }

    if (isset($_POST['save_followup']) && $moduleRole === 'doctor') {
        $patientId = (int) ($_POST['patient_id'] ?? 0);
        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        $followUpDate = $_POST['follow_up_date'] ?? '';
        $appointment = verify_doctor_appointment($conn, (int) $_SESSION['doctor_id'], $appointmentId, $patientId);
        $validDate = DateTime::createFromFormat('Y-m-d', $followUpDate);
        if (! $appointment || ! $validDate || $validDate->format('Y-m-d') !== $followUpDate) {
            $error = 'Choose a valid patient appointment and follow-up date.';
        } else {
            $q = $conn->prepare("INSERT INTO follow_ups(patient_id,doctor_id,appointment_id,follow_up_date,notes,status) VALUES(?,?,?,?,?,'scheduled')");
            $q->execute([$patientId, (int) $_SESSION['doctor_id'], $appointmentId, $followUpDate, trim($_POST['notes'] ?? '')]);
            create_notification($conn, (int) $appointment['user_id'], 'Follow-up scheduled', 'Dr. ' . ($_SESSION['name'] ?? 'your doctor') . ' scheduled a follow-up for ' . $followUpDate . '.', 'follow_up');
            log_activity($conn, 'Scheduled patient follow-up', 'follow_up', (int) $conn->lastInsertId(), 'Patient ' . $patientId);
            $success = 'Follow-up scheduled and patient notified.';
        }
        $page = 'doctor_history';
        $_GET['patient_id'] = $patientId;
    }

    if (isset($_POST['save_payment']) && $moduleRole === 'admin') {
        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        $amount = max(0, (float) ($_POST['amount'] ?? 0));
        $status = $_POST['payment_status'] ?? 'unpaid';
        $allowedPayments = ['unpaid', 'pending', 'paid', 'refunded'];
        $q = $conn->prepare('SELECT patient_id FROM appointments WHERE appointment_id=?');
        $q->execute([$appointmentId]);
        $appointment = $q->fetch();
        if (! $appointment || ! in_array($status, $allowedPayments, true)) {
            $error = 'Choose a valid appointment and payment status.';
        } else {
            $find = $conn->prepare('SELECT payment_id FROM payments WHERE appointment_id=? LIMIT 1');
            $find->execute([$appointmentId]);
            $paymentId = $find->fetchColumn();
            if ($paymentId) {
                $q = $conn->prepare('UPDATE payments SET amount=?,payment_status=?,paid_at=? WHERE payment_id=?');
                $q->execute([$amount, $status, $status === 'paid' ? date('Y-m-d H:i:s') : null, $paymentId]);
            } else {
                $q = $conn->prepare('INSERT INTO payments(appointment_id,patient_id,amount,currency,payment_status,paid_at) VALUES(?,?,? ,\'MMK\',?,?)');
                $q->execute([$appointmentId, (int) $appointment['patient_id'], $amount, $status, $status === 'paid' ? date('Y-m-d H:i:s') : null]);
            }
            log_activity($conn, 'Updated appointment payment', 'payment', (int) ($paymentId ?: $conn->lastInsertId()));
            $success = 'Payment information saved.';
        }
        $page = 'revenue';
    }

    if (isset($_POST['save_settings']) && $moduleRole === 'admin') {
        $keys = ['clinic_name', 'clinic_phone', 'clinic_email', 'clinic_address', 'opening_hours'];
        foreach ($keys as $key) {
            $q = $conn->prepare('INSERT INTO clinic_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value),updated_at=NOW()');
            $q->execute([$key, trim($_POST[$key] ?? '')]);
        }
        log_activity($conn, 'Updated system settings', 'settings');
        $success = 'Clinic settings updated.';
        $page = 'settings';
    }

    if (isset($_POST['create_notification']) && $moduleRole === 'admin') {
        $title = trim($_POST['title'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $targetRole = $_POST['target_role'] ?? 'all';
        $targetUser = (int) ($_POST['user_id'] ?? 0);
        $validRoles = ['all', 'patient', 'doctor', 'admin'];
        if ($title === '' || $message === '' || ! in_array($targetRole, $validRoles, true)) {
            $error = 'Notification title and message are required.';
        } else {
            if ($targetUser > 0) {
                $targetCheck = $conn->prepare('SELECT role FROM users WHERE user_id=? LIMIT 1');
                $targetCheck->execute([$targetUser]);
                $actualRole = $targetCheck->fetchColumn();
                if (! $actualRole || ($targetRole !== 'all' && $actualRole !== $targetRole)) {
                    $error = 'The selected user does not match the chosen audience.';
                } else {
                    create_notification($conn, $targetUser, $title, $message, 'admin_broadcast');
                }
            } else {
                $sql = $targetRole === 'all' ? 'SELECT user_id FROM users' : 'SELECT user_id FROM users WHERE role=?';
                $q = $conn->prepare($sql);
                $targetRole === 'all' ? $q->execute() : $q->execute([$targetRole]);
                foreach ($q->fetchAll() as $user) { create_notification($conn, (int) $user['user_id'], $title, $message, 'admin_broadcast'); }
            }
            if (empty($error)) {
                log_activity($conn, 'Sent notification broadcast', 'notification');
                $success = 'Notification sent.';
            }
        }
        $page = 'admin_notifications';
    }

    if (isset($_POST['mark_notification_read']) && $moduleRole) {
        $q = $conn->prepare('UPDATE notifications SET is_read=1 WHERE notification_id=? AND user_id=?');
        $q->execute([(int) $_POST['notification_id'], (int) $_SESSION['user_id']]);
        $page = 'notifications';
    }

    if (isset($_POST['mark_all_notifications_read']) && $moduleRole) {
        $q = $conn->prepare('UPDATE notifications SET is_read=1 WHERE user_id=?');
        $q->execute([(int) $_SESSION['user_id']]);
        $success = 'All notifications marked as read.';
        $page = 'notifications';
    }

    if (isset($_POST['delete_notification']) && $moduleRole === 'admin') {
        $q = $conn->prepare('DELETE FROM notifications WHERE notification_id=?');
        $q->execute([(int) $_POST['notification_id']]);
        $success = 'Notification deleted.';
        $page = 'admin_notifications';
    }
}