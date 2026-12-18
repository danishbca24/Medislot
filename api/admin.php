<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
ini_set('display_errors', 0);
mysqli_report(MYSQLI_REPORT_OFF);
header('Content-Type: application/json');
function out($d, $c = 200) { http_response_code($c); echo json_encode($d); exit; }
if (($_SESSION['role'] ?? '') !== 'admin') out(['error' => 'Login required'], 401);
$aid = (int)$_SESSION['admin_id'];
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
    if (!$st->execute()) out(['error' => 'Could not save. Email or name may already exist.'], 409);
}
function p($k) { return htmlspecialchars(trim($_POST[$k] ?? '')); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_SERVER['HTTP_X_APP'] ?? '') !== 'medislot') out(['error' => 'Invalid request'], 403);
    $id = (int)($_POST['id'] ?? 0);
    switch ($_POST['action'] ?? '') {
        case 'status':
            if (in_array($_POST['status'] ?? '', ['approved', 'rejected', 'completed'])) run("UPDATE appointments SET status=? WHERE id=?", 'si', $_POST['status'], $id);
            break;
        case 'doctor':
            $pass = $_POST['password'] ?? '';
            if (!p('name') || !p('email') || !(int)p('department_id') || (!$id && strlen($pass) < 6)) out(['error' => 'Name, email, department and password (6+) are required.'], 422);
            $vals = [(int)p('department_id'), p('name'), p('email'), p('phone'), p('specialization'), p('qualification'), (int)p('experience'), (float)p('fee'), p('bio'), p('status') === 'inactive' ? 'inactive' : 'active'];
            if ($id) {
                run("UPDATE doctors SET department_id=?, name=?, email=?, phone=?, specialization=?, qualification=?, experience=?, fee=?, bio=?, status=? WHERE id=?", 'isssssidssi', ...[...$vals, $id]);
                if ($pass) run("UPDATE doctors SET password=? WHERE id=?", 'si', hashPassword($pass), $id);
            } else {
                run("INSERT INTO doctors (department_id, name, email, phone, specialization, qualification, experience, fee, bio, status, password) VALUES (?,?,?,?,?,?,?,?,?,?,?)", 'isssssidsss', ...[...$vals, hashPassword($pass)]);
                $id = $conn->insert_id;
            }
            if (!empty($_FILES['image']['name'])) {
                $file = uploadImage($_FILES['image'], '../' . UPLOAD_DOCTOR);
                if (!$file || !getimagesize('../' . UPLOAD_DOCTOR . $file)) out(['error' => 'Saved, but the image is invalid (max 2MB).'], 422);
                run("UPDATE doctors SET image=? WHERE id=?", 'si', $file, $id);
            }
            break;
        case 'department':
            if (!p('name')) out(['error' => 'Name is required.'], 422);
            if ($id) run("UPDATE departments SET name=?, description=? WHERE id=?", 'ssi', p('name'), p('description'), $id);
            else run("INSERT INTO departments (name, description) VALUES (?,?)", 'ss', p('name'), p('description'));
            break;
        case 'delete':
            $table = ['doctors' => 'doctors', 'patients' => 'patients', 'departments' => 'departments'][$_POST['table'] ?? ''] ?? null;
            if ($table) $conn->query("DELETE FROM $table WHERE id=$id");
            break;
        case 'profile':
            if (!p('name') || !p('email')) out(['error' => 'Name and email are required.'], 422);
            run("UPDATE admins SET name=?, email=?, phone=? WHERE id=?", 'sssi', p('name'), p('email'), p('phone'), $aid);
            break;
        case 'password':
            $hash = $conn->query("SELECT password FROM admins WHERE id=$aid")->fetch_assoc()['password'];
            $new = $_POST['new_password'] ?? '';
            if (!verifyPassword($_POST['current_password'] ?? '', $hash) || strlen($new) < 6 || $new !== ($_POST['confirm_password'] ?? ''))
                out(['error' => 'Check current password; new passwords must match (6+ characters).'], 422);
            run("UPDATE admins SET password=? WHERE id=?", 'si', hashPassword($new), $aid);
            break;
        default:
            out(['error' => 'Unknown action'], 404);
    }
    out(['ok' => true]);
}
out([
    'profile' => rows("SELECT name, email, phone FROM admins WHERE id=$aid")[0],
    'doctors' => rows("SELECT d.id, d.department_id, d.name, d.email, d.phone, d.specialization, d.qualification, d.experience, d.fee, d.bio, d.status, dp.name department FROM doctors d JOIN departments dp ON dp.id=d.department_id ORDER BY d.name"),
    'patients' => rows("SELECT id, name, email, phone, gender, blood_group FROM patients ORDER BY id DESC"),
    'departments' => rows("SELECT id, name, description FROM departments ORDER BY name"),
    'appointments' => rows("SELECT a.id, a.appointment_date, a.appointment_time, a.status, a.created_at, pt.name patient, d.name doctor FROM appointments a JOIN patients pt ON pt.id=a.patient_id JOIN doctors d ON d.id=a.doctor_id ORDER BY a.appointment_date DESC"),
    'feedback' => rows("SELECT f.id, f.rating, f.message, pt.name patient, d.name doctor FROM feedback f JOIN patients pt ON pt.id=f.patient_id JOIN doctors d ON d.id=f.doctor_id ORDER BY f.id DESC"),
]);
