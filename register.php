<?php
/**
 * register.php - Patient Registration Page
 * 
 * New patients can create an account here.
 * Validates data, hashes password, and inserts into DB.
 */
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) redirect(BASE_URL . '/patient/');

$error   = '';
$success = '';

// ── Process Registration Form ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($_POST['name']     ?? '');
    $email    = sanitize($_POST['email']    ?? '');
    $phone    = sanitize($_POST['phone']    ?? '');
    $gender   = sanitize($_POST['gender']   ?? '');
    $dob      = sanitize($_POST['dob']      ?? '');
    $password = $_POST['password']          ?? '';
    $confirm  = $_POST['confirm_password']  ?? '';

    // ── Validation ─────────────────────────────────────────────
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Name, email and password are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM patients WHERE email = ?");
        $check->bind_param('s', $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = 'An account with this email already exists. Please login.';
        } else {
            $hashedPassword = hashPassword($password);
            $stmt = $conn->prepare(
                "INSERT INTO patients (name, email, password, phone, gender, dob) VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param('ssssss', $name, $email, $hashedPassword, $phone, $gender, $dob);

            if ($stmt->execute()) {
                $success = 'Account created successfully! You can now <a href="' . BASE_URL . '/login.php?role=patient">login here</a>.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card" style="max-width:560px;">
        <div class="auth-logo mb-3" style="width: 70px; height: 70px; background: #e0f2fe; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
            <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="MediSlot Logo" width="56" height="56" class="rounded-circle" style="object-fit: cover;">
        </div>
        <h2 class="auth-title">Create Account</h2>
        <p class="auth-subtitle">Register as a patient to book appointments</p>

        <?php if ($error): ?>
            <div class="alert alert-danger auto-dismiss"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?= $success ?></div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST" class="needs-validation" novalidate>
            <div class="row g-3">
                <!-- Full Name -->
                <div class="col-12">
                    <label class="form-label">Full Name *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="name" class="form-control"
                               placeholder="John Doe"
                               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                        <div class="invalid-feedback">Name is required.</div>
                    </div>
                </div>
                <!-- Email -->
                <div class="col-12">
                    <label class="form-label">Email Address *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control"
                               placeholder="you@email.com"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        <div class="invalid-feedback">Valid email is required.</div>
                    </div>
                </div>
                <!-- Phone -->
                <div class="col-md-6">
                    <label class="form-label">Phone Number</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                        <input type="tel" name="phone" class="form-control"
                               placeholder="9876543210"
                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </div>
                </div>
                <!-- Date of Birth -->
                <div class="col-md-6">
                    <label class="form-label">Date of Birth</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                        <input type="date" name="dob" class="form-control"
                               max="<?= date('Y-m-d') ?>"
                               value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>">
                    </div>
                </div>
                <!-- Gender -->
                <div class="col-12">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select">
                        <option value="">Select Gender</option>
                        <option value="Male"   <?= ($_POST['gender']??'')==='Male'   ? 'selected':'' ?>>Male</option>
                        <option value="Female" <?= ($_POST['gender']??'')==='Female' ? 'selected':'' ?>>Female</option>
                        <option value="Other"  <?= ($_POST['gender']??'')==='Other'  ? 'selected':'' ?>>Other</option>
                    </select>
                </div>
                <!-- Password -->
                <div class="col-md-6">
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Min. 6 characters" required minlength="6">
                    <div class="invalid-feedback">Min. 6 characters.</div>
                </div>
                <!-- Confirm Password -->
                <div class="col-md-6">
                    <label class="form-label">Confirm Password *</label>
                    <input type="password" name="confirm_password" class="form-control"
                           placeholder="Repeat password" required>
                    <div class="invalid-feedback">Passwords must match.</div>
                </div>
                <!-- Terms -->
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="terms" required>
                        <label class="form-check-label small" for="terms">
                            I agree to the <a href="#" class="text-primary">Terms & Conditions</a>
                        </label>
                        <div class="invalid-feedback">You must agree to continue.</div>
                    </div>
                </div>
                <!-- Submit -->
                <div class="col-12">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-700">
                        <i class="fas fa-user-plus me-2"></i> Create My Account
                    </button>
                </div>
            </div>
        </form>
        <?php endif; ?>

        <p class="text-center text-muted small mt-4 mb-0">
            Already have an account?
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
