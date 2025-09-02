<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../models/Pendidikan.php';

try {
    $db = new Database();
    $pendidikan = new Pendidikan($db);
    $dataPendidikan = $pendidikan->getAllPendidikan();
    if (!is_array($dataPendidikan)) {
        $dataPendidikan = [];
    }
} catch (Exception $e) {
    header('Content-Type: text/html; charset=utf-8');
    echo "<html><head><title>Error</title>";
    echo "<link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap' rel='stylesheet'>";
    echo "<style>
        body { font-family: 'Poppins', Arial, sans-serif; background: linear-gradient(145deg, #f5f7fa, #c3cfe2); padding: 20px; }
        .error { color: #e74c3c; text-align: center; font-size: 1.2rem; }
    </style>";
    echo "</head><body>";
    echo "<div class='error'>Terjadi kesalahan saat mengambil data pendidikan: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "</body></html>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Data Pendidikan</title>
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

        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            border-bottom: 2px solid black;
            padding-bottom: 20px;
            margin-top: 40px;
            margin-bottom: 20px;
        }

        .logo {
            width: 140px;
            position: absolute;
            left: 0;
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
            font-size: 11pt;
            margin-top: 5px;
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
            width: 100%;
            margin-top: 80px;
            display: flex;
            justify-content: flex-end;
        }

        .ttd-content {
            text-align: center;
            font-size: 11pt;
        }

        .ttd-content .jabatan {
            font-weight: bold;
            margin-bottom: 60px;
        }

        .ttd-content .nama-kades {
            font-weight: bold;
            text-decoration: underline;
            margin-top: 0;
        }

        .no-print {
            margin-top: 30px;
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

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="header">
    <img src="../assets/guruable-master/assets/images/logosambas.png" alt="Sambas Logo" class="logo">
    <div class="instansi">
        <h1>PEMERINTAH DESA SEBAYAN</h1>
        <p>KECAMATAN SAMBAS, KABUPATEN SAMBAS</p>
        <p>Alamat: Jl. Sejangkung, Sebayan, Kec. Sambas,<br>Kabupaten Sambas, Kalimantan Barat 79460</p>
    </div>
</div>

<div class="judul-laporan">LAPORAN DATA PENDIDIKAN</div>
<div class="tanggal-cetak">Tanggal Cetak: <?= date('d-m-Y') ?></div>
<div class="jumlah-data">Jumlah: <?= count($dataPendidikan) ?> jenis pendidikan</div>

<table>
    <tr>
        <th>No</th>
        <th>ID Pendidikan</th>
        <th>Pendidikan Terakhir</th>
    </tr>
    <?php if (empty($dataPendidikan)): ?>
        <tr><td colspan="3" class="no-data">Tidak ada data pendidikan. Silakan tambahkan data di sistem.</td></tr>
    <?php else: ?>
        <?php foreach ($dataPendidikan as $index => $row): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($row['id_pendidikan'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($row['pendidikan_terakhir'] ?? 'N/A') ?></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

<div class="ttd">
    <div class="ttd-content">
        <p>Sambas, <?= date('d F Y') ?></p>
        <p class="jabatan">Kepala Desa Sebayan</p>
        <p class="nama-kades">AL INSAN, A.Md, S.H</p>
    </div>
</div>

<div class="no-print">
    <button onclick="window.print()">Cetak Sekarang</button>
</div>

<script>
    window.print();
</script>

</body>
</html>
