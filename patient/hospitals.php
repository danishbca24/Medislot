<?php
/**
 * patient/hospitals.php - Categorized Hospitals Listing (Private vs Government)
 * 
 * Shows details, specializations provided, and doctor sitting schedules for both types of hospitals.
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requirePatient();

$pageTitle = 'Hospitals & Schedules';

// Fetch Private Hospitals
$privateHospitals = $conn->query("SELECT * FROM hospitals WHERE ownership='Private' ORDER BY name");

// Fetch Government Hospitals
$govtHospitals = $conn->query("SELECT * FROM hospitals WHERE ownership='Government' ORDER BY name");

// Helper to fetch specializations (departments) provided by a specific hospital based on active doctor schedules
function getHospitalSpecializations($hospitalId) {
    global $conn;
    $stmt = $conn->prepare("
        SELECT DISTINCT dep.id, dep.name, dep.description
        FROM departments dep
        JOIN doctors d ON d.department_id = dep.id
        JOIN doctor_locations dl ON dl.doctor_id = d.id
        WHERE dl.hospital_id = ? AND dl.is_available = 1 AND d.status = 'active'
        ORDER BY dep.name
    ");
    $stmt->bind_param('i', $hospitalId);
    $stmt->execute();
    return $stmt->get_result();
}

// Helper to fetch doctor schedules under a hospital
function getHospitalDoctors($hospitalId) {
    global $conn;
    $stmt = $conn->prepare("
        SELECT dl.*, d.id AS doc_id, d.name AS doctor_name, d.specialization, d.qualification, d.image AS doc_image, d.gender, dep.name AS dept_name
        FROM doctor_locations dl
        JOIN doctors d ON d.id = dl.doctor_id
        JOIN departments dep ON dep.id = d.department_id
        WHERE dl.hospital_id = ? AND dl.is_available = 1 AND d.status = 'active'
        ORDER BY d.name, FIELD(dl.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), dl.start_time
    ");
    $stmt->bind_param('i', $hospitalId);
    $stmt->execute();
    return $stmt->get_result();
}

// Icon helper for departments
$deptIcons = [
    'Cardiology'       => 'fa-heartbeat',
    'Neurology'        => 'fa-brain',
    'Orthopedics'      => 'fa-bone',
    'Pediatrics'       => 'fa-baby',
    'Dermatology'      => 'fa-hand-holding-medical',
    'General Medicine' => 'fa-stethoscope',
    'Gynecology'       => 'fa-venus',
    'Ophthalmology'    => 'fa-eye',
    'Psychiatry'       => 'fa-smile-beam',
    'ENT'              => 'fa-head-side-cough',
    'Urology'          => 'fa-toilet',
    'Oncology'         => 'fa-ribbon',
    'Pulmonology'      => 'fa-lungs',
    'Dental'           => 'fa-tooth'
];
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
    <style>
        .nav-pills-custom .nav-link {
            border-radius: 50px;
            padding: 10px 24px;
            font-weight: 600;
            color: var(--bs-secondary-color);
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        .nav-pills-custom .nav-link.active {
            background: linear-gradient(135deg, #1e3a5f, #2563eb);
            color: #fff !important;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.2);
        }
        .nav-pills-custom .nav-link:hover:not(.active) {
            border-color: rgba(37, 99, 235, 0.2);
            color: #2563eb;
        }
        .hospital-card {
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: 16px;
            transition: all 0.3s ease;
            overflow: hidden;
            background: var(--bs-card-bg);
            margin-bottom: 2rem;
        }
        .hospital-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.06);
        }
        .hospital-header {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border-bottom: 1px solid rgba(0,0,0,0.06);
            padding: 1.5rem;
        }
        [data-bs-theme="dark"] .hospital-header {
            background: linear-gradient(135deg, #1e293b, #0f172a);
        }
        .specialization-tag {
            background: rgba(37, 99, 235, 0.06);
            color: #2563eb;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid rgba(37, 99, 235, 0.1);
        }
        .doctor-row {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            transition: background 0.2s ease;
        }
        .doctor-row:last-child {
            border-bottom: none;
        }
        .doctor-row:hover {
            background: rgba(37, 99, 235, 0.01);
        }
        .sitting-badge {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
            display: inline-block;
            width: 100%;
        }
        [data-bs-theme="dark"] .sitting-badge {
            background: #1e293b;
            border-color: #334155;
        }
    </style>
</head>
<body>
<div class="dashboard-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="main-content">

        <!-- Topbar -->
        <div class="dash-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <h5 class="dash-topbar-title mb-0">
                    <i class="fas fa-hospital me-2 text-primary"></i>Hospitals &amp; Doctor Sitting Schedules
                </h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <!-- Intro Header -->
            <div class="text-center mb-4">
                <h3 class="fw-800 text-dark-emphasis">Explore Associated Hospitals</h3>
                <p class="text-muted">Browse clinics, private multi-specialties, and government healthcare facilities along with doctor shifting hours.</p>
            </div>

            <!-- Tab Toggles -->
            <div class="d-flex justify-content-center mb-4">
                <ul class="nav nav-pills nav-pills-custom gap-3" id="hospitalTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="private-tab" data-bs-toggle="pill" data-bs-target="#private-sec" type="button" role="tab" aria-selected="true">
                            <i class="fas fa-hand-holding-medical me-2"></i>Private Hospitals
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="govt-tab" data-bs-toggle="pill" data-bs-target="#govt-sec" type="button" role="tab" aria-selected="false">
                            <i class="fas fa-hospital-user me-2"></i>Government Hospitals
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Tab Content -->
            <div class="tab-content" id="hospitalTabsContent">

                <!-- Private Hospitals Section -->
                <div class="tab-pane fade show active" id="private-sec" role="tabpanel">
                    <?php if ($privateHospitals->num_rows === 0): ?>
                        <div class="content-card p-5 text-center text-muted">
                            <i class="fas fa-hospital-alt fa-3x mb-3 opacity-30"></i>
                            <h5>No Private Hospitals Found</h5>
                            <p class="mb-0">There are no private hospitals registered currently.</p>
                        </div>
                    <?php else: while ($hosp = $privateHospitals->fetch_assoc()): ?>
                        <div class="hospital-card">
                            <!-- Hospital Header details -->
                            <div class="hospital-header">
                                <div class="row align-items-center g-3">
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <h4 class="fw-800 mb-0"><?= htmlspecialchars($hosp['name']) ?></h4>
                                            <span class="badge bg-primary rounded-pill px-2.5 small">Private</span>
                                        </div>
                                        <p class="text-muted small mb-0"><i class="fas fa-map-marker-alt me-1.5 text-danger"></i><?= htmlspecialchars($hosp['address']) ?></p>
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <a href="tel:<?= $hosp['phone'] ?>" class="btn btn-outline-primary btn-sm rounded-pill">
                                            <i class="fas fa-phone me-1.5"></i><?= htmlspecialchars($hosp['phone']) ?>
                                        </a>
                                    </div>
                                </div>

                                <!-- Dynamically queried Specializations -->
                                <div class="mt-3">
                                    <small class="fw-600 text-secondary d-block mb-2">Departments / Specializations:</small>
                                    <div class="d-flex flex-wrap gap-2">
                                        <?php 
                                        $specs = getHospitalSpecializations($hosp['id']);
                                        if ($specs->num_rows === 0):
                                        ?>
                                            <span class="text-muted small">No active medical specialties currently scheduled.</span>
                                        <?php 
                                        else: 
                                            while ($sp = $specs->fetch_assoc()): 
                                                $icon = $deptIcons[$sp['name']] ?? 'fa-stethoscope';
                                        ?>
                                            <span class="specialization-tag">
                                                <i class="fas <?= $icon ?>"></i> <?= htmlspecialchars($sp['name']) ?>
                                            </span>
                                        <?php 
                                            endwhile; 
                                        endif; 
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Sitting Doctors & Shift details -->
                            <div class="hospital-body">
                                <div class="bg-light-subtle px-4 py-2 border-bottom">
                                    <small class="fw-700 text-uppercase text-secondary tracking-wider" style="font-size:0.7rem;"><i class="fas fa-user-md me-1"></i>Doctor Sitting Schedules</small>
                                </div>
                                <?php 
                                $docs = getHospitalDoctors($hosp['id']);
                                if ($docs->num_rows === 0):
                                ?>
                                    <div class="p-4 text-center text-muted small">
                                        <i class="fas fa-user-clock fa-2x mb-2 opacity-35"></i>
                                        <p class="mb-0">No doctor sitting shifts assigned to this hospital right now.</p>
                                    </div>
                                <?php else: while ($dShift = $docs->fetch_assoc()): ?>
                                    <div class="doctor-row">
                                        <div class="row align-items-center g-3">
                                            <!-- Doctor info column -->
                                            <div class="col-lg-4 col-md-6">
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="<?= getDoctorAvatar(['image' => $dShift['doc_image'], 'name' => $dShift['doctor_name'], 'gender' => $dShift['gender']]) ?>" 
                                                         class="avatar avatar-md border" alt="Doctor">
                                                    <div>
                                                        <h6 class="fw-700 mb-0.5">Dr. <?= htmlspecialchars($dShift['doctor_name']) ?></h6>
                                                        <small class="text-primary fw-600 mb-1 d-block"><?= htmlspecialchars($dShift['specialization']) ?> (<?= htmlspecialchars($dShift['dept_name']) ?>)</small>
                                                        <small class="text-muted d-block" style="font-size:0.75rem;"><i class="fas fa-graduation-cap me-1"></i><?= htmlspecialchars($dShift['qualification']) ?></small>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Location Room & Block Column -->
                                            <div class="col-lg-3 col-md-6">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="bg-info-subtle text-info d-flex align-items-center justify-content-center rounded-circle" style="width:36px;height:36px;flex-shrink:0;">
                                                        <i class="fas fa-door-open"></i>
                                                    </div>
                                                    <div>
                                                        <small class="text-muted d-block" style="font-size:0.7rem;">Sitting Room</small>
                                                        <strong class="small text-dark-emphasis d-block"><?= htmlspecialchars($dShift['building_number'] ?? 'Main Block') ?></strong>
                                                        <small class="small text-secondary fw-600"><?= htmlspecialchars($dShift['room_number'] ?? 'Room 101') ?></small>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Timings column -->
                                            <div class="col-lg-3 col-md-6">
                                                <div class="sitting-badge">
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <strong class="text-primary small"><i class="fas fa-calendar-day me-1"></i><?= $dShift['day'] ?></strong>
                                                        <small class="badge bg-secondary-subtle text-secondary px-2" style="font-size:0.65rem;"><?= $dShift['slot_duration'] ?> min slots</small>
                                                    </div>
                                                    <div class="small fw-600 text-dark-emphasis">
                                                        <i class="fas fa-clock text-muted me-1"></i><?= date('h:i A', strtotime($dShift['start_time'])) ?> - <?= date('h:i A', strtotime($dShift['end_time'])) ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Booking column -->
                                            <div class="col-lg-2 col-md-6 text-lg-end">
                                                <a href="<?= BASE_URL ?>/patient/book-appointment.php?doctor_id=<?= $dShift['doc_id'] ?>&hospital_id=<?= $hosp['id'] ?>&day=<?= $dShift['day'] ?>" 
                                                   class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm w-100 w-lg-auto">
                                                    <i class="fas fa-calendar-plus me-1"></i>Book
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; endif; ?>
                            </div>
                        </div>
                    <?php endwhile; endif; ?>
                </div>

                <!-- Government Hospitals Section -->
                <div class="tab-pane fade" id="govt-sec" role="tabpanel">
                    <?php if ($govtHospitals->num_rows === 0): ?>
                        <div class="content-card p-5 text-center text-muted">
                            <i class="fas fa-hospital-alt fa-3x mb-3 opacity-30"></i>
                            <h5>No Government Hospitals Found</h5>
                            <p class="mb-0">There are no government hospitals registered currently.</p>
                        </div>
                    <?php else: while ($hosp = $govtHospitals->fetch_assoc()): ?>
                        <div class="hospital-card">
                            <!-- Hospital Header details -->
                            <div class="hospital-header" style="border-left: 5px solid #10b981;">
                                <div class="row align-items-center g-3">
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <h4 class="fw-800 mb-0"><?= htmlspecialchars($hosp['name']) ?></h4>
                                            <span class="badge bg-success rounded-pill px-2.5 small">Govt</span>
                                        </div>
                                        <p class="text-muted small mb-0"><i class="fas fa-map-marker-alt me-1.5 text-danger"></i><?= htmlspecialchars($hosp['address']) ?></p>
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <a href="tel:<?= $hosp['phone'] ?>" class="btn btn-outline-success btn-sm rounded-pill">
                                            <i class="fas fa-phone me-1.5"></i><?= htmlspecialchars($hosp['phone']) ?>
                                        </a>
                                    </div>
                                </div>

                                <!-- Dynamically queried Specializations -->
                                <div class="mt-3">
                                    <small class="fw-600 text-secondary d-block mb-2">Departments / Specializations:</small>
                                    <div class="d-flex flex-wrap gap-2">
                                        <?php 
                                        $specs = getHospitalSpecializations($hosp['id']);
                                        if ($specs->num_rows === 0):
                                        ?>
                                            <span class="text-muted small">No active medical specialties currently scheduled.</span>
                                        <?php 
                                        else: 
                                            while ($sp = $specs->fetch_assoc()): 
                                                $icon = $deptIcons[$sp['name']] ?? 'fa-stethoscope';
                                        ?>
                                            <span class="specialization-tag" style="background:rgba(16, 185, 129, 0.06); color:#10b981; border-color:rgba(16, 185, 129, 0.1);">
                                                <i class="fas <?= $icon ?>"></i> <?= htmlspecialchars($sp['name']) ?>
                                            </span>
                                        <?php 
                                            endwhile; 
                                        endif; 
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Sitting Doctors & Shift details -->
                            <div class="hospital-body">
                                <div class="bg-light-subtle px-4 py-2 border-bottom">
                                    <small class="fw-700 text-uppercase text-secondary tracking-wider" style="font-size:0.7rem;"><i class="fas fa-user-md me-1"></i>Doctor Sitting Schedules</small>
                                </div>
                                <?php 
                                $docs = getHospitalDoctors($hosp['id']);
                                if ($docs->num_rows === 0):
                                ?>
                                    <div class="p-4 text-center text-muted small">
                                        <i class="fas fa-user-clock fa-2x mb-2 opacity-35"></i>
                                        <p class="mb-0">No doctor sitting shifts assigned to this hospital right now.</p>
                                    </div>
                                <?php else: while ($dShift = $docs->fetch_assoc()): ?>
                                    <div class="doctor-row">
                                        <div class="row align-items-center g-3">
                                            <!-- Doctor info column -->
                                            <div class="col-lg-4 col-md-6">
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="<?= getDoctorAvatar(['image' => $dShift['doc_image'], 'name' => $dShift['doctor_name'], 'gender' => $dShift['gender']]) ?>" 
                                                         class="avatar avatar-md border" alt="Doctor">
                                                    <div>
                                                        <h6 class="fw-700 mb-0.5">Dr. <?= htmlspecialchars($dShift['doctor_name']) ?></h6>
                                                        <small class="text-success fw-600 mb-1 d-block"><?= htmlspecialchars($dShift['specialization']) ?> (<?= htmlspecialchars($dShift['dept_name']) ?>)</small>
                                                        <small class="text-muted d-block" style="font-size:0.75rem;"><i class="fas fa-graduation-cap me-1"></i><?= htmlspecialchars($dShift['qualification']) ?></small>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Location Room & Block Column -->
                                            <div class="col-lg-3 col-md-6">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="bg-success-subtle text-success d-flex align-items-center justify-content-center rounded-circle" style="width:36px;height:36px;flex-shrink:0;">
                                                        <i class="fas fa-door-open"></i>
                                                    </div>
                                                    <div>
                                                        <small class="text-muted d-block" style="font-size:0.7rem;">Sitting Room</small>
                                                        <strong class="small text-dark-emphasis d-block"><?= htmlspecialchars($dShift['building_number'] ?? 'Main Block') ?></strong>
                                                        <small class="small text-secondary fw-600"><?= htmlspecialchars($dShift['room_number'] ?? 'Room 101') ?></small>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Timings column -->
                                            <div class="col-lg-3 col-md-6">
                                                <div class="sitting-badge">
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <strong class="text-success small"><i class="fas fa-calendar-day me-1"></i><?= $dShift['day'] ?></strong>
                                                        <small class="badge bg-secondary-subtle text-secondary px-2" style="font-size:0.65rem;"><?= $dShift['slot_duration'] ?> min slots</small>
                                                    </div>
                                                    <div class="small fw-600 text-dark-emphasis">
                                                        <i class="fas fa-clock text-muted me-1"></i><?= date('h:i A', strtotime($dShift['start_time'])) ?> - <?= date('h:i A', strtotime($dShift['end_time'])) ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Booking column -->
                                            <div class="col-lg-2 col-md-6 text-lg-end">
                                                <a href="<?= BASE_URL ?>/patient/book-appointment.php?doctor_id=<?= $dShift['doc_id'] ?>&hospital_id=<?= $hosp['id'] ?>&day=<?= $dShift['day'] ?>" 
                                                   class="btn btn-success btn-sm rounded-pill px-3 shadow-sm w-100 w-lg-auto">
                                                    <i class="fas fa-calendar-plus me-1"></i>Book
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; endif; ?>
                            </div>
                        </div>
                    <?php endwhile; endif; ?>
                </div>

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
