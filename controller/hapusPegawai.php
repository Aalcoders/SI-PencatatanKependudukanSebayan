<?php
require_once '../controller/db.php';
require_once '../models/Pegawai.php';
session_start(); // Tambahkan session_start()

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nik'])) {
    $nik = $_POST['nik'];

    $db = new Database();
    $pegawaiModel = new Pegawai($db);

    if ($pegawaiModel->deletePegawaiByNik($nik)) {
        $_SESSION['status'] = 'hapus_sukses'; // Status untuk SweetAlert
    } else {
        $_SESSION['status'] = 'hapus_gagal'; // Status untuk SweetAlert
    }
    header("Location: ../controller/pegawai.php");
    exit;
} else {
    // Akses tidak sah
    $_SESSION['status'] = 'unauthorized'; // Status untuk SweetAlert
    header("Location: ../controller/pegawai.php");
    exit;
}
