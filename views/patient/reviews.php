<?php
$pid = (int) ($_SESSION['patient_id'] ?? 0);
$q = $conn->prepare("SELECT a.appointment_id,a.appointment_date,du.name AS doctor_name,d.doctor_id FROM appointments a JOIN doctors d ON d.doctor_id=a.doctor_id JOIN users du ON du.user_id=d.user_id LEFT JOIN reviews r ON r.appointment_id=a.appointment_id AND r.patient_id=a.patient_id WHERE a.patient_id=? AND a.status='completed' AND r.review_id IS NULL ORDER BY a.appointment_date DESC");
$q->execute([$pid]);
$reviewable = $q->fetchAll();
$q = $conn->prepare('SELECT r.*,du.name AS doctor_name FROM reviews r JOIN doctors d ON d.doctor_id=r.doctor_id JOIN users du ON du.user_id=d.user_id WHERE r.patient_id=? ORDER BY r.created_at DESC');
$q->execute([$pid]);
$reviews = $q->fetchAll();
?>
<div class="mb-4">
    <p class="eyebrow mb-1">PATIENT VOICE</p>
    <h2 class="mb-1">Doctor Review & Rating</h2>
    <p class="muted mb-0">Share a thoughtful review after a completed visit.</p>
</div>
<div class="row g-4">
    <div class="col-lg-5">
        <section class="page-card h-100">
            <h3 class="mb-3"><i class="bi bi-star-half text-warning me-2"></i>Rate a completed visit</h3>
            <?php if (!$reviewable): ?><div class="soft-panel">
                <p class="mb-0 text-muted">There are no completed visits waiting for a review.</p>
            </div><?php else: ?><form method="post">
                <div class="mb-3"><label class="form-label">Completed appointment</label><select class="form-select"
                        name="appointment_id" required>
                        <option value="">Choose a visit</option><?php foreach ($reviewable as $row): ?><option
                            value="<?php echo (int) $row['appointment_id'] ?>">Dr. <?php echo h($row['doctor_name']) ?>
                            · <?php echo h(date('d M Y', strtotime($row['appointment_date']))) ?></option>
                        <?php endforeach; ?>
                    </select></div>
                <div class="mb-3"><label class="form-label">Rating</label><select class="form-select" name="rating"
                        required>
                        <option value="">Select rating</option>
                        <option value="5">5 — Excellent</option>
                        <option value="4">4 — Very good</option>
                        <option value="3">3 — Good</option>
                        <option value="2">2 — Needs improvement</option>
                        <option value="1">1 — Poor</option>
                    </select></div>
                <div class="mb-3"><label class="form-label">Feedback <span
                            class="text-muted fw-normal">(optional)</span></label><textarea class="form-control"
                        name="review_text" rows="5" placeholder="What helped you most during the visit?"></textarea>
                </div><button class="btn btn-primary" name="save_review" value="1"><i class="bi bi-send me-1"></i>Submit
                    review</button>
            </form><?php endif; ?>
        </section>
    </div>
    <div class="col-lg-7">
        <section class="page-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Your submitted reviews</h3><span
                    class="badge rounded-pill text-bg-light"><?php echo count($reviews) ?></span>
            </div><?php if (!$reviews): ?><div class="soft-panel">
                <p class="mb-0 text-muted">Your reviews will appear here after submission.</p>
            </div><?php else: ?><div class="vstack gap-3"><?php foreach ($reviews as $review): ?><div
                    class="soft-panel">
                    <div class="d-flex justify-content-between gap-2">
                        <div><strong>Dr. <?php echo h($review['doctor_name']) ?></strong>
                            <div class="text-warning small"><?php echo str_repeat('★', (int) $review['rating']) ?><span
                                    class="text-muted"><?php echo str_repeat('★', 5 - (int) $review['rating']) ?></span>
                            </div>
                        </div><small
                            class="text-muted"><?php echo h(date('d M Y', strtotime($review['created_at']))) ?></small>
                    </div><?php if ($review['review_text']): ?><p class="mt-2 mb-0 text-muted">
                        “<?php echo h($review['review_text']) ?>”</p><?php endif; ?>
                </div><?php endforeach; ?></div><?php endif; ?>
        </section>
    </div>
</div>