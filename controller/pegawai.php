<?php
session_start();
if (!isset($_SESSION['user_id'])) {
     header('Location: ../controller/login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Pegawai.php';
require_once __DIR__ . '/../models/Penduduk.php';

$role = $_SESSION['role'] ?? '';
if ($role === 'staf') {
    // Jika admin mencoba akses pegawai, redirect ke dashboard
    header('Location: ../controller/dashboard_pegawai.php?error=akses_ditolak');
    exit;
}
$db = new Database();
$pegawaiModel = new Pegawai($db);
$pendudukModel = new Penduduk($db);

$dataPegawai = $pegawaiModel->getAllPegawai();
$dataPenduduk = $pendudukModel->getAllPenduduk(); // Digunakan untuk dropdown pilih NIK

include __DIR__ . '/../views/pegawai_view.php';
