<?php
    $rows=$conn->query('SELECT p.*,u.name,u.email FROM patients p JOIN users u ON p.user_id=u.user_id ORDER BY p.patient_id DESC')->fetchAll();
?>
<section class="card">
    <h2>Patients</h2>
    <?php table(['Name','Email','Gender','DOB','Phone','Address','Action'],$rows,fn($r)=>'<td>'.h($r['name']).'</td>
        <td>'.h($r['email']).'</td><td>'.h($r['gender']).'</td><td>'.h($r['date_of_birth']).'</td><td>'.h($r['phone']).'</td><td>'.h($r['address']).'</td>
        <td><a href="index.php?page=edit_patient&id='.h($r['patient_id']).'">Edit</a> 
        <form method="post" onsubmit="return confirm(\'Delete patient?\')">
            <input type="hidden" name="patient_id" value="'.h($r['patient_id']).'">
            <button class="danger" name="delete_patient">Delete</button>
        </form></td>');
    ?>
</section>