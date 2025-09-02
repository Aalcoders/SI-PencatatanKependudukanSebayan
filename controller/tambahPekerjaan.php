<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Pekerjaan.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pekerjaan = trim($_POST['nama_pekerjaan']);

    if (!empty($nama_pekerjaan)) {
        $db = new Database();
        $pekerjaanModel = new Pekerjaan($db);
        
        if ($pekerjaanModel->tambahPekerjaan($nama_pekerjaan)) {
            $_SESSION['status'] = 'tambah_sukses';
        } else {
            $_SESSION['status'] = 'tambah_gagal';
        }
    } else {
        $_SESSION['status'] = 'tambah_kosong';
    }

    header('Location: pekerjaan.php');
    exit;
} else {
    $_SESSION['status'] = 'unauthorized';
    header('Location: pekerjaan.php');
    exit;
}
?>
