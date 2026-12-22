<?php
    $rows=$conn->query('SELECT * FROM departments ORDER BY department_name')->fetchAll();
?>
<section class="card">
    <h2>Add Department</h2>
    <form method="post">
        <?=field('Department name','department_name','','text',true)?>
        <?=area('Description','description');?>
        <button name="add_department">Add Department</button>
    </form>
    <hr>
    <h2>Departments</h2>
    <?php table(['Name','Description','Action'],$rows,fn($r)=>'<td>'.h($r['department_name']).'</td>
        <td>'.h($r['description']).'</td><td><a href="index.php?page=edit_department&id='.h($r['department_id']).'">Edit</a>
        <form method="post">
        <input type="hidden" name="department_id" value="'.h($r['department_id']).'">
        <button class="danger" name="delete_department">Delete</button>
        </form></td>');
    ?>
</section>