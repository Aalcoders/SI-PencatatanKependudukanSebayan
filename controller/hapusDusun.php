<?php
session_start();
require_once '../controller/db.php';
require_once '../models/Dusun.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_dusun'])) {
    $id = trim($_POST['id_dusun']);
    
    if (!empty($id)) {
        $db = new Database();
        $dusunModel = new Dusun($db);

        if ($dusunModel->deleteDusun($id)) {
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

header("Location:dusun.php");
exit;
?>
