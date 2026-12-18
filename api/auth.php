<?php
// JSON API: login, register, me, logout
require_once '../includes/config.php';
require_once '../includes/auth.php';
ini_set('display_errors', 0);
header('Content-Type: application/json');

function out($data, $code = 200) { http_response_code($code); echo json_encode($data); exit; }

$action = $_GET['action'] ?? '';
if ($action === 'me') out(['role' => isLoggedIn() ? $_SESSION['role'] : null]);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(['error' => 'Method not allowed'], 405);
// JSON only: blocks cross-site form posts
if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') === false) out(['error' => 'Invalid request'], 415);
$in = json_decode(file_get_contents('php://input'), true) ?: [];

if ($action === 'logout') { session_unset(); session_destroy(); out(['ok' => true]); }

$email    = trim($in['email'] ?? '');
$password = $in['password'] ?? '';

if ($action === 'login') {
    $role = $in['role'] ?? '';
    $sql = [
        'admin'   => "SELECT * FROM admins WHERE email=? LIMIT 1",
        'doctor'  => "SELECT * FROM doctors WHERE email=? AND status='active' LIMIT 1",
        'patient' => "SELECT * FROM patients WHERE email=? AND status='active' LIMIT 1",
    ];
    if (!isset($sql[$role]) || !$email || !$password) out(['error' => 'All fields are required.'], 422);
    $st = $conn->prepare($sql[$role]);
    $st->bind_param('s', $email);
    $st->execute();
    $user = $st->get_result()->fetch_assoc();
    if (!$user || !verifyPassword($password, $user['password'])) out(['error' => 'Invalid email or password.'], 401);
    session_regenerate_id(true);
    ['admin' => 'loginAdmin', 'doctor' => 'loginDoctor', 'patient' => 'loginPatient'][$role]($user);
    out(['role' => $role]);
}

if ($action === 'register') {
    $name = trim($in['name'] ?? '');
    if (!$name || !$email || !$password) out(['error' => 'Name, email and password are required.'], 422);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) out(['error' => 'Invalid email address.'], 422);
    if (strlen($password) < 6) out(['error' => 'Password must be at least 6 characters.'], 422);
    if ($password !== ($in['confirm_password'] ?? '')) out(['error' => 'Passwords do not match.'], 422);
    $st = $conn->prepare("SELECT id FROM patients WHERE email=?");
    $st->bind_param('s', $email);
    $st->execute();
    if ($st->get_result()->num_rows) out(['error' => 'Email is already registered.'], 409);
    $hash = hashPassword($password);
    $name = htmlspecialchars($name);            // old PHP pages print it directly
    $phone = htmlspecialchars(trim($in['phone'] ?? ''));
    $gender = ($in['gender'] ?? '') ?: null;
    $dob = ($in['dob'] ?? '') ?: null;
    $st = $conn->prepare("INSERT INTO patients (name,email,password,phone,gender,dob) VALUES (?,?,?,?,?,?)");
    $st->bind_param('ssssss', $name, $email, $hash, $phone, $gender, $dob);
    $st->execute() ? out(['ok' => true]) : out(['error' => 'Registration failed.'], 500);
}
out(['error' => 'Unknown action'], 404);
