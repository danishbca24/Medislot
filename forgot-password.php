<?php
/**
 * forgot-password.php - Forgot Password Page (UI)
 * Shows a form to request a password reset link.
 * (Email sending is a UI demo – integration with PHPMailer noted in comments)
 */
require_once 'includes/config.php';
require_once 'includes/auth.php';

$message = '';
$msgType = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $role  = sanitize($_POST['role']  ?? 'patient');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $msgType = 'danger';
    } else {
        // Check if email exists for selected role
        $table = in_array($role, ['admin','doctor','patient']) ? $role . 's' : 'patients';
        // Special case: admins table is 'admins'
        if ($role === 'admin') $table = 'admins';

        $stmt = $conn->prepare("SELECT id FROM `$table` WHERE email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        $found = $stmt->num_rows > 0;
        $stmt->close();

        if ($found) {
            /**
             * TODO: Implement actual email sending using PHPMailer.
             * Steps:
             *  1. Generate a secure token: bin2hex(random_bytes(32))
             *  2. Store token + expiry in a password_resets table
             *  3. Send email with link: BASE_URL/reset-password.php?token=...
             *
             * For this demo, we show a success message.
             */
            $message = 'If an account exists with that email, a reset link has been sent. Please check your inbox.';
            $msgType = 'success';
        } else {
            // Don't reveal if email exists (security best practice)
            $message = 'If an account exists with that email, a reset link has been sent. Please check your inbox.';
            $msgType = 'success';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <i class="fas fa-key text-warning" style="font-size:2.5rem;"></i>
        </div>
        <h2 class="auth-title">Forgot Password?</h2>
        <p class="auth-subtitle">Enter your registered email and we'll send a reset link</p>

        <?php if ($message): ?>
            <div class="alert alert-<?= $msgType ?> auto-dismiss">
                <i class="fas fa-<?= $msgType === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="needs-validation" novalidate>
            <!-- Role Selection -->
            <div class="mb-3">
                <label class="form-label">I am a</label>
                <select name="role" class="form-select" required>
                    <option value="patient">Patient</option>
                    <option value="doctor">Doctor</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <!-- Email -->
            <div class="mb-4">
                <label class="form-label">Registered Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control"
                           placeholder="you@email.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    <div class="invalid-feedback">Please enter a valid email.</div>
                </div>
            </div>

            <button type="submit" class="btn btn-warning w-100 py-2 fw-700 text-dark">
                <i class="fas fa-paper-plane me-2"></i> Send Reset Link
            </button>
        </form>

        <p class="text-center text-muted small mt-4 mb-0">
            Remember your password?
            <a href="<?= BASE_URL ?>/login.php" class="text-primary fw-600">Sign In</a>
        </p>
        <p class="text-center mt-2">
            <a href="<?= BASE_URL ?>/" class="text-muted small">
                <i class="fas fa-arrow-left me-1"></i> Back to Home
            </a>
        </p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
