<?php
require_once "../config/middleware_admin.php";
include "../config/koneksi.php";



/* TAMBAH GURU */
if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nip = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    mysqli_query($koneksi,"INSERT INTO guru (nama_guru, nip, jurusan)
    VALUES ('$nama','$nip','$jurusan')");
    
    echo "<script>
    alert('Data guru berhasil ditambahkan');
    window.location='data_guru.php';
    </script>";
}

/* HAPUS */
if(isset($_GET['hapus'])){
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi,"DELETE FROM guru WHERE id_guru=$id");
    
    echo "<script>
    alert('Data guru berhasil dihapus');
    window.location='data_guru.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru | Kelola Guru Lab</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Poppins', 'Arial', sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
        }

        /* Background pattern */
        body::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path fill="rgba(255,255,255,0.05)" d="M10,50 L90,50 M50,10 L50,90" stroke="white" stroke-width="0.5"/><circle cx="50" cy="50" r="40" fill="none" stroke="white" stroke-width="0.5"/></svg>');
            background-size: 30px 30px;
            pointer-events: none;
        }

        /* SIDEBAR */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: white;
            padding: 30px 20px;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 40px;
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar a i {
            width: 24px;
            font-size: 18px;
        }

        .sidebar a:hover {
            background: rgba(99, 102, 241, 0.2);
            color: white;
            transform: translateX(5px);
        }

        .sidebar a.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        /* MAIN */
        .main {
            flex: 1;
            padding: 30px;
            position: relative;
            z-index: 1;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .header h1 {
            font-size: 24px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }

        /* FORM CARD */
        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.3);
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease-out;
        }

        .form-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 20px 30px;
            color: white;
        }

        .form-header h2 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-header p {
            font-size: 13px;
            opacity: 0.9;
        }

        .form-body {
            padding: 25px 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group label i {
            color: #667eea;
            font-size: 16px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        /* TABLE CARD */
        .table-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInUp 0.6s ease-out 0.2s;
        }

        .table-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 20px 30px;
            color: white;
        }

        .table-header h2 {
            font-size: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .table-wrapper {
            overflow-x: auto;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            color: #1e293b;
            padding: 14px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
            font-size: 14px;
        }

        tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }

        .btn-hapus {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }

        .btn-hapus:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.4);
        }

        .empty-data {
            text-align: center;
            padding: 40px;
            color: #94a3b8;
        }

        .empty-data i {
            font-size: 48px;
            margin-bottom: 15px;
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
                padding: 20px 10px;
            }
            
            .sidebar h2 {
                font-size: 14px;
                display: none;
            }
            
            .sidebar a span {
                display: none;
            }
            
            .sidebar a i {
                margin: 0;
                font-size: 20px;
            }
            
            .sidebar a {
                justify-content: center;
                padding: 12px;
            }
            
            .main {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 18px;
            }
            
            .form-body {
                padding: 20px;
            }
            
            .table-wrapper {
                padding: 15px;
            }
            
            th, td {
                padding: 10px 8px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>📋 Jadwal Lab</h2>
    <a href="index.php">
        <i class="fas fa-tachometer-alt"></i>
        <span>Dashboard</span>
    </a>
    <a href="kelola_jadwal.php">
        <i class="fas fa-calendar-alt"></i>
        <span>Kelola Jadwal</span>
    </a>
    <a href="kelola_pengajuan.php">
        <i class="fas fa-clipboard-list"></i>
        <span>Kelola Pengajuan</span>
    </a>
    <a href="data_guru.php" class="active">
        <i class="fas fa-chalkboard-teacher"></i>
        <span>Data Guru</span>
    </a>
    <a href="data_lab.php">
        <i class="fas fa-flask"></i>
        <span>Data Lab</span>
    </a>
    <a href="../logout.php?role=admin">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
    </a>
</div>

<!-- MAIN CONTENT -->
<div class="main">
    <div class="header">
        <h1>
            <i class="fas fa-chalkboard-teacher"></i> 
            Manajemen Data Guru
        </h1>
    </div>

    <!-- Form Tambah Guru -->
    <div class="form-card">
        <div class="form-header">
            <h2>
                <i class="fas fa-user-plus"></i>
                Tambah Guru Baru
            </h2>
            <p>Isi form berikut untuk menambahkan data guru</p>
        </div>
        
        <div class="form-body">
            <form method="POST">
                <div class="form-group">
                    <label>
                        <i class="fas fa-user"></i>
                        Nama Lengkap Guru
                    </label>
                    <input type="text" name="nama" placeholder="Contoh: Dr. Ahmad Fauzi, M.Pd" required>
                </div>

                <div class="form-group">
                    <label>
                        <i class="fas fa-id-card"></i>
                        NIP
                    </label>
                    <input type="text" name="nip" placeholder="Contoh: 198001012010011001" required>
                </div>

                <div class="form-group">
                    <label>
                        <i class="fas fa-graduation-cap"></i>
                        Jurusan / Bidang Studi
                    </label>
                    <input type="text" name="jurusan" placeholder="Contoh: Matematika, Fisika, Biologi" required>
                </div>

                <button type="submit" name="simpan" class="btn-submit">
                    <i class="fas fa-save"></i>
                    Simpan Data Guru
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Data Guru -->
    <div class="table-card">
        <div class="table-header">
            <h2>
                <i class="fas fa-users"></i>
                Daftar Guru
            </h2>
        </div>
        
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Guru</th>
                        <th>NIP</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT * FROM guru ORDER BY id_guru DESC");
                    
                    if(mysqli_num_rows($data) > 0){
                        while($d = mysqli_fetch_assoc($data)){
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 35px; height: 35px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <strong><?= htmlspecialchars($d['nama_guru']) ?></strong>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($d['nip']) ?></td>
                        <td>
                            <span style="background: #e0e7ff; color: #4f46e5; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                <?= htmlspecialchars($d['jurusan']) ?>
                            </span>
                        </td>
                        <td>
                            <a class="btn-hapus" href="?hapus=<?= $d['id_guru'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data guru ini?')">
                                <i class="fas fa-trash-alt"></i>
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                    ?>
                    <tr>
                        <td colspan="5" class="empty-data">
                            <i class="fas fa-user-graduate"></i>
                            <p>Belum ada data guru</p>
                            <p style="font-size: 12px; margin-top: 5px;">Silakan tambahkan guru melalui form di atas</p>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>