<?php
$role = isset($role) && $role !== '' ? (string)$role : (string)($_SESSION['role'] ?? '');
?>
<header class="top">
    <a class="brand-link" href="index.php?page=dashboard">🏥 Small Clinic</a>
    <nav>
        <?php if($role==='patient'):?>
        <a href="index.php?page=dashboard">Dashboard</a>
        <a href="index.php?page=doctors">Doctors</a>
        <a href="index.php?page=book">Book Appointment</a>
        <a href="index.php?page=myappointments">My Appointments</a>
        <a href="index.php?page=myprescriptions">Prescriptions</a>
        <a href="index.php?page=profile">Profile</a>
        <?php elseif($role==='doctor'):?>
        <a href="index.php?page=dashboard">Dashboard</a>
        <a href="index.php?page=doctor_appointments">Appointments</a>
        <a href="index.php?page=doctor_prescriptions">Prescriptions</a>
        <?php else:?>
        <a href="index.php?page=dashboard">Dashboard</a>
        <a href="index.php?page=admin_doctors">Doctors</a>
        <a href="index.php?page=admin_patients">Patients</a>
        <a href="index.php?page=departments">Departments</a>
        <a href="index.php?page=appointments">Appointments</a>
        <a href="index.php?page=prescriptions">Prescriptions</a>
        <?php endif;?>
        <a href="index.php?page=logout">Logout</a>
    </nav>
</header>