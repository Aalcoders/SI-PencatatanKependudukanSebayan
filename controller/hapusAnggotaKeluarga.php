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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    if ($anggotaModel->hapusAnggotaKeluarga($id)) {
        $_SESSION['status'] = 'hapus_sukses';  // ✔️ Status sukses
    } else {
        $_SESSION['status'] = 'hapus_gagal';   // ❌ Status gagal
    }
    header('Location: ../controller/anggotakeluarga.php');
    exit;
} else {
    $_SESSION['status'] = 'unauthorized';      // ❗ Status akses tidak sah
    header('Location: ../controller/anggotakeluarga.php');
    exit;
}
?>
