<?php
header('Content-Type: text/html; charset=utf-8');
setlocale(LC_TIME, 'id_ID', 'Indonesian', 'id'); // Tambahkan ini untuk format tanggal Indonesia
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../models/Kematian.php';

try {
    $db = new Database();
    $kematian = new Kematian($db);
    $dataKematian = $kematian->getAllKematian();
    if (!is_array($dataKematian)) {
        $dataKematian = [];
    }
} catch (Exception $e) {
    echo "<html><head><title>Error</title>";
    // Hapus link Poppins, gunakan Times New Roman di sini juga
    echo "<style>
            body { font-family: 'Times New Roman', Times, serif; background: #f5f5f5; padding: 20px; }
            .error { color: red; text-align: center; font-size: 1.2rem; }
          </style>";
    echo "</head><body>";
    echo "<div class='error'>Terjadi kesalahan saat mengambil data kematian: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "</body></html>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kematian</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif; /* Font Times New Roman */
            font-size: 11pt;
            margin: 40px;
            background: white;
            color: black; /* Warna teks hitam */
        }
        @media print {
            .no-print { display: none; }
            body {
                margin: 2mm; /* Margin print yang standar */
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .header {
                padding-top: 0px;
                border-bottom: 2px solid black;
            }
            .instansi {
                padding-left: 0;
                padding-right: 0;
            }
            table {
                page-break-after: auto;
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            thead {
                display: table-header-group;
            }
            tfoot {
                display: table-footer-group;
            }
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: center; /* Teks di tengah karena tidak ada logo di samping */
            /* position: relative; /* Tidak perlu absolute positioning untuk logo lagi */
            border-bottom: 2px solid black;
            padding-bottom: 15px; /* Sesuai dengan laporan sebelumnya */
            margin-bottom: 10px; /* Sesuai dengan laporan sebelumnya */
            padding-top: 0px; /* Sesuai dengan laporan sebelumnya */
        }
        /* Hapus .logo-wrapper dan .logo styles karena logo dihilangkan */
        /* .logo-wrapper { ... } */
        /* .logo { ... } */

        .instansi {
            text-align: center;
            width: 100%; /* Mengisi lebar penuh */
            /* Margin kiri dan kanan tidak perlu lagi karena tidak ada logo */
            /* margin-left: 100px; */
            /* margin-right: 100px; */
        }
        .instansi h1 {
            font-size: 18pt;
            font-weight: bold;
            margin: 0;
        }
        .instansi p {
            font-size: 11pt;
            margin: 2px 0;
            line-height: 1.4;
        }

        .judul-laporan {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 5px; /* Tetap sedikit lebih rapat */
            text-decoration: none; /* Pastikan tidak ada underline */
        }
        .tanggal-cetak {
            text-align: center;
            margin-top: 2px;
            font-size: 11pt;
            margin-bottom: 20px;
        }
        .jumlah-data {
            text-align: right;
            margin-top: 0px;
            margin-bottom: 15px;
            font-weight: bold;
            font-size: 11pt;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0px;
            font-size: 10pt;
        }
        th, td {
            border: 1px solid #000; /* Border hitam solid */
            padding: 6px;
            text-align: left; /* Rata kiri untuk kolom teks, center untuk angka/No */
            word-wrap: break-word;
        }
        th {
            background-color: #f2f2f2; /* Background abu-abu muda */
            color: black; /* Teks hitam */
        }
        /* Hapus background zebra, jika tidak ada di laporan sebelumnya */
        tr:nth-child(even) {
            background-color: #fff; /* Pastikan tidak ada background untuk baris genap */
        }
        .no-data {
            text-align: center;
            font-style: italic;
            color: #777;
        }
        .footer { /* Gunakan kelas .footer untuk konsistensi */
            margin-top: 60px;
            width: 100%;
            display: flex;
            justify-content: flex-end;
        }
        .footer .kanan { /* Tambahkan div ini agar teks tanda tangan rata kanan */
            text-align: center; /* Konten di dalam div kanan rata tengah */
        }
        .footer p { /* Gaya untuk paragraf di footer/ttd */
            margin: 2px 0;
            font-size: 11pt; /* Sesuaikan font size */
        }
        .footer .jabatan {
            font-weight: bold;
        }
        .footer .nama-kades { /* Gaya spesifik untuk nama kades */
            margin-top: 0; /* Sesuaikan jika perlu */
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
            font-size: 11pt;
        }
        .no-print button:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="instansi">
        <h1>PEMERINTAH DESA SEBAYAN</h1>
        <p>KECAMATAN SAMBAS, KABUPATEN SAMBAS</p>
        <p>Alamat: Jl. Sejangkung, Sebayan, Kec. Sambas,<br> Kabupaten Sambas, Kalimantan Barat 79460</p>
    </div>
</div>

<div class="judul-laporan">LAPORAN DATA KEMATIAN DESA SEBAYAN</div>
<div class="tanggal-cetak">Tanggal Cetak: <?= date('d-m-Y') ?></div>
<div class="jumlah-data">Jumlah: <?= count($dataKematian) ?> orang</div>

<table>
    <thead>
        <tr>
            <th style="width: 5%;">No</th> <th style="width: 15%;">NIK</th>
            <th style="width: 20%;">Nama</th>
            <th style="width: 12%;">Tanggal Lahir</th>
            <th style="width: 12%;">Tanggal Meninggal</th>
            <th style="width: 15%;">Tempat Meninggal</th>
            <th style="width: 10%;">Sebab Kematian</th>
            <th style="width: 11%;">Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($dataKematian)): ?>
            <tr><td colspan="8" class="no-data">Tidak ada data kematian.</td></tr>
        <?php else: ?>
            <?php foreach ($dataKematian as $index => $k): ?>
                <tr>
                    <td style="text-align: center;"><?= $index + 1 ?></td> <td><?= htmlspecialchars($k['nik']) ?></td>
                    <td><?= htmlspecialchars($k['nama']) ?></td>
                    <td><?= htmlspecialchars($k['tanggal_lahir']) ?></td>
                    <td><?= htmlspecialchars($k['tanggal_meninggal']) ?></td>
                    <td><?= htmlspecialchars($k['tempat_meninggal']) ?></td>
                    <td><?= htmlspecialchars($k['sebab_kematian']) ?></td>
                    <td><?= htmlspecialchars($k['keterangan']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="footer">
    <div class="kanan">
        <p>Sambas, <?= strftime('%d %B %Y', strtotime('now')) ?></p>
        <p class="jabatan">Kepala Desa Sebayan</p>
        <br><br><br>
        <p class="nama-kades"><strong><u>AL INSAN, A.Md, S.H</u></strong></p>
    </div>
</div>

<div class="no-print">
    <button onclick="window.print()">Cetak Laporan</button>
</div>

</body>
</html>