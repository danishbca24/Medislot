<?php
/**
 * doctor/sidebar.php - Doctor Panel Sidebar Navigation
 */
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<aside class="sidebar" id="sidebar" style="background: linear-gradient(180deg, #065f46 0%, #059669 100%);">
    <div class="sidebar-brand">
        <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="MediSlot Logo" width="28" height="28" class="rounded-circle me-1" style="object-fit: cover;">
        Medi<span style="color:#a7f3d0;">Slot</span>
        <span class="badge bg-success ms-auto" style="font-size:.6rem;">Doctor</span>
    </div>
    <div class="text-center py-3 border-bottom border-white border-opacity-10">
        <img src="<?= getDoctorAvatar(['image' => $_SESSION['doctor_image'] ?? '', 'name' => $_SESSION['doctor_name'] ?? '', 'gender' => $_SESSION['doctor_gender'] ?? 'Male']) ?>" alt="Doctor" class="avatar avatar-md mb-2">
        <p class="text-white small fw-600 mb-0"><?= htmlspecialchars($_SESSION['doctor_name'] ?? 'Doctor') ?></p>
        <small class="text-white-50"><?= htmlspecialchars($_SESSION['doctor_email'] ?? '') ?></small>
    </div>
    <nav class="sidebar-nav">
        <p class="sidebar-label">Main</p>
        <button type="button" data-href="<?= BASE_URL ?>/doctor/" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='index.php'?'active':'' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </button>
        <p class="sidebar-label">Appointments</p>
        <button type="button" data-href="<?= BASE_URL ?>/doctor/appointments.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='appointments.php'?'active':'' ?>">
            <i class="fas fa-calendar-check"></i> Appointments
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/doctor/patients.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='patients.php'?'active':'' ?>">
            <i class="fas fa-users"></i> My Patients
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/doctor/prescriptions.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='prescriptions.php'?'active':'' ?>">
            <i class="fas fa-file-prescription"></i> Prescriptions
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/doctor/schedule.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='schedule.php'?'active':'' ?>">
            <i class="fas fa-clock"></i> My Schedule
        </button>
        <p class="sidebar-label">Account</p>
        <button type="button" data-href="<?= BASE_URL ?>/doctor/profile.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='profile.php'?'active':'' ?>">
            <i class="fas fa-user-cog"></i> My Profile
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/doctor/change-password.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='change-password.php'?'active':'' ?>">
            <i class="fas fa-key"></i> Change Password
        </button>
        <div class="mt-3 px-3">
            <button type="button" onclick="window.location.href='<?= BASE_URL ?>/logout.php'" class="btn btn-outline-light btn-sm w-100 rounded-pill">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </button>
        </div>
    </nav>
</aside>
