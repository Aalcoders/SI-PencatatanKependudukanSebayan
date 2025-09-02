<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Retrieve welcome message, with a fallback for testing
$welcome_message = $_SESSION['welcome_message'] ?? 'Selamat datang di Sistem Pencatatan Kependudukan Desa Sebayan!';
?>

<?php
$koneksi = new mysqli("localhost", "root", "", "penduduk_sebayan");

// Total Penduduk
$total_penduduk = $koneksi->query("SELECT COUNT(*) AS jumlah FROM penduduk")->fetch_assoc()['jumlah'];

// Total Keluarga
$total_keluarga = $koneksi->query("SELECT COUNT(*) AS jumlah FROM keluarga")->fetch_assoc()['jumlah'];

// Total KK
$total_kartuKeluarga = $koneksi->query("SELECT COUNT(*) AS jumlah FROM anggotakeluarga")->fetch_assoc()['jumlah'];

// Jumlah Penduduk Laki-laki
$jumlah_laki = $koneksi->query("SELECT COUNT(*) AS jumlah FROM penduduk WHERE jenis_kelamin = 'Laki-laki'")->fetch_assoc()['jumlah'];

// Jumlah Penduduk Perempuan
$jumlah_perempuan = $koneksi->query("SELECT COUNT(*) AS jumlah FROM penduduk WHERE jenis_kelamin = 'Perempuan'")->fetch_assoc()['jumlah'];

