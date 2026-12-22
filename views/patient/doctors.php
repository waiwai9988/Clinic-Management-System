<?php
    $rows=$conn->query('SELECT d.doctor_id,d.specialization,d.phone,d.experience,u.name,dp.department_name FROM doctors d JOIN users u ON d.user_id=u.user_id LEFT JOIN departments dp ON d.department_id=dp.department_id ORDER BY u.name')->fetchAll();
    $scheduleQuery = $conn->prepare('SELECT day_of_week,start_time,end_time FROM doctor_schedules WHERE doctor_id=? AND is_active=1 ORDER BY day_of_week,start_time');
    $dayNames = [1=>'Mon',2=>'Tue',3=>'Wed',4=>'Thu',5=>'Fri',6=>'Sat',7=>'Sun'];
?>
<section class="card">
    <h2>Available Doctors</h2>
    <?php table(['Doctor','Department','Specialization','Phone','Experience','Availability'], $rows,function($r) use ($scheduleQuery,$dayNames) {
        $scheduleQuery->execute([(int)$r['doctor_id']]); $items=$scheduleQuery->fetchAll();
        $availability = $items ? implode('<br>', array_map(fn($x)=>h($dayNames[(int)$x['day_of_week']]??'').': '.h(substr($x['start_time'],0,5)).'–'.h(substr($x['end_time'],0,5)), $items)) : '<span class="text-muted">Not published</span>';
        return '<td>'.h($r['name']).'</td><td>'.h($r['department_name']).'</td><td>'.h($r['specialization']).'</td><td>'.h($r['phone']).'</td><td>'.h($r['experience']).' years</td><td>'.$availability.'</td>';
    });
    ?>
</section>