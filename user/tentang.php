<?php
require_once "../config/middleware_user.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Tentang - Jadwal Laboratorium</title>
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
        
        /* Animations */
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .slide-animation {
            animation: slideIn 0.5s ease-out;
        }
        
        .hover-scale {
            transition: transform 0.3s ease;
        }
        
        .hover-scale:hover {
            transform: scale(1.02);
        }
        
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .text-3xl {
                font-size: 1.5rem !important;
            }
            .text-2xl {
                font-size: 1.25rem !important;
            }
            .text-xl {
                font-size: 1.125rem !important;
            }
            .rounded-2xl {
                border-radius: 1rem !important;
            }
            .stats-card {
                padding: 1rem !important;
            }
            .stats-card h3 {
                font-size: 1.5rem !important;
            }
            .team-card {
                padding: 1rem !important;
            }
        }
        
        /* Smooth scroll */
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
                        <a href="jadwal.php" class="text-gray-600 hover:text-indigo-600 transition flex items-center space-x-1 text-sm">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Jadwal</span>
                        </a>
                        <a href="tentang.php" class="text-indigo-600 font-medium flex items-center space-x-1 text-sm">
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
            <a href="jadwal.php" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-50 transition mb-1">
                <i class="fas fa-calendar-alt w-5 text-indigo-500"></i>
                <span class="text-gray-700">Jadwal</span>
            </a>
            <a href="#" class="flex items-center space-x-3 p-3 rounded-lg bg-indigo-50 text-indigo-600 transition mb-1">
                <i class="fas fa-info-circle w-5 text-indigo-500"></i>
                <span class="font-medium">Tentang</span>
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
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-1 sm:mb-2">Tentang LabSchedule</h2>
                <p class="text-xs sm:text-sm text-gray-600 flex items-center">
                    <i class="fas fa-info-circle text-indigo-500 mr-1 sm:mr-2 text-xs sm:text-sm"></i>
                    Informasi lengkap tentang sistem manajemen laboratorium
                </p>
            </div>
        </div>

        <!-- About Hero Section -->
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-8 mb-6 sm:mb-8 border border-indigo-50 slide-animation">
            <div class="flex flex-col md:flex-row items-center gap-4 sm:gap-8">
                <div class="md:w-1/3 text-center md:text-left">
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-4 sm:p-6 rounded-2xl inline-block">
                        <i class="fas fa-laptop-code text-white text-4xl sm:text-6xl"></i>
                    </div>
                </div>
                <div class="md:w-2/3">
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3 sm:mb-4 text-center md:text-left">Sistem Manajemen Laboratorium Terintegrasi</h3>
                    <p class="text-sm sm:text-base text-gray-600 mb-3 sm:mb-4 leading-relaxed text-center md:text-left">
                        LabSchedule adalah platform manajemen jadwal laboratorium yang dikembangkan untuk memudahkan pengelolaan dan pemantauan penggunaan laboratorium di lingkungan akademik. Dengan sistem ini, admin dapat mengelola jadwal, memantau penggunaan, dan menghasilkan laporan secara efisien.
                    </p>
                    <div class="flex flex-wrap justify-center md:justify-start gap-2 sm:gap-4">
                        <span class="bg-indigo-100 text-indigo-600 px-2 sm:px-4 py-1 sm:py-2 rounded-full text-xs sm:text-sm font-semibold">✓ Mudah Digunakan</span>
                        <span class="bg-indigo-100 text-indigo-600 px-2 sm:px-4 py-1 sm:py-2 rounded-full text-xs sm:text-sm font-semibold">✓ Real-time Update</span>
                        <span class="bg-indigo-100 text-indigo-600 px-2 sm:px-4 py-1 sm:py-2 rounded-full text-xs sm:text-sm font-semibold">✓ Laporan Otomatis</span>
                        <span class="bg-indigo-100 text-indigo-600 px-2 sm:px-4 py-1 sm:py-2 rounded-full text-xs sm:text-sm font-semibold">✓ Notifikasi</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
            <div class="stats-card bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 hover-scale border border-indigo-50">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-xs sm:text-sm">Total Lab</p>
                        <h3 class="text-2xl sm:text-3xl font-bold text-gray-800">8</h3>
                        <p class="text-green-500 text-xs sm:text-sm mt-1 sm:mt-2 flex items-center">
                            <i class="fas fa-arrow-up mr-1 text-xs"></i> Terintegrasi
                        </p>
                    </div>
                    <div class="bg-indigo-100 p-2 sm:p-4 rounded-xl sm:rounded-2xl">
                        <i class="fas fa-laptop-code text-indigo-600 text-xl sm:text-3xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="stats-card bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 hover-scale border border-indigo-50">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-xs sm:text-sm">Tahun Berdiri</p>
                        <h3 class="text-2xl sm:text-3xl font-bold text-gray-800">2024</h3>
                        <p class="text-blue-500 text-xs sm:text-sm mt-1 sm:mt-2 flex items-center">
                            <i class="fas fa-calendar mr-1 text-xs"></i> 1 tahun service
                        </p>
                    </div>
                    <div class="bg-purple-100 p-2 sm:p-4 rounded-xl sm:rounded-2xl">
                        <i class="fas fa-calendar-alt text-purple-600 text-xl sm:text-3xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="stats-card bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 hover-scale border border-indigo-50">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-xs sm:text-sm">Total Pengguna</p>
                        <h3 class="text-2xl sm:text-3xl font-bold text-gray-800">156</h3>
                        <p class="text-green-500 text-xs sm:text-sm mt-1 sm:mt-2 flex items-center">
                            <i class="fas fa-user-plus mr-1 text-xs"></i> +12 bulan ini
                        </p>
                    </div>
                    <div class="bg-pink-100 p-2 sm:p-4 rounded-xl sm:rounded-2xl">
                        <i class="fas fa-users text-pink-600 text-xl sm:text-3xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="stats-card bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 hover-scale border border-indigo-50">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-xs sm:text-sm">Total Jadwal</p>
                        <h3 class="text-2xl sm:text-3xl font-bold text-gray-800">1.234</h3>
                        <p class="text-indigo-500 text-xs sm:text-sm mt-1 sm:mt-2 flex items-center">
                            <i class="fas fa-check-circle mr-1 text-xs"></i> Termanajemen
                        </p>
                    </div>
                    <div class="bg-orange-100 p-2 sm:p-4 rounded-xl sm:rounded-2xl">
                        <i class="fas fa-clock text-orange-600 text-xl sm:text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Visi Misi Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mb-6 sm:mb-8">
            <!-- Visi Card -->
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-indigo-50 hover-scale">
                <div class="flex items-center mb-3 sm:mb-4">
                    <div class="bg-purple-100 p-2 sm:p-3 rounded-lg sm:rounded-xl mr-3 sm:mr-4">
                        <i class="fas fa-eye text-purple-600 text-lg sm:text-2xl"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800">Visi</h3>
                </div>
                <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                    Menjadi sistem manajemen laboratorium terdepan yang mendukung terciptanya ekosistem akademik yang modern, terintegrasi, dan berkelanjutan di Indonesia.
                </p>
                <div class="mt-3 sm:mt-4 pt-3 sm:pt-4 border-t border-gray-100">
                    <ul class="space-y-1 sm:space-y-2">
                        <li class="flex items-center text-xs sm:text-sm text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-2 text-xs sm:text-sm"></i>
                            Modern dan inovatif
                        </li>
                        <li class="flex items-center text-xs sm:text-sm text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-2 text-xs sm:text-sm"></i>
                            Terintegrasi dengan sistem kampus
                        </li>
                        <li class="flex items-center text-xs sm:text-sm text-gray-600">
                            <i class="fas fa-check-circle text-green-500 mr-2 text-xs sm:text-sm"></i>
                            Berkelanjutan dan adaptif
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Misi Card -->
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-indigo-50 hover-scale">
                <div class="flex items-center mb-3 sm:mb-4">
                    <div class="bg-indigo-100 p-2 sm:p-3 rounded-lg sm:rounded-xl mr-3 sm:mr-4">
                        <i class="fas fa-bullseye text-indigo-600 text-lg sm:text-2xl"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800">Misi</h3>
                </div>
                <p class="text-sm sm:text-base text-gray-600 leading-relaxed mb-3 sm:mb-4">
                    Menyediakan platform manajemen jadwal laboratorium yang efisien, transparan, dan mudah digunakan.
                </p>
                <ul class="space-y-2 sm:space-y-3">
                    <li class="flex items-start text-xs sm:text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5 text-xs sm:text-sm"></i>
                        <span>Mengembangkan sistem yang user-friendly dan mudah diakses</span>
                    </li>
                    <li class="flex items-start text-xs sm:text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5 text-xs sm:text-sm"></i>
                        <span>Menyediakan fitur real-time monitoring untuk pengelolaan lab</span>
                    </li>
                    <li class="flex items-start text-xs sm:text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5 text-xs sm:text-sm"></i>
                        <span>Mendukung kegiatan akademik dan penelitian dengan teknologi terkini</span>
                    </li>
                    <li class="flex items-start text-xs sm:text-sm text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-2 mt-0.5 text-xs sm:text-sm"></i>
                        <span>Memberikan layanan support yang responsif dan profesional</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Features Section -->
        <div class="mb-6 sm:mb-8">
            <h3 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3 sm:mb-4 flex items-center">
                <i class="fas fa-cogs text-indigo-600 mr-2 text-sm sm:text-base"></i>
                Fitur Unggulan
            </h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                <div class="bg-white rounded-lg sm:rounded-xl shadow-lg p-4 sm:p-6 border border-indigo-50 hover-scale">
                    <div class="bg-indigo-100 w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                        <i class="fas fa-calendar-check text-indigo-600 text-base sm:text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1 sm:mb-2 text-sm sm:text-base">Manajemen Jadwal</h4>
                    <p class="text-gray-600 text-xs sm:text-sm">Kelola jadwal laboratorium dengan mudah, atur waktu, dan hindari bentrok jadwal.</p>
                </div>

                <div class="bg-white rounded-lg sm:rounded-xl shadow-lg p-4 sm:p-6 border border-indigo-50 hover-scale">
                    <div class="bg-purple-100 w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                        <i class="fas fa-chart-line text-purple-600 text-base sm:text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1 sm:mb-2 text-sm sm:text-base">Statistik Real-time</h4>
                    <p class="text-gray-600 text-xs sm:text-sm">Pantau penggunaan laboratorium secara real-time dengan grafik dan laporan detail.</p>
                </div>

                <div class="bg-white rounded-lg sm:rounded-xl shadow-lg p-4 sm:p-6 border border-indigo-50 hover-scale">
                    <div class="bg-pink-100 w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                        <i class="fas fa-bell text-pink-600 text-base sm:text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1 sm:mb-2 text-sm sm:text-base">Notifikasi Cerdas</h4>
                    <p class="text-gray-600 text-xs sm:text-sm">Dapatkan pemberitahuan otomatis untuk jadwal, pengingat, dan perubahan status.</p>
                </div>

                <div class="bg-white rounded-lg sm:rounded-xl shadow-lg p-4 sm:p-6 border border-indigo-50 hover-scale">
                    <div class="bg-orange-100 w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                        <i class="fas fa-file-export text-orange-600 text-base sm:text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1 sm:mb-2 text-sm sm:text-base">Export Laporan</h4>
                    <p class="text-gray-600 text-xs sm:text-sm">Export data jadwal ke berbagai format seperti PDF, Excel, atau CSV.</p>
                </div>

                <div class="bg-white rounded-lg sm:rounded-xl shadow-lg p-4 sm:p-6 border border-indigo-50 hover-scale">
                    <div class="bg-green-100 w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                        <i class="fas fa-users-cog text-green-600 text-base sm:text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1 sm:mb-2 text-sm sm:text-base">Multi-level User</h4>
                    <p class="text-gray-600 text-xs sm:text-sm">Dukungan untuk berbagai level pengguna dengan hak akses berbeda.</p>
                </div>

                <div class="bg-white rounded-lg sm:rounded-xl shadow-lg p-4 sm:p-6 border border-indigo-50 hover-scale">
                    <div class="bg-blue-100 w-9 h-9 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                        <i class="fas fa-mobile-alt text-blue-600 text-base sm:text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1 sm:mb-2 text-sm sm:text-base">Responsive Design</h4>
                    <p class="text-gray-600 text-xs sm:text-sm">Akses sistem dari berbagai perangkat dengan tampilan yang optimal.</p>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="mb-6 sm:mb-8">
            <h3 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3 sm:mb-4 flex items-center">
                <i class="fas fa-users text-indigo-600 mr-2 text-sm sm:text-base"></i>
                Tim Pengembang
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <div class="team-card bg-white rounded-lg sm:rounded-xl shadow-lg p-4 sm:p-6 text-center border border-indigo-50 hover-scale">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full mx-auto mb-3 sm:mb-4 flex items-center justify-center text-white text-xl sm:text-2xl font-bold">
                        BS
                    </div>
                    <h4 class="font-semibold text-gray-800 text-sm sm:text-base">Budi Santoso</h4>
                    <p class="text-indigo-600 text-xs sm:text-sm mb-2">Lead Developer</p>
                    <div class="flex justify-center space-x-2 text-gray-400">
                        <a href="#" class="hover:text-indigo-600"><i class="fab fa-github text-sm sm:text-base"></i></a>
                        <a href="#" class="hover:text-indigo-600"><i class="fab fa-linkedin text-sm sm:text-base"></i></a>
                    </div>
                </div>

                <div class="team-card bg-white rounded-lg sm:rounded-xl shadow-lg p-4 sm:p-6 text-center border border-indigo-50 hover-scale">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full mx-auto mb-3 sm:mb-4 flex items-center justify-center text-white text-xl sm:text-2xl font-bold">
                        SA
                    </div>
                    <h4 class="font-semibold text-gray-800 text-sm sm:text-base">Siti Aminah</h4>
                    <p class="text-indigo-600 text-xs sm:text-sm mb-2">UI/UX Designer</p>
                    <div class="flex justify-center space-x-2 text-gray-400">
                        <a href="#" class="hover:text-indigo-600"><i class="fab fa-github text-sm sm:text-base"></i></a>
                        <a href="#" class="hover:text-indigo-600"><i class="fab fa-linkedin text-sm sm:text-base"></i></a>
                    </div>
                </div>

                <div class="team-card bg-white rounded-lg sm:rounded-xl shadow-lg p-4 sm:p-6 text-center border border-indigo-50 hover-scale">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full mx-auto mb-3 sm:mb-4 flex items-center justify-center text-white text-xl sm:text-2xl font-bold">
                        AH
                    </div>
                    <h4 class="font-semibold text-gray-800 text-sm sm:text-base">Ahmad Hidayat</h4>
                    <p class="text-indigo-600 text-xs sm:text-sm mb-2">Backend Developer</p>
                    <div class="flex justify-center space-x-2 text-gray-400">
                        <a href="#" class="hover:text-indigo-600"><i class="fab fa-github text-sm sm:text-base"></i></a>
                        <a href="#" class="hover:text-indigo-600"><i class="fab fa-linkedin text-sm sm:text-base"></i></a>
                    </div>
                </div>

                <div class="team-card bg-white rounded-lg sm:rounded-xl shadow-lg p-4 sm:p-6 text-center border border-indigo-50 hover-scale">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full mx-auto mb-3 sm:mb-4 flex items-center justify-center text-white text-xl sm:text-2xl font-bold">
                        RW
                    </div>
                    <h4 class="font-semibold text-gray-800 text-sm sm:text-base">Rina Wijaya</h4>
                    <p class="text-indigo-600 text-xs sm:text-sm mb-2">Frontend Developer</p>
                    <div class="flex justify-center space-x-2 text-gray-400">
                        <a href="#" class="hover:text-indigo-600"><i class="fab fa-github text-sm sm:text-base"></i></a>
                        <a href="#" class="hover:text-indigo-600"><i class="fab fa-linkedin text-sm sm:text-base"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Section -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-8 text-white">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
                <div>
                    <h3 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4">Hubungi Kami</h3>
                    <p class="text-sm sm:text-base text-indigo-100 mb-4 sm:mb-6">Ada pertanyaan? Silakan hubungi tim kami untuk informasi lebih lanjut.</p>
                    
                    <div class="space-y-3 sm:space-y-4">
                        <div class="flex items-center text-sm sm:text-base">
                            <i class="fas fa-map-marker-alt w-5 sm:w-6 text-indigo-200"></i>
                            <span class="ml-2 sm:ml-3">Jl. Pendidikan No. 123, Jakarta</span>
                        </div>
                        <div class="flex items-center text-sm sm:text-base">
                            <i class="fas fa-phone w-5 sm:w-6 text-indigo-200"></i>
                            <span class="ml-2 sm:ml-3">(021) 1234-5678</span>
                        </div>
                        <div class="flex items-center text-sm sm:text-base">
                            <i class="fas fa-envelope w-5 sm:w-6 text-indigo-200"></i>
                            <span class="ml-2 sm:ml-3">info@labschedule.com</span>
                        </div>
                        <div class="flex items-center text-sm sm:text-base">
                            <i class="fas fa-globe w-5 sm:w-6 text-indigo-200"></i>
                            <span class="ml-2 sm:ml-3">www.labschedule.com</span>
                        </div>
                    </div>

                    <div class="flex space-x-3 sm:space-x-4 mt-4 sm:mt-6">
                        <a href="#" class="bg-white/20 w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center hover:bg-white/30 transition text-sm sm:text-base">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="bg-white/20 w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center hover:bg-white/30 transition text-sm sm:text-base">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="bg-white/20 w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center hover:bg-white/30 transition text-sm sm:text-base">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="bg-white/20 w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center hover:bg-white/30 transition text-sm sm:text-base">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

                <div class="bg-white/10 rounded-lg sm:rounded-xl p-4 sm:p-6 backdrop-blur-sm">
                    <h4 class="text-lg sm:text-xl font-semibold mb-3 sm:mb-4">Jam Operasional</h4>
                    <div class="space-y-2 sm:space-y-3 text-sm sm:text-base">
                        <div class="flex justify-between">
                            <span>Senin - Jumat</span>
                            <span class="font-semibold">08:00 - 20:00</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Sabtu</span>
                            <span class="font-semibold">09:00 - 15:00</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Minggu</span>
                            <span class="font-semibold">Tutup</span>
                        </div>
                    </div>
                    
                    <div class="mt-4 sm:mt-6 pt-4 sm:pt-6 border-t border-white/20">
                        <h4 class="text-lg sm:text-xl font-semibold mb-3 sm:mb-4">Layanan Darurat</h4>
                        <div class="flex items-center text-sm sm:text-base">
                            <i class="fas fa-phone-alt mr-2 sm:mr-3"></i>
                            <span class="text-base sm:text-xl font-bold">+62 812-3456-7890</span>
                        </div>
                    </div>
                </div>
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