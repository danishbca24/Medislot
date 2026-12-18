<?php
/**
 * admin/change-password.php - Change Admin Password
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$pageTitle = 'Change Password';
$adminId = $_SESSION['admin_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password']     ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $admin   = $conn->query("SELECT password FROM admins WHERE id=$adminId")->fetch_assoc();

    if (!verifyPassword($current, $admin['password'])) { $error = 'Current password is incorrect.'; }
    elseif (strlen($new) < 6)  { $error = 'New password must be at least 6 characters.'; }
    elseif ($new !== $confirm) { $error = 'Passwords do not match.'; }
    else {
        $hash = hashPassword($new);
        $stmt = $conn->prepare("UPDATE admins SET password=? WHERE id=?");
        $stmt->bind_param('si', $hash, $adminId);
        $stmt->execute(); $stmt->close();
        flashMessage('success', 'Password changed successfully.');
        redirect(BASE_URL . '/admin/change-password.php');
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
                <h5 class="mb-0"><i class="fas fa-key me-2 text-primary"></i>Change Password</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>
        <div class="p-4">
            <?php showFlash(); ?>
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="content-card">
                        <div class="content-card-header">
                            <h5><i class="fas fa-lock me-2 text-primary"></i>Update Password</h5>
                        </div>
                        <div class="content-card-body">
                            <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                            <form method="POST" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label class="form-label">Current Password *</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">New Password *</label>
                                    <input type="password" name="new_password" class="form-control" required minlength="6">
                                    <div class="form-text">Minimum 6 characters</div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Confirm New Password *</label>
                                    <input type="password" name="confirm_password" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-save me-2"></i>Change Password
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
