<?php
session_start();
if (!isset($_SESSION['user_id'])) {
       header('Location: ../controller/login.php'); // arahkan login ke luar folder controller

}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Penduduk_admin.php';
require_once __DIR__ . '/../models/Pendidikan.php';
require_once __DIR__ . '/../models/Pekerjaan.php';
require_once __DIR__ . '/../models/Dusun.php';

// $role = $_SESSION['role'] ?? '';
// if ($role === 'admin') {
//     // Jika admin mencoba akses dusun, redirect ke dashboard
//     header('Location: ../controller/dashboard_admin.php?error=akses_ditolak');
//     exit;
// }

$db = new Database();

// Ambil semua data dari model terkait
$pendudukModel = new Pendudukk($db);
$dataPenduduk = $pendudukModel->getAllPenduduk();

$pendidikanModel = new Pendidikan($db);
$dataPendidikan = $pendidikanModel->getAllPendidikan();

$pekerjaanModel = new Pekerjaan($db);
$dataPekerjaan = $pekerjaanModel->getAllPekerjaan();

$dusunModel = new Dusun($db);
$dataDusun = $dusunModel->getAllDusun();

// Arahkan ke tampilan (view)
include __DIR__ . '/../views/penduduk_view_admin.php';
