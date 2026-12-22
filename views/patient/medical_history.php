<?php
$pid = (int) ($_SESSION['patient_id'] ?? 0);
$q = $conn->prepare('SELECT mr.*,du.name AS doctor_name FROM medical_records mr LEFT JOIN doctors d ON d.doctor_id=mr.doctor_id LEFT JOIN users du ON du.user_id=d.user_id WHERE mr.patient_id=? ORDER BY mr.created_at DESC');
$q->execute([$pid]);
$records = $q->fetchAll();
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <p class="eyebrow mb-1">YOUR CARE JOURNEY</p>
        <h2 class="mb-1">Medical History</h2>
        <p class="muted mb-0">Review your clinical records and download a personal copy when needed.</p>
    </div>
    <a class="btn btn-outline-primary" href="index.php?page=reviews"><i class="bi bi-star me-1"></i>Review a doctor</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="metric-card"><span class="metric-icon"><i class="bi bi-file-medical"></i></span><span
                class="metric-label">Total records</span><strong
                class="metric-value"><?php echo count($records) ?></strong></div>
    </div>
    <div class="col-md-4">
        <div class="metric-card"><span class="metric-icon"><i class="bi bi-calendar3"></i></span><span
                class="metric-label">Latest update</span><strong
                class="metric-value fs-5"><?php echo $records ? h(date('d M Y', strtotime($records[0]['created_at']))) : '—' ?></strong>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card"><span class="metric-icon"><i class="bi bi-shield-check"></i></span><span
                class="metric-label">Access</span><strong class="metric-value fs-5">Private</strong></div>
    </div>
</div>
<section class="page-card">
    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
        <h3 class="mb-0">Clinical records</h3><span
            class="badge rounded-pill text-bg-light"><?php echo count($records) ?>
            record<?php echo count($records) === 1 ? '' : 's' ?></span>
    </div>
    <?php if (!$records): ?>
    <div class="soft-panel text-center py-5"><i class="bi bi-file-earmark-medical display-6 text-primary"></i>
        <h3 class="mt-3">No medical records yet</h3>
        <p class="muted mb-0">Your doctor can add a record after a consultation.</p>
    </div>
    <?php else: ?>
    <div class="accordion" id="recordsAccordion">
        <?php foreach ($records as $index => $record): ?>
        <div class="accordion-item border-0 border-bottom">
            <h2 class="accordion-header" id="recordHeading<?php echo $record['record_id'] ?>"><button
                    class="accordion-button <?php echo $index ? 'collapsed' : '' ?> px-0" type="button"
                    data-bs-toggle="collapse" data-bs-target="#record<?php echo $record['record_id'] ?>"><span
                        class="me-3"><i
                            class="bi bi-clipboard2-pulse text-primary"></i></span><span><strong><?php echo h($record['diagnosis'] ?: 'Clinical consultation') ?></strong><small
                            class="d-block text-muted"><?php echo h(date('d M Y, h:i A', strtotime($record['created_at']))) ?>
                            · Dr. <?php echo h($record['doctor_name'] ?: 'Clinic team') ?></small></span></button></h2>
            <div id="record<?php echo $record['record_id'] ?>"
                class="accordion-collapse collapse <?php echo !$index ? 'show' : '' ?>"
                data-bs-parent="#recordsAccordion">
                <div class="accordion-body px-0 pt-1 pb-4">
                    <div class="row g-3">
                        <div class="col-md-4"><small
                                class="text-muted d-block">Allergies</small><span><?php echo h($record['allergies'] ?: 'Not recorded') ?></span>
                        </div>
                        <div class="col-md-4"><small class="text-muted d-block">Blood
                                group</small><span><?php echo h($record['blood_group'] ?: 'Not recorded') ?></span>
                        </div>
                        <div class="col-md-4 text-md-end"><a class="btn btn-sm btn-outline-primary"
                                href="index.php?page=download_record&amp;id=<?php echo (int) $record['record_id'] ?>"><i
                                    class="bi bi-download me-1"></i>Download CSV</a></div>
                        <div class="col-12"><small class="text-muted d-block">Clinical notes</small>
                            <p class="mb-0"><?php echo nl2br(h($record['notes'] ?: 'No additional notes.')) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>