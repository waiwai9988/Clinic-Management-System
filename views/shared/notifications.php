<?php
$uid = (int) ($_SESSION['user_id'] ?? 0);
$q = $conn->prepare('SELECT * FROM notifications WHERE user_id=? ORDER BY is_read ASC, created_at DESC');
$q->execute([$uid]);
$notifications = $q->fetchAll();
$unread = count(array_filter($notifications, static fn($n) => (int) $n['is_read'] === 0));
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <p class="eyebrow mb-1">STAY INFORMED</p>
        <h2 class="mb-1">Notification Center</h2>
        <p class="muted mb-0">Appointment updates, reminders and important clinic messages for your account.</p>
    </div><?php if ($unread): ?><form method="post"><button class="btn btn-outline-primary"
            name="mark_all_notifications_read" value="1"><i class="bi bi-check2-all me-1"></i>Mark all read</button>
    </form><?php endif; ?>
</div>
<div class="row g-4">
    <div class="col-12">
        <section class="page-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">All notifications</h3><span
                    class="badge rounded-pill text-bg-light"><?php echo $unread ?> unread</span>
            </div><?php if (!$notifications): ?><div class="soft-panel text-center py-5"><i
                    class="bi bi-inbox display-6 text-primary"></i>
                <p class="mt-3 mb-0 text-muted">You are all caught up.</p>
            </div><?php else: ?><div class="vstack gap-2"><?php foreach ($notifications as $notification): ?><div
                    class="notification-row <?php echo (int) $notification['is_read'] ? '' : 'notification-unread' ?>">
                    <div class="d-flex gap-3"><span class="metric-icon flex-shrink-0"><i
                                class="bi bi-<?php echo $notification['type'] === 'appointment_reminder' ? 'calendar-check' : 'info-circle' ?>"></i></span>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between gap-2">
                                <strong><?php echo h($notification['title']) ?></strong><small
                                    class="text-muted"><?php echo h(date('d M Y, h:i A', strtotime($notification['created_at']))) ?></small>
                            </div>
                            <p class="mb-2 text-muted small"><?php echo nl2br(h($notification['message'])) ?></p>
                            <?php if (!(int) $notification['is_read']): ?><form method="post"><input type="hidden"
                                    name="notification_id"
                                    value="<?php echo (int) $notification['notification_id'] ?>"><button
                                    class="btn btn-sm btn-outline-secondary" name="mark_notification_read"
                                    value="1">Mark as read</button></form><?php endif; ?>
                        </div>
                    </div>
                </div><?php endforeach; ?></div><?php endif; ?>
        </section>
    </div>
</div>