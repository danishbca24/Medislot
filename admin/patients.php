<?php
/**
 * admin/patients.php - View & Manage Patients
 * Admin can view all registered patients.
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$pageTitle = 'Manage Patients';

// ── Handle Delete Patient ─────────────────────────────────────
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $conn->query("DELETE FROM patients WHERE id=" . (int)$_GET['delete']);
    flashMessage('success', 'Patient removed successfully.');
    redirect(BASE_URL . '/admin/patients.php');
}

// Search + Pagination
$search     = sanitize($_GET['search'] ?? '');
$where      = $search ? "WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%'" : '';
$perPage    = 12;
$page       = max(1, (int)($_GET['page'] ?? 1));
$offset     = ($page - 1) * $perPage;
$totalRows  = $conn->query("SELECT COUNT(*) c FROM patients $where")->fetch_assoc()['c'];
$totalPages = ceil($totalRows / $perPage);
$patients   = $conn->query("SELECT * FROM patients $where ORDER BY created_at DESC LIMIT $offset,$perPage");
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= $pageTitle ?> | MediSlot</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="dashboard-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <div class="dash-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <h5 class="mb-0"><i class="fas fa-users me-2 text-primary"></i>Patients</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>
        <div class="p-4">
            <?php showFlash(); ?>
            <div class="content-card">
                <div class="content-card-header">
                    <h5><i class="fas fa-users me-2 text-primary"></i>All Patients (<?= $totalRows ?>)</h5>
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control form-control-sm"
                               placeholder="Search..." value="<?= htmlspecialchars($search) ?>" style="max-width:200px;">
                        <button class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
                        <?php if ($search): ?><a href="patients.php" class="btn btn-outline-secondary btn-sm">Clear</a><?php endif; ?>
                    </form>
                </div>
                <div class="table-wrapper">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr><th>#</th><th>Patient</th><th>Phone</th><th>Gender</th><th>Blood</th><th>DOB</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php $sn=$offset+1; while ($row=$patients->fetch_assoc()): ?>
                            <tr>
                                <td><?= $sn++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= ($row['image']&&$row['image']!=='default.png')
                                            ? BASE_URL.'/'.UPLOAD_PATIENT.$row['image']
                                            : BASE_URL.'/assets/images/default-avatar.png' ?>"
                                             class="avatar avatar-sm" alt="">
                                        <div>
                                            <div class="fw-600 small"><?= htmlspecialchars($row['name']) ?></div>
                                            <div class="text-muted" style="font-size:.75rem;"><?= htmlspecialchars($row['email']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><small><?= htmlspecialchars($row['phone'] ?? '—') ?></small></td>
                                <td><small><?= htmlspecialchars($row['gender'] ?? '—') ?></small></td>
                                <td><small><?= htmlspecialchars($row['blood_group'] ?? '—') ?></small></td>
                                <td><small><?= $row['dob'] ? date('d M Y', strtotime($row['dob'])) : '—' ?></small></td>
                                <td>
                                    <span class="badge badge-status <?= $row['status']==='active'?'status-approved':'status-cancelled' ?>">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-icon btn-outline-danger btn-sm"
                                       data-confirm="Delete patient <?= htmlspecialchars($row['name']) ?>?">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if ($totalRows===0): ?><tr><td colspan="8" class="text-center text-muted py-4">No patients found.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($totalPages>1): ?>
                <div class="p-3 border-top">
                    <nav><ul class="pagination pagination-sm mb-0">
                        <?php for($p=1;$p<=$totalPages;$p++): ?>
                            <li class="page-item <?= $p===$page?'active':'' ?>">
                                <a class="page-link" href="?page=<?= $p ?>&search=<?= urlencode($search) ?>"><?= $p ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul></nav>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body></html>
