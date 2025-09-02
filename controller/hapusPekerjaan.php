<?php
session_start();
require_once '../controller/db.php';
require_once '../models/Pekerjaan.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_pekerjaan'])) {
    $id = trim($_POST['id_pekerjaan']);
    
    if (!empty($id)) {
        $db = new Database();
        $pekerjaanModel = new Pekerjaan($db);

        if ($pekerjaanModel->deletePekerjaan($id)) {
            $_SESSION['status'] = 'hapus_sukses';
        } else {
            $_SESSION['status'] = 'hapus_gagal';
        }
    } else {
        $_SESSION['status'] = 'hapus_kosong'; // Tambahan: Jika id kosong
    }
} else {
    $_SESSION['status'] = 'unauthorized';
}

header("Location: pekerjaan.php");
exit;
?>
