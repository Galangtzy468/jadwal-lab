<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name('JADWAL_LAB_ADMIN_SESS');
    session_start([
        'cookie_path' => '/'
    ]);
}

if (!isset($_SESSION['admin_login']) || $_SESSION['admin_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
