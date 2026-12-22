<?php
function h($v)
{return htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');}
function go($page = 'dashboard'){
    $parts = explode('&', $page);
    $route = array_shift($parts);
    header('Location: index.php?page=' . urlencode($route) . ($parts ? '&' . implode('&', $parts) : ''));exit;}
function needRole($roles)
{if (empty($_SESSION['user_id']) || ! in_array($_SESSION['role'] ?? '', (array) $roles, true)) {
    go('choose');
}}
function field($label, $name, $value = '', $type = 'text', $required = false, $extra = '')
{
    return '<label>' . h($label) . '</label><input type="' . h($type) . '" name="' . h($name) . '" value="' . h($value) . '" ' . ($required ? 'required' : '') . ' ' . $extra . '>';
}
function area($label, $name, $value = '')
{
    return '<label>' . h($label) . '</label><textarea name="' . h($name) . '">' . h($value) . '</textarea>';
}
function options($label, $name, $rows, $idKey, $textKey, $selected = null)
{
    $html = '<label>' . h($label) . '</label><select name="' . h($name) . '" required><option value="">Select</option>';
    foreach ($rows as $r) {
        $id = $r[$idKey] ?? '';
        $html .= '<option value="' . h($id) . '" ' . ((string) $id === (string) $selected ? 'selected' : '') . '>' . h($r[$textKey] ?? '') . '</option>';
    }
    return $html . '</select>';
}
function table($headers, $rows, $render)
{echo '<div class="table-wrap"><table><thead><tr>';foreach ($headers as $x) {
    echo '<th>' . h($x) . '</th>';
}
    echo '</tr></thead><tbody>';foreach ($rows as $r) {echo '<tr>' . $render($r) . '</tr>';}if (! $rows) {
        echo '<tr><td colspan="' . count($headers) . '">No records found.</td></tr>';
    }
    echo '</tbody></table></div>';}

function log_activity(PDO $conn, string $action, ?string $entityType = null, ?int $entityId = null, ?string $details = null): void
{
    try {
        $q = $conn->prepare('INSERT INTO activity_logs(user_id,action,entity_type,entity_id,details,ip_address) VALUES(?,?,?,?,?,?)');
        $q->execute([
            $_SESSION['user_id'] ?? null,
            $action,
            $entityType,
            $entityId,
            $details,
            $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    } catch (Throwable $e) {
        error_log('PDA activity log error: ' . $e->getMessage());
    }
}

function create_notification(PDO $conn, int $userId, string $title, string $message, string $type = 'general'): void
{
    try {
        $q = $conn->prepare('INSERT INTO notifications(user_id,title,message,type) VALUES(?,?,?,?)');
        $q->execute([$userId, $title, $message, $type]);
    } catch (Throwable $e) {
    
        error_log('PDA notification insert error: ' . $e->getMessage());
    }
}
function notify_role_users(PDO $conn, string $role, string $title, string $message, string $type = 'general', ?int $excludeUserId = null): void
{
    try {
        $sql = 'SELECT user_id FROM users WHERE role=?';
        $params = [$role];
        if ($excludeUserId !== null) { $sql .= ' AND user_id<>?'; $params[] = $excludeUserId; }
        $q = $conn->prepare($sql);
        $q->execute($params);
        foreach ($q->fetchAll(PDO::FETCH_COLUMN) as $userId) {
            create_notification($conn, (int) $userId, $title, $message, $type);
        }
    } catch (Throwable $e) {
        error_log('PDA role notification error: ' . $e->getMessage());
    }
}

function notify_clinic_admins(PDO $conn, string $title, string $message, string $type = 'clinic_update'): void
{
    notify_role_users($conn, 'admin', $title, $message, $type);
}

function process_due_reminders(PDO $conn, int $userId): void
{
    try {
        $q = $conn->prepare(
            "SELECT ar.reminder_id, ar.appointment_id, a.appointment_date, a.appointment_time,
                    du.name AS doctor_name
             FROM appointment_reminders ar
             JOIN appointments a ON a.appointment_id=ar.appointment_id
             JOIN doctors d ON d.doctor_id=a.doctor_id
             JOIN users du ON du.user_id=d.user_id
             WHERE ar.user_id=? AND ar.status='pending' AND ar.sent_at IS NULL AND a.status IN ('pending','confirmed') AND ar.remind_at <= NOW()
             ORDER BY ar.remind_at ASC"
        );
        $q->execute([$userId]);
        $rows = $q->fetchAll();
        foreach ($rows as $row) {
            create_notification(
                $conn,
                $userId,
                'Appointment reminder',
                'You have an appointment with Dr. ' . $row['doctor_name'] . ' on ' . $row['appointment_date'] . ' at ' . substr((string) $row['appointment_time'], 0, 5) . '.',
                'appointment_reminder'
            );
            $u = $conn->prepare("UPDATE appointment_reminders SET sent_at=NOW(), status='sent' WHERE reminder_id=? AND sent_at IS NULL");
            $u->execute([$row['reminder_id']]);
        }
    } catch (Throwable $e) {
        error_log('PDA reminder processing error: ' . $e->getMessage());
    }
}

function ensure_appointment_reminder(PDO $conn, int $appointmentId, int $userId, string $date, string $time): void
{
    try {
        $q = $conn->prepare('SELECT reminder_id FROM appointment_reminders WHERE appointment_id=? LIMIT 1');
        $q->execute([$appointmentId]);
        if (! $q->fetchColumn()) {
            $remindAt = date('Y-m-d H:i:s', max(time(), strtotime($date . ' ' . $time) - 86400));
            $q = $conn->prepare("INSERT INTO appointment_reminders(appointment_id,user_id,remind_at,status) VALUES(?,?,?,'pending')");
            $q->execute([$appointmentId, $userId, $remindAt]);
        }
    } catch (Throwable $e) {
        error_log('PDA reminder creation error: ' . $e->getMessage());
    }
}

function status_badge(string $status): string
{
    $status = strtolower(trim($status));
    $map = ['confirmed' => 'success', 'completed' => 'primary', 'cancelled' => 'danger', 'pending' => 'warning', 'paid' => 'success', 'refunded' => 'secondary'];
    $class = $map[$status] ?? 'secondary';
    return '<span class="badge text-bg-' . h($class) . '">' . h(ucfirst($status)) . '</span>';
}