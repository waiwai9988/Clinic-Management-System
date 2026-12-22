<?php
$summary = ['paid' => 0, 'pending' => 0, 'refunded' => 0, 'total' => 0];
try { $q = $conn->query("SELECT payment_status,SUM(amount) AS total FROM payments GROUP BY payment_status"); foreach ($q->fetchAll() as $row) { if (isset($summary[$row['payment_status']])) { $summary[$row['payment_status']] = (float) $row['total']; } } $summary['total'] = $summary['paid'] + $summary['pending']; } catch (Throwable $e) {}
$q = $conn->query('SELECT a.appointment_id,a.appointment_date,pu.name AS patient_name,du.name AS doctor_name,COALESCE(py.amount,0) AS amount,COALESCE(py.payment_status,\'unpaid\') AS payment_status FROM appointments a JOIN patients p ON p.patient_id=a.patient_id JOIN users pu ON pu.user_id=p.user_id JOIN doctors d ON d.doctor_id=a.doctor_id JOIN users du ON du.user_id=d.user_id LEFT JOIN payments py ON py.appointment_id=a.appointment_id ORDER BY a.appointment_date DESC LIMIT 30');
$payments = $q->fetchAll();
$monthly = $conn->query("SELECT DATE_FORMAT(COALESCE(paid_at,created_at),'%b %Y') AS month,SUM(amount) AS total FROM payments WHERE payment_status='paid' GROUP BY YEAR(COALESCE(paid_at,created_at)),MONTH(COALESCE(paid_at,created_at)) ORDER BY YEAR(COALESCE(paid_at,created_at)) DESC,MONTH(COALESCE(paid_at,created_at)) DESC LIMIT 6")->fetchAll();
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <p class="eyebrow mb-1">FINANCIAL PULSE</p>
        <h2 class="mb-1">Revenue Dashboard</h2>
        <p class="muted mb-0">Track appointment payments and the clinic's collected revenue.</p>
    </div><a class="btn btn-outline-primary" href="index.php?page=reports"><i class="bi bi-bar-chart me-1"></i>View
        reports</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card"><span class="metric-icon"><i class="bi bi-cash-stack"></i></span><span
                class="metric-label">Collected</span><strong class="metric-value">MMK
                <?php echo h(number_format($summary['paid'], 0)) ?></strong></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card"><span class="metric-icon"><i class="bi bi-hourglass-split"></i></span><span
                class="metric-label">Pending value</span><strong class="metric-value">MMK
                <?php echo h(number_format($summary['pending'], 0)) ?></strong></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card"><span class="metric-icon"><i class="bi bi-arrow-counterclockwise"></i></span><span
                class="metric-label">Refunded</span><strong class="metric-value">MMK
                <?php echo h(number_format($summary['refunded'], 0)) ?></strong></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card"><span class="metric-icon"><i class="bi bi-graph-up-arrow"></i></span><span
                class="metric-label">Tracked value</span><strong class="metric-value">MMK
                <?php echo h(number_format($summary['total'], 0)) ?></strong></div>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-8">
        <section class="page-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Appointment payments</h3><span class="text-muted small">Last 30 appointments</span>
            </div>
            <div class="table-wrap">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Appointment</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Payment</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody><?php foreach ($payments as $payment): ?><tr>
                            <td><?php echo h(date('d M Y', strtotime($payment['appointment_date']))) ?><small
                                    class="d-block text-muted">#<?php echo (int) $payment['appointment_id'] ?></small>
                            </td>
                            <td><?php echo h($payment['patient_name']) ?></td>
                            <td><?php echo h($payment['doctor_name']) ?></td>
                            <td><?php echo status_badge($payment['payment_status']) ?><strong class="d-block mt-1">MMK
                                    <?php echo h(number_format((float) $payment['amount'], 0)) ?></strong></td>
                            <td>
                                <form method="post" class="d-flex flex-wrap gap-1"><input type="hidden"
                                        name="appointment_id"
                                        value="<?php echo (int) $payment['appointment_id'] ?>"><input
                                        class="form-control form-control-sm" style="width:100px" type="number" min="0"
                                        step="100" name="amount"
                                        value="<?php echo h((float) $payment['amount']) ?>"><select
                                        class="form-select form-select-sm" style="width:115px" name="payment_status">
                                        <option value="unpaid"
                                            <?php echo $payment['payment_status']==='unpaid'?'selected':'' ?>>Unpaid
                                        </option>
                                        <option value="pending"
                                            <?php echo $payment['payment_status']==='pending'?'selected':'' ?>>Pending
                                        </option>
                                        <option value="paid"
                                            <?php echo $payment['payment_status']==='paid'?'selected':'' ?>>Paid
                                        </option>
                                        <option value="refunded"
                                            <?php echo $payment['payment_status']==='refunded'?'selected':'' ?>>Refunded
                                        </option>
                                    </select><button class="btn btn-sm btn-primary" name="save_payment" value="1"><i
                                            class="bi bi-check2"></i></button></form>
                            </td>
                        </tr><?php endforeach; ?></tbody>
                </table>
            </div>
        </section>
    </div>
    <div class="col-lg-4">
        <section class="page-card">
            <h3 class="mb-3">Recent paid months</h3><?php if (!$monthly): ?><p class="text-muted small mb-0">Paid
                revenue will be grouped here once payments are recorded.</p><?php else: ?><div class="vstack gap-3">
                <?php foreach ($monthly as $month): ?><div
                    class="d-flex justify-content-between align-items-center soft-panel">
                    <span><?php echo h($month['month']) ?></span><strong>MMK
                        <?php echo h(number_format((float) $month['total'], 0)) ?></strong>
                </div><?php endforeach; ?>
            </div><?php endif; ?>
        </section>
    </div>
</div>