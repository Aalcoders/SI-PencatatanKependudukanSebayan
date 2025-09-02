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

    if (!empty($no_kk)) {
        // Hapus data anggota keluarga yang terkait terlebih dahulu
        $conn = $db->connection;  // gunakan $db->connection, bukan getConnection()
        if ($conn) {
            $stmt = $conn->prepare("DELETE FROM anggotakeluarga WHERE no_kk = ?");
            if ($stmt) {
                $stmt->bind_param('s', $no_kk);
                if ($stmt->execute()) {
                    // Jika berhasil hapus anggota, lanjutkan hapus keluarga
                    if ($keluargaModel->deleteKeluarga($no_kk)) {
                        $_SESSION['status'] = 'hapus_sukses';
                    } else {
                        $_SESSION['status'] = 'hapus_gagal_keluarga';
                    }
                } else {
                    $_SESSION['status'] = 'hapus_gagal_anggota';
                }
                $stmt->close();
            } else {
                $_SESSION['status'] = 'prepare_stmt_gagal';
            }
        } else {
            $_SESSION['status'] = 'koneksi_gagal';
        }
    } else {
        $_SESSION['status'] = 'hapus_no_kk';
    }

    header('Location: ../controller/keluarga.php');
    exit;
} else {
    $_SESSION['status'] = 'hapus_invalid_access';
    header('Location: ../controller/keluarga.php');
    exit;
}
?>
