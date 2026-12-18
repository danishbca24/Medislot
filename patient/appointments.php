<?php
/**
 * patient/appointments.php - View appointment history and cancel pending
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requirePatient();

$pageTitle  = 'My Appointments';
$patient_id = $_SESSION['patient_id'];

// ── Cancel appointment ────────────────────────────────────────
if (isset($_GET['cancel']) && is_numeric($_GET['cancel'])) {
    $appt_id = (int)$_GET['cancel'];
    $conn->query("UPDATE appointments SET status='cancelled' WHERE id=$appt_id AND patient_id=$patient_id AND status='pending'");
    flashMessage('success', 'Appointment cancelled.');
    redirect(BASE_URL . '/patient/appointments.php');
}

// ── Filters ───────────────────────────────────────────────────
$filterStatus = sanitize($_GET['status'] ?? '');
$where = "WHERE a.patient_id=$patient_id";
if ($filterStatus) $where .= " AND a.status='$filterStatus'";

$appointments = $conn->query("
    SELECT a.*, d.name AS doctor_name, d.specialization, d.image AS doc_image, d.gender, h.name AS hospital_name, h.ownership AS hospital_ownership
    FROM appointments a
    JOIN doctors d ON d.id = a.doctor_id
    LEFT JOIN hospitals h ON h.id = a.hospital_id
    $where
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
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
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-calendar-check me-2 text-primary"></i>My Appointments</h5>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <a href="<?= BASE_URL ?>/patient/book-appointment.php" class="btn btn-primary btn-sm rounded-pill">
                    <i class="fas fa-plus me-1"></i>New Booking
                </a>
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <!-- Filter -->
            <div class="content-card mb-4">
                <form method="GET" class="p-3 d-flex flex-wrap gap-2 align-items-center">
                    <label class="fw-600 me-2">Filter:</label>
                    <?php foreach(['','pending','approved','completed','rejected','cancelled'] as $s): ?>
                    <a href="?status=<?= $s ?>" class="btn btn-sm rounded-pill <?= $filterStatus===$s ? 'btn-primary' : 'btn-outline-secondary' ?>">
                        <?= $s ? ucfirst($s) : 'All' ?>
                    </a>
                    <?php endforeach; ?>
                </form>
            </div>

            <div class="content-card">
                <div class="content-card-header">
                    <h5><i class="fas fa-list me-2 text-primary"></i>Appointments (<?= $appointments->num_rows ?>)</h5>
                </div>
                <div class="table-wrapper">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr><th>#</th><th>Doctor</th><th>Date &amp; Time</th><th>Symptoms</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php if ($appointments->num_rows === 0): ?>
                            <tr><td colspan="6" class="text-center text-muted py-5">
                                <i class="fas fa-calendar-times fa-2x mb-2 d-block opacity-50"></i>No appointments found.
                                <a href="<?= BASE_URL ?>/patient/book-appointment.php" class="d-block mt-2">Book one now →</a>
                            </td></tr>
                            <?php else: $i=1; while ($row=$appointments->fetch_assoc()): ?>
                             <tr>
                                 <td><?= $i++ ?></td>
                                 <td>
                                     <div class="d-flex align-items-center gap-2">
                                         <img src="<?= getDoctorAvatar(['image' => $row['doc_image'], 'name' => $row['doctor_name'], 'gender' => $row['gender']]) ?>"
                                              class="avatar avatar-sm" alt="Doctor">
                                         <div>
                                             <div class="fw-600">Dr. <?= htmlspecialchars($row['doctor_name']) ?></div>
                                             <small class="text-muted"><?= htmlspecialchars($row['specialization']) ?></small>
                                         </div>
                                     </div>
                                 </td>
                                 <td>
                                     <div class="fw-600"><?= date('d M Y', strtotime($row['appointment_date'])) ?></div>
                                     <small class="text-muted d-block"><?= date('h:i A', strtotime($row['appointment_time'])) ?></small>
                                     <span class="badge bg-light text-secondary border small mt-1 font-inter" style="font-size: 0.65rem;">
                                         <i class="fas fa-hospital me-1 text-info"></i><?= htmlspecialchars($row['hospital_name'] ?? 'Personal Clinic') ?>
                                     </span>
                                 </td>
                                 <td><small><?= htmlspecialchars(substr($row['reason'] ?? 'N/A', 0, 50)) ?></small></td>
                                 <td>
                                     <span class="badge badge-status status-<?= $row['status'] ?> d-block mb-1 text-center"><?= ucfirst($row['status']) ?></span>
                                     <span class="badge bg-light border text-dark small d-block text-center" style="font-size:0.65rem;">
                                         <i class="fas fa-money-bill-wave me-1 text-success"></i><?= htmlspecialchars($row['payment_method'] ?? 'Pay at Hospital') ?> (<?= htmlspecialchars($row['payment_status'] ?? 'Pending') ?>)
                                     </span>
                                 </td>
                                 <td>
                                     <div class="d-flex gap-1 flex-wrap align-items-center">
                                         <?php if (in_array($row['status'], ['pending', 'approved', 'completed'])): ?>
                                         <a href="<?= BASE_URL ?>/patient/ticket.php?id=<?= $row['id'] ?>"
                                            target="_blank"
                                            class="btn btn-outline-primary btn-sm rounded-pill py-1 px-2.5"
                                            title="Print/Download Ticket">
                                             <i class="fas fa-ticket-alt me-1"></i>Ticket
                                         </a>
                                         <?php endif; ?>

                                         <?php if ($row['status'] === 'pending'): ?>
                                         <a href="?cancel=<?= $row['id'] ?>"
                                            onclick="return confirm('Cancel this appointment?')"
                                            class="btn btn-outline-danger btn-sm rounded-pill py-1 px-2.5">
                                             <i class="fas fa-times me-1"></i>Cancel
                                         </a>
                                         <?php elseif ($row['status'] === 'completed'): ?>
                                         <a href="<?= BASE_URL ?>/patient/feedback.php?appt_id=<?= $row['id'] ?>"
                                            class="btn btn-outline-warning btn-sm rounded-pill py-1 px-2.5">
                                             <i class="fas fa-star me-1"></i>Feedback
                                         </a>
                                         <?php endif; ?>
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
