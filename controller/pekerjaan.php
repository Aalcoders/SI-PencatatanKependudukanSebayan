<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');// arahkan login ke luar folder controller
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Pekerjaan.php';

$role = $_SESSION['role'] ?? '';
if ($role === 'staf') {
    // Jika admin mencoba akses dusun, redirect ke dashboard
    header('Location: ../controller/dashboard_pegawai.php?error=akses_ditolak');
    exit;
}

$db = new Database();
$pekerjaanModel = new Pekerjaan($db);
$dataPekerjaan = $pekerjaanModel->getAllPekerjaan();


include __DIR__ . '/../views/pekerjaan_view.php';
