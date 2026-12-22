<?php
    $deps=$conn->query('SELECT department_id,department_name FROM departments ORDER BY department_name')->fetchAll();
?>
<section class="card">
    <h2>Add Doctor</h2>
    <form method="post">
        <?=field('Doctor name','name','','text',true)?>
        <p class="text-muted small">Doctor details are stored for patient bookings. Doctors do not log in; the admin contacts them by phone.</p>
        <?=options('Department','department_id',$deps,'department_id','department_name');?>
        <?=field('Specialization','specialization')?>
        <?=field('Phone number','phone','','tel',true)?>
        <?=field('Experience (years)','experience','0','number',false,'min="0"')?>
        <button name="add_doctor">Add Doctor Information</button>
    </form>
</section>