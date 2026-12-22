<?php
    $appointmentId = (int) ($_GET['appointment_id'] ?? 0);
    $q             = $conn->prepare("SELECT * FROM appointments WHERE appointment_id=? AND patient_id=? AND status='pending' LIMIT 1");
    $q->execute([$appointmentId, $_SESSION['patient_id']]);
    $appointment = $q->fetch();
if (! $appointment): ?>
<section class="card">
    <h2>Edit Appointment</h2>
    <p>This appointment cannot be edited. Only your pending appointments can be changed.</p><a class="btn secondary"
        href="index.php?page=myappointments">Back to My Appointments</a>
</section>
<?php else:
    $docs = $conn->query('SELECT d.doctor_id,u.name FROM doctors d JOIN users u ON u.user_id=d.user_id ORDER BY u.name')->fetchAll();
?>
<section class="card">
    <h2>Edit Appointment</h2>
    <form method="post" action="index.php?page=myappointments">
        <input type="hidden" name="appointment_id" value="<?php echo h($appointment['appointment_id'])?>">
        <?php echo options('Doctor','doctor_id',$docs,'doctor_id','name',$appointment['doctor_id']);?>
        <?php echo field('Appointment date','appointment_date',$appointment['appointment_date'],'date',true,'min="'.date('Y-m-d').'"')?>
        <?php echo field('Appointment time','appointment_time',substr((string)$appointment['appointment_time'],0,5),'time',true)?>
        <?php echo area('Reason','reason',$appointment['reason']);?>
        <button name="update_appointment">Save Changes</button>
        <a class="btn secondary" href="index.php?page=myappointments">Cancel</a>
    </form>
</section>
<?php endif; ?>