<?php
$doctors = $conn->query("SELECT d.doctor_id,u.name,d.specialization FROM doctors d JOIN users u ON u.user_id=d.user_id ORDER BY u.name")->fetchAll();
$editSchedule = null;
if (isset($_GET['edit'])) {
    $q = $conn->prepare('SELECT * FROM doctor_schedules WHERE schedule_id=?');
    $q->execute([(int)$_GET['edit']]);
    $editSchedule = $q->fetch() ?: null;
}
$rows = $conn->query("SELECT s.*,u.name AS doctor_name,d.specialization FROM doctor_schedules s JOIN doctors d ON d.doctor_id=s.doctor_id JOIN users u ON u.user_id=d.user_id ORDER BY u.name,s.day_of_week,s.start_time")->fetchAll();
$days = [1=>'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday',6=>'Saturday',7=>'Sunday'];
?>
<section class="card shadow-sm border-0 mb-4">
 <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"><div><h2 class="h4 mb-1">Doctor Schedule Management</h2><p class="text-muted mb-0">Set the weekly clinic hours patients can see when booking.</p></div><span class="badge text-bg-info">Admin</span></div>
 <?php if (!$doctors): ?><div class="alert alert-warning">Add a doctor first before creating a schedule.</div><?php else: ?>
 <form method="post" class="row g-3">
  <input type="hidden" name="schedule_id" value="<?= h($editSchedule['schedule_id'] ?? '') ?>">
  <div class="col-md-4"><label class="form-label">Doctor</label><select name="doctor_id" class="form-select" required><option value="">Choose doctor</option><?php foreach($doctors as $d): ?><option value="<?= (int)$d['doctor_id'] ?>" <?= (int)($editSchedule['doctor_id'] ?? 0)===(int)$d['doctor_id']?'selected':'' ?>><?= h($d['name']) ?><?= $d['specialization'] ? ' — '.h($d['specialization']) : '' ?></option><?php endforeach; ?></select></div>
  <div class="col-md-3"><label class="form-label">Day of week</label><select name="day_of_week" class="form-select" required><?php foreach($days as $n=>$day): ?><option value="<?= $n ?>" <?= (int)($editSchedule['day_of_week'] ?? 1)===$n?'selected':'' ?>><?= h($day) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-2"><label class="form-label">Start time</label><input type="time" name="start_time" class="form-control" value="<?= h(isset($editSchedule['start_time']) ? substr($editSchedule['start_time'],0,5) : '09:00') ?>" required></div>
  <div class="col-md-2"><label class="form-label">End time</label><input type="time" name="end_time" class="form-control" value="<?= h(isset($editSchedule['end_time']) ? substr($editSchedule['end_time'],0,5) : '12:00') ?>" required></div>
  <div class="col-md-1 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" id="activeSchedule" <?= !isset($editSchedule['is_active']) || (int)$editSchedule['is_active']===1?'checked':'' ?>><label class="form-check-label" for="activeSchedule">Active</label></div></div>
  <div class="col-12 d-flex gap-2"><button class="btn btn-primary" name="save_admin_schedule" value="1"><i class="bi bi-save me-1"></i><?= $editSchedule?'Update Schedule':'Add Schedule' ?></button><?php if($editSchedule): ?><a class="btn btn-outline-secondary" href="index.php?page=schedules">Cancel</a><?php endif; ?></div>
 </form><?php endif; ?>
</section>
<section class="card shadow-sm border-0"><h2 class="h5 mb-3">Published Weekly Schedules</h2>
 <div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Doctor</th><th>Specialization</th><th>Day</th><th>Clinic Hours</th><th>Status</th><th>Actions</th></tr></thead><tbody>
 <?php if(!$rows): ?><tr><td colspan="6" class="text-center text-muted py-4">No schedules added yet.</td></tr><?php else: foreach($rows as $r): ?><tr><td><?= h($r['doctor_name']) ?></td><td><?= h($r['specialization']) ?></td><td><?= h($days[(int)$r['day_of_week']] ?? 'Unknown') ?></td><td><?= h(date('g:i A',strtotime($r['start_time']))) ?> – <?= h(date('g:i A',strtotime($r['end_time']))) ?></td><td><?= (int)$r['is_active'] ? '<span class="badge text-bg-success">Active</span>' : '<span class="badge text-bg-secondary">Inactive</span>' ?></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="index.php?page=schedules&edit=<?= (int)$r['schedule_id'] ?>">Edit</a> <form method="post" class="d-inline" onsubmit="return confirm('Delete this schedule?')"><input type="hidden" name="schedule_id" value="<?= (int)$r['schedule_id'] ?>"><button class="btn btn-sm btn-outline-danger" name="delete_admin_schedule" value="1">Delete</button></form></td></tr><?php endforeach; endif; ?>
 </tbody></table></div>
</section>
