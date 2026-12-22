<?php
$tables = ['users','departments','patients','doctors','appointments','prescriptions','doctor_schedules','notifications','medical_records','payments','reviews','activity_logs','clinic_settings','appointment_reminders','diagnoses','treatment_notes','follow_ups'];
$available = [];
foreach ($tables as $table) { try { $q = $conn->query('SELECT COUNT(*) FROM `' . $table . '`'); $available[$table] = (int) $q->fetchColumn(); } catch (Throwable $e) {} }
?>
<div class="mb-4">
    <p class="eyebrow mb-1">DATA SAFETY</p>
    <h2 class="mb-1">Backup Management</h2>
    <p class="muted mb-0">Download a portable SQL snapshot before migrations or operational changes.</p>
</div>
<div class="row g-4">
    <div class="col-lg-5">
        <section class="page-card h-100"><span class="metric-icon mb-3"><i class="bi bi-database-check"></i></span>
            <h3>Download a database backup</h3>
            <p class="text-muted">The export includes every original and enhancement table currently available in the
                connected database. Missing migrations are skipped without affecting existing data.</p><a
                class="btn btn-primary" href="index.php?page=backup_download"><i
                    class="bi bi-download me-1"></i>Download SQL snapshot</a>
            <div class="soft-panel mt-4"><small class="text-muted"><strong>Recommended order:</strong><br>1. Download
                    backup<br>2. Run the next migration<br>3. Verify tables and test workflows</small></div>
        </section>
    </div>
    <div class="col-lg-7">
        <section class="page-card">
            <h3 class="mb-3">Available tables</h3>
            <div class="row g-2"><?php foreach ($available as $table => $count): ?><div class="col-sm-6">
                    <div class="soft-panel d-flex justify-content-between align-items-center"><span
                            class="small text-break"><?php echo h($table) ?></span><span
                            class="badge rounded-pill text-bg-light"><?php echo $count ?></span></div>
                </div><?php endforeach; ?></div>
            <p class="text-muted small mt-3 mb-0">Backups are restricted to administrators and each download is recorded
                in Activity Logs.</p>
        </section>
    </div>
</div>