<?php
/**
 * doctor/appointments.php - Manage Appointments (Accept / Reject / Complete)
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireDoctor();

$pageTitle = 'My Appointments';
$doctor_id = $_SESSION['doctor_id'];

// ── Handle Status Update ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $appt_id   = (int)$_POST['appt_id'];
    $newStatus = sanitize($_POST['new_status']);
    $allowed   = ['approved','rejected','completed'];
    if (in_array($newStatus, $allowed)) {
        $conn->query("UPDATE appointments SET status='$newStatus' WHERE id=$appt_id AND doctor_id=$doctor_id");
        flashMessage('success', 'Appointment status updated to <b>' . ucfirst($newStatus) . '</b>.');
    }
    redirect(BASE_URL . '/doctor/appointments.php');
}

// ── Filters ───────────────────────────────────────────────────
$filterStatus = sanitize($_GET['status'] ?? '');
$filterDate   = sanitize($_GET['date'] ?? '');

$where = "WHERE a.doctor_id=$doctor_id AND a.status IN ('pending', 'approved')";
if ($filterStatus && in_array($filterStatus, ['pending', 'approved'])) {
    $where .= " AND a.status='$filterStatus'";
}
if ($filterDate) {
    $where .= " AND a.appointment_date='$filterDate'";
}

$appointments = $conn->query("
    SELECT a.*, p.name AS patient_name, p.phone, p.email AS patient_email, p.image AS patient_image,
           h.name AS hospital_name, h.address AS hospital_address, h.type AS hospital_type, h.ownership AS hospital_ownership,
           dl.building_number, dl.room_number
    FROM appointments a
    JOIN patients p ON p.id = a.patient_id
    LEFT JOIN hospitals h ON h.id = a.hospital_id
    LEFT JOIN doctor_locations dl ON dl.doctor_id = a.doctor_id 
         AND dl.hospital_id = a.hospital_id 
         AND dl.day = DAYNAME(a.appointment_date)
    $where
    ORDER BY a.appointment_date DESC, a.appointment_time ASC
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
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-calendar-check me-2 text-success"></i>My Appointments</h5>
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
                <form method="GET" class="row g-3 p-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-600">Filter by Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Due Status</option>
                            <?php foreach(['pending','approved'] as $s): ?>
                            <option value="<?= $s ?>" <?= $filterStatus===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-600">Filter by Date</label>
                        <input type="date" name="date" class="form-control form-control-sm" value="<?= htmlspecialchars($filterDate) ?>">
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-success btn-sm rounded-pill px-3"><i class="fas fa-filter me-1"></i>Filter</button>
                        <a href="<?= BASE_URL ?>/doctor/appointments.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Reset</a>
                    </div>
                </form>
            </div>

            <!-- Appointments Table -->
            <div class="content-card">
                <div class="content-card-header">
                    <h5><i class="fas fa-list me-2 text-success"></i>Appointments (<?= $appointments->num_rows ?>)</h5>
                </div>
                <div class="table-wrapper">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Date &amp; Time</th>
                                <th>Symptoms</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($appointments->num_rows === 0): ?>
                            <tr><td colspan="6" class="text-center text-muted py-5"><i class="fas fa-calendar-times fa-2x mb-2 d-block opacity-50"></i>No appointments found</td></tr>
                            <?php else: $i = 1; while ($row = $appointments->fetch_assoc()): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= BASE_URL ?>/uploads/patients/<?= htmlspecialchars($row['patient_image'] ?? '') ?>"
                                             onerror="this.src='<?= BASE_URL ?>/assets/images/default-avatar.png'"
                                             class="avatar avatar-sm" alt="Patient">
                                        <div>
                                            <div class="fw-600"><?= htmlspecialchars($row['patient_name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($row['patient_email']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                 <td>
                                     <div class="fw-600"><?= date('d M Y', strtotime($row['appointment_date'])) ?></div>
                                     <small class="text-muted d-block"><?= date('h:i A', strtotime($row['appointment_time'])) ?></small>
                                     <span class="badge bg-light text-secondary border small mt-1 font-inter" style="font-size: 0.65rem; text-align: left;">
                                         <i class="fas fa-hospital text-success me-1"></i><?= htmlspecialchars($row['hospital_name'] ?? 'Partner Clinic') ?>
                                         <br>
                                         <i class="fas fa-door-open text-info me-1"></i><?= htmlspecialchars($row['building_number'] ?? 'Main Block') ?>, <?= htmlspecialchars($row['room_number'] ?? 'Room 101') ?>
                                     </span>
                                 </td>
                                <td><small><?= htmlspecialchars(substr($row['reason'] ?? 'N/A', 0, 50)) ?></small></td>
                                <td><span class="badge badge-status status-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <?php if ($row['status'] === 'pending'): ?>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="appt_id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="new_status" value="approved">
                                            <button type="submit" name="update_status" class="btn btn-success btn-sm rounded-pill"
                                                    title="Approve"><i class="fas fa-check"></i></button>
                                        </form>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="appt_id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="new_status" value="rejected">
                                            <button type="submit" name="update_status" class="btn btn-danger btn-sm rounded-pill"
                                                    title="Reject"><i class="fas fa-times"></i></button>
                                        </form>
                                        <?php elseif ($row['status'] === 'approved'): ?>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="appt_id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="new_status" value="completed">
                                            <button type="submit" name="update_status" class="btn btn-primary btn-sm rounded-pill"
                                                    title="Mark Completed"><i class="fas fa-clipboard-check"></i></button>
                                        </form>
                                        <?php else: ?>
                                        <span class="text-muted small">—</span>
                                        <?php endif; ?>
                                        <a href="<?= BASE_URL ?>/doctor/prescriptions.php?patient_id=<?= $row['patient_id'] ?>&appt_id=<?= $row['id'] ?>"
                                           class="btn btn-outline-success btn-sm rounded-pill" title="Write Prescription">
                                            <i class="fas fa-file-prescription"></i>
                                        </a>
                                    </div>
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
