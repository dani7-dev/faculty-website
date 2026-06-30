<?php
// admin/edit_faculty.php
require_once 'auth_guard.php';
require_once '../config/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: faculty.php'); exit; }

// Fetch faculty record
$stmt = mysqli_prepare($conn, "SELECT * FROM faculty WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$f   = mysqli_fetch_assoc($res);
if (!$f) { header('Location: faculty.php'); exit; }

$pageTitle = 'Edit Teacher — FUUAST Admin';
$adminPage = 'faculty';
$errors    = [];
$success   = '';
$dept_res  = mysqli_query($conn, "SELECT name FROM departments ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name'            => trim($_POST['name']             ?? ''),
        'department'      => trim($_POST['department']       ?? ''),
        'designation'     => trim($_POST['designation']      ?? ''),
        'skills'          => trim($_POST['skills']           ?? ''),
        'education'       => trim($_POST['education']        ?? ''),
        'courses'         => trim($_POST['courses']          ?? ''),
        'publications'    => trim($_POST['publications']     ?? ''),
        'avatar_initials' => trim($_POST['avatar_initials']  ?? ''),
        'avatar_color'    => trim($_POST['avatar_color']     ?? '#0f2545'),
    ];

    if (!$data['name'])        $errors['name']       = 'Name is required.';
    if (!$data['department'])  $errors['department'] = 'Department is required.';
    if (!$data['designation']) $errors['designation']= 'Designation is required.';
    if (!$data['avatar_initials']) $data['avatar_initials'] = getInitials($data['name']);

    if (empty($errors)) {
        $upd = mysqli_prepare($conn,
            "UPDATE faculty SET name=?, department=?, designation=?, skills=?, education=?,
             courses=?, publications=?, avatar_initials=?, avatar_color=? WHERE id=?");
        mysqli_stmt_bind_param($upd, 'sssssssssi',
            $data['name'], $data['department'], $data['designation'],
            $data['skills'], $data['education'], $data['courses'],
            $data['publications'], $data['avatar_initials'], $data['avatar_color'], $id);

        if (mysqli_stmt_execute($upd)) {
            $success = 'Teacher updated successfully!';
            $f       = array_merge($f, $data); // Refresh display
        } else {
            $errors['general'] = 'Update failed. Please try again.';
        }
    }
}

include 'includes/admin_header.php';
?>

<div class="page-header">
    <div class="breadcrumb"><a href="dashboard.php">Dashboard</a> › <a href="faculty.php">Teachers</a> › <span>Edit</span></div>
    <h1>Edit Teacher: <?= e($f['name']) ?></h1>
</div>

<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
<?php if (!empty($errors['general'])): ?><div class="alert alert-error"><?= e($errors['general']) ?></div><?php endif; ?>

<div class="panel form-page" style="max-width:760px;">
    <div class="panel-head">
        <span class="panel-title">Edit Details</span>
        <a href="faculty.php" class="btn-cancel">← Back</a>
    </div>
    <div style="padding:24px;">
        <form method="POST" action="" novalidate>

            <div class="form-row">
                <div class="form-ctrl">
                    <label>Full Name *</label>
                    <input type="text" name="name" value="<?= e($f['name']) ?>"
                           class="<?= isset($errors['name']) ? 'error' : '' ?>" required>
                    <?php if (isset($errors['name'])): ?><span class="field-error"><?= e($errors['name']) ?></span><?php endif; ?>
                </div>
                <div class="form-ctrl">
                    <label>Department *</label>
                    <select name="department" required>
                        <option value="">— Select —</option>
                        <?php while ($d = mysqli_fetch_assoc($dept_res)): ?>
                            <option value="<?= e($d['name']) ?>" <?= $f['department'] === $d['name'] ? 'selected' : '' ?>>
                                <?= e($d['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <?php if (isset($errors['department'])): ?><span class="field-error"><?= e($errors['department']) ?></span><?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-ctrl">
                    <label>Designation *</label>
                    <select name="designation" required>
                        <?php foreach (['Lecturer','Assistant Professor','Associate Professor','Professor','Professor / HoD','Dean','Visiting Lecturer'] as $dsg): ?>
                            <option value="<?= $dsg ?>" <?= $f['designation'] === $dsg ? 'selected' : '' ?>><?= $dsg ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-ctrl">
                    <label>Avatar Initials (2 chars)</label>
                    <input type="text" name="avatar_initials"
                           value="<?= e($f['avatar_initials']) ?>"
                           maxlength="3" placeholder="AK">
                </div>
            </div>

            <div class="form-row">
                <div class="form-ctrl">
                    <label>Avatar Color</label>
                    <input type="color" name="avatar_color" value="<?= e($f['avatar_color']) ?>"
                           style="height:42px;padding:4px 8px;cursor:pointer;">
                </div>
            </div>

            <div class="form-row full">
                <div class="form-ctrl">
                    <label>Skills (comma-separated)</label>
                    <input type="text" name="skills" value="<?= e($f['skills']) ?>"
                           placeholder="Python, Machine Learning, MATLAB">
                </div>
            </div>

            <div class="form-row full">
                <div class="form-ctrl">
                    <label>Education (comma-separated)</label>
                    <input type="text" name="education" value="<?= e($f['education']) ?>"
                           placeholder="PhD — NUST 2015, MS — FAST 2010">
                </div>
            </div>

            <div class="form-row full">
                <div class="form-ctrl">
                    <label>Courses Taught (comma-separated)</label>
                    <input type="text" name="courses" value="<?= e($f['courses']) ?>"
                           placeholder="Machine Learning, Data Structures">
                </div>
            </div>

            <div class="form-row full">
                <div class="form-ctrl">
                    <label>Publications (comma-separated)</label>
                    <textarea name="publications" rows="3"><?= e($f['publications'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">💾 Update Teacher</button>
                <a href="faculty.php" class="btn-cancel">Cancel</a>
                <a href="delete_faculty.php?id=<?= $id ?>"
                   class="btn-cancel confirm-del"
                   style="color:var(--danger);border-color:var(--danger);"
                   data-name="<?= e($f['name']) ?>">🗑 Delete</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
