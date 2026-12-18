<?php
/**
 * patient/profile.php - Patient Profile Edit
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requirePatient();

$pageTitle  = 'My Profile';
$patient_id = $_SESSION['patient_id'];

$patient = $conn->query("SELECT * FROM patients WHERE id=$patient_id")->fetch_assoc();

// ── Handle Update ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = sanitize($_POST['name']);
    $phone      = sanitize($_POST['phone']);
    $dob        = sanitize($_POST['dob']);
    $gender     = sanitize($_POST['gender']);
    $address    = sanitize($_POST['address']);
    $blood_group= sanitize($_POST['blood_group']);
    $image      = $patient['image'];

    if (!empty($_FILES['image']['name'])) {
        $newImg = uploadImage($_FILES['image'], UPLOAD_PATIENT);
        if ($newImg) $image = $newImg;
        else flashMessage('warning', 'Image upload failed; other changes saved.');
    }

    $stmt = $conn->prepare("UPDATE patients SET name=?, phone=?, dob=?, gender=?, address=?, blood_group=?, image=? WHERE id=?");
    $stmt->bind_param('sssssssi', $name, $phone, $dob, $gender, $address, $blood_group, $image, $patient_id);
    $stmt->execute();
    $_SESSION['patient_name'] = $name;
    $_SESSION['patient_image'] = $image;
    flashMessage('success', 'Profile updated successfully!');
    redirect(BASE_URL . '/patient/profile.php');
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> | MediSlot</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="main-content">

        <div class="dash-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-user-cog me-2 text-primary"></i>My Profile</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <div class="row g-4">
                <!-- Profile Card -->
                <div class="col-lg-3">
                    <div class="content-card text-center p-4">
                        <img src="<?= BASE_URL ?>/uploads/patients/<?= htmlspecialchars($patient['image'] ?? '') ?>"
                             onerror="this.src='<?= BASE_URL ?>/assets/images/default-avatar.png'"
                             class="avatar" style="width:110px;height:110px;margin-bottom:12px;" alt="Patient">
                        <h5 class="fw-700"><?= htmlspecialchars($patient['name']) ?></h5>
                        <p class="text-muted small"><?= htmlspecialchars($patient['email']) ?></p>
                        <?php if ($patient['blood_group']): ?>
                        <span class="badge bg-danger rounded-pill"><i class="fas fa-tint me-1"></i><?= htmlspecialchars($patient['blood_group']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Edit Form -->
                <div class="col-lg-9">
                    <div class="content-card">
                        <div class="content-card-header">
                            <h5><i class="fas fa-edit me-2 text-primary"></i>Edit Profile</h5>
                        </div>
                        <div class="content-card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-600">Full Name *</label>
                                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($patient['name']) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-600">Email</label>
                                        <input type="email" class="form-control" value="<?= htmlspecialchars($patient['email']) ?>" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-600">Phone</label>
                                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($patient['phone'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-600">Date of Birth</label>
                                        <input type="date" name="dob" class="form-control" value="<?= htmlspecialchars($patient['dob'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-600">Gender</label>
                                        <select name="gender" class="form-select">
                                            <option value="">Select</option>
                                            <?php foreach(['Male','Female','Other'] as $g): ?>
                                            <option <?= ($patient['gender'] ?? '') === $g ? 'selected' : '' ?>><?= $g ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-600">Blood Group</label>
                                        <select name="blood_group" class="form-select">
                                            <option value="">Unknown</option>
                                            <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                                            <option <?= ($patient['blood_group'] ?? '') === $bg ? 'selected' : '' ?>><?= $bg ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-600">Address</label>
                                        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($patient['address'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-600">Profile Photo</label>
                                        <input type="file" name="image" accept="image/*" class="form-control">
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                                        <i class="fas fa-save me-1"></i>Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
