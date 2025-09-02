<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Pendidikan.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_pendidikan'])) {
    $id = $_POST['id_pendidikan'];

    $db = new Database();
    $pendidikanModel = new Pendidikan($db);

    if ($pendidikanModel->deletePendidikan($id)) {
        $_SESSION['status'] = 'hapus_sukses';
    } else {
        $_SESSION['status'] = 'hapus_gagal';
    }

    header('Location: pendidikan.php');
    exit;
} else {
    $_SESSION['status'] = 'hapus_unauthorized';
    header('Location: pendidikan.php');
    exit;
}
?>
