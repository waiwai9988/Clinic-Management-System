<?php
$q = $conn->prepare(
    'SELECT a.*, u.name doctor_name
     FROM appointments a
     JOIN doctors d ON a.doctor_id = d.doctor_id
     JOIN users u ON d.user_id = u.user_id
     WHERE a.patient_id = ?
     ORDER BY a.appointment_date DESC, a.appointment_time DESC'
);
$q->execute([(int) $_SESSION['patient_id']]);
$rows = $q->fetchAll();
?>
<section class="card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="mb-1">My Appointments</h2>
            <p class="text-secondary small mb-0">View and manage your own appointment bookings.</p>
        </div>
        <a class="btn btn-primary" href="index.php?page=book"><i class="bi bi-plus-lg me-1"></i>Book Appointment</a>
    </div>
    <?php if (!$rows): ?>
    <div class="text-center py-5">
        <i class="bi bi-calendar2-x display-5 text-secondary"></i>
        <p class="mt-3 mb-2">You do not have any appointments yet.</p>
        <a class="btn btn-primary" href="index.php?page=book">Book your first appointment</a>
    </div>
    <?php else: ?>
    <?php table(['Doctor', 'Date', 'Time', 'Reason', 'Status', 'Action'], $rows, function ($r) {
            $id = (int) $r['appointment_id'];
            $status = strtolower(trim((string) ($r['status'] ?? '')));
            if ($status === 'pending') {
                $actions = '<div class="d-flex flex-wrap gap-2">'
                    . '<a class="btn btn-sm btn-outline-primary" href="index.php?page=edit_appointment&amp;appointment_id=' . $id . '"><i class="bi bi-pencil-square me-1"></i>Edit</a>'
                    . '<form method="post" class="m-0" onsubmit="return confirm(&quot;Are you sure you want to delete this appointment?&quot;)">'
                    . '<input type="hidden" name="appointment_id" value="' . $id . '">'
                    . '<button type="submit" class="btn btn-sm btn-danger m-0" name="delete_appointment" value="1"><i class="bi bi-trash me-1"></i>Delete</button>'
                    . '</form></div>';
            } else {
                $actions = '<span class="text-secondary small" title="Only pending appointments can be edited or deleted">No actions available</span>';
            }

            return '<td>' . h($r['doctor_name']) . '</td>'
                . '<td>' . h($r['appointment_date']) . '</td>'
                . '<td>' . h(substr((string) $r['appointment_time'], 0, 5)) . '</td>'
                . '<td>' . h($r['reason']) . '</td>'
                . '<td><span class="badge rounded-pill text-bg-' . ($status === 'completed' ? 'success' : ($status === 'cancelled' ? 'secondary' : ($status === 'confirmed' ? 'primary' : 'warning'))) . '">' . h(ucfirst($status)) . '</span></td>'
                . '<td>' . $actions . '</td>';
        }); ?>
    <?php endif; ?>
</section>