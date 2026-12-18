<?php
/**
 * patient/book-appointment.php - Refactored Book Appointment (Hospital-First Selection)
 * 
 * Flow: Select Hospital ➔ Select Specialization ➔ Select Doctor ➔ Select Date ➔ Select Slot
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requirePatient();

$pageTitle  = 'Book Appointment';
$patient_id = $_SESSION['patient_id'];

// ── AJAX: Return available specializations for a hospital ──────
if (isset($_GET['ajax_get_specializations'])) {
    header('Content-Type: application/json');
    $hosp_id = (int)$_GET['hospital_id'];
    if (!$hosp_id) { echo json_encode([]); exit; }

    $specs = $conn->query("
        SELECT DISTINCT dep.id, dep.name
        FROM departments dep
        JOIN doctors d ON d.department_id = dep.id
        JOIN doctor_locations dl ON dl.doctor_id = d.id
        WHERE dl.hospital_id=$hosp_id AND dl.is_available=1 AND d.status='active'
        ORDER BY dep.name
    ");
    $result = [];
    while ($r = $specs->fetch_assoc()) {
        $result[] = ['id' => $r['id'], 'name' => $r['name']];
    }
    echo json_encode($result);
    exit;
}

// ── AJAX: Return active doctors for a hospital + specialization ──
if (isset($_GET['ajax_get_doctors'])) {
    header('Content-Type: application/json');
    $hosp_id = (int)$_GET['hospital_id'];
    $dept_id = (int)$_GET['dept_id'];
    if (!$hosp_id || !$dept_id) { echo json_encode([]); exit; }

    $docs = $conn->query("
        SELECT DISTINCT d.id, d.name, d.specialization
        FROM doctors d
        JOIN doctor_locations dl ON dl.doctor_id = d.id
        WHERE dl.hospital_id=$hosp_id AND d.department_id=$dept_id AND dl.is_available=1 AND d.status='active'
        ORDER BY d.name
    ");
    $result = [];
    while ($r = $docs->fetch_assoc()) {
        $result[] = ['id' => $r['id'], 'name' => 'Dr. ' . $r['name'] . ' – ' . $r['specialization']];
    }
    echo json_encode($result);
    exit;
}

// ── AJAX: Return scheduled weekly days for a doctor at a hospital ──
if (isset($_GET['ajax_get_doctor_days'])) {
    header('Content-Type: application/json');
    $doc_id  = (int)$_GET['doctor_id'];
    $hosp_id = (int)$_GET['hospital_id'];
    if (!$doc_id || !$hosp_id) { echo json_encode([]); exit; }

    $scheds = $conn->query("
        SELECT day, start_time, end_time, slot_duration, fee
        FROM doctor_locations
        WHERE doctor_id=$doc_id AND hospital_id=$hosp_id AND is_available=1
        ORDER BY FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')
    ");
    $result = [];
    while ($r = $scheds->fetch_assoc()) {
        $result[] = [
            'day'           => $r['day'],
            'start_time'    => date('h:i A', strtotime($r['start_time'])),
            'end_time'      => date('h:i A', strtotime($r['end_time'])),
            'slot_duration' => $r['slot_duration'],
            'fee'           => $r['fee']
        ];
    }
    echo json_encode($result);
    exit;
}

// ── AJAX: Return available slots for selected doctor, date, hospital ──
if (isset($_GET['ajax_slots'])) {
    header('Content-Type: application/json');
    $doc_id = (int)$_GET['doctor_id'];
    $date   = sanitize($_GET['date'] ?? '');
    $hospital_id = (int)($_GET['hospital_id'] ?? 0);

    if (!$doc_id || !$date || !$hospital_id) { echo json_encode([]); exit; }

    $dayName = ucfirst(strtolower(date('l', strtotime($date))));
    $sch = $conn->query("
        SELECT * FROM doctor_locations 
        WHERE doctor_id=$doc_id AND hospital_id=$hospital_id AND day='$dayName' AND is_available=1
    ")->fetch_assoc();

    if (!$sch) { echo json_encode([]); exit; }

    // Generate slots
    $start   = strtotime($sch['start_time']);
    $end     = strtotime($sch['end_time']);
    $slotMin = (int)$sch['slot_duration'];
    $slots   = [];

    // Booked slots for this doctor on this date
    $bookedRes = $conn->query("SELECT appointment_time FROM appointments WHERE doctor_id=$doc_id AND appointment_date='$date' AND status IN ('pending','approved','completed')");
    $booked = [];
    while ($b = $bookedRes->fetch_assoc()) {
        $booked[] = date('H:i', strtotime($b['appointment_time']));
    }

    for ($t = $start; $t < $end; $t += $slotMin * 60) {
        $timeStr = date('H:i', $t);
        if (!in_array($timeStr, $booked)) {
            $slots[] = $timeStr;
        }
    }
    echo json_encode($slots);
    exit;
}

// ── Handle Booking ────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book'])) {
    $doctor_id = (int)$_POST['doctor_id'];
    $hospital_id = (int)($_POST['hospital_id'] ?? 0);
    $appt_date = sanitize($_POST['appointment_date']);
    $appt_time = sanitize($_POST['appointment_time']);
    $reason    = sanitize($_POST['symptoms']);
    $payment_method = sanitize($_POST['payment_method'] ?? 'Pay at Hospital');
    $payment_status = ($payment_method === 'Pay at Hospital') ? 'Pending' : 'Paid';
    $transaction_id = sanitize($_POST['transaction_id'] ?? '');

    if ($payment_method !== 'Pay at Hospital' && !empty($transaction_id)) {
        $reason .= " [UPI UTR: " . $transaction_id . "]";
    }

    // Check slot still available
    $conflict = $conn->query("SELECT id FROM appointments WHERE doctor_id=$doctor_id AND appointment_date='$appt_date' AND appointment_time='$appt_time' AND status IN ('pending','approved','completed')")->num_rows;
    if ($conflict > 0) {
        flashMessage('danger', 'That slot was just taken. Please choose another time.');
    } else {
        $conn->query("INSERT INTO appointments (patient_id, doctor_id, hospital_id, appointment_date, appointment_time, reason, status, payment_method, payment_status)
                      VALUES ($patient_id, $doctor_id, $hospital_id, '$appt_date', '$appt_time', '$reason', 'pending', '$payment_method', '$payment_status')");
        flashMessage('success', 'Appointment booked successfully! Waiting for doctor approval.');
        redirect(BASE_URL . '/patient/appointments.php');
    }
}

// ── Prefill Handling (from Hospitals details page) ─────────────
$prefill_doctor = (int)($_GET['doctor_id'] ?? 0);
$prefill_hospital = (int)($_GET['hospital_id'] ?? 0);
$prefill_day = sanitize($_GET['day'] ?? '');
$prefill_dept = 0;
$prefill_date = '';

if ($prefill_doctor) {
    $prefill_dept = (int)$conn->query("SELECT department_id FROM doctors WHERE id=$prefill_doctor")->fetch_assoc()['department_id'] ?? 0;
}

if ($prefill_day) {
    if (date('l') === $prefill_day) {
        $prefill_date = date('Y-m-d');
    } else {
        $prefill_date = date('Y-m-d', strtotime("next " . $prefill_day));
    }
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
    <style>
        .payment-option-card {
            transition: all 0.3s ease;
            border: 2px solid rgba(0,0,0,0.08) !important;
            cursor: pointer;
        }
        .payment-option-card:hover {
            border-color: #2563eb !important;
            transform: translateY(-2px);
        }
        .payment-option-card.active {
            border-color: #2563eb !important;
            background-color: rgba(37,99,235,0.04) !important;
            box-shadow: 0 4px 10px rgba(37,99,235,0.08);
        }
        .qr-mockup-pattern {
            background-size: 20px 20px !important;
            background-image: linear-gradient(45deg, #eee 25%, transparent 25%, transparent 75%, #eee 75%, #eee), 
                              linear-gradient(45deg, #eee 25%, white 25%, white 75%, #eee 75%, #eee) !important;
            background-position: 0 0, 10px 10px !important;
        }
    </style>
</head>
<body>
<div class="dashboard-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="main-content">

        <!-- Topbar -->
        <div class="dash-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-calendar-plus me-2 text-primary"></i>Book Appointment</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <div class="row justify-content-center">
                <div class="col-lg-7 col-12">
                    <div class="content-card">
                        <div class="content-card-header">
                            <h5><i class="fas fa-stethoscope me-2 text-primary"></i>New Booking Form</h5>
                        </div>
                        <div class="content-card-body p-4">
                            <form method="POST" id="bookingForm">
                                
                                <!-- Step 1: Select Hospital -->
                                <div class="mb-4">
                                    <label class="form-label fw-600">Select Hospital / Chamber *</label>
                                    <select name="hospital_id" id="hospitalSelect" class="form-select" required onchange="hospitalChanged()">
                                        <option value="">-- Choose a location --</option>
                                        <optgroup label="Private Hospitals / Clinics">
                                            <?php 
                                            $privates = $conn->query("SELECT id, name FROM hospitals WHERE ownership='Private' ORDER BY name");
                                            while ($p = $privates->fetch_assoc()):
                                            ?>
                                                <option value="<?= $p['id'] ?>" <?= $prefill_hospital === (int)$p['id'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($p['name']) ?> (Private)
                                                </option>
                                            <?php endwhile; ?>
                                        </optgroup>
                                        <optgroup label="Government Hospitals">
                                            <?php 
                                            $govts = $conn->query("SELECT id, name FROM hospitals WHERE ownership='Government' ORDER BY name");
                                            while ($g = $govts->fetch_assoc()):
                                            ?>
                                                <option value="<?= $g['id'] ?>" <?= $prefill_hospital === (int)$g['id'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($g['name']) ?> (Govt)
                                                </option>
                                            <?php endwhile; ?>
                                        </optgroup>
                                    </select>
                                </div>

                                <!-- Step 2: Select Specialization (dynamic) -->
                                <div class="mb-4">
                                    <label class="form-label fw-600">Select Specialization *</label>
                                    <select name="department_id" id="specializationSelect" class="form-select" required disabled onchange="specializationChanged()">
                                        <option value="">-- Choose a specialization --</option>
                                    </select>
                                </div>

                                <!-- Step 3: Select Doctor (dynamic) -->
                                <div class="mb-4">
                                    <label class="form-label fw-600">Select Doctor *</label>
                                    <select name="doctor_id" id="doctorSelect" class="form-select" required disabled onchange="doctorChanged()">
                                        <option value="">-- Choose a doctor --</option>
                                    </select>
                                    <small class="text-primary fw-600 mt-2 d-block" id="doctorTimingInfo"></small>
                                </div>

                                <!-- Step 4: Appointment Date -->
                                <div class="mb-4">
                                    <label class="form-label fw-600">Appointment Date *</label>
                                    <input type="date" id="apptDate" name="appointment_date" class="form-control"
                                           min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($prefill_date) ?>" required disabled onchange="loadSlots()">
                                </div>

                                <!-- Step 5: Slots Loaded dynamically -->
                                <div class="mb-4" id="slotsSection" style="display:none;">
                                    <label class="form-label fw-600">Available Time Slots *</label>
                                    <div id="slotsContainer" class="d-flex flex-wrap gap-2 mt-2">
                                        <span class="text-muted">Loading...</span>
                                    </div>
                                    <input type="hidden" name="appointment_time" id="selectedTime" required>
                                </div>

                                <div id="noSlots" class="alert alert-warning d-none" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    No available slots or shifting shifts for selected doctor on this date.
                                </div>

                                <!-- Dynamic Consultation Fee Display -->
                                <div class="mb-4 d-none" id="feeSection">
                                    <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="text-muted small d-block">Consultation Fee</span>
                                            <strong class="text-success fs-5 font-inter" id="feeDisplay">₹0.00</strong>
                                        </div>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill" id="hospitalTypeBadge">Govt Token Fee</span>
                                    </div>
                                </div>

                                <!-- Step 6: Payment Options -->
                                <div class="mb-4 d-none" id="paymentSection">
                                    <label class="form-label fw-600">Select Payment Option *</label>
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <div class="card p-3 h-100 border text-center cursor-pointer payment-option-card active" id="payHospitalCard" onclick="selectPaymentMethod('Pay at Hospital')">
                                                <div class="fs-3 mb-2 text-primary"><i class="fas fa-hospital-user"></i></div>
                                                <h6 class="fw-700 mb-1">Pay at Hospital</h6>
                                                <small class="text-muted text-xs">Pay cash/card directly at the desk counter</small>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="card p-3 h-100 border text-center cursor-pointer payment-option-card" id="payOnlineCard" onclick="selectPaymentMethod('Online UPI Scan')">
                                                <div class="fs-3 mb-2 text-success"><i class="fas fa-qrcode"></i></div>
                                                <h6 class="fw-700 mb-1">Online / UPI (QR Scan)</h6>
                                                <small class="text-muted text-xs">Scan and pay now for instant ticket generation</small>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="payment_method" id="selectedPaymentMethod" value="Pay at Hospital">

                                    <!-- Mock UPI QR scanner display card -->
                                    <div class="mt-4 p-4 rounded-3 border bg-light text-center d-none" id="qrScannerCard">
                                        <div class="mb-3">
                                            <span class="badge bg-success text-white px-3 py-1.5 rounded-pill fw-600 mb-2">Scan & Pay using any UPI App</span>
                                            <h6 class="text-muted small mb-1">Merchant: <strong class="text-dark">MediSlot Healthcare Ltd.</strong></h6>
                                            <h5 class="fw-800 text-dark mb-0">Payable Amount: <span class="text-success" id="qrFeeAmount">₹100.00</span></h5>
                                        </div>
                                        
                                        <!-- Mock QR code container -->
                                        <div class="d-inline-block p-3 bg-white rounded-3 shadow-sm border mb-3">
                                            <!-- Standard modern CSS QR code layout -->
                                            <div class="qr-mockup-pattern" style="width: 160px; height: 160px; background: repeating-linear-gradient(45deg, #000, #000 5px, #fff 5px, #fff 10px); position: relative; border: 3px solid #000; border-radius: 4px;">
                                                <!-- Corners -->
                                                <div style="position: absolute; top:0; left:0; width: 40px; height: 40px; background:#000; border: 5px solid #fff;"></div>
                                                <div style="position: absolute; top:0; right:0; width: 40px; height: 40px; background:#000; border: 5px solid #fff;"></div>
                                                <div style="position: absolute; bottom:0; left:0; width: 40px; height: 40px; background:#000; border: 5px solid #fff;"></div>
                                                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 30px; height: 30px; background: #fff; border-radius: 5px; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(0,0,0,0.2);"><img src="<?= BASE_URL ?>/assets/images/logo.png" alt="Logo" width="24" height="24" class="rounded-circle" style="object-fit: cover;"></div>
                                            </div>
                                        </div>

                                        <div class="text-muted small mb-3">
                                            <p class="mb-1"><i class="fas fa-info-circle me-1 text-primary"></i>Scan QR Code with BHIM, GPay, PhonePe, Paytm, etc.</p>
                                            <span class="text-xs text-secondary">UPI ID: <strong>medislot@upi</strong></span>
                                        </div>

                                        <div class="text-start mx-auto" style="max-width: 320px;">
                                            <label class="form-label small fw-700">Enter UPI Transaction ID / UTR *</label>
                                            <input type="text" name="transaction_id" id="transactionIdInput" class="form-control form-control-sm text-center font-inter" placeholder="12-digit UPI reference number" maxlength="12">
                                            <div class="invalid-feedback text-center mt-1">Please enter a valid 12-digit transaction reference number.</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Symptoms -->
                                <div class="mb-4">
                                    <label class="form-label fw-600">Symptoms / Reason for Visit</label>
                                    <textarea name="symptoms" class="form-control" rows="3" placeholder="Describe your symptoms briefly..."></textarea>
                                </div>

                                <button type="submit" name="book" class="btn btn-primary rounded-pill w-100 py-2.5" id="bookBtn" disabled>
                                    <i class="fas fa-calendar-check me-2"></i>Confirm Booking
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script>
const BASE_URL = '<?= BASE_URL ?>';
const prefillHospital = <?= $prefill_hospital ?>;
const prefillDept     = <?= $prefill_dept ?>;
const prefillDoctor   = <?= $prefill_doctor ?>;
let doctorSchedules   = [];

function hospitalChanged() {
    const hospId = document.getElementById('hospitalSelect').value;
    const specSelect = document.getElementById('specializationSelect');
    const docSelect = document.getElementById('doctorSelect');
    const dateInput = document.getElementById('apptDate');
    
    // Clear and disable downstream fields
    specSelect.innerHTML = '<option value="">-- Choose a specialization --</option>';
    specSelect.disabled = true;
    docSelect.innerHTML = '<option value="">-- Choose a doctor --</option>';
    docSelect.disabled = true;
    document.getElementById('doctorTimingInfo').textContent = '';
    dateInput.value = '';
    dateInput.disabled = true;
    
    resetSlots();

    if (!hospId) return;

    specSelect.innerHTML = '<option value="">Loading specializations...</option>';

    fetch(`${BASE_URL}/patient/book-appointment.php?ajax_get_specializations=1&hospital_id=${hospId}`)
        .then(r => r.json())
        .then(specs => {
            specSelect.innerHTML = '<option value="">-- Choose a specialization --</option>';
            if (specs.length === 0) {
                specSelect.innerHTML = '<option value="">No specializations active here</option>';
                return;
            }
            specs.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.textContent = s.name;
                specSelect.appendChild(opt);
            });
            specSelect.disabled = false;

            // Handle prefilled value from hospitals details page
            if (prefillDept && Array.from(specSelect.options).some(o => parseInt(o.value) === prefillDept)) {
                specSelect.value = prefillDept;
                specializationChanged();
            }
        })
        .catch(() => {
            specSelect.innerHTML = '<option value="">Error loading specializations</option>';
        });
}

function specializationChanged() {
    const hospId = document.getElementById('hospitalSelect').value;
    const deptId = document.getElementById('specializationSelect').value;
    const docSelect = document.getElementById('doctorSelect');
    const dateInput = document.getElementById('apptDate');

    docSelect.innerHTML = '<option value="">-- Choose a doctor --</option>';
    docSelect.disabled = true;
    document.getElementById('doctorTimingInfo').textContent = '';
    dateInput.value = '';
    dateInput.disabled = true;
    
    resetSlots();

    if (!hospId || !deptId) return;

    docSelect.innerHTML = '<option value="">Loading doctors...</option>';

    fetch(`${BASE_URL}/patient/book-appointment.php?ajax_get_doctors=1&hospital_id=${hospId}&dept_id=${deptId}`)
        .then(r => r.json())
        .then(docs => {
            docSelect.innerHTML = '<option value="">-- Choose a doctor --</option>';
            if (docs.length === 0) {
                docSelect.innerHTML = '<option value="">No doctors active in this specialty</option>';
                return;
            }
            docs.forEach(d => {
                const opt = document.createElement('option');
                opt.value = d.id;
                opt.textContent = d.name;
                docSelect.appendChild(opt);
            });
            docSelect.disabled = false;

            // Handle prefilled doctor
            if (prefillDoctor && Array.from(docSelect.options).some(o => parseInt(o.value) === prefillDoctor)) {
                docSelect.value = prefillDoctor;
                doctorChanged();
            }
        })
        .catch(() => {
            docSelect.innerHTML = '<option value="">Error loading doctors</option>';
        });
}

function doctorChanged() {
    const hospId = document.getElementById('hospitalSelect').value;
    const docId = document.getElementById('doctorSelect').value;
    const dateInput = document.getElementById('apptDate');
    const timingInfo = document.getElementById('doctorTimingInfo');

    timingInfo.textContent = '';
    dateInput.disabled = true;
    
    resetSlots();

    if (!hospId || !docId) return;

    timingInfo.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Loading schedule...';

    fetch(`${BASE_URL}/patient/book-appointment.php?ajax_get_doctor_days=1&hospital_id=${hospId}&doctor_id=${docId}`)
        .then(r => r.json())
        .then(scheds => {
            doctorSchedules = scheds;
            if (scheds.length === 0) {
                timingInfo.innerHTML = '<span class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i>No scheduled timings found</span>';
                return;
            }
            
            let html = '<i class="fas fa-calendar-alt me-1"></i> Doctor shift timings at this facility:<br>';
            scheds.forEach(s => {
                html += `<span class="badge bg-light text-dark border me-1 mt-1 font-inter">${s.day} (${s.start_time} - ${s.end_time})</span> `;
            });
            timingInfo.innerHTML = html;
            dateInput.disabled = false;

            // If we have a prefilled date, trigger slot checking
            if (dateInput.value) {
                loadSlots();
            }
        })
        .catch(() => {
            timingInfo.textContent = 'Error loading schedules';
        });
}

function resetSlots() {
    document.getElementById('slotsSection').style.display = 'none';
    document.getElementById('noSlots').classList.add('d-none');
    document.getElementById('selectedTime').value = '';
    document.getElementById('bookBtn').disabled = true;
    document.getElementById('feeSection').classList.add('d-none');
    document.getElementById('paymentSection').classList.add('d-none');
}

function loadSlots() {
    const hospId = document.getElementById('hospitalSelect').value;
    const docId = document.getElementById('doctorSelect').value;
    const date  = document.getElementById('apptDate').value;
    
    if (!docId || !date || !hospId) {
        resetSlots();
        return;
    }

    // Determine selected day of the week
    const [year, month, day] = date.split('-').map(Number);
    const dateObj = new Date(year, month - 1, day);
    const daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    const selectedDayName = daysOfWeek[dateObj.getDay()];

    // Find fee from active schedules
    const activeSchedule = doctorSchedules.find(s => s.day === selectedDayName);
    if (activeSchedule) {
        document.getElementById('feeSection').classList.remove('d-none');
        document.getElementById('feeDisplay').textContent = '₹' + parseFloat(activeSchedule.fee).toFixed(2);
        document.getElementById('qrFeeAmount').textContent = '₹' + parseFloat(activeSchedule.fee).toFixed(2);
        
        const isGovt = document.getElementById('hospitalSelect').options[document.getElementById('hospitalSelect').selectedIndex].text.includes('(Govt)');
        const typeBadge = document.getElementById('hospitalTypeBadge');
        if (isGovt) {
            typeBadge.textContent = 'Govt Token Fee';
            typeBadge.className = 'badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill';
        } else {
            typeBadge.textContent = 'Private Specialization Fee';
            typeBadge.className = 'badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 rounded-pill';
        }
        document.getElementById('paymentSection').classList.remove('d-none');
    } else {
        document.getElementById('feeSection').classList.add('d-none');
        document.getElementById('paymentSection').classList.add('d-none');
    }

    const container = document.getElementById('slotsContainer');
    const section   = document.getElementById('slotsSection');
    const noSlots   = document.getElementById('noSlots');

    section.style.display = 'block';
    container.innerHTML   = '<span class="text-muted"><i class="fas fa-spinner fa-spin me-1"></i>Loading slots...</span>';
    noSlots.classList.add('d-none');
    document.getElementById('selectedTime').value = '';
    document.getElementById('bookBtn').disabled = true;

    fetch(`${BASE_URL}/patient/book-appointment.php?ajax_slots=1&doctor_id=${docId}&date=${date}&hospital_id=${hospId}`)
        .then(r => r.json())
        .then(slots => {
            if (slots.length === 0) {
                section.style.display = 'none';
                noSlots.classList.remove('d-none');
                return;
            }
            container.innerHTML = '';
            slots.forEach(slot => {
                const [h, m] = slot.split(':');
                const hNum = parseInt(h);
                const ampm = hNum >= 12 ? 'PM' : 'AM';
                const h12  = hNum % 12 || 12;
                const label = `${h12}:${m} ${ampm}`;

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'btn btn-outline-primary btn-sm rounded-pill slot-btn';
                btn.dataset.time = slot;
                btn.textContent = label;
                btn.onclick = () => selectSlot(btn, slot);
                container.appendChild(btn);
            });
        })
        .catch(() => { container.innerHTML = '<span class="text-danger">Error loading slots.</span>'; });
}

function selectSlot(btn, time) {
    document.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('btn-primary', 'active'));
    btn.classList.remove('btn-outline-primary');
    btn.classList.add('btn-primary', 'active');
    document.getElementById('selectedTime').value = time;
    document.getElementById('bookBtn').disabled = false;
}

function selectPaymentMethod(method) {
    document.getElementById('selectedPaymentMethod').value = method;
    const isHospital = (method === 'Pay at Hospital');
    
    document.getElementById('payHospitalCard').classList.toggle('active', isHospital);
    document.getElementById('payOnlineCard').classList.toggle('active', !isHospital);
    
    const qrCard = document.getElementById('qrScannerCard');
    const transactionInput = document.getElementById('transactionIdInput');
    
    if (isHospital) {
        qrCard.classList.add('d-none');
        transactionInput.required = false;
        transactionInput.value = '';
    } else {
        qrCard.classList.remove('d-none');
        transactionInput.required = true;
    }
}

document.getElementById('bookingForm').addEventListener('submit', function(e) {
    const method = document.getElementById('selectedPaymentMethod').value;
    if (method === 'Online UPI Scan') {
        const transId = document.getElementById('transactionIdInput').value.trim();
        const pattern = /^\d{12}$/;
        if (!pattern.test(transId)) {
            e.preventDefault();
            document.getElementById('transactionIdInput').classList.add('is-invalid');
            return false;
        } else {
            document.getElementById('transactionIdInput').classList.remove('is-invalid');
        }
    }
});

document.addEventListener('DOMContentLoaded', () => {
    // If hospital was prefilled, trigger initial loading
    if (prefillHospital) {
        hospitalChanged();
    }
});
</script>
</body>
</html>
