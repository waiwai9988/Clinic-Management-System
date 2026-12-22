<?php
    $rows=$conn->query('SELECT d.*,u.name,dp.department_name FROM doctors d JOIN users u ON u.user_id=d.user_id LEFT JOIN departments dp ON dp.department_id=d.department_id ORDER BY d.doctor_id DESC')->fetchAll();
?>
<section class="card">
    <div class="section-head">
        <h2>Doctors</h2>
        <a class="btn" href="index.php?page=add_doctor">+ Add Doctor</a>
    </div>
    <?php table(['Doctor','Department','Specialization','Phone','Experience','Action'],$rows,fn($r)=>'<td>'.h($r['name']).'</td><td>'.h($r['department_name']).'</td><td>'.h($r['specialization']).'</td><td>'.h($r['phone']).'</td><td>'.h($r['experience']).'</td><td><a href="index.php?page=edit_doctor&id='.h($r['doctor_id']).'">Edit</a> 
        <form method="post" onsubmit="return confirm(\'Are you sure?Delete doctor?\')">
        <input type="hidden" name="doctor_id" value="'.h($r['doctor_id']).'">
        <button class="danger" name="delete_doctor">Delete</button>
        </form></td>');
    ?>
</section>