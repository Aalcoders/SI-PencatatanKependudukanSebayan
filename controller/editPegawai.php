<?php
session_start();
require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Pegawai.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $pegawai = new Pegawai($db);

    $nik     = $_POST['nik'] ?? '';
    $jabatan = $_POST['jabatan'] ?? '';
    $status  = $_POST['status'] ?? '';

    // Validasi input
    if (empty($nik) || empty($jabatan) || empty($status)) {
        $_SESSION['status'] = 'edit_kosong';
        header("Location: ../controller/pegawai.php");
        exit;
    }

    // Eksekusi update
    $result = $pegawai->editPegawai($nik, $jabatan, $status);

    if ($result > 0) {
        $_SESSION['status'] = 'edit_sukses';
    } elseif ($result === 0) {
        $_SESSION['status'] = 'edit_tidak_berubah'; // optional: kalau data sama tidak diubah
    } else {
        $_SESSION['status'] = 'edit_gagal';
    }

    header("Location: ../controller/pegawai.php");
    exit;
} else {
    $_SESSION['status'] = 'unauthorized';
    header("Location: ../controller/pegawai.php");
    exit;
}
