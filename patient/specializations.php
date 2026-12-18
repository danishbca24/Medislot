<?php
/**
 * patient/specializations.php - Specializations list and browse doctors under each specialization
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requirePatient();

$pageTitle = 'Specializations';
$selectedDeptId = (int)($_GET['dept'] ?? 0);

// Fetch all departments with doctor counts
$departmentsQuery = $conn->query("
    SELECT dep.*, COUNT(DISTINCT d.id) AS doctor_count
    FROM departments dep
    LEFT JOIN doctors d ON d.department_id = dep.id AND d.status = 'active'
    GROUP BY dep.id
    ORDER BY dep.name ASC
");

$departments = [];
$selectedDept = null;
while ($row = $departmentsQuery->fetch_assoc()) {
    $departments[] = $row;
    if ((int)$row['id'] === $selectedDeptId) {
        $selectedDept = $row;
    }
}

// Fetch doctors in the selected specialization
$doctors = [];
if ($selectedDept) {
    $doctorsQuery = $conn->query("
        SELECT d.*,
               IFNULL(AVG(f.rating),0) AS avg_rating,
               COUNT(DISTINCT f.id) AS review_count
        FROM doctors d
        LEFT JOIN feedback f ON f.doctor_id = d.id
        WHERE d.department_id = $selectedDeptId AND d.status = 'active'
        GROUP BY d.id
        ORDER BY avg_rating DESC, d.name ASC
    ");
    while ($doc = $doctorsQuery->fetch_assoc()) {
        $doctors[] = $doc;
    }
}

// Fontawesome Icons mapping for departments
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
    <title>Specializations | MediSlot</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .spec-item-card {
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: 12px;
            cursor: pointer;
        }
        .spec-item-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.08);
            border-color: rgba(37, 99, 235, 0.2);
        }
        .spec-item-card.active {
            background: linear-gradient(135deg, #1e3a5f, #2563eb);
            color: white !important;
            border-color: transparent;
        }
        .spec-item-card.active .icon-container {
            background: rgba(255,255,255,0.2) !important;
            color: white !important;
        }
        .spec-item-card.active .text-muted {
            color: rgba(255,255,255,0.7) !important;
        }
        .icon-container {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            border-radius: 50%;
            background: rgba(37, 99, 235, 0.08);
            color: #2563eb;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
<div class="dashboard-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="main-content">

        <div class="dash-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-hospital-alt me-2 text-primary"></i>Medical Specializations</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <?php if ($selectedDept): ?>
                <a href="<?= BASE_URL ?>/patient/specializations.php" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="fas fa-th me-1"></i>View All</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <?php if ($selectedDeptId && !$selectedDept): ?>
                <div class="alert alert-warning mb-4">Selected specialization was not found. Showing all specializations instead.</div>
            <?php endif; ?>

            <?php if (!$selectedDept): ?>
                <!-- View All Specializations Grid -->
                <div class="text-center mb-4">
                    <h4 class="fw-800">Browse by Medical Specializations</h4>
                    <p class="text-muted">Select a specialty to view available doctors and their schedules.</p>
                </div>

                <div class="row g-4">
                    <?php foreach ($departments as $dept): 
                        $iconClass = $deptIcons[$dept['name']] ?? 'fa-stethoscope';
                    ?>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <a href="<?= BASE_URL ?>/patient/specializations.php?dept=<?= $dept['id'] ?>" class="text-decoration-none text-dark">
                            <div class="content-card spec-item-card p-4 h-100 d-flex flex-column align-items-center text-center">
                                <div class="icon-container">
                                    <i class="fas <?= $iconClass ?>"></i>
                                </div>
                                <h5 class="fw-700 mb-1"><?= htmlspecialchars($dept['name']) ?></h5>
                                <p class="text-muted small mb-3 flex-grow-1"><?= htmlspecialchars($dept['description'] ?? '') ?></p>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1.5" style="font-size:.75rem;">
                                    <i class="fas fa-user-md me-1"></i><?= $dept['doctor_count'] ?> Doctors Available
                                </span>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <!-- Split View: Sidebar showing other specializations, Main showing selected specialization doctors -->
                <div class="row g-4">
                    <!-- Left Mini specializations sidebar -->
                    <div class="col-lg-3 d-none d-lg-block">
                        <div class="content-card p-3">
                            <h6 class="fw-700 mb-3 text-secondary"><i class="fas fa-hospital-alt me-1"></i>Other Specialties</h6>
                            <div class="d-flex flex-column gap-2">
                                <?php foreach ($departments as $dept): 
                                    $iconClass = $deptIcons[$dept['name']] ?? 'fa-stethoscope';
                                    $isActive = ((int)$dept['id'] === $selectedDeptId);
                                ?>
                                <a href="<?= BASE_URL ?>/patient/specializations.php?dept=<?= $dept['id'] ?>" class="text-decoration-none text-dark">
                                    <div class="spec-item-card p-2.5 d-flex align-items-center gap-2.5 <?= $isActive ? 'active' : '' ?>">
                                        <div class="icon-container mb-0" style="width:35px;height:35px;font-size:1rem; flex-shrink: 0; <?= $isActive ? 'background:rgba(255,255,255,0.2); color:white;' : '' ?>">
                                            <i class="fas <?= $iconClass ?>"></i>
                                        </div>
                                        <div class="text-truncate flex-grow-1">
                                            <div class="fw-600 small text-truncate"><?= htmlspecialchars($dept['name']) ?></div>
                                            <small class="text-muted text-truncate" style="font-size:.7rem;"><?= $dept['doctor_count'] ?> Doctors</small>
                                        </div>
                                    </div>
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Right Specialty Detail & Doctors List -->
                    <div class="col-lg-9 col-12">
                        <div class="content-card p-4 mb-4" style="background: linear-gradient(135deg, #1e3a5f, #2563eb); color: white;">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <div class="d-flex align-items-center gap-3 min-w-0">
                                    <div class="icon-container mb-0" style="width: 65px; height: 65px; font-size: 1.8rem; flex-shrink: 0; background: rgba(255,255,255,0.2); color: #fff;">
                                        <i class="fas <?= $deptIcons[$selectedDept['name'] ?? ''] ?? 'fa-stethoscope' ?>"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="fw-800 mb-1 text-white"><?= htmlspecialchars($selectedDept['name'] ?? '') ?></h3>
                                        <p class="mb-0 text-white-50 small"><?= htmlspecialchars($selectedDept['description'] ?? '') ?></p>
                                    </div>
                                </div>
                                <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-700 flex-shrink-0">
                                    <?= count($doctors) ?> <?= count($doctors) === 1 ? 'Doctor' : 'Doctors' ?> Found
                                </span>
                            </div>
                        </div>

                        <h5 class="fw-700 mb-3 text-secondary"><i class="fas fa-user-md me-2"></i>Doctors Specializing in <?= htmlspecialchars($selectedDept['name'] ?? '') ?></h5>

                        <?php if (count($doctors) === 0): ?>
                        <div class="content-card p-5 text-center text-muted">
                            <i class="fas fa-user-md fa-4x mb-3 opacity-30"></i>
                            <h4>No Doctors Found</h4>
                            <p>There are currently no doctors scheduled under this medical specialization.</p>
                            <a href="<?= BASE_URL ?>/patient/specializations.php" class="btn btn-primary rounded-pill px-4 btn-sm">Browse Other Specializations</a>
                        </div>
                        <?php else: ?>
                        <div class="row g-4">
                            <?php foreach ($doctors as $doc): ?>
                            <div class="col-xl-6 col-12">
                                <div class="content-card p-4 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex align-items-start gap-3 mb-3">
                                            <img src="<?= getDoctorAvatar($doc) ?>"
                                                 class="avatar flex-shrink-0" style="width:75px;height:75px; border: 2px solid #e2e8f0;" alt="Doctor">
                                            <div class="flex-grow-1">
                                                <?php $docDisplayName = preg_match('/^dr\.?\s/i', trim($doc['name'] ?? '')) ? trim($doc['name']) : 'Dr. ' . trim($doc['name'] ?? ''); ?>
                                                <h5 class="fw-700 mb-0"><?= htmlspecialchars($docDisplayName) ?></h5>
                                                <small class="text-primary fw-600"><?= htmlspecialchars($doc['specialization'] ?? '') ?></small>
                                                
                                                <div class="d-flex gap-3 text-muted small mt-2">
                                                    <span><i class="fas fa-star text-warning me-1"></i><?= number_format($doc['avg_rating'], 1) ?>/5</span>
                                                    <span><i class="fas fa-briefcase me-1"></i><?= (int)($doc['experience'] ?? 0) ?> yrs exp</span>
                                                    <span><i class="fas fa-rupee-sign me-1"></i>₹<?= number_format($doc['fee'] ?? 0) ?></span>
                                                </div>
                                            </div>
                                        </div>

                                        <?php $bio = trim($doc['bio'] ?? ''); ?>
                                        <p class="text-muted small mb-3"><?= htmlspecialchars(strlen($bio) > 150 ? substr($bio, 0, 150) . '...' : $bio) ?></p>

                                        <!-- Locations & Scheduled times -->
                                        <div class="mb-3">
                                            <small class="fw-600 text-secondary d-block mb-1.5"><i class="fas fa-calendar-alt me-1"></i>Hospital / Chamber Timings:</small>
                                            <?php
                                            $docId = $doc['id'];
                                            $locationsQuery = $conn->query("
                                                SELECT l.*, h.name AS hospital_name, h.type AS hospital_type
                                                FROM doctor_locations l
                                                JOIN hospitals h ON h.id = l.hospital_id
                                                WHERE l.doctor_id = $docId AND l.is_available = 1
                                                ORDER BY FIELD(l.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')
                                            ");
                                            if ($locationsQuery->num_rows === 0):
                                            ?>
                                            <span class="badge bg-secondary-subtle text-secondary small">No scheduled hours</span>
                                            <?php else: while($loc = $locationsQuery->fetch_assoc()): ?>
                                                <div class="d-flex align-items-center justify-content-between border-bottom py-1 small">
                                                    <span class="text-dark fw-600">
                                                        <i class="<?= $loc['hospital_type'] === 'hospital' ? 'fas fa-hospital text-info' : 'fas fa-clinic-medical text-success' ?> me-1"></i>
                                                        <?= htmlspecialchars($loc['hospital_name']) ?>
                                                    </span>
                                                    <span class="text-muted font-inter">
                                                        <span class="badge bg-light text-dark fw-normal me-1"><?= $loc['day'] ?></span>
                                                        <?= date('h:i A', strtotime($loc['start_time'])) ?>
                                                    </span>
                                                </div>
                                            <?php endwhile; endif; ?>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2 mt-2">
                                        <a href="<?= BASE_URL ?>/patient/doctor-profile.php?doctor_id=<?= $doc['id'] ?>"
                                           class="btn btn-outline-primary btn-sm rounded-pill flex-grow-1">
                                            <i class="fas fa-user-md me-1"></i>View Profile
                                        </a>
                                        <a href="<?= BASE_URL ?>/patient/book-appointment.php?doctor_id=<?= $doc['id'] ?>"
                                           class="btn btn-primary btn-sm rounded-pill flex-grow-1">
                                            <i class="fas fa-calendar-plus me-1"></i>Book Appointment
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
