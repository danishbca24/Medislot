<?php
/**
 * patient/sidebar.php - Patient Panel Navigation Sidebar
 */
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<aside class="sidebar" id="sidebar" style="background: linear-gradient(180deg, #1e3a5f 0%, #2563eb 100%);">
    <div class="sidebar-brand">
        <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="MediSlot Logo" width="28" height="28" class="rounded-circle me-1" style="object-fit: cover;">
        Medi<span style="color:#93c5fd;">Slot</span>
        <span class="badge bg-info ms-auto" style="font-size:.6rem;">Patient</span>
    </div>
    <div class="text-center py-3 border-bottom border-white border-opacity-10">
        <img src="<?= getUserAvatar($_SESSION['patient_image'] ?? '', $_SESSION['patient_name'] ?? 'Patient') ?>" alt="Patient" class="avatar avatar-md mb-2">
        <p class="text-white small fw-600 mb-0"><?= htmlspecialchars($_SESSION['patient_name'] ?? 'Patient') ?></p>
        <small class="text-white-50"><?= htmlspecialchars($_SESSION['patient_email'] ?? '') ?></small>
    </div>
    <nav class="sidebar-nav">
        <p class="sidebar-label">Main</p>
        <button type="button" data-href="<?= BASE_URL ?>/patient/" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='index.php'?'active':'' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </button>
        <p class="sidebar-label">Appointments</p>
        <button type="button" data-href="<?= BASE_URL ?>/patient/specializations.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='specializations.php'?'active':'' ?>">
            <i class="fas fa-th-list"></i> Specializations
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/patient/hospitals.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='hospitals.php'?'active':'' ?>">
            <i class="fas fa-hospital"></i> Hospitals
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/patient/search-doctor.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='search-doctor.php'?'active':'' ?>">
            <i class="fas fa-search"></i> Find a Doctor
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/patient/book-appointment.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='book-appointment.php'?'active':'' ?>">
            <i class="fas fa-calendar-plus"></i> Book Appointment
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/patient/appointments.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='appointments.php'?'active':'' ?>">
            <i class="fas fa-calendar-check"></i> My Appointments
        </button>
        <p class="sidebar-label">Health</p>
        <button type="button" data-href="<?= BASE_URL ?>/patient/prescriptions.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='prescriptions.php'?'active':'' ?>">
            <i class="fas fa-file-prescription"></i> Prescriptions
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/patient/feedback.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='feedback.php'?'active':'' ?>">
            <i class="fas fa-star"></i> Feedback
        </button>
        <p class="sidebar-label">Account</p>
        <button type="button" data-href="<?= BASE_URL ?>/patient/profile.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='profile.php'?'active':'' ?>">
            <i class="fas fa-user-cog"></i> My Profile
        </button>
        <button type="button" data-href="<?= BASE_URL ?>/patient/change-password.php" onclick="window.location.href=this.dataset.href" class="sidebar-link <?= $currentPage==='change-password.php'?'active':'' ?>">
            <i class="fas fa-key"></i> Change Password
        </button>
        <div class="mt-3 px-3">
            <button type="button" onclick="window.location.href='<?= BASE_URL ?>/logout.php'" class="btn btn-outline-light btn-sm w-100 rounded-pill">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </button>
        </div>
    </nav>
</aside>
