<?php
include "config/koneksi.php";

$nama = "Administrator";
$member_id = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$sql = "INSERT INTO users (nama, member_id, password)
        VALUES ('$nama', '$member_id', '$password')";

if (mysqli_query($koneksi, $sql)) {
    echo "✅ Akun admin BERHASIL dibuat<br>";
    echo "Member ID : admin<br>";
    echo "Password  : admin123<br>";
    echo "<b>HAPUS FILE INI SETELAH SELESAI!</b>";
} else {
    echo "❌ Gagal: " . mysqli_error($koneksi);
}
