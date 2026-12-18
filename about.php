<?php
/**
 * about.php - About MediSlot
 */
require_once 'includes/config.php';
require_once 'includes/auth.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$pageTitle = 'About Us';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> | MediSlot</title>
    <meta name="description" content="Learn about MediSlot – the online doctor appointment management platform connecting patients with trusted doctors.">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<!-- Public Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(135deg,#1e3a5f,#2563eb);">
    <div class="container">
        <a class="navbar-brand fw-800" href="<?= BASE_URL ?>/">
            <i class="fas fa-heartbeat me-2"></i>MediSlot
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="<?= BASE_URL ?>/about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login.php">Login</a></li>
                <li class="nav-item ms-2">
                    <a class="btn btn-light btn-sm rounded-pill px-3" href="<?= BASE_URL ?>/register.php">Register Free</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero -->
<section style="background:linear-gradient(135deg,#1e3a5f,#2563eb);color:#fff;padding:80px 0;">
    <div class="container text-center">
        <h1 class="fw-800 display-5 mb-3">About <span style="color:#93c5fd;">MediSlot</span></h1>
        <p class="lead opacity-75 mx-auto" style="max-width:600px;">
            We connect patients with the best doctors for a seamless, trusted, and modern healthcare experience.
        </p>
    </div>
</section>

<!-- Mission -->
<section class="py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h2 class="fw-800 mb-4">Our <span class="text-primary">Mission</span></h2>
                <p class="text-muted mb-3">MediSlot was created with a single goal: make quality healthcare accessible to everyone. We believe that finding a reliable doctor, booking an appointment, and managing your health journey should be effortless.</p>
                <p class="text-muted mb-4">Our platform bridges the gap between patients and doctors by providing a transparent, secure, and user-friendly system for online appointment management.</p>
                <div class="d-flex flex-column gap-3">
                    <?php foreach([
                        ['fa-shield-alt text-primary','Secure & Private','Your data is encrypted and protected at all times.'],
                        ['fa-clock text-success','24/7 Availability','Book appointments any time, from anywhere.'],
                        ['fa-user-md text-warning','Verified Doctors','All doctors are verified by our admin team.'],
                    ] as [$icon, $title, $desc]): ?>
                    <div class="d-flex align-items-start gap-3">
                        <div style="width:40px;height:40px;background:#eff6ff;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas <?= $icon ?>"></i>
                        </div>
                        <div>
                            <div class="fw-700"><?= $title ?></div>
                            <small class="text-muted"><?= $desc ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <?php foreach([
                        ['fa-user-md','500+','Verified Doctors','card-blue'],
                        ['fa-users','10,000+','Happy Patients','card-green'],
                        ['fa-calendar-check','25,000+','Appointments Done','card-orange'],
                        ['fa-hospital','50+','Departments','card-red'],
                    ] as [$icon,$num,$label,$cls]): ?>
                    <div class="col-6">
                        <div class="dash-card <?= $cls ?> text-center py-4">
                            <i class="fas <?= $icon ?> fa-2x text-white mb-2"></i>
                            <div class="dash-card-value"><?= $num ?></div>
                            <div class="dash-card-sub text-white-50"><?= $label ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="py-5" style="background:#f8faff;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-800">Our Core <span class="text-primary">Values</span></h2>
            <p class="text-muted">The principles that guide everything we do.</p>
        </div>
        <div class="row g-4">
            <?php foreach([
                ['fa-heart','Patient First','Every decision we make puts patient wellbeing at the center.'],
                ['fa-handshake','Trust','We build transparent relationships between doctors and patients.'],
                ['fa-bolt','Innovation','We continuously improve with modern technology.'],
                ['fa-leaf','Accessibility','Healthcare for everyone, everywhere.'],
            ] as [$icon,$title,$desc]): ?>
            <div class="col-md-6 col-lg-3">
                <div class="content-card text-center p-4 h-100">
                    <div class="dash-card-icon icon-blue mx-auto mb-3"><i class="fas <?= $icon ?>"></i></div>
                    <h5 class="fw-700"><?= $title ?></h5>
                    <p class="text-muted small mb-0"><?= $desc ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5" style="background:linear-gradient(135deg,#1e3a5f,#2563eb);color:#fff;text-align:center;">
    <div class="container">
        <h2 class="fw-800 mb-3">Ready to Get Started?</h2>
        <p class="opacity-75 mb-4">Join thousands of patients using MediSlot for their healthcare needs.</p>
        <a href="<?= BASE_URL ?>/register.php" class="btn btn-light btn-lg rounded-pill px-5 me-3">Register Free</a>
        <a href="<?= BASE_URL ?>/contact.php" class="btn btn-outline-light btn-lg rounded-pill px-5">Contact Us</a>
    </div>
</section>

<!-- Footer -->
<footer class="py-4 text-center text-muted" style="background:#111;color:#aaa;">
    <p class="mb-0">&copy; <?= date('Y') ?> MediSlot – Online Doctor Appointment System. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
