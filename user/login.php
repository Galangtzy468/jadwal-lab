<?php
session_name('JADWAL_LAB_USER_SESS');
session_start([
    'cookie_path' => '/'
]);
include "../config/koneksi.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $member_id = mysqli_real_escape_string($koneksi, $_POST['member_id']);
    $password  = $_POST['password'];

    // query user
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE member_id='$member_id'");

    if ($query && mysqli_num_rows($query) === 1) {

        $data = mysqli_fetch_assoc($query);

        // verifikasi password
        if (password_verify($password, $data['password'])) {
            
            if ($data['role'] == "admin") {
                // Sesi saat ini adalah USER_SESS, kita perlu pindah ke ADMIN_SESS
                session_destroy();
                session_name('JADWAL_LAB_ADMIN_SESS');
                session_start([
                    'cookie_path' => '/'
                ]);

                // SET SESSION ADMIN
                $_SESSION['admin_login'] = true;
                $_SESSION['admin_id']    = $data['id'];
                $_SESSION['admin_nama']  = $data['nama'];
                $_SESSION['admin_member_id'] = $data['member_id'];
                $_SESSION['admin_role']  = $data['role'];
                
                session_write_close();
                header("Location: ../admin/index.php");
            } else {
                // Tetap di USER_SESS (default)
                // SET SESSION USER
                $_SESSION['user_login'] = true;
                $_SESSION['id']    = $data['id'];
                $_SESSION['nama']  = $data['nama'];
                $_SESSION['role']  = $data['role'];
                
                session_write_close();
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Member ID tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Sistem Lab</title>

<style>
body{
    font-family: Arial;
    background: #f2f2f2;
}

.login-box{
    width:350px;
    margin:120px auto;
    background:white;
    padding:30px;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:4px;
}

button{
    width:100%;
    padding:10px;
    background:#3498db;
    color:white;
    border:none;
    border-radius:4px;
    cursor:pointer;
}

button:hover{
    background:#2980b9;
}

.error{
    color:red;
    text-align:center;
}
</style>

</head>

<body>

<div class="login-box">

<h2>Login Sistem Lab</h2>

<?php if($error){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input type="text" name="member_id" placeholder="Member ID" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

</div>

</body>
</html>