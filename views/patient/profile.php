<?php
$role = (string)($_SESSION['role'] ?? '');
$q = $conn->prepare('SELECT user_id,name,email,profile_image FROM users WHERE user_id=?');
$q->execute([(int)$_SESSION['user_id']]);
$p = $q->fetch() ?: [];
$phone = $gender = $dob = $address = '';
if ($role === 'patient') {
    $q = $conn->prepare('SELECT gender,date_of_birth,phone,address FROM patients WHERE user_id=? LIMIT 1');
    $q->execute([(int)$_SESSION['user_id']]); $extra = $q->fetch() ?: [];
    $gender=$extra['gender']??''; $dob=$extra['date_of_birth']??''; $phone=$extra['phone']??''; $address=$extra['address']??'';
} elseif ($role === 'doctor') {
    $q = $conn->prepare('SELECT phone FROM doctors WHERE doctor_id=?');
    $q->execute([(int)$_SESSION['doctor_id']]); $extra=$q->fetch()?:[]; $phone=$extra['phone']??'';
}
$image = $p['profile_image'] ?? '';
?>
<section class="page-card profile-card">
    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
        <?php if ($image): ?><img src="<?php echo h($image) ?>" alt="Profile photo" class="profile-photo"><?php else: ?>
        <div class="profile-photo profile-placeholder"><i class="bi bi-person"></i></div><?php endif; ?>
        <div>
            <p class="eyebrow mb-1"><?php echo h(strtoupper($role)) ?> ACCOUNT</p>
            <h2 class="mb-1">My Profile</h2>
            <p class="muted mb-0">View and update your account information and profile photo.</p>
        </div>
    </div>
    <form method="post" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-6"><label class="form-label">Full name</label><input class="form-control" name="name"
                value="<?php echo h($p['name']??'') ?>" required></div>
        <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email"
                name="email" value="<?php echo h($p['email']??'') ?>" required></div>
        <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone"
                value="<?php echo h($phone) ?>"></div>
        <?php if ($role === 'patient'): ?>
        <div class="col-md-6"><label class="form-label">Gender</label><select class="form-select" name="gender">
                <option value="">Select</option><?php foreach(['Female','Male','Other'] as $g): ?><option
                    value="<?php echo h($g) ?>" <?php echo $gender===$g?'selected':'' ?>><?php echo h($g) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="col-md-6"><label class="form-label">Date of birth</label><input class="form-control" type="date"
                name="date_of_birth" value="<?php echo h($dob) ?>"></div>
        <div class="col-12"><label class="form-label">Address</label><textarea class="form-control" name="address"
                rows="2"><?php echo h($address) ?></textarea></div>
        <?php endif; ?>
        <div class="col-12"><label class="form-label">Profile photo (JPG, PNG, WEBP · max 3 MB)</label><input
                class="form-control" type="file" name="profile_image" accept="image/jpeg,image/png,image/webp"></div>
        <div class="col-12"><button class="btn btn-primary" name="save_profile" value="1"><i
                    class="bi bi-save me-1"></i>Save Profile</button></div>
    </form>
</section>