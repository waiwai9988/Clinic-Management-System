<?php
$q = $conn->query('SELECT al.*,u.name AS user_name FROM activity_logs al LEFT JOIN users u ON u.user_id=al.user_id ORDER BY al.created_at DESC LIMIT 100');
$logs = $q->fetchAll();
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <p class="eyebrow mb-1">AUDIT TRAIL</p>
        <h2 class="mb-1">Activity Logs</h2>
        <p class="muted mb-0">Recent module actions recorded by the clinic system.</p>
    </div><span class="badge rounded-pill text-bg-light">Last 100 entries</span>
</div>
<section class="page-card">
    <div class="table-wrap">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>When</th>
                    <th>Actor</th>
                    <th>Action</th>
                    <th>Entity</th>
                    <th>Details</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody><?php foreach ($logs as $log): ?><tr>
                    <td class="text-nowrap"><?php echo h(date('d M Y, H:i', strtotime($log['created_at']))) ?></td>
                    <td><?php echo h($log['user_name'] ?: 'System') ?></td>
                    <td><span class="badge rounded-pill text-bg-light"><?php echo h($log['action']) ?></span></td>
                    <td><?php echo h($log['entity_type'] ?: '—') ?><?php if ($log['entity_id']): ?><small
                            class="d-block text-muted">#<?php echo h($log['entity_id']) ?></small><?php endif; ?></td>
                    <td><?php echo h($log['details'] ?: '—') ?></td>
                    <td class="text-muted small"><?php echo h($log['ip_address'] ?: '—') ?></td>
                </tr><?php endforeach; ?><?php if (!$logs): ?><tr>
                    <td colspan="6" class="text-muted">No activity has been recorded yet.</td>
                </tr><?php endif; ?></tbody>
        </table>
    </div>
</section>