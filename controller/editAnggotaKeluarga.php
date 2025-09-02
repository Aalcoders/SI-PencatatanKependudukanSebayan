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
    $id = intval($_POST['id'] ?? 0);
    $no_kk = trim($_POST['no_kk'] ?? '');
    $nik = trim($_POST['nik'] ?? '');
    $hubungan = trim($_POST['hubungan'] ?? '');

    if ($id > 0 && !empty($no_kk) && !empty($nik) && !empty($hubungan)) {
        if ($anggotaModel->editAnggotaKeluarga($id, $no_kk, $nik, $hubungan)) {
            $_SESSION['status'] = 'edit_sukses';  // ✔️ Status edit sukses
        } else {
            $_SESSION['status'] = 'edit_gagal';   // ❌ Status edit gagal
        }
    } else {
        $_SESSION['status'] = 'edit_kosong';      // ❗ Status form kosong
    }
    header('Location: ../controller/anggotakeluarga.php');
    exit;
} else {
    $_SESSION['status'] = 'unauthorized';          // ❗ Status akses tidak sah
    header('Location: ../controller/anggotakeluarga.php');
    exit;
}
?>
