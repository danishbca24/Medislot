<?php
/**
 * doctor/index.php - Doctor Dashboard
 *
 * Shows today's appointments, upcoming, completed, and a schedule overview.
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireDoctor();

$pageTitle  = 'Doctor Dashboard';
$doctor_id  = $_SESSION['doctor_id'];

// ── Stats ──────────────────────────────────────────────────────
$today      = date('Y-m-d');
$todayAppts = $conn->query("SELECT COUNT(*) c FROM appointments WHERE doctor_id=$doctor_id AND appointment_date='$today' AND status IN ('approved','pending')")->fetch_assoc()['c'];
$upcoming   = $conn->query("SELECT COUNT(*) c FROM appointments WHERE doctor_id=$doctor_id AND appointment_date>'$today' AND status='approved'")->fetch_assoc()['c'];
$completed  = $conn->query("SELECT COUNT(*) c FROM appointments WHERE doctor_id=$doctor_id AND status='completed'")->fetch_assoc()['c'];
$pending    = $conn->query("SELECT COUNT(*) c FROM appointments WHERE doctor_id=$doctor_id AND status='pending'")->fetch_assoc()['c'];

// ── Today's appointments (strictly pending / approved due appointments) ──────────────────────────────────────
$todayList = $conn->query("
    SELECT a.*, p.name AS patient_name, p.phone, p.image AS patient_image,
           h.name AS hospital_name, dl.building_number, dl.room_number
    FROM appointments a
    JOIN patients p ON p.id = a.patient_id
    LEFT JOIN hospitals h ON h.id = a.hospital_id
    LEFT JOIN doctor_locations dl ON dl.doctor_id = a.doctor_id 
         AND dl.hospital_id = a.hospital_id 
         AND dl.day = DAYNAME(a.appointment_date)
    WHERE a.doctor_id=$doctor_id AND a.appointment_date='$today' AND a.status IN ('pending', 'approved')
    ORDER BY a.appointment_time ASC
    LIMIT 10
");

// ── Doctor info ───────────────────────────────────────────────
$doc = $conn->query("SELECT d.*, dep.name AS dept_name FROM doctors d LEFT JOIN departments dep ON dep.id=d.department_id WHERE d.id=$doctor_id")->fetch_assoc();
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

        <!-- Top Bar -->
        <div class="dash-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <h5 class="dash-topbar-title mb-0">
                    <i class="fas fa-tachometer-alt me-2 text-success"></i>Dashboard
                </h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <span class="badge bg-success rounded-pill px-3"><?= date('d M Y') ?></span>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <!-- Welcome Banner -->
            <div class="content-card mb-4 p-4" style="background: linear-gradient(135deg,#065f46,#059669); color:#fff; border-radius:16px;">
                <div class="d-flex align-items-center gap-4">
                    <img src="<?= BASE_URL ?>/uploads/doctors/<?= htmlspecialchars($doc['image'] ?? 'default.png') ?>"
                         onerror="this.src='<?= BASE_URL ?>/assets/images/default-avatar.png'"
                         class="avatar avatar-lg" alt="Doctor">
                    <div>
                        <h4 class="fw-700 mb-1">Welcome, Dr. <?= htmlspecialchars($_SESSION['doctor_name']) ?>!</h4>
                        <p class="mb-0 opacity-75">
                            <i class="fas fa-hospital me-1"></i><?= htmlspecialchars($doc['dept_name'] ?? 'General') ?>
                            &nbsp;|&nbsp;
                            <i class="fas fa-stethoscope me-1"></i><?= htmlspecialchars($doc['specialization'] ?? '') ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="dash-card card-blue">
                        <div class="dash-card-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-calendar-day fa-lg text-white"></i></div>
                        <div>
                            <div class="dash-card-title text-white-50">Today's Appointments</div>
                            <div class="dash-card-value" data-count="<?= $todayAppts ?>"><?= $todayAppts ?></div>
                            <div class="dash-card-sub text-white-50"><?= date('d M Y') ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="dash-card card-green">
                        <div class="dash-card-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-calendar-check fa-lg text-white"></i></div>
                        <div>
                            <div class="dash-card-title text-white-50">Upcoming</div>
                            <div class="dash-card-value" data-count="<?= $upcoming ?>"><?= $upcoming ?></div>
                            <div class="dash-card-sub text-white-50">Approved future</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="dash-card card-orange">
                        <div class="dash-card-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-check-double fa-lg text-white"></i></div>
                        <div>
                            <div class="dash-card-title text-white-50">Completed</div>
                            <div class="dash-card-value" data-count="<?= $completed ?>"><?= $completed ?></div>
                            <div class="dash-card-sub text-white-50">All time</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="dash-card card-red">
                        <div class="dash-card-icon" style="background:rgba(255,255,255,.2);"><i class="fas fa-clock fa-lg text-white"></i></div>
                        <div>
                            <div class="dash-card-title text-white-50">Pending</div>
                            <div class="dash-card-value" data-count="<?= $pending ?>"><?= $pending ?></div>
                            <div class="dash-card-sub text-white-50">Awaiting approval</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Today's Schedule -->
            <div class="content-card">
                <div class="content-card-header">
                    <h5><i class="fas fa-list-ul me-2 text-success"></i>Today's Schedule</h5>
                    <a href="<?= BASE_URL ?>/doctor/appointments.php" class="btn btn-success btn-sm rounded-pill">View All</a>
                </div>
                <div class="table-wrapper">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Time</th>
                                <th>Symptoms</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($todayList->num_rows === 0): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4"><i class="fas fa-calendar-times fa-2x mb-2 d-block opacity-50"></i>No appointments today</td></tr>
                            <?php else: $i=1; while ($row = $todayList->fetch_assoc()): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= BASE_URL ?>/uploads/patients/<?= htmlspecialchars($row['patient_image'] ?? '') ?>"
                                             onerror="this.src='<?= BASE_URL ?>/assets/images/default-avatar.png'"
                                             class="avatar avatar-sm" alt="Patient">
                                        <div>
                                            <div class="fw-600"><?= htmlspecialchars($row['patient_name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($row['phone']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                 <td>
                                     <div class="fw-600"><?= date('h:i A', strtotime($row['appointment_time'])) ?></div>
                                     <span class="badge bg-light text-secondary border small mt-1 font-inter" style="font-size: 0.65rem;">
                                         <i class="fas fa-hospital me-1 text-success"></i><?= htmlspecialchars($row['hospital_name'] ?? 'Partner Clinic') ?>
                                         <br>
                                         <i class="fas fa-door-open me-1 text-info"></i><?= htmlspecialchars($row['building_number'] ?? 'Main Block') ?>, <?= htmlspecialchars($row['room_number'] ?? 'Room 101') ?>
                                     </span>
                                 </td>
                                 <td><small><?= htmlspecialchars(substr($row['reason'] ?? 'N/A', 0, 40)) ?></small></td>
                                 <td><span class="badge badge-status status-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                                 <td>
                                     <a href="<?= BASE_URL ?>/doctor/appointments.php"
                                        class="btn btn-outline-success btn-sm rounded-pill">
                                         <i class="fas fa-eye"></i>
                                     </a>
                                 </td>
                            </tr>
                            <?php endwhile; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div><!-- /p-4 -->
    </div><!-- /main-content -->
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
