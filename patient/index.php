<?php
/**
 * patient/index.php - Patient Dashboard
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requirePatient();

$pageTitle  = 'Patient Dashboard';
$patient_id = $_SESSION['patient_id'];

// ── Stats ──────────────────────────────────────────────────────
$upcoming  = $conn->query("SELECT COUNT(*) c FROM appointments WHERE patient_id=$patient_id AND appointment_date>=CURDATE() AND status IN ('pending','approved')")->fetch_assoc()['c'];
$completed = $conn->query("SELECT COUNT(*) c FROM appointments WHERE patient_id=$patient_id AND status='completed'")->fetch_assoc()['c'];
$total     = $conn->query("SELECT COUNT(*) c FROM appointments WHERE patient_id=$patient_id")->fetch_assoc()['c'];
$rxCount   = $conn->query("SELECT COUNT(*) c FROM prescriptions WHERE patient_id=$patient_id")->fetch_assoc()['c'];

// ── Upcoming appointments (next 5) ────────────────────────────
$upcomingList = $conn->query("
    SELECT a.*, d.name AS doctor_name, d.specialization, d.image AS doc_image, d.gender
    FROM appointments a
    JOIN doctors d ON d.id = a.doctor_id
    WHERE a.patient_id=$patient_id AND a.appointment_date>=CURDATE() AND a.status IN ('pending','approved')
    ORDER BY a.appointment_date ASC, a.appointment_time ASC
    LIMIT 5
");

// ── Patient info ──────────────────────────────────────────────
$patient = $conn->query("SELECT * FROM patients WHERE id=$patient_id")->fetch_assoc();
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
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
                <span class="badge bg-primary rounded-pill px-3"><?= date('d M Y') ?></span>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <!-- Welcome Banner -->
            <div class="content-card mb-4 p-4" style="background:linear-gradient(135deg,#1e3a5f,#2563eb);color:#fff;border-radius:16px;">
                <div class="d-flex align-items-center gap-4">
                    <img src="<?= getUserAvatar($patient['image'] ?? '', $patient['name'] ?? 'Patient') ?>"
                         class="avatar avatar-lg" alt="Patient">
                    <div>
                        <h4 class="fw-700 mb-1">Hello, <?= htmlspecialchars($_SESSION['patient_name']) ?>!</h4>
                        <p class="mb-2 opacity-75">Your health, our priority.</p>
                        <a href="<?= BASE_URL ?>/patient/book-appointment.php" class="btn btn-light btn-sm rounded-pill">
                            <i class="fas fa-calendar-plus me-1"></i>Book Appointment
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="dash-card card-blue">
                        <div class="dash-card-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-calendar-alt fa-lg text-white"></i></div>
                        <div>
                            <div class="dash-card-title text-white-50">Upcoming</div>
                            <div class="dash-card-value" data-count="<?= $upcoming ?>"><?= $upcoming ?></div>
                            <div class="dash-card-sub text-white-50">Pending / Approved</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="dash-card card-green">
                        <div class="dash-card-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-check-circle fa-lg text-white"></i></div>
                        <div>
                            <div class="dash-card-title text-white-50">Completed</div>
                            <div class="dash-card-value" data-count="<?= $completed ?>"><?= $completed ?></div>
                            <div class="dash-card-sub text-white-50">Visits done</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="dash-card card-orange">
                        <div class="dash-card-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-calendar fa-lg text-white"></i></div>
                        <div>
                            <div class="dash-card-title text-white-50">Total Bookings</div>
                            <div class="dash-card-value" data-count="<?= $total ?>"><?= $total ?></div>
                            <div class="dash-card-sub text-white-50">All time</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="dash-card card-red">
                        <div class="dash-card-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-file-prescription fa-lg text-white"></i></div>
                        <div>
                            <div class="dash-card-title text-white-50">Prescriptions</div>
                            <div class="dash-card-value" data-count="<?= $rxCount ?>"><?= $rxCount ?></div>
                            <div class="dash-card-sub text-white-50">From doctors</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming appointments -->
            <div class="content-card">
                <div class="content-card-header">
                    <h5><i class="fas fa-calendar-check me-2 text-primary"></i>Upcoming Appointments</h5>
                    <a href="<?= BASE_URL ?>/patient/appointments.php" class="btn btn-primary btn-sm rounded-pill">View All</a>
                </div>
                <div class="table-wrapper">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr><th>#</th><th>Doctor</th><th>Date &amp; Time</th><th>Symptoms</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php if ($upcomingList->num_rows === 0): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-calendar-times fa-2x mb-2 d-block opacity-50"></i>No upcoming appointments.
                                <a href="<?= BASE_URL ?>/patient/book-appointment.php" class="d-block mt-2">Book one now!</a>
                            </td></tr>
                            <?php else: $i=1; while ($row=$upcomingList->fetch_assoc()): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= getDoctorAvatar(['image' => $row['doc_image'], 'name' => $row['doctor_name'], 'gender' => $row['gender']]) ?>"
                                             class="avatar avatar-sm" alt="Doctor">
                                        <div>
                                            <div class="fw-600">Dr. <?= htmlspecialchars($row['doctor_name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($row['specialization']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-600"><?= date('d M Y', strtotime($row['appointment_date'])) ?></div>
                                    <small class="text-muted"><?= date('h:i A', strtotime($row['appointment_time'])) ?></small>
                                </td>
                                <td><small><?= htmlspecialchars(substr($row['reason'] ?? 'N/A', 0, 40)) ?></small></td>
                                <td><span class="badge badge-status status-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                            </tr>
                            <?php endwhile; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
