<?php
/**
 * patient/prescriptions.php - View and download prescriptions
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requirePatient();

$pageTitle  = 'My Prescriptions';
$patient_id = $_SESSION['patient_id'];

$prescriptions = $conn->query("
    SELECT rx.*, d.name AS doctor_name, d.specialization, d.image AS doc_image, a.appointment_date
    FROM prescriptions rx
    JOIN doctors d ON d.id = rx.doctor_id
    LEFT JOIN appointments a ON a.id = rx.appointment_id
    WHERE rx.patient_id = $patient_id
    ORDER BY rx.created_at DESC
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
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-file-prescription me-2 text-primary"></i>My Prescriptions</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <?php if ($prescriptions->num_rows === 0): ?>
            <div class="content-card text-center py-5">
                <i class="fas fa-prescription fa-3x mb-3 opacity-50 text-muted"></i>
                <p class="text-muted">No prescriptions issued yet. Complete an appointment first.</p>
            </div>
            <?php else: ?>
            <div class="row g-4">
                <?php while ($rx = $prescriptions->fetch_assoc()): ?>
                <div class="col-md-6">
                    <div class="content-card h-100">
                        <!-- Card Header -->
                        <div class="content-card-header" style="background:linear-gradient(135deg,#1e3a5f,#2563eb);color:#fff;border-radius:12px 12px 0 0;">
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?= BASE_URL ?>/uploads/doctors/<?= htmlspecialchars($rx['doc_image'] ?? '') ?>"
                                     onerror="this.src='<?= BASE_URL ?>/assets/images/default-avatar.png'"
                                     class="avatar avatar-sm" alt="Doctor">
                                <div>
                                    <div class="fw-700">Dr. <?= htmlspecialchars($rx['doctor_name']) ?></div>
                                    <small class="opacity-75"><?= htmlspecialchars($rx['specialization']) ?></small>
                                </div>
                            </div>
                            <small class="opacity-75"><?= $rx['appointment_date'] ? date('d M Y', strtotime($rx['appointment_date'])) : date('d M Y', strtotime($rx['created_at'])) ?></small>
                        </div>

                        <!-- Card Body -->
                        <div class="content-card-body">
                            <div class="mb-3">
                                <span class="fw-700 text-primary d-block mb-1"><i class="fas fa-pills me-1"></i>Medicines</span>
                                <p class="mb-0"><?= nl2br(htmlspecialchars($rx['medicines'])) ?></p>
                            </div>
                            <div class="mb-3">
                                <span class="fw-700 text-success d-block mb-1"><i class="fas fa-clock me-1"></i>Instructions</span>
                                <p class="mb-0"><?= nl2br(htmlspecialchars($rx['instructions'])) ?></p>
                            </div>
                            <?php if ($rx['diagnosis']): ?>
                            <div class="mb-3">
                                <span class="fw-700 text-warning d-block mb-1"><i class="fas fa-notes-medical me-1"></i>Diagnosis</span>
                                <p class="mb-0 text-muted"><?= nl2br(htmlspecialchars($rx['diagnosis'])) ?></p>
                            </div>
                            <?php endif; ?>
                            <?php if ($rx['file_path']): ?>
                            <a href="<?= BASE_URL ?>/uploads/prescriptions/<?= htmlspecialchars($rx['file_path']) ?>"
                               target="_blank" class="btn btn-outline-danger btn-sm rounded-pill">
                                <i class="fas fa-file-pdf me-1"></i>Download PDF
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
