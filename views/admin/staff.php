<?php
$q = $conn->query("SELECT u.user_id,u.name,u.email,u.role,u.created_at,d.doctor_id,d.specialization,d.phone,dp.department_name FROM users u LEFT JOIN doctors d ON d.user_id=u.user_id LEFT JOIN departments dp ON dp.department_id=d.department_id WHERE u.role IN ('admin','doctor') ORDER BY u.role,u.name");
$staff = $q->fetchAll();
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <p class="eyebrow mb-1">PEOPLE & PERMISSIONS</p>
        <h2 class="mb-1">Staff Management</h2>
        <p class="muted mb-0">Keep the clinical and administration directory visible in one place.</p>
    </div><a class="btn btn-primary" href="index.php?page=add_doctor"><i class="bi bi-person-plus me-1"></i>Add
        doctor</a>
</div>
<section class="page-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Staff directory</h3><span class="badge rounded-pill text-bg-light"><?php echo count($staff) ?>
            people</span>
    </div>
    <div class="table-wrap">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Staff member</th>
                    <th>Role</th>
                    <th>Department / specialty</th>
                    <th>Phone</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody><?php foreach ($staff as $member): ?><tr>
                    <td>
                        <div class="d-flex align-items-center gap-2"><span
                                class="user-avatar bg-primary text-white"><?php echo h(strtoupper(substr($member['name'], 0, 1))) ?></span><span><strong><?php echo h($member['name']) ?></strong><small
                                    class="d-block text-muted"><?php echo h($member['email']) ?></small></span></div>
                    </td>
                    <td><span
                            class="badge rounded-pill <?php echo $member['role'] === 'admin' ? 'text-bg-dark' : 'text-bg-info' ?>"><?php echo h(ucfirst($member['role'])) ?></span>
                    </td>
                    <td><?php echo h($member['department_name'] ?: $member['specialization'] ?: 'Administration') ?>
                    </td>
                    <td><?php echo h($member['phone'] ?: '—') ?></td>
                    <td><?php echo h(date('d M Y', strtotime($member['created_at']))) ?></td>
                    <td><?php if ($member['doctor_id']): ?><a class="btn btn-sm btn-outline-primary"
                            href="index.php?page=edit_doctor&amp;id=<?php echo (int) $member['doctor_id'] ?>">Edit
                            profile</a><?php else: ?><span class="text-muted small">Admin account</span><?php endif; ?>
                    </td>
                </tr><?php endforeach; ?></tbody>
        </table>
    </div>
</section>