<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Penduduk.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik               = trim($_POST['nik']);
    $nama              = trim($_POST['nama']);
    $tempat_lahir      = trim($_POST['tempat_lahir']);
    $tanggal_lahir     = trim($_POST['tanggal_lahir']);
    $jenis_kelamin     = trim($_POST['jenis_kelamin']);
    $agama             = trim($_POST['agama']);
    $id_pendidikan     = intval($_POST['id_pendidikan']);
    $id_pekerjaan      = intval($_POST['id_pekerjaan']);
    $id_dusun          = intval($_POST['id_dusun']);
    $alamat            = trim($_POST['alamat']);
    $rt                = trim($_POST['rt']);
    $rw                = trim($_POST['rw']);
    $status_perkawinan = trim($_POST['status_perkawinan']);
    $status_kependudukan = trim($_POST['status_kependudukan']);

    // Hitung umur
    $umur = date_diff(date_create($tanggal_lahir), date_create('today'))->y;

    if (!empty($nik) && !empty($nama) && !empty($tempat_lahir) && !empty($tanggal_lahir) &&
        !empty($jenis_kelamin) && !empty($agama) && $id_pendidikan && $id_pekerjaan && $id_dusun &&
        !empty($alamat) && !empty($rt) && !empty($rw) && !empty($status_perkawinan) && !empty($status_perkawinan)) {
        
        $db = new Database();
        $pendudukModel = new Penduduk($db);

        $success = $pendudukModel->tambahPenduduk(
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


        $_SESSION['status'] = $success ? 'edit_sukses' : 'edit_gagal';
    } else {
        $_SESSION['status'] = 'edit_kosong';
    }

    header('Location: ../controller/penduduk.php');
    exit;
} else {
    header('Location: ../controller/penduduk.php');
    exit;
}
