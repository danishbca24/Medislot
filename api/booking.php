<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
ini_set('display_errors', 0);
mysqli_report(MYSQLI_REPORT_OFF);
header('Content-Type: application/json');
function out($d, $c = 200) { http_response_code($c); echo json_encode($d); exit; }
if (($_SESSION['role'] ?? '') !== 'patient') out(['error' => 'Login required'], 401);
$pid = (int)$_SESSION['patient_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $list = [];
    $res = $conn->query("SELECT id, name, ownership FROM hospitals ORDER BY name");
    while ($r = $res->fetch_assoc()) { $r['name'] = html_entity_decode($r['name'], ENT_QUOTES); $list[] = $r; }
    out($list);
}
if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') === false) out(['error' => 'Invalid request'], 415);
$in = json_decode(file_get_contents('php://input'), true) ?: [];
$doc = (int)($in['doctor_id'] ?? 0);
$hosp = (int)($in['hospital_id'] ?? 0);
$date = $in['appointment_date'] ?? '';
$time = $in['appointment_time'] ?? '';
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !preg_match('/^\d{2}:\d{2}$/', $time) || $date < date('Y-m-d'))
    out(['error' => 'Choose a valid date and time.'], 422);
$day = date('l', strtotime($date));
if (!$conn->query("SELECT id FROM doctor_locations WHERE doctor_id=$doc AND hospital_id=$hosp AND day='$day' AND is_available=1 AND '$time'>=start_time AND '$time'<end_time")->num_rows)
    out(['error' => 'Doctor is not available at this time.'], 422);

$method = ($in['payment_method'] ?? '') === 'Online UPI Scan' ? 'Online UPI Scan' : 'Pay at Hospital';
$reason = htmlspecialchars(trim($in['symptoms'] ?? ''));
$status = 'Pending';
if ($method === 'Online UPI Scan') {   // mock payment, same as original
    $utr = $in['transaction_id'] ?? '';
    if (!preg_match('/^\d{12}$/', $utr)) out(['error' => 'Enter the 12-digit UPI reference number.'], 422);
    $reason .= " [UPI UTR: $utr]";
    $status = 'Paid';
}
$st = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, hospital_id, appointment_date, appointment_time, reason, status, payment_method, payment_status) VALUES (?,?,?,?,?,?,'pending',?,?)");
$st->bind_param('iiisssss', $pid, $doc, $hosp, $date, $time, $reason, $method, $status);
if (!$st->execute()) out(['error' => 'This slot is not available. Please choose another time.'], 409);
out(['ok' => true]);
