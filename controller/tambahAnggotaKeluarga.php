<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/AnggotaKeluarga.php';

$db = new Database();
$anggotaModel = new AnggotaKeluarga($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_kk = trim($_POST['no_kk'] ?? '');
    $nik = trim($_POST['nik'] ?? '');
    $hubungan = trim($_POST['hubungan'] ?? '');

    if (!empty($no_kk) && !empty($nik) && !empty($hubungan)) {
        if ($anggotaModel->tambahAnggotaKeluarga($no_kk, $nik, $hubungan)) {
            $_SESSION['status'] = 'tambah_sukses';  // ✔️ Data berhasil ditambahkan
        } else {
            $_SESSION['status'] = 'tambah_gagal';   // ❌ Gagal menambahkan data
        }
    } else {
        $_SESSION['status'] = 'tambah_kosong';      // ❗ Data kosong
    }
    header('Location: ../controller/anggotakeluarga.php');
    exit;
} else {
    $_SESSION['status'] = 'unauthorized';          // ❗ Akses tidak sah
    header('Location: ../controller/anggotakeluarga.php');
    exit;
}
?>
