<?php
$stats = [];
foreach (['Patients'=>'patients','Doctors'=>'doctors','Appointments'=>'appointments','Departments'=>'departments','Prescriptions'=>'prescriptions'] as $label => $table) { $stats[$label] = (int) $conn->query("SELECT COUNT(*) FROM {$table}")->fetchColumn(); }
$pending = (int) $conn->query("SELECT COUNT(*) FROM appointments WHERE status='pending'")->fetchColumn();
$revenue = 0; try { $revenue = (float) $conn->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_status='paid'")->fetchColumn(); } catch (Throwable $e) {}
?>
<section class="page-card mb-4">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <p class="eyebrow mb-1">CLINIC OPERATIONS</p>
            <h2 class="mb-2">Admin Dashboard</h2>
            <p class="muted mb-0">A calm command center for people, appointments, revenue, and system health.</p>
        </div>
        <div class="col-lg-4 text-lg-end"><a class="btn btn-primary" href="index.php?page=reports"><i
                    class="bi bi-bar-chart me-1"></i>Open analytics</a></div>
    </div>
</section>
<div class="row g-3 mb-4">
    <?php $icons=['Patients'=>'people','Doctors'=>'person-badge','Appointments'=>'calendar2-week','Departments'=>'diagram-3','Prescriptions'=>'prescription2']; foreach ($stats as $label=>$value): ?>
    <div class="col-6 col-xl">
        <div class="metric-card"><span class="metric-icon"><i
                    class="bi bi-<?php echo $icons[$label] ?>"></i></span><span
                class="metric-label"><?php echo h($label) ?></span><strong
                class="metric-value"><?php echo h($value) ?></strong></div>
    </div><?php endforeach; ?>
</div>
<div class="row g-4">
    <div class="col-lg-5">
        <section class="page-card h-100">
            <h3 class="mb-3">Today’s priorities</h3>
            <div class="vstack gap-3">
                <div class="soft-panel d-flex justify-content-between"><span><i
                            class="bi bi-hourglass-split text-warning me-2"></i>Pending
                        appointments</span><strong><?php echo $pending ?></strong></div>
                <div class="soft-panel d-flex justify-content-between"><span><i
                            class="bi bi-cash-stack text-success me-2"></i>Collected revenue</span><strong>MMK
                        <?php echo h(number_format($revenue,0)) ?></strong></div>
            </div><a class="btn btn-outline-primary w-100 mt-3" href="index.php?page=appointments">Review
                appointments</a>
        </section>
    </div>
    <div class="col-lg-7">
        <section class="page-card h-100">
            <h3 class="mb-3">Management tools</h3>
            <div class="row g-2">
                <div class="col-sm-6"><a class="btn btn-outline-primary w-100 text-start"
                        href="index.php?page=revenue"><i class="bi bi-graph-up-arrow me-2"></i>Revenue dashboard</a>
                </div>
                <div class="col-sm-6"><a class="btn btn-outline-primary w-100 text-start" href="index.php?page=staff"><i
                            class="bi bi-person-gear me-2"></i>Staff management</a></div>
                <div class="col-sm-6"><a class="btn btn-outline-primary w-100 text-start"
                        href="index.php?page=settings"><i class="bi bi-sliders me-2"></i>System settings</a></div>
                <div class="col-sm-6"><a class="btn btn-outline-primary w-100 text-start"
                        href="index.php?page=admin_notifications"><i class="bi bi-megaphone me-2"></i>Notifications</a>
                </div>
                <div class="col-sm-6"><a class="btn btn-outline-primary w-100 text-start"
                        href="index.php?page=activity_logs"><i class="bi bi-clock-history me-2"></i>Activity logs</a>
                </div>
                <div class="col-sm-6"><a class="btn btn-outline-primary w-100 text-start"
                        href="index.php?page=backups"><i class="bi bi-database-check me-2"></i>Backup management</a>
                </div>
            </div>
        </section>
    </div>
</div>