<?php
/**
 * admin/profile.php - Admin Profile Management
 * Admin can update their name, phone, and profile image.
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$pageTitle = 'My Profile';

$adminId = $_SESSION['admin_id'];
$admin   = $conn->query("SELECT * FROM admins WHERE id=$adminId")->fetch_assoc();
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = sanitize($_POST['name']  ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $image = $admin['image'];

    if (!empty($_FILES['image']['name'])) {
        $up = uploadImage($_FILES['image'], '../' . UPLOAD_DOCTOR);
        if ($up) $image = $up; else $error = 'Image upload failed.';
    }
    if (empty($error)) {
        $stmt = $conn->prepare("UPDATE admins SET name=?, phone=?, image=? WHERE id=?");
        $stmt->bind_param('sssi', $name, $phone, $image, $adminId);
        $stmt->execute(); $stmt->close();
        $_SESSION['admin_name']  = $name;
        $_SESSION['admin_image'] = $image;
        flashMessage('success', 'Profile updated successfully.');
        redirect(BASE_URL . '/admin/profile.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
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
                <h5 class="mb-0"><i class="fas fa-user-cog me-2 text-primary"></i>My Profile</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>
        <div class="p-4">
            <?php showFlash(); ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="content-card">
                        <div class="content-card-header"><h5><i class="fas fa-user-cog me-2 text-primary"></i>Edit Profile</h5></div>
                        <div class="content-card-body">
                            <!-- Profile Photo -->
                            <div class="text-center mb-4">
                                <img src="<?= getUserAvatar($admin['image'], $admin['name'], 'uploads/doctors/') ?>"
                                     id="imagePreview" class="avatar avatar-xl mb-2">
                                <p class="text-muted small"><?= htmlspecialchars($admin['email']) ?></p>
                            </div>
                            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label class="form-label">Profile Photo</label>
                                    <input type="file" name="image" id="profileImage" class="form-control" accept="image/*">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="name" class="form-control" required
                                           value="<?= htmlspecialchars($admin['name']) ?>">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="phone" class="form-control"
                                           value="<?= htmlspecialchars($admin['phone'] ?? '') ?>">
                                </div>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-save me-2"></i>Save Changes
                                </button>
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
</body></html>
