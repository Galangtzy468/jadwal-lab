<?php
require_once "../config/middleware_admin.php";
include "../config/koneksi.php";

// 🔐 CEK ADMIN


// ================= DATA PENGAJUAN =================
$data = mysqli_query($koneksi,"
SELECT 
pengajuan.*,
users.nama,
lab.nama AS nama_lab
FROM pengajuan
LEFT JOIN users ON pengajuan.id_user = users.id
LEFT JOIN lab ON pengajuan.id_lab = lab.id
ORDER BY pengajuan.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengajuan | Jadwal Lab</title>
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

        /* TABLE STYLES */
        .table-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInUp 0.6s ease-out;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 16px;
            overflow: hidden;
        }

        th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px 12px;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
            color: #1e293b;
            font-size: 14px;
        }

        tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }

        /* Status Badges */
        .pending {
            background: #f59e0b;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .approved {
            background: #10b981;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .rejected {
            background: #ef4444;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        /* Action Buttons */
        .btn-approve {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 6px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin: 0 4px;
            transition: all 0.3s ease;
        }

        .btn-reject {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            padding: 6px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin: 0 4px;
            transition: all 0.3s ease;
        }

        .btn-approve:hover, .btn-reject:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .no-action {
            color: #94a3b8;
            font-size: 13px;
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

        .table-container {
            animation: fadeInUp 0.6s ease-out;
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
            
            th, td {
                padding: 8px;
                font-size: 12px;
            }
            
            .btn-approve, .btn-reject {
                padding: 4px 10px;
                font-size: 10px;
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
      <a href="kelola_pengajuan.php" class="active">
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
            <i class="fas fa-clipboard-list"></i> 
            Kelola Pengajuan Booking
        </h1>
        <a href="../logout.php" class="logout">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Mapel</th>
                    <th>Hari</th>
                    <th>Kelas</th>
                    <th>Lab</th>
                    <th>Jam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($d=mysqli_fetch_assoc($data)){ ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['nama']) ?></td>
                    <td><?= htmlspecialchars($d['mata_pelajaran']) ?></td>
                    <td><?= htmlspecialchars($d['hari']) ?></td>
                    <td><?= htmlspecialchars($d['kelas']) ?></td>
                    <td><?= htmlspecialchars($d['nama_lab']) ?></td>
                    <td><?= htmlspecialchars($d['jam_mulai']) ?> - <?= htmlspecialchars($d['jam_selesai']) ?></td>
                    <td>
                        <span class="<?= $d['status'] ?>">
                            <?= htmlspecialchars($d['status']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if($d['status']=='pending'){ ?>
                            <a href="approve.php?id=<?= $d['id']?>" class="btn-approve">
                                <i class="fas fa-check"></i> Approve
                            </a>
                            <a href="reject.php?id=<?= $d['id']?>" class="btn-reject">
                                <i class="fas fa-times"></i> Tolak
                            </a>
                        <?php } else { ?>
                            <span class="no-action">-</span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>