<?php
require_once "../config/middleware_user.php";
include "../config/koneksi.php";

// Inisialisasi variabel pesan
$success_message = '';
$error_message = '';

if(isset($_POST['kirim'])){

    $nama = mysqli_real_escape_string($koneksi,$_POST['nama']);
    $email = mysqli_real_escape_string($koneksi,$_POST['email']);
    $telepon = mysqli_real_escape_string($koneksi,$_POST['telepon']);
    $subjek = mysqli_real_escape_string($koneksi,$_POST['subjek']);
    $pesan = mysqli_real_escape_string($koneksi,$_POST['pesan']);

    $query = mysqli_query($koneksi,"INSERT INTO kontak 
        (nama, email, telepon, subjek, pesan)
        VALUES
        ('$nama', '$email', '$telepon', '$subjek', '$pesan')
    ");

    if($query){
        $success_message = "Pesan berhasil dikirim! Terima kasih telah menghubungi kami.";
    }else{
        $error_message = "Pesan gagal dikirim. Silakan coba lagi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Kontak - Jadwal Laboratorium</title>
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
        
        /* Form focus effects */
        .form-input:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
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
            .contact-card {
                padding: 1rem !important;
            }
            .contact-card .w-16.h-16 {
                width: 3rem !important;
                height: 3rem !important;
            }
            .contact-card .w-16.h-16 i {
                font-size: 1.25rem !important;
            }
            .map-container {
                height: 250px !important;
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
                        <a href="tentang.php" class="text-gray-600 hover:text-indigo-600 transition flex items-center space-x-1 text-sm">
                            <i class="fas fa-info-circle"></i>
                            <span>Tentang</span>
                        </a>
                        <a href="#" class="text-indigo-600 font-medium flex items-center space-x-1 text-sm">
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
            <a href="tentang.php" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-50 transition mb-1">
                <i class="fas fa-info-circle w-5 text-indigo-500"></i>
                <span class="text-gray-700">Tentang</span>
            </a>
            <a href="#" class="flex items-center space-x-3 p-3 rounded-lg bg-indigo-50 text-indigo-600 transition mb-1">
                <i class="fas fa-phone-alt w-5 text-indigo-500"></i>
                <span class="font-medium">Kontak</span>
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
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-1 sm:mb-2">Hubungi Kami</h2>
                <p class="text-xs sm:text-sm text-gray-600 flex items-center">
                    <i class="fas fa-phone-alt text-indigo-500 mr-1 sm:mr-2 text-xs sm:text-sm"></i>
                    Kami siap membantu Anda 24/7
                </p>
            </div>
        </div>

        <!-- Contact Hero Section -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-8 mb-6 sm:mb-8 text-white slide-animation">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="md:w-2/3 mb-4 md:mb-0 text-center md:text-left">
                    <h3 class="text-xl sm:text-2xl font-bold mb-2 sm:mb-4">Butuh Bantuan?</h3>
                    <p class="text-indigo-100 text-sm sm:text-base mb-3 sm:mb-4">
                        Tim support kami siap membantu Anda dengan pertanyaan seputar penggunaan sistem, 
                        kendala teknis, atau informasi lainnya. Hubungi kami melalui form di bawah ini.
                    </p>
                    <div class="flex flex-wrap justify-center md:justify-start gap-2 sm:gap-4">
                        <span class="bg-white/20 px-2 sm:px-4 py-1 sm:py-2 rounded-full text-xs sm:text-sm font-semibold flex items-center">
                            <i class="fas fa-clock mr-1 sm:mr-2"></i> Response: &lt; 1 jam
                        </span>
                        <span class="bg-white/20 px-2 sm:px-4 py-1 sm:py-2 rounded-full text-xs sm:text-sm font-semibold flex items-center">
                            <i class="fas fa-headset mr-1 sm:mr-2"></i> 24/7 Support
                        </span>
                    </div>
                </div>
                <div class="md:w-1/3 text-center">
                    <div class="bg-white/20 w-20 h-20 sm:w-32 sm:h-32 rounded-full flex items-center justify-center mx-auto">
                        <i class="fas fa-headset text-3xl sm:text-5xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if($success_message): ?>
        <div class="mb-4 sm:mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-3 sm:p-4 rounded-lg flex items-center text-sm sm:text-base">
            <i class="fas fa-check-circle text-green-500 mr-2 sm:mr-3 text-base sm:text-xl"></i>
            <span><?php echo $success_message; ?></span>
        </div>
        <?php endif; ?>

        <?php if($error_message): ?>
        <div class="mb-4 sm:mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-3 sm:p-4 rounded-lg flex items-center text-sm sm:text-base">
            <i class="fas fa-exclamation-circle text-red-500 mr-2 sm:mr-3 text-base sm:text-xl"></i>
            <span><?php echo $error_message; ?></span>
        </div>
        <?php endif; ?>

        <!-- Contact Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
            <div class="contact-card bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 hover-scale border border-indigo-50 text-center">
                <div class="bg-indigo-100 w-12 h-12 sm:w-16 sm:h-16 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-3 sm:mb-4">
                    <i class="fas fa-phone-alt text-indigo-600 text-lg sm:text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800 mb-1 sm:mb-2 text-sm sm:text-base">Telepon</h3>
                <p class="text-gray-600 text-xs sm:text-sm mb-2 sm:mb-3">Senin - Jumat, 08:00 - 20:00</p>
                <p class="text-indigo-600 font-semibold text-sm sm:text-base">(021) 1234-5678</p>
            </div>

            <div class="contact-card bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 hover-scale border border-indigo-50 text-center">
                <div class="bg-purple-100 w-12 h-12 sm:w-16 sm:h-16 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-3 sm:mb-4">
                    <i class="fas fa-envelope text-purple-600 text-lg sm:text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800 mb-1 sm:mb-2 text-sm sm:text-base">Email</h3>
                <p class="text-gray-600 text-xs sm:text-sm mb-2 sm:mb-3">Response dalam 24 jam</p>
                <p class="text-indigo-600 font-semibold text-xs sm:text-sm break-all">support@labschedule.com</p>
            </div>

            <div class="contact-card bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 hover-scale border border-indigo-50 text-center">
                <div class="bg-pink-100 w-12 h-12 sm:w-16 sm:h-16 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-3 sm:mb-4">
                    <i class="fas fa-map-marker-alt text-pink-600 text-lg sm:text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800 mb-1 sm:mb-2 text-sm sm:text-base">Kantor Pusat</h3>
                <p class="text-gray-600 text-xs sm:text-sm mb-2 sm:mb-3">Jl. Pendidikan No. 123, Jakarta</p>
                <p class="text-indigo-600 font-semibold text-sm sm:text-base">Lihat Peta</p>
            </div>

            <div class="contact-card bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 hover-scale border border-indigo-50 text-center">
                <div class="bg-orange-100 w-12 h-12 sm:w-16 sm:h-16 rounded-xl sm:rounded-2xl flex items-center justify-center mx-auto mb-3 sm:mb-4">
                    <i class="fas fa-clock text-orange-600 text-lg sm:text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800 mb-1 sm:mb-2 text-sm sm:text-base">Jam Operasional</h3>
                <p class="text-gray-600 text-xs sm:text-sm mb-2 sm:mb-3">24/7 Online Support</p>
                <p class="text-indigo-600 font-semibold text-sm sm:text-base">Live Chat Tersedia</p>
            </div>
        </div>

        <!-- Contact Form & Info Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-8 mb-6 sm:mb-8">
            <!-- Contact Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-indigo-50">
                    <h3 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3 sm:mb-4 flex items-center">
                        <i class="fas fa-paper-plane text-indigo-600 mr-2 text-sm sm:text-base"></i>
                        Kirim Pesan
                    </h3>
                    
                    <form method="POST" class="space-y-3 sm:space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">
                                    <i class="fas fa-user text-indigo-400 mr-1 text-xs sm:text-sm"></i> Nama Lengkap
                                </label>
                                <input type="text" name="nama" required 
                                    placeholder="Masukkan nama lengkap" 
                                    class="w-full px-3 sm:px-4 py-1.5 sm:py-2 text-sm border border-gray-200 rounded-lg sm:rounded-xl focus:outline-none focus:border-indigo-300 form-input">
                            </div>
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">
                                    <i class="fas fa-envelope text-indigo-400 mr-1 text-xs sm:text-sm"></i> Email
                                </label>
                                <input type="email" name="email" required 
                                    placeholder="Masukkan email" 
                                    class="w-full px-3 sm:px-4 py-1.5 sm:py-2 text-sm border border-gray-200 rounded-lg sm:rounded-xl focus:outline-none focus:border-indigo-300 form-input">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">
                                    <i class="fas fa-phone text-indigo-400 mr-1 text-xs sm:text-sm"></i> No. Telepon
                                </label>
                                <input type="text" name="telepon" 
                                    placeholder="Masukkan no. telepon" 
                                    class="w-full px-3 sm:px-4 py-1.5 sm:py-2 text-sm border border-gray-200 rounded-lg sm:rounded-xl focus:outline-none focus:border-indigo-300 form-input">
                            </div>
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">
                                    <i class="fas fa-tag text-indigo-400 mr-1 text-xs sm:text-sm"></i> Subjek
                                </label>
                                <select name="subjek" class="w-full px-3 sm:px-4 py-1.5 sm:py-2 text-sm border border-gray-200 rounded-lg sm:rounded-xl focus:outline-none focus:border-indigo-300 form-input">
                                    <option value="Bantuan Teknis">Bantuan Teknis</option>
                                    <option value="Informasi Jadwal">Informasi Jadwal</option>
                                    <option value="Kerjasama">Kerjasama</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1 sm:mb-2">
                                <i class="fas fa-comment text-indigo-400 mr-1 text-xs sm:text-sm"></i> Pesan
                            </label>
                            <textarea name="pesan" rows="4" required
                                placeholder="Tulis pesan Anda..." 
                                class="w-full px-3 sm:px-4 py-1.5 sm:py-2 text-sm border border-gray-200 rounded-lg sm:rounded-xl focus:outline-none focus:border-indigo-300 form-input"></textarea>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" id="copy" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-3 h-3 sm:w-4 sm:h-4">
                            <label for="copy" class="ml-2 text-xs sm:text-sm text-gray-600">Kirim salinan ke email saya</label>
                        </div>
                        
                        <button type="submit" name="kirim" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg sm:rounded-xl hover:from-indigo-700 hover:to-purple-700 transition flex items-center space-x-2 shadow-lg shadow-indigo-200 text-sm sm:text-base">
                            <i class="fas fa-paper-plane text-xs sm:text-sm"></i>
                            <span>Kirim Pesan</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Quick Contact & Info -->
            <div class="lg:col-span-1">
                <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 text-white mb-4 sm:mb-6">
                    <h4 class="text-base sm:text-lg font-semibold mb-2 sm:mb-4 flex items-center">
                        <i class="fas fa-bolt mr-2"></i>
                        Response Cepat
                    </h4>
                    <p class="text-indigo-100 text-xs sm:text-sm mb-3 sm:mb-4">
                        Butuh bantuan segera? Hubungi kami melalui channel berikut:
                    </p>
                    <div class="space-y-2 sm:space-y-3 text-sm sm:text-base">
                        <div class="flex items-center">
                            <i class="fab fa-whatsapp w-5 sm:w-6 text-indigo-200"></i>
                            <span class="ml-2 text-xs sm:text-sm">+62 812-3456-7890</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fab fa-telegram w-5 sm:w-6 text-indigo-200"></i>
                            <span class="ml-2 text-xs sm:text-sm">@labschedule_support</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fab fa-line w-5 sm:w-6 text-indigo-200"></i>
                            <span class="ml-2 text-xs sm:text-sm">@labschedule_id</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-indigo-50">
                    <h4 class="text-base sm:text-lg font-semibold text-gray-800 mb-3 sm:mb-4 flex items-center">
                        <i class="fas fa-clock text-indigo-600 mr-2"></i>
                        Jam Operasional
                    </h4>
                    <div class="space-y-2 sm:space-y-3">
                        <div class="flex justify-between text-xs sm:text-sm">
                            <span class="text-gray-600">Senin - Kamis</span>
                            <span class="font-semibold text-gray-800">08:00 - 20:00</span>
                        </div>
                        <div class="flex justify-between text-xs sm:text-sm">
                            <span class="text-gray-600">Jumat</span>
                            <span class="font-semibold text-gray-800">08:00 - 17:00</span>
                        </div>
                        <div class="flex justify-between text-xs sm:text-sm">
                            <span class="text-gray-600">Sabtu</span>
                            <span class="font-semibold text-gray-800">09:00 - 15:00</span>
                        </div>
                        <div class="flex justify-between text-xs sm:text-sm">
                            <span class="text-gray-600">Minggu & Libur</span>
                            <span class="font-semibold text-red-600">Tutup</span>
                        </div>
                    </div>

                    <div class="mt-4 sm:mt-6 pt-4 sm:pt-6 border-t border-gray-100">
                        <h4 class="text-base sm:text-lg font-semibold text-gray-800 mb-3 sm:mb-4 flex items-center">
                            <i class="fas fa-share-alt text-indigo-600 mr-2"></i>
                            Ikuti Kami
                        </h4>
                        <div class="flex space-x-2 sm:space-x-3">
                            <a href="#" class="bg-indigo-100 w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center text-indigo-600 hover:bg-indigo-200 transition text-sm sm:text-base">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="bg-indigo-100 w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center text-indigo-600 hover:bg-indigo-200 transition text-sm sm:text-base">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="bg-indigo-100 w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center text-indigo-600 hover:bg-indigo-200 transition text-sm sm:text-base">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="bg-indigo-100 w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center text-indigo-600 hover:bg-indigo-200 transition text-sm sm:text-base">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 border border-indigo-50">
            <h3 class="text-base sm:text-xl font-semibold text-gray-800 mb-3 sm:mb-4 flex items-center">
                <i class="fas fa-map-marked-alt text-indigo-600 mr-2"></i>
                Lokasi Kami
            </h3>
            <div class="map-container relative h-64 sm:h-96 rounded-lg sm:rounded-xl overflow-hidden">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.6091242787!2d106.827154!3d-6.229728!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945b34bbf%3A0x5371bf0fdad786a2!2sJakarta!5e0!3m2!1sen!2sid!4v1620000000000!5m2!1sen!2sid"
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy"
                    class="absolute inset-0">
                </iframe>
            </div>
            <div class="mt-3 sm:mt-4 grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-4">
                <div class="flex items-center text-gray-600 text-xs sm:text-sm">
                    <i class="fas fa-building text-indigo-600 mr-2 text-xs sm:text-sm"></i>
                    <span>Gedung Laboratorium Terpadu Lt. 3</span>
                </div>
                <div class="flex items-center text-gray-600 text-xs sm:text-sm">
                    <i class="fas fa-train text-indigo-600 mr-2 text-xs sm:text-sm"></i>
                    <span>5 menit dari Stasiun MRT</span>
                </div>
                <div class="flex items-center text-gray-600 text-xs sm:text-sm">
                    <i class="fas fa-parking text-indigo-600 mr-2 text-xs sm:text-sm"></i>
                    <span>Area parkir luas tersedia</span>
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