<?php
/**
 * admin/feedback.php - View Patient Feedback / Reviews
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$pageTitle = 'Feedback & Reviews';

$feedback = $conn->query("
    SELECT f.*, p.name AS patient_name, d.name AS doctor_name, d.specialization
    FROM feedback f
    JOIN patients p ON p.id = f.patient_id
    JOIN doctors  d ON d.id = f.doctor_id
    ORDER BY f.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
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
                <h5 class="mb-0"><i class="fas fa-star me-2 text-warning"></i>Feedback & Reviews</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>
        <div class="p-4">
            <div class="content-card">
                <div class="content-card-header">
                    <h5><i class="fas fa-star me-2 text-warning"></i>Patient Reviews</h5>
                </div>
                <div class="table-wrapper">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr><th>#</th><th>Patient</th><th>Doctor</th><th>Rating</th><th>Message</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            <?php $sn=1; while ($row=$feedback->fetch_assoc()): ?>
                            <tr>
                                <td><?= $sn++ ?></td>
                                <td class="fw-600 small"><?= htmlspecialchars($row['patient_name']) ?></td>
                                <td>
                                    <div class="small fw-600"><?= htmlspecialchars($row['doctor_name']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($row['specialization']) ?></small>
                                </td>
                                <td>
                                    <div class="stars">
                                        <?php for($s=1;$s<=5;$s++): ?>
                                            <i class="fas fa-star <?= $s<=$row['rating']?'':'text-muted opacity-25' ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                </td>
                                <td><small class="text-muted"><?= htmlspecialchars($row['message'] ?? '—') ?></small></td>
                                <td><small class="text-muted"><?= date('d M Y', strtotime($row['created_at'])) ?></small></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body></html>
