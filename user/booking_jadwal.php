<?php
require_once "../config/middleware_user.php";
include "../config/koneksi.php";

// ================= CEK LOGIN =================

// ================= AMBIL SESSION =================
if (!isset($_SESSION['id'])) {
    die("Session id tidak ditemukan! Pastikan login benar.");
}

$id_user = $_SESSION['id'];

// ================= TAMBAH DATA =================
if (isset($_POST['submit'])) {

    $mapel = mysqli_real_escape_string($koneksi, $_POST['mata_pelajaran']);
    $hari = mysqli_real_escape_string($koneksi, $_POST['hari']);
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $id_lab = mysqli_real_escape_string($koneksi, $_POST['id_lab']);
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    // VALIDASI JAM
    if ($jam_mulai >= $jam_selesai) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Jam selesai harus lebih besar dari jam mulai!',
                confirmButtonColor: '#4f46e5'
            });
        </script>";
    } else {

        // CEK BENTROK DENGAN PENGAJUAN YANG ADA (pending, approved) berdasarkan tanggal dan jam
        $cek = mysqli_query($koneksi, "
            SELECT 
                p.*,
                lab.nama AS nama_lab,
                users.nama AS nama_user
            FROM pengajuan p
            LEFT JOIN lab ON p.id_lab = lab.id
            LEFT JOIN users ON p.id_user = users.id
            WHERE p.id_lab='$id_lab'
            AND p.tanggal='$tanggal'
            AND p.status != 'rejected'
            AND (
                ('$jam_mulai' < p.jam_selesai) AND ('$jam_selesai' > p.jam_mulai)
            )
        ");

        if (mysqli_num_rows($cek) > 0) {
            $bentrok = mysqli_fetch_assoc($cek);
?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: '⚠️ Jadwal Bentrok!',
                    html: `<div style="text-align: left;">
                        <p><strong>Laboratorium <?= addslashes($bentrok['nama_lab']) ?></strong> sudah dibooking:</p>
                        <div style="background: #fef3c7; padding: 12px; border-radius: 8px; margin: 12px 0;">
                            <p><i class="fas fa-calendar-day"></i> <strong>Hari:</strong> <?= $bentrok['hari'] ?></p>
                            <p><i class="fas fa-calendar-alt"></i> <strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($bentrok['tanggal'])) ?></p>
                            <p><i class="fas fa-clock"></i> <strong>Jam:</strong> <?= $bentrok['jam_mulai'] ?> - <?= $bentrok['jam_selesai'] ?></p>
                            <p><i class="fas fa-book"></i> <strong>Mata Pelajaran:</strong> <?= addslashes($bentrok['mata_pelajaran']) ?></p>
                            <p><i class="fas fa-users"></i> <strong>Kelas:</strong> <?= $bentrok['kelas'] ?></p>
                            <p><i class="fas fa-user"></i> <strong>Pemesan:</strong> <?= addslashes($bentrok['nama_user']) ?></p>
                            <p><i class="fas fa-tag"></i> <strong>Status:</strong> <span style="color: #d97706;"><?= ucfirst($bentrok['status']) ?></span></p>
                        </div>
                        <p><strong>❗ Silakan pilih tanggal, waktu atau laboratorium yang berbeda!</strong></p>
                    </div>`,
                    confirmButtonColor: '#4f46e5',
                    confirmButtonText: 'Mengerti'
                });
            </script>
            <?php
        } else {

            // CEK JUGA DENGAN JADWAL YANG SUDAH DISETUJUI (APPROVED DI JADWAL TABLE)
            $cek_jadwal = mysqli_query($koneksi, "
                SELECT 
                    j.*,
                    lab.nama AS nama_lab,
                    users.nama AS nama_guru
                FROM jadwal j
                LEFT JOIN lab ON j.id_lab = lab.id
                LEFT JOIN users ON j.id_user = users.id
                WHERE j.id_lab='$id_lab'
                AND j.tanggal='$tanggal'
                AND (
                    ('$jam_mulai' < j.jam_selesai) AND ('$jam_selesai' > j.jam_mulai)
                )
            ");

            if (mysqli_num_rows($cek_jadwal) > 0) {
                $jadwal_bentrok = mysqli_fetch_assoc($cek_jadwal);
            ?>
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: '⚠️ Jadwal Bentrok!',
                        html: `<div style="text-align: left;">
                            <p><strong>Laboratorium <?= addslashes($jadwal_bentrok['nama_lab']) ?></strong> sudah memiliki jadwal tetap:</p>
                            <div style="background: #fee2e2; padding: 12px; border-radius: 8px; margin: 12px 0;">
                                <p><i class="fas fa-calendar-day"></i> <strong>Hari:</strong> <?= $jadwal_bentrok['hari'] ?></p>
                                <p><i class="fas fa-calendar-alt"></i> <strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($jadwal_bentrok['tanggal'])) ?></p>
                                <p><i class="fas fa-clock"></i> <strong>Jam:</strong> <?= $jadwal_bentrok['jam_mulai'] ?> - <?= $jadwal_bentrok['jam_selesai'] ?></p>
                                <p><i class="fas fa-book"></i> <strong>Mata Pelajaran:</strong> <?= addslashes($jadwal_bentrok['mata_pelajaran']) ?></p>
                                <p><i class="fas fa-users"></i> <strong>Kelas:</strong> <?= $jadwal_bentrok['kelas'] ?></p>
                                <p><i class="fas fa-user"></i> <strong>Guru:</strong> <?= addslashes($jadwal_bentrok['nama_guru']) ?></p>
                                <p><i class="fas fa-check-circle"></i> <strong>Status:</strong> <span style="color: #10b981;">Telah Disetujui</span></p>
                            </div>
                            <p><strong>❗ Silakan pilih tanggal, waktu atau laboratorium yang berbeda!</strong></p>
                        </div>`,
                        confirmButtonColor: '#4f46e5',
                        confirmButtonText: 'Mengerti'
                    });
                </script>
            <?php
            } else {
                // MASUK KE PENGAJUAN
                mysqli_query($koneksi, "
                    INSERT INTO pengajuan
                    (mata_pelajaran, id_user, hari, tanggal, kelas, id_lab, jam_mulai, jam_selesai, status)
                    VALUES
                    ('$mapel', '$id_user', '$hari', '$tanggal', '$kelas', '$id_lab', '$jam_mulai', '$jam_selesai', 'pending')
                ");

                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Booking berhasil diajukan! Menunggu persetujuan admin',
                        confirmButtonColor: '#4f46e5'
                    }).then(() => {
                        window.location.href = 'booking_jadwal.php';
                    });
                </script>";
            }
        }
    }
}

// ================= EDIT DATA =================
if (isset($_POST['edit_submit'])) {
    $id = intval($_POST['edit_id']);
    $mapel = mysqli_real_escape_string($koneksi, $_POST['edit_mata_pelajaran']);
    $hari = mysqli_real_escape_string($koneksi, $_POST['edit_hari']);
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['edit_tanggal']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['edit_kelas']);
    $id_lab = mysqli_real_escape_string($koneksi, $_POST['edit_id_lab']);
    $jam_mulai = $_POST['edit_jam_mulai'];
    $jam_selesai = $_POST['edit_jam_selesai'];

    // VALIDASI JAM
    if ($jam_mulai >= $jam_selesai) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Jam selesai harus lebih besar dari jam mulai!',
                confirmButtonColor: '#4f46e5'
            });
        </script>";
    } else {
        // CEK BENTROK DENGAN PENGAJUAN LAIN (kecuali dirinya sendiri)
        $cek = mysqli_query($koneksi, "
            SELECT 
                p.*,
                lab.nama AS nama_lab,
                users.nama AS nama_user
            FROM pengajuan p
            LEFT JOIN lab ON p.id_lab = lab.id
            LEFT JOIN users ON p.id_user = users.id
            WHERE p.id_lab='$id_lab'
            AND p.tanggal='$tanggal'
            AND p.id != '$id'
            AND p.status != 'rejected'
            AND (
                ('$jam_mulai' < p.jam_selesai) AND ('$jam_selesai' > p.jam_mulai)
            )
        ");

        if (mysqli_num_rows($cek) > 0) {
            $bentrok = mysqli_fetch_assoc($cek);
            ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: '⚠️ Jadwal Bentrok!',
                    html: `<div style="text-align: left;">
                        <p><strong>Laboratorium <?= addslashes($bentrok['nama_lab']) ?></strong> sudah dibooking:</p>
                        <div style="background: #fef3c7; padding: 12px; border-radius: 8px; margin: 12px 0;">
                            <p><i class="fas fa-calendar-day"></i> <strong>Hari:</strong> <?= $bentrok['hari'] ?></p>
                            <p><i class="fas fa-calendar-alt"></i> <strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($bentrok['tanggal'])) ?></p>
                            <p><i class="fas fa-clock"></i> <strong>Jam:</strong> <?= $bentrok['jam_mulai'] ?> - <?= $bentrok['jam_selesai'] ?></p>
                            <p><i class="fas fa-book"></i> <strong>Mata Pelajaran:</strong> <?= addslashes($bentrok['mata_pelajaran']) ?></p>
                            <p><i class="fas fa-users"></i> <strong>Kelas:</strong> <?= $bentrok['kelas'] ?></p>
                            <p><i class="fas fa-user"></i> <strong>Pemesan:</strong> <?= addslashes($bentrok['nama_user']) ?></p>
                            <p><i class="fas fa-tag"></i> <strong>Status:</strong> <span style="color: #d97706;"><?= ucfirst($bentrok['status']) ?></span></p>
                        </div>
                        <p><strong>❗ Silakan pilih tanggal, waktu atau laboratorium yang berbeda!</strong></p>
                    </div>`,
                    confirmButtonColor: '#4f46e5',
                    confirmButtonText: 'Mengerti'
                });
            </script>
            <?php
        } else {
            // CEK JUGA DENGAN JADWAL YANG SUDAH DISETUJUI
            $cek_jadwal = mysqli_query($koneksi, "
                SELECT 
                    j.*,
                    lab.nama AS nama_lab,
                    users.nama AS nama_guru
                FROM jadwal j
                LEFT JOIN lab ON j.id_lab = lab.id
                LEFT JOIN users ON j.id_user = users.id
                WHERE j.id_lab='$id_lab'
                AND j.tanggal='$tanggal'
                AND (
                    ('$jam_mulai' < j.jam_selesai) AND ('$jam_selesai' > j.jam_mulai)
                )
            ");

            if (mysqli_num_rows($cek_jadwal) > 0) {
                $jadwal_bentrok = mysqli_fetch_assoc($cek_jadwal);
            ?>
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: '⚠️ Jadwal Bentrok!',
                        html: `<div style="text-align: left;">
                            <p><strong>Laboratorium <?= addslashes($jadwal_bentrok['nama_lab']) ?></strong> sudah memiliki jadwal tetap:</p>
                            <div style="background: #fee2e2; padding: 12px; border-radius: 8px; margin: 12px 0;">
                                <p><i class="fas fa-calendar-day"></i> <strong>Hari:</strong> <?= $jadwal_bentrok['hari'] ?></p>
                                <p><i class="fas fa-calendar-alt"></i> <strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($jadwal_bentrok['tanggal'])) ?></p>
                                <p><i class="fas fa-clock"></i> <strong>Jam:</strong> <?= $jadwal_bentrok['jam_mulai'] ?> - <?= $jadwal_bentrok['jam_selesai'] ?></p>
                                <p><i class="fas fa-book"></i> <strong>Mata Pelajaran:</strong> <?= addslashes($jadwal_bentrok['mata_pelajaran']) ?></p>
                                <p><i class="fas fa-users"></i> <strong>Kelas:</strong> <?= $jadwal_bentrok['kelas'] ?></p>
                                <p><i class="fas fa-user"></i> <strong>Guru:</strong> <?= addslashes($jadwal_bentrok['nama_guru']) ?></p>
                                <p><i class="fas fa-check-circle"></i> <strong>Status:</strong> <span style="color: #10b981;">Telah Disetujui</span></p>
                            </div>
                            <p><strong>❗ Silakan pilih tanggal, waktu atau laboratorium yang berbeda!</strong></p>
                        </div>`,
                        confirmButtonColor: '#4f46e5',
                        confirmButtonText: 'Mengerti'
                    });
                </script>
<?php
            } else {
                // UPDATE PENGAJUAN
                mysqli_query($koneksi, "
                    UPDATE pengajuan SET
                    mata_pelajaran = '$mapel',
                    hari = '$hari',
                    tanggal = '$tanggal',
                    kelas = '$kelas',
                    id_lab = '$id_lab',
                    jam_mulai = '$jam_mulai',
                    jam_selesai = '$jam_selesai'
                    WHERE id = '$id' AND id_user = '$id_user'
                ");

                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Booking berhasil diupdate!',
                        confirmButtonColor: '#4f46e5'
                    }).then(() => {
                        window.location.href = 'booking_jadwal.php';
                    });
                </script>";
            }
        }
    }
}

// ================= HAPUS =================
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    mysqli_query($koneksi, "
        DELETE FROM pengajuan 
        WHERE id='$id' 
        AND id_user='$id_user'
    ");

    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Dibatalkan!',
            text: 'Booking berhasil dibatalkan',
            confirmButtonColor: '#4f46e5'
        }).then(() => {
            window.location.href = 'booking_jadwal.php';
        });
    </script>";
    exit;
}

// ================= DATA =================
$data = mysqli_query($koneksi, "
SELECT 
    pengajuan.*,
    users.nama,
    lab.nama AS nama_lab
FROM pengajuan
LEFT JOIN users ON pengajuan.id_user = users.id
LEFT JOIN lab ON pengajuan.id_lab = lab.id
WHERE pengajuan.id_user='$id_user'
ORDER BY pengajuan.tanggal DESC, FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat'), jam_mulai ASC
");

// ================= LAB =================
$lab = mysqli_query($koneksi, "SELECT * FROM lab");

// Fungsi untuk konversi waktu ke format 12 jam (AM/PM)
function formatJam12($time)
{
    if (empty($time) || $time == '00:00:00') return '-';
    $timestamp = strtotime($time);
    return date('g:i A', $timestamp);
}

// Fungsi untuk format tanggal Indonesia
function formatTanggalIndonesia($date)
{
    if (empty($date) || $date == '0000-00-00') return '-';
    $bulan_indonesia = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];
    $timestamp = strtotime($date);
    if (!$timestamp) return '-';
    $tanggal = date('j', $timestamp);
    $bulan = date('n', $timestamp);
    $tahun = date('Y', $timestamp);
    return $tanggal . ' ' . $bulan_indonesia[$bulan] . ' ' . $tahun;
}

// Fungsi untuk mendapatkan hari dari tanggal
function getDayFromDatePHP($dateString)
{
    if (empty($dateString)) return '';
    $timestamp = strtotime($dateString);
    if (!$timestamp) return '';

    $days = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu'
    ];

    return $days[date('w', $timestamp)];
}

// Ambil semua jadwal yang sudah ada untuk real-time check
$all_schedules = [];
$query_schedules = mysqli_query($koneksi, "
    SELECT 
        'pengajuan' as type,
        id_lab,
        hari,
        tanggal,
        jam_mulai,
        jam_selesai,
        mata_pelajaran,
        kelas,
        status,
        users.nama as pemesan
    FROM pengajuan 
    LEFT JOIN users ON pengajuan.id_user = users.id
    WHERE status != 'rejected'
    UNION ALL
    SELECT 
        'jadwal' as type,
        id_lab,
        hari,
        tanggal,
        jam_mulai,
        jam_selesai,
        mata_pelajaran,
        kelas,
        'approved' as status,
        users.nama as pemesan
    FROM jadwal
    LEFT JOIN users ON jadwal.id_user = users.id
");

while ($row = mysqli_fetch_assoc($query_schedules)) {
    $all_schedules[] = $row;
}

// Ambil data lab untuk mapping
$lab_data = [];
$query_lab = mysqli_query($koneksi, "SELECT id, nama FROM lab");
while ($row = mysqli_fetch_assoc($query_lab)) {
    $lab_data[$row['id']] = $row['nama'];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Booking Jadwal Laboratorium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        ::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #c7d2fe;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #818cf8;
        }

        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .table-row-hover:hover {
            background: linear-gradient(to right, rgba(99, 102, 241, 0.05), rgba(139, 92, 246, 0.05));
        }

        @keyframes ping {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            75%,
            100% {
                transform: scale(2);
                opacity: 0;
            }
        }

        .animate-ping-slow {
            animation: ping 2s cubic-bezier(0, 0, 0.2, 1) infinite;
        }

        .form-input,
        .form-select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            transition: all 0.3s ease;
            background: #f8fafc;
            font-size: 14px;
        }

        @media (min-width: 768px) {

            .form-input,
            .form-select {
                padding: 10px 14px;
                border-radius: 12px;
            }
        }

        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            background: white;
        }

        .status-pending {
            background: #fef3c7;
            color: #d97706;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .status-approved {
            background: #d1fae5;
            color: #10b981;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .status-rejected {
            background: #fee2e2;
            color: #ef4444;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        @media (min-width: 768px) {
            .btn-primary {
                padding: 12px 24px;
                border-radius: 12px;
            }
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .btn-cancel {
            background: #ef4444;
            color: white;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }

        @media (min-width: 768px) {
            .btn-cancel {
                padding: 6px 16px;
                font-size: 12px;
            }
        }

        .btn-cancel:hover {
            background: #dc2626;
            transform: translateY(-1px);
            color: white;
        }

        .btn-edit {
            background: #f59e0b;
            color: white;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }

        @media (min-width: 768px) {
            .btn-edit {
                padding: 6px 16px;
                font-size: 12px;
            }
        }

        .btn-edit:hover {
            background: #d97706;
            transform: translateY(-1px);
            color: white;
        }

        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.8s ease-out;
        }

        .info-card {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 14px;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .warning-alert {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 10px;
            border-radius: 8px;
            margin-top: 12px;
            display: none;
            font-size: 13px;
        }

        .warning-alert.show {
            display: block;
            animation: fade-in 0.3s ease-out;
        }

        .conflict-highlight {
            border-color: #ef4444 !important;
            background-color: #fef2f2 !important;
        }

        .time-slot-info {
            font-size: 11px;
            color: #6b7280;
            margin-top: 4px;
        }

        @media (min-width: 768px) {
            .time-slot-info {
                font-size: 12px;
            }
        }

        input[type="date"] {
            cursor: pointer;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            opacity: 0.6;
        }

        input[type="date"]::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
        }

        th {
            font-weight: 600;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        @media (min-width: 768px) {
            th {
                font-size: 13px;
            }
        }

        td {
            vertical-align: middle;
        }

        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-clamp: 1;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            max-width: 500px;
            width: 92%;
            max-height: 90vh;
            overflow-y: auto;
            animation: fade-in 0.3s ease-out;
            padding: 16px;
        }

        @media (min-width: 768px) {
            .modal-content {
                border-radius: 24px;
                padding: 24px;
            }
        }

        /* Mobile menu drawer */
        .mobile-menu {
            position: fixed;
            top: 0;
            left: -280px;
            width: 280px;
            height: 100%;
            background: white;
            z-index: 1000;
            transition: left 0.3s ease;
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.1);
        }

        .mobile-menu.open {
            left: 0;
        }

        .menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .menu-overlay.open {
            opacity: 1;
            visibility: visible;
        }

        @media (max-width: 768px) {
            .desktop-menu {
                display: none !important;
            }

            .mobile-menu-button {
                display: flex !important;
            }
        }

        @media (min-width: 769px) {

            .mobile-menu-button {
                display: none !important;
            }

            .mobile-menu,
            .menu-overlay {
                display: none !important;
            }
        }

        /* Responsive table */
        @media (max-width: 768px) {

            th,
            td {
                padding: 10px 6px !important;
                font-size: 11px !important;
            }

            .btn-edit,
            .btn-cancel {
                padding: 4px 8px !important;
                font-size: 9px !important;
            }

            .status-pending,
            .status-approved,
            .status-rejected {
                padding: 3px 8px !important;
                font-size: 9px !important;
            }
        }

        .overflow-x-auto {
            -webkit-overflow-scrolling: touch;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen">

    <!-- Navigation Bar -->
    <nav class="bg-white/80 backdrop-blur-md shadow-lg sticky top-0 z-50 border-b border-indigo-100">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex justify-between items-center h-14 sm:h-16">
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <div class="relative">
                        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-1.5 sm:p-2 rounded-lg sm:rounded-xl">
                            <i class="fas fa-laptop-code text-white text-sm sm:text-xl"></i>
                        </div>
                        <div class="absolute -top-1 -right-1">
                            <span class="relative flex h-2 w-2 sm:h-3 sm:w-3">
                                <span class="animate-ping-slow absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 sm:h-3 sm:w-3 bg-green-500"></span>
                            </span>
                        </div>
                    </div>
                    <h1 class="text-lg sm:text-2xl font-bold gradient-text">Lab Jadwal</h1>
                </div>

                <div class="flex items-center space-x-2 sm:space-x-4">
                    <div class="desktop-menu hidden md:flex items-center space-x-3 lg:space-x-4">
                        <a href="index.php" class="text-gray-600 hover:text-indigo-600 transition flex items-center space-x-1 text-sm">
                            <i class="fas fa-home"></i>
                            <span>Beranda</span>
                        </a>
                        <a href="jadwal.php" class="text-gray-600 hover:text-indigo-600 transition flex items-center space-x-1 text-sm">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Jadwal</span>
                        </a>
                        <a href="tentang.php" class="text-gray-600 hover:text-indigo-600 transition flex items-center space-x-1 text-sm">
                            <i class="fas fa-info-circle"></i>
                            <span>Tentang</span>
                        </a>
                        <a href="kontak.php" class="text-gray-600 hover:text-indigo-600 transition flex items-center space-x-1 text-sm">
                            <i class="fas fa-phone-alt"></i>
                            <span>Kontak</span>
                        </a>
                        <a href="#" class="text-indigo-600 font-medium flex items-center space-x-1 text-sm">
                            <i class="fas fa-bookmark"></i>
                            <span>Booking</span>
                        </a>
                    </div>

                    <div class="flex items-center space-x-2 sm:space-x-3">
                        <button class="bg-indigo-50 p-1.5 sm:p-2 rounded-full text-indigo-600 hover:bg-indigo-100 transition relative">
                            <i class="fas fa-bell text-xs sm:text-sm"></i>
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] rounded-full h-3 w-3 sm:h-4 sm:w-4 flex items-center justify-center">3</span>
                        </button>

                        <button class="mobile-menu-button bg-indigo-50 p-1.5 sm:p-2 rounded-full text-indigo-600" onclick="toggleMobileMenu()">
                            <i class="fas fa-bars text-sm sm:text-base"></i>
                        </button>

                        <div class="relative group">
                            <div class="flex items-center space-x-1 sm:space-x-2 cursor-pointer">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold uppercase text-xs sm:text-sm">
                                    <?= substr($_SESSION['nama'] ?? 'U', 0, 1) ?>
                                </div>
                                <span class="hidden md:block text-xs sm:text-sm font-medium text-gray-700"><?= htmlspecialchars($_SESSION['nama'] ?? 'User') ?></span>
                                <i class="fas fa-chevron-down text-[10px] sm:text-xs text-gray-700"></i>
                            </div>

                            <div class="absolute right-0 mt-2 w-40 sm:w-48 bg-white rounded-xl shadow-lg py-2 hidden group-hover:block z-50 border border-gray-100">
                                <div class="px-3 sm:px-4 py-2 border-b border-gray-100 mb-1">
                                    <p class="text-[10px] sm:text-xs text-gray-500">Login sebagai</p>
                                    <p class="text-xs sm:text-sm font-semibold text-gray-800 truncate"><?= htmlspecialchars($_SESSION['nama'] ?? 'User') ?></p>
                                </div>
                                <?php if (isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'admin'): ?>
                                    <a href="../admin/index.php" class="block px-3 sm:px-4 py-2 text-xs sm:text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                                        <i class="fas fa-shield-alt mr-2 text-indigo-500"></i> Admin Panel
                                    </a>
                                <?php endif; ?>
                                <a href="../logout.php?role=user" class="block px-3 sm:px-4 py-2 text-xs sm:text-sm text-red-600 hover:bg-red-50 transition">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Drawer -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="p-4 border-b border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-2 rounded-lg">
                        <i class="fas fa-laptop-code text-white"></i>
                    </div>
                    <span class="font-bold text-gray-800">Lab Jadwal</span>
                </div>
                <button onclick="toggleMobileMenu()" class="text-gray-400">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="flex items-center space-x-2 p-2 bg-gray-50 rounded-lg">
                <div class="w-8 h-8 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold text-sm uppercase">
                    <?= substr($_SESSION['nama'] ?? 'U', 0, 1) ?>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Login sebagai</p>
                    <p class="text-sm font-semibold text-gray-800"><?= htmlspecialchars($_SESSION['nama'] ?? 'User') ?></p>
                </div>
            </div>
        </div>
        <div class="p-4">
            <a href="index.php" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-50 transition mb-1">
                <i class="fas fa-home w-5 text-indigo-500"></i>
                <span class="text-gray-700">Beranda</span>
            </a>
            <a href="jadwal.php" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-50 transition mb-1">
                <i class="fas fa-calendar-alt w-5 text-indigo-500"></i>
                <span class="text-gray-700">Jadwal</span>
            </a>
            <a href="tentang.php" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-50 transition mb-1">
                <i class="fas fa-info-circle w-5 text-indigo-500"></i>
                <span class="text-gray-700">Tentang</span>
            </a>
            <a href="kontak.php" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-50 transition mb-1">
                <i class="fas fa-phone-alt w-5 text-indigo-500"></i>
                <span class="text-gray-700">Kontak</span>
            </a>
            <a href="#" class="flex items-center space-x-3 p-3 rounded-lg bg-indigo-50 text-indigo-600 transition mb-1">
                <i class="fas fa-bookmark w-5 text-indigo-500"></i>
                <span class="font-medium">Booking</span>
            </a>
            <?php if (isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'admin'): ?>
                <div class="border-t border-gray-100 my-2 pt-2">
                    <a href="../admin/index.php" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-50 transition">
                        <i class="fas fa-shield-alt w-5 text-indigo-500"></i>
                        <span class="text-gray-700">Admin Panel</span>
                    </a>
                </div>
            <?php endif; ?>
            <div class="border-t border-gray-100 mt-2 pt-2">
                <a href="../logout.php?role=user" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-red-50 transition">
                    <i class="fas fa-sign-out-alt w-5 text-red-500"></i>
                    <span class="text-red-600">Logout</span>
                </a>
            </div>
        </div>
    </div>
    <div class="menu-overlay" id="menuOverlay" onclick="toggleMobileMenu()"></div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6 py-6 sm:py-8">

        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 sm:mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-1 sm:mb-2">Booking Laboratorium</h2>
                <p class="text-xs sm:text-sm text-gray-600 flex items-center">
                    <i class="fas fa-calendar-alt text-indigo-500 mr-1 sm:mr-2 text-xs sm:text-sm"></i>
                    <?php
                    $hari_indonesia = [
                        'Monday' => 'Senin',
                        'Tuesday' => 'Selasa',
                        'Wednesday' => 'Rabu',
                        'Thursday' => 'Kamis',
                        'Friday' => 'Jumat',
                        'Saturday' => 'Sabtu',
                        'Sunday' => 'Minggu'
                    ];
                    $tanggal = date('j');
                    $bulan = date('n');
                    $tahun = date('Y');

                    $bulan_indonesia = [
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember'
                    ];

                    echo $hari_indonesia[date('l')] . ', ' . $tanggal . ' ' . $bulan_indonesia[$bulan] . ' ' . $tahun;
                    ?>
                </p>
            </div>
        </div>

        <!-- Booking Form and History Card -->
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 md:p-8 border border-indigo-50">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                <!-- Form Booking -->
                <div>
                    <h3 class="text-lg sm:text-xl font-semibold text-gray-800 flex items-center mb-4 sm:mb-6">
                        <i class="fas fa-plus-circle text-indigo-600 mr-2 text-sm sm:text-base"></i>
                        Form Booking Laboratorium
                    </h3>

                    <!-- Warning Alert Container -->
                    <div id="warningAlert" class="warning-alert">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-yellow-600 mr-2 mt-0.5 text-sm"></i>
                            <div>
                                <strong class="text-yellow-800 text-sm">Peringatan!</strong>
                                <p id="warningMessage" class="text-xs sm:text-sm text-yellow-700 mt-1"></p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" id="bookingForm">
                        <div class="space-y-3 sm:space-y-4">
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">
                                    <i class="fas fa-book text-indigo-500 mr-1 text-xs sm:text-sm"></i> Mata Pelajaran
                                </label>
                                <input type="text" name="mata_pelajaran" id="mata_pelajaran" class="form-input" placeholder="Contoh: Pemrograman Web" required>
                            </div>

                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">
                                    <i class="fas fa-calendar-alt text-indigo-500 mr-1 text-xs sm:text-sm"></i> Tanggal Booking
                                </label>
                                <input type="date" name="tanggal" id="tanggal" class="form-input" required>
                                <div class="time-slot-info" id="dateInfo"></div>
                            </div>

                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">
                                    <i class="fas fa-calendar-day text-indigo-500 mr-1 text-xs sm:text-sm"></i> Hari
                                </label>
                                <input type="text" name="hari" id="hari" class="form-input bg-gray-100" readonly required>
                            </div>

                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">
                                    <i class="fas fa-users text-indigo-500 mr-1 text-xs sm:text-sm"></i> Kelas
                                </label>
                                <input type="text" name="kelas" id="kelas" class="form-input" placeholder="Contoh: 10 IPA 1" required>
                            </div>

                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">
                                    <i class="fas fa-flask text-indigo-500 mr-1 text-xs sm:text-sm"></i> Pilih Laboratorium
                                </label>
                                <select name="id_lab" id="id_lab" class="form-select" required>
                                    <option value="">-- Pilih Lab --</option>
                                    <?php
                                    mysqli_data_seek($lab, 0);
                                    while ($l = mysqli_fetch_assoc($lab)) { ?>
                                        <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['nama']) ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-3 sm:gap-4">
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">
                                        <i class="fas fa-clock text-indigo-500 mr-1 text-xs sm:text-sm"></i> Jam Mulai
                                    </label>
                                    <input type="time" name="jam_mulai" id="jam_mulai" class="form-input" required>
                                </div>
                                <div>
                                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">
                                        <i class="fas fa-clock text-indigo-500 mr-1 text-xs sm:text-sm"></i> Jam Selesai
                                    </label>
                                    <input type="time" name="jam_selesai" id="jam_selesai" class="form-input" required>
                                    <div id="timeSlotInfo" class="time-slot-info"></div>
                                </div>
                            </div>

                            <button type="submit" name="submit" id="submitBtn" class="btn-primary w-full">
                                <i class="fas fa-paper-plane mr-2"></i> Ajukan Booking
                            </button>
                        </div>
                    </form>

                    <!-- Info tambahan: jadwal yang sudah terisi -->
                    <div class="mt-4 sm:mt-6 bg-yellow-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-yellow-200">
                        <p class="text-xs sm:text-sm text-yellow-800 flex items-start">
                            <i class="fas fa-exclamation-triangle mr-1 sm:mr-2 mt-0.5 text-yellow-600 text-xs sm:text-sm"></i>
                            <span><strong>Perhatian:</strong> Sistem akan memeriksa ketersediaan laboratorium secara real-time berdasarkan tanggal, hari, dan jam yang dipilih.</span>
                        </p>
                    </div>
                </div>

                <!-- Informasi -->
                <div>
                    <h3 class="text-lg sm:text-xl font-semibold text-gray-800 flex items-center mb-4 sm:mb-6">
                        <i class="fas fa-info-circle text-indigo-600 mr-2 text-sm sm:text-base"></i>
                        Informasi Booking
                    </h3>

                    <div class="space-y-3 sm:space-y-4">
                        <div class="info-card p-3 sm:p-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 sm:w-12 sm:h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-hourglass-half text-yellow-600 text-base sm:text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 text-sm sm:text-base">Status Pending</p>
                                    <p class="text-xs text-gray-500">Booking menunggu persetujuan admin</p>
                                </div>
                            </div>
                        </div>

                        <div class="info-card p-3 sm:p-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 sm:w-12 sm:h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-check-circle text-green-600 text-base sm:text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 text-sm sm:text-base">Status Approved</p>
                                    <p class="text-xs text-gray-500">Booking disetujui dan dapat digunakan</p>
                                </div>
                            </div>
                        </div>

                        <div class="info-card p-3 sm:p-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 sm:w-12 sm:h-12 bg-red-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-times-circle text-red-600 text-base sm:text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 text-sm sm:text-base">Status Rejected</p>
                                    <p class="text-xs text-gray-500">Booking ditolak, silakan ajukan ulang</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 sm:mt-6 bg-indigo-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-indigo-100">
                        <p class="text-xs sm:text-sm text-indigo-800 flex items-start">
                            <i class="fas fa-lightbulb mr-1 sm:mr-2 mt-0.5 text-xs sm:text-sm"></i>
                            <span><strong>Tips:</strong> Pilih tanggal booking terlebih dahulu, kemudian sistem akan menyesuaikan hari secara otomatis. Booking akan diproses oleh admin dalam waktu 1x24 jam.</span>
                        </p>
                    </div>
                </div>
            </div>

            <hr class="my-6 sm:my-8 border-gray-200">

            <!-- Riwayat Booking -->
            <div>
                <h3 class="text-lg sm:text-xl font-semibold text-gray-800 flex items-center mb-4 sm:mb-6">
                    <i class="fas fa-history text-indigo-600 mr-2 text-sm sm:text-base"></i>
                    Riwayat Booking Saya
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-[800px] sm:min-w-full w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                                <th class="py-2 sm:py-4 px-2 sm:px-4 text-center rounded-tl-lg sm:rounded-tl-xl text-xs sm:text-sm w-12">No</th>
                                <th class="py-2 sm:py-4 px-2 sm:px-4 text-left text-xs sm:text-sm">Tanggal</th>
                                <th class="py-2 sm:py-4 px-2 sm:px-4 text-left text-xs sm:text-sm">Mapel</th>
                                <th class="py-2 sm:py-4 px-2 sm:px-4 text-left text-xs sm:text-sm">Hari</th>
                                <th class="py-2 sm:py-4 px-2 sm:px-4 text-left text-xs sm:text-sm">Kelas</th>
                                <th class="py-2 sm:py-4 px-2 sm:px-4 text-left text-xs sm:text-sm">Lab</th>
                                <th class="py-2 sm:py-4 px-2 sm:px-4 text-left text-xs sm:text-sm">Jam</th>
                                <th class="py-2 sm:py-4 px-2 sm:px-4 text-left text-xs sm:text-sm">Status</th>
                                <th class="py-2 sm:py-4 px-2 sm:px-4 text-left rounded-tr-lg sm:rounded-tr-xl text-xs sm:text-sm">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($data) > 0) {
                                while ($d = mysqli_fetch_assoc($data)) {
                                    $status_class = '';
                                    switch ($d['status']) {
                                        case 'pending':
                                            $status_class = 'status-pending';
                                            break;
                                        case 'approved':
                                            $status_class = 'status-approved';
                                            break;
                                        case 'rejected':
                                            $status_class = 'status-rejected';
                                            break;
                                    }
                                    $tanggal_formatted = date('Y-m-d', strtotime($d['tanggal']));
                            ?>
                                    <tr class="border-b border-gray-100 table-row-hover">
                                        <td class="py-2 sm:py-4 px-2 sm:px-4 text-center font-medium text-gray-700 text-xs sm:text-sm"><?= $no++ ?></td>
                                        <td class="py-2 sm:py-4 px-2 sm:px-4">
                                            <?php if (!empty($d['tanggal']) && $d['tanggal'] != '0000-00-00') { ?>
                                                <div class="flex items-center gap-1 sm:gap-2">
                                                    <i class="fas fa-calendar-alt text-indigo-400 text-[10px] sm:text-sm"></i>
                                                    <span class="text-gray-700 font-medium text-xs sm:text-sm"><?= formatTanggalIndonesia($d['tanggal']) ?></span>
                                                </div>
                                            <?php } else { ?>
                                                <span class="text-gray-400 text-xs">-</span>
                                            <?php } ?>
                                        </td>
                                        <td class="py-2 sm:py-4 px-2 sm:px-4">
                                            <div class="flex items-center gap-2 sm:gap-3">
                                                <div class="w-6 h-6 sm:w-8 sm:h-8 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                    <i class="fas fa-book text-indigo-600 text-[10px] sm:text-sm"></i>
                                                </div>
                                                <span class="font-medium text-gray-800 line-clamp-1 text-xs sm:text-sm"><?= htmlspecialchars($d['mata_pelajaran']) ?></span>
                                            </div>
                                        </td>
                                        <td class="py-2 sm:py-4 px-2 sm:px-4">
                                            <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-700 px-2 sm:px-3 py-1 rounded-full text-[10px] sm:text-xs font-semibold">
                                                <i class="far fa-calendar-alt text-gray-500 text-[8px] sm:text-xs"></i>
                                                <?= htmlspecialchars($d['hari']) ?>
                                            </span>
                                        </td>
                                        <td class="py-2 sm:py-4 px-2 sm:px-4">
                                            <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-700 px-2 sm:px-3 py-1 rounded-full text-[10px] sm:text-xs font-semibold">
                                                <i class="fas fa-users text-gray-500 text-[8px] sm:text-xs"></i>
                                                <?= htmlspecialchars($d['kelas']) ?>
                                            </span>
                                        </td>
                                        <td class="py-2 sm:py-4 px-2 sm:px-4">
                                            <div class="flex items-center gap-1 sm:gap-2">
                                                <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-green-500 rounded-full"></div>
                                                <span class="font-medium text-gray-800 text-xs sm:text-sm"><?= htmlspecialchars($d['nama_lab'] ?? '-') ?></span>
                                            </div>
                                        </td>
                                        <td class="py-2 sm:py-4 px-2 sm:px-4">
                                            <div class="flex items-center gap-1 sm:gap-2 text-xs sm:text-sm">
                                                <i class="far fa-clock text-indigo-400 text-[10px] sm:text-sm"></i>
                                                <span class="text-gray-700 font-medium"><?= formatJam12($d['jam_mulai']) ?></span>
                                                <span class="text-gray-400 text-[10px] sm:text-xs">-</span>
                                                <span class="text-gray-700 font-medium"><?= formatJam12($d['jam_selesai']) ?></span>
                                            </div>
                                        </td>
                                        <td class="py-2 sm:py-4 px-2 sm:px-4">
                                            <span class="<?= $status_class ?>">
                                                <?php
                                                if ($d['status'] == 'pending') echo '<i class="fas fa-clock text-xs"></i> Pending';
                                                elseif ($d['status'] == 'approved') echo '<i class="fas fa-check-circle text-xs"></i> Approved';
                                                elseif ($d['status'] == 'rejected') echo '<i class="fas fa-times-circle text-xs"></i> Rejected';
                                                else echo ucfirst($d['status']);
                                                ?>
                                            </span>
                                        </td>
                                        <td class="py-2 sm:py-4 px-2 sm:px-4">
                                            <?php if ($d['id_user'] == $id_user && $d['status'] == 'pending') { ?>
                                                <div class="flex gap-1 sm:gap-2">
                                                    <button onclick="openEditModal(<?= $d['id'] ?>, '<?= addslashes($d['mata_pelajaran']) ?>', '<?= $d['hari'] ?>', '<?= $tanggal_formatted ?>', '<?= addslashes($d['kelas']) ?>', <?= $d['id_lab'] ?>, '<?= $d['jam_mulai'] ?>', '<?= $d['jam_selesai'] ?>')" class="btn-edit">
                                                        <i class="fas fa-edit text-[10px] sm:text-xs"></i> Edit
                                                    </button>
                                                    <a href="?hapus=<?= $d['id'] ?>" class="btn-cancel" onclick="return confirm('Yakin ingin membatalkan booking ini?')">
                                                        <i class="fas fa-trash-alt text-[10px] sm:text-xs"></i> Batal
                                                    </a>
                                                </div>
                                            <?php } else if ($d['status'] == 'approved') { ?>
                                                <span class="inline-flex items-center gap-1 text-green-600 text-xs sm:text-sm font-medium">
                                                    <i class="fas fa-check-circle text-[10px] sm:text-xs"></i> Disetujui
                                                </span>
                                            <?php } else if ($d['status'] == 'rejected') { ?>
                                                <span class="inline-flex items-center gap-1 text-red-600 text-xs sm:text-sm font-medium">
                                                    <i class="fas fa-times-circle text-[10px] sm:text-xs"></i> Ditolak
                                                </span>
                                            <?php } else { ?>
                                                <span class="text-gray-400 text-xs">-</span>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="9" class="py-8 sm:py-12 text-center text-gray-500">
                                        <div class="flex flex-col items-center justify-center gap-2 sm:gap-3">
                                            <i class="fas fa-calendar-times text-3xl sm:text-5xl text-gray-300"></i>
                                            <p class="text-sm sm:text-lg font-medium">Belum ada riwayat booking</p>
                                            <p class="text-xs text-gray-400">Silakan lakukan booking melalui form di samping</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base sm:text-xl font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-edit text-indigo-600 mr-2 text-sm sm:text-base"></i>
                    Edit Booking
                </h3>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-lg sm:text-xl"></i>
                </button>
            </div>

            <form method="POST" id="editForm">
                <input type="hidden" name="edit_id" id="edit_id">
                <div class="space-y-3 sm:space-y-4">
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Mata Pelajaran</label>
                        <input type="text" name="edit_mata_pelajaran" id="edit_mata_pelajaran" class="form-input" required>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Tanggal Booking</label>
                        <input type="date" name="edit_tanggal" id="edit_tanggal" class="form-input" required>
                        <div id="editDateInfo" class="time-slot-info"></div>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Hari</label>
                        <input type="text" name="edit_hari" id="edit_hari" class="form-input bg-gray-100" readonly required>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Kelas</label>
                        <input type="text" name="edit_kelas" id="edit_kelas" class="form-input" required>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Pilih Laboratorium</label>
                        <select name="edit_id_lab" id="edit_id_lab" class="form-select" required>
                            <option value="">-- Pilih Lab --</option>
                            <?php
                            mysqli_data_seek($lab, 0);
                            while ($l = mysqli_fetch_assoc($lab)) { ?>
                                <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['nama']) ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:gap-4">
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Jam Mulai</label>
                            <input type="time" name="edit_jam_mulai" id="edit_jam_mulai" class="form-input" required>
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Jam Selesai</label>
                            <input type="time" name="edit_jam_selesai" id="edit_jam_selesai" class="form-input" required>
                            <div id="editTimeSlotInfo" class="time-slot-info"></div>
                        </div>
                    </div>

                    <div id="editWarningAlert" class="warning-alert">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-yellow-600 mr-2 mt-0.5 text-sm"></i>
                            <div>
                                <strong class="text-yellow-800 text-sm">Peringatan!</strong>
                                <p id="editWarningMessage" class="text-xs sm:text-sm text-yellow-700 mt-1"></p>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" name="edit_submit" class="btn-primary flex-1">
                            <i class="fas fa-save mr-2"></i> Simpan
                        </button>
                        <button type="button" onclick="closeEditModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 sm:px-4 py-2 rounded-lg font-medium transition text-sm">
                            Batal
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white/80 backdrop-blur-md border-t border-indigo-100 mt-8 sm:mt-12">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6 py-4 sm:py-6">
            <div class="text-center text-gray-600 text-xs sm:text-sm">
                &copy; 2026 LabSchedule. Hak Cipta Dilindungi. Dibangun dengan <i class="fas fa-heart text-red-500"></i> untuk pendidikan
            </div>
        </div>
    </footer>

    <script>
        // Data jadwal yang sudah ada dari database
        const existingSchedules = <?= json_encode($all_schedules) ?>;
        const labNames = <?= json_encode($lab_data) ?>;

        function getDayFromDate(dateString) {
            if (!dateString) return '';
            let date;
            if (dateString.includes('-')) {
                date = new Date(dateString);
            } else if (dateString.includes('/')) {
                const parts = dateString.split('/');
                if (parts.length === 3) {
                    date = new Date(parts[2], parts[1] - 1, parts[0]);
                } else {
                    date = new Date(dateString);
                }
            } else {
                date = new Date(dateString);
            }
            if (isNaN(date.getTime())) return '';
            const days = {0: 'Minggu', 1: 'Senin', 2: 'Selasa', 3: 'Rabu', 4: 'Kamis', 5: 'Jumat', 6: 'Sabtu'};
            return days[date.getDay()];
        }

        function checkTimeConflict(tanggal, labId, jamMulai, jamSelesai, excludeId = null) {
            if (!tanggal || !labId || !jamMulai || !jamSelesai) return null;
            const startTime = jamMulai.substring(0, 5);
            const endTime = jamSelesai.substring(0, 5);
            for (const schedule of existingSchedules) {
                if (schedule.id_lab == labId && schedule.tanggal === tanggal) {
                    const scheduleStart = schedule.jam_mulai.substring(0, 5);
                    const scheduleEnd = schedule.jam_selesai.substring(0, 5);
                    if (startTime < scheduleEnd && endTime > scheduleStart) {
                        return {
                            conflict: true,
                            mata_pelajaran: schedule.mata_pelajaran,
                            kelas: schedule.kelas,
                            jam_mulai: schedule.jam_mulai,
                            jam_selesai: schedule.jam_selesai,
                            status: schedule.status,
                            pemesan: schedule.pemesan,
                            type: schedule.type,
                            tanggal: schedule.tanggal
                        };
                    }
                }
            }
            return {conflict: false};
        }

        function updateWarning() {
            const tanggal = document.getElementById('tanggal').value;
            const labId = document.getElementById('id_lab').value;
            const jamMulai = document.getElementById('jam_mulai').value;
            const jamSelesai = document.getElementById('jam_selesai').value;
            const hariInput = document.getElementById('hari');
            const submitBtn = document.getElementById('submitBtn');
            const warningAlert = document.getElementById('warningAlert');
            const warningMessage = document.getElementById('warningMessage');
            const timeSlotInfo = document.getElementById('timeSlotInfo');
            const dateInfo = document.getElementById('dateInfo');

            if (tanggal) {
                const dayName = getDayFromDate(tanggal);
                if (dayName) {
                    hariInput.value = dayName;
                    const dateObj = new Date(tanggal);
                    const formattedDate = dateObj.toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'});
                    dateInfo.innerHTML = `<i class="fas fa-info-circle text-blue-500"></i> Tanggal ${formattedDate} adalah hari ${dayName}`;
                    dateInfo.style.color = '#3b82f6';
                } else {
                    dateInfo.innerHTML = `<i class="fas fa-exclamation-triangle text-yellow-500"></i> Tanggal tidak valid`;
                    dateInfo.style.color = '#eab308';
                }
            } else {
                dateInfo.innerHTML = '';
                hariInput.value = '';
            }

            document.getElementById('tanggal').classList.remove('conflict-highlight');
            document.getElementById('id_lab').classList.remove('conflict-highlight');
            document.getElementById('jam_mulai').classList.remove('conflict-highlight');
            document.getElementById('jam_selesai').classList.remove('conflict-highlight');

            if (jamMulai && jamSelesai && jamMulai >= jamSelesai) {
                warningAlert.classList.add('show');
                warningMessage.innerHTML = 'Jam selesai harus lebih besar dari jam mulai!';
                submitBtn.disabled = true;
                document.getElementById('jam_selesai').classList.add('conflict-highlight');
                return;
            }

            const result = checkTimeConflict(tanggal, labId, jamMulai, jamSelesai);

            if (result && result.conflict) {
                const statusText = result.status === 'pending' ? 'Menunggu Persetujuan' : (result.status === 'approved' ? 'Telah Disetujui' : 'Ditolak');
                const typeText = result.type === 'jadwal' ? 'Jadwal Tetap' : 'Pengajuan Booking';
                const labName = labNames[labId] || 'Lab';
                const formattedDate = new Date(result.tanggal).toLocaleDateString('id-ID');

                warningAlert.classList.add('show');
                warningMessage.innerHTML = `<strong>Laboratorium ${labName}</strong> sudah terbooking pada tanggal dan waktu yang sama!<br><br>
                <strong>📅 Tanggal:</strong> ${formattedDate}<br>
                <strong>📚 ${typeText}:</strong> ${result.mata_pelajaran}<br>
                <strong>👥 Kelas:</strong> ${result.kelas}<br>
                <strong>⏰ Waktu:</strong> ${result.jam_mulai.substring(0,5)} - ${result.jam_selesai.substring(0,5)}<br>
                <strong>📌 Status:</strong> ${statusText}<br>
                <strong>👤 Pemesan:</strong> ${result.pemesan || '-'}<br><br>
                <strong>❗ Silakan pilih tanggal, waktu atau laboratorium yang berbeda!</strong>`;
                submitBtn.disabled = true;
                document.getElementById('tanggal').classList.add('conflict-highlight');
                document.getElementById('id_lab').classList.add('conflict-highlight');
                document.getElementById('jam_mulai').classList.add('conflict-highlight');
                document.getElementById('jam_selesai').classList.add('conflict-highlight');
            } else {
                warningAlert.classList.remove('show');
                submitBtn.disabled = false;
                if (jamMulai && jamSelesai && jamMulai < jamSelesai && tanggal && labId) {
                    timeSlotInfo.innerHTML = `<i class="fas fa-check-circle text-green-500"></i> Waktu tersedia, silakan lanjutkan booking`;
                    timeSlotInfo.style.color = '#10b981';
                } else if (jamMulai && jamSelesai && jamMulai < jamSelesai) {
                    timeSlotInfo.innerHTML = `<i class="fas fa-info-circle text-blue-500"></i> Lengkapi tanggal dan lab untuk cek ketersediaan`;
                    timeSlotInfo.style.color = '#3b82f6';
                } else {
                    timeSlotInfo.innerHTML = '';
                }
            }
        }

        function updateEditWarning() {
            const tanggal = document.getElementById('edit_tanggal').value;
            const labId = document.getElementById('edit_id_lab').value;
            const jamMulai = document.getElementById('edit_jam_mulai').value;
            const jamSelesai = document.getElementById('edit_jam_selesai').value;
            const hariInput = document.getElementById('edit_hari');
            const submitBtn = document.getElementById('editForm').querySelector('button[type="submit"]');
            const warningAlert = document.getElementById('editWarningAlert');
            const warningMessage = document.getElementById('editWarningMessage');
            const timeSlotInfo = document.getElementById('editTimeSlotInfo');
            const dateInfo = document.getElementById('editDateInfo');

            if (tanggal) {
                const dayName = getDayFromDate(tanggal);
                if (dayName) {
                    hariInput.value = dayName;
                    const dateObj = new Date(tanggal);
                    const formattedDate = dateObj.toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'});
                    dateInfo.innerHTML = `<i class="fas fa-info-circle text-blue-500"></i> Tanggal ${formattedDate} adalah hari ${dayName}`;
                    dateInfo.style.color = '#3b82f6';
                } else {
                    dateInfo.innerHTML = `<i class="fas fa-exclamation-triangle text-yellow-500"></i> Tanggal tidak valid`;
                    dateInfo.style.color = '#eab308';
                }
            } else {
                dateInfo.innerHTML = '';
                if (hariInput) hariInput.value = '';
            }

            const editTanggal = document.getElementById('edit_tanggal');
            const editIdLab = document.getElementById('edit_id_lab');
            const editJamMulai = document.getElementById('edit_jam_mulai');
            const editJamSelesai = document.getElementById('edit_jam_selesai');

            if (editTanggal) editTanggal.classList.remove('conflict-highlight');
            if (editIdLab) editIdLab.classList.remove('conflict-highlight');
            if (editJamMulai) editJamMulai.classList.remove('conflict-highlight');
            if (editJamSelesai) editJamSelesai.classList.remove('conflict-highlight');

            if (jamMulai && jamSelesai && jamMulai >= jamSelesai) {
                warningAlert.classList.add('show');
                warningMessage.innerHTML = 'Jam selesai harus lebih besar dari jam mulai!';
                if (submitBtn) submitBtn.disabled = true;
                if (editJamSelesai) editJamSelesai.classList.add('conflict-highlight');
                return;
            }

            const result = checkTimeConflict(tanggal, labId, jamMulai, jamSelesai);

            if (result && result.conflict) {
                const statusText = result.status === 'pending' ? 'Menunggu Persetujuan' : (result.status === 'approved' ? 'Telah Disetujui' : 'Ditolak');
                const typeText = result.type === 'jadwal' ? 'Jadwal Tetap' : 'Pengajuan Booking';
                const labName = labNames[labId] || 'Lab';
                const formattedDate = new Date(result.tanggal).toLocaleDateString('id-ID');

                warningAlert.classList.add('show');
                warningMessage.innerHTML = `<strong>Laboratorium ${labName}</strong> sudah terbooking pada tanggal dan waktu yang sama!<br><br>
                <strong>📅 Tanggal:</strong> ${formattedDate}<br>
                <strong>📚 ${typeText}:</strong> ${result.mata_pelajaran}<br>
                <strong>👥 Kelas:</strong> ${result.kelas}<br>
                <strong>⏰ Waktu:</strong> ${result.jam_mulai.substring(0,5)} - ${result.jam_selesai.substring(0,5)}<br>
                <strong>📌 Status:</strong> ${statusText}<br>
                <strong>👤 Pemesan:</strong> ${result.pemesan || '-'}<br><br>
                <strong>❗ Silakan pilih tanggal, waktu atau laboratorium yang berbeda!</strong>`;
                if (submitBtn) submitBtn.disabled = true;
                if (editTanggal) editTanggal.classList.add('conflict-highlight');
                if (editIdLab) editIdLab.classList.add('conflict-highlight');
                if (editJamMulai) editJamMulai.classList.add('conflict-highlight');
                if (editJamSelesai) editJamSelesai.classList.add('conflict-highlight');
            } else {
                warningAlert.classList.remove('show');
                if (submitBtn) submitBtn.disabled = false;
                if (jamMulai && jamSelesai && jamMulai < jamSelesai && tanggal && labId) {
                    timeSlotInfo.innerHTML = `<i class="fas fa-check-circle text-green-500"></i> Waktu tersedia, silakan lanjutkan update booking`;
                    timeSlotInfo.style.color = '#10b981';
                } else if (jamMulai && jamSelesai && jamMulai < jamSelesai) {
                    timeSlotInfo.innerHTML = `<i class="fas fa-info-circle text-blue-500"></i> Lengkapi tanggal dan lab untuk cek ketersediaan`;
                    timeSlotInfo.style.color = '#3b82f6';
                } else {
                    timeSlotInfo.innerHTML = '';
                }
            }
        }

        document.getElementById('tanggal').addEventListener('change', updateWarning);
        document.getElementById('id_lab').addEventListener('change', updateWarning);
        document.getElementById('jam_mulai').addEventListener('input', updateWarning);
        document.getElementById('jam_selesai').addEventListener('input', updateWarning);

        const editTanggal = document.getElementById('edit_tanggal');
        const editIdLab = document.getElementById('edit_id_lab');
        const editJamMulai = document.getElementById('edit_jam_mulai');
        const editJamSelesai = document.getElementById('edit_jam_selesai');

        if (editTanggal) editTanggal.addEventListener('change', updateEditWarning);
        if (editIdLab) editIdLab.addEventListener('change', updateEditWarning);
        if (editJamMulai) editJamMulai.addEventListener('input', updateEditWarning);
        if (editJamSelesai) editJamSelesai.addEventListener('input', updateEditWarning);

        function openEditModal(id, mataPelajaran, hari, tanggal, kelas, idLab, jamMulai, jamSelesai) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_mata_pelajaran').value = mataPelajaran;
            document.getElementById('edit_hari').value = hari;
            document.getElementById('edit_tanggal').value = tanggal;
            document.getElementById('edit_kelas').value = kelas;
            document.getElementById('edit_id_lab').value = idLab;
            document.getElementById('edit_jam_mulai').value = jamMulai;
            document.getElementById('edit_jam_selesai').value = jamSelesai;
            document.getElementById('editModal').classList.add('active');
            const dayName = getDayFromDate(tanggal);
            if (dayName) document.getElementById('edit_hari').value = dayName;
            setTimeout(updateEditWarning, 100);
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) closeEditModal();
        }

        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            const jamMulai = document.getElementById('jam_mulai').value;
            const jamSelesai = document.getElementById('jam_selesai').value;
            const tanggal = document.getElementById('tanggal').value;
            const labId = document.getElementById('id_lab').value;

            if (!tanggal) {
                e.preventDefault();
                Swal.fire({icon: 'error', title: 'Gagal!', text: 'Silakan pilih tanggal booking!', confirmButtonColor: '#4f46e5'});
                return;
            }

            if (jamMulai >= jamSelesai) {
                e.preventDefault();
                Swal.fire({icon: 'error', title: 'Gagal!', text: 'Jam selesai harus lebih besar dari jam mulai!', confirmButtonColor: '#4f46e5'});
                return;
            }

            const result = checkTimeConflict(tanggal, labId, jamMulai, jamSelesai);

            if (result && result.conflict) {
                e.preventDefault();
                const statusText = result.status === 'pending' ? 'Menunggu Persetujuan' : (result.status === 'approved' ? 'Telah Disetujui' : 'Ditolak');
                const labName = labNames[labId] || 'Lab';
                const formattedDate = new Date(result.tanggal).toLocaleDateString('id-ID');
                Swal.fire({
                    icon: 'error',
                    title: '⚠️ Jadwal Bentrok!',
                    html: `<div style="text-align: left;"><p><strong>Laboratorium ${labName}</strong> sudah terbooking:</p>
                    <div style="background: #fef3c7; padding: 12px; border-radius: 8px; margin: 12px 0;">
                        <p><i class="fas fa-calendar-alt"></i> <strong>Tanggal:</strong> ${formattedDate}</p>
                        <p><i class="fas fa-clock"></i> <strong>Jam:</strong> ${result.jam_mulai.substring(0,5)} - ${result.jam_selesai.substring(0,5)}</p>
                        <p><i class="fas fa-book"></i> <strong>Mata Pelajaran:</strong> ${result.mata_pelajaran}</p>
                        <p><i class="fas fa-users"></i> <strong>Kelas:</strong> ${result.kelas}</p>
                        <p><i class="fas fa-tag"></i> <strong>Status:</strong> ${statusText}</p>
                    </div>
                    <p><strong>❗ Silakan pilih tanggal, waktu atau laboratorium yang berbeda!</strong></p></div>`,
                    confirmButtonColor: '#4f46e5',
                    confirmButtonText: 'Mengerti'
                });
            }
        });

        const today = new Date().toISOString().split('T')[0];
        const tanggalInput = document.getElementById('tanggal');
        if (tanggalInput) {
            tanggalInput.value = today;
            updateWarning();
        }

        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            const menuOverlay = document.getElementById('menuOverlay');
            if (mobileMenu && menuOverlay) {
                mobileMenu.classList.toggle('open');
                menuOverlay.classList.toggle('open');
                if (mobileMenu.classList.contains('open')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                }
            }
        }

        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                const mobileMenu = document.getElementById('mobileMenu');
                const menuOverlay = document.getElementById('menuOverlay');
                if (mobileMenu && mobileMenu.classList.contains('open')) {
                    mobileMenu.classList.remove('open');
                    menuOverlay.classList.remove('open');
                    document.body.style.overflow = '';
                }
            }
        });

        function setupMobileDropdown() {
            if (window.innerWidth <= 768) {
                const dropdownTriggers = document.querySelectorAll('.relative.group');
                dropdownTriggers.forEach(trigger => {
                    trigger.removeEventListener('click', trigger.clickHandler);
                    trigger.clickHandler = function(e) {
                        e.stopPropagation();
                        const dropdown = this.querySelector('.hidden.group-hover\\:block');
                        if (dropdown) {
                            dropdownTriggers.forEach(other => {
                                if (other !== trigger) {
                                    const otherDropdown = other.querySelector('.hidden.group-hover\\:block');
                                    if (otherDropdown) otherDropdown.classList.remove('block');
                                }
                            });
                            dropdown.classList.toggle('block');
                        }
                    };
                    trigger.addEventListener('click', trigger.clickHandler);
                });
                document.addEventListener('click', function(e) {
                    if (!e.target.closest('.relative.group')) {
                        dropdownTriggers.forEach(trigger => {
                            const dropdown = trigger.querySelector('.hidden.group-hover\\:block');
                            if (dropdown) dropdown.classList.remove('block');
                        });
                    }
                });
            }
        }

        setupMobileDropdown();
        window.addEventListener('resize', setupMobileDropdown);
    </script>
</body>

</html>