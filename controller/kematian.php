<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');// arahkan login ke luar folder controller
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Kematian.php';
require_once __DIR__ . '/../models/Penduduk.php';

$role = $_SESSION['role'] ?? '';
if ($role === 'admin') {
    // Jika admin mencoba akses dusun, redirect ke dashboard
    header('Location: ../controller/dashboard_admin.php?error=akses_ditolak');
    exit;
}

$db = new Database();
$kematianModel = new Kematian($db);
$pendudukModel = new Penduduk($db);

$dataKematian = $kematianModel->getAllKematian();
$dataPenduduk = $pendudukModel->getAllPenduduk();


include __DIR__ . '/../views/kematian_view.php';
