<?php
// admin/add_faculty.php
require_once 'auth_guard.php';
require_once '../config/db.php';

$pageTitle = 'Add Teacher — FUUAST Admin';
$adminPage = 'add_faculty';

$errors  = [];
$success = '';
$data    = [
    'name'        => '', 'department'  => '',
    'designation' => '', 'skills'      => '',
    'education'   => '', 'courses'     => '',
    'publications'=> '', 'avatar_initials' => '',
    'avatar_color'=> '#0f2545',
];

// Fetch departments for dropdown
$dept_res = mysqli_query($conn, "SELECT name FROM departments ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k => $_) {
        $data[$k] = trim($_POST[$k] ?? '');
    }

    // Validation
    if (!$data['name'])        $errors['name']        = 'Name is required.';
    if (!$data['department'])  $errors['department']  = 'Department is required.';
    if (!$data['designation']) $errors['designation'] = 'Designation is required.';

    // Auto-generate initials if blank
    if (!$data['avatar_initials']) {
        $data['avatar_initials'] = getInitials($data['name']);
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO faculty (name, department, designation, skills, education, courses, publications, avatar_initials, avatar_color)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'sssssssss',
            $data['name'], $data['department'], $data['designation'],
            $data['skills'], $data['education'], $data['courses'],
            $data['publications'], $data['avatar_initials'], $data['avatar_color']);

        if (mysqli_stmt_execute($stmt)) {
            $success = 'Teacher added successfully!';
            $data    = array_fill_keys(array_keys($data), '');
            $data['avatar_color'] = '#0f2545';
        } else {
            $errors['general'] = 'Database error. Please try again.';
        }
    }
}

include 'includes/admin_header.php';
?>

<div class="page-header">
    <div class="breadcrumb"><a href="dashboard.php">Dashboard</a> › <span>Add Teacher</span></div>
    <h1>Add New Teacher</h1>
    <p>Fill in the details below to add a new faculty member.</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>
<?php if (!empty($errors['general'])): ?>
    <div class="alert alert-error"><?= e($errors['general']) ?></div>
<?php endif; ?>

<div class="panel form-page" style="max-width:760px;">
    <div class="panel-head">
        <span class="panel-title">Teacher Details</span>
        <a href="faculty.php" class="btn-cancel">Cancel</a>
    </div>
    <div style="padding:24px;">
        <form method="POST" action="" novalidate>

            <div class="form-row">
                <div class="form-ctrl">
                    <label>Full Name *</label>
                    <input type="text" name="name"
                           value="<?= e($data['name']) ?>"
                           placeholder="Dr. / Mr. / Ms. Full Name"
                           class="<?= isset($errors['name']) ? 'error' : '' ?>"
                           required>
                    <?php if (isset($errors['name'])): ?>
                        <span class="field-error"><?= e($errors['name']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="form-ctrl">
                    <label>Department *</label>
                    <select name="department" class="<?= isset($errors['department']) ? 'error' : '' ?>" required>
                        <option value="">— Select Department —</option>
                        <?php mysqli_data_seek($dept_res, 0); ?>
                        <?php while ($d = mysqli_fetch_assoc($dept_res)): ?>
                            <option value="<?= e($d['name']) ?>"
                                <?= $data['department'] === $d['name'] ? 'selected' : '' ?>>
                                <?= e($d['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <?php if (isset($errors['department'])): ?>
                        <span class="field-error"><?= e($errors['department']) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-ctrl">
                    <label>Designation *</label>
                    <select name="designation" required>
                        <?php
                        $desigs = ['Lecturer','Assistant Professor','Associate Professor','Professor','Professor / HoD','Dean','Visiting Lecturer'];
                        foreach ($desigs as $dsg): ?>
                            <option value="<?= $dsg ?>" <?= $data['designation'] === $dsg ? 'selected' : '' ?>>
                                <?= $dsg ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-ctrl">
                    <label>Avatar Color</label>
                    <input type="color" name="avatar_color" value="<?= e($data['avatar_color']) ?>"
                           style="height:42px;padding:4px 8px;cursor:pointer;">
                    <span class="form-hint">Used for the avatar background.</span>
                </div>
            </div>

            <div class="form-row full">
                <div class="form-ctrl">
                    <label>Skills <span class="form-hint" style="font-weight:normal;">(comma-separated)</span></label>
                    <input type="text" name="skills"
                           value="<?= e($data['skills']) ?>"
                           placeholder="Python, Machine Learning, Data Science, MATLAB">
                </div>
            </div>

            <div class="form-row full">
                <div class="form-ctrl">
                    <label>Education <span class="form-hint" style="font-weight:normal;">(comma-separated — e.g. PhD — NUST 2015, MS — FAST 2010)</span></label>
                    <input type="text" name="education"
                           value="<?= e($data['education']) ?>"
                           placeholder="PhD — NUST 2015, MS — FAST 2010, BS — UET 2008">
                </div>
            </div>

            <div class="form-row full">
                <div class="form-ctrl">
                    <label>Courses Taught <span class="form-hint" style="font-weight:normal;">(comma-separated)</span></label>
                    <input type="text" name="courses"
                           value="<?= e($data['courses']) ?>"
                           placeholder="Machine Learning, Data Structures, Algorithms">
                </div>
            </div>

            <div class="form-row full">
                <div class="form-ctrl">
                    <label>Publications <span class="form-hint" style="font-weight:normal;">(comma-separated)</span></label>
                    <textarea name="publications" rows="3"
                              placeholder="Deep Learning in NLP (2023), CNN for Image Classification (2022)"><?= e($data['publications']) ?></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">💾 Save Teacher</button>
                <a href="faculty.php" class="btn-cancel">Cancel</a>
            </div>

        </form>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
