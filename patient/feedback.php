<?php
/**
 * patient/feedback.php - Submit feedback for a completed appointment
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requirePatient();

$pageTitle  = 'Feedback';
$patient_id = $_SESSION['patient_id'];
$prefill_appt = (int)($_GET['appt_id'] ?? 0);

// ── Submit Feedback ───────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {
    $appt_id   = (int)$_POST['appt_id'];
    $doctor_id = (int)$_POST['doctor_id'];
    $rating    = (int)$_POST['rating'];
    $message   = sanitize($_POST['comments']);

    // Check appointment belongs to this patient and is completed
    $appt = $conn->query("SELECT id FROM appointments WHERE id=$appt_id AND patient_id=$patient_id AND status='completed'")->fetch_assoc();
    if (!$appt) {
        flashMessage('danger', 'Invalid appointment.');
    } else {
        // Check if feedback already exists
        $exists = $conn->query("SELECT id FROM feedback WHERE appointment_id=$appt_id")->num_rows;
        if ($exists > 0) {
            flashMessage('warning', 'Feedback already submitted for this appointment.');
        } else {
            $conn->query("INSERT INTO feedback (patient_id, doctor_id, appointment_id, rating, message)
                          VALUES ($patient_id, $doctor_id, $appt_id, $rating, '$message')");
            flashMessage('success', 'Thank you for your feedback!');
            redirect(BASE_URL . '/patient/feedback.php');
        }
    }
}

// ── Completed appointments eligible for feedback ──────────────
$eligible = $conn->query("
    SELECT a.id, a.appointment_date, d.id AS doctor_id, d.name AS doctor_name, d.specialization
    FROM appointments a
    JOIN doctors d ON d.id = a.doctor_id
    WHERE a.patient_id=$patient_id AND a.status='completed'
      AND a.id NOT IN (SELECT IFNULL(appointment_id,0) FROM feedback WHERE patient_id=$patient_id)
    ORDER BY a.appointment_date DESC
");

// ── All submitted feedback ─────────────────────────────────────
$myFeedback = $conn->query("
    SELECT f.*, d.name AS doctor_name, d.specialization, a.appointment_date
    FROM feedback f
    JOIN doctors d ON d.id = f.doctor_id
    LEFT JOIN appointments a ON a.id = f.appointment_id
    WHERE f.patient_id = $patient_id
    ORDER BY f.created_at DESC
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
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-star me-2 text-primary"></i>Feedback</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <div class="row g-4">
                <!-- Submit Feedback -->
                <?php if ($eligible->num_rows > 0): ?>
                <div class="col-lg-5">
                    <div class="content-card">
                        <div class="content-card-header">
                            <h5><i class="fas fa-star me-2 text-warning"></i>Rate Your Visit</h5>
                        </div>
                        <div class="content-card-body">
                            <form method="POST" id="feedbackForm">
                                <div class="mb-3">
                                    <label class="form-label fw-600">Select Appointment *</label>
                                    <select name="appt_id" class="form-select" id="apptSel" required onchange="fillDoctorId(this)">
                                        <option value="">-- Select completed appointment --</option>
                                        <?php while ($e = $eligible->fetch_assoc()): ?>
                                        <option value="<?= $e['id'] ?>" data-doc="<?= $e['doctor_id'] ?>"
                                            <?= $prefill_appt == $e['id'] ? 'selected' : '' ?>>
                                            Dr. <?= htmlspecialchars($e['doctor_name']) ?> – <?= date('d M Y', strtotime($e['appointment_date'])) ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <input type="hidden" name="doctor_id" id="feedbackDoctorId">

                                <!-- Star Rating -->
                                <div class="mb-3">
                                    <label class="form-label fw-600">Rating *</label>
                                    <div class="d-flex gap-2" id="starRating">
                                        <?php for ($s = 1; $s <= 5; $s++): ?>
                                        <button type="button" class="btn btn-outline-warning rounded-pill star-btn"
                                                data-val="<?= $s ?>" onclick="setRating(<?= $s ?>)">
                                            <i class="fas fa-star"></i> <?= $s ?>
                                        </button>
                                        <?php endfor; ?>
                                    </div>
                                    <input type="hidden" name="rating" id="ratingInput" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-600">Comments</label>
                                    <textarea name="comments" class="form-control" rows="4"
                                              placeholder="Share your experience..."></textarea>
                                </div>
                                <button type="submit" name="submit_feedback" class="btn btn-primary rounded-pill w-100">
                                    <i class="fas fa-paper-plane me-1"></i>Submit Feedback
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Previous Feedback -->
                <div class="col-lg-<?= $eligible->num_rows > 0 ? '7' : '12' ?>">
                    <div class="content-card">
                        <div class="content-card-header">
                            <h5><i class="fas fa-history me-2 text-primary"></i>My Feedback History</h5>
                        </div>
                        <?php if ($myFeedback->num_rows === 0): ?>
                        <div class="p-5 text-center text-muted">
                            <i class="fas fa-star fa-2x mb-2 d-block opacity-50"></i>No feedback submitted yet.
                        </div>
                        <?php else: ?>
                        <div class="table-wrapper">
                            <table class="table table-hover mb-0">
                                <thead><tr><th>Doctor</th><th>Visit Date</th><th>Rating</th><th>Comment</th></tr></thead>
                                <tbody>
                                    <?php while ($fb = $myFeedback->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-600">Dr. <?= htmlspecialchars($fb['doctor_name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($fb['specialization']) ?></small>
                                        </td>
                                        <td><?= $fb['appointment_date'] ? date('d M Y', strtotime($fb['appointment_date'])) : '—' ?></td>
                                        <td>
                                            <?php for ($s=1;$s<=5;$s++): ?>
                                            <i class="fas fa-star <?= $s<=$fb['rating']?'text-warning':'text-muted' ?>"></i>
                                            <?php endfor; ?>
                                        </td>
                                        <td><small><?= htmlspecialchars($fb['message'] ?? '—') ?></small></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script>
function fillDoctorId(sel) {
    const opt = sel.options[sel.selectedIndex];
    document.getElementById('feedbackDoctorId').value = opt.dataset.doc || '';
}
function setRating(val) {
    document.getElementById('ratingInput').value = val;
    document.querySelectorAll('.star-btn').forEach((b, i) => {
        b.classList.toggle('btn-warning', i < val);
        b.classList.toggle('btn-outline-warning', i >= val);
    });
}
<?php if ($prefill_appt): ?>
document.addEventListener('DOMContentLoaded', () => fillDoctorId(document.getElementById('apptSel')));
<?php endif; ?>
</script>
</body>
</html>
