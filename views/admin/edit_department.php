<?php
    $q=$conn->prepare('SELECT * FROM departments WHERE department_id=?');$q->execute([(int)($_GET['id']??0)]);$r=$q->fetch();
?>
<section class="card">
    <h2>Edit Department</h2>
    <?php if($r):?>
    <form method="post">
        <input type="hidden" name="department_id" value="<?=h($r['department_id'])?>">
        <?=field('Department name','department_name',$r['department_name'],'text',true)?>
        <?=area('Description','description',$r['description']);?>
        <button name="update_department">Update Department</button>
    </form>
    <?php else:?>
    <p>Department not found.</p>
    <?php endif;?>
</section>