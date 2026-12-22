<?php
    $q=$conn->prepare('SELECT d.*,u.name FROM doctors d JOIN users u ON u.user_id=d.user_id WHERE d.doctor_id=?');$q->execute([(int)($_GET['id']??0)]);$r=$q->fetch();$deps=$conn->query('SELECT department_id,department_name FROM departments ORDER BY department_name')->fetchAll();
?>
<section class="card">
    <h2>Edit Doctor</h2>
    <?php if($r):?>
    <form method="post">
        <input type="hidden" name="doctor_id" value="<?=h($r['doctor_id'])?>">
        <?=field('Name','name',$r['name'],'text',true)?>
        <?=options('Department','department_id',$deps,'department_id','department_name',$r['department_id']);?>
        <?=field('Specialization','specialization',$r['specialization'])?>
        <?=field('Phone number','phone',$r['phone'],'tel',true)?>
        <?=field('Experience','experience',$r['experience'],'number')?>
        <button name="update_doctor">Update Doctor</button>
    </form>
    <?php else:?>
    <p>Doctor not found.</p>
    <?php endif;?>
</section>