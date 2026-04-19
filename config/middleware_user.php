<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name('JADWAL_LAB_USER_SESS');
    session_start([
        'cookie_path' => '/'
    ]);
}

if (!isset($_SESSION['user_login'])) {
    header("Location: login.php");
    exit;
}
?>
