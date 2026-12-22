<?php
    $role  = isset($role) && $role !== '' ? (string) $role : (string) ($_SESSION['role'] ?? '');
    $stats = [];
    if ($role === 'admin') {$stats = [];foreach (['Patients' => 'patients', 'Doctors' => 'doctors', 'Appointments' => 'appointments', 'Departments' => 'departments'] as $label => $t) {
    $stats[$label] = (int) $conn->query("SELECT COUNT(*) FROM {$t}")->fetchColumn();
    }
    } elseif ($role === 'doctor') {$q = $conn->prepare('SELECT COUNT(*) FROM appointments WHERE doctor_id=?');
    $q->execute([(int) ($_SESSION['doctor_id'] ?? 0)]);
    $total = (int) $q->fetchColumn();
    $q     = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND status='pending'");
    $q->execute([(int) ($_SESSION['doctor_id'] ?? 0)]);

    $pending = (int) $q->fetchColumn();
    $stats   = ['My Appointments' => $total, 'Pending' => $pending];}
     else { $q = $conn->prepare('SELECT COUNT(*) FROM appointments WHERE patient_id=?');
    $q->execute([(int) ($_SESSION['patient_id'] ?? 0)]);
    $stats = ['My Appointments' => (int) $q->fetchColumn()];
    $q     = $conn->prepare('SELECT COUNT(*) FROM prescriptions WHERE patient_id=?');
    $q->execute([(int) ($_SESSION['patient_id'] ?? 0)]);
    $stats['Prescriptions'] = (int) $q->fetchColumn();}
?>
<div class="stats">
    <?php foreach ($stats as $k => $v): ?>
    <div class="card stat-card">
        <span><?php echo h($k)?></span>
        <strong><?php echo h($v)?></strong>
    </div><?php endforeach; ?>
</div>
<section class="card">
    <h2>Quick actions</h2>
    <?php if ($role === 'patient'): ?>
    <a class="btn" href="index.php?page=book">Book an appointment</a>
    <a class="btn secondary" href="index.php?page=doctors">View doctors</a>
    <?php elseif ($role === 'doctor'): ?>
    <a class="btn" href="index.php?page=doctor_appointments">Manage appointments</a>
    <?php else: ?>
    <a class="btn" href="index.php?page=add_doctor">Add doctor</a>
    <a class="btn secondary" href="index.php?page=departments">Manage departments</a>
    <?php endif; ?>
</section>