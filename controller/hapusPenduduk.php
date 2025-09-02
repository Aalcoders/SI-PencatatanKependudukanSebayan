<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Penduduk.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nik'])) {
    $nik = $_POST['nik']; // ✅ perbaikan di sini

    $db = new Database();
    $pendudukModel = new Penduduk($db);

    if ($pendudukModel->deletePenduduk($nik)) {
        $_SESSION['status'] = 'hapus_sukses';
    } else {
        $_SESSION['status'] = 'hapus_gagal';
    }

    header('Location: penduduk.php');
    exit;
} else {
    $_SESSION['status'] = 'hapus_unauthorized';
    header('Location: penduduk.php');
    exit;
}
