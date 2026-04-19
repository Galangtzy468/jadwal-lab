<?php
require_once "../config/middleware_admin.php";
include "../config/koneksi.php";

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Fasilitas Hardware</title>
<style>
body{
    font-family: Arial, sans-serif;
    background:#f1f5f9;
    margin:0;
}
.container{
    padding:30px;
}
h1{
    text-align:center;
    margin-bottom:25px;
}
.table-box{
    background:#fff;
    border-radius:8px;
    overflow:hidden;
    box-shadow:0 2px 6px rgba(0,0,0,.1);
}
table{
    width:100%;
    border-collapse:collapse;
}
thead{
    background:#2f3640;
    color:#fff;
}
th,td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #eee;
}
tbody tr:hover{
    background:#f8fafc;
}
.btn-detail{
    background:#22c55e;
    color:#fff;
    padding:6px 14px;
    border-radius:6px;
    text-decoration:none;
    font-size:14px;
}
.btn-detail:hover{
    background:#16a34a;
}
</style>
</head>
<body>

<div class="container">
    <h1>Fasilitas Hardware</h1>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lab</th>
                    <th>Id Lab</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            $q = mysqli_query($koneksi,"SELECT * FROM lab ORDER BY id ASC");
            while ($d = mysqli_fetch_assoc($q)) {
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['nama'] ?></td>
                    <td><?= $d['id'] ?></td>
                    <td>
                        <a class="btn-detail" href="detail_hardware.php?id=<?= $d['id'] ?>">
                            Detail
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
