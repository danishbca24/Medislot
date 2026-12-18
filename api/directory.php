<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
ini_set('display_errors', 0);
header('Content-Type: application/json');
if (($_SESSION['role'] ?? '') !== 'patient') { http_response_code(401); exit('{"error":"Login required"}'); }

function rows($sql) {
    global $conn;
    $out = [];
    $res = $conn->query($sql);
    while ($r = $res->fetch_assoc())
        $out[] = array_map(fn($v) => is_string($v) ? html_entity_decode($v, ENT_QUOTES) : $v, $r);
    return $out;
}
$doctors = rows("SELECT d.id, d.name, d.department_id, d.specialization, d.qualification, d.experience, d.fee, d.image, d.gender,
    dep.name dept_name, (SELECT ROUND(AVG(rating),1) FROM feedback f WHERE f.doctor_id=d.id) rating
    FROM doctors d JOIN departments dep ON dep.id=d.department_id WHERE d.status='active' ORDER BY d.name");
foreach ($doctors as &$d) $d['avatar'] = getDoctorAvatar($d);
echo json_encode([
    'hospitals' => rows("SELECT id, name, address, phone, ownership FROM hospitals ORDER BY name"),
    'departments' => rows("SELECT id, name, description FROM departments ORDER BY name"),
    'doctors' => $doctors,
    'shifts' => rows("SELECT doctor_id, hospital_id, day, start_time, end_time, fee, building_number, room_number FROM doctor_locations WHERE is_available=1"),
]);
