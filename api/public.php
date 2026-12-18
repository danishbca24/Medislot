<?php
require_once '../includes/config.php';
ini_set('display_errors', 0);
header('Content-Type: application/json');
function rows($sql) {
    global $conn;
    $list = [];
    $res = $conn->query($sql);
    while ($r = $res->fetch_assoc())
        $list[] = array_map(fn($v) => is_string($v) ? html_entity_decode($v, ENT_QUOTES) : $v, $r);
    return $list;
}
$doctors = rows("SELECT d.id, d.name, d.specialization, d.experience, d.image, d.gender, dep.name dept_name FROM doctors d JOIN departments dep ON dep.id=d.department_id WHERE d.status='active' LIMIT 4");
foreach ($doctors as &$d) $d['avatar'] = getDoctorAvatar($d);
$count = fn($sql) => (int)$conn->query($sql)->fetch_row()[0];
echo json_encode([
    'stats' => [
        'Doctors' => $count("SELECT COUNT(*) FROM doctors WHERE status='active'"),
        'Patients' => $count("SELECT COUNT(*) FROM patients WHERE status='active'"),
        'Appointments' => $count("SELECT COUNT(*) FROM appointments"),
    ],
    'departments' => rows("SELECT id, name FROM departments LIMIT 8"),
    'doctors' => $doctors,
]);
