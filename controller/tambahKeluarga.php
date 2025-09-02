<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Keluarga.php';

$db = new Database();
$keluargaModel = new Keluarga($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_kk = trim($_POST['no_kk'] ?? '');
    $id_kepala_keluarga = intval($_POST['kepala_keluarga'] ?? 0);
    $id_dusun = intval($_POST['id_dusun'] ?? 0);
    $alamat = trim($_POST['alamat'] ?? '');
    $rt = trim($_POST['rt'] ?? '');
    $rw = trim($_POST['rw'] ?? '');

    if (!empty($no_kk) && $id_kepala_keluarga > 0 && $id_dusun > 0 && !empty($alamat)) {
        // Cek apakah No KK sudah ada (duplikat)
        $cek = $keluargaModel->getKeluargaByNoKK($no_kk);
        if ($cek) {
            $_SESSION['status'] = 'tambah_duplikat';
            header('Location: ../controller/keluarga.php');
            exit;
        }

        // Tambah data keluarga
        if ($keluargaModel->tambahKeluarga($no_kk, $id_dusun, $alamat, $rt, $rw, $id_kepala_keluarga)) {
            $_SESSION['status'] = 'tambah_sukses';
        } else {
            $_SESSION['status'] = 'tambah_gagal';
        }
    } else {
        $_SESSION['status'] = 'tambah_kosong';
    }

    header('Location: ../controller/keluarga.php');
    exit;
} else {
    $_SESSION['status'] = 'invalid_access';
    header('Location: ../controller/keluarga.php');
    exit;
}
?>
