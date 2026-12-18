<?php
/**
 * admin/sidebar.php - Admin Navigation Sidebar
 * Included by all admin panel pages.
 */
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- Sidebar Overlay (mobile backdrop) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">
    <!-- Brand -->
    <div class="sidebar-brand">
        <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="MediSlot Logo" width="28" height="28" class="rounded-circle me-1" style="object-fit: cover;">
        Medi<span style="color:#93c5fd;">Slot</span>
        <span class="badge bg-danger ms-auto" style="font-size:.6rem;">Admin</span>
    </div>

    <!-- Admin Profile Quick Info -->
    <div class="text-center py-3 border-bottom border-white border-opacity-10">
        <img src="<?= getUserAvatar($_SESSION['admin_image'] ?? '', $_SESSION['admin_name'] ?? 'Admin', 'uploads/doctors/') ?>" alt="Admin"
             class="avatar avatar-md mb-2">
        <p class="text-white small fw-600 mb-0"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></p>
        <small class="text-white-50"><?= htmlspecialchars($_SESSION['admin_email'] ?? '') ?></small>
    </div>

    <nav class="sidebar-nav">
        <p class="sidebar-label">Main</p>

        <button type="button" data-href="<?= BASE_URL ?>/admin/" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage === 'index.php' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </button>

        <p class="sidebar-label">Management</p>

        <button type="button" data-href="<?= BASE_URL ?>/admin/doctors.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage === 'doctors.php' ? 'active' : '' ?>">
            <i class="fas fa-user-md"></i> Doctors
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/admin/patients.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage === 'patients.php' ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Patients
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/admin/appointments.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage === 'appointments.php' ? 'active' : '' ?>">
            <i class="fas fa-calendar-check"></i> Appointments
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/admin/departments.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage === 'departments.php' ? 'active' : '' ?>">
            <i class="fas fa-hospital-alt"></i> Departments
        </button>

        <p class="sidebar-label">Reports & More</p>

        <button type="button" data-href="<?= BASE_URL ?>/admin/feedback.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage === 'feedback.php' ? 'active' : '' ?>">
            <i class="fas fa-star"></i> Feedback
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/admin/reports.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage === 'reports.php' ? 'active' : '' ?>">
            <i class="fas fa-chart-bar"></i> Reports
        </button>

        <p class="sidebar-label">Account</p>

        <button type="button" data-href="<?= BASE_URL ?>/admin/profile.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage === 'profile.php' ? 'active' : '' ?>">
            <i class="fas fa-user-cog"></i> My Profile
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/admin/change-password.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage === 'change-password.php' ? 'active' : '' ?>">
            <i class="fas fa-key"></i> Change Password
        </button>

        <div class="mt-3 px-3">
            <button type="button" onclick="window.location.href='<?= BASE_URL ?>/logout.php'" class="btn btn-outline-light btn-sm w-100 rounded-pill">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </button>
        </div>
    </nav>
</aside>
