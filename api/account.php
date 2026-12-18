<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
ini_set('display_errors', 0);
header('Content-Type: application/json');
function out($d, $c = 200) { http_response_code($c); echo json_encode($d); exit; }
if (($_SESSION['role'] ?? '') !== 'patient') out(['error' => 'Login required'], 401);
$pid = (int)$_SESSION['patient_id'];
function rows($sql) {
    global $conn;
    $list = [];
    $res = $conn->query($sql);
    while ($r = $res->fetch_assoc())
        $list[] = array_map(fn($v) => is_string($v) ? html_entity_decode($v, ENT_QUOTES) : $v, $r);
    return $list;
}
function run($sql, $types, ...$args) {
    global $conn;
    $st = $conn->prepare($sql);
    $st->bind_param($types, ...$args);
    return $st->execute();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // custom header cannot be sent by a cross-site form
    if (($_SERVER['HTTP_X_APP'] ?? '') !== 'medislot') out(['error' => 'Invalid request'], 403);
    $action = $_POST['action'] ?? '';
    if ($action === 'profile') {
        $name = htmlspecialchars(trim($_POST['name'] ?? ''));
        if (!$name) out(['error' => 'Name is required.'], 422);
        $v = fn($k) => htmlspecialchars(trim($_POST[$k] ?? '')) ?: null;
        run("UPDATE patients SET name=?, phone=?, dob=?, gender=?, blood_group=?, address=? WHERE id=?", 'ssssssi',
            $name, $v('phone'), $v('dob'), $v('gender'), $v('blood_group'), $v('address'), $pid);
        $_SESSION['patient_name'] = $name;
        if (!empty($_FILES['image']['name'])) {
            $file = uploadImage($_FILES['image'], '../' . UPLOAD_PATIENT);
            if (!$file || !getimagesize('../' . UPLOAD_PATIENT . $file)) out(['error' => 'Invalid image (max 2MB).'], 422);
            run("UPDATE patients SET image=? WHERE id=?", 'si', $file, $pid);
            $_SESSION['patient_image'] = $file;
        }
        out(['message' => 'Profile updated.']);
    }
    if ($action === 'password') {
        $hash = $conn->query("SELECT password FROM patients WHERE id=$pid")->fetch_assoc()['password'];
        $new = $_POST['new_password'] ?? '';
        if (!verifyPassword($_POST['current_password'] ?? '', $hash)) out(['error' => 'Current password is incorrect.'], 422);
        if (strlen($new) < 6 || $new !== ($_POST['confirm_password'] ?? '')) out(['error' => 'New passwords must match and have 6+ characters.'], 422);
        run("UPDATE patients SET password=? WHERE id=?", 'si', hashPassword($new), $pid);
        out(['message' => 'Password changed.']);
    }
    if ($action === 'feedback') {
        $appt = (int)($_POST['appointment_id'] ?? 0);
        $rating = (int)($_POST['rating'] ?? 0);
        $msg = htmlspecialchars(trim($_POST['message'] ?? ''));
        $a = $conn->query("SELECT doctor_id FROM appointments WHERE id=$appt AND patient_id=$pid AND status='completed'")->fetch_assoc();
        if (!$a || $rating < 1 || $rating > 5) out(['error' => 'Select an appointment and rating.'], 422);
        if ($conn->query("SELECT id FROM feedback WHERE appointment_id=$appt")->num_rows) out(['error' => 'Feedback already submitted.'], 409);
        run("INSERT INTO feedback (patient_id, doctor_id, appointment_id, rating, message) VALUES (?,?,?,?,?)", 'iiiis', $pid, $a['doctor_id'], $appt, $rating, $msg);
        out(['message' => 'Thank you for your feedback!']);
    }
    out(['error' => 'Unknown action'], 404);
}

out([
    'profile' => rows("SELECT name, email, phone, dob, gender, blood_group, address FROM patients WHERE id=$pid")[0],
    'prescriptions' => rows("SELECT p.*, d.name doctor_name, a.appointment_date FROM prescriptions p
        JOIN doctors d ON d.id=p.doctor_id JOIN appointments a ON a.id=p.appointment_id WHERE p.patient_id=$pid ORDER BY p.created_at DESC"),
    'eligible' => rows("SELECT a.id, a.appointment_date, d.name doctor_name FROM appointments a JOIN doctors d ON d.id=a.doctor_id
        WHERE a.patient_id=$pid AND a.status='completed' AND a.id NOT IN (SELECT appointment_id FROM feedback WHERE patient_id=$pid)"),
    'feedback' => rows("SELECT f.id, f.rating, f.message, d.name doctor_name FROM feedback f JOIN doctors d ON d.id=f.doctor_id WHERE f.patient_id=$pid ORDER BY f.id DESC"),
]);
