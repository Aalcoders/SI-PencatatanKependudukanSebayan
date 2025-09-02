<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php'); // arahkan login ke luar folder controller
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Pendidikan.php';

$role = $_SESSION['role'] ?? '';
if ($role === 'staf') {
    // Jika admin mencoba akses dusun, redirect ke dashboard
    header('Location: ../controller/dashboard_pegawai.php?error=akses_ditolak');
    exit;
}

$db = new Database();
$pendidikanModel = new Pendidikan($db);
$dataPendidikan = $pendidikanModel->getAllPendidikan();

include __DIR__ . '/../views/pendidikan_view.php';
