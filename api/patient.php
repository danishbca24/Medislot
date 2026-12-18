<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
ini_set('display_errors', 0);
header('Content-Type: application/json');
if (($_SESSION['role'] ?? '') !== 'patient') { http_response_code(401); exit('{"error":"Login required"}'); }
$pid = (int)$_SESSION['patient_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') === false) { http_response_code(415); exit('{}'); }
    $id = (int)(json_decode(file_get_contents('php://input'), true)['cancel'] ?? 0);
    $conn->query("UPDATE appointments SET status='cancelled' WHERE id=$id AND patient_id=$pid AND status='pending'");
}

$res = $conn->query("SELECT a.*, d.name doctor_name, d.specialization, d.image doc_image, d.gender, h.name hospital_name
    FROM appointments a JOIN doctors d ON d.id=a.doctor_id LEFT JOIN hospitals h ON h.id=a.hospital_id
    WHERE a.patient_id=$pid ORDER BY a.appointment_date DESC, a.appointment_time DESC");
$list = [];
while ($r = $res->fetch_assoc()) {
    $r['avatar'] = getDoctorAvatar(['image' => $r['doc_image'], 'name' => $r['doctor_name'], 'gender' => $r['gender']]);
    $list[] = array_map(fn($v) => is_string($v) ? html_entity_decode($v, ENT_QUOTES) : $v, $r);
}
echo json_encode([
    'name' => html_entity_decode($_SESSION['patient_name'], ENT_QUOTES),
    'email' => $_SESSION['patient_email'],
    'today' => date('Y-m-d'),
    'prescriptions' => (int)$conn->query("SELECT COUNT(*) c FROM prescriptions WHERE patient_id=$pid")->fetch_assoc()['c'],
    'appointments' => $list,
]);
