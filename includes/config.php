<?php
/**
 * config.php - Database Configuration & Common Constants
 * 
 * This file sets up the database connection using mysqli
 * and defines global constants used throughout the project.
 * 
 * HOW TO USE: Include this file at the top of every PHP page.
 * Example: require_once '../includes/config.php';
 */

// ── Error Reporting (disable in production) ──────────────────
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ── Database Credentials ──────────────────────────────────────
define('DB_HOST',     'localhost');    // XAMPP default host
define('DB_USER',     'root');         // XAMPP default user
define('DB_PASS',     '');             // XAMPP default (no password)
define('DB_NAME',     'doctor_system');

// ── Base URL ──────────────────────────────────────────────────
// Dynamically determine the base URL to prevent 404 errors regardless of folder name
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    $script_dir = str_replace('\\', '/', dirname(__DIR__));
    $doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
    
    $relative_path = '';
    if (!empty($doc_root) && strpos($script_dir, $doc_root) === 0) {
        $relative_path = substr($script_dir, strlen($doc_root));
    } else {
        $relative_path = '/' . basename(dirname(__DIR__));
    }
    
    $relative_path = '/' . trim($relative_path, '/');
    if ($relative_path === '/') {
        $relative_path = '';
    }
    
    define('BASE_URL', rtrim($protocol . $host . $relative_path, '/'));
}

// ── Upload Paths ──────────────────────────────────────────────
define('UPLOAD_DOCTOR',       'uploads/doctors/');
define('UPLOAD_PATIENT',      'uploads/patients/');
define('UPLOAD_PRESCRIPTION', 'uploads/prescriptions/');

// ── File Upload Limits ────────────────────────────────────────
define('MAX_FILE_SIZE',   2 * 1024 * 1024);   // 2 MB
define('ALLOWED_IMAGES',  ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('ALLOWED_DOCS',    ['pdf']);

// ── Site Info ─────────────────────────────────────────────────
define('SITE_NAME', 'MediSlot – Online Doctor Appointment System');

// ── Create Database Connection ────────────────────────────────
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die('<div style="font-family:Arial;margin:50px;color:red;">
            <h2>⚠ Database Connection Failed</h2>
            <p>' . $conn->connect_error . '</p>
            <p>Please check your XAMPP MySQL service and database name (<b>' . DB_NAME . '</b>).</p>
         </div>');
}

// Set character encoding to UTF-8
$conn->set_charset('utf8mb4');

// ── Auto-Migrate Database Schema & Seeds ───────────────────────
$chk_ownership = $conn->query("SHOW COLUMNS FROM `hospitals` LIKE 'ownership'");
if ($chk_ownership && $chk_ownership->num_rows === 0) {
    $conn->query("ALTER TABLE `hospitals` ADD COLUMN `ownership` ENUM('Private', 'Government') NOT NULL DEFAULT 'Private'");
    
    // Seed new Government hospitals if not exists
    $conn->query("INSERT INTO `hospitals` (`name`, `address`, `phone`, `type`, `ownership`) VALUES 
        ('AIIMS Government Hospital', 'Ansari Nagar, New Delhi', '011-26588500', 'hospital', 'Government'),
        ('Civil Government Hospital', 'Sector 10, Gandhinagar, Gujarat', '079-23221000', 'hospital', 'Government')
        ON DUPLICATE KEY UPDATE ownership='Government'");
}

$chk_building = $conn->query("SHOW COLUMNS FROM `doctor_locations` LIKE 'building_number'");
if ($chk_building && $chk_building->num_rows === 0) {
    $conn->query("ALTER TABLE `doctor_locations` ADD COLUMN `building_number` VARCHAR(100) DEFAULT 'Main Block'");
    $conn->query("ALTER TABLE `doctor_locations` ADD COLUMN `room_number` VARCHAR(100) DEFAULT 'Room 101'");
}

$chk_loc_fee = $conn->query("SHOW COLUMNS FROM `doctor_locations` LIKE 'fee'");
if ($chk_loc_fee && $chk_loc_fee->num_rows === 0) {
    $conn->query("ALTER TABLE `doctor_locations` ADD COLUMN `fee` DECIMAL(10,2) DEFAULT 0.00");
    
    // Seed location-based fees: Private hospitals get doctor's standard fee, Government get token money (e.g. ₹100.00)
    $conn->query("
        UPDATE doctor_locations dl
        JOIN doctors d ON d.id = dl.doctor_id
        JOIN hospitals h ON h.id = dl.hospital_id
        SET dl.fee = IF(h.ownership = 'Government', 100.00, d.fee)
    ");
}

$chk_pay_method = $conn->query("SHOW COLUMNS FROM `appointments` LIKE 'payment_method'");
if ($chk_pay_method && $chk_pay_method->num_rows === 0) {
    $conn->query("ALTER TABLE `appointments` ADD COLUMN `payment_method` VARCHAR(50) DEFAULT 'Pay at Hospital'");
    $conn->query("ALTER TABLE `appointments` ADD COLUMN `payment_status` VARCHAR(20) DEFAULT 'Pending'");
}

// Seed doctor-location assignments for Government hospitals
$gov_hosp_q = $conn->query("SELECT id FROM hospitals WHERE name='AIIMS Government Hospital' LIMIT 1");
if ($gov_hosp_q && $gov_hosp_q->num_rows > 0) {
    $aiims_id = $gov_hosp_q->fetch_assoc()['id'];
    
    $doc_meena = $conn->query("SELECT id FROM doctors WHERE email='meena@medislot.com' LIMIT 1")->fetch_assoc()['id'] ?? 0;
    if ($doc_meena) {
        $check_meena = $conn->query("SELECT id FROM doctor_locations WHERE doctor_id=$doc_meena AND hospital_id=$aiims_id LIMIT 1");
        if ($check_meena && $check_meena->num_rows === 0) {
            $conn->query("INSERT INTO doctor_locations (doctor_id, hospital_id, day, start_time, end_time, slot_duration, building_number, room_number) VALUES
                ($doc_meena, $aiims_id, 'Monday', '09:00:00', '13:00:00', 30, 'Outpatient Block A', 'OPD Room 201'),
                ($doc_meena, $aiims_id, 'Wednesday', '09:00:00', '13:00:00', 30, 'Outpatient Block A', 'OPD Room 201')");
        }
    }

    $doc_ananya = $conn->query("SELECT id FROM doctors WHERE email='ananya@medislot.com' LIMIT 1")->fetch_assoc()['id'] ?? 0;
    if ($doc_ananya) {
        $check_ananya = $conn->query("SELECT id FROM doctor_locations WHERE doctor_id=$doc_ananya AND hospital_id=$aiims_id LIMIT 1");
        if ($check_ananya && $check_ananya->num_rows === 0) {
            $conn->query("INSERT INTO doctor_locations (doctor_id, hospital_id, day, start_time, end_time, slot_duration, building_number, room_number) VALUES
                ($doc_ananya, $aiims_id, 'Thursday', '09:00:00', '13:00:00', 30, 'Psychiatry Wing B', 'Therapy Room 12')");
        }
    }
}

$civil_hosp_q = $conn->query("SELECT id FROM hospitals WHERE name='Civil Government Hospital' LIMIT 1");
if ($civil_hosp_q && $civil_hosp_q->num_rows > 0) {
    $civil_id = $civil_hosp_q->fetch_assoc()['id'];
    
    $doc_vikram = $conn->query("SELECT id FROM doctors WHERE email='vikram@medislot.com' LIMIT 1")->fetch_assoc()['id'] ?? 0;
    if ($doc_vikram) {
        $check_vikram = $conn->query("SELECT id FROM doctor_locations WHERE doctor_id=$doc_vikram AND hospital_id=$civil_id LIMIT 1");
        if ($check_vikram && $check_vikram->num_rows === 0) {
            $conn->query("INSERT INTO doctor_locations (doctor_id, hospital_id, day, start_time, end_time, slot_duration, building_number, room_number) VALUES
                ($doc_vikram, $civil_id, 'Tuesday', '10:00:00', '14:00:00', 30, 'ENT & Dental Building', 'Room 305'),
                ($doc_vikram, $civil_id, 'Friday', '10:00:00', '14:00:00', 30, 'ENT & Dental Building', 'Room 305')");
        }
    }

    $doc_sanjay = $conn->query("SELECT id FROM doctors WHERE email='sanjay@medislot.com' LIMIT 1")->fetch_assoc()['id'] ?? 0;
    if ($doc_sanjay) {
        $check_sanjay = $conn->query("SELECT id FROM doctor_locations WHERE doctor_id=$doc_sanjay AND hospital_id=$civil_id LIMIT 1");
        if ($check_sanjay && $check_sanjay->num_rows === 0) {
            $conn->query("INSERT INTO doctor_locations (doctor_id, hospital_id, day, start_time, end_time, slot_duration, building_number, room_number) VALUES
                ($doc_sanjay, $civil_id, 'Thursday', '10:00:00', '15:00:00', 30, 'Surgical OPD Block C', 'Room 104')");
        }
    }
}

/**
 * sanitize() - Removes harmful characters from user input
 * Always use this before inserting into the database.
 * 
 * @param  string $data  Raw user input
 * @return string        Cleaned, safe string
 */
function sanitize($data) {
    global $conn;
    $data = trim($data);                          // Remove leading/trailing spaces
    $data = stripslashes($data);                  // Remove backslashes
    $data = htmlspecialchars($data);              // Convert special characters
    return $conn->real_escape_string($data);      // Escape for SQL
}

/**
 * redirect() - Redirect to a given URL
 * 
 * @param string $url URL to redirect to
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * flashMessage() - Store a one-time flash message in session
 * 
 * @param string $type    'success' | 'danger' | 'warning' | 'info'
 * @param string $message Message text
 */
function flashMessage($type, $message) {
    $_SESSION['flash_type']    = $type;
    $_SESSION['flash_message'] = $message;
}

/**
 * showFlash() - Display the stored flash message and clear it
 * Call this inside pages where you want messages to appear.
 */
function showFlash() {
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'] ?? 'info';
        $msg  = $_SESSION['flash_message'];
        echo '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
                ' . $msg . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
        // Clear after displaying
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
    }
}

/**
 * timeAgo() - Convert a timestamp to "X minutes ago" format
 * 
 * @param  string $datetime MySQL datetime string
 * @return string           Human-readable time difference
 */
function timeAgo($datetime) {
    $time  = strtotime($datetime);
    $diff  = time() - $time;
    if ($diff < 60)     return 'Just now';
    if ($diff < 3600)   return floor($diff / 60) . ' min ago';
    if ($diff < 86400)  return floor($diff / 3600) . ' hr ago';
    return date('d M Y', $time);
}

/**
 * getDoctorAvatar() - Get doctor profile image URL
 * Uses uploaded image if available, otherwise generates a UI Avatars URL
 * 
 * @param  array  $doctor  Doctor row (needs 'image', 'name', optionally 'gender')
 * @return string          Full URL to avatar image
 */
function getDoctorAvatar($doctor) {
    $image  = $doctor['image'] ?? 'default.png';
    $name   = $doctor['name']  ?? 'Doctor';
    $gender = $doctor['gender'] ?? 'Male';
    
    // If doctor has a real uploaded image
    if ($image && $image !== 'default.png' && file_exists(dirname(__DIR__) . '/' . UPLOAD_DOCTOR . $image)) {
        return BASE_URL . '/' . UPLOAD_DOCTOR . $image;
    }
    
    // Generate UI Avatars URL with gender-based colors
    $bg = ($gender === 'Female') ? 'e91e8c' : '2563eb';  // pink for female, blue for male
    $encodedName = urlencode($name);
    return "https://ui-avatars.com/api/?name={$encodedName}&background={$bg}&color=fff&size=200&font-size=0.4&bold=true&rounded=true";
}

/**
 * getUserAvatar() - Get any user profile image URL (patient/admin)
 * 
 * @param  string $image   Image filename from DB
 * @param  string $name    User's name for fallback avatar
 * @param  string $folder  Upload subfolder (e.g. 'uploads/patients/')
 * @return string          Full URL to avatar image
 */
function getUserAvatar($image, $name = 'User', $folder = 'uploads/patients/') {
    if ($image && $image !== 'default.png' && file_exists(dirname(__DIR__) . '/' . $folder . $image)) {
        return BASE_URL . '/' . $folder . $image;
    }
    $encodedName = urlencode($name);
    return "https://ui-avatars.com/api/?name={$encodedName}&background=10b981&color=fff&size=200&font-size=0.4&bold=true&rounded=true";
}
