<?php
/**
 * doctor/schedule.php - Set Hospital Timings, Sitting spots, and Fees
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireDoctor();

$pageTitle = 'My Sitting Schedules';
$doctor_id = $_SESSION['doctor_id'];

// ── Handle Add New Location/Shift ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_shift'])) {
    $hospital_id = (int)$_POST['hospital_id'];
    $day         = sanitize($_POST['day']);
    $start_time  = sanitize($_POST['start_time']);
    $end_time    = sanitize($_POST['end_time']);
    $slot        = (int)$_POST['slot_duration'];
    $building    = sanitize($_POST['building_number']);
    $room        = sanitize($_POST['room_number']);
    $fee         = (float)$_POST['fee'];

    if ($hospital_id && $day && $start_time && $end_time && $slot > 0) {
        // Prevent duplicate shift for same doctor at same day/time
        $stmt = $conn->prepare("INSERT INTO doctor_locations (doctor_id, hospital_id, day, start_time, end_time, slot_duration, building_number, room_number, fee, is_available) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
        $stmt->bind_param('iisssissd', $doctor_id, $hospital_id, $day, $start_time, $end_time, $slot, $building, $room, $fee);
        if ($stmt->execute()) {
            flashMessage('success', 'New sitting shift added successfully!');
        } else {
            flashMessage('danger', 'Error adding sitting shift. Ensure there are no duplicate entries.');
        }
        $stmt->close();
    } else {
        flashMessage('danger', 'All fields are required.');
    }
    redirect(BASE_URL . '/doctor/schedule.php');
}

// ── Handle Edit Existing Shifts ────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_shift'])) {
    $shift_id = (int)$_POST['shift_id'];
    $day      = sanitize($_POST['day']);
    $start    = sanitize($_POST['start_time']);
    $end      = sanitize($_POST['end_time']);
    $slot     = (int)$_POST['slot_duration'];
    $building = sanitize($_POST['building_number']);
    $room     = sanitize($_POST['room_number']);
    $fee      = (float)$_POST['fee'];
    $is_avail = isset($_POST['is_available']) ? 1 : 0;

    $stmt = $conn->prepare("
        UPDATE doctor_locations 
        SET day=?, start_time=?, end_time=?, slot_duration=?, building_number=?, room_number=?, fee=?, is_available=?
        WHERE id=? AND doctor_id=?
    ");
    $stmt->bind_param('sssisssdii', $day, $start, $end, $slot, $building, $room, $fee, $is_avail, $shift_id, $doctor_id);
    if ($stmt->execute()) {
        flashMessage('success', 'Sitting shift updated successfully!');
    } else {
        flashMessage('danger', 'Error updating shift.');
    }
    $stmt->close();
    redirect(BASE_URL . '/doctor/schedule.php');
}

// ── Handle Delete Shift ───────────────────────────────────────
if (isset($_GET['delete_shift']) && is_numeric($_GET['delete_shift'])) {
    $shift_id = (int)$_GET['delete_shift'];
    $conn->query("DELETE FROM doctor_locations WHERE id=$shift_id AND doctor_id=$doctor_id");
    flashMessage('success', 'Sitting shift deleted.');
    redirect(BASE_URL . '/doctor/schedule.php');
}

// Fetch all doctor locations
$schedules = $conn->query("
    SELECT dl.*, h.name AS hospital_name, h.ownership AS hospital_ownership
    FROM doctor_locations dl
    JOIN hospitals h ON h.id = dl.hospital_id
    WHERE dl.doctor_id = $doctor_id
    ORDER BY FIELD(dl.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), dl.start_time
");

// Fetch all hospitals for assignment dropdown
$hospitals = $conn->query("SELECT id, name, ownership FROM hospitals ORDER BY name");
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
        .location-card {
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: 12px;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-bottom: 1.5rem;
            overflow: hidden;
        }
        .location-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.05);
        }
        .hosp-badge-govt {
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .hosp-badge-private {
            background-color: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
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
                <h5 class="dash-topbar-title mb-0"><i class="fas fa-clock me-2 text-success"></i>My Sitting Schedules &amp; Consultation Fees</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>

            <div class="row g-4">
                <!-- Left: List of Scheduled Sitting slots -->
                <div class="col-lg-8 col-12">
                    <h5 class="fw-700 mb-3"><i class="fas fa-hospital-alt text-success me-2"></i>Active Sitting Locations (<?= $schedules->num_rows ?>)</h5>
                    
                    <?php if ($schedules->num_rows === 0): ?>
                        <div class="content-card p-5 text-center text-muted">
                            <i class="fas fa-calendar-times fa-3x mb-3 opacity-30"></i>
                            <h5>No Schedules Added</h5>
                            <p class="mb-0">Please add your hospital shift schedule using the panel on the right.</p>
                        </div>
                    <?php else: while ($sh = $schedules->fetch_assoc()): ?>
                        <div class="location-card content-card bg-card-bg">
                            <div class="p-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2" style="background:rgba(0,0,0,0.01)">
                                <div>
                                    <h6 class="fw-700 mb-1"><?= htmlspecialchars($sh['hospital_name']) ?></h6>
                                    <span class="badge rounded-pill small px-2.5 <?= $sh['hospital_ownership'] === 'Government' ? 'hosp-badge-govt' : 'hosp-badge-private' ?>">
                                        <?= $sh['hospital_ownership'] ?> Facility
                                    </span>
                                </div>
                                <a href="?delete_shift=<?= $sh['id'] ?>" class="btn btn-outline-danger btn-sm rounded-pill" onclick="return confirm('Delete this shift schedule?')">
                                    <i class="fas fa-trash me-1"></i>Delete Shift
                                </a>
                            </div>
                            
                            <form method="POST" class="p-3">
                                <input type="hidden" name="shift_id" value="<?= $sh['id'] ?>">
                                
                                <div class="row g-3">
                                    <div class="col-md-4 col-sm-6">
                                        <label class="form-label small fw-600">Sitting Day</label>
                                        <select name="day" class="form-select form-select-sm" required>
                                            <?php foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d): ?>
                                                <option <?= $sh['day'] === $d ? 'selected' : '' ?>><?= $d ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <label class="form-label small fw-600">Start Time</label>
                                        <input type="time" name="start_time" class="form-control form-control-sm" value="<?= date('H:i', strtotime($sh['start_time'])) ?>" required>
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <label class="form-label small fw-600">End Time</label>
                                        <input type="time" name="end_time" class="form-control form-control-sm" value="<?= date('H:i', strtotime($sh['end_time'])) ?>" required>
                                    </div>

                                    <div class="col-md-4 col-sm-6">
                                        <label class="form-label small fw-600">Slot Duration (min)</label>
                                        <select name="slot_duration" class="form-select form-select-sm" required>
                                            <?php foreach([15,20,30,45,60] as $dur): ?>
                                                <option value="<?= $dur ?>" <?= (int)$sh['slot_duration'] === $dur ? 'selected' : '' ?>><?= $dur ?> min</option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <label class="form-label small fw-600">Building / Block</label>
                                        <input type="text" name="building_number" class="form-control form-control-sm" value="<?= htmlspecialchars($sh['building_number'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <label class="form-label small fw-600">Room Spot / Number</label>
                                        <input type="text" name="room_number" class="form-control form-control-sm" value="<?= htmlspecialchars($sh['room_number'] ?? '') ?>" required>
                                    </div>

                                    <div class="col-md-6 col-sm-8">
                                        <label class="form-label small fw-600 text-success">Consultation Fee / Token Money (₹)</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">₹</span>
                                            <input type="number" step="0.01" name="fee" class="form-control" value="<?= number_format($sh['fee'], 2, '.', '') ?>" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-4 d-flex align-items-end">
                                        <div class="form-check form-switch mb-1.5">
                                            <input class="form-check-input" type="checkbox" id="avail_<?= $sh['id'] ?>" name="is_available" <?= $sh['is_available'] ? 'checked' : '' ?>>
                                            <label class="form-check-label small fw-600" for="avail_<?= $sh['id'] ?>">Accept Bookings</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3 text-end">
                                    <button type="submit" name="update_shift" class="btn btn-success btn-sm rounded-pill px-3">
                                        <i class="fas fa-check me-1"></i>Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    <?php endwhile; endif; ?>
                </div>

                <!-- Right: Add New Location / Shift Form -->
                <div class="col-lg-4 col-12">
                    <h5 class="fw-700 mb-3"><i class="fas fa-plus text-success me-2"></i>Add Sitting Chamber</h5>
                    <div class="content-card p-4">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-600">Select Hospital *</label>
                                <select name="hospital_id" class="form-select form-select-sm" required>
                                    <option value="">-- Choose Hospital --</option>
                                    <?php while ($h = $hospitals->fetch_assoc()): ?>
                                        <option value="<?= $h['id'] ?>">
                                            <?= htmlspecialchars($h['name']) ?> (<?= $h['ownership'] ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-600">Sitting Day *</label>
                                <select name="day" class="form-select form-select-sm" required>
                                    <option value="">-- Choose Day --</option>
                                    <?php foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d): ?>
                                        <option><?= $d ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-600">Start Time *</label>
                                    <input type="time" name="start_time" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-600">End Time *</label>
                                    <input type="time" name="end_time" class="form-control form-control-sm" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-600">Slot Duration *</label>
                                <select name="slot_duration" class="form-select form-select-sm" required>
                                    <option value="30">30 min (Default)</option>
                                    <option value="15">15 min</option>
                                    <option value="20">20 min</option>
                                    <option value="45">45 min</option>
                                    <option value="60">60 min</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-600">Building / Block *</label>
                                <input type="text" name="building_number" class="form-control form-control-sm" placeholder="e.g. OPD Block B" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-600">Room Spot / Number *</label>
                                <input type="text" name="room_number" class="form-control form-control-sm" placeholder="e.g. Room 204" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-600 text-success">Consultation Fee / Token Money *</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" step="0.01" name="fee" class="form-control" placeholder="e.g. 150.00" required>
                                </div>
                                <small class="text-muted" style="font-size:0.7rem;">Specify the token money (Govt fee should ideally be lower than Private).</small>
                            </div>

                            <button type="submit" name="add_shift" class="btn btn-success rounded-pill w-100 py-2 fw-700">
                                <i class="fas fa-calendar-plus me-1"></i>Add Location Shift
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
