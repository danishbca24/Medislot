<?php
/**
 * admin/doctors.php - Doctor Management Page
 * Admin can: Add new doctor, Edit existing, Delete, View list
 * Also handles form submission for Add and Edit operations.
 */
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();

$pageTitle = 'Manage Doctors';
$editDoctor = null;
$error = '';

// ── Fetch Departments for dropdown ────────────────────────────
$departments = $conn->query("SELECT * FROM departments ORDER BY name");

// ── Handle DELETE ─────────────────────────────────────────────
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    // Delete doctor's image from upload folder if exists
    $res = $conn->query("SELECT image FROM doctors WHERE id=$delId")->fetch_assoc();
    if ($res && $res['image'] !== 'default.png') {
        @unlink('../' . UPLOAD_DOCTOR . $res['image']);
    }
    $conn->query("DELETE FROM doctors WHERE id=$delId");
    flashMessage('success', 'Doctor deleted successfully.');
    redirect(BASE_URL . '/admin/doctors.php');
}

// ── Handle ADD / EDIT Submission ──────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deptId   = (int)($_POST['department_id'] ?? 0);
    $name     = sanitize($_POST['name']           ?? '');
    $email    = sanitize($_POST['email']          ?? '');
    $phone    = sanitize($_POST['phone']          ?? '');
    $spec     = sanitize($_POST['specialization'] ?? '');
    $qual     = sanitize($_POST['qualification']  ?? '');
    $exp      = (int)($_POST['experience']        ?? 0);
    $fee      = (float)($_POST['fee']             ?? 0);
    $bio      = sanitize($_POST['bio']            ?? '');
    $status   = sanitize($_POST['status']         ?? 'active');
    $editId   = (int)($_POST['edit_id']           ?? 0);
    $password = $_POST['password'] ?? '';
    $image    = 'default.png';

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $uploaded = uploadImage($_FILES['image'], '../' . UPLOAD_DOCTOR);
        if ($uploaded) $image = $uploaded;
        else $error = 'Image upload failed. Use JPG/PNG under 2MB.';
    }

    if (empty($error)) {
        if ($editId > 0) {
            // ── UPDATE Doctor ─────────────────────────────────
            // Fetch old image if no new image uploaded
            if ($image === 'default.png') {
                $old = $conn->query("SELECT image FROM doctors WHERE id=$editId")->fetch_assoc();
                $image = $old['image'] ?? 'default.png';
            }
            $stmt = $conn->prepare(
                "UPDATE doctors SET department_id=?, name=?, email=?, phone=?, specialization=?, 
                 qualification=?, experience=?, fee=?, bio=?, image=?, status=? WHERE id=?"
            );
            $stmt->bind_param('isssssidsssi', $deptId,$name,$email,$phone,$spec,$qual,$exp,$fee,$bio,$image,$status,$editId);

            // If password was entered, update it too
            if (!empty($password) && strlen($password) >= 6) {
                $hash = hashPassword($password);
                $stmt2 = $conn->prepare("UPDATE doctors SET password=? WHERE id=?");
                $stmt2->bind_param('si', $hash, $editId);
                $stmt2->execute(); $stmt2->close();
            }

            if ($stmt->execute()) { flashMessage('success', 'Doctor updated successfully.'); }
            else { $error = 'Update failed: ' . $conn->error; }
            $stmt->close();
        } else {
            // ── INSERT New Doctor ─────────────────────────────
            if (empty($password) || strlen($password) < 6) {
                $error = 'Password must be at least 6 characters for new doctor.';
            } else {
                $hash = hashPassword($password);
                $stmt = $conn->prepare(
                    "INSERT INTO doctors (department_id,name,email,password,phone,specialization,qualification,experience,fee,bio,image,status)
                     VALUES (?,?,?,?,?,?,?,?,?,?,?,?)"
                );
                $stmt->bind_param('issssssidss', $deptId,$name,$email,$hash,$phone,$spec,$qual,$exp,$fee,$bio,$image,$status);
                // (Note: the 'i' for $deptId + 'ss' for status = 12 params, check type string: isssssssidss)
                // Corrected bind: department_id(i), name(s), email(s), password(s), phone(s), spec(s), qual(s), exp(i), fee(d), bio(s), image(s), status(s)
                $stmt->close();
                // Re-prepare with correct types
                $stmt = $conn->prepare(
                    "INSERT INTO doctors (department_id,name,email,password,phone,specialization,qualification,experience,fee,bio,image,status)
                     VALUES (?,?,?,?,?,?,?,?,?,?,?,?)"
                );
                $stmt->bind_param('issssssidss', $deptId,$name,$email,$hash,$phone,$spec,$qual,$exp,$fee,$bio,$image,$status);
                if ($stmt->execute()) { flashMessage('success', 'Doctor added successfully.'); }
                else { $error = 'Insert failed: ' . $conn->error; }
                $stmt->close();
            }
        }
        if (empty($error)) redirect(BASE_URL . '/admin/doctors.php');
    }
}

