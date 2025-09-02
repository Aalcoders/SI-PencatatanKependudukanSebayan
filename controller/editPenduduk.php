<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../controller/login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Penduduk.php';

$db = new Database();
$pendudukModel = new Penduduk($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    

    $nik = $_POST['nik'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $tempat_lahir = $_POST['tempat_lahir'] ?? '';
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $id_pendidikan = (int)$_POST['id_pendidikan'];
    $id_pekerjaan = (int)$_POST['id_pekerjaan'];
    $id_dusun = (int)$_POST['id_dusun'];
    $alamat = $_POST['alamat'] ?? '';
    $rt = $_POST['rt'] ?? '';
    $rw = $_POST['rw'] ?? '';
    $status_perkawinan = $_POST['status_perkawinan'] ?? '';
    $status_kependudukan = $_POST['status_kependudukan'] ?? '';

    if (
        !empty($nik) && !empty($nama) && !empty($tempat_lahir) && !empty($tanggal_lahir) &&
        !empty($jenis_kelamin) && !empty($agama) && $id_pendidikan && $id_pekerjaan && $id_dusun &&
        !empty($alamat) && !empty($rt) && !empty($rw) && !empty($status_perkawinan)
    ) {

        // Hitung umur otomatis dari tanggal lahir
        $umur = date_diff(date_create($tanggal_lahir), date_create('today'))->y;

        // Panggil fungsi edit dari model
        $result = $pendudukModel->editPenduduk(
            $nik,
            $nama,
            $tempat_lahir,
            $tanggal_lahir,
            $jenis_kelamin,
            $agama,
            $id_pendidikan,
            $id_pekerjaan,
            $id_dusun,
            $alamat,
            $rt,
            $rw,
            $status_perkawinan,
            $umur,
            $status_kependudukan
        );

        if ($result) {
            $_SESSION['status'] = 'edit_sukses';
        } else {
            $_SESSION['status'] = 'edit_gagal';
        }
    } else {
        $_SESSION['status'] = 'edit_kosong';
    }

    header('Location: ../controller/penduduk.php');
    exit;
} else {
    header('Location: ../controller/penduduk.php');
    exit;
}
