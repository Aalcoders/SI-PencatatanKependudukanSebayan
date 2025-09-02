<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Jumlah Penduduk Anak-anak Desa Sebayan</title> <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            margin: 40px; /* Kembali ke margin standar */
            background-color: white;
            color: black;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 2px solid black;
            padding-bottom: 15px;
            margin-bottom: 10px;
            position: relative;
            padding-top: 0px;
        }

        .instansi {
            text-align: center;
            width: 100%;
            padding-left: 0;
            padding-right: 0;
            box-sizing: border-box;
        }

        .instansi h1 {
            font-size: 18pt; /* Kembali ke ukuran semula */
            font-weight: bold;
            margin: 0;
        }

        .instansi p {
            font-size: 11pt; /* Kembali ke ukuran semula */
            margin: 2px 0; /* Kembali ke ukuran semula */
            line-height: 1.4; /* Kembali ke ukuran semula */
        }

        /* Gaya untuk judul laporan */
        .report-title {
            text-align: center;
            font-size: 13pt; /* Kembali ke ukuran semula */
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 25px;
        }

        .info p {
            display: flex;
            margin: 2px 0;
        }

        .info .info-label {
            font-weight: bold;
            min-width: 110px; /* Kembali ke ukuran semula */
            text-align: left;
            white-space: nowrap;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 10pt; /* Kembali ke ukuran semula */
        }

        th, td {
            border: 1px solid #000;
            text-align: center;
            padding: 6px; /* Kembali ke ukuran semula */
        }

        th {
            background-color: #f2f2f2;
        }

        .footer {
            margin-top: 60px; /* Kembali ke ukuran semula */
            width: 100%;
            display: flex;
            justify-content: flex-end;
        }

        .footer .kanan {
            text-align: center;
        }

        .footer .kanan p {
            margin: 2px 0;
        }

        .footer .kanan .jabatan {
            font-weight: bold;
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
            font-size: 11pt;
            cursor: pointer;
        }

        .no-print button:hover {
            background: #2980b9;
        }

        @media print {
            body {
                margin: 20mm; /* Kembali ke ukuran semula */
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none;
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

<div class="report-title">
    LAPORAN JUMLAH DATA PENDUDUK ANAK-ANAK DESA SEBAYAN PER HARI INI </div>

<?php
setlocale(LC_TIME, 'id_ID', 'Indonesian', 'id');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../models/Penduduk.php';

try {
    $db = new Database();
    $penduduk = new Penduduk($db);
    $dataPenduduk = $penduduk->getAllPenduduk();
    if (!is_array($dataPenduduk)) {
        $dataPenduduk = [];
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error koneksi database atau model Penduduk: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}

// Inisialisasi ringkasan untuk total penduduk anak-anak desa
$totalPendudukAnak = [
    'desa' => 'Sebayan',
    'l' => 0,
    'p' => 0,
    'jml_lp' => 0,
];

$tanggalSekarang = new DateTime(); // Tanggal saat ini
$batasUsia = 17; // Batas usia (di bawah 17 tahun)

foreach ($dataPenduduk as $p) {
    // Pastikan ada kolom 'tanggal_lahir' dan tidak kosong
    if (isset($p['tanggal_lahir']) && !empty($p['tanggal_lahir'])) {
        try {
            $tanggalLahir = new DateTime($p['tanggal_lahir']);
            $interval = $tanggalLahir->diff($tanggalSekarang);
            $usia = $interval->y; // Ambil usia dalam tahun

            // Cek jika usia di bawah 17 tahun
            if ($usia < $batasUsia) {
                $jk = strtolower($p['jenis_kelamin'] ?? '-');
                if ($jk === 'laki-laki') $totalPendudukAnak['l']++;
                if ($jk === 'perempuan') $totalPendudukAnak['p']++;
                $totalPendudukAnak['jml_lp'] = $totalPendudukAnak['l'] + $totalPendudukAnak['p'];
            }
        } catch (Exception $e) {
            // Abaikan data jika tanggal_lahir tidak valid
            // error_log("Tanggal lahir tidak valid: " . ($p['tanggal_lahir'] ?? 'N/A') . " - " . $e->getMessage());
        }
    }
}
?>

<div class="info">
    <p><span class="info-label">BULAN</span>: <?= strtoupper(strftime('%B %Y', strtotime('now'))) ?> </p>
    <p><span class="info-label">DESA</span>: SEBAYAN</p>
    <p><span class="info-label">KECAMATAN</span>: SAMBAS</p>
    <p><span class="info-label">KABUPATEN</span>: SAMBAS</p>
</div>

<table>
    <thead>
        <tr>
            <th rowspan="2">NO</th>
            <th rowspan="2">NAMA DESA</th>
            <th colspan="3">JUMLAH PENDUDUK ANAK-ANAK</th> </tr>
        <tr>
            <th>L</th>
            <th>P</th>
            <th>JML L/P</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($totalPendudukAnak['jml_lp'] > 0): ?>
            <tr>
                <td>1</td>
                <td><?= htmlspecialchars($totalPendudukAnak['desa']) ?></td>
                <td><?= $totalPendudukAnak['l'] ?></td>
                <td><?= $totalPendudukAnak['p'] ?></td>
                <td><?= $totalPendudukAnak['jml_lp'] ?></td>
            </tr>
        <?php else: ?>
            <tr>
                <td colspan="5">Tidak ada data penduduk anak-anak untuk Desa Sebayan.</td> </tr>
        <?php endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="2">JUMLAH</th>
            <th><?= $totalPendudukAnak['l'] ?></th>
            <th><?= $totalPendudukAnak['p'] ?></th>
            <th><?= $totalPendudukAnak['jml_lp'] ?></th>
        </tr>
    </tfoot>
</table>

<div class="footer">
    <div class="kanan">
        <p>Sambas, <?= strftime('%d %B %Y', strtotime('now')) ?></p>
        <p class="jabatan">Kepala Desa Sebayan</p>
        <br><br><br>
        <p><strong><u>AL INSAN, A.Md, S.H</u></strong></p>
    </div>
</div>

<div class="no-print">
    <button onclick="window.print()">Cetak Laporan</button>
</div>

</body>
</html>