<?php
require_once "../config/middleware_admin.php";
include "../config/koneksi.php";



$id_admin = $_SESSION['admin_id'];

/* =========================
   AMBIL USER YANG CHAT
========================= */
$chat_user = mysqli_query($koneksi,"
SELECT DISTINCT users.id, users.nama
FROM users
JOIN chat 
ON (users.id = chat.pengirim_id AND chat.penerima_id = '$id_admin')
OR (users.id = chat.penerima_id AND chat.pengirim_id = '$id_admin')
WHERE users.id != '$id_admin'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Inbox Chat Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-2xl mx-auto mt-10 bg-white shadow rounded p-6">

<h2 class="text-xl font-bold mb-4">Inbox Chat</h2>

<?php if(mysqli_num_rows($chat_user) == 0){ ?>
<p>Belum ada pesan masuk</p>
<?php } ?>

<?php while($u = mysqli_fetch_assoc($chat_user)){ ?>

<a href="chat.php?id_user=<?= $u['id'] ?>" 
class="block p-3 border-b hover:bg-gray-100">

👤 <?= $u['nama'] ?>

</a>

<?php } ?>

</div>

</body>
</html>