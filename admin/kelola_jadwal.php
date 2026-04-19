<?php
require_once "../config/middleware_admin.php";
include "../config/koneksi.php";

/* ambil data guru */
$guru = mysqli_query($koneksi,"SELECT * FROM guru");

/* ambil data lab */
$lab = mysqli_query($koneksi,"SELECT * FROM lab");

/* proses simpan */
if(isset($_POST['simpan'])){
    $id_user = $_POST['id_guru']; // Menggunakan guru yang dipilih, bukan admin login
    $mapel = mysqli_real_escape_string($koneksi, $_POST['mata_pelajaran']);
    $hari  = mysqli_real_escape_string($koneksi, $_POST['hari']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $id_lab = mysqli_real_escape_string($koneksi, $_POST['id_lab']);
    $jam_mulai = mysqli_real_escape_string($koneksi, $_POST['jam_mulai']);
    $jam_selesai = mysqli_real_escape_string($koneksi, $_POST['jam_selesai']);
    $tanggal = date('Y-m-d'); // Tambahkan tanggal hari ini

    mysqli_query($koneksi,"INSERT INTO jadwal 
    (mata_pelajaran, id_user, hari, jam_mulai, jam_selesai, kelas, id_lab, tanggal)
    VALUES
    ('$mapel','$id_user','$hari','$jam_mulai','$jam_selesai','$kelas','$id_lab','$tanggal')
    ");
    echo "<script>alert('Jadwal berhasil ditambahkan'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal | Kelola Jadwal Lab</title>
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
            top: 0;
            left: 0;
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
            z-index: 10;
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
            max-width: calc(100% - 280px);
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
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* BACK BUTTON */
        .back-btn {
            background: white;
            color: #1e293b;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1.5px solid #e2e8f0;
        }

        .back-btn:hover {
            background: #f8fafc;
            border-color: #667eea;
            color: #667eea;
            transform: translateX(-5px);
        }

        /* FORM CARD */
        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.4);
            max-width: 800px;
            margin: 0 auto;
        }

        .form-header {
            margin-bottom: 30px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 20px;
        }

        .form-header h2 {
            font-size: 20px;
            color: #1e293b;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-header h2 i {
            color: #667eea;
        }

        .form-header p {
            color: #64748b;
            font-size: 14px;
        }

        /* FORM ELEMENTS */
        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #475569;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group label i {
            color: #667eea;
            font-size: 16px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 18px;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            font-size: 15px;
            color: #1e293b;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* SUBMIT BUTTON */
        .btn-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(102, 126, 234, 0.4);
            filter: brightness(1.1);
        }

        .btn-submit:active {
            transform: translateY(0);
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

        .header, .form-card {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .form-card {
                padding: 25px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
                padding: 20px 10px;
            }
            
            .sidebar h2 {
                display: none;
            }
            
            .sidebar a span {
                display: none;
            }
            
            .sidebar a {
                justify-content: center;
                padding: 12px;
            }
            
            .main {
                padding: 20px;
                max-width: calc(100% - 80px);
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .header h1 {
                font-size: 18px;
            }

            .back-btn span {
                display: none;
            }
            
            .back-btn {
                padding: 10px;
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
    <a href="kelola_jadwal.php" class="active">
        <i class="fas fa-calendar-alt"></i>
        <span>Kelola Jadwal</span>
    </a>
    <a href="kelola_pengajuan.php">
        <i class="fas fa-clipboard-list"></i>
        <span>Kelola Pengajuan</span>
    </a>
    <a href="data_guru.php">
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
            <i class="fas fa-calendar-plus"></i> 
            Tambah Jadwal
        </h1>
        <a href="index.php" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <div class="form-header">
            <h2>
                <i class="fas fa-edit"></i>
                Input Detail Jadwal
            </h2>
            <p>Silakan lengkapi informasi jadwal penggunaan laboratorium di bawah ini.</p>
        </div>
        
        <div class="form-body">
            <form method="POST">
                <div class="form-group">
                    <label>
                        <i class="fas fa-chalkboard-teacher"></i>
                        Guru / Pengajar
                    </label>
                    <select name="id_guru" required>
                        <option value="">-- Pilih Guru --</option>
                        <?php while($g = mysqli_fetch_assoc($guru)){ ?>
                            <option value="<?= $g['id_guru'] ?>">
                                <?= htmlspecialchars($g['nama_guru']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>
                        <i class="fas fa-book"></i>
                        Mata Pelajaran
                    </label>
                    <input type="text" name="mata_pelajaran" placeholder="Contoh: Praktikum Web Development" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>
                            <i class="fas fa-users"></i>
                            Kelas
                        </label>
                        <input type="text" name="kelas" placeholder="Contoh: XII RPL 1" required>
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-calendar-day"></i>
                            Hari
                        </label>
                        <select name="hari" required>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>
                            <i class="fas fa-clock"></i>
                            Jam Mulai
                        </label>
                        <input type="time" name="jam_mulai" required>
                    </div>

                    <div class="form-group">
                        <label>
                            <i class="fas fa-hourglass-end"></i>
                            Jam Selesai
                        </label>
                        <input type="time" name="jam_selesai" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>
                        <i class="fas fa-flask"></i>
                        Lokasi Laboratorium
                    </label>
                    <select name="id_lab" required>
                        <option value="">-- Pilih Laboratorium --</option>
                        <?php while($l = mysqli_fetch_assoc($lab)){ ?>
                            <option value="<?= $l['id'] ?>">
                                <?= htmlspecialchars($l['nama']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <button type="submit" name="simpan" class="btn-submit">
                    <i class="fas fa-save"></i>
                    Publish Jadwal Baru
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>