<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Pendidikan.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pendidikan_terakhir = trim($_POST['pendidikan_terakhir']);

    if (!empty($pendidikan_terakhir)) {
        $db = new Database();
        $pendidikanModel = new Pendidikan($db);
        
        if ($pendidikanModel->tambahPendidikan($pendidikan_terakhir)) {
            $_SESSION['status'] = 'tambah_sukses';
        } else {
            $_SESSION['status'] = 'tambah_gagal';
        }
    } else {
        $_SESSION['status'] = 'tambah_kosong';
    }

    header('Location: ../controller/pendidikan.php');
    exit;
} else {
    header('Location: ../controller/pendidikan.php');
    exit;
}
?>
