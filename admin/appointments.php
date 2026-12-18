<?php
/**
 * admin/appointments.php - Appointment Management
 * Admin can view all appointments, approve or reject them, filter by status.
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$pageTitle = 'Manage Appointments';

// ── Handle Approve / Reject actions ───────────────────────────
if (isset($_GET['action'], $_GET['id']) && is_numeric($_GET['id'])) {
    $action = sanitize($_GET['action']);
    $apptId = (int)$_GET['id'];

    if (in_array($action, ['approved','rejected','completed'])) {
        $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE id=?");
        $stmt->bind_param('si', $action, $apptId);
        $stmt->execute(); $stmt->close();
        flashMessage('success', 'Appointment status updated to ' . ucfirst($action) . '.');
    }
    redirect(BASE_URL . '/admin/appointments.php');
}

// ── Filters ────────────────────────────────────────────────────
$filterStatus = sanitize($_GET['status'] ?? '');
$filterDate   = sanitize($_GET['date']   ?? '');
$search       = sanitize($_GET['search'] ?? '');

$where = "WHERE 1=1";
if ($filterStatus) $where .= " AND a.status = '$filterStatus'";
if ($filterDate)   $where .= " AND a.appointment_date = '$filterDate'";
if ($search)       $where .= " AND (p.name LIKE '%$search%' OR d.name LIKE '%$search%')";

// Pagination
$perPage    = 12;
$page       = max(1, (int)($_GET['page'] ?? 1));
$offset     = ($page - 1) * $perPage;
$totalRows  = $conn->query("SELECT COUNT(*) c FROM appointments a JOIN patients p ON p.id=a.patient_id JOIN doctors d ON d.id=a.doctor_id $where")->fetch_assoc()['c'];
$totalPages = ceil($totalRows / $perPage);

$appointments = $conn->query("
    SELECT a.*, p.name AS patient_name, p.phone AS patient_phone,
           d.name AS doctor_name, d.specialization
    FROM appointments a
    JOIN patients p ON p.id = a.patient_id
    JOIN doctors  d ON d.id = a.doctor_id
    $where
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
    LIMIT $offset, $perPage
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
                <h5 class="mb-0"><i class="fas fa-calendar-check me-2 text-primary"></i>Appointments</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <!-- Filter Bar -->
            <div class="content-card mb-4">
                <div class="content-card-body py-2">
                    <form method="GET" class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label mb-1 small fw-600">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">All Status</option>
                                <?php foreach (['pending','approved','rejected','completed','cancelled'] as $st): ?>
                                    <option value="<?= $st ?>" <?= $filterStatus === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1 small fw-600">Date</label>
                            <input type="date" name="date" class="form-control form-control-sm"
                                   value="<?= htmlspecialchars($filterDate) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label mb-1 small fw-600">Search</label>
                            <input type="text" name="search" class="form-control form-control-sm"
                                   placeholder="Patient or doctor name..."
                                   value="<?= htmlspecialchars($search) ?>">
                        </div>
                        <div class="col-md-2 d-flex gap-2">
                            <button class="btn btn-primary btn-sm"><i class="fas fa-filter me-1"></i>Filter</button>
                            <a href="appointments.php" class="btn btn-outline-secondary btn-sm">Clear</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Appointments Table -->
            <div class="content-card">
                <div class="content-card-header">
                    <h5><i class="fas fa-list me-2 text-primary"></i>Appointments (<?= $totalRows ?>)</h5>
                </div>
                <div class="table-wrapper">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $sn = $offset + 1; while ($row = $appointments->fetch_assoc()): ?>
                            <tr>
                                <td><?= $sn++ ?></td>
                                <td>
                                    <div class="fw-600 small"><?= htmlspecialchars($row['patient_name']) ?></div>
                                    <div class="text-muted" style="font-size:.75rem;"><?= htmlspecialchars($row['patient_phone'] ?? '') ?></div>
                                </td>
                                <td>
                                    <div class="fw-600 small"><?= htmlspecialchars($row['doctor_name']) ?></div>
                                    <div class="text-muted" style="font-size:.75rem;"><?= htmlspecialchars($row['specialization']) ?></div>
                                </td>
                                <td>
                                    <div class="small fw-600"><?= date('d M Y', strtotime($row['appointment_date'])) ?></div>
                                    <div class="text-muted" style="font-size:.75rem;"><?= date('h:i A', strtotime($row['appointment_time'])) ?></div>
                                </td>
                                <td><small class="text-muted"><?= htmlspecialchars(substr($row['reason'] ?? 'N/A', 0, 30)) ?></small></td>
                                <td>
                                    <span class="badge badge-status status-<?= $row['status'] ?>">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'pending'): ?>
                                        <a href="?action=approved&id=<?= $row['id'] ?>" class="btn btn-success btn-sm btn-icon" title="Approve">
                                            <i class="fas fa-check"></i>
                                        </a>
                                        <a href="?action=rejected&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm btn-icon ms-1" title="Reject">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    <?php elseif ($row['status'] === 'approved'): ?>
                                        <a href="?action=completed&id=<?= $row['id'] ?>" class="btn btn-primary btn-sm btn-icon" title="Mark Completed">
                                            <i class="fas fa-clipboard-check"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if ($totalRows === 0): ?>
                                <tr><td colspan="7" class="text-center text-muted py-5">No appointments found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <div class="p-3 border-top">
                    <nav><ul class="pagination pagination-sm mb-0">
                        <?php for ($p=1; $p<=$totalPages; $p++): ?>
                            <li class="page-item <?= $p===$page?'active':'' ?>">
                                <a class="page-link" href="?page=<?= $p ?>&status=<?= urlencode($filterStatus) ?>&date=<?= urlencode($filterDate) ?>&search=<?= urlencode($search) ?>"><?= $p ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul></nav>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body></html>
