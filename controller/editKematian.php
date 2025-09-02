<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Kematian.php';

$db = new Database();
$kematianModel = new Kematian($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = $_POST['nik'] ?? '';
    $tanggal_meninggal = $_POST['tanggal_meninggal'] ?? '';
    $tempat_meninggal = $_POST['tempat_meninggal'] ?? '';
    $sebab_kematian = $_POST['sebab_kematian'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';

    // Validasi input
    if (!empty($nik) && !empty($tanggal_meninggal) && !empty($tempat_meninggal)) {
        // Panggil fungsi edit dari model
        $result = $kematianModel->editKematian(
            $nik, $tanggal_meninggal, $tempat_meninggal,
            $sebab_kematian, $keterangan
        );

        if ($result) {
            $_SESSION['status'] = 'edit_sukses';
        } else {
            $_SESSION['status'] = 'edit_gagal';
        }
    } else {
        $_SESSION['status'] = 'edit_kosong';
    }

    header('Location: ../controller/kematian.php');
    exit;
} else {
    header('Location: ../controller/kematian.php');
    exit;
}
?>