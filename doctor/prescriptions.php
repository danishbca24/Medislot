<?php
/**
 * doctor/prescriptions.php - Write / View Prescriptions
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireDoctor();

$pageTitle = 'Prescriptions';
$doctor_id = $_SESSION['doctor_id'];

// ── Handle Add Prescription ───────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_rx'])) {
    $appt_id    = (int)$_POST['appt_id'];
    $patient_id = (int)$_POST['patient_id'];
    $medicines  = sanitize($_POST['medicines']);
    $dosage     = sanitize($_POST['dosage']);
    $notes      = sanitize($_POST['notes']);
    $pdf_file   = null;

    if (!empty($_FILES['rx_pdf']['name'])) {
        $pdf_file = uploadPDF($_FILES['rx_pdf'], UPLOAD_PRESCRIPTION);
        if (!$pdf_file) {
            flashMessage('danger', 'PDF upload failed. Only PDF files up to 2MB allowed.');
            redirect(BASE_URL . '/doctor/prescriptions.php');
        }
    }

    $stmt = $conn->prepare("INSERT INTO prescriptions (appointment_id, patient_id, doctor_id, medicines, instructions, diagnosis, file_path) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param('iiissss', $appt_id, $patient_id, $doctor_id, $medicines, $dosage, $notes, $pdf_file);
    $stmt->execute();
    // Mark appointment completed
    $conn->query("UPDATE appointments SET status='completed' WHERE id=$appt_id AND doctor_id=$doctor_id");
    flashMessage('success', 'Prescription saved successfully!');
    redirect(BASE_URL . '/doctor/prescriptions.php');
}

// ── Prefill from link ─────────────────────────────────────────
$prefill_appt_id    = (int)($_GET['appt_id'] ?? 0);
$prefill_patient_id = (int)($_GET['patient_id'] ?? 0);

// Get eligible appointments (approved, no existing prescription)
$eligible = $conn->query("
    SELECT a.id, a.appointment_date, a.appointment_time, p.name AS patient_name, p.id AS patient_id
    FROM appointments a
    JOIN patients p ON p.id = a.patient_id
    WHERE a.doctor_id = $doctor_id AND a.status='approved'
      AND a.id NOT IN (SELECT appointment_id FROM prescriptions WHERE appointment_id IS NOT NULL)
    ORDER BY a.appointment_date DESC
");

// ── View all prescriptions written by this doctor ─────────────
$rxList = $conn->query("
    SELECT rx.*, p.name AS patient_name, a.appointment_date
    FROM prescriptions rx
    JOIN patients p ON p.id = rx.patient_id
    LEFT JOIN appointments a ON a.id = rx.appointment_id
    WHERE rx.doctor_id = $doctor_id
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
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-file-prescription me-2 text-success"></i>Prescriptions</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-success btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addRxModal"><i class="fas fa-plus me-1"></i>Write Prescription</button>
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <!-- Prescriptions List -->
            <div class="content-card">
                <div class="content-card-header">
                    <h5><i class="fas fa-list me-2 text-success"></i>All Prescriptions (<?= $rxList->num_rows ?>)</h5>
                </div>
                <div class="table-wrapper">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Visit Date</th>
                                <th>Medicines</th>
                                <th>Dosage</th>
                                <th>PDF</th>
                                <th>Issued On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($rxList->num_rows === 0): ?>
                            <tr><td colspan="7" class="text-center text-muted py-5"><i class="fas fa-prescription fa-2x mb-2 d-block opacity-50"></i>No prescriptions yet</td></tr>
                            <?php else: $i = 1; while ($row = $rxList->fetch_assoc()): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td class="fw-600"><?= htmlspecialchars($row['patient_name']) ?></td>
                                <td><?= $row['appointment_date'] ? date('d M Y', strtotime($row['appointment_date'])) : '—' ?></td>
                                <td><?= htmlspecialchars($row['medicines']) ?></td>
                                <td><small><?= htmlspecialchars($row['instructions']) ?></small></td>
                                <td>
                                    <?php if ($row['file_path']): ?>
                                    <a href="<?= BASE_URL ?>/uploads/prescriptions/<?= htmlspecialchars($row['file_path']) ?>"
                                       target="_blank" class="btn btn-outline-danger btn-sm rounded-pill">
                                        <i class="fas fa-file-pdf me-1"></i>View
                                    </a>
                                    <?php else: ?>
                                    <span class="text-muted">No PDF</span>
                                    <?php endif; ?>
                                </td>
                                <td><small class="text-muted"><?= date('d M Y', strtotime($row['created_at'])) ?></small></td>
                            </tr>
                            <?php endwhile; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Prescription Modal -->
<div class="modal fade" id="addRxModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#065f46,#059669);color:#fff;">
                <h5 class="modal-title"><i class="fas fa-file-prescription me-2"></i>Write Prescription</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-600">Select Appointment *</label>
                        <select name="appt_id" class="form-select" id="apptSelect" required onchange="fillPatient(this)">
                            <option value="">-- Select appointment --</option>
                            <?php while ($e = $eligible->fetch_assoc()): ?>
                            <option value="<?= $e['id'] ?>" data-patient="<?= $e['patient_id'] ?>"
                                <?= $prefill_appt_id === $e['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($e['patient_name']) ?> – <?= date('d M Y', strtotime($e['appointment_date'])) ?> at <?= date('h:i A', strtotime($e['appointment_time'])) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <input type="hidden" name="patient_id" id="patientIdHidden" value="<?= $prefill_patient_id ?>">
                    <div class="mb-3">
                        <label class="form-label fw-600">Medicines *</label>
                        <textarea name="medicines" class="form-control" rows="3" placeholder="e.g. Paracetamol 500mg, Amoxicillin 250mg" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Dosage &amp; Frequency *</label>
                        <textarea name="dosage" class="form-control" rows="2" placeholder="e.g. Paracetamol – 1 tablet 3 times daily after meals" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Additional Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Rest instructions, diet advice, follow-up..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Upload Prescription PDF (optional)</label>
                        <input type="file" name="rx_pdf" accept=".pdf" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_rx" class="btn btn-success rounded-pill px-4">
                        <i class="fas fa-save me-1"></i>Save Prescription
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script>
function fillPatient(sel) {
    const opt = sel.options[sel.selectedIndex];
    document.getElementById('patientIdHidden').value = opt.dataset.patient || '';
}
<?php if ($prefill_appt_id): ?>
document.addEventListener('DOMContentLoaded', () => {
    const modal = new bootstrap.Modal(document.getElementById('addRxModal'));
    modal.show();
});
<?php endif; ?>
</script>
</body>
</html>
