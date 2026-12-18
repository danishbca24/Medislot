<?php
/**
 * contact.php - Contact Form
 */
require_once 'includes/config.php';
require_once 'includes/auth.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$success = false;
$pageTitle = 'Contact Us';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    // In production, send an email; here we just show success
    $name    = sanitize($_POST['name']);
    $email   = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    // Store in feedback table or just display success
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> | MediSlot</title>
    <meta name="description" content="Contact MediSlot support. We're here to help patients, doctors, and admins with any queries.">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<!-- Navbar -->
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
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/about.php">About</a></li>
                <li class="nav-item"><a class="nav-link active" href="<?= BASE_URL ?>/contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login.php">Login</a></li>
                <li class="nav-item ms-2">
                    <a class="btn btn-light btn-sm rounded-pill px-3" href="<?= BASE_URL ?>/register.php">Register Free</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero -->
<section style="background:linear-gradient(135deg,#1e3a5f,#2563eb);color:#fff;padding:70px 0 50px;">
    <div class="container text-center">
        <h1 class="fw-800 display-5 mb-2">Contact <span style="color:#93c5fd;">Us</span></h1>
        <p class="opacity-75">We're here to help. Reach out to us anytime.</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Info -->
            <div class="col-lg-4">
                <h3 class="fw-800 mb-4">Get in <span class="text-primary">Touch</span></h3>
                <p class="text-muted mb-4">Have questions? Our team is available Monday–Friday, 9AM–6PM. We usually respond within 24 hours.</p>
                <div class="d-flex flex-column gap-4">
                    <?php foreach([
                        ['fa-map-marker-alt text-primary','Address','123 Health Avenue, Medical District, City – 400001'],
                        ['fa-phone text-success','Phone','+91 98765 43210'],
                        ['fa-envelope text-warning','Email','support@medislot.com'],
                        ['fa-clock text-info','Working Hours','Mon – Fri: 9:00 AM – 6:00 PM'],
                    ] as [$icon,$label,$val]): ?>
                    <div class="d-flex align-items-start gap-3">
                        <div style="width:42px;height:42px;background:#eff6ff;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas <?= $icon ?>"></i>
                        </div>
                        <div>
                            <div class="fw-700 small"><?= $label ?></div>
                            <p class="text-muted small mb-0"><?= $val ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Form -->
            <div class="col-lg-8">
                <div class="content-card p-4">
                    <?php if ($success): ?>
                    <div class="alert alert-success rounded-3">
                        <i class="fas fa-check-circle me-2"></i>
                        Thank you for contacting us! We will get back to you within 24 hours.
                    </div>
                    <?php endif; ?>
                    <h4 class="fw-700 mb-4">Send a Message</h4>
                    <form method="POST" id="contactForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-600">Your Name *</label>
                                <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-600">Email Address *</label>
                                <input type="email" name="email" class="form-control" placeholder="john@email.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-600">Subject *</label>
                                <input type="text" name="subject" class="form-control" placeholder="How can we help?" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-600">Message *</label>
                                <textarea name="message" class="form-control" rows="5" placeholder="Describe your query in detail..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="send_message" class="btn btn-primary rounded-pill px-5">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="py-5" style="background:#f8faff;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-800">Frequently Asked <span class="text-primary">Questions</span></h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <?php
                    $faqs = [
                        ['How do I book an appointment?', 'Register as a patient, log in, go to "Book Appointment", select a doctor, choose a date and available time slot, and confirm.'],
                        ['Are the doctors verified?', 'Yes, all doctors on MediSlot are added and verified by our system administrators.'],
                        ['Can I cancel my appointment?', 'Yes, you can cancel a pending appointment from your "My Appointments" page.'],
                        ['How do I get my prescription?', 'After your appointment is completed, the doctor will upload a prescription. You can view and download it from your "Prescriptions" page.'],
                        ['Is my data secure?', 'Absolutely. We use industry-standard encryption and never share your personal data with third parties.'],
                    ];
                    foreach ($faqs as $i => [$q, $a]):
                    ?>
                    <div class="accordion-item border-0 mb-2 rounded-3 overflow-hidden shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $i>0?'collapsed':'' ?> fw-600" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>">
                                <?= $q ?>
                            </button>
                        </h2>
                        <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i===0?'show':'' ?>" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted"><?= $a ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="py-4 text-center" style="background:#111;color:#aaa;">
    <p class="mb-0">&copy; <?= date('Y') ?> MediSlot – Online Doctor Appointment System. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
