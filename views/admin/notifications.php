<?php
$users = $conn->query("SELECT user_id,name,email,role FROM users WHERE role IN ('patient','doctor','admin') ORDER BY name")->fetchAll();
$notifications = $conn->query('SELECT n.*,u.name AS user_name,u.role FROM notifications n JOIN users u ON u.user_id=n.user_id ORDER BY n.created_at DESC LIMIT 80')->fetchAll();
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <p class="eyebrow mb-1">CLINIC COMMUNICATIONS</p>
        <h2 class="mb-1">Notification Management</h2>
        <p class="muted mb-0">Send clear updates to the right people and keep the center tidy.</p>
    </div><a class="btn btn-outline-primary" href="index.php?page=activity_logs"><i
            class="bi bi-clock-history me-1"></i>View activity</a>
</div>
<div class="row g-4">
    <div class="col-lg-5">
        <section class="page-card">
            <h3 class="mb-3"><i class="bi bi-megaphone text-primary me-2"></i>Send notification</h3>
            <form method="post">
                <div class="mb-3"><label class="form-label">Audience</label><select class="form-select"
                        name="target_role">
                        <option value="all">Everyone</option>
                        <option value="patient">Patients</option>
                        <option value="doctor">Doctors</option>
                        <option value="admin">Administrators</option>
                    </select></div>
                <div class="mb-3"><label class="form-label">Or send to one user <span
                            class="fw-normal text-muted">(optional)</span></label><select class="form-select"
                        name="user_id">
                        <option value="0">No individual selected</option><?php foreach ($users as $user): ?><option
                            value="<?php echo (int) $user['user_id'] ?>"><?php echo h($user['name']) ?> ·
                            <?php echo h($user['role']) ?></option><?php endforeach; ?>
                    </select></div>
                <div class="mb-3"><label class="form-label">Title</label><input class="form-control" name="title"
                        required placeholder="Clinic update"></div>
                <div class="mb-3"><label class="form-label">Message</label><textarea class="form-control" name="message"
                        rows="5" required placeholder="Write a concise update..."></textarea></div><button
                    class="btn btn-primary" name="create_notification" value="1"><i class="bi bi-send me-1"></i>Send
                    notification</button>
            </form>
        </section>
    </div>
    <div class="col-lg-7">
        <section class="page-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Recent notifications</h3><span
                    class="badge rounded-pill text-bg-light"><?php echo count($notifications) ?> shown</span>
            </div>
            <div class="vstack gap-2"><?php foreach ($notifications as $notification): ?><div class="notification-row">
                    <div class="d-flex justify-content-between gap-3">
                        <div><strong><?php echo h($notification['title']) ?></strong><small
                                class="d-block text-muted">To <?php echo h($notification['user_name']) ?> ·
                                <?php echo h($notification['role']) ?> ·
                                <?php echo h(date('d M Y, H:i', strtotime($notification['created_at']))) ?></small>
                            <p class="mb-0 mt-2 text-muted small"><?php echo h($notification['message']) ?></p>
                        </div>
                        <form method="post"><input type="hidden" name="notification_id"
                                value="<?php echo (int) $notification['notification_id'] ?>"><button
                                class="btn btn-sm btn-outline-danger" name="delete_notification" value="1"
                                title="Delete"><i class="bi bi-trash"></i></button></form>
                    </div>
                </div><?php endforeach; ?><?php if (!$notifications): ?><p class="text-muted small mb-0">No
                    notifications have been sent.</p><?php endif; ?></div>
        </section>
    </div>
</div>