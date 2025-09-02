<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Keluarga.php';
require_once __DIR__ . '/../models/Dusun.php';
require_once __DIR__ . '/../models/Penduduk.php';

$role = $_SESSION['role'] ?? '';
if ($role === 'admin') {
    // Jika admin mencoba akses keluarga, redirect ke dashboard
    header('Location: ../controller/dashboard_admin.php?error=akses_ditolak');
    exit;
}

$db = new Database();
$keluargaModel = new Keluarga($db);
$dusunModel = new Dusun($db);
$pendudukModel = new Penduduk($db);

$dataKeluarga = $keluargaModel->getAllKeluarga();
$dataDusun = $dusunModel->getAllDusun();
$dataPenduduk = $pendudukModel->getAllPenduduk();

include __DIR__ . '/../views/keluarga_view.php';
?>
