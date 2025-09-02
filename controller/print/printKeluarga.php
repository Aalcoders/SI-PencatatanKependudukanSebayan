<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
setlocale(LC_TIME, 'id_ID', 'Indonesian', 'id'); // Pastikan ini ada untuk format tanggal Indonesia
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../models/Keluarga.php';

try {
    $db = new Database();
    $keluarga = new Keluarga($db);
    $dataKeluarga = $keluarga->getAllKeluarga();
    if (!is_array($dataKeluarga)) {
        $dataKeluarga = [];
    }
} catch (Exception $e) {
    echo "<html><head><title>Error</title>";
    echo "<style>
            body { font-family: 'Times New Roman', Times, serif; background: #f5f5f5; padding: 20px; }
            .error { color: red; text-align: center; font-size: 1.2rem; }
          </style>";
    echo "</head><body>";
    echo "<div class='error'>Terjadi kesalahan saat mengambil data keluarga: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "</body></html>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Keluarga</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif; /* Font Times New Roman */
            font-size: 11pt; /* Kembali ke 11pt agar konsisten dengan laporan penduduk */
            margin: 10px; /* Tetap 20px, ini margin di browser */
            background: white;
            color: black;
        }

        /* Aturan @page tetap dipertahankan jika Anda memang ingin margin spesifik untuk print */
        @page {
            margin: 20mm; /* Disamakan dengan body margin @media print */
        }

        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 2mm; /* Sesuai dengan laporan sebelumnya */
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .header {
                /* Mengurangi padding-top dan margin-top pada print untuk merapatkan */
                padding-top: 0px; /* Disesuaikan untuk print */
                margin-top: 0px; /* Disesuaikan untuk print */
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
            padding-bottom: 10px; /* Sedikit dikurangi untuk merapatkan ke bawah */
            margin-bottom: 10px;
            padding-top: 5px; /* Mengurangi padding-top untuk merapatkan ke atas */
            margin-top: 0px; /* Disesuaikan agar header paling atas */
        }

        .instansi {
            text-align: center;
            width: 100%;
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
            margin-top: 10px; /* Sedikit dikurangi untuk merapatkan ke header */
            margin-bottom: 5px;
            text-decoration: none;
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
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
            word-wrap: break-word;
        }
        th {
            background-color: #f2f2f2;
            color: black;
        }
        tr:nth-child(even) {
            background-color: #fff;
        }
        .no-data {
            text-align: center;
            font-style: italic;
            color: #777;
        }

        .footer {
            margin-top: 60px;
            width: 100%;
            display: flex;
            justify-content: flex-end;
        }
        .footer .kanan {
            text-align: center;
        }
        .footer p {
            margin: 2px 0;
            font-size: 11pt;
        }
        .footer .jabatan {
            font-weight: bold;
        }
        .footer .nama-kades {
            margin-top: 0;
        }

        .no-print {
            margin-top: 10px;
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

<div class="judul-laporan">LAPORAN DATA KELUARGA DESA SEBAYAN</div>
<div class="tanggal-cetak">Tanggal Cetak: <?= strftime('%d %B %Y', strtotime('now')) ?></div>
<div class="jumlah-data">Jumlah: <?= count($dataKeluarga) ?> KK</div>

<table>
    <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 15%;">No. KK</th>
            <th style="width: 25%;">Nama Kepala Keluarga</th>
            <th style="width: 15%;">Dusun</th>
            <th style="width: 25%;">Alamat</th>
            <th style="width: 15%;">RT/RW</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($dataKeluarga)): ?>
            <tr>
                <td colspan="6" class="no-data">Tidak ada data keluarga. Silakan tambahkan data di sistem.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($dataKeluarga as $index => $k): ?>
                <tr>
                    <td style="text-align: center;"><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($k['no_kk']) ?></td>
                    <td><?= htmlspecialchars($k['nama_kepala']) ?></td>
                    <td><?= htmlspecialchars($k['nama_dusun']) ?></td>
                    <td><?= htmlspecialchars($k['alamat']) ?></td>
                    <td style="text-align: center;"><?= htmlspecialchars($k['rt']) ?>/<?= htmlspecialchars($k['rw']) ?></td>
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
    <button onclick="window.print()">Cetak Sekarang</button>
</div>

</body>
</html>