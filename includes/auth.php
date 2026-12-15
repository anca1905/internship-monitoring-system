<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkLogin() {
    global $base_url;
    $base = $base_url ?? (function_exists('getBaseUrl') ? getBaseUrl() : '');
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . $base . "/login.php");
        exit;
    }
}

function checkRole($role) {
    global $base_url;
    $base = $base_url ?? (function_exists('getBaseUrl') ? getBaseUrl() : '');
    checkLogin();
    if ($_SESSION['role'] !== $role) {
        // Redirect to their respective dashboard if role doesn't match
        if ($_SESSION['role'] == 'admin') {
            header("Location: " . $base . "/admin/dashboard.php");
        } elseif ($_SESSION['role'] == 'guru') {
            header("Location: " . $base . "/guru/dashboard.php");
        } else {
            header("Location: " . $base . "/siswa/dashboard.php");
        }
        exit;
    }
}
?>
