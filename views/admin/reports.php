<?php
$patients = (int) $conn->query('SELECT COUNT(*) FROM patients')->fetchColumn();
$doctors = (int) $conn->query('SELECT COUNT(*) FROM doctors')->fetchColumn();
$appointments = (int) $conn->query('SELECT COUNT(*) FROM appointments')->fetchColumn();
$prescriptions = (int) $conn->query('SELECT COUNT(*) FROM prescriptions')->fetchColumn();
$records = 0; try { $records = (int) $conn->query('SELECT COUNT(*) FROM medical_records')->fetchColumn(); } catch (Throwable $e) {}
$statusRows = $conn->query('SELECT status,COUNT(*) AS total FROM appointments GROUP BY status ORDER BY total DESC')->fetchAll();
$doctorRows = $conn->query('SELECT du.name,COUNT(a.appointment_id) AS visits,SUM(a.status=\'completed\') AS completed FROM doctors d JOIN users du ON du.user_id=d.user_id LEFT JOIN appointments a ON a.doctor_id=d.doctor_id GROUP BY d.doctor_id,du.name ORDER BY visits DESC')->fetchAll();
$monthlyRows = $conn->query("SELECT DATE_FORMAT(appointment_date,'%b %Y') AS month,COUNT(*) AS total FROM appointments GROUP BY YEAR(appointment_date),MONTH(appointment_date) ORDER BY YEAR(appointment_date) DESC,MONTH(appointment_date) DESC LIMIT 6")->fetchAll();
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <p class="eyebrow mb-1">OPERATIONS OVERVIEW</p>
        <h2 class="mb-1">Reports & Analytics</h2>
        <p class="muted mb-0">A focused view of the clinic's current operational health.</p>
    </div><a class="btn btn-outline-primary" href="index.php?page=revenue"><i class="bi bi-cash-stack me-1"></i>Revenue
        dashboard</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-6 col-xl">
        <div class="metric-card"><span class="metric-icon"><i class="bi bi-people"></i></span><span
                class="metric-label">Patients</span><strong class="metric-value"><?php echo $patients ?></strong></div>
    </div>
    <div class="col-6 col-xl">
        <div class="metric-card"><span class="metric-icon"><i class="bi bi-person-badge"></i></span><span
                class="metric-label">Doctors</span><strong class="metric-value"><?php echo $doctors ?></strong></div>
    </div>
    <div class="col-6 col-xl">
        <div class="metric-card"><span class="metric-icon"><i class="bi bi-calendar2-week"></i></span><span
                class="metric-label">Appointments</span><strong
                class="metric-value"><?php echo $appointments ?></strong></div>
    </div>
    <div class="col-6 col-xl">
        <div class="metric-card"><span class="metric-icon"><i class="bi bi-prescription2"></i></span><span
                class="metric-label">Prescriptions</span><strong
                class="metric-value"><?php echo $prescriptions ?></strong></div>
    </div>
    <div class="col-6 col-xl">
        <div class="metric-card"><span class="metric-icon"><i class="bi bi-file-medical"></i></span><span
                class="metric-label">Records</span><strong class="metric-value"><?php echo $records ?></strong></div>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-5">
        <section class="page-card h-100">
            <h3 class="mb-3">Appointment status</h3><?php if (!$statusRows): ?><p class="text-muted small">No
                appointment data yet.</p><?php else: ?><div class="vstack gap-3">
                <?php foreach ($statusRows as $status): ?><div>
                    <div class="d-flex justify-content-between mb-1">
                        <span><?php echo status_badge($status['status']) ?></span><strong><?php echo (int) $status['total'] ?></strong>
                    </div>
                    <div class="progress" role="progressbar">
                        <div class="progress-bar bg-primary"
                            style="width: <?php echo $appointments ? round(((int) $status['total'] / $appointments) * 100) : 0 ?>%">
                        </div>
                    </div>
                </div><?php endforeach; ?></div><?php endif; ?>
        </section>
    </div>
    <div class="col-lg-7">
        <section class="page-card h-100">
            <h3 class="mb-3">Doctor workload</h3>
            <div class="table-wrap">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Doctor</th>
                            <th>Visits</th>
                            <th>Completed</th>
                            <th>Completion rate</th>
                        </tr>
                    </thead>
                    <tbody><?php foreach ($doctorRows as $doctor): ?><tr>
                            <td><?php echo h($doctor['name']) ?></td>
                            <td><?php echo (int) $doctor['visits'] ?></td>
                            <td><?php echo (int) $doctor['completed'] ?></td>
                            <td><?php echo $doctor['visits'] ? round(((int) $doctor['completed'] / (int) $doctor['visits']) * 100) : 0 ?>%
                            </td>
                        </tr><?php endforeach; ?></tbody>
                </table>
            </div>
        </section>
    </div>
    <div class="col-12">
        <section class="page-card">
            <h3 class="mb-3">Monthly appointment volume</h3>
            <div class="row g-3"><?php foreach ($monthlyRows as $month): ?><div class="col-sm-6 col-lg-2">
                    <div class="soft-panel text-center"><strong
                            class="fs-4 text-primary"><?php echo (int) $month['total'] ?></strong><small
                            class="d-block text-muted mt-1"><?php echo h($month['month']) ?></small></div>
                </div><?php endforeach; ?><?php if (!$monthlyRows): ?><p class="text-muted small mb-0">Monthly trends
                    will appear once appointments are created.</p><?php endif; ?></div>
        </section>
    </div>
</div>