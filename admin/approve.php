<?php
require_once "../config/middleware_admin.php";
include "../config/koneksi.php";

$id = intval($_GET['id']);

// 🔍 ambil data pengajuan
$query = mysqli_query($koneksi, "SELECT * FROM pengajuan WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

// ❌ jika data tidak ditemukan
if (!$data) {
    die("Data tidak ditemukan!");
}

// 🔥 INSERT KE JADWAL
$insert = mysqli_query($koneksi, "
INSERT INTO jadwal
(mata_pelajaran, id_user, hari, kelas, id_lab, jam_mulai, jam_selesai, tanggal)
VALUES
(
    '{$data['mata_pelajaran']}',
    '{$data['id_user']}',
    '{$data['hari']}',
    '{$data['kelas']}',
    '{$data['id_lab']}',
    '{$data['jam_mulai']}',
    '{$data['jam_selesai']}',
    '{$data['tanggal']}'
)
");

// ❌ cek jika gagal insert
if (!$insert) {
    die("Gagal insert ke jadwal: " . mysqli_error($koneksi));
}

// ✅ update status jadi approved
mysqli_query($koneksi, "
UPDATE pengajuan SET status='approved' WHERE id='$id'
");

// 🔁 kembali ke admin
session_write_close();
header("Location: kelola_pengajuan.php");
exit;