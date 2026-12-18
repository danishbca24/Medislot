<?php
/**
 * header.php - Shared Public Page Header
 * 
 * Included at the top of all public-facing pages.
 * Loads Bootstrap 5, Font Awesome, and custom CSS.
 * 
 * Variable expected: $pageTitle (set before including this file)
 */
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$pageTitle = $pageTitle ?? 'MediSlot';
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Online Doctor Appointment Management System – Book appointments easily.">
    <title><?= htmlspecialchars($pageTitle) ?> | <?= SITE_NAME ?></title>

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<!-- ── Navigation Bar ──────────────────────────────────────── -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>">
            <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="MediSlot Logo" width="32" height="32" class="d-inline-block align-top rounded-circle" style="object-fit: cover; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <span class="brand-text fw-bold text-dark">Medi<span class="text-primary">Slot</span></span>
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/contact.php">Contact</a>
                </li>
            </ul>

            <!-- Right Side Buttons -->
            <div class="d-flex align-items-center gap-2">
                <!-- Dark / Light Toggle -->
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle" title="Toggle theme">
                    <i class="fas fa-moon"></i>
                </button>

                <?php if (isLoggedIn()): ?>
                    <!-- Show dashboard link based on role -->
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="<?= BASE_URL ?>/admin/" class="btn btn-primary btn-sm rounded-pill">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    <?php elseif ($_SESSION['role'] === 'doctor'): ?>
                        <a href="<?= BASE_URL ?>/doctor/" class="btn btn-success btn-sm rounded-pill">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/patient/" class="btn btn-info btn-sm rounded-pill text-white">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login.php" class="btn btn-outline-primary btn-sm rounded-pill">
                        <i class="fas fa-sign-in-alt me-1"></i> Login
                    </a>
                    <a href="<?= BASE_URL ?>/register.php" class="btn btn-primary btn-sm rounded-pill">
                        <i class="fas fa-user-plus me-1"></i> Register
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<!-- End Navbar -->
