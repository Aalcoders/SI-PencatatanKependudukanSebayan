<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Kematian.php'; // Pastikan model ini sudah ada

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $db = new Database();
    $kematianModel = new Kematian($db);

    if ($kematianModel->deleteKematian($id)) {
        $_SESSION['status'] = 'hapus_sukses';
    } else {
        $_SESSION['status'] = 'hapus_gagal';
    }

    header('Location: kematian.php');
    exit;
} else {
    $_SESSION['status'] = 'hapus_unauthorized';
    header('Location: kematian.php');
    exit;
}
