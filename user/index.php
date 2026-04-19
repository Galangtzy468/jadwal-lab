<?php
require_once "../config/middleware_user.php";
include "../config/koneksi.php";

// Query untuk mengambil data jadwal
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
ORDER BY FIELD(jadwal.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), jadwal.jam_mulai ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Dashboard Jadwal Laboratorium</title>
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
        
        /* Hero section dengan navbar transparan sempurna */
        .hero-section {
            position: relative;
            min-height: 400px;
        }
        
        /* Navbar transparan tanpa background */
        .transparent-navbar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 50;
            background: transparent;
            transition: all 0.3s ease;
        }
        
        /* Navbar saat di-scroll */
        .transparent-navbar.scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .transparent-navbar.scrolled .nav-link,
        .transparent-navbar.scrolled h1,
        .transparent-navbar.scrolled span:not(.absolute) {
            color: #4f46e5 !important;
        }
        
        .transparent-navbar.scrolled .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .transparent-navbar.scrolled button.bg-white\/20 {
            background: rgba(79, 70, 229, 0.1);
            color: #4f46e5;
        }
        
        .transparent-navbar.scrolled .bg-white\/20 {
            background: rgba(79, 70, 229, 0.1);
        }
        
        .transparent-navbar.scrolled .text-white {
            color: #4f46e5 !important;
        }
        
        /* Text navbar default (putih untuk di atas carousel) */
        .transparent-navbar .nav-link,
        .transparent-navbar h1,
        .transparent-navbar span:not(.absolute) {
            color: white !important;
        }
        
        .transparent-navbar .gradient-text {
            background: white;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .transparent-navbar button.bg-white\/20 {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }
        
        .transparent-navbar button.bg-white\/20:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        /* Carousel menjadi full width di hero section */
        .hero-carousel {
            position: relative;
            width: 100%;
            min-height: 400px;
        }
        
        .hero-carousel img {
            min-height: 400px;
            object-fit: cover;
        }
        
        /* Overlay gradient untuk carousel */
        .carousel-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.5) 0%, rgba(0,0,0,0.3) 100%);
            z-index: 1;
        }
        
        /* Card schedule menjadi lebih modern */
        .schedule-card {
            margin-top: -30px;
            position: relative;
            z-index: 10;
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        /* Table row hover effect */
        .table-row-hover:hover {
            background: linear-gradient(to right, rgba(99, 102, 241, 0.05), rgba(139, 92, 246, 0.05));
        }
        
        /* Responsive adjustments untuk mobile */
        @media (max-width: 768px) {
            .schedule-card {
                margin-top: -20px;
                border-radius: 1rem;
            }
            
            .hero-carousel {
                min-height: 300px;
            }
            
            .hero-carousel img {
                min-height: 300px;
            }
            
            .hero-section {
                min-height: 300px;
            }
            
            /* Ukuran font lebih kecil di mobile */
            h2.text-4xl {
                font-size: 1.5rem !important;
            }
            
            p.text-lg {
                font-size: 0.875rem !important;
            }
            
            /* Tombol navigasi carousel lebih kecil */
            button.w-12.h-12 {
                width: 2rem !important;
                height: 2rem !important;
            }
            
            /* Padding card lebih kecil */
            .schedule-card .bg-white {
                padding: 1rem !important;
            }
            
            /* Tabel dibuat horizontal scroll */
            .overflow-x-auto {
                -webkit-overflow-scrolling: touch;
            }
            
            /* Ukuran font tabel lebih kecil */
            table th, table td {
                padding: 0.75rem 0.5rem !important;
                font-size: 0.75rem !important;
            }
            
            /* Icon di tabel lebih kecil */
            table td .w-8.h-8 {
                width: 1.5rem !important;
                height: 1.5rem !important;
            }
            
            /* Badge hari lebih kecil */
            td .px-3.py-1 {
                padding: 0.25rem 0.5rem !important;
                font-size: 0.7rem !important;
            }
        }
        
        /* Untuk tablet */
        @media (min-width: 768px) and (max-width: 1024px) {
            .schedule-card {
                margin-top: -40px;
            }
            
            table th, table td {
                padding: 1rem 0.75rem !important;
                font-size: 0.875rem !important;
            }
        }
        
        /* Animasi fade in */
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
        
        /* Menu mobile drawer (untuk tampilan mobile) */
        .mobile-menu {
            position: fixed;
            top: 0;
            left: -280px;
            width: 280px;
            height: 100%;
            background: white;
            z-index: 100;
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
            z-index: 99;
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
                display: block !important;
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
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen">
    
    <!-- Hero Section dengan Carousel dan Navbar menyatu -->
    <div class="hero-section">
        <!-- Transparent Navbar (Tanpa Background) -->
        <nav class="transparent-navbar" id="navbar">
            <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6">
                <div class="flex justify-between items-center h-14 sm:h-16">
                    <div class="flex items-center space-x-2 sm:space-x-3">
                        <!-- Logo Komputer dengan efek modern -->
                        <div class="relative">
                            <div class="bg-white/20 backdrop-blur-sm p-1.5 sm:p-2 rounded-lg sm:rounded-xl">
                                <i class="fas fa-laptop-code text-white text-sm sm:text-xl"></i>
                            </div>
                            <!-- Efek dot indicator online -->
                            <div class="absolute -top-1 -right-1">
                                <span class="relative flex h-2 w-2 sm:h-3 sm:w-3">
                                    <span class="animate-ping-slow absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 sm:h-3 sm:w-3 bg-green-500"></span>
                                </span>
                            </div>
                        </div>
                        <h1 class="text-lg sm:text-2xl font-bold text-white">Lab Jadwal</h1>
                    </div>
                    
                    <div class="flex items-center space-x-3 sm:space-x-6">
                        <!-- Desktop Menu -->
                        <div class="desktop-menu hidden md:flex items-center space-x-4">
                            <a href="#" class="nav-link text-white font-medium flex items-center space-x-1 hover:text-indigo-200 transition text-sm">
                                <i class="fas fa-home"></i>
                                <span>Beranda</span>
                            </a>
                            <a href="jadwal.php" class="nav-link text-white/80 hover:text-white transition flex items-center space-x-1 text-sm">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Jadwal</span>
                            </a>
                            <a href="tentang.php" class="nav-link text-white/80 hover:text-white transition flex items-center space-x-1 text-sm">
                                <i class="fas fa-info-circle"></i>
                                <span>Tentang</span>
                            </a>
                            <a href="kontak.php" class="nav-link text-white/80 hover:text-white transition flex items-center space-x-1 text-sm">
                                <i class="fas fa-phone-alt"></i>
                                <span>Kontak</span>
                            </a>
                            <a href="booking_jadwal.php" class="nav-link text-white/80 hover:text-white transition flex items-center space-x-1 text-sm">
                                <i class="fas fa-bookmark"></i>
                                <span>Booking</span>
                            </a>
                        </div>
                        
                        <div class="flex items-center space-x-2 sm:space-x-3">
                            <button class="bg-white/20 backdrop-blur-sm p-1.5 sm:p-2 rounded-full text-white hover:bg-white/30 transition relative">
                                <i class="fas fa-bell text-xs sm:text-sm"></i>
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-3 w-3 sm:h-4 sm:w-4 flex items-center justify-center text-[10px] sm:text-xs">3</span>
                            </button>
                            
                            <!-- Mobile Menu Button -->
                            <button class="mobile-menu-button bg-white/20 backdrop-blur-sm p-1.5 sm:p-2 rounded-full text-white" onclick="toggleMobileMenu()">
                                <i class="fas fa-bars text-sm sm:text-base"></i>
                            </button>
                            
                            <div class="relative group">
                                <div class="flex items-center space-x-1 sm:space-x-2 cursor-pointer">
                                    <div class="w-7 h-7 sm:w-8 sm:h-8 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white font-semibold uppercase text-xs sm:text-sm">
                                        <?= substr($_SESSION['nama'] ?? 'U', 0, 1) ?>
                                    </div>
                                    <span class="hidden sm:block text-xs sm:text-sm font-medium text-white"><?= htmlspecialchars($_SESSION['nama'] ?? 'User') ?></span>
                                    <i class="fas fa-chevron-down text-white text-[10px] sm:text-xs"></i>
                                </div>
                                
                                <!-- Dropdown menu -->
                                <div class="absolute right-0 mt-2 w-40 sm:w-48 bg-white rounded-xl shadow-lg py-2 hidden group-hover:block z-50 border border-gray-100">
                                    <div class="px-3 sm:px-4 py-2 border-b border-gray-100 mb-1">
                                        <p class="text-[10px] sm:text-xs text-gray-500">Login sebagai</p>
                                        <p class="text-xs sm:text-sm font-semibold text-gray-800 truncate"><?= htmlspecialchars($_SESSION['nama'] ?? 'User') ?></p>
                                    </div>
                                    <?php if(isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'admin'): ?>
                                    <a href="../admin/index.php" class="block px-3 sm:px-4 py-2 text-xs sm:text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                                        <i class="fas fa-shield-alt mr-2 text-indigo-500 text-xs sm:text-sm"></i> Admin Panel
                                    </a>
                                    <?php endif; ?>
                                    <a href="../logout.php?role=user" class="block px-3 sm:px-4 py-2 text-xs sm:text-sm text-red-600 hover:bg-red-50 transition">
                                        <i class="fas fa-sign-out-alt mr-2 text-xs sm:text-sm"></i> Logout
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
                        <div class="bg-indigo-100 p-2 rounded-lg">
                            <i class="fas fa-laptop-code text-indigo-600"></i>
                        </div>
                        <span class="font-bold text-gray-800">Lab Jadwal</span>
                    </div>
                    <button onclick="toggleMobileMenu()" class="text-gray-400">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="flex items-center space-x-2 p-2 bg-gray-50 rounded-lg">
                    <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                        <span class="text-indigo-600 font-semibold text-sm uppercase"><?= substr($_SESSION['nama'] ?? 'U', 0, 1) ?></span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Login sebagai</p>
                        <p class="text-sm font-semibold text-gray-800"><?= htmlspecialchars($_SESSION['nama'] ?? 'User') ?></p>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <a href="#" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-50 transition mb-1">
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
        
        <!-- Carousel Section (Hero Carousel) -->
        <div class="hero-carousel">
            <!-- Slider container -->
            <div id="slider" class="flex transition-transform duration-500 ease-in-out">
                <!-- Slide 1 -->
                <div class="min-w-full relative">
                    <img src="https://images.unsplash.com/photo-1581093450021-4a7360e9a6b5?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" 
                         alt="Laboratorium 1" 
                         class="w-full h-[300px] sm:h-[400px] md:h-[500px] object-cover">
                    <div class="carousel-overlay"></div>
                    <div class="absolute inset-0 flex items-center justify-center z-10 px-4">
                        <div class="text-center text-white">
                            <h2 class="text-2xl sm:text-3xl md:text-5xl font-bold mb-2 sm:mb-4 animate-fade-in">Lab Komputer Terpadu</h2>
                            <p class="text-sm sm:text-base md:text-xl mb-3 sm:mb-6">Dilengkapi dengan 50 unit komputer spek tinggi</p>
                            <span class="bg-green-500 px-3 sm:px-6 py-1.5 sm:py-3 rounded-full text-xs sm:text-sm font-semibold inline-flex items-center shadow-lg">
                                <i class="fas fa-check-circle mr-1 sm:mr-2"></i> Tersedia
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 2 -->
                <div class="min-w-full relative">
                    <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" 
                         alt="Laboratorium 2" 
                         class="w-full h-[300px] sm:h-[400px] md:h-[500px] object-cover">
                    <div class="carousel-overlay"></div>
                    <div class="absolute inset-0 flex items-center justify-center z-10 px-4">
                        <div class="text-center text-white">
                            <h2 class="text-2xl sm:text-3xl md:text-5xl font-bold mb-2 sm:mb-4">Lab Kimia Organik</h2>
                            <p class="text-sm sm:text-base md:text-xl mb-3 sm:mb-6">Peralatan laboratorium kimia lengkap dan modern</p>
                            <span class="bg-yellow-500 px-3 sm:px-6 py-1.5 sm:py-3 rounded-full text-xs sm:text-sm font-semibold inline-flex items-center shadow-lg">
                                <i class="fas fa-clock mr-1 sm:mr-2"></i> Dalam Perawatan
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 3 -->
                <div class="min-w-full relative">
                    <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=2025&q=80" 
                         alt="Laboratorium 3" 
                         class="w-full h-[300px] sm:h-[400px] md:h-[500px] object-cover">
                    <div class="carousel-overlay"></div>
                    <div class="absolute inset-0 flex items-center justify-center z-10 px-4">
                        <div class="text-center text-white">
                            <h2 class="text-2xl sm:text-3xl md:text-5xl font-bold mb-2 sm:mb-4">Lab Fisika Dasar</h2>
                            <p class="text-sm sm:text-base md:text-xl mb-3 sm:mb-6">Alat praktikum fisika lengkap untuk penelitian</p>
                            <span class="bg-green-500 px-3 sm:px-6 py-1.5 sm:py-3 rounded-full text-xs sm:text-sm font-semibold inline-flex items-center shadow-lg">
                                <i class="fas fa-check-circle mr-1 sm:mr-2"></i> Tersedia
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 4 -->
                <div class="min-w-full relative">
                    <img src="https://images.unsplash.com/photo-1576086213369-97a306d36557?ixlib=rb-4.0.3&auto=format&fit=crop&w=2080&q=80" 
                         alt="Laboratorium 4" 
                         class="w-full h-[300px] sm:h-[400px] md:h-[500px] object-cover">
                    <div class="carousel-overlay"></div>
                    <div class="absolute inset-0 flex items-center justify-center z-10 px-4">
                        <div class="text-center text-white">
                            <h2 class="text-2xl sm:text-3xl md:text-5xl font-bold mb-2 sm:mb-4">Lab Biologi Molekuler</h2>
                            <p class="text-sm sm:text-base md:text-xl mb-3 sm:mb-6">Fasilitas penelitian biologi terkini</p>
                            <span class="bg-green-500 px-3 sm:px-6 py-1.5 sm:py-3 rounded-full text-xs sm:text-sm font-semibold inline-flex items-center shadow-lg">
                                <i class="fas fa-check-circle mr-1 sm:mr-2"></i> Tersedia
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Navigation buttons -->
            <button onclick="prevSlide()" class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white w-8 h-8 sm:w-12 sm:h-12 rounded-full flex items-center justify-center shadow-lg transition-all z-20">
                <i class="fas fa-chevron-left text-sm sm:text-xl"></i>
            </button>
            <button onclick="nextSlide()" class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white w-8 h-8 sm:w-12 sm:h-12 rounded-full flex items-center justify-center shadow-lg transition-all z-20">
                <i class="fas fa-chevron-right text-sm sm:text-xl"></i>
            </button>
            
            <!-- Indicators -->
            <div class="absolute bottom-3 sm:bottom-6 left-1/2 -translate-x-1/2 flex space-x-1.5 sm:space-x-2 z-20">
                <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-white rounded-full cursor-pointer hover:bg-white transition" onclick="goToSlide(0)"></div>
                <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-white/50 rounded-full cursor-pointer hover:bg-white transition" onclick="goToSlide(1)"></div>
                <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-white/50 rounded-full cursor-pointer hover:bg-white transition" onclick="goToSlide(2)"></div>
                <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-white/50 rounded-full cursor-pointer hover:bg-white transition" onclick="goToSlide(3)"></div>
            </div>
        </div>
    </div>

    <!-- Main Content Container -->
    <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6 pb-8 sm:pb-12">
        <!-- Schedule Table Card (overlapping carousel) -->
        <div class="schedule-card">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl p-3 sm:p-6 border border-indigo-100">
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
                                        <span class="whitespace-nowrap"><?php echo $data['jam_mulai']; ?> - <?php echo $data['jam_selesai']; ?></span>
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
    </div>

    <!-- JavaScript for Slider and Navbar Scroll Effect -->
    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('#slider > div');
        const totalSlides = slides.length;
        const slider = document.getElementById('slider');
        
        function updateSlider() {
            if (slider) {
                slider.style.transform = `translateX(-${currentSlide * 100}%)`;
            }
            
            // Update indicators
            const indicators = document.querySelectorAll('.absolute.bottom-3 .w-1\\.5, .absolute.bottom-6 .w-2');
            if (indicators.length > 0) {
                indicators.forEach((indicator, index) => {
                    if (index === currentSlide) {
                        indicator.classList.add('bg-white');
                        indicator.classList.remove('bg-white/50');
                    } else {
                        indicator.classList.remove('bg-white');
                        indicator.classList.add('bg-white/50');
                    }
                });
            }
        }
        
        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        }
        
        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateSlider();
        }
        
        function goToSlide(index) {
            currentSlide = index;
            updateSlider();
        }
        
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (navbar) {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }
        });
        
        // Auto slide every 5 seconds
        let autoSlideInterval = setInterval(nextSlide, 5000);
        
        // Pause auto slide on hover
        const sliderContainer = document.querySelector('.hero-carousel');
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', () => {
                clearInterval(autoSlideInterval);
            });
            
            sliderContainer.addEventListener('mouseleave', () => {
                autoSlideInterval = setInterval(nextSlide, 5000);
            });
        }
        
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
    </script>
</body>
</html>