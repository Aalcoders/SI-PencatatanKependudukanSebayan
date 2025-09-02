<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Pegawai.php';
require_once __DIR__ . '/../models/Penduduk.php';

$db = new Database();
$pegawaiModel = new Pegawai($db);
$pendudukModel = new Penduduk($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik     = trim($_POST['nik'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $status  = trim($_POST['status'] ?? '');

    // Validasi form kosong
    if (empty($nik) || empty($jabatan) || empty($status)) {
        $_SESSION['status'] = 'tambah_kosong';
        header('Location: ../controller/pegawai.php');
        exit;
    }

    // Cek apakah NIK sudah ada di tabel pegawai
    $cek = $pegawaiModel->getPegawaiByNik($nik);
    if ($cek) {
        $_SESSION['status'] = 'tambah_duplikat';
        header('Location: ../controller/pegawai.php');
        exit;
    }

    // Ambil nama dari tabel penduduk
    $penduduk = $pendudukModel->getPendudukByNik($nik);
    $nama = $penduduk['nama'] ?? null;

    if (!$nama) {
        $_SESSION['status'] = 'tambah_nama_tidak_ditemukan';
        header('Location: ../controller/pegawai.php');
        exit;
    }

    // Tambah data
    if ($pegawaiModel->tambahPegawai($nik, $nama, $jabatan, $status)) {
        $_SESSION['status'] = 'tambah_sukses';
    } else {
        $_SESSION['status'] = 'tambah_gagal';
    }

    header('Location: ../controller/pegawai.php');
    exit;
} else {
    $_SESSION['status'] = 'unauthorized';
    header('Location: ../controller/pegawai.php');
    exit;
}

