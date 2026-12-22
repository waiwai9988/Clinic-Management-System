<?php
$pid = (int) ($_SESSION['patient_id'] ?? 0);
$counts = ['Appointments' => 0, 'Pending' => 0, 'Prescriptions' => 0, 'Records' => 0];
if ($pid > 0) {
    $q = $conn->prepare('SELECT COUNT(*) FROM appointments WHERE patient_id=?'); $q->execute([$pid]); $counts['Appointments'] = (int) $q->fetchColumn();
    $q = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE patient_id=? AND status='pending'"); $q->execute([$pid]); $counts['Pending'] = (int) $q->fetchColumn();
    $q = $conn->prepare('SELECT COUNT(*) FROM prescriptions WHERE patient_id=?'); $q->execute([$pid]); $counts['Prescriptions'] = (int) $q->fetchColumn();
    try { $q = $conn->prepare('SELECT COUNT(*) FROM medical_records WHERE patient_id=?'); $q->execute([$pid]); $counts['Records'] = (int) $q->fetchColumn(); } catch (Throwable $e) {}
    $q = $conn->prepare('SELECT a.appointment_id,a.appointment_date,a.appointment_time,a.status,u.name AS doctor_name FROM appointments a JOIN doctors d ON d.doctor_id=a.doctor_id JOIN users u ON u.user_id=d.user_id WHERE a.patient_id=? ORDER BY a.appointment_date DESC,a.appointment_time DESC LIMIT 5'); $q->execute([$pid]); $recent = $q->fetchAll();
} else { $recent = []; }
?>
<section class="page-card mb-4">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <p class="eyebrow mb-1">YOUR CARE AT A GLANCE</p>
            <h2 class="mb-2">Patient Dashboard</h2>
            <p class="muted mb-0">Manage visits, records, prescriptions, and the next step in your care.</p>
        </div>
        <div class="col-lg-4 text-lg-end"><a class="btn btn-primary" href="index.php?page=book"><i
                    class="bi bi-calendar-plus me-1"></i>Book an appointment</a></div>
    </div>
</section>
<div class="row g-3 mb-4">
    <?php $icons = ['Appointments'=>'calendar2-check','Pending'=>'hourglass-split','Prescriptions'=>'capsule','Records'=>'file-medical']; foreach ($counts as $label => $value): ?>
    <div class="col-6 col-xl-3">
        <div class="metric-card"><span class="metric-icon"><i
                    class="bi bi-<?php echo $icons[$label] ?>"></i></span><span
                class="metric-label"><?php echo h($label) ?></span><strong
                class="metric-value"><?php echo h($value) ?></strong></div>
    </div><?php endforeach; ?></div>
<div class="row g-4">
    <div class="col-lg-8">
        <section class="page-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Recent appointments</h3><a class="small" href="index.php?page=myappointments">View all
                    <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-wrap">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Doctor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody><?php foreach ($recent as $appointment): ?><tr>
                            <td><?php echo h(date('d M Y', strtotime($appointment['appointment_date']))) ?><small
                                    class="d-block text-muted"><?php echo h(substr($appointment['appointment_time'],0,5)) ?></small>
                            </td>
                            <td><?php echo h($appointment['doctor_name']) ?></td>
                            <td><?php echo status_badge($appointment['status']) ?></td>
                        </tr><?php endforeach; ?><?php if (!$recent): ?><tr>
                            <td colspan="3" class="text-muted">You have no appointments yet.</td>
                        </tr><?php endif; ?></tbody>
                </table>
            </div>
        </section>
    </div>
    <div class="col-lg-4">
        <section class="page-card h-100">
            <h3 class="mb-3">Care shortcuts</h3>
            <div class="vstack gap-2"><a class="btn btn-outline-primary text-start"
                    href="index.php?page=medical_history"><i class="bi bi-file-medical me-2"></i>Medical history</a><a
                    class="btn btn-outline-primary text-start" href="index.php?page=myprescriptions"><i
                        class="bi bi-capsule me-2"></i>Digital prescriptions</a><a
                    class="btn btn-outline-primary text-start" href="index.php?page=notifications"><i
                        class="bi bi-bell me-2"></i>Notification center</a><a class="btn btn-outline-primary text-start"
                    href="index.php?page=reviews"><i class="bi bi-star me-2"></i>Review a doctor</a></div>
        </section>
    </div>
</div>