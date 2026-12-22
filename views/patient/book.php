<?php
    $docs=$conn->query('SELECT d.doctor_id,u.name FROM doctors d JOIN users u ON u.user_id=d.user_id ORDER BY u.name')->fetchAll();
?>
<section class="card">
    <h2>Book Appointment</h2>
    <form method="post">
        <div class="mb-3"><label class="form-label">Doctor</label><select class="form-select" name="doctor_id"
                id="bookingDoctor" required>
                <option value="">Choose doctor</option><?php foreach($docs as $doc): ?><option
                    value="<?php echo (int)$doc['doctor_id'] ?>"><?php echo h($doc['name']) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="alert alert-info small">Choose your preferred date and time. The clinic admin will call the doctor to check availability and confirm your booking.</div>
        <?=field('Appointment date','appointment_date',date('Y-m-d'),'date',true,'min="'.date('Y-m-d').'"')?>
        <?=field('Appointment time','appointment_time','','time',true)?>
        <?=area('Reason','reason');?>
        <button name="book_appointment">Book Appointment</button>
    </form>
</section>