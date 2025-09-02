<?php
require_once '../controller/db.php';
require_once '../models/Keluarga.php';
require_once '../models/Penduduk.php';
require_once '../models/Dusun.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];

    $db = new Database();
    $conn = $db->connection;
    $keluargaModel = new Keluarga($db);

    if (($handle = fopen($file, "r")) !== false) {
        // Lewati baris header
        fgetcsv($handle, 1000, ",");

        $sukses = 0;
        $gagal = 0;

        while (($data = fgetcsv($handle, 1000, ",")) !== false) {
            // Format: no_kk, kepala_keluarga(nik), id_dusun, alamat, rt, rw
            $no_kk = $data[0];
            $kepala = $data[1];
            $id_dusun = $data[2];
            $alamat = $data[3];
            $rt = $data[4];
            $rw = $data[5];

            if ($no_kk && $kepala && $id_dusun && $alamat && $rt && $rw) {
                $stmt = $conn->prepare("INSERT INTO keluarga (no_kk, kepala_keluarga, id_dusun, alamat, rt, rw) 
                    VALUES (?, ?, ?, ?, ?, ?)");

                if ($stmt) {
                    $stmt->bind_param("ssisss", $no_kk, $kepala, $id_dusun, $alamat, $rt, $rw);
                    if ($stmt->execute()) {
                        $sukses++;
                    } else {
                        $gagal++;
                    }
                } else {
                    $gagal++;
                }
            }
        }
        fclose($handle);

        $_SESSION['status'] = $sukses > 0 ? 'tambah_sukses' : 'tambah_gagal';
    } else {
        $_SESSION['status'] = 'tambah_gagal';
    }

    header("Location: ../controller/keluarga.php");
    exit();
} else {
    $_SESSION['status'] = 'unauthorized';
    header("Location: ../controller/keluarga.php");
    exit();
}
