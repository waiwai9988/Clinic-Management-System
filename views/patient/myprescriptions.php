<?php
    $q=$conn->prepare('SELECT pr.*,u.name doctor_name,a.appointment_date FROM prescriptions pr JOIN doctors d ON d.doctor_id=pr.doctor_id JOIN users u ON u.user_id=d.user_id JOIN appointments a ON a.appointment_id=pr.appointment_id WHERE pr.patient_id=? ORDER BY pr.created_at DESC');$q->execute([$_SESSION['patient_id']]);$rows=$q->fetchAll();
?>
<section class="card">
    <h2>My Prescriptions</h2>
    <?php table(['Doctor','Date','Medicine','Dosage','Instructions','Created'],$rows,fn($r)=>'<td>'.h($r['doctor_name']).'</td>
        <td>'.h($r['appointment_date']).'</td><td>'.h($r['medicine']).'</td><td>'.h($r['dosage']).'</td><td>'.h($r['instructions']).'</td>
        <td>'.h($r['created_at']).'</td>');
    ?>
</section>