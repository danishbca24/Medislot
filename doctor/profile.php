<?php
/**
 * doctor/profile.php - Doctor Profile Edit
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireDoctor();

$pageTitle = 'My Profile';
$doctor_id = $_SESSION['doctor_id'];

$doctor = $conn->query("SELECT d.*, dep.name AS dept_name FROM doctors d LEFT JOIN departments dep ON dep.id=d.department_id WHERE d.id=$doctor_id")->fetch_assoc();

// ── Handle Update ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = sanitize($_POST['name']);
    $phone     = sanitize($_POST['phone']);
    $address   = sanitize($_POST['address']);
    $bio       = sanitize($_POST['bio']);
    $exp       = (int)$_POST['experience'];
    $fee       = (float)$_POST['fee'];
    $image     = $doctor['image'];

    if (!empty($_FILES['image']['name'])) {
        $newImg = uploadImage($_FILES['image'], UPLOAD_DOCTOR);
        if ($newImg) $image = $newImg;
        else { flashMessage('warning', 'Image upload failed; other changes saved.'); }
    }

    $stmt = $conn->prepare("UPDATE doctors SET name=?, phone=?, address=?, bio=?, experience=?, fee=?, image=? WHERE id=?");
    $stmt->bind_param('ssssidsi', $name, $phone, $address, $bio, $exp, $fee, $image, $doctor_id);
    $stmt->execute();
    $_SESSION['doctor_name'] = $name;
    $_SESSION['doctor_image'] = $image;
    flashMessage('success', 'Profile updated successfully!');
    redirect(BASE_URL . '/doctor/profile.php');
}

$depts = $conn->query("SELECT * FROM departments ORDER BY name");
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
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-user-cog me-2 text-success"></i>My Profile</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <div class="row g-4">
                <!-- Profile Picture Card -->
                <div class="col-lg-3">
                    <div class="content-card text-center p-4">
                        <img src="<?= getDoctorAvatar($doctor) ?>"
                             class="avatar" style="width:110px;height:110px;margin-bottom:12px;" alt="Doctor">
                        <h5 class="fw-700">Dr. <?= htmlspecialchars($doctor['name']) ?></h5>
                        <p class="text-muted small"><?= htmlspecialchars($doctor['specialization'] ?? '') ?></p>
                        <p class="text-muted small mb-0"><?= htmlspecialchars($doctor['qualification'] ?? '') ?></p>
                        <span class="badge bg-success rounded-pill"><?= htmlspecialchars($doctor['dept_name'] ?? '') ?></span>
                    </div>
                </div>

                <!-- Edit Form -->
                <div class="col-lg-9">
                    <div class="content-card">
                        <div class="content-card-header">
                            <h5><i class="fas fa-edit me-2 text-success"></i>Edit Profile</h5>
                        </div>
                        <div class="content-card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-600">Full Name *</label>
                                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($doctor['name']) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-600">Email</label>
                                        <input type="email" class="form-control" value="<?= htmlspecialchars($doctor['email']) ?>" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-600">Phone</label>
                                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($doctor['phone'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-600">Experience (years)</label>
                                        <input type="number" name="experience" class="form-control" min="0" value="<?= (int)($doctor['experience'] ?? 0) ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-600">Consultation Fee (₹)</label>
                                        <input type="number" name="fee" class="form-control" step="0.01" min="0" value="<?= (float)($doctor['fee'] ?? 0) ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-600">Profile Photo</label>
                                        <input type="file" name="image" accept="image/*" class="form-control">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-600">Address</label>
                                        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($doctor['address'] ?? '') ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-600">Bio / About</label>
                                        <textarea name="bio" class="form-control" rows="4"><?= htmlspecialchars($doctor['bio'] ?? '') ?></textarea>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-success rounded-pill px-4">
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
