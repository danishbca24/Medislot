<?php
/**
 * patient/doctor-profile.php - Doctor Full Profile and Location/Schedule details
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requirePatient();

$pageTitle = 'Doctor Profile';
$doctor_id = (int)($_GET['doctor_id'] ?? 0);

if (!$doctor_id) {
    flashMessage('danger', 'Doctor not found.');
    redirect(BASE_URL . '/patient/search-doctor.php');
}

// Fetch doctor details
$doctorQuery = $conn->query("
    SELECT d.*, dep.name AS dept_name,
           IFNULL(AVG(f.rating),0) AS avg_rating,
           COUNT(DISTINCT f.id) AS review_count
    FROM doctors d
    LEFT JOIN departments dep ON dep.id = d.department_id
    LEFT JOIN feedback f ON f.doctor_id = d.id
    WHERE d.id = $doctor_id AND d.status = 'active'
    GROUP BY d.id
");

$doctor = $doctorQuery->fetch_assoc();

if (!$doctor) {
    flashMessage('danger', 'Doctor not found or inactive.');
    redirect(BASE_URL . '/patient/search-doctor.php');
}

// Fetch availability schedules at hospitals/clinics
$schedules = $conn->query("
    SELECT l.*, h.name AS hospital_name, h.address AS hospital_address, h.phone AS hospital_phone, h.type AS hospital_type
    FROM doctor_locations l
    JOIN hospitals h ON h.id = l.hospital_id
    WHERE l.doctor_id = $doctor_id AND l.is_available = 1
    ORDER BY FIELD(l.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), l.start_time
");
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dr. <?= htmlspecialchars($doctor['name']) ?> - Profile | MediSlot</title>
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
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-user-md me-2 text-primary"></i>Doctor Profile</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="<?= BASE_URL ?>/patient/search-doctor.php" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="fas fa-arrow-left me-1"></i>Back to Doctors</a>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <div class="row g-4">
                <!-- Left: Profile Summary -->
                <div class="col-lg-4">
                    <div class="content-card text-center p-4">
                        <img src="<?= getDoctorAvatar($doctor) ?>"
                             class="avatar mb-3" style="width:130px;height:130px; border: 4px solid #f0f4f9;" alt="Doctor">
                        <h4 class="fw-800 mb-1">Dr. <?= htmlspecialchars($doctor['name']) ?></h4>
                        <p class="text-primary fw-600 mb-2"><?= htmlspecialchars($doctor['specialization'] ?? '') ?></p>
                        <span class="badge bg-primary rounded-pill mb-3" style="font-size:.8rem;"><?= htmlspecialchars($doctor['dept_name'] ?? '') ?></span>
                        
                        <hr class="my-3 opacity-10">

                        <div class="row g-3 text-start small mb-4">
                            <div class="col-6">
                                <span class="text-muted d-block">Experience</span>
                                <strong class="text-dark font-inter"><i class="fas fa-briefcase me-1 text-secondary"></i><?= (int)($doctor['experience'] ?? 0) ?> Years</strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Consultation Fee</span>
                                <strong class="text-dark font-inter"><i class="fas fa-rupee-sign me-1 text-secondary"></i>₹<?= number_format($doctor['fee'] ?? 0) ?></strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Qualifications</span>
                                <strong class="text-dark"><i class="fas fa-graduation-cap me-1 text-secondary"></i><?= htmlspecialchars($doctor['qualification'] ?? 'N/A') ?></strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Rating</span>
                                <strong class="text-dark"><i class="fas fa-star text-warning me-1"></i><?= number_format($doctor['avg_rating'], 1) ?>/5 (<?= $doctor['review_count'] ?>)</strong>
                            </div>
                        </div>

                        <a href="<?= BASE_URL ?>/patient/book-appointment.php?doctor_id=<?= $doctor['id'] ?>" class="btn btn-primary rounded-pill w-100 py-2 fw-600">
                            <i class="fas fa-calendar-plus me-2"></i>Book Appointment Now
                        </a>
                    </div>
                </div>

                <!-- Right: Details & Schedule -->
                <div class="col-lg-8">
                    <!-- Bio Card -->
                    <div class="content-card p-4 mb-4">
                        <h5 class="fw-700 mb-3 text-dark"><i class="fas fa-info-circle me-2 text-primary"></i>About Dr. <?= htmlspecialchars($doctor['name']) ?></h5>
                        <p class="text-muted mb-0 lead-sm" style="line-height:1.7;">
                            <?= nl2br(htmlspecialchars($doctor['bio'] ?? 'No bio available for this doctor.')) ?>
                        </p>
                    </div>

                    <!-- Availability Schedule -->
                    <div class="content-card p-4">
                        <h5 class="fw-700 mb-3 text-dark"><i class="fas fa-clock me-2 text-primary"></i>Hospital & Clinic Schedule</h5>
                        
                        <?php if ($schedules->num_rows === 0): ?>
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-calendar-times fa-3x mb-2 opacity-50"></i>
                            <p class="mb-0">No active scheduled hours found for this doctor.</p>
                        </div>
                        <?php else: ?>
                        <div class="table-wrapper">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Day</th>
                                        <th>Location</th>
                                        <th>Type</th>
                                        <th>Timings</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($sched = $schedules->fetch_assoc()): ?>
                                    <tr>
                                        <td><span class="badge bg-secondary rounded-pill px-3 py-2 fw-600"><?= $sched['day'] ?></span></td>
                                        <td>
                                            <div class="fw-600 text-dark"><?= htmlspecialchars($sched['hospital_name']) ?></div>
                                            <small class="text-muted text-truncate d-block" style="max-width:250px;" title="<?= htmlspecialchars($sched['hospital_address']) ?>">
                                                <i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($sched['hospital_address']) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <span class="badge <?= $sched['hospital_type'] === 'hospital' ? 'bg-info-subtle text-info' : 'bg-success-subtle text-success' ?> rounded-pill px-2.5 py-1">
                                                <i class="<?= $sched['hospital_type'] === 'hospital' ? 'fas fa-hospital' : 'fas fa-clinic-medical' ?> me-1"></i>
                                                <?= ucfirst($sched['hospital_type']) ?>
                                            </span>
                                        </td>
                                        <td class="font-inter fw-600 text-secondary">
                                            <?= date('h:i A', strtotime($sched['start_time'])) ?> - <?= date('h:i A', strtotime($sched['end_time'])) ?>
                                        </td>
                                        <td>
                                            <a href="<?= BASE_URL ?>/patient/book-appointment.php?doctor_id=<?= $doctor['id'] ?>&hospital_id=<?= $sched['hospital_id'] ?>&day=<?= $sched['day'] ?>" 
                                               class="btn btn-primary btn-sm rounded-pill">
                                                <i class="fas fa-chevron-right"></i> Book
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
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
