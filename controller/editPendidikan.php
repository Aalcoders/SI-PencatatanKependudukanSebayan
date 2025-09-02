<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Pendidikan.php';

$db = new Database();
$pendidikanModel = new Pendidikan($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id_pendidikan']) ? (int) $_POST['id_pendidikan'] : 0;
    $pendidikan = isset($_POST['pendidikan_terakhir']) ? trim($_POST['pendidikan_terakhir']) : '';

    if ($id > 0 && !empty($pendidikan)) {
        if ($pendidikanModel->editPendidikan($id, $pendidikan)) {
            $_SESSION['status'] = 'edit_sukses';
        } else {
            $_SESSION['status'] = 'edit_gagal';
        }
    } else {
        $_SESSION['status'] = 'edit_kosong';
    }

    header('Location: pendidikan.php');
    exit;
} else {
    header('Location: pendidikan.php');
    exit;
}
?>
