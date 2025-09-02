<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Dusun.php';

$db = new Database();
$dusunModel = new Dusun($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id_dusun']) ? (int) $_POST['id_dusun'] : 0;
    $nama = isset($_POST['nama_dusun']) ? trim($_POST['nama_dusun']) : '';
    $kepala = isset($_POST['kepala_dusun']) ? trim($_POST['kepala_dusun']) : '';

    if ($id > 0 && !empty($nama) && !empty($kepala)) {
        if ($dusunModel->editDusun($id, $nama, $kepala)) {
            $_SESSION['status'] = 'edit_sukses';
        } else {
            $_SESSION['status'] = 'edit_gagal';
        }
    } else {
        $_SESSION['status'] = 'edit_kosong';
    }

    header('Location: ../controller/dusun.php');
    exit;
} else {
    $_SESSION['status'] = 'unauthorized';
    header('Location: ../controller/dusun.php');
    exit;
}
