<?php
require_once "../config/middleware_admin.php";
include "../config/koneksi.php";

// Cek login


// Proses simpan
if (isset($_POST['simpan'])) {
    $nama      = htmlspecialchars($_POST['nama']);
    $member_id = htmlspecialchars($_POST['member_id']);
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role      = "guru";

    $query = mysqli_query($koneksi, "
        INSERT INTO users (nama, member_id, password, role, create_at)
        VALUES ('$nama', '$member_id', '$password', '$role', NOW())
    ");

    if ($query) {
        echo "<script>
            alert('Guru berhasil ditambahkan');
            window.location='data_guru.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menambahkan guru');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Guru</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 40px;
        }

        .card {
            max-width: 400px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #cbd5f5;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .back {
            display: block;
            margin-top: 15px;
            text-align: center;
            text-decoration: none;
            color: #2563eb;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Tambah Guru</h2>

    <form method="POST">
        <label>Nama Guru</label>
        <input type="text" name="nama" required>

        <label>Member ID</label>
        <input type="text" name="member_id" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="simpan">Simpan</button>
    </form>

    <a href="guru.php" class="back">← Kembali</a>
</div>

</body>
</html>
