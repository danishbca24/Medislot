<?php
/**
 * index.php - Landing/Home Page
 * 
 * Shows hero banner, stats, services, featured doctors, and CTA.
 * No login required for this page.
 */
require_once 'includes/config.php';
require_once 'includes/auth.php';

$pageTitle = 'Home';

// ── Fetch Stats for display ────────────────────────────────────
$totalDoctors      = $conn->query("SELECT COUNT(*) as c FROM doctors WHERE status='active'")->fetch_assoc()['c'];
$totalPatients     = $conn->query("SELECT COUNT(*) as c FROM patients WHERE status='active'")->fetch_assoc()['c'];
$totalAppointments = $conn->query("SELECT COUNT(*) as c FROM appointments")->fetch_assoc()['c'];

// ── Fetch Featured Doctors (max 6) ─────────────────────────────
$featuredDoctors = $conn->query("
    SELECT d.*, dep.name AS dept_name,
           IFNULL(AVG(f.rating), 0) AS avg_rating,
           COUNT(f.id) AS review_count
    FROM doctors d
    LEFT JOIN departments dep ON dep.id = d.department_id
    LEFT JOIN feedback f ON f.doctor_id = d.id
    WHERE d.status = 'active'
    GROUP BY d.id
    ORDER BY avg_rating DESC
    LIMIT 6
");

// ── Fetch Departments ──────────────────────────────────────────
$departments = $conn->query("SELECT * FROM departments LIMIT 8");

include 'includes/header.php';
?>

<!-- ── Hero Section ─────────────────────────────────────────── -->
<section class="hero-section text-white">
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 animate-in">
                <span class="badge bg-white text-primary fw-bold px-3 py-2 mb-3 d-inline-block">
                    🏥 Trusted Healthcare Platform
                </span>
                <h1 class="hero-title text-white mb-3">
                    Book Doctor Appointments <span class="text-warning">Online</span>
                </h1>
                <p class="hero-subtitle mb-4">
                    Connect with experienced doctors, book appointments instantly, and manage your health journey all in one place.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= BASE_URL ?>/register.php" class="btn btn-warning btn-lg fw-bold px-4 py-2 rounded-pill">
                        <i class="fas fa-calendar-plus me-2"></i> Book Appointment
                    </a>
                    <a href="<?= BASE_URL ?>/about.php" class="btn btn-outline-light btn-lg px-4 py-2 rounded-pill">
                        <i class="fas fa-info-circle me-2"></i> Learn More
                    </a>
                </div>
            </div>
            <!-- Stats Panel -->
            <div class="col-lg-6 animate-in">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stat-card text-center p-4 h-100">
                            <div class="stat-icon bg-primary bg-opacity-10 text-primary mx-auto mb-2">
                                <i class="fas fa-user-md fa-lg"></i>
                            </div>
                            <h3 class="fw-800 mb-0" data-count="<?= $totalDoctors ?>"><?= $totalDoctors ?></h3>
                            <small class="text-muted fw-600">Expert Doctors</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card text-center p-4 h-100">
                            <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto mb-2">
                                <i class="fas fa-users fa-lg"></i>
                            </div>
                            <h3 class="fw-800 mb-0" data-count="<?= $totalPatients ?>"><?= $totalPatients ?></h3>
                            <small class="text-muted fw-600">Happy Patients</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card text-center p-4 h-100">
                            <div class="stat-icon bg-warning bg-opacity-10 text-warning mx-auto mb-2">
                                <i class="fas fa-calendar-check fa-lg"></i>
                            </div>
                            <h3 class="fw-800 mb-0" data-count="<?= $totalAppointments ?>"><?= $totalAppointments ?></h3>
                            <small class="text-muted fw-600">Appointments Made</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card text-center p-4 h-100">
                            <div class="stat-icon bg-danger bg-opacity-10 text-danger mx-auto mb-2">
                                <i class="fas fa-hospital fa-lg"></i>
                            </div>
                            <h3 class="fw-800 mb-0" data-count="8">8</h3>
                            <small class="text-muted fw-600">Specializations</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Services Section ──────────────────────────────────────── -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge">What We Offer</span>
            <h2 class="section-title mt-1">Our <span class="text-primary">Services</span></h2>
            <p class="section-subtitle">Quality healthcare made accessible and convenient</p>
        </div>
        <div class="row g-4">
            <?php
            $services = [
                ['fas fa-stethoscope', 'Specialist Doctors',   'Access to verified specialists across 8+ medical departments.'],
                ['fas fa-calendar-alt','Easy Appointment',     'Book appointments in minutes with your preferred doctor.'],
                ['fas fa-file-medical','Online Prescriptions', 'Receive and download digital prescriptions anytime.'],
                ['fas fa-shield-alt',  'Secure & Private',     'Your health data is protected with industry-grade security.'],
                ['fas fa-clock',       '24/7 Support',         'Our helpdesk is available round the clock for assistance.'],
                ['fas fa-mobile-alt',  'Mobile Friendly',      'Access the system from any device, anywhere.'],
            ];
            foreach ($services as $sv): ?>
            <div class="col-lg-4 col-md-6">
                <div class="service-card animate-in">
                    <div class="service-icon">
                        <i class="<?= $sv[0] ?>"></i>
                    </div>
                    <h5 class="fw-700 mt-2"><?= $sv[1] ?></h5>
                    <p class="text-muted small mb-0"><?= $sv[2] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── Departments Section ───────────────────────────────────── -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge">Medical Specializations</span>
            <h2 class="section-title mt-1">Our <span class="text-primary">Departments</span></h2>
        </div>
        <div class="row g-3">
            <?php
            $deptIcons = ['fa-heart','fa-brain','fa-bone','fa-baby','fa-hand-sparkles','fa-stethoscope','fa-venus','fa-eye'];
            $i = 0;
            while ($dept = $departments->fetch_assoc()):
            ?>
            <div class="col-lg-3 col-md-4 col-6">
                <a href="<?= BASE_URL ?>/patient/specializations.php?dept=<?= $dept['id'] ?>" class="text-decoration-none">
                <div class="content-card text-center p-3 h-100 animate-in" style="cursor:pointer;">
                    <div class="service-icon mx-auto mb-2" style="width:50px;height:50px;font-size:1.3rem;">
                        <i class="fas <?= $deptIcons[$i] ?? 'fa-plus-circle' ?>"></i>
                    </div>
                    <p class="fw-600 mb-0 small"><?= htmlspecialchars($dept['name']) ?></p>
                </div>
                </a>
            </div>
            <?php $i++; endwhile; ?>
        </div>
    </div>
</section>

<!-- ── Featured Doctors ──────────────────────────────────────── -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge">Meet Our Team</span>
            <h2 class="section-title mt-1">Featured <span class="text-primary">Doctors</span></h2>
            <p class="section-subtitle">Experienced and compassionate healthcare professionals</p>
        </div>
        <div class="row g-4">
            <?php while ($doc = $featuredDoctors->fetch_assoc()): ?>
            <div class="col-lg-4 col-md-6">
                <div class="doctor-card animate-in">
                    <!-- Doctor Image -->
                    <img src="<?= getDoctorAvatar($doc) ?>"
                         alt="<?= htmlspecialchars($doc['name']) ?>"
                         class="doctor-card-img"
                         loading="lazy">
                    <div class="doctor-card-body">
                        <p class="doctor-spec mb-1">
                            <i class="fas fa-stethoscope me-1"></i>
                            <?= htmlspecialchars($doc['dept_name']) ?>
                        </p>
                        <h5 class="doctor-name"><?= htmlspecialchars($doc['name']) ?></h5>
                        <p class="doctor-fee mb-2">
                            <i class="fas fa-graduation-cap me-1 text-muted"></i>
                            <?= htmlspecialchars($doc['qualification']) ?>
                        </p>
                        <!-- Star Rating -->
                        <div class="stars mb-3">
                            <?php $stars = round($doc['avg_rating']); for ($s=1;$s<=5;$s++): ?>
                                <i class="fas fa-star <?= $s <= $stars ? '' : 'text-muted opacity-25' ?>"></i>
                            <?php endfor; ?>
                            <span class="text-muted small ms-1">(<?= $doc['review_count'] ?> reviews)</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-700 text-primary">₹<?= number_format($doc['fee'], 0) ?> / visit</span>
                            <a href="<?= BASE_URL ?>/patient/book-appointment.php?doctor_id=<?= $doc['id'] ?>"
                               class="btn btn-primary btn-sm rounded-pill">
                               Book Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- ── CTA Section ───────────────────────────────────────────── -->
<section class="py-5 bg-gradient-primary text-white text-center">
    <div class="container py-3">
        <h2 class="fw-800 mb-2">Ready to take care of your health?</h2>
        <p class="mb-4 opacity-75">Register today and book your first appointment for free!</p>
        <a href="<?= BASE_URL ?>/register.php" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold">
            <i class="fas fa-user-plus me-2"></i> Get Started Free
        </a>
    </div>
</section>

<!-- Scroll to top button -->
<button id="scrollTop" title="Back to top"><i class="fas fa-arrow-up"></i></button>

<?php include 'includes/footer.php'; ?>
