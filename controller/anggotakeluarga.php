<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/AnggotaKeluarga.php';
require_once __DIR__ . '/../models/Keluarga.php';
require_once __DIR__ . '/../models/Penduduk.php';

$role = $_SESSION['role'] ?? '';
if ($role === 'admin') {
    // Jika admin mencoba akses dusun, redirect ke dashboard
    header('Location: ../controller/dashboard_admin.php?error=akses_ditolak');
    exit;
}

$db = new Database();
$anggotaModel = new AnggotaKeluarga($db);
$keluargaModel = new Keluarga($db);
$pendudukModel = new Penduduk($db);

$dataAnggota = $anggotaModel->getAllAnggotaKeluarga();
$dataKeluarga = $keluargaModel->getAllKeluarga();
$dataPenduduk = $pendudukModel->getAllPenduduk();

include __DIR__ . '/../views/anggotakeluarga_view.php';
?>
