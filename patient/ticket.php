<?php
/**
 * patient/ticket.php - Elegant Printable Appointment Ticket
 * 
 * Generates a clean, boarding-pass styled receipt of an appointment.
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requirePatient();

$patient_id = $_SESSION['patient_id'];
$appt_id = (int)($_GET['id'] ?? 0);

if (!$appt_id) {
    die('<div class="container py-5 text-center"><h3>Invalid Appointment ID</h3><a href="appointments.php" class="btn btn-primary rounded-pill">Go Back</a></div>');
}

// Query the appointment with all hospital and doctor details
$stmt = $conn->prepare("
    SELECT a.*, d.name AS doctor_name, d.specialization, d.qualification, d.image AS doc_image, d.gender,
           p.name AS patient_name, p.phone AS patient_phone, p.email AS patient_email,
           h.name AS hospital_name, h.address AS hospital_address, h.type AS hospital_type, h.ownership AS hospital_ownership, h.phone AS hospital_phone,
           dl.building_number, dl.room_number, dl.fee
    FROM appointments a
    JOIN doctors d ON d.id = a.doctor_id
    JOIN patients p ON p.id = a.patient_id
    LEFT JOIN hospitals h ON h.id = a.hospital_id
    LEFT JOIN doctor_locations dl ON dl.doctor_id = a.doctor_id 
         AND dl.hospital_id = a.hospital_id 
         AND dl.day = DAYNAME(a.appointment_date)
    WHERE a.id = ? AND a.patient_id = ?
    LIMIT 1
");
$stmt->bind_param('ii', $appt_id, $patient_id);
$stmt->execute();
$appt = $stmt->get_result()->fetch_assoc();

if (!$appt) {
    die('<div class="container py-5 text-center"><h3>Appointment Not Found</h3><p>You do not have access to this appointment ticket.</p><a href="appointments.php" class="btn btn-primary rounded-pill">Go Back</a></div>');
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Ticket #<?= $appt['id'] ?> | MediSlot</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Libre+Barcode+128&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            padding: 40px 15px;
        }
        [data-bs-theme="dark"] body {
            background: #0f172a;
            color: #f1f5f9;
        }
        .ticket-outer {
            max-width: 800px;
            margin: 0 auto;
        }
        .ticket-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.05);
            position: relative;
        }
        [data-bs-theme="dark"] .ticket-card {
            background: #1e293b;
            border-color: #334155;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }
        .ticket-header {
            background: linear-gradient(135deg, #1e3a5f, #2563eb);
            color: #ffffff;
            padding: 24px 30px;
            position: relative;
        }
        .ticket-header .brand {
            font-size: 1.5rem;
            font-weight: 800;
        }
        .ticket-header .brand span {
            color: #93c5fd;
        }
        .ticket-body {
            padding: 35px 30px;
        }
        .info-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .info-value {
            font-weight: 600;
            color: #0f172a;
            font-size: 0.95rem;
        }
        [data-bs-theme="dark"] .info-value {
            color: #f1f5f9;
        }
        .doctor-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        [data-bs-theme="dark"] .doctor-box {
            background: #0f172a;
            border-color: #334155;
        }
        .sitting-box {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 12px;
            padding: 16px 20px;
        }
        [data-bs-theme="dark"] .sitting-box {
            background: rgba(16,185,129,0.06);
            border-color: rgba(16,185,129,0.2);
            color: #a7f3d0;
        }
        .barcode-section {
            border-top: 2px dashed #cbd5e1;
            margin-top: 30px;
            padding-top: 25px;
            text-align: center;
            position: relative;
        }
        [data-bs-theme="dark"] .barcode-section {
            border-color: #475569;
        }
        .barcode-section::before, .barcode-section::after {
            content: '';
            position: absolute;
            top: -12px;
            width: 24px;
            height: 24px;
            background: #f1f5f9;
            border-radius: 50%;
        }
        [data-bs-theme="dark"] .barcode-section::before, [data-bs-theme="dark"] .barcode-section::after {
            background: #0f172a;
        }
        .barcode-section::before {
            left: -42px;
            box-shadow: inset -3px 0 3px rgba(0,0,0,0.02);
        }
        .barcode-section::after {
            right: -42px;
            box-shadow: inset 3px 0 3px rgba(0,0,0,0.02);
        }
        .barcode-text {
            font-family: 'Libre Barcode 128', cursive;
            font-size: 3.5rem;
            line-height: 1;
            color: #1e293b;
        }
        [data-bs-theme="dark"] .barcode-text {
            color: #cbd5e1;
        }
        .btn-print {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
            border: none;
            padding: 12px 30px;
            font-weight: 700;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(16,185,129,0.2);
            transition: all 0.3s ease;
        }
        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16,185,129,0.3);
            color: #fff;
        }

        /* Print Media Styles */
        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .ticket-outer {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }
            .ticket-card {
                box-shadow: none !important;
                border: 1px solid #000000 !important;
                border-radius: 0 !important;
            }
            .ticket-header {
                background: #1e3a5f !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .doctor-box, .sitting-box {
                background: #ffffff !important;
                border: 1px solid #cbd5e1 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                color: #000000 !important;
            }
            .barcode-section::before, .barcode-section::after {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="ticket-outer">
    
    <!-- Action buttons (no-print) -->
    <div class="no-print d-flex justify-content-between align-items-center mb-4">
        <a href="appointments.php" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i>Back to My Appointments
        </a>
        <button onclick="window.print()" class="btn btn-print">
            <i class="fas fa-print me-2"></i>Print Appointment Ticket
        </button>
    </div>

    <!-- The Ticket Card -->
    <div class="ticket-card">
        <!-- Ticket Header -->
        <div class="ticket-header d-flex justify-content-between align-items-center flex-wrap g-3">
            <div>
                <div class="brand d-flex align-items-center"><img src="<?= BASE_URL ?>/assets/images/logo.png" alt="Logo" width="24" height="24" class="me-2 rounded-circle" style="object-fit: cover;">Medi<span>Slot</span></div>
                <small class="opacity-75 text-uppercase fw-600 tracking-wider">Official Medical Appointment Pass</small>
            </div>
            <div class="text-md-end">
                <span class="badge bg-white text-primary rounded-pill px-3 py-1.5 fw-700">TICKET #<?= $appt['id'] ?></span>
                <div class="small opacity-75 mt-1">Booked on <?= date('d M Y', strtotime($appt['created_at'])) ?></div>
            </div>
        </div>

        <!-- Ticket Body -->
        <div class="ticket-body">
            
            <!-- Row 1: Patient details -->
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-12">
                    <div class="info-label">Patient Name</div>
                    <div class="info-value text-primary fs-5 fw-700"><?= htmlspecialchars($appt['patient_name']) ?></div>
                </div>
                <div class="col-md-6 col-12">
                    <div class="info-label">Appointment Reason / Symptoms</div>
                    <div class="info-value text-muted small"><?= htmlspecialchars($appt['reason'] ?: 'General Checkup') ?></div>
                </div>
            </div>

            <hr class="my-4 opacity-50">

            <!-- Row 2: Doctor details -->
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-12">
                    <div class="info-label">Assigned Medical Specialist</div>
                    <div class="doctor-box">
                        <img src="<?= getDoctorAvatar(['image' => $appt['doc_image'], 'name' => $appt['doctor_name'], 'gender' => $appt['gender']]) ?>" 
                             class="avatar avatar-sm border rounded-circle flex-shrink-0" style="width:50px;height:50px;" alt="Doctor">
                        <div>
                            <div class="fw-700 fs-6">Dr. <?= htmlspecialchars($appt['doctor_name']) ?></div>
                            <small class="text-primary fw-600"><?= htmlspecialchars($appt['specialization']) ?></small>
                            <small class="text-muted d-block" style="font-size:0.75rem;"><?= htmlspecialchars($appt['qualification']) ?></small>
                        </div>
                    </div>
                </div>
                
                <!-- Row 3: Sitting location detailed info -->
                <div class="col-md-6 col-12">
                    <div class="info-label">Doctor Sitting Location / Sitting Spot</div>
                    <div class="sitting-box">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="fas fa-door-open fs-5"></i>
                            <strong class="fs-6"><?= htmlspecialchars($appt['building_number'] ?? 'Main Block') ?></strong>
                        </div>
                        <div class="small fw-700 mb-1"><?= htmlspecialchars($appt['room_number'] ?? 'OPD Room 101') ?></div>
                        <small class="opacity-85 d-block" style="font-size:0.75rem;">Please reach the seating block 10 minutes prior to your time.</small>
                    </div>
                </div>
            </div>

            <hr class="my-4 opacity-50">

            <!-- Row 4: Hospital & Sitting Slot Timings -->
            <div class="row g-4">
                <div class="col-md-6 col-12">
                    <div class="info-label">Hospital / Chamber details</div>
                    <div class="info-value mb-1">
                        <i class="fas fa-hospital text-info me-1.5"></i>
                        <?= htmlspecialchars($appt['hospital_name'] ?? 'MediSlot Partner Clinic') ?>
                    </div>
                    <?php if ($appt['hospital_ownership']): ?>
                        <span class="badge bg-secondary rounded-pill px-2.5 py-1 mb-2 text-capitalize" style="font-size:0.65rem;">
                            <?= htmlspecialchars(strtolower($appt['hospital_ownership'])) ?> Sector Facility
                        </span>
                    <?php endif; ?>
                    <p class="text-muted small mb-0"><i class="fas fa-map-marker-alt me-1.5 text-danger"></i><?= htmlspecialchars($appt['hospital_address'] ?: 'MediSlot Clinical Chamber Address') ?></p>
                </div>

                <div class="col-md-6 col-12">
                    <div class="info-label">Scheduled Date &amp; Shift Time</div>
                    <div class="info-value mb-1 fs-5 text-success">
                        <i class="fas fa-calendar-check me-2"></i>
                        <?= date('d M Y (l)', strtotime($appt['appointment_date'])) ?>
                    </div>
                    <div class="info-value fs-6 text-dark-emphasis mb-2">
                        <i class="fas fa-clock text-muted me-2"></i>
                        <?= date('h:i A', strtotime($appt['appointment_time'])) ?>
                    </div>
                    <span class="badge badge-status status-<?= $appt['status'] ?>"><?= ucfirst($appt['status']) ?> Pass</span>
                </div>
            </div>

            <hr class="my-4 opacity-50">

            <!-- Row 5: Payment Details -->
            <div class="row g-4">
                <div class="col-md-6 col-12">
                    <div class="info-label">Payment Information</div>
                    <div class="p-3 bg-light border rounded-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small d-block mb-1">Consultation Fee</span>
                            <span class="fw-800 fs-5 text-success font-inter">₹<?= number_format($appt['fee'] ?? 0, 2) ?></span>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill font-inter small"><?= htmlspecialchars($appt['payment_method'] ?? 'Pay at Hospital') ?></span>
                            <small class="d-block text-muted mt-1" style="font-size:0.75rem;">Status: <strong class="text-dark"><?= htmlspecialchars($appt['payment_status'] ?? 'Pending') ?></strong></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-12 d-flex align-items-center">
                    <?php if (($appt['payment_method'] ?? '') !== 'Pay at Hospital'): ?>
                        <div class="w-100 p-3 bg-success-subtle border border-success-subtle text-success rounded-3 small">
                            <i class="fas fa-check-circle me-1.5"></i> Paid online via UPI. Thank you! Your booking is secured.
                        </div>
                    <?php else: ?>
                        <div class="w-100 p-3 bg-warning-subtle border border-warning-subtle text-warning-emphasis rounded-3 small">
                            <i class="fas fa-exclamation-circle me-1.5"></i> Payment is pending. Please pay at the counter upon check-in.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Barcode mockup section -->
            <div class="barcode-section">
                <div class="barcode-text">APPT<?= $appt['id'] ?>P<?= $appt['patient_id'] ?></div>
                <small class="text-muted d-block mt-2">Scan at the hospital check-in counter to confirm your arrival.</small>
            </div>

        </div>
    </div>
    
    <div class="no-print text-center mt-4">
        <p class="text-muted small">Need assistance? Contact facility helpline at <strong><?= htmlspecialchars($appt['hospital_phone'] ?? '9876543210') ?></strong> or email support@medislot.com</p>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
