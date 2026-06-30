<?php
// admin/auth_guard.php — Include at top of every admin page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin','hod','dean'])) {
    header('Location: ../pages/login.php?msg=unauthorized');
    exit;
}
?>
