<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
ini_set('display_errors', 0);
mysqli_report(MYSQLI_REPORT_OFF);
header('Content-Type: application/json');
function out($d, $c = 200) { http_response_code($c); echo json_encode($d); exit; }
if (($_SESSION['role'] ?? '') !== 'doctor') out(['error' => 'Login required'], 401);
$did = (int)$_SESSION['doctor_id'];
function rows($sql) {
    global $conn;
    $list = [];
    $res = $conn->query($sql);
    while ($res && $r = $res->fetch_assoc())
        $list[] = array_map(fn($v) => is_string($v) ? html_entity_decode($v, ENT_QUOTES) : $v, $r);
    return $list;
}
function run($sql, $types, ...$args) {
    global $conn;
    $st = $conn->prepare($sql);
    $st->bind_param($types, ...$args);
    if (!$st->execute()) out(['error' => 'Could not save. Check for duplicate entries.'], 409);
}
function p($k) { return htmlspecialchars(trim($_POST[$k] ?? '')); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_SERVER['HTTP_X_APP'] ?? '') !== 'medislot') out(['error' => 'Invalid request'], 403);
    $id = (int)($_POST['id'] ?? 0);
    switch ($_POST['action'] ?? '') {
        case 'status':
            $s = $_POST['status'] ?? '';
            if (in_array($s, ['approved', 'rejected', 'completed'])) run("UPDATE appointments SET status=? WHERE id=? AND doctor_id=?", 'sii', $s, $id, $did);
            break;
        case 'prescription':
            $a = $conn->query("SELECT patient_id FROM appointments WHERE id=$id AND doctor_id=$did AND status='approved'")->fetch_assoc();
            if (!$a || !p('medicines') || !p('dosage')) out(['error' => 'Appointment, medicines and dosage are required.'], 422);
            $pdf = null;
            if (!empty($_FILES['rx_pdf']['name']) && !($pdf = uploadPDF($_FILES['rx_pdf'], '../' . UPLOAD_PRESCRIPTION)))
                out(['error' => 'Only PDF files up to 2MB allowed.'], 422);
            run("INSERT INTO prescriptions (appointment_id, patient_id, doctor_id, medicines, instructions, diagnosis, file_path) VALUES (?,?,?,?,?,?,?)",
                'iiissss', $id, $a['patient_id'], $did, p('medicines'), p('dosage'), p('notes'), $pdf);
            $conn->query("UPDATE appointments SET status='completed' WHERE id=$id AND doctor_id=$did");
            break;
        case 'add_shift':
            if (!(int)p('hospital_id') || !p('day') || !p('start_time') || !p('end_time') || p('start_time') >= p('end_time') || (int)p('slot_duration') < 5 || (float)p('fee') < 0)
                out(['error' => 'Please check hospital, day, start/end times, slot duration (min 5m), and fee.'], 422);
            run("INSERT INTO doctor_locations (doctor_id, hospital_id, day, start_time, end_time, slot_duration, building_number, room_number, fee, is_available) VALUES (?,?,?,?,?,?,?,?,?,1)",
                'iisssissd', $did, (int)p('hospital_id'), p('day'), p('start_time'), p('end_time'), (int)p('slot_duration'), p('building_number'), p('room_number'), (float)p('fee'));
            break;
        case 'update_shift':
            if (!$id || !p('day') || !p('start_time') || !p('end_time') || p('start_time') >= p('end_time') || (int)p('slot_duration') < 5 || (float)p('fee') < 0)
                out(['error' => 'Please check day, start/end times, slot duration (min 5m), and fee.'], 422);
            $avail = isset($_POST['is_available']) ? (int)$_POST['is_available'] : 1;
            run("UPDATE doctor_locations SET day=?, start_time=?, end_time=?, slot_duration=?, building_number=?, room_number=?, fee=?, is_available=? WHERE id=? AND doctor_id=?",
                'sssisssdii', p('day'), p('start_time'), p('end_time'), (int)p('slot_duration'), p('building_number'), p('room_number'), (float)p('fee'), $avail ? 1 : 0, $id, $did);
            break;
        case 'toggle_shift':
            $conn->query("UPDATE doctor_locations SET is_available=1-is_available WHERE id=$id AND doctor_id=$did");
            break;
        case 'delete_shift':
            $conn->query("DELETE FROM doctor_locations WHERE id=$id AND doctor_id=$did");
            break;
        case 'profile':
            if (!p('name')) out(['error' => 'Name is required.'], 422);
            $current = $conn->query("SELECT image FROM doctors WHERE id=$did")->fetch_assoc();
            $image = $current['image'] ?? 'default.png';
            if (!empty($_FILES['image']['name'])) {
                $file = uploadImage($_FILES['image'], '../' . UPLOAD_DOCTOR);
                if (!$file || !@getimagesize('../' . UPLOAD_DOCTOR . $file)) {
                    if ($file && file_exists('../' . UPLOAD_DOCTOR . $file)) @unlink('../' . UPLOAD_DOCTOR . $file);
                    out(['error' => 'Invalid profile image. Allowed: JPG, PNG, GIF, WEBP up to 2MB.'], 422);
                }
                $image = $file;
            }
            run("UPDATE doctors SET name=?, phone=?, bio=?, experience=?, fee=?, image=? WHERE id=?", 'sssidsi', p('name'), p('phone'), p('bio'), (int)p('experience'), (float)p('fee'), $image, $did);
            $_SESSION['doctor_name'] = p('name');
            $_SESSION['doctor_image'] = $image;
            break;
        case 'password':
            $hash = $conn->query("SELECT password FROM doctors WHERE id=$did")->fetch_assoc()['password'];
            $new = $_POST['new_password'] ?? '';
            if (!verifyPassword($_POST['current_password'] ?? '', $hash) || strlen($new) < 6 || $new !== ($_POST['confirm_password'] ?? ''))
                out(['error' => 'Check current password; new passwords must match (6+ characters).'], 422);
            run("UPDATE doctors SET password=? WHERE id=?", 'si', hashPassword($new), $did);
            break;
        default:
            out(['error' => 'Unknown action'], 404);
    }
    out(['ok' => true]);
}
$profileRows = rows("SELECT d.id, d.name, d.email, d.phone, d.bio, d.experience, d.fee, d.specialization, d.qualification, d.image, d.gender, dep.name AS dept_name FROM doctors d LEFT JOIN departments dep ON dep.id=d.department_id WHERE d.id=$did");
$profile = $profileRows[0] ?? [];
if ($profile) {
    $profile['avatar'] = getDoctorAvatar($profile);
}
$appointments = rows("SELECT a.id, a.appointment_date, a.appointment_time, a.reason, a.status, a.payment_method, a.payment_status,
        pt.id AS patient_id, pt.name AS patient_name, pt.email AS patient_email, pt.phone, pt.gender, pt.blood_group, pt.image AS patient_image,
        h.name AS hospital_name, h.ownership AS hospital_ownership,
        dl.building_number, dl.room_number
    FROM appointments a
    JOIN patients pt ON pt.id=a.patient_id
    LEFT JOIN hospitals h ON h.id=a.hospital_id
    LEFT JOIN doctor_locations dl ON dl.id = (
        SELECT dl2.id FROM doctor_locations dl2
        WHERE dl2.doctor_id=a.doctor_id AND dl2.hospital_id=a.hospital_id AND dl2.day=DAYNAME(a.appointment_date)
        ORDER BY dl2.id ASC LIMIT 1
    )
    WHERE a.doctor_id=$did
    ORDER BY a.appointment_date DESC, a.appointment_time DESC");
foreach ($appointments as &$appt) {
    $appt['patient_avatar'] = getUserAvatar($appt['patient_image'] ?? '', $appt['patient_name'] ?? 'Patient', 'uploads/patients/');
}
unset($appt);

out([
    'today' => date('Y-m-d'),
    'profile' => $profile,
    'appointments' => $appointments,
    'prescriptions' => rows("SELECT r.id, r.appointment_id, r.patient_id, r.medicines, r.instructions, r.diagnosis, r.file_path, r.created_at,
            pt.name AS patient_name, a.appointment_date
        FROM prescriptions r
        JOIN patients pt ON pt.id=r.patient_id
        LEFT JOIN appointments a ON a.id=r.appointment_id
        WHERE r.doctor_id=$did ORDER BY r.id DESC"),
    'shifts' => rows("SELECT l.*, h.name hospital_name, h.ownership AS hospital_ownership FROM doctor_locations l JOIN hospitals h ON h.id=l.hospital_id WHERE l.doctor_id=$did ORDER BY FIELD(l.day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), l.start_time"),
    'hospitals' => rows("SELECT id, name, ownership FROM hospitals ORDER BY name"),
]);
