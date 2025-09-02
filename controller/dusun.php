<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Dusun.php';
$role = $_SESSION['role'] ?? '';
if ($role === 'staf') {
    // Jika admin mencoba akses dusun, redirect ke dashboard
    header('Location: ../controller/dashboard_pegawai.php?error=akses_ditolak');
    exit;
}
$db = new Database();
$dusunModel = new Dusun($db);
$dataDusun = $dusunModel->getAllDusun();

include __DIR__ . '/../views/dusun_view.php';
