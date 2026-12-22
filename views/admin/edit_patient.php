<?php
    $q=$conn->prepare('SELECT p.*,u.name,u.email FROM patients p JOIN users u ON u.user_id=p.user_id WHERE p.patient_id=?');$q->execute([(int)($_GET['id']??0)]);$r=$q->fetch();
?>
<section class="card">
    <h2>Edit Patient</h2>
    <?php if($r):?>
    <form method="post">
        <input type="hidden" name="patient_id" value="<?=h($r['patient_id'])?>">
        <?=field('Name','name',$r['name'],'text',true)?>
        <?=field('Email','email',$r['email'],'email',true)?>
        <?=field('Gender','gender',$r['gender'])?>
        <?=field('Date of birth','date_of_birth',$r['date_of_birth'],'date')?>
        <?=field('Phone','phone',$r['phone'])?>
        <?=area('Address','address',$r['address']);?>
        <button name="update_patient">Update Patient</button>
    </form>
    <?php else:?>
    <p>Patient not found.</p>
    <?php endif;?>
</section>