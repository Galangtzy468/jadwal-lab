<?php
session_name('JADWAL_LAB_ADMIN_SESS');
session_start([
    'cookie_path' => '/'
]);
include "../config/koneksi.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $member_id = mysqli_real_escape_string($koneksi, $_POST['member_id']);
    $password  = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE member_id='$member_id' AND role='admin' LIMIT 1");

    if ($query && mysqli_num_rows($query) === 1) {
        $user = mysqli_fetch_assoc($query);
        if (password_verify($password, $user['password'])) {
            $_SESSION['admin_login'] = true;
            $_SESSION['admin_id']    = $user['id'];
            $_SESSION['admin_nama']  = $user['nama'];
            $_SESSION['admin_role']  = $user['role'];

            session_write_close();
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Akun admin tidak ditemukan!";
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Jadwal Lab</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #1e293b;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: #ffffff;
            padding: 30px;
            width: 350px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #1e293b;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border-radius: 5px;
            border: 1px solid #cbd5e1;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #2563eb;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 5px;
            font-weight: bold;
        }
        button:hover {
            background: #1d4ed8;
        }
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login Jadwal Lab</h2>

    <?php if (!empty($error)) : ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <input type="text" name="member_id" placeholder="Member ID" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>
