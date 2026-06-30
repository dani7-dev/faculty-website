<?php
// admin/includes/admin_header.php
$pageTitle = $pageTitle ?? 'Admin — FUUAST';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- Admin Top Nav -->
<nav class="nav">
    <div class="nav-brand">🎓 <span>FUUAST</span> Admin</div>
    <div class="nav-right">
        <span style="font-size:12px;color:rgba(255,255,255,.65);">
            <?= e($_SESSION['user_name']) ?> &middot; <?= ucfirst(e($_SESSION['user_role'])) ?>
        </span>
        <a href="../pages/logout.php" class="btn-nav btn-login">Logout</a>
    </div>
</nav>

<div class="admin-wrapper">
<?php include __DIR__ . '/sidebar.php'; ?>
<div class="admin-content">
