<?php
    $rows=$conn->query('SELECT pr.*,pu.name patient_name,du.name doctor_name FROM prescriptions pr JOIN patients p ON p.patient_id=pr.patient_id JOIN users pu ON pu.user_id=p.user_id JOIN doctors d ON d.doctor_id=pr.doctor_id JOIN users du ON du.user_id=d.user_id ORDER BY pr.created_at DESC')->fetchAll();
?>
<section class="card">
    <h2>All Prescriptions</h2>
    <?php table(['Patient','Doctor','Medicine','Dosage','Instructions','Created','Action'],$rows,fn($r)=>'<td>'.h($r['patient_name']).'</td>
        <td>'.h($r['doctor_name']).'</td><td>'.h($r['medicine']).'</td><td>'.h($r['dosage']).'</td><td>'.h($r['instructions']).'</td>
        <td>'.h($r['created_at']).'</td><td><a href="index.php?page=edit_prescription&id='.h($r['prescription_id']).'">Edit</a> 
        <form method="post">
            <input type="hidden" name="prescription_id" value="'.h($r['prescription_id']).'">
            <button class="danger" name="delete_prescription">Delete</button>
        </form></td>');
    ?>
</section>