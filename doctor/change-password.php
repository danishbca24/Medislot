<?php
/**
 * doctor/change-password.php - Secure Password Change for Doctor
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireDoctor();

$pageTitle = 'Change Password';
$doctor_id = $_SESSION['doctor_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPw  = $_POST['current_password'];
    $newPw      = $_POST['new_password'];
    $confirmPw  = $_POST['confirm_password'];

    $doc = $conn->query("SELECT password FROM doctors WHERE id=$doctor_id")->fetch_assoc();

    if (!verifyPassword($currentPw, $doc['password'])) {
        flashMessage('danger', 'Current password is incorrect.');
    } elseif (strlen($newPw) < 6) {
        flashMessage('warning', 'New password must be at least 6 characters.');
    } elseif ($newPw !== $confirmPw) {
        flashMessage('danger', 'New passwords do not match.');
    } else {
        $hashed = hashPassword($newPw);
        $conn->query("UPDATE doctors SET password='$hashed' WHERE id=$doctor_id");
        flashMessage('success', 'Password changed successfully!');
        redirect(BASE_URL . '/doctor/change-password.php');
    }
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
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-key me-2 text-success"></i>Change Password</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="content-card">
                        <div class="content-card-header">
                            <h5><i class="fas fa-lock me-2 text-success"></i>Update Password</h5>
                        </div>
                        <div class="content-card-body">
                            <form method="POST" id="changePasswordForm">
                                <div class="mb-3">
                                    <label class="form-label fw-600">Current Password *</label>
                                    <div class="input-group">
                                        <input type="password" name="current_password" class="form-control" id="currentPw" required>
                                        <button type="button" class="btn btn-outline-secondary" onclick="togglePw('currentPw')"><i class="fas fa-eye"></i></button>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-600">New Password *</label>
                                    <div class="input-group">
                                        <input type="password" name="new_password" class="form-control" id="newPw" required minlength="6">
                                        <button type="button" class="btn btn-outline-secondary" onclick="togglePw('newPw')"><i class="fas fa-eye"></i></button>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-600">Confirm New Password *</label>
                                    <div class="input-group">
                                        <input type="password" name="confirm_password" class="form-control" id="confirmPw" required minlength="6">
                                        <button type="button" class="btn btn-outline-secondary" onclick="togglePw('confirmPw')"><i class="fas fa-eye"></i></button>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success rounded-pill w-100">
                                    <i class="fas fa-key me-2"></i>Change Password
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
<script>
function togglePw(id) {
    const el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
