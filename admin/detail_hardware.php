<?php
require_once "../config/middleware_admin.php";
include "../config/koneksi.php";


$id_lab = (int)$_GET['id'];

$lab = mysqli_fetch_assoc(
    mysqli_query($koneksi,"SELECT * FROM lab WHERE id=$id_lab")
);
?>
<!DOCTYPE html>
<html>
<head>
<title>Detail Hardware</title>
<style>
body{font-family:Arial;background:#f1f5f9;padding:30px}
.card{
    background:#fff;
    padding:20px;
    border-radius:8px;
    max-width:700px;
    margin:auto;
}
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}
th{background:#e5e7eb}
a{display:inline-block;margin-top:15px}
</style>
</head>
<body>

<div class="card">
    <h2>Hardware - <?= $lab['nama'] ?></h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Hardware</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
        </tr>
        <?php
        $no=1;
        $q = mysqli_query($koneksi,"SELECT * FROM hardware WHERE id=$id_lab");
        while($h=mysqli_fetch_assoc($q)){
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $h['nama_hardware'] ?></td>
            <td><?= $h['jenis'] ?></td>
            <td><?= $h['jumlah'] ?></td>
            <td><?= $h['kondisi'] ?></td>
        </tr>
        <?php } ?>
    </table>

    <a href="hardware.php">⬅ Kembali</a>
</div>

</body>
</html>
