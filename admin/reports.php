<?php
/**
 * admin/reports.php - Appointment Reports with date-range filter
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$pageTitle = 'Reports';

$fromDate = sanitize($_GET['from'] ?? date('Y-m-01'));
$toDate   = sanitize($_GET['to']   ?? date('Y-m-d'));

$reportData = $conn->query("
    SELECT a.*, p.name AS patient_name, d.name AS doctor_name, d.specialization, dep.name AS dept_name
    FROM appointments a
    JOIN patients    p   ON p.id  = a.patient_id
    JOIN doctors     d   ON d.id  = a.doctor_id
    JOIN departments dep ON dep.id= d.department_id
    WHERE a.appointment_date BETWEEN '$fromDate' AND '$toDate'
    ORDER BY a.appointment_date ASC
");

// Summary counts
$summary = $conn->query("
    SELECT status, COUNT(*) AS cnt
    FROM appointments
    WHERE appointment_date BETWEEN '$fromDate' AND '$toDate'
    GROUP BY status
")->fetch_all(MYSQLI_ASSOC);

$byStatus = [];
foreach ($summary as $s) $byStatus[$s['status']] = $s['cnt'];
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
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2 text-primary"></i>Reports</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <button onclick="window.print()" class="btn btn-success btn-sm rounded-pill no-print"><i class="fas fa-print me-1"></i>Print</button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill no-print"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>
        <div class="p-4">
            <!-- Date Filter -->
            <div class="content-card mb-4">
                <div class="content-card-body py-2">
                    <form method="GET" class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label mb-1 small fw-600">From Date</label>
                            <input type="date" name="from" class="form-control form-control-sm" value="<?= $fromDate ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label mb-1 small fw-600">To Date</label>
                            <input type="date" name="to" class="form-control form-control-sm" value="<?= $toDate ?>">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary btn-sm w-100"><i class="fas fa-filter me-1"></i>Generate</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row g-3 mb-4">
                <?php
                $cards = [
                    ['All',       array_sum(array_column($summary,'cnt')), 'icon-blue',   'fa-calendar'],
                    ['Pending',   $byStatus['pending']   ?? 0,             'icon-orange', 'fa-clock'],
                    ['Approved',  $byStatus['approved']  ?? 0,             'icon-green',  'fa-check-circle'],
                    ['Completed', $byStatus['completed'] ?? 0,             'icon-purple', 'fa-clipboard-check'],
                    ['Rejected',  $byStatus['rejected']  ?? 0,             'icon-red',    'fa-times-circle'],
                ];
                foreach ($cards as $c): ?>
                <div class="col">
                    <div class="content-card p-3 d-flex align-items-center gap-3">
                        <div class="dash-card-icon <?= $c[2] ?>"><i class="fas <?= $c[3] ?>"></i></div>
                        <div>
                            <div class="dash-card-title"><?= $c[0] ?></div>
                            <div class="dash-card-value fw-800"><?= $c[1] ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Report Table -->
            <div class="content-card print-area">
                <div class="content-card-header">
                    <h5>Appointment Report: <?= date('d M Y', strtotime($fromDate)) ?> to <?= date('d M Y', strtotime($toDate)) ?></h5>
                </div>
                <div class="table-wrapper">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr><th>#</th><th>Patient</th><th>Doctor</th><th>Dept</th><th>Date</th><th>Time</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php $sn=1; while ($row=$reportData->fetch_assoc()): ?>
                            <tr>
                                <td><?= $sn++ ?></td>
                                <td class="small"><?= htmlspecialchars($row['patient_name']) ?></td>
                                <td class="small"><?= htmlspecialchars($row['doctor_name']) ?></td>
                                <td class="small"><?= htmlspecialchars($row['dept_name']) ?></td>
                                <td class="small"><?= date('d M Y', strtotime($row['appointment_date'])) ?></td>
                                <td class="small"><?= date('h:i A', strtotime($row['appointment_time'])) ?></td>
                                <td><span class="badge badge-status status-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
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
