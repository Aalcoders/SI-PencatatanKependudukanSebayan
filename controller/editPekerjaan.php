<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Pekerjaan.php';

$db = new Database();
$pekerjaanModel = new Pekerjaan($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id_pekerjaan']) ? (int) $_POST['id_pekerjaan'] : 0;
    $nama_pekerjaan = isset($_POST['nama_pekerjaan']) ? trim($_POST['nama_pekerjaan']) : '';

    if ($id > 0 && !empty($nama_pekerjaan)) {
        if ($pekerjaanModel->editPekerjaan($id, $nama_pekerjaan)) {
            $_SESSION['status'] = 'edit_sukses';
        } else {
            $_SESSION['status'] = 'edit_gagal';
        }
    } else {
        $_SESSION['status'] = 'edit_kosong';
    }

    header('Location: pekerjaan.php');
    exit;
} else {
    $_SESSION['status'] = 'unauthorized';
    header('Location: pekerjaan.php');
    exit;
}
?>
