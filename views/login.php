<?php
    $page  = isset($page) && is_string($page) ? $page : (string) ($_GET['page'] ?? 'choose');
    $error = isset($error) ? (string) $error : '';
    if (! function_exists('h')) {
        function h($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
    }
    $footerSettings = ['clinic_name' => 'Small Clinic', 'clinic_phone' => '', 'clinic_email' => '', 'clinic_address' => '', 'opening_hours' => 'Monday - Saturday, 09:00 - 17:00'];
    if (isset($conn) && $conn instanceof PDO) {
        try {
            $settingsQuery = $conn->query('SELECT setting_key, setting_value FROM clinic_settings');
            foreach ($settingsQuery->fetchAll(PDO::FETCH_KEY_PAIR) as $key => $value) {
                if (array_key_exists($key, $footerSettings)) { $footerSettings[$key] = (string) $value; }
            }
        } catch (Throwable $e) { }
    }
    $clinicName = trim($footerSettings['clinic_name']) !== '' ? $footerSettings['clinic_name'] : 'Small Clinic';
    $clinicEmail = trim($footerSettings['clinic_email']) !== '' ? $footerSettings['clinic_email'] : 'care@smallclinic.example';
?>
<?php if ($page === 'choose'): ?>
<div class="welcome-public">
    <header class="welcome-nav">
        <a class="welcome-brand" href="index.php?page=choose"><span class="welcome-mark"><i class="bi bi-heart-pulse-fill"></i></span> SMALL <em>CLINIC</em></a>
        <nav class="welcome-menu" aria-label="Main navigation">
            <a href="#services">Services</a><a href="#about">About</a><a href="#doctors">Our Doctors</a><a href="#contact">Contact</a>
        </nav>
        <a class="welcome-signin" href="#portal-choice"><i class="bi bi-box-arrow-in-right me-2"></i>Sign In</a>
    </header>
    <main class="welcome-main">
        <section class="welcome-hero">
            <div class="welcome-copy">
                <span class="welcome-kicker"><i class="bi bi-shield-check me-2"></i>CARE YOU CAN TRUST</span>
                <h1>Healthcare made<br><span>simple and personal.</span></h1>
                <p>Welcome to Small Clinic. Access your clinic services, manage appointments and stay connected with the care team in one secure place.</p>
                <a class="welcome-primary" href="#portal-choice">Sign In <i class="bi bi-arrow-right ms-2"></i></a>
                <div class="welcome-note"><i class="bi bi-lock-fill"></i> Secure access for patients and clinic administrators</div>
            </div>
            <div class="welcome-visual welcome-photo-visual" aria-label="Doctor in a modern clinic">
                <div class="welcome-photo-frame"><img src="images/doctor.png" alt="Doctor ready to provide care"></div>
                <div class="welcome-float welcome-float-one"><i class="bi bi-heart-pulse-fill"></i><span><b>Patient-first care</b><small>Your health matters</small></span></div>
                <div class="welcome-float welcome-float-two"><i class="bi bi-calendar2-check-fill"></i><span><b>Easy appointments</b><small>Simple and convenient</small></span></div>
                <div class="welcome-photo-badge"><i class="bi bi-patch-check-fill"></i> Care you can trust</div>
            </div>
        </section>
        <section class="portal-choice" id="portal-choice">
            <div class="portal-choice-heading">
                <span class="welcome-kicker">WELCOME BACK</span>
                <h2>Choose your sign-in portal</h2>
                <p>Select your account type to continue.</p>
            </div>
            <div class="portal-choice-grid">
                <a class="portal-choice-card patient-choice" href="index.php?page=login&amp;role=patient">
                    <span class="portal-choice-icon"><i class="bi bi-person-heart"></i></span>
                    <span><b>Patient Portal</b><small>Book appointments and view your health information.</small></span>
                    <i class="bi bi-arrow-up-right portal-choice-arrow"></i>
                </a>
                <a class="portal-choice-card admin-choice" href="index.php?page=login&amp;role=admin">
                    <span class="portal-choice-icon"><i class="bi bi-shield-lock"></i></span>
                    <span><b>Admin Portal</b><small>Manage patients, doctors and clinic appointments.</small></span>
                    <i class="bi bi-arrow-up-right portal-choice-arrow"></i>
                </a>
            </div>
            <p class="portal-register">New patient? <a href="index.php?page=register">Create an account</a></p>
        </section>

        <section class="clinic-home-section" id="services">
            <div class="clinic-section-heading">
                <span class="welcome-kicker">OUR SERVICES</span>
                <h2>Care that keeps you <span>feeling your best.</span></h2>
                <p>Simple access to trusted clinic services, with your care and comfort at the centre.</p>
            </div>
            <div class="clinic-service-grid">
                <article class="clinic-service-card"><span class="clinic-service-icon"><i class="bi bi-heart-pulse"></i></span><h3>General Checkup</h3><p>Routine health assessments and helpful guidance for your wellbeing.</p></article>
                <article class="clinic-service-card"><span class="clinic-service-icon"><i class="bi bi-people"></i></span><h3>Family Healthcare</h3><p>Friendly care and support for individuals and every member of your family.</p></article>
                <article class="clinic-service-card"><span class="clinic-service-icon"><i class="bi bi-clipboard2-pulse"></i></span><h3>Medical Consultation</h3><p>Discuss your health concerns with the clinic team and plan your next step.</p></article>
                <article class="clinic-service-card"><span class="clinic-service-icon"><i class="bi bi-calendar2-check"></i></span><h3>Easy Appointments</h3><p>Request a visit online and keep track of your appointment status.</p></article>
            </div>
        </section>

        <section class="clinic-about-section" id="about">
            <div class="clinic-about-image"><img src="images/g1.png" alt="Healthcare professionals at work"></div>
            <div class="clinic-about-copy">
                <span class="welcome-kicker">ABOUT SMALL CLINIC</span>
                <h2>Compassionate care.<br><span>Personal attention.</span></h2>
                <p>We believe good healthcare begins with listening. Small Clinic brings patients and the clinic team together through a simple, convenient online portal.</p>
                <ul><li><i class="bi bi-check-circle-fill"></i> Patient-focused clinic services</li><li><i class="bi bi-check-circle-fill"></i> Convenient appointment requests</li><li><i class="bi bi-check-circle-fill"></i> Connected care information</li></ul>
                <a class="welcome-primary" href="#portal-choice">Get Started <i class="bi bi-arrow-right ms-2"></i></a>
            </div>
        </section>

        <section class="clinic-home-section clinic-doctors-section" id="doctors">
            <div class="clinic-section-heading">
                <span class="welcome-kicker">MEET OUR DOCTORS</span>
                <h2>Experienced care, <span>with a human touch.</span></h2>
                <p>Our clinic team is here to help you take the next step towards better health.</p>
            </div>
            <div class="clinic-doctor-grid">
                <article class="clinic-doctor-card"><img src="images/doctor2.png" alt="Doctor portrait"><div><h3>General Practitioner</h3><p>General Health Consultation</p></div></article>
                <article class="clinic-doctor-card"><img src="images/doctor3.png" alt="Doctor portrait"><div><h3>Family Care Doctor</h3><p>Family and Preventive Care</p></div></article>
                <article class="clinic-doctor-card"><img src="images/doctor.png" alt="Doctor portrait"><div><h3>Medical Consultant</h3><p>Patient Care and Consultation</p></div></article>
            </div>
            <p class="clinic-doctors-note">Sign in to view registered doctors and available clinic information.</p>
        </section>

        <section class="clinic-contact-section" id="contact">
            <div><span class="welcome-kicker">WE ARE HERE TO HELP</span><h2>Your health journey starts here.</h2><p>Sign in to request an appointment and stay connected with your clinic.</p></div>
            <a class="welcome-primary" href="#portal-choice">Book an Appointment <i class="bi bi-arrow-right ms-2"></i></a>
        </section>
    </main>
    <footer class="welcome-footer"><span>© <?php echo date('Y'); ?> Small Clinic. All rights reserved.</span><span><i class="bi bi-heart-pulse me-1"></i>Thoughtful care. Better connected.</span></footer>
</div>
<?php elseif (in_array($page, ['privacy', 'terms'], true)): ?>
<div class="public-shell legal-shell">
    <header class="public-nav"><a class="public-brand" href="index.php?page=choose"><span
                class="brand-mark">+</span><span>Small Clinic</span></a><a class="nav-login"
            href="index.php?page=choose">Back to Home</a></header>
    <main class="legal-content">
        <?php if ($page === 'privacy'): ?>
        <p class="eyebrow">YOUR INFORMATION</p>
        <h1>Privacy Policy</h1>
        <p>Small Clinic respects your privacy. Information submitted through this website is used to support account
            access, appointment coordination, and clinic services.</p>
        <h2>Information and use</h2>
        <p>Personal and health-related information should only be accessed by authorised users for legitimate clinic
            purposes. Please keep your sign-in details secure.</p>
        <h2>Questions</h2>
        <p>For privacy questions, contact the clinic at <a
                href="mailto:<?php echo h($clinicEmail); ?>"><?php echo h($clinicEmail); ?></a>.</p>
        <?php else: ?>
        <p class="eyebrow">WEBSITE GUIDELINES</p>
        <h1>Terms of Use</h1>
        <p>By using the Small Clinic website, you agree to use the portal responsibly and provide accurate information
            when creating an account or requesting an appointment.</p>
        <h2>Appointments and accounts</h2>
        <p>Appointment requests are subject to clinic confirmation. Keep your account credentials confidential and
            notify the clinic if you believe your account has been accessed without permission.</p>
        <h2>Medical information</h2>
        <p>Website content is provided for general clinic information and is not a substitute for professional medical
            advice, diagnosis, or emergency care.</p>
        <?php endif; ?>
    </main>
    <footer class="public-footer-pro legal-footer">
        <div class="public-footer-bottom">
            <p>© 2026 Small Clinic. All rights reserved.</p><a href="index.php?page=choose">Small Clinic Home</a>
        </div>
    </footer>
</div>
<?php else: ?>
<div class="auth-wrap">
    <section class="auth card">
        <div class="brand"><span class="brand-mark">+</span> Small Clinic</div>
        <?php if ($page === 'setup_admin'): ?>
        <h1>First Admin Setup</h1>
        <p class="muted">Create the first admin account. This page closes after one admin exists.</p>
        <?php if ($error): ?><div class="alert"><?php echo h($error)?></div><?php endif; ?>
        <form method="post"><label>Name</label><input name="name" required><label>Email</label><input type="email"
                name="email" required><label>Password (8+)</label><input type="password" name="password" minlength="8"
                required><button name="create_admin">Create Admin</button></form>
        <?php elseif ($page === 'register'): ?>
        <h1>Patient Registration</h1><?php if ($error): ?><div class="alert"><?php echo h($error)?></div><?php endif; ?>
        <form method="post"><label>Full name</label><input name="name" required><label>Email</label><input type="email"
                name="email" required><label>Password (8+ characters)</label><input type="password" name="password"
                minlength="8" required><button name="register">Register</button></form>
        <p class="center"><a href="index.php?page=choose">Back to home</a></p>
        <?php else: $loginRole = $_GET['role'] ?? 'patient'; if (! in_array($loginRole, ['patient', 'admin'], true)) { $loginRole = 'patient'; } ?>
        <h1><?php echo ucfirst(h($loginRole))?> Login</h1><?php if ($error): ?><div class="alert"><?php echo h($error)?>
        </div><?php endif; ?><?php if (isset($_GET['registered'])): ?><div class="alert success">Registration
            successful. Please log in.</div><?php endif; ?><form method="post"><input type="hidden" name="role"
                value="<?php echo h($loginRole)?>"><label>Email</label><input type="email" name="email"
                required><label>Password</label><input type="password" name="password" required><button
                name="login">Login</button></form>
        <p class="center"><a href="index.php?page=choose">Choose another portal</a></p>
        <?php if ($loginRole === 'patient'): ?><p class="center">New patient? <a
                href="index.php?page=register">Register</a></p><?php endif; ?><?php if ($loginRole === 'admin'): ?><p
            class="center"><a href="index.php?page=setup_admin">First time? Create first admin</a></p><?php endif; ?>
        <?php endif; ?>
    </section>
</div>
<?php endif; ?>