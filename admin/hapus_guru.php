<?php
require_once "../config/middleware_admin.php";
include "../config/koneksi.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM users WHERE id = '$id'");
header("Location: data_guru.php");
?>