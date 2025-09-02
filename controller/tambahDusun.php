<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Dusun.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_dusun = trim($_POST['nama_dusun']);
    $kepala_dusun = trim($_POST['kepala_dusun']);

    if (!empty($nama_dusun) && !empty($kepala_dusun)) {
        $db = new Database();
        $dusunModel = new Dusun($db);

        if ($dusunModel->tambahDusun($nama_dusun, $kepala_dusun)) {
            $_SESSION['status'] = 'tambah_sukses';
        } else {
            $_SESSION['status'] = 'tambah_gagal';
        }
    } else {
        $_SESSION['status'] = 'tambah_kosong';
    }
    header('Location: ../controller/dusun.php');
    exit;
} else {
    $_SESSION['status'] = 'unauthorized';
    header('Location: ../controller/dusun.php');
    exit;
}
