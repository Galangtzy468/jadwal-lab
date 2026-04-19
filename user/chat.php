<?php
require_once "../config/middleware_user.php";
include "../config/koneksi.php";



$id_user = $_SESSION['id'];
$nama = $_SESSION['nama'];
$role = $_SESSION['role'];

/* =========================
   TENTUKAN LAWAN CHAT
========================= */
if($role == "admin"){

    if(!isset($_GET['id_user'])){
        echo "<script>alert('Pilih user dulu dari inbox!'); window.location='admin_chat.php';</script>";
        exit;
    }

    $lawan_id = $_GET['id_user'];

}else{
    // guru → otomatis ke admin
    $admin = mysqli_query($koneksi,"SELECT id FROM users WHERE role='admin' LIMIT 1");
    $a = mysqli_fetch_assoc($admin);
    $lawan_id = $a['id'];
}

/* =========================
   KIRIM PESAN
========================= */
if(isset($_POST['kirim'])){
    $pesan = mysqli_real_escape_string($koneksi,$_POST['pesan']);

    mysqli_query($koneksi,"INSERT INTO chat 
    (pengirim_id,penerima_id,pesan)
    VALUES
    ('$id_user','$lawan_id','$pesan')
    ");

    header("Location: chat.php?id_user=$lawan_id");
    exit;
}

/* =========================
   AMBIL CHAT
========================= */
$chat = mysqli_query($koneksi,"
SELECT * FROM chat
WHERE 
(pengirim_id='$id_user' AND penerima_id='$lawan_id')
OR
(pengirim_id='$lawan_id' AND penerima_id='$id_user')
ORDER BY created_at ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Chat</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-3xl mx-auto mt-10 bg-white shadow rounded">

<div class="p-4 bg-blue-600 text-white font-bold">
Chat
</div>

<!-- CHAT BOX -->
<div class="h-96 overflow-y-scroll p-4 space-y-2">

<?php while($c = mysqli_fetch_assoc($chat)){ ?>

<?php if($c['pengirim_id'] == $id_user){ ?>
<div class="text-right">
    <div class="inline-block bg-blue-500 text-white px-3 py-2 rounded">
        <?= $c['pesan'] ?>
    </div>
</div>
<?php }else{ ?>
<div class="text-left">
    <div class="inline-block bg-gray-300 px-3 py-2 rounded">
        <?= $c['pesan'] ?>
    </div>
</div>
<?php } ?>

<?php } ?>

</div>

<!-- INPUT -->
<form method="POST" class="flex border-t">
<input type="text" name="pesan" placeholder="Tulis pesan..."
class="flex-1 p-3 outline-none" required>

<button name="kirim" class="bg-blue-600 text-white px-6">
Kirim
</button>
</form>

</div>

</body>
</html>