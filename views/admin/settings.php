<?php
$settings = [];
$q = $conn->query('SELECT setting_key,setting_value FROM clinic_settings');
foreach ($q->fetchAll() as $row) { $settings[$row['setting_key']] = $row['setting_value']; }
?>
<div class="mb-4">
    <p class="eyebrow mb-1">CLINIC CONFIGURATION</p>
    <h2 class="mb-1">System Settings</h2>
    <p class="muted mb-0">Keep the clinic details used across operational communication accurate.</p>
</div>
<section class="page-card">
    <form method="post">
        <div class="row g-4">
            <div class="col-md-6"><label class="form-label">Clinic name</label><input class="form-control"
                    name="clinic_name" value="<?php echo h($settings['clinic_name'] ?? 'Small Clinic') ?>" required></div>
            <div class="col-md-6"><label class="form-label">Clinic phone</label><input class="form-control"
                    name="clinic_phone" value="<?php echo h($settings['clinic_phone'] ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label">Clinic email</label><input class="form-control" type="email"
                    name="clinic_email" value="<?php echo h($settings['clinic_email'] ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label">Opening hours</label><input class="form-control"
                    name="opening_hours" value="<?php echo h($settings['opening_hours'] ?? '') ?>"></div>
            <div class="col-12"><label class="form-label">Clinic address</label><textarea class="form-control"
                    name="clinic_address" rows="3"><?php echo h($settings['clinic_address'] ?? '') ?></textarea></div>
        </div><button class="btn btn-primary mt-4" name="save_settings" value="1"><i class="bi bi-save me-1"></i>Save
            settings</button>
    </form>
</section>