// ── Load Doctor for Editing ────────────────────────────────────
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editDoctor = $conn->query("SELECT * FROM doctors WHERE id=" . (int)$_GET['edit'])->fetch_assoc();
}

// ── Fetch All Doctors List ─────────────────────────────────────
// Pagination
$perPage    = 10;
$page       = max(1, (int)($_GET['page'] ?? 1));
$offset     = ($page - 1) * $perPage;
$search     = sanitize($_GET['search'] ?? '');
$whereClause = $search ? "WHERE d.name LIKE '%$search%' OR d.email LIKE '%$search%'" : '';

$totalRows  = $conn->query("SELECT COUNT(*) c FROM doctors d $whereClause")->fetch_assoc()['c'];
$totalPages = ceil($totalRows / $perPage);

$doctors = $conn->query("
    SELECT d.*, dep.name AS dept_name 
    FROM doctors d 
    LEFT JOIN departments dep ON dep.id = d.department_id
    $whereClause
    ORDER BY d.created_at DESC
    LIMIT $offset, $perPage
");
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> | MediSlot Admin</title>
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
                <h5 class="mb-0"><i class="fas fa-user-md me-2 text-primary"></i>Manage Doctors</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill" id="themeToggle"><i class="fas fa-moon"></i></button>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </div>

        <div class="p-4">
            <?php showFlash(); ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- Add/Edit Form -->
                <div class="col-lg-4">
                    <div class="content-card">
                        <div class="content-card-header">
                            <h5><i class="fas fa-<?= $editDoctor ? 'edit' : 'plus-circle' ?> me-2 text-primary"></i>
                                <?= $editDoctor ? 'Edit Doctor' : 'Add New Doctor' ?>
                            </h5>
                        </div>
                        <div class="content-card-body">
                            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                <?php if ($editDoctor): ?>
                                    <input type="hidden" name="edit_id" value="<?= $editDoctor['id'] ?>">
                                <?php endif; ?>

                                <!-- Image Upload with Preview -->
                                <?php if ($editDoctor && $editDoctor['image'] !== 'default.png'): ?>
                                    <div class="text-center mb-3">
                                        <img src="<?= BASE_URL . '/' . UPLOAD_DOCTOR . $editDoctor['image'] ?>"
                                             id="imagePreview" class="avatar avatar-lg mb-2">
                                    </div>
                                <?php else: ?>
                                    <div class="text-center mb-3">
                                        <img src="<?= BASE_URL ?>/assets/images/default-avatar.png"
                                             id="imagePreview" class="avatar avatar-lg mb-2">
                                    </div>
                                <?php endif; ?>
                                <div class="mb-3">
                                    <label class="form-label">Profile Photo</label>
                                    <input type="file" name="image" id="profileImage" class="form-control" accept="image/*">
                                    <div class="form-text">JPG/PNG, max 2MB</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Department *</label>
                                    <select name="department_id" class="form-select" required>
                                        <option value="">Select Department</option>
                                        <?php $departments->data_seek(0); while ($d = $departments->fetch_assoc()): ?>
                                            <option value="<?= $d['id'] ?>"
                                                <?= ($editDoctor['department_id'] ?? '') == $d['id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($d['name']) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="name" class="form-control" required
                                           value="<?= htmlspecialchars($editDoctor['name'] ?? '') ?>"
                                           placeholder="Dr. Full Name">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control" required
                                           value="<?= htmlspecialchars($editDoctor['email'] ?? '') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password <?= $editDoctor ? '(leave blank to keep)' : '*' ?></label>
                                    <input type="password" name="password" class="form-control"
                                           <?= !$editDoctor ? 'required' : '' ?> minlength="6"
                                           placeholder="Min. 6 characters">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="phone" class="form-control"
                                           value="<?= htmlspecialchars($editDoctor['phone'] ?? '') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Specialization</label>
                                    <input type="text" name="specialization" class="form-control"
                                           value="<?= htmlspecialchars($editDoctor['specialization'] ?? '') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Qualification</label>
                                    <input type="text" name="qualification" class="form-control"
                                           value="<?= htmlspecialchars($editDoctor['qualification'] ?? '') ?>">
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label">Experience (yrs)</label>
                                        <input type="number" name="experience" class="form-control" min="0"
                                               value="<?= $editDoctor['experience'] ?? 0 ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Fee (₹)</label>
                                        <input type="number" name="fee" class="form-control" min="0" step="0.01"
                                               value="<?= $editDoctor['fee'] ?? 0 ?>">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Bio</label>
                                    <textarea name="bio" class="form-control" rows="3"><?= htmlspecialchars($editDoctor['bio'] ?? '') ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="active"   <?= ($editDoctor['status'] ?? 'active') === 'active'   ? 'selected' : '' ?>>Active</option>
                                        <option value="inactive" <?= ($editDoctor['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary flex-grow-1">
                                        <i class="fas fa-save me-1"></i> <?= $editDoctor ? 'Update' : 'Add Doctor' ?>
                                    </button>
                                    <?php if ($editDoctor): ?>
                                        <a href="<?= BASE_URL ?>/admin/doctors.php" class="btn btn-outline-secondary">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div><!-- /form col -->

                <!-- Doctors List -->
                <div class="col-lg-8">
                    <div class="content-card">
                        <div class="content-card-header">
                            <h5><i class="fas fa-list me-2 text-primary"></i>All Doctors (<?= $totalRows ?>)</h5>
                            <!-- Search -->
                            <form method="GET" class="d-flex gap-2">
                                <input type="text" name="search" class="form-control form-control-sm"
                                       placeholder="Search name / email..."
                                       value="<?= htmlspecialchars($search) ?>" style="max-width:200px;">
                                <button class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
                                <?php if ($search): ?>
                                    <a href="<?= BASE_URL ?>/admin/doctors.php" class="btn btn-outline-secondary btn-sm">Clear</a>
                                <?php endif; ?>
                            </form>
                        </div>
                        <div class="table-wrapper">
                            <table class="table table-hover mb-0" id="dataTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Doctor</th>
                                        <th>Department</th>
                                        <th>Fee</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $sn = $offset + 1; while ($doc = $doctors->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $sn++ ?></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="<?= ($doc['image'] && $doc['image']!=='default.png')
                                                    ? BASE_URL.'/'.UPLOAD_DOCTOR.$doc['image']
                                                    : BASE_URL.'/assets/images/default-avatar.png' ?>"
                                                     class="avatar avatar-sm" alt="">
                                                <div>
                                                    <div class="fw-600 small"><?= htmlspecialchars($doc['name']) ?></div>
                                                    <div class="text-muted" style="font-size:.75rem;"><?= htmlspecialchars($doc['email']) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><small><?= htmlspecialchars($doc['dept_name']) ?></small></td>
                                        <td><small>₹<?= number_format($doc['fee'],0) ?></small></td>
                                        <td>
                                            <span class="badge badge-status <?= $doc['status']==='active' ? 'status-approved' : 'status-cancelled' ?>">
                                                <?= ucfirst($doc['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="?edit=<?= $doc['id'] ?>" class="btn btn-icon btn-outline-primary btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="?delete=<?= $doc['id'] ?>" class="btn btn-icon btn-outline-danger btn-sm ms-1"
                                               data-confirm="Delete Dr. <?= htmlspecialchars($doc['name']) ?>? This cannot be undone." title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                    <?php if ($totalRows === 0): ?>
                                        <tr><td colspan="6" class="text-center text-muted py-4">No doctors found.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- Pagination -->
                        <?php if ($totalPages > 1): ?>
                        <div class="p-3 border-top">
                            <nav><ul class="pagination pagination-sm mb-0">
                                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                                <li class="page-item <?= $p === $page ? 'active' : '' ?>">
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
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
