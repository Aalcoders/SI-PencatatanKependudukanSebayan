<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
setlocale(LC_TIME, 'id_ID', 'Indonesian', 'id'); // Pastikan ini ada untuk format tanggal Indonesia
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../models/Pegawai.php';

try {
    $db = new Database();
    $pegawai = new Pegawai($db);
    $dataPegawai = $pegawai->getAllPegawai();
    // Pastikan dataPegawai adalah array, bahkan jika kosong
    if (!is_array($dataPegawai)) {
        $dataPegawai = [];
    }
} catch (Exception $e) {
    echo "<html><head><title>Error</title>";
    // Gunakan Times New Roman untuk halaman error juga
    echo "<style>
            body { font-family: 'Times New Roman', Times, serif; background: #f5f5f5; padding: 20px; }
            .error { color: red; text-align: center; font-size: 1.2rem; }
          </style>";
    echo "</head><body>";
    echo "<div class='error'>Terjadi kesalahan saat mengambil data pegawai: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "</body></html>";
    exit;
}

// header('Content-Type: text/html; charset=utf-8'); // Ini sudah ada di paling atas, jadi tidak perlu diulang
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pegawai Desa Sebayan</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif; /* Font Times New Roman */
            font-size: 11pt; /* Konsisten dengan laporan sebelumnya */
            margin: 20px; /* Margin untuk tampilan browser */
            background: white;
            color: black;
        }

        @page {
            margin: 20mm; /* Margin untuk print, konsisten */
        }

        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 2mm; /* Margin cetak */
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .header {
                padding-top: 0px; /* Rapatkan header ke atas halaman cetak */
                margin-top: 0px; /* Rapatkan header ke atas halaman cetak */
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
            justify-content: center;
            border-bottom: 2px solid black;
            padding-bottom: 10px; /* Mengurangi padding bawah header */
            margin-bottom: 10px; /* Mengurangi margin bawah header */
            padding-top: 5px; /* Mengurangi padding atas header */
            margin-top: 0px; /* Merapatkan header ke bagian atas halaman */
        }

        /* Hapus .logo-wrapper dan .logo styles */
        /* .logo-wrapper { ... } */
        /* .logo { ... } */

        .instansi {
            text-align: center;
            width: 100%;
        }

        .instansi h1 {
            font-size: 18pt; /* Konsisten */
            font-weight: bold;
            margin: 0;
        }

        .instansi p {
            font-size: 11pt; /* Konsisten */
            margin: 2px 0;
            line-height: 1.4;
        }

        .judul-laporan {
            text-align: center;
            font-size: 13pt; /* Konsisten */
            font-weight: bold;
            margin-top: 10px; /* Mengurangi margin atas judul laporan */
            margin-bottom: 5px;
            text-decoration: none; /* Hilangkan underline */
        }

        .tanggal-cetak {
            text-align: center;
            margin-top: 2px;
            font-size: 11pt; /* Konsisten */
            margin-bottom: 20px;
        }

        .jumlah-data { /* Tambahkan style ini agar konsisten */
            text-align: right;
            margin-top: 0px;
            margin-bottom: 15px;
            font-weight: bold;
            font-size: 11pt;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0px; /* Rapatkan ke jumlah data */
            font-size: 10pt;
        }

        th, td {
            border: 1px solid #000; /* Border hitam solid */
            padding: 6px; /* Konsisten */
            text-align: left;
            word-wrap: break-word; /* Untuk teks panjang */
        }

        th {
            background-color: #f2f2f2; /* Background abu-abu muda */
            color: black; /* Teks hitam */
        }

        /* Hapus background zebra */
        tr:nth-child(even) {
            background-color: #fff;
        }

        .no-data {
            text-align: center;
            font-style: italic;
            color: #777;
        }

        .footer { /* Konsisten dengan .footer di laporan lain */
            margin-top: 60px;
            width: 100%;
            display: flex;
            justify-content: flex-end;
            font-size: 11pt;
        }

        .footer .kanan { /* Konsisten dengan .kanan di laporan lain */
            text-align: center;
        }

        .footer p {
            margin: 2px 0;
            font-size: 11pt; /* Konsisten */
        }

        .footer .jabatan {
            font-weight: bold;
            /* margin-bottom: 60px; <-- Ini dihapus karena membuat ruang terlalu besar, pangganti dengan <br><br><br> */
        }

        .footer .nama-kades {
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
        <p>Alamat: Jl. Sejangkung, Sebayan, Kec. Sambas,<br>Kabupaten Sambas, Kalimantan Barat 79460</p>
    </div>
</div>

<div class="judul-laporan">LAPORAN DATA PEGAWAI DESA SEBAYAN</div>
<div class="tanggal-cetak">Tanggal Cetak: <?= strftime('%d %B %Y', strtotime('now')) ?></div> <div class="jumlah-data">Jumlah: <?= count($dataPegawai) ?> orang</div> <table>
    <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 20%;">NIK</th>
            <th style="width: 30%;">Nama</th>
            <th style="width: 25%;">Jabatan</th>
            <th style="width: 20%;">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($dataPegawai)): ?>
            <tr>
                <td colspan="5" class="no-data">Tidak ada data pegawai.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($dataPegawai as $index => $row): ?>
                <tr>
                    <td style="text-align: center;"><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($row['nik'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['nama'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['jabatan'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['status'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="footer">
    <div class="kanan">
        <p>Sambas, <?= strftime('%d %B %Y', strtotime('now')) ?></p>
        <p class="jabatan">Kepala Desa Sebayan</p>
        <br><br><br> <p class="nama-kades"><strong><u>AL INSAN, A.Md, S.H</u></strong></p>
    </div>
</div>

<div class="no-print">
    <button onclick="window.print()">Cetak Laporan</button>
</div>

</body>
</html>