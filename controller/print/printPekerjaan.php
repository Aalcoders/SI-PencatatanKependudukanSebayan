<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../models/Pekerjaan.php';

try {
    $db = new Database();
    $pekerjaan = new Pekerjaan($db);
    $dataPekerjaan = $pekerjaan->getAllPekerjaan();
} catch (Exception $e) {
    header('Content-Type: text/html; charset=utf-8');
    echo "<html><head><title>Error</title>";
    echo "<link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap' rel='stylesheet'>";
    echo "<style>
            body { font-family: 'Poppins', Arial, sans-serif; background: #f5f5f5; padding: 20px; }
            .error { color: red; text-align: center; font-size: 1.2rem; }
          </style>";
    echo "</head><body>";
    echo "<div class='error'>Terjadi kesalahan saat mengambil data pekerjaan: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "</body></html>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Laporan Data Pekerjaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            margin: 40px;
            background: white;
            font-size: 11pt;
            color: #000;
        }

        @page {
            margin: 2.5cm 2cm 3.5cm 2cm;
        }

        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0;
            }
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            border-bottom: 2px solid black;
            padding-bottom: 20px;
            margin-bottom: 10px;
            margin-top: 20px;
        }

        .logo-wrapper {
            position: absolute;
            left: 0;
        }

        .logo {
            width: 150px;
            height: auto;
        }

        .instansi {
            text-align: center;
            width: 100%;
        }

        .instansi h1 {
            font-size: 20pt;
            font-weight: bold;
            margin: 0;
        }

        .instansi p {
            font-size: 11pt;
            margin: 2px 0;
        }

        .judul-laporan {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            margin-top: 20px;
            text-decoration: underline;
        }

        .tanggal-cetak {
            text-align: center;
            margin-top: 5px;
            font-size: 11pt;
        }

        .jumlah-data {
            text-align: right;
            margin-top: 20px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 10pt;
        }

        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
            word-wrap: break-word;
        }

        th {
            background-color: #2980b9;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .no-data {
            text-align: center;
            font-style: italic;
            color: #777;
        }

        .ttd {
            position: absolute;
            bottom: 40px;
            right: 60px;
            text-align: right;
            font-size: 11pt;
        }

        .ttd p {
            margin: 2px 0;
        }

        .ttd .jabatan {
            font-weight: bold;
        }

        .nama-kades {
            width: 100%;
            text-align: center;
            margin-top: -10px;
        }

        .no-print {
            margin-top: 20px;
            text-align: center;
        }

        .no-print button {
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .no-print button:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="logo-wrapper">
        <img src="../assets/guruable-master/assets/images/logosambas.png" alt="Logo Sambas" class="logo">
    </div>
    <div class="instansi">
        <h1>PEMERINTAH DESA SEBAYAN</h1>
        <p>KECAMATAN SAMBAS, KABUPATEN SAMBAS</p>
        <p>Alamat: Jl. Sejangkung, Sebayan, Kec. Sambas,<br>Kabupaten Sambas, Kalimantan Barat 79460</p>
    </div>
</div>

<div class="judul-laporan">LAPORAN DATA PEKERJAAN</div>
<div class="tanggal-cetak">Tanggal Cetak: <?= date('d-m-Y') ?></div>
<div class="jumlah-data">Jumlah: <?= count($dataPekerjaan) ?> jenis pekerjaan</div>

<table>
    <tr>
        <th>No</th>
        <th>ID Pekerjaan</th>
        <th>Nama Pekerjaan</th>
    </tr>

    <?php if (empty($dataPekerjaan)): ?>
        <tr>
            <td colspan="3" class="no-data">Tidak ada data pekerjaan yang tersedia.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($dataPekerjaan as $index => $p): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($p['id_pekerjaan']) ?></td>
                <td><?= htmlspecialchars($p['nama_pekerjaan']) ?></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

<div class="ttd">
    <p>Sambas, <?= date('d F Y') ?></p>
    <p class="jabatan">Kepala Desa Sebayan</p>
    <br><br><br>
    <p class="nama-kades"><strong><u>AL INSAN, A.Md, S.H</u></strong></p>
</div>

<div class="no-print">
    <button onclick="window.print()">Cetak Sekarang</button>
</div>

<script>
    window.print();
</script>

</body>
</html>
