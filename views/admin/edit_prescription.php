<?php
    $q=$conn->prepare('SELECT * FROM prescriptions WHERE prescription_id=?');$q->execute([(int)($_GET['id']??0)]);$r=$q->fetch();
?>
<section class="card">
    <h2>Edit Prescription</h2>
    <?php if($r):?>
    <form method="post">
        <input type="hidden" name="prescription_id" value="<?=h($r['prescription_id'])?>">
        <?=field('Medicine','medicine',$r['medicine'],'text',true)?>
        <?=field('Dosage','dosage',$r['dosage'])?>
        <?=area('Instructions','instructions',$r['instructions']);?>
        <button name="update_prescription">Update Prescription</button>
    </form>
    <?php else:?>
    <p>Prescription not found.</p>
    <?php endif;?>
</section>