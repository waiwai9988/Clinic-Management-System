<?php
$allowedStatus = isset($allowedStatus) && is_array($allowedStatus) ? $allowedStatus : ['pending','confirmed','completed','cancelled'];
$rows = $conn->query('SELECT a.*,pu.name patient_name,du.name doctor_name,d.phone doctor_phone FROM appointments a JOIN patients p ON p.patient_id=a.patient_id JOIN users pu ON pu.user_id=p.user_id JOIN doctors d ON d.doctor_id=a.doctor_id JOIN users du ON du.user_id=d.user_id ORDER BY a.appointment_date DESC,a.appointment_time DESC')->fetchAll();
?>
<section class="page-card">
    <h2>Patient Booking Requests</h2><p class="text-muted small">Call the doctor using the phone number, check availability, then update the booking status.</p>
    <?php table(['Patient','Doctor','Doctor phone','Date','Time','Reason','Status','Actions'], $rows, function($r) use ($allowedStatus) {
        $id=(int)$r['appointment_id'];
        $statuses=implode('',array_map(fn($st)=>'<option value="'.h($st).'" '.($st===$r['status']?'selected':'').'>'.h(ucfirst($st)).'</option>',$allowedStatus));
        return '<td>'.h($r['patient_name']).'</td><td>'.h($r['doctor_name']).'</td><td>'.(!empty($r['doctor_phone']) ? '<a href="tel:'.h($r['doctor_phone']).'">'.h($r['doctor_phone']).' · Call</a>' : '<span class="text-muted">No phone number</span>').'</td><td>'.h($r['appointment_date']).'</td><td>'.h(substr($r['appointment_time'],0,5)).'</td><td>'.h($r['reason']).'</td><td>'.h($r['status']).'</td><td>
        <details class="mb-2"><summary class="btn btn-sm btn-outline-primary">Edit details</summary>
        <form method="post" class="vstack gap-2 mt-2"><input type="hidden" name="appointment_id" value="'.$id.'">
        <input class="form-control form-control-sm" type="date" name="appointment_date" value="'.h($r['appointment_date']).'" required>
        <input class="form-control form-control-sm" type="time" name="appointment_time" value="'.h(substr($r['appointment_time'],0,5)).'" required>
        <textarea class="form-control form-control-sm" name="reason" rows="2">'.h($r['reason']).'</textarea>
        <button class="btn btn-sm btn-primary" name="update_admin_appointment" value="1">Update</button></form></details>
        <form method="post" class="d-flex flex-wrap gap-1"><input type="hidden" name="appointment_id" value="'.$id.'">
        <select class="form-select form-select-sm" name="status">'.$statuses.'</select><button class="btn btn-sm btn-success" name="update_status" value="1">Save status</button>
        <button class="btn btn-sm btn-outline-danger" name="delete_admin_appointment" value="1" onclick="return confirm(\'Delete this appointment?\')">Delete</button></form></td>';
    }); ?>
</section>