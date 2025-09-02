<?php
session_start();
require_once 'db.php';
require_once '../models/Penduduk.php';
require_once '../models/Kematian.php';

$db = new Database();
$penduduk = new Penduduk($db);
$kematian = new Kematian($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = $_POST['nik'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
    $tanggal_meninggal = $_POST['tanggal_meninggal'] ?? '';
    $tempat_meninggal = $_POST['tempat_meninggal'] ?? '';
    $sebab_kematian = $_POST['sebab_kematian'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';

    if ($tanggal_meninggal && $tempat_meninggal && $sebab_kematian) {
        $berhasilTambah = $kematian->tambahKematian(
            $nik, $nama, $tanggal_lahir,
            $tanggal_meninggal, $tempat_meninggal, $sebab_kematian, $keterangan
        );

        if ($berhasilTambah) {
            $penduduk->deletePenduduk($nik);
            $_SESSION['status'] = 'pindah_meninggal_sukses';
        } else {
            $_SESSION['status'] = 'pindah_meninggal_gagal';
        }
    } else {
        $_SESSION['status'] = 'form_kematian_kosong';
    }

    header("Location: ../controller/penduduk.php");
    exit;
}
