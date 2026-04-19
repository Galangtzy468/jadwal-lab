<?php
$sessions = ['JADWAL_LAB_ADMIN_SESS', 'JADWAL_LAB_USER_SESS'];
$role = isset($_GET['role']) ? $_GET['role'] : 'user';

foreach ($sessions as $name) {
    if (isset($_COOKIE[$name])) {
        session_name($name);
        session_start();
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();
        session_write_close();
    }
}

if ($role === 'admin') {
    header("Location: admin/login.php");
} else {
    header("Location: user/login.php");
}
exit;
?>
