<?php
// ============================================================
// config/db.php — Database Connection (mysqli_connect syntax)
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Change to your MySQL username
define('DB_PASS', '');              // Change to your MySQL password
define('DB_NAME', 'faculty_db');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('<div style="font-family:sans-serif;padding:40px;text-align:center;">
        <h2 style="color:#991b1b;">⚠️ Database Connection Failed</h2>
        <p style="color:#6b7280;">Error: ' . mysqli_connect_error() . '</p>
        <p style="color:#6b7280;">Please check your credentials in <code>config/db.php</code></p>
    </div>');
}

mysqli_set_charset($conn, 'utf8mb4');

// Helper: get initials from name
function getInitials($name) {
    $parts = explode(' ', trim($name));
    $init  = '';
    foreach ($parts as $p) {
        $init .= strtoupper(mb_substr($p, 0, 1));
        if (strlen($init) >= 2) break;
    }
    return $init ?: 'FA';
}

// Helper: escape output
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// Helper: comma-string to array
function listItems($str) {
    return array_filter(array_map('trim', explode(',', $str ?? '')));
}
?>
