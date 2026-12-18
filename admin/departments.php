<?php
/**
 * admin/departments.php - Department CRUD
 * Admin can add, edit, delete medical departments/specializations.
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$pageTitle = 'Departments';

// Handle Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $conn->query("DELETE FROM departments WHERE id=" . (int)$_GET['delete']);
    flashMessage('success', 'Department deleted.'); redirect(BASE_URL . '/admin/departments.php');
}

$editDept = null;
$error = '';

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $desc = sanitize($_POST['description'] ?? '');
    $editId = (int)($_POST['edit_id'] ?? 0);

    if (empty($name)) { $error = 'Department name is required.'; }
    else {
        if ($editId > 0) {
            $stmt = $conn->prepare("UPDATE departments SET name=?, description=? WHERE id=?");
            $stmt->bind_param('ssi', $name, $desc, $editId);
        } else {
            $stmt = $conn->prepare("INSERT INTO departments (name, description) VALUES (?,?)");
            $stmt->bind_param('ss', $name, $desc);
        }
        if ($stmt->execute()) { flashMessage('success', $editId ? 'Department updated.' : 'Department added.'); }
        else { $error = 'Operation failed.'; }
        $stmt->close();
        if (empty($error)) redirect(BASE_URL . '/admin/departments.php');
    }
}

if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editDept = $conn->query("SELECT * FROM departments WHERE id=" . (int)$_GET['edit'])->fetch_assoc();
}

$departments = $conn->query("SELECT d.*, COUNT(doc.id) AS doctor_count FROM departments d LEFT JOIN doctors doc ON doc.department_id=d.id GROUP BY d.id ORDER BY d.name");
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
                <h5 class="mb-0"><i class="fas fa-hospital-alt me-2 text-primary"></i>Departments</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>
        <div class="p-4">
            <?php showFlash(); ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <div class="row g-4">
                <!-- Form -->
                <div class="col-lg-4">
                    <div class="content-card">
                        <div class="content-card-header">
                            <h5><i class="fas fa-<?= $editDept ? 'edit' : 'plus' ?> me-2 text-primary"></i><?= $editDept ? 'Edit' : 'Add' ?> Department</h5>
                        </div>
                        <div class="content-card-body">
                            <form method="POST" class="needs-validation" novalidate>
                                <?php if ($editDept): ?><input type="hidden" name="edit_id" value="<?= $editDept['id'] ?>"><?php endif; ?>
                                <div class="mb-3">
                                    <label class="form-label">Department Name *</label>
                                    <input type="text" name="name" class="form-control" required
                                           value="<?= htmlspecialchars($editDept['name'] ?? '') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($editDept['description'] ?? '') ?></textarea>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary flex-grow-1">
                                        <i class="fas fa-save me-1"></i> <?= $editDept ? 'Update' : 'Add' ?>
                                    </button>
                                    <?php if ($editDept): ?>
                                        <a href="departments.php" class="btn btn-outline-secondary"><i class="fas fa-times"></i></a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- List -->
                <div class="col-lg-8">
                    <div class="content-card">
                        <div class="content-card-header">
                            <h5><i class="fas fa-list me-2 text-primary"></i>All Departments</h5>
                        </div>
                        <div class="table-wrapper">
                            <table class="table table-hover mb-0">
                                <thead><tr><th>#</th><th>Name</th><th>Description</th><th>Doctors</th><th>Action</th></tr></thead>
                                <tbody>
                                    <?php $sn=1; while ($dept=$departments->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $sn++ ?></td>
                                        <td class="fw-600"><?= htmlspecialchars($dept['name']) ?></td>
                                        <td><small class="text-muted"><?= htmlspecialchars(substr($dept['description']??'—',0,60)) ?></small></td>
                                        <td><span class="badge bg-primary rounded-pill"><?= $dept['doctor_count'] ?></span></td>
                                        <td>
                                            <a href="?edit=<?= $dept['id'] ?>" class="btn btn-icon btn-outline-primary btn-sm"><i class="fas fa-edit"></i></a>
                                            <a href="?delete=<?= $dept['id'] ?>" class="btn btn-icon btn-outline-danger btn-sm ms-1"
                                               data-confirm="Delete department '<?= htmlspecialchars($dept['name']) ?>'?">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body></html>
