<?php
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');
    exit;
}

// Cek peran pengguna
$role = $_SESSION['role'] ?? '';
if ($role !== 'admin') {
    // Hanya admin yang boleh mengakses halaman ini
    header('Location: ../controller/dashboard_pegawai.php?error=akses_ditolak');
    exit;
}

// Include koneksi database dan model User
require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/User.php';

// Inisialisasi koneksi dan model
$db = new Database();
$userModel = new User($db);

// Ambil semua data pengguna
$dataUser = $userModel->getAll();

// Tampilkan view
include __DIR__ . '/../views/pengguna_view.php';
