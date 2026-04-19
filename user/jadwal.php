<?php
require_once "../config/middleware_user.php";
include "../config/koneksi.php";

$query = mysqli_query($koneksi,"
SELECT 
    jadwal.mata_pelajaran,
    jadwal.hari,
    jadwal.jam_mulai,
    jadwal.jam_selesai,
    jadwal.kelas,
    users.nama as nama_guru,
    lab.nama as nama_lab
FROM jadwal
LEFT JOIN users ON jadwal.id_user = users.id
LEFT JOIN lab ON jadwal.id_lab = lab.id
ORDER BY jadwal.hari ASC
");

// Fungsi untuk konversi waktu ke format 12 jam (AM/PM)
function formatJam12($time) {
    if (empty($time) || $time == '00:00:00') return '-';
    $timestamp = strtotime($time);
    return date('g:i A', $timestamp);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Jadwal Laboratorium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        /* Custom scrollbar */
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
        
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Hover effect */
        .table-row-hover:hover {
            background: linear-gradient(to right, rgba(99, 102, 241, 0.05), rgba(139, 92, 246, 0.05));
        }
        
        /* Animasi ping untuk logo */
        @keyframes ping {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            75%, 100% {
                transform: scale(2);
                opacity: 0;
            }
        }
        .animate-ping-slow {
            animation: ping 2s cubic-bezier(0, 0, 0.2, 1) infinite;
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
            box-shadow: 2px 0 20px rgba(0,0,0,0.1);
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
            background: rgba(0,0,0,0.5);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .menu-overlay.open {
            opacity: 1;
            visibility: visible;
        }
        
        /* Sembunyikan menu desktop di mobile */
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
            .mobile-menu, .menu-overlay {
                display: none !important;
            }
        }
        
        /* Responsive table */
        @media (max-width: 768px) {
            table th, table td {
                padding: 0.75rem 0.5rem !important;
                font-size: 0.7rem !important;
            }
            
            table td .w-8.h-8 {
                width: 1.5rem !important;
                height: 1.5rem !important;
            }
            
            table td .px-3.py-1 {
                padding: 0.25rem 0.5rem !important;
                font-size: 0.65rem !important;
            }
            
            h2.text-3xl {
                font-size: 1.5rem !important;
            }
            
            .bg-white.rounded-2xl {
                padding: 1rem !important;
            }
        }
        
        /* Smooth scroll untuk tabel */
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
                    <!-- Logo Komputer dengan efek modern -->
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
                    <!-- Desktop Menu -->
                    <div class="desktop-menu hidden md:flex items-center space-x-3 lg:space-x-4">
                        <a href="index.php" class="text-gray-600 hover:text-indigo-600 transition flex items-center space-x-1 text-sm">
                            <i class="fas fa-home"></i>
                            <span>Beranda</span>
                        </a>
                        <a href="#" class="text-indigo-600 font-medium flex items-center space-x-1 text-sm">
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
                        <a href="booking_jadwal.php" class="text-gray-600 hover:text-indigo-600 transition flex items-center space-x-1 text-sm">
                            <i class="fas fa-bookmark"></i>
                            <span>Booking</span>
                        </a>
                    </div>
                    
                    <div class="flex items-center space-x-2 sm:space-x-3">
                        <button class="bg-indigo-50 p-1.5 sm:p-2 rounded-full text-indigo-600 hover:bg-indigo-100 transition relative">
                            <i class="fas fa-bell text-xs sm:text-sm"></i>
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] rounded-full h-3 w-3 sm:h-4 sm:w-4 flex items-center justify-center">3</span>
                        </button>
                        
                        <!-- Mobile Menu Button -->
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
                            
                            <!-- Dropdown menu -->
                            <div class="absolute right-0 mt-2 w-40 sm:w-48 bg-white rounded-xl shadow-lg py-2 hidden group-hover:block z-50 border border-gray-100">
                                <div class="px-3 sm:px-4 py-2 border-b border-gray-100 mb-1">
                                    <p class="text-[10px] sm:text-xs text-gray-500">Login sebagai</p>
                                    <p class="text-xs sm:text-sm font-semibold text-gray-800 truncate"><?= htmlspecialchars($_SESSION['nama'] ?? 'User') ?></p>
                                </div>
                                <?php if(isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'admin'): ?>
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
            <a href="#" class="flex items-center space-x-3 p-3 rounded-lg bg-indigo-50 text-indigo-600 transition mb-1">
                <i class="fas fa-calendar-alt w-5 text-indigo-500"></i>
                <span class="font-medium">Jadwal</span>
            </a>
            <a href="tentang.php" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-50 transition mb-1">
                <i class="fas fa-info-circle w-5 text-indigo-500"></i>
                <span class="text-gray-700">Tentang</span>
            </a>
            <a href="kontak.php" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-50 transition mb-1">
                <i class="fas fa-phone-alt w-5 text-indigo-500"></i>
                <span class="text-gray-700">Kontak</span>
            </a>
            <a href="booking_jadwal.php" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-50 transition mb-1">
                <i class="fas fa-bookmark w-5 text-indigo-500"></i>
                <span class="text-gray-700">Booking</span>
            </a>
            <?php if(isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'admin'): ?>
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
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-1 sm:mb-2">Jadwal Laboratorium</h2>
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
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ];
                    
                    echo $hari_indonesia[date('l')] . ', ' . $tanggal . ' ' . $bulan_indonesia[$bulan] . ' ' . $tahun;
                    ?>
                </p>
            </div>
        </div>

        <!-- Schedule Table -->
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg p-3 sm:p-6 border border-indigo-50">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 sm:mb-6 gap-3 sm:gap-0">
                <h3 class="text-base sm:text-xl font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-table text-indigo-600 mr-2 text-sm sm:text-base"></i>
                    Jadwal Penggunaan Laboratorium
                </h3>
                <div class="flex space-x-2">
                    <button class="bg-indigo-50 text-indigo-600 px-2 sm:px-4 py-1.5 sm:py-2 rounded-lg sm:rounded-xl hover:bg-indigo-100 transition text-xs sm:text-sm flex items-center">
                        <i class="fas fa-chevron-left mr-1 text-[10px] sm:text-xs"></i> Sebelumnya
                    </button>
                    <button class="bg-indigo-50 text-indigo-600 px-2 sm:px-4 py-1.5 sm:py-2 rounded-lg sm:rounded-xl hover:bg-indigo-100 transition text-xs sm:text-sm flex items-center">
                        Selanjutnya <i class="fas fa-chevron-right ml-1 text-[10px] sm:text-xs"></i>
                    </button>
                </div>
            </div>
            
            <div class="overflow-x-auto" style="-webkit-overflow-scrolling: touch;">
                <table class="min-w-[640px] sm:min-w-full w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                            <th class="py-2 sm:py-4 px-2 sm:px-4 text-left rounded-tl-lg sm:rounded-tl-xl text-xs sm:text-sm">No</th>
                            <th class="py-2 sm:py-4 px-2 sm:px-4 text-left text-xs sm:text-sm">Mata Pelajaran</th>
                            <th class="py-2 sm:py-4 px-2 sm:px-4 text-left text-xs sm:text-sm">Guru</th>
                            <th class="py-2 sm:py-4 px-2 sm:px-4 text-left text-xs sm:text-sm">Hari</th>
                            <th class="py-2 sm:py-4 px-2 sm:px-4 text-left text-xs sm:text-sm">Jam</th>
                            <th class="py-2 sm:py-4 px-2 sm:px-4 text-left text-xs sm:text-sm">Kelas</th>
                            <th class="py-2 sm:py-4 px-2 sm:px-4 text-left rounded-tr-lg sm:rounded-tr-xl text-xs sm:text-sm">Laboratorium</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($data = mysqli_fetch_assoc($query)){
                            
                            // Warna berdasarkan hari
                            $hari_color = '';
                            switch($data['hari']) {
                                case 'Senin':
                                    $hari_color = 'bg-blue-100 text-blue-600';
                                    break;
                                case 'Selasa':
                                    $hari_color = 'bg-green-100 text-green-600';
                                    break;
                                case 'Rabu':
                                    $hari_color = 'bg-yellow-100 text-yellow-600';
                                    break;
                                case 'Kamis':
                                    $hari_color = 'bg-purple-100 text-purple-600';
                                    break;
                                case 'Jumat':
                                    $hari_color = 'bg-pink-100 text-pink-600';
                                    break;
                                case 'Sabtu':
                                    $hari_color = 'bg-orange-100 text-orange-600';
                                    break;
                                default:
                                    $hari_color = 'bg-gray-100 text-gray-600';
                            }
                        ?>
                        <tr class="border-b border-gray-100 table-row-hover">
                            <td class="py-2 sm:py-4 px-2 sm:px-4 font-medium text-center text-xs sm:text-sm"><?php echo $no++; ?></td>
                            <td class="py-2 sm:py-4 px-2 sm:px-4">
                                <div class="flex items-center">
                                    <div class="w-6 h-6 sm:w-8 sm:h-8 bg-indigo-100 rounded-full flex items-center justify-center mr-2 sm:mr-3">
                                        <i class="fas fa-book text-indigo-600 text-[10px] sm:text-sm"></i>
                                    </div>
                                    <span class="font-medium text-gray-800 text-xs sm:text-sm"><?php echo htmlspecialchars($data['mata_pelajaran']); ?></span>
                                </div>
                            </td>
                            <td class="py-2 sm:py-4 px-2 sm:px-4">
                                <div class="flex items-center text-xs sm:text-sm">
                                    <i class="fas fa-user-circle text-gray-400 mr-1 sm:mr-2 text-[10px] sm:text-xs"></i>
                                    <?php echo htmlspecialchars($data['nama_guru']); ?>
                                </div>
                            </td>
                            <td class="py-2 sm:py-4 px-2 sm:px-4">
                                <span class="<?php echo $hari_color; ?> px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-semibold whitespace-nowrap">
                                    <i class="far fa-calendar-alt mr-0.5 sm:mr-1"></i>
                                    <?php echo $data['hari']; ?>
                                </span>
                            </td>
                            <td class="py-2 sm:py-4 px-2 sm:px-4">
                                <div class="flex items-center text-[10px] sm:text-sm">
                                    <i class="far fa-clock text-indigo-400 mr-1 sm:mr-2"></i>
                                    <span class="whitespace-nowrap">
                                    <?php 
                                    $jam_mulai = formatJam12($data['jam_mulai']);
                                    $jam_selesai = formatJam12($data['jam_selesai']);
                                    echo $jam_mulai . ' - ' . $jam_selesai;
                                    ?>
                                    </span>
                                </div>
                            </td>
                            <td class="py-2 sm:py-4 px-2 sm:px-4">
                                <span class="bg-gray-100 text-gray-600 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-semibold whitespace-nowrap">
                                    <i class="fas fa-users mr-0.5 sm:mr-1"></i>
                                    <?php echo htmlspecialchars($data['kelas']); ?>
                                </span>
                            </td>
                            <td class="py-2 sm:py-4 px-2 sm:px-4">
                                <div class="flex items-center text-xs sm:text-sm">
                                    <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-green-500 rounded-full mr-1 sm:mr-2"></div>
                                    <span class="font-medium text-gray-800"><?php echo htmlspecialchars($data['nama_lab']); ?></span>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                        
                        <?php if(mysqli_num_rows($query) == 0): ?>
                        <tr>
                            <td colspan="7" class="py-6 sm:py-8 text-center text-gray-500 text-xs sm:text-sm">
                                <i class="fas fa-calendar-times text-2xl sm:text-4xl mb-1 sm:mb-2 block"></i>
                                Belum ada jadwal laboratorium
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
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
        // Mobile menu toggle function
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            const menuOverlay = document.getElementById('menuOverlay');
            if (mobileMenu && menuOverlay) {
                mobileMenu.classList.toggle('open');
                menuOverlay.classList.toggle('open');
                // Prevent body scroll when menu is open
                if (mobileMenu.classList.contains('open')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                }
            }
        }
        
        // Close mobile menu on window resize if open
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
        
        // Touch-friendly dropdown untuk mobile
        function setupMobileDropdown() {
            if (window.innerWidth <= 768) {
                const dropdownTriggers = document.querySelectorAll('.relative.group');
                dropdownTriggers.forEach(trigger => {
                    // Remove existing listener to avoid duplicates
                    trigger.removeEventListener('click', trigger.clickHandler);
                    // Add new listener
                    trigger.clickHandler = function(e) {
                        e.stopPropagation();
                        const dropdown = this.querySelector('.hidden.group-hover\\:block');
                        if (dropdown) {
                            // Close other dropdowns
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
                
                // Close dropdown when clicking outside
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
        
        // Run on load and resize
        setupMobileDropdown();
        window.addEventListener('resize', setupMobileDropdown);
    </script>
</body>
</html>