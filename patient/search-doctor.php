<?php
/**
 * patient/search-doctor.php - Search doctors by name or department
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requirePatient();

$pageTitle = 'Find a Doctor';
$search    = sanitize($_GET['q'] ?? '');
$deptFilter = (int)($_GET['dept'] ?? 0);
$hospitalFilter = (int)($_GET['hospital'] ?? 0);

$where = "WHERE d.status='active'";
if ($search)     $where .= " AND (d.name LIKE '%$search%' OR d.specialization LIKE '%$search%')";
if ($deptFilter) $where .= " AND d.department_id=$deptFilter";
if ($hospitalFilter) {
    $where .= " AND d.id IN (SELECT doctor_id FROM doctor_locations WHERE hospital_id=$hospitalFilter AND is_available=1)";
}

$doctors = $conn->query("
    SELECT d.*, dep.name AS dept_name,
           IFNULL(AVG(f.rating),0) AS avg_rating,
           COUNT(DISTINCT a.id) AS total_appointments
    FROM doctors d
    LEFT JOIN departments dep ON dep.id = d.department_id
    LEFT JOIN feedback f ON f.doctor_id = d.id
    LEFT JOIN appointments a ON a.doctor_id = d.id AND a.status='completed'
    $where
    GROUP BY d.id
    ORDER BY avg_rating DESC, d.name ASC
");

$departments = $conn->query("SELECT * FROM departments ORDER BY name");
$hospitals = $conn->query("SELECT * FROM hospitals ORDER BY name");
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
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-search me-2 text-primary"></i>Find a Doctor</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <!-- Search Bar -->
             <div class="content-card mb-4">
                <form method="GET" class="row g-3 p-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-600">Search by Name / Specialization</label>
                        <input type="text" name="q" class="form-control" placeholder="e.g. John, Cardiology..."
                               value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-600">Filter by Department</label>
                        <select name="dept" class="form-select">
                            <option value="">All Departments</option>
                            <?php while ($d = $departments->fetch_assoc()): ?>
                            <option value="<?= $d['id'] ?>" <?= $deptFilter == $d['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($d['name']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-600">Filter by Hospital/Clinic</label>
                        <select name="hospital" class="form-select">
                            <option value="">All Locations</option>
                            <?php 
                            if ($hospitals) {
                                $hospitals->data_seek(0);
                                while ($h = $hospitals->fetch_assoc()): 
                            ?>
                            <option value="<?= $h['id'] ?>" <?= $hospitalFilter == $h['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($h['name']) ?> (<?= ucfirst($h['type']) ?>)
                            </option>
                            <?php endwhile; } ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 w-100"><i class="fas fa-search me-1"></i>Search</button>
                        <a href="<?= BASE_URL ?>/patient/search-doctor.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Reset</a>
                    </div>
                </form>
            </div>

            <!-- Doctor Cards -->
            <div class="row g-4">
                <?php if ($doctors->num_rows === 0): ?>
                <div class="col-12 text-center text-muted py-5">
                    <i class="fas fa-user-md fa-3x mb-3 opacity-50"></i>
                    <p>No doctors found matching your search.</p>
                </div>
                <?php else: while ($doc = $doctors->fetch_assoc()): ?>
                <div class="col-xl-4 col-md-6">
                    <div class="content-card h-100 p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="<?= getDoctorAvatar($doc) ?>"
                                     class="avatar" style="width:70px;height:70px;" alt="Doctor">
                                <div>
                                    <h6 class="fw-700 mb-0">Dr. <?= htmlspecialchars($doc['name']) ?></h6>
                                    <small class="text-muted"><?= htmlspecialchars($doc['specialization'] ?? '') ?></small><br>
                                    <span class="badge bg-primary rounded-pill" style="font-size:.7rem;"><?= htmlspecialchars($doc['dept_name'] ?? '') ?></span>
                                </div>
                            </div>
                            <div class="d-flex gap-3 text-muted small mb-3">
                                <span><i class="fas fa-star text-warning me-1"></i><?= number_format($doc['avg_rating'],1) ?>/5</span>
                                <span><i class="fas fa-briefcase me-1"></i><?= (int)($doc['experience'] ?? 0) ?> yrs exp</span>
                                <span><i class="fas fa-rupee-sign me-1"></i>₹<?= number_format($doc['fee'] ?? 0) ?></span>
                            </div>
                            <?php if ($doc['bio']): ?>
                            <p class="text-muted small mb-3"><?= htmlspecialchars(substr($doc['bio'],0,100)) ?>...</p>
                            <?php endif; ?>
                            
                            <!-- Locations availability info -->
                            <div class="mb-3">
                                <small class="fw-600 text-secondary d-block mb-1"><i class="fas fa-map-marker-alt me-1"></i>Available Locations:</small>
                                <?php
                                $docId = $doc['id'];
                                $locationsQuery = $conn->query("
                                    SELECT DISTINCT h.name, h.type 
                                    FROM doctor_locations l
                                    JOIN hospitals h ON h.id = l.hospital_id
                                    WHERE l.doctor_id = $docId AND l.is_available = 1
                                ");
                                if ($locationsQuery->num_rows === 0):
                                ?>
                                <span class="badge bg-secondary-subtle text-secondary small">No scheduled locations</span>
                                <?php else: while($loc = $locationsQuery->fetch_assoc()): ?>
                                    <span class="badge <?= $loc['type'] === 'hospital' ? 'bg-info-subtle text-info' : 'bg-success-subtle text-success' ?> mb-1 me-1 d-inline-block text-truncate" style="max-width:100%;" title="<?= htmlspecialchars($loc['name']) ?>">
                                        <i class="<?= $loc['type'] === 'hospital' ? 'fas fa-hospital' : 'fas fa-clinic-medical' ?> me-1"></i>
                                        <?= htmlspecialchars($loc['name']) ?>
                                    </span>
                                <?php endwhile; endif; ?>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2 mt-3">
                            <a href="<?= BASE_URL ?>/patient/doctor-profile.php?doctor_id=<?= $doc['id'] ?>"
                               class="btn btn-outline-primary btn-sm rounded-pill flex-grow-1">
                                <i class="fas fa-user me-1"></i>Profile
                            </a>
                            <a href="<?= BASE_URL ?>/patient/book-appointment.php?doctor_id=<?= $doc['id'] ?>"
                               class="btn btn-primary btn-sm rounded-pill flex-grow-1">
                                <i class="fas fa-calendar-plus me-1"></i>Book
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
