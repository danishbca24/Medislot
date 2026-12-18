<?php
/**
 * doctor/patients.php - View patients who booked appointments with this doctor
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireDoctor();

$pageTitle = 'My Patients';
$doctor_id = $_SESSION['doctor_id'];

// Distinct patients who have had an appointment with this doctor
$patients = $conn->query("
    SELECT DISTINCT p.*, 
        COUNT(a.id) AS total_appts,
        MAX(a.appointment_date) AS last_visit
    FROM patients p
    JOIN appointments a ON a.patient_id = p.id
    WHERE a.doctor_id = $doctor_id
    GROUP BY p.id
    ORDER BY last_visit DESC
");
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
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-users me-2 text-success"></i>My Patients</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <div class="content-card">
                <div class="content-card-header">
                    <h5><i class="fas fa-user-injured me-2 text-success"></i>Patients (<?= $patients->num_rows ?>)</h5>
                </div>
                <div class="table-wrapper">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Contact</th>
                                <th>Blood Group</th>
                                <th>Total Visits</th>
                                <th>Last Visit</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($patients->num_rows === 0): ?>
                            <tr><td colspan="7" class="text-center text-muted py-5"><i class="fas fa-users-slash fa-2x mb-2 d-block opacity-50"></i>No patients yet</td></tr>
                            <?php else: $i = 1; while ($row = $patients->fetch_assoc()): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= BASE_URL ?>/uploads/patients/<?= htmlspecialchars($row['image'] ?? '') ?>"
                                             onerror="this.src='<?= BASE_URL ?>/assets/images/default-avatar.png'"
                                             class="avatar avatar-sm" alt="Patient">
                                        <div>
                                            <div class="fw-600"><?= htmlspecialchars($row['name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($row['email']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                <td>
                                    <?php if ($row['blood_group']): ?>
                                    <span class="badge bg-danger rounded-pill"><?= htmlspecialchars($row['blood_group']) ?></span>
                                    <?php else: ?>
                                    <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-success rounded-pill"><?= $row['total_appts'] ?></span></td>
                                <td><?= $row['last_visit'] ? date('d M Y', strtotime($row['last_visit'])) : '—' ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>/doctor/appointments.php?patient_id=<?= $row['id'] ?>"
                                       class="btn btn-outline-success btn-sm rounded-pill" title="View History">
                                        <i class="fas fa-history me-1"></i>History
                                    </a>
                                </td>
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
