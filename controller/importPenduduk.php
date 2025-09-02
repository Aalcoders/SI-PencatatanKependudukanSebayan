<?php
require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Penduduk.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];

    $db = new Database();
    $conn = $db->connection;

    if (($handle = fopen($file, "r")) !== false) {
        // Lewati baris header CSV
        fgetcsv($handle, 1000, ",");

        // Siapkan prepared statement insert
        $stmt = $conn->prepare("INSERT INTO penduduk 
            (nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, 
            id_pendidikan, id_pekerjaan, id_dusun, alamat, rt, rw, 
            status_perkawinan, status_kependudukan) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        if (!$stmt) {
            die("Gagal menyiapkan query: " . $conn->error);
        }

        // Loop isi data
        while (($data = fgetcsv($handle, 1000, ",")) !== false) {
            if (count($data) < 14 || empty($data[0])) {
                continue; // skip baris kosong atau tidak lengkap
            }

            $nik                 = trim($data[0]);
            $nama                = trim($data[1]);
            $tempat_lahir        = trim($data[2]);
            $tanggal_lahir       = trim($data[3]);
            $jenis_kelamin       = trim($data[4]);
            $agama               = trim($data[5]);
            $id_pendidikan       = (int) $data[6];
            $id_pekerjaan        = (int) $data[7];
            $id_dusun            = (int) $data[8];
            $alamat              = trim($data[9]);
            $rt                  = (int) $data[10];
            $rw                  = (int) $data[11];
            $status_perkawinan   = trim($data[12]);
            $status_kependudukan = trim($data[13]);

            // Cek apakah NIK sudah ada
            $cek = $conn->prepare("SELECT nik FROM penduduk WHERE nik = ?");
            $cek->bind_param("s", $nik);
            $cek->execute();
            $cek->store_result();

            if ($cek->num_rows === 0) {
                // Insert jika belum ada
                $stmt->bind_param(
                    "ssssssiiisisss",
                    $nik, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $agama,
                    $id_pendidikan, $id_pekerjaan, $id_dusun, $alamat, $rt, $rw,
                    $status_perkawinan, $status_kependudukan
                );

                if (!$stmt->execute()) {
                    echo "Gagal menyimpan data NIK: $nik - " . $stmt->error . "<br>";
                }
            }
            $cek->close(); // Tutup query pengecekan
        }

        fclose($handle);
        $stmt->close();
        $db->close();

        header("Location: ../controller/penduduk.php?import=success");
        exit;
    } else {
        echo "Gagal membuka file CSV.";
    }
} else {
    echo "Akses tidak valid.";
}