// Jumlah Penduduk per Dusun
$senyawan = $koneksi->query("SELECT COUNT(*) AS jumlah FROM penduduk 
    INNER JOIN dusun ON penduduk.id_dusun = dusun.id_dusun 
    WHERE dusun.nama_dusun = 'Dusun Senyawan'")->fetch_assoc()['jumlah'];

$sebambang = $koneksi->query("SELECT COUNT(*) AS jumlah FROM penduduk 
    INNER JOIN dusun ON penduduk.id_dusun = dusun.id_dusun 
    WHERE dusun.nama_dusun = 'Dusun Sebambang'")->fetch_assoc()['jumlah'];

$sadayan = $koneksi->query("SELECT COUNT(*) AS jumlah FROM penduduk 
    INNER JOIN dusun ON penduduk.id_dusun = dusun.id_dusun 
    WHERE dusun.nama_dusun = 'Dusun Sadayan'")->fetch_assoc()['jumlah'];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Pencatatan Kependudukan Desa Sebayan - Mengelola data penduduk secara efisien, transparan, dan aman">
    <meta name="author" content="Pemerintah Desa Sebayan">
    <title>Sistem Pencatatan Kependudukan - Desa Sebayan</title>
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7fa;
        }
        .theme-loader {
            background: #2c3e50;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease;
        }
        .theme-loader.fade-out {
            opacity: 0;
            visibility: hidden;
        }
        .ball-scale {
            display: flex;
            gap: 8px;
        }
        .ball-scale div {
            width: 12px;
            height: 12px;
            background: #4ca1af;
            border-radius: 50%;
            animation: scale 0.75s infinite alternate;
        }
        .ball-scale div:nth-child(2) { animation-delay: 0.2s; }
        .ball-scale div:nth-child(3) { animation-delay: 0.4s; }
        @keyframes scale {
            0% { transform: scale(0.5); }
            100% { transform: scale(1); }
        }
        .hero-bg {
    background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(10, 28, 46, 0.7)), url('gambar/kantor.jpg');
    background-color: rgb(218, 224, 231);
    background-size: cover;
    background-position: center top; /* ubah dari 'center' ke 'center top' atau 'center 20%' */
    min-height: 100vh; /* ubah dari 80vh ke 100vh agar lebih tinggi */
    display: flex;
    align-items: center;
    justify-content: center;
}

        .hamburger {
            display: none;
        }
        .section-img {
            max-width: 100%;
            width: 280px;
            height: 280px;
            object-fit: cover;
            border-radius: 12px;
        }
        .stats-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-top-left-radius: 0.5rem;
            border-top-right-radius: 0.5rem;
        }
        /* Responsive Navigation */
        @media (max-width: 768px) {
            .nav-links {
                visibility: hidden;
                opacity: 0;
                transform: translateY(-10px);
                transition: all 0.3s ease-in-out;
            }
            .nav-links.active {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 60px;
                left: 0;
                width: 100%;
                background-color: #2c3e50;
                padding: 15px;
                z-index: 40;
                visibility: visible;
                opacity: 1;
                transform: translateY(0);
            }
            .nav-links a {
                margin: 8px 0;
                text-align: center;
                font-size: 1rem;
                padding: 10px;
            }
            .hamburger {
                display: block;
                position: absolute;
                top: 15px;
                right: 15px;
            }
            .hero-bg {
                min-height: 60vh;
            }
            .section-img {
                width: 240px;
                height: 240px;
            }
            .stats-img {
                height: 150px;
            }
        }
        @media (max-width: 576px) {
            .nav-links a {
                font-size: 0.9rem;
                padding: 8px;
            }
            .hamburger {
                top: 12px;
                right: 12px;
            }
            .section-img {
                width: 200px;
                height: 200px;
            }
            .stats-img {
                height: 120px;
            }
            .hero-bg {
                min-height: 50vh;
            }
        }
        /* Scroll-triggered animations */
        .animate-on-scroll {
            opacity: 0;
            transition: all 0.8s ease-out;
        }
        .animate-on-scroll.visible {
            opacity: 1;
        }
        /* Hero Section Animation */
        .hero-content > * {
            opacity: 0;
            transform: scale(0.9);
        }
        .hero-content.visible > * {
            animation: zoomIn 0.8s ease-out forwards;
        }
        .hero-content.visible > :nth-child(2) {
            animation-delay: 0.2s;
        }
        .hero-content.visible > :nth-child(3) {
            animation-delay: 0.4s;
        }
        @keyframes zoomIn {
            0% { opacity: 0; transform: scale(0.9); }
            100% { opacity: 1; transform: scale(1); }
        }
        /* Stats Section Animation */
        .stats-card {
            opacity: 0;
            transform: translateY(50px) rotate(2deg);
        }
        .stats-card.visible {
            opacity: 1;
            transform: translateY(0) rotate(0);
            animation: sproutPulse 1s ease-out forwards;
        }
        @keyframes sproutPulse {
            0% {
                opacity: 0;
                transform: translateY(50px) rotate(2deg) scale(0.9);
                box-shadow: none;
            }
            60% {
                opacity: 1;
                transform: translateY(-10px) rotate(-1deg) scale(1.05);
                box-shadow: 0 5px 15px rgba(44, 62, 80, 0.4);
            }
            100% {
                opacity: 1;
                transform: translateY(0) rotate(0) scale(1);
                box-shadow: 0 2px 10px rgba(44, 62, 80, 0.2);
            }
        }
        .stats-card:hover {
            transform: scale(1.03) rotate(0);
            box-shadow: 0 10px 20px rgba(44, 62, 80, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .stats-img {
            transition: transform 0.3s ease;
        }
        .stats-img:hover {
            transform: scale(1.05);
        }
        /* Features Section Animation */
        .feature-card {
            opacity: 0;
        }
        .feature-card.visible:nth-child(odd) {
            animation: slideFromLeft 0.8s ease-out forwards;
        }
        .feature-card.visible:nth-child(even) {
            animation: slideFromRight 0.8s ease-out forwards;
        }
        @keyframes slideFromLeft {
            0% { opacity: 0; transform: translateX(-50px); }
            100% { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideFromRight {
            0% { opacity: 0; transform: translateX(50px); }
            100% { opacity: 1; transform: translateX(0); }
        }
        /* About and Contact Section Animation */
        .about-content > *, .contact-content > * {
            opacity: 0;
            transform: translateY(30px);
        }
        .about-content.visible > *, .contact-content.visible > * {
            animation: slideUp 0.8s ease-out forwards;
        }
        .about-content.visible > :nth-child(2), .contact-content.visible > :nth-child(2) {
            animation-delay: 0.2s;
        }
        @keyframes slideUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .contact-content > * {
            opacity: 0;
            transform: translateY(20px);
        }
        .contact-content.visible > * {
            animation: fadeUp 0.6s ease-out forwards;
        }
        .contact-content.visible > :nth-child(n+2) {
            animation-delay: calc(0.1s * var(--child-index));
        }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        /* Additional Responsive Adjustments */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 1.8rem;
            }
            .hero-content p {
                font-size: 1rem;
                margin-bottom: 2rem;
            }
            .hero-content a {
                font-size: 0.9rem;
                padding: 0.5rem 1.5rem;
            }
            .stats-card h3 {
                font-size: 1rem;
            }
            .stats-card p {
                font-size: 0.9rem;
            }
            .stats-card a {
                font-size: 0.85rem;
                padding: 0.5rem 1rem;
            }
            .feature-card h3 {
                font-size: 1.1rem;
            }
            .feature-card p {
                font-size: 0.85rem;
            }
            .contact-content input, .contact-content textarea {
                font-size: 0.9rem;
                padding: 0.75rem;
            }
            .contact-content button {
                font-size: 0.9rem;
                padding: 0.75rem;
            }
            .contact-content h3 {
                font-size: 1rem;
            }
        }
        @media (max-width: 576px) {
            .hero-content h1 {
                font-size: 1.5rem;
            }
            .hero-content p {
                font-size: 0.9rem;
                margin-bottom: 1.5rem;
            }
            .hero-content a {
                font-size: 0.85rem;
                padding: 0.5rem 1.2rem;
            }
            .stats-card h3 {
                font-size: 0.9rem;
            }
            .stats-card p {
                font-size: 0.85rem;
            }
            .stats-card a {
                font-size: 0.8rem;
                padding: 0.5rem 0.8rem;
            }
            .feature-card h3 {
                font-size: 1rem;
            }
            .feature-card p {
                font-size: 0.8rem;
            }
            .contact-content input, .contact-content textarea {
                font-size: 0.85rem;
                padding: 0.6rem;
            }
            .contact-content button {
                font-size: 0.85rem;
                padding: 0.6rem;
            }
            .contact-content h3 {
                font-size: 0.9rem;
            }
            .section-img {
                width: 180px;
                height: 180px;
            }
        }

        .section-img {
    max-width: 80%;
    width: 200px;
    height: auto;
    object-fit: contain;
    border-radius: 12px;
}
@media (max-width: 768px) {
    .section-img {
        width: 180px;
        height: auto;
    }
}
@media (max-width: 576px) {
    .section-img {
        width: 160px;
        height: auto;
    }
}
    </style>
</head>
<body class="bg-gray-50">
    <!-- Pre-loader -->
    <div class="theme-loader">
        <div class="ball-scale">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    <!-- Header -->
    <header class="bg-blue-900 shadow sticky top-0 z-50 relative">
        <nav class="container mx-auto px-4 sm:px-6 lg:px-10 py-3 sm:py-4 flex justify-between items-center">
            <div class="flex items-center">
                <img src="gambar/logosambas.png" alt="Logo Desa Sebayan" class="h-10 sm:h-12 mr-3">
                <div class="text-xl sm:text-2xl font-bold text-blue-100">Desa Sebayan</div>
            </div>
            <div class="hamburger cursor-pointer md:hidden">
                <svg class="w-6 h-6 text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </div>
            <div class="nav-links flex space-x-2 sm:space-x-4 md:space-x-6 items-center">
                <a href="#home" class="text-blue-100 hover:text-blue-300 transition">Beranda</a>
                <a href="#stats" class="text-blue-100 hover:text-blue-300 transition">Statistik</a>
                <a href="#features" class="text-blue-100 hover:text-blue-300 transition">Fitur</a>
                <a href="#about" class="text-blue-100 hover:text-blue-300 transition">Tentang Aplikasi</a>
                <a href="#contact" class="text-blue-100 hover:text-blue-300 transition">Kontak</a>
                <a href="controller/login.php" class="text-white bg-blue-600 px-3 py-1 sm:px-4 sm:py-2 rounded hover:bg-blue-700 transition">Login</a>
                <a href="controller/register.php" class="text-white bg-blue-600 px-3 py-1 sm:px-4 sm:py-2 rounded hover:bg-blue-700 transition">Register</a>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero-bg text-white py-24 sm:py-32 lg:py-48">
        <div class="container mx-auto px-4 sm:px-6 text-center hero-content animate-on-scroll">
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-6 sm:mb-8 lg:mb-10">Sistem Pencatatan Kependudukan Desa Sebayan</h1>
            <p class="text-base sm:text-lg md:text-xl mb-8 sm:mb-12 lg:mb-20 max-w-2xl mx-auto">Kelola data penduduk dengan mudah, cepat, dan aman untuk mendukung pembangunan desa yang lebih baik.</p>
            <a href="controller/login.php" class="bg-blue-600 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-full hover:bg-blue-700 transition text-base sm:text-lg">Masuk Sistem</a>
        </div>
    </section>

    <!-- Stats Section -->
<section id="stats" class="py-24 sm:py-32 lg:py-48 bg-white">
    <div class="container mx-auto px-4 sm:px-6">
        <h2 class="text-2xl sm:text-3xl font-bold text-center mb-8 sm:mb-12 text-blue-900 animate-on-scroll">Statistik Kependudukan</h2>
        <p class="text-base sm:text-xl text-center mb-8 sm:mb-12 text-blue-900 animate-on-scroll">Lihat Jumlah Data Kependudukan Di Desa Sebayan</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8">
            <!-- Card 1: Jumlah Penduduk -->
            <div class="stats-card bg-white rounded-lg shadow flex flex-col items-center">
                <div class="w-full h-48 sm:h-60 lg:h-80 flex items-center justify-center bg-blue-100 rounded-t-lg">
                    <i class="fas fa-users text-blue-600 text-6xl sm:text-7xl lg:text-8xl"></i>
                </div>
                <div class="p-4 sm:p-6 text-center flex-1">
                    <h3 class="text-base sm:text-lg font-semibold text-blue-700 mb-2">Jumlah Penduduk</h3>
                    <p class="text-gray-600 mb-4 text-sm sm:text-base"><?= number_format($total_penduduk, 0, ',', '.') ?> jiwa</p>
                    <a class="inline-block bg-blue-600 text-white px-3 sm:px-4 py-1 sm:py-2 rounded hover:bg-blue-700 transition text-sm sm:text-base" onclick="showLoginAlert()">Lihat Detail</a>
                </div>
            </div>
            <!-- Card 2: Jumlah Keluarga -->
            <div class="stats-card bg-white rounded-lg shadow flex flex-col items-center">
                <div class="w-full h-48 sm:h-60 lg:h-80 flex items-center justify-center bg-blue-100 rounded-t-lg">
                    <i class="fas fa-people-roof text-blue-600 text-6xl sm:text-7xl lg:text-8xl"></i>
                </div>
                <div class="p-4 sm:p-6 text-center flex-1">
                    <h3 class="text-base sm:text-lg font-semibold text-blue-700 mb-2">Jumlah Anggota Keluarga</h3>
                    <p class="text-gray-600 mb-4 text-sm sm:text-base"><?= number_format($total_keluarga, 0, ',', '.') ?> Keluarga</p>
                    <a class="inline-block bg-blue-600 text-white px-3 sm:px-4 py-1 sm:py-2 rounded hover:bg-blue-700 transition text-sm sm:text-base" onclick="showLoginAlert()">Lihat Detail</a>
                </div>
            </div>
            <!-- Card 3: Kartu Keluarga -->
            <div class="stats-card bg-white rounded-lg shadow flex flex-col items-center">
                <div class="w-full h-48 sm:h-60 lg:h-80 flex items-center justify-center bg-blue-100 rounded-t-lg">
                   <i class="fas fa-user-tie text-blue-600 text-6xl sm:text-7xl lg:text-8xl"></i>
                </div>
                <div class="p-4 sm:p-6 text-center flex-1">
                    <h3 class="text-base sm:text-lg font-semibold text-blue-700 mb-2">Jumlah Kepala Keluarga</h3>
                    <p class="text-gray-600 mb-4 text-sm sm:text-base"><?= number_format($total_kartuKeluarga, 0, ',', '.') ?> Keluarga</p>
                    <a class="inline-block bg-blue-600 text-white px-3 sm:px-4 py-1 sm:py-2 rounded hover:bg-blue-700 transition text-sm sm:text-base" onclick="showLoginAlert()">Lihat Detail</a>
                </div>
            </div>
        </div>
        <br><br><br>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8">
            <!-- Card 1: Jumlah Penduduk Dusun Senyawan -->
            <div class="stats-card bg-white rounded-lg shadow flex flex-col items-center">
                <div class="w-full h-48 sm:h-60 lg:h-80 flex items-center justify-center bg-blue-100 rounded-t-lg">
                    <i class="fas fa-users text-blue-600 text-6xl sm:text-7xl lg:text-8xl"></i>
                </div>
                <div class="p-4 sm:p-6 text-center flex-1">
                    <h3 class="text-base sm:text-lg font-semibold text-blue-700 mb-2">Jumlah Penduduk Dusun Senyawan</h3>
                    <p class="text-gray-600 mb-4 text-sm sm:text-base"><?= number_format($senyawan, 0, ',', '.') ?> jiwa</p>
                    <a class="inline-block bg-blue-600 text-white px-3 sm:px-4 py-1 sm:py-2 rounded hover:bg-blue-700 transition text-sm sm:text-base" onclick="showLoginAlert()">Lihat Detail</a>
                </div>
            </div>
            <!-- Card 2: Jumlah Penduduk Dusun Sebambang -->
            <div class="stats-card bg-white rounded-lg shadow flex flex-col items-center">
                <div class="w-full h-48 sm:h-60 lg:h-80 flex items-center justify-center bg-blue-100 rounded-t-lg">
                   <i class="fas fa-users text-blue-600 text-6xl sm:text-7xl lg:text-8xl"></i>
                </div>
                <div class="p-4 sm:p-6 text-center flex-1">
                    <h3 class="text-base sm:text-lg font-semibold text-blue-700 mb-2">Jumlah Penduduk Dusun Sebambang</h3>
                    <p class="text-gray-600 mb-4 text-sm sm:text-base"><?= number_format($sebambang, 0, ',', '.') ?> Jiwa</p>
                    <a class="inline-block bg-blue-600 text-white px-3 sm:px-4 py-1 sm:py-2 rounded hover:bg-blue-700 transition text-sm sm:text-base" onclick="showLoginAlert()">Lihat Detail</a>
                </div>
            </div>
            <!-- Card 3: Jumlah Penduduk Dusun Sadayan -->
            <div class="stats-card bg-white rounded-lg shadow flex flex-col items-center">
                <div class="w-full h-48 sm:h-60 lg:h-80 flex items-center justify-center bg-blue-100 rounded-t-lg">
                   <i class="fas fa-users text-blue-600 text-6xl sm:text-7xl lg:text-8xl"></i>
                </div>
                <div class="p-4 sm:p-6 text-center flex-1">
                    <h3 class="text-base sm:text-lg font-semibold text-blue-700 mb-2">Jumlah Penduduk Dusun Sadayan</h3>
                    <p class="text-gray-600 mb-4 text-sm sm:text-base"><?= number_format($sadayan, 0, ',', '.') ?> Jiwa</p>
                    <a class="inline-block bg-blue-600 text-white px-3 sm:px-4 py-1 sm:py-2 rounded hover:bg-blue-700 transition text-sm sm:text-base" onclick="showLoginAlert()">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Features Section -->
    <section id="features" class="py-24 sm:py-32 lg:py-48 bg-white">
        <div class="container mx-auto px-4 sm:px-6">
            <h2 class="text-2xl sm:text-3xl font-bold text-center mb-8 sm:mb-12 text-blue-900 animate-on-scroll">Fitur Unggulan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8">
                <div class="feature-card text-center p-4 sm:p-6 bg-blue-50 rounded-lg shadow hover:shadow-lg transition">
                    <svg class="w-10 sm:w-12 h-10 sm:h-12 mx-auto mb-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <h3 class="text-lg sm:text-xl font-semibold mb-2 text-blue-700">Manajemen Data Penduduk</h3>
                    <p class="text-gray-600 text-sm sm:text-base">Kelola data penduduk secara efisien dengan antarmuka yang intuitif.</p>
                </div>
                <div class="feature-card text-center p-4 sm:p-6 bg-blue-50 rounded-lg shadow hover:shadow-lg transition">
                    <svg class="w-10 sm:w-12 h-10 sm:h-12 mx-auto mb-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <h3 class="text-lg sm:text-xl font-semibold mb-2 text-blue-700">Laporan Real-Time</h3>
                    <p class="text-gray-600 text-sm sm:text-base">Akses laporan demografi secara real-time untuk pengambilan keputusan cepat.</p>
                </div>
                <div class="feature-card text-center p-4 sm:p-6 bg-blue-50 rounded-lg shadow hover:shadow-lg transition">
                    <svg class="w-10 sm:w-12 h-10 sm:h-12 mx-auto mb-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.105-.895-2-2-2s-2 .895-2 2 .895 2 2 2 2 .895 2 2-.895 2-2 2-2-.895-2-2M20 12a8 8 0 11-16 0 8 8 0 0116 0z"></path>
                    </svg>
                    <h3 class="text-lg sm:text-xl font-semibold mb-2 text-blue-700">Keamanan Data</h3>
                    <p class="text-gray-600 text-sm sm:text-base">Data penduduk terlindungi dengan enkripsi tingkat tinggi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <!-- About Section -->
<section id="about" class="py-24 sm:py-32 lg:py-48 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6">
        <h2 class="text-2xl sm:text-3xl font-bold text-center mb-8 sm:mb-10 text-blue-900 animate-on-scroll">Tentang Aplikasi</h2>
        <div class="about-content flex flex-col md:flex-row items-center justify-between animate-on-scroll">
            <div class="md:w-1/2 mb-6 sm:mb-8 md:mb-0 flex justify-center">
                <img src="gambar/logosambas.png" alt="Logo Desa Sebayan" class="section-img rounded-lg shadow-lg">
            </div>
            <div class="md:w-1/2 md:pl-6 lg:pl-12 flex items-center">
                <div>
                    <p class="text-gray-600 mb-4 text-sm sm:text-base text-justify">
                        Sistem pencatatan data kependudukan di Desa Sebayan masih dilakukan secara manual menggunakan Excel. Proses pencarian dan pengelompokan data menjadi lambat dan tidak efisien, serta berisiko menimbulkan duplikasi dan kesalahan input akibat kurangnya struktur dan kontrol akses. Meskipun biaya penggunaan Excel tergolong rendah, sistem manual dapat menimbulkan risiko kerugian jangka panjang. Oleh karena itu, dibutuhkan sistem informasi yang efisien, terstruktur, dan hemat biaya dengan memanfaatkan teknologi open-source seperti PHP dan MySQL.
                    </p>
                    <p class="text-gray-600 text-sm sm:text-base text-justify">
                        Dengan hadirnya Sistem Informasi Pencatatan Kependudukan ini, pengelolaan data menjadi lebih cepat, aman, dan akurat. Petugas desa dapat mencari data secara instan, membuat dokumen secara otomatis, serta bekerja secara offline jika terjadi gangguan jaringan. Sistem ini diharapkan menjadi solusi efektif dan tepat guna dalam mendukung pelayanan publik yang lebih baik, efisien, dan transparan di Desa Sebayan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Contact Section -->
<section id="contact" class="py-24 sm:py-32 bg-white">
  <div class="container mx-auto px-4 sm:px-6">
    <h2 class="text-2xl sm:text-3xl font-bold text-center mb-12 text-blue-900 animate-on-scroll">Contact</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center animate-on-scroll">
      
      <!-- Map Lokasi -->
      <div class="w-full rounded-lg shadow overflow-hidden">
        <iframe 
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.859109227888!2d109.3120078!3d1.3803027!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31e4b902596f444d%3A0x43ec68d288c429c6!2sKantor%20Desa%20Sebayan!5e0!3m2!1sid!2sid!4v1720501234567" 
  width="100%" 
  height="400" 
  style="border:0;" 
  allowfullscreen="" 
  loading="lazy" 
  referrerpolicy="no-referrer-when-downgrade">
</iframe>

      </div>

      <!-- Informasi Kontak -->
      <div class="bg-blue-50 p-6 rounded-lg shadow">
        <h3 class="text-xl font-semibold text-blue-700 mb-4">Informasi Kontak</h3>
        <ul class="text-gray-700 text-sm space-y-3">
          <li><i class="fas fa-phone-alt text-blue-600 mr-2"></i> <strong>Telepon:</strong>085251087777</li>
          <li><i class="fab fa-whatsapp text-green-600 mr-2"></i> <strong>WhatsApp:</strong> 085251087777</li>
          <li><i class="fas fa-envelope text-red-500 mr-2"></i> <strong>Email:</strong> sebayandesa@gmail.com</li>
          <li><i class="fas fa-map-marker-alt text-purple-600 mr-2"></i> <strong>Alamat:</strong><br>Jl. Sejangkung, Sebayan, Kec. Sambas, Kabupaten Sambas, Kalimantan Barat 79460, Indonesia</li>
        </ul>
       
      </div>
    </div>
  </div>
</section>


    
    <!-- Footer -->
    <footer class="bg-blue-900 text-white py-4 sm:py-6">
        <div class="container mx-auto px-4 sm:px-6 text-center">
            <p class="text-sm sm:text-base">© <?php echo date("Y"); ?> MIF2023. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Function to show SweetAlert2 login alert
        function showLoginAlert() {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Anda harus login terlebih dahulu!',
                confirmButtonText: 'OK',
                confirmButtonColor: '#2c3e50',
                customClass: {
                    popup: 'rounded-lg',
                    title: 'font-bold text-blue-900',
                    content: 'text-gray-600',
                    confirmButton: 'font-semibold'
                }
            });
        }

        // Function to show SweetAlert2 message sent alert
        function showMessageSentAlert() {
            Swal.fire({
                icon: 'success',
                title: 'Pesan Terkirim!',
                text: 'Kami akan segera menghubungi Anda.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#2c3e50',
                customClass: {
                    popup: 'rounded-lg',
                    title: 'font-bold text-blue-900',
                    content: 'text-gray-600',
                    confirmButton: 'font-semibold'
                }
            });
        }

        // Function to show SweetAlert2 incomplete form alert
        function showIncompleteFormAlert() {
            Swal.fire({
                icon: 'error',
                title: 'Form Belum Lengkap',
                text: 'Harap lengkapi semua kolom sebelum mengirim!',
                confirmButtonText: 'OK',
                confirmButtonColor: '#2c3e50',
                customClass: {
                    popup: 'rounded-lg',
                    title: 'font-bold text-blue-900',
                    content: 'text-gray-600',
                    confirmButton: 'font-semibold'
                }
            });
        }

        // Function to validate form and submit
        function validateAndSubmit() {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const message = document.getElementById('message').value.trim();

            if (!name || !email || !phone || !message) {
                showIncompleteFormAlert();
            } else {
                showMessageSentAlert();
                document.getElementById('name').value = '';
                document.getElementById('email').value = '';
                document.getElementById('phone').value = '';
                document.getElementById('message').value = '';
            }
        }

        // Hamburger menu toggle
        const hamburger = document.querySelector('.hamburger');
        const navLinks = document.querySelector('.nav-links');

        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });

        // ADDRESSBAR COLOR
        const themeColor = '#2c3e50';
        let metaThemeColor = document.querySelector("meta[name=theme-color]");
        if (!metaThemeColor) {
            metaThemeColor = document.createElement('meta');
            metaThemeColor.name = "theme-color";
            document.head.appendChild(metaThemeColor);
        }
        metaThemeColor.content = themeColor;

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                navLinks.classList.remove('active');
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Intersection Observer for scroll animations
        const elements = document.querySelectorAll('.animate-on-scroll, .stats-card, .feature-card');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, index * 100);
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });

        elements.forEach(element => {
            observer.observe(element);
        });

        // Pre-loader fade-out
        window.addEventListener('load', () => {
            const loader = document.querySelector('.theme-loader');
            loader.classList.add('fade-out');
            setTimeout(() => {
                loader.style.display = 'none';
            }, 500);
        });

        // SweetAlert for welcome message
        <?php if ($welcome_message): ?>
        console.log('Welcome message is set:', '<?php echo htmlspecialchars($welcome_message, ENT_QUOTES, 'UTF-8'); ?>');
        Swal.fire({
            icon: 'info',
            title: 'Selamat Datang',
            text: '<?php echo htmlspecialchars($welcome_message, ENT_QUOTES, 'UTF-8'); ?>',
            confirmButtonText: 'OK',
            confirmButtonColor: '#2c3e50',
            customClass: {
                popup: 'rounded-lg',
                title: 'font-bold text-blue-900',
                content: 'text-gray-600',
                confirmButton: 'font-semibold'
            }
        }).then(() => {
            // Unset the session variable via AJAX to prevent re-display
            fetch('controller/clear_welcome_message.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' }
            }).catch(error => console.error('Error clearing session:', error));
        });
        <?php else: ?>
        console.log('No welcome message set.');
        <?php endif; ?>
    </script>
</body>
</html>