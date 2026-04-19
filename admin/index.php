<?php
require_once "../config/middleware_admin.php";
// Koneksi database untuk mengambil data real
include "../config/koneksi.php";
$total_guru = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE role = 'guru'"))['total'];
$total_lab = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM lab"))['total'];
$jadwal_hari_ini = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM jadwal WHERE hari = DAYNAME(CURDATE())"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Jadwal Lab</title>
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

        .logout {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            padding: 10px 24px;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.4);
        }

        /* CONTENT */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .card h3 {
            margin-bottom: 15px;
            color: #1e293b;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card h3 i {
            font-size: 24px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .card p {
            font-size: 36px;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .card .sub-text {
            font-size: 12px;
            color: #64748b;
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Additional Info Section */
        .info-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            margin-top: 30px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .info-section h3 {
            color: #1e293b;
            margin-bottom: 20px;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-section h3 i {
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .jadwal-list {
            list-style: none;
        }

        .jadwal-list li {
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #334155;
        }

        .jadwal-list li i {
            color: #667eea;
            width: 24px;
        }

        .jadwal-list li .time {
            font-weight: 600;
            color: #764ba2;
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

        .card, .header, .info-section {
            animation: fadeInUp 0.6s ease-out;
        }

        .card:nth-child(2) { animation-delay: 0.1s; }
        .card:nth-child(3) { animation-delay: 0.2s; }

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
            
            .card p {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>📋 Jadwal Lab</h2>
    <a href="index.php" class="active">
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
            <i class="fas fa-user-graduate"></i> 
            Selamat Datang, <?= htmlspecialchars($_SESSION['admin_nama']); ?>
        </h1>
        <a href="../logout.php?role=admin" class="logout">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>
    </div>

    <div class="cards">
        <div class="card">
            <h3>
                <i class="fas fa-chalkboard-teacher"></i>
                Total Guru
            </h3>
            <p><?= $total_guru ?></p>
            <div class="sub-text">
                <i class="fas fa-users"></i>
                <span>Guru aktif mengajar</span>
            </div>
        </div>
        <div class="card">
            <h3>
                <i class="fas fa-flask"></i>
                Total Lab
            </h3>
            <p><?= $total_lab ?></p>
            <div class="sub-text">
                <i class="fas fa-building"></i>
                <span>Laboratorium tersedia</span>
            </div>
        </div>
        <div class="card">
            <h3>
                <i class="fas fa-calendar-day"></i>
                Jadwal Hari Ini
            </h3>
            <p><?= $jadwal_hari_ini ?></p>
            <div class="sub-text">
                <i class="fas fa-clock"></i>
                <span>Jadwal aktif hari ini</span>
            </div>
        </div>
    </div>

    <!-- Additional Info Section - Menampilkan jadwal terdekat -->
    <div class="info-section">
        <h3>
            <i class="fas fa-info-circle"></i>
            Informasi Cepat
        </h3>
        <ul class="jadwal-list">
            <li>
                <i class="fas fa-check-circle"></i>
                <span>Sistem booking lab berjalan normal</span>
            </li>
            <li>
                <i class="fas fa-chart-line"></i>
               <span>Total pemakaian lab bulan ini: 
<?= mysqli_fetch_assoc(mysqli_query($koneksi, 
"SELECT COUNT(*) as total FROM jadwal"
))['total'] ?? 0 ?> kali</span>
            </li>
            <li>
                <i class="fas fa-clock"></i>
                <span>Waktu: <?= date('l, d F Y H:i:s') ?></span>
            </li>
        </ul>
    </div>
</div>

</body>
</html>