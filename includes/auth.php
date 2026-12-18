<?php
/**
 * auth.php - Authentication & Authorization Helper
 * 
 * This file handles:
 *  - Session initialization
 *  - Login checks for all roles
 *  - Role-based access control (RBAC)
 * 
 * Include AFTER config.php on every protected page.
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Role Constants ────────────────────────────────────────────
define('ROLE_ADMIN',   'admin');
define('ROLE_DOCTOR',  'doctor');
define('ROLE_PATIENT', 'patient');

// ─────────────────────────────────────────────────────────────
// Auth Guard Functions
// Call these at the top of any protected page.
// ─────────────────────────────────────────────────────────────

/**
 * requireAdmin()
 * Redirects to login page if the current user is not an admin.
 */
function requireAdmin() {
    if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== ROLE_ADMIN) {
        flashMessage('danger', 'Please login as Admin to access that page.');
        redirect(BASE_URL . '/login.php');
    }
}

/**
 * requireDoctor()
 * Redirects to login page if the current user is not a doctor.
 */
function requireDoctor() {
    if (!isset($_SESSION['doctor_id']) || $_SESSION['role'] !== ROLE_DOCTOR) {
        flashMessage('danger', 'Please login as Doctor to access that page.');
        redirect(BASE_URL . '/login.php');
    }
}

/**
 * requirePatient()
 * Redirects to login page if the current user is not a patient.
 */
function requirePatient() {
    if (!isset($_SESSION['patient_id']) || $_SESSION['role'] !== ROLE_PATIENT) {
        flashMessage('danger', 'Please login as Patient to access that page.');
        redirect(BASE_URL . '/login.php');
    }
}

/**
 * isLoggedIn()
 * Returns true if any user (any role) is currently logged in.
 */
function isLoggedIn() {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], [ROLE_ADMIN, ROLE_DOCTOR, ROLE_PATIENT]);
}

/**
 * loginAdmin() - Create admin session after successful login
 * @param array $admin Admin row from database
 */
function loginAdmin($admin) {
    $_SESSION['admin_id']   = $admin['id'];
    $_SESSION['admin_name'] = $admin['name'];
    $_SESSION['admin_email']= $admin['email'];
    $_SESSION['admin_image']= $admin['image'];
    $_SESSION['role']       = ROLE_ADMIN;
}

/**
 * loginDoctor() - Create doctor session after successful login
 * @param array $doctor Doctor row from database
 */
function loginDoctor($doctor) {
    $_SESSION['doctor_id']    = $doctor['id'];
    $_SESSION['doctor_name']  = $doctor['name'];
    $_SESSION['doctor_email'] = $doctor['email'];
    $_SESSION['doctor_image'] = $doctor['image'];
    $_SESSION['doctor_gender'] = $doctor['gender'] ?? 'Male';
    $_SESSION['dept_id']      = $doctor['department_id'];
    $_SESSION['role']         = ROLE_DOCTOR;
}

/**
 * loginPatient() - Create patient session after successful login
 * @param array $patient Patient row from database
 */
function loginPatient($patient) {
    $_SESSION['patient_id']    = $patient['id'];
    $_SESSION['patient_name']  = $patient['name'];
    $_SESSION['patient_email'] = $patient['email'];
    $_SESSION['patient_image'] = $patient['image'];
    $_SESSION['role']          = ROLE_PATIENT;
}

/**
 * logoutUser() - Destroy session and redirect to login
 */
function logoutUser() {
    session_unset();
    session_destroy();
    redirect(BASE_URL . '/login.php');
}

/**
 * hashPassword() - Hash a plain-text password using bcrypt
 * @param  string $password Plain text
 * @return string           Hashed password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * verifyPassword() - Verify plain password against hash
 * @param  string $password Plain text password
 * @param  string $hash     Stored hash from database
 * @return bool
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * uploadImage() - Handle single image file upload
 * 
 * @param  array  $file       $_FILES['field_name']
 * @param  string $destination Upload folder path (relative to root)
 * @return string|false       New filename on success, false on failure
 */
function uploadImage($file, $destination) {
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) return false;

    // Get file extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    // Validate extension
    if (!in_array($ext, ALLOWED_IMAGES)) return false;

    // Validate file size (max 2MB)
    if ($file['size'] > MAX_FILE_SIZE) return false;

    // Generate unique filename to avoid collisions
    $newName = uniqid('img_', true) . '.' . $ext;
    $destPath = $destination . $newName;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destPath)) {
        return $newName;
    }
    return false;
}

/**
 * uploadPDF() - Handle prescription PDF upload
 * 
 * @param  array  $file       $_FILES['field_name']
 * @param  string $destination Upload folder path
 * @return string|false       New filename on success, false on failure
 */
function uploadPDF($file, $destination) {
    if ($file['error'] !== UPLOAD_ERR_OK) return false;
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_DOCS)) return false;
    if ($file['size'] > MAX_FILE_SIZE) return false;
    $newName  = uniqid('rx_', true) . '.pdf';
    $destPath = $destination . $newName;
    if (move_uploaded_file($file['tmp_name'], $destPath)) {
        return $newName;
    }
    return false;
}

/**
 * getProfileImage() - Return image URL or default avatar
 * 
 * @param  string $image    Image filename stored in DB
 * @param  string $folder   Subfolder under BASE_URL
 * @return string           Full URL to image
 */
function getProfileImage($image, $folder = 'uploads/patients/') {
    if ($image && $image !== 'default.png' && file_exists($folder . $image)) {
        return BASE_URL . '/' . $folder . $image;
    }
    return BASE_URL . '/assets/images/default-avatar.png';
}
