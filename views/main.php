<?php
    $role = isset($role) && $role !== '' ? (string) $role : (string) ($_SESSION['role'] ?? '');
    $page = isset($page) ? (string) $page : (string) ($_GET['page'] ?? 'choose');
    $error = $error ?? '';
    $success = $success ?? '';
    $profileImage = '';
    if (!empty($_SESSION['user_id'])) { try { $iq=$conn->prepare('SELECT profile_image FROM users WHERE user_id=?'); $iq->execute([(int)$_SESSION['user_id']]); $profileImage=(string)($iq->fetchColumn() ?: ''); } catch (Throwable $e) {} }
    $notificationCount = 0;
    if (! empty($_SESSION['user_id']) && ! in_array($page, ['choose', 'login', 'register', 'setup_admin', 'privacy', 'terms'], true)) {
        try {
            $nq = $conn->prepare('SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0');
            $nq->execute([(int) $_SESSION['user_id']]);
            $notificationCount = (int) $nq->fetchColumn();
        } catch (Throwable $e) { $notificationCount = 0; }
    }
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Small Clinic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/clinic.css">
</head>

<body class="clinic-app-body">
    <?php if (in_array($page, ['choose', 'login', 'register', 'setup_admin', 'privacy', 'terms'], true)): ?>
    <?php if (! empty($error) && $page === 'choose'): ?><div class="auth-wrap">
        <div class="alert alert-danger shadow-sm"><?php echo h($error) ?></div>
    </div><?php endif; ?>
    <?php require __DIR__ . '/login.php'; ?>
    <?php else: ?>
    <nav class="navbar navbar-expand-lg app-navbar sticky-top">
        <div class="container-fluid app-navbar-inner">
            <a class="navbar-brand app-brand" href="index.php?page=dashboard"><span class="app-brand-mark"><i
                        class="bi bi-plus-lg"></i></span><span>Small Clinic</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#clinicNav"
                aria-controls="clinicNav" aria-expanded="false" aria-label="Toggle navigation"><i
                    class="bi bi-list"></i></button>
            <div class="collapse navbar-collapse" id="clinicNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 app-nav-links">
                    <li class="nav-item"><a class="nav-link" href="index.php?page=dashboard"><i
                                class="bi bi-grid-1x2 me-1"></i>Dashboard</a></li>
                    <?php if ($role === 'patient'): ?>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=doctors"><i
                                class="bi bi-person-badge me-1"></i>Doctors</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=book"><i
                                class="bi bi-calendar-plus me-1"></i>Book</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=myappointments"><i
                                class="bi bi-calendar2-check me-1"></i>Appointments</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=medical_history"><i
                                class="bi bi-file-medical me-1"></i>Medical History</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=reviews"><i
                                class="bi bi-star me-1"></i>Reviews</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=myprescriptions"><i
                                class="bi bi-capsule me-1"></i>Prescriptions</a></li>
                    <?php elseif ($role === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=admin_doctors"><i
                                class="bi bi-person-badge me-1"></i>Doctors</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=admin_patients"><i
                                class="bi bi-people me-1"></i>Patients</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=appointments"><i
                                class="bi bi-calendar2-week me-1"></i>Appointments</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=schedules"><i class="bi bi-calendar-check me-1"></i>Doctor Schedule</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=revenue"><i
                                class="bi bi-graph-up-arrow me-1"></i>Revenue</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=departments"><i
                                class="bi bi-diagram-3 me-1"></i>Departments</a></li>
                    <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="#" role="button"
                            data-bs-toggle="dropdown"><i class="bi bi-sliders me-1"></i>Manage</a>
                        <ul class="dropdown-menu shadow border-0">
                            <li><a class="dropdown-item" href="index.php?page=reports">Reports & Analytics</a></li>
                            <li><a class="dropdown-item" href="index.php?page=staff">Staff Management</a></li>
                            <li><a class="dropdown-item" href="index.php?page=settings">System Settings</a></li>
                            <li><a class="dropdown-item" href="index.php?page=activity_logs">Activity Logs</a></li>
                            <li><a class="dropdown-item" href="index.php?page=admin_notifications">Notification
                                    Management</a></li>
                            <li><a class="dropdown-item" href="index.php?page=backups">Backup Management</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>
                <div class="d-flex align-items-center gap-2 app-user-actions">
                    <a class="notification-link" href="index.php?page=notifications" title="Notification center"><i
                            class="bi bi-bell"></i><?php if ($notificationCount > 0): ?><span
                            class="notification-count"><?php echo h($notificationCount) ?></span><?php endif; ?></a>
                    <a class="profile-avatar-link" href="index.php?page=profile" title="View and edit profile"
                        aria-label="View and edit profile">
                        <?php if ($profileImage): ?><img class="user-avatar" src="<?php echo h($profileImage) ?>"
                            alt="Open profile"><?php else: ?><span class="user-avatar profile-avatar-fallback"><i
                                class="bi bi-person-fill"></i></span><?php endif; ?>
                    </a>
                    <span class="user-chip-name d-none d-md-inline"><?php echo h($_SESSION['name'] ?? '') ?></span>
                    <a class="btn btn-sm btn-light logout-btn" href="index.php?page=logout"><i
                            class="bi bi-box-arrow-right me-1"></i>Logout</a>
                </div>
            </div>
        </div>
    </nav>
    <main class="wrap container-fluid px-3 px-lg-4">
        <div class="welcome app-page-heading">
            <div>
                <p class="eyebrow mb-1">SMALL CLINIC PORTAL</p>
                <h1>Hello, <?php echo h($_SESSION['name'] ?? '') ?></h1>
                <p class="muted mb-0"><?php echo ucfirst(h($role ?? '')) ?> workspace · Care stays connected.</p>
            </div><span class="pill"><i class="bi bi-shield-check me-1"></i><?php echo ucfirst(h($role ?? '')) ?></span>
        </div>
        <?php if (! empty($error)): ?><div class="alert alert-danger d-flex align-items-center gap-2 shadow-sm"><i
                class="bi bi-exclamation-circle"></i><span><?php echo h($error) ?></span></div><?php endif; ?>
        <?php if (! empty($success)): ?><div class="alert alert-success d-flex align-items-center gap-2 shadow-sm"><i
                class="bi bi-check-circle"></i><span><?php echo h($success) ?></span></div><?php endif; ?>
        <?php
            $viewMap = [
                'dashboard' => match ($role ?? '') {
                    'patient' => __DIR__ . '/patient/dashboard.php',
                    
                    'admin' => __DIR__ . '/admin/dashboard.php',
                    default => __DIR__ . '/shared/dashboard.php',
                },
                'profile' => __DIR__ . '/patient/profile.php',
                'doctors' => __DIR__ . '/patient/doctors.php',
                'book' => __DIR__ . '/patient/book.php',
                'myappointments' => __DIR__ . '/patient/myappointments.php',
                'edit_appointment' => __DIR__ . '/patient/edit_appointment.php',
                'myprescriptions' => __DIR__ . '/patient/myprescriptions.php',
                'medical_history' => __DIR__ . '/patient/medical_history.php',
                'reviews' => __DIR__ . '/patient/reviews.php',
                'notifications' => __DIR__ . '/shared/notifications.php',
                'admin_doctors' => __DIR__ . '/admin/admin_doctors.php',
                'add_doctor' => __DIR__ . '/admin/add_doctor.php',
                'admin_patients' => __DIR__ . '/admin/admin_patients.php',
                'departments' => __DIR__ . '/admin/departments.php',
                'appointments' => __DIR__ . '/admin/appointments.php',
                'schedules' => __DIR__ . '/admin/schedules.php',
                'prescriptions' => __DIR__ . '/admin/prescriptions.php',
                'revenue' => __DIR__ . '/admin/revenue.php',
                'reports' => __DIR__ . '/admin/reports.php',
                'staff' => __DIR__ . '/admin/staff.php',
                'settings' => __DIR__ . '/admin/settings.php',
                'activity_logs' => __DIR__ . '/admin/activity_logs.php',
                'admin_notifications' => __DIR__ . '/admin/notifications.php',
                'backups' => __DIR__ . '/admin/backups.php',
                
                
                
                
                
                'edit_department' => __DIR__ . '/admin/edit_department.php',
                'edit_doctor' => __DIR__ . '/admin/edit_doctor.php',
                'edit_patient' => __DIR__ . '/admin/edit_patient.php',
                'edit_prescription' => __DIR__ . '/admin/edit_prescription.php',
            ];
            $viewFile = $viewMap[$page] ?? (__DIR__ . '/shared/not_found.php');
            if (is_file($viewFile)) { require $viewFile; } else { require __DIR__ . '/shared/not_found.php'; }
        ?>
    </main>
    <footer class="app-footer">
        <div class="app-footer-inner">© <?php echo date('Y') ?> Small Clinic Management System <span>·</span> Secure
            connected care</div>
    </footer>
    <?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>