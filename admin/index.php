<?php
/**
 * admin/index.php - Admin Dashboard
 * 
 * Shows key statistics: doctors, patients, appointments by status.
 * Also displays recent appointments and a Chart.js bar chart.
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

// ── Guard: Only admin can access ──────────────────────────────
requireAdmin();

$pageTitle = 'Admin Dashboard';

// ── Fetch Statistics ───────────────────────────────────────────
$totalDoctors      = $conn->query("SELECT COUNT(*) c FROM doctors WHERE status='active'")->fetch_assoc()['c'];
$totalPatients     = $conn->query("SELECT COUNT(*) c FROM patients WHERE status='active'")->fetch_assoc()['c'];
$totalAppointments = $conn->query("SELECT COUNT(*) c FROM appointments")->fetch_assoc()['c'];
$pendingAppt       = $conn->query("SELECT COUNT(*) c FROM appointments WHERE status='pending'")->fetch_assoc()['c'];
$approvedAppt      = $conn->query("SELECT COUNT(*) c FROM appointments WHERE status='approved'")->fetch_assoc()['c'];
$completedAppt     = $conn->query("SELECT COUNT(*) c FROM appointments WHERE status='completed'")->fetch_assoc()['c'];
$rejectedAppt      = $conn->query("SELECT COUNT(*) c FROM appointments WHERE status='rejected'")->fetch_assoc()['c'];

// ── Recent 8 Appointments ─────────────────────────────────────
$recentAppts = $conn->query("
    SELECT a.*, p.name AS patient_name, d.name AS doctor_name, d.specialization
    FROM appointments a
    JOIN patients p ON p.id = a.patient_id
    JOIN doctors  d ON d.id = a.doctor_id
    ORDER BY a.created_at DESC LIMIT 8
");

// ── Chart data: appointments per month (last 6 months) ────────
$chartLabels = [];
$chartData   = [];
for ($m = 5; $m >= 0; $m--) {
    $label   = date('M Y', strtotime("-$m months"));
    $month   = date('Y-m', strtotime("-$m months"));
    $count   = $conn->query("SELECT COUNT(*) c FROM appointments WHERE DATE_FORMAT(created_at,'%Y-%m')='$month'")->fetch_assoc()['c'];
    $chartLabels[] = $label;
    $chartData[]   = (int)$count;
}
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
                    <i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard
                </h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <span class="badge bg-primary rounded-pill px-3"><?= date('d M Y') ?></span>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="p-4">
            <?php showFlash(); ?>

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>

            <!-- Stat Cards Row 1 -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="dash-card card-blue">
                        <div class="dash-card-icon" style="background:rgba(255,255,255,.2);">
                            <i class="fas fa-user-md fa-lg text-white"></i>
                        </div>
                        <div>
                            <div class="dash-card-title text-white-50">Total Doctors</div>
                            <div class="dash-card-value" data-count="<?= $totalDoctors ?>"><?= $totalDoctors ?></div>
                            <div class="dash-card-sub text-white-50">Active doctors</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="dash-card card-green">
                        <div class="dash-card-icon" style="background:rgba(255,255,255,.2);">
                            <i class="fas fa-users fa-lg text-white"></i>
                        </div>
                        <div>
                            <div class="dash-card-title text-white-50">Total Patients</div>
                            <div class="dash-card-value" data-count="<?= $totalPatients ?>"><?= $totalPatients ?></div>
                            <div class="dash-card-sub text-white-50">Registered patients</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="dash-card card-orange">
                        <div class="dash-card-icon" style="background:rgba(255,255,255,.2);">
                            <i class="fas fa-calendar-alt fa-lg text-white"></i>
                        </div>
                        <div>
                            <div class="dash-card-title text-white-50">Total Appointments</div>
                            <div class="dash-card-value" data-count="<?= $totalAppointments ?>"><?= $totalAppointments ?></div>
                            <div class="dash-card-sub text-white-50">All time</div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="dash-card card-red">
                        <div class="dash-card-icon" style="background:rgba(255,255,255,.2);">
                            <i class="fas fa-clock fa-lg text-white"></i>
                        </div>
                        <div>
                            <div class="dash-card-title text-white-50">Pending</div>
                            <div class="dash-card-value" data-count="<?= $pendingAppt ?>"><?= $pendingAppt ?></div>
                            <div class="dash-card-sub text-white-50">Awaiting action</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stat Cards Row 2 -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="content-card p-3 d-flex align-items-center gap-3">
                        <div class="dash-card-icon icon-green"><i class="fas fa-check-circle"></i></div>
                        <div>
                            <div class="dash-card-title">Approved</div>
                            <div class="dash-card-value text-success" data-count="<?= $approvedAppt ?>"><?= $approvedAppt ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="content-card p-3 d-flex align-items-center gap-3">
                        <div class="dash-card-icon icon-blue"><i class="fas fa-clipboard-check"></i></div>
                        <div>
                            <div class="dash-card-title">Completed</div>
                            <div class="dash-card-value text-primary" data-count="<?= $completedAppt ?>"><?= $completedAppt ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="content-card p-3 d-flex align-items-center gap-3">
                        <div class="dash-card-icon icon-red"><i class="fas fa-times-circle"></i></div>
                        <div>
                            <div class="dash-card-title">Rejected</div>
                            <div class="dash-card-value text-danger" data-count="<?= $rejectedAppt ?>"><?= $rejectedAppt ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart + Recent Appointments -->
            <div class="row g-4">
                <!-- Chart -->
                <div class="col-lg-5">
                    <div class="content-card h-100">
                        <div class="content-card-header">
                            <h5><i class="fas fa-chart-bar me-2 text-primary"></i>Appointments Trend</h5>
                            <small class="text-muted">Last 6 months</small>
                        </div>
                        <div class="content-card-body">
                            <canvas id="apptChart" height="230"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Appointments Table -->
                <div class="col-lg-7">
                    <div class="content-card h-100">
                        <div class="content-card-header">
                            <h5><i class="fas fa-calendar me-2 text-primary"></i>Recent Appointments</h5>
                            <a href="<?= BASE_URL ?>/admin/appointments.php" class="btn btn-primary btn-sm rounded-pill">
                                View All
                            </a>
                        </div>
                        <div class="table-wrapper">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Patient</th>
                                        <th>Doctor</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $recentAppts->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <span class="fw-600"><?= htmlspecialchars($row['patient_name']) ?></span>
                                        </td>
                                        <td>
                                            <small><?= htmlspecialchars($row['doctor_name']) ?></small><br>
                                            <small class="text-muted"><?= htmlspecialchars($row['specialization']) ?></small>
                                        </td>
                                        <td>
                                            <small><?= date('d M Y', strtotime($row['appointment_date'])) ?></small><br>
                                            <small class="text-muted"><?= date('h:i A', strtotime($row['appointment_time'])) ?></small>
                                        </td>
                                        <td>
                                            <span class="badge badge-status status-<?= $row['status'] ?>">
                                                <?= ucfirst($row['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /p-4 -->
    </div><!-- /main-content -->
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script>
// ── Chart.js Appointments Bar Chart ──────────────────────────
const ctx = document.getElementById('apptChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($chartLabels) ?>,
        datasets: [{
            label: 'Appointments',
            data: <?= json_encode($chartData) ?>,
            backgroundColor: 'rgba(37,99,235,0.15)',
            borderColor: '#2563eb',
            borderWidth: 2,
            borderRadius: 6,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: { mode: 'index' }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1, precision: 0 },
                grid: { color: 'rgba(0,0,0,0.05)' }
            },
            x: { grid: { display: false } }
        }
    }
});
</script>
</body>
</html>
