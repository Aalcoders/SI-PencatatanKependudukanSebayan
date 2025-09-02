<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Jumlah Penduduk</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            margin: 40px; /* Margin keseluruhan halaman */
            background-color: white;
            color: black;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 2px solid black;
            padding-bottom: 15px;
            margin-bottom: 10px; /* Mengurangi margin bawah header */
            position: relative;
            padding-top: 0px; /* Mengurangi padding atas header secara signifikan */
        }

        .instansi {
            text-align: center;
            width: 100%;
            padding-left: 0;
            padding-right: 0;
            box-sizing: border-box;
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

        /* Gaya untuk judul laporan baru */
        .report-title {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            margin-top: 15px; /* Memberi sedikit jarak dari header */
            margin-bottom: 25px; /* Memberi jarak ke bagian info */
        }

        .info p {
            display: flex;
            margin: 2px 0;
        }

        .info .info-label {
            font-weight: bold;
            min-width: 110px;
            text-align: left;
            white-space: nowrap;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 10pt;
        }

        th, td {
            border: 1px solid #000;
            text-align: center;
            padding: 6px;
        }

        th {
            background-color: #f2f2f2;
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
                margin: 2mm;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none;
            }
            .header {
                padding-top: 0px; /* Sesuaikan untuk print juga */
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
    LAPORAN JUMLAH DATA PENDUDUK DUSUN SENYAWAN 
</div>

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

$ringkasan = [];
$targetDusun = "Dusun Sebambang"; // Filter ke Dusun Senyawan

foreach ($dataPenduduk as $p) {
    $desa = $p['nama_desa'] ?? 'Sebayan';
    $dusun = $p['nama_dusun'] ?? 'Tidak diketahui';
    $jk = strtolower($p['jenis_kelamin'] ?? '-');

    if (!isset($targetDusun) || $dusun === $targetDusun) {
        if (!isset($ringkasan[$dusun])) {
            $ringkasan[$dusun] = [
                'desa' => $desa,
                'l' => 0,
                'p' => 0,
                'jml_lp' => 0,
            ];
        }
        if ($jk === 'laki-laki') $ringkasan[$dusun]['l']++;
        if ($jk === 'perempuan') $ringkasan[$dusun]['p']++;
        $ringkasan[$dusun]['jml_lp'] = $ringkasan[$dusun]['l'] + $ringkasan[$dusun]['p'];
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
            <th rowspan="2">DUSUN</th>
            <th colspan="3">JUMLAH PENDUDUK</th>
        </tr>
        <tr>
            <th>L</th>
            <th>P</th>
            <th>JML L/P</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $sumL = 0;
        $sumP = 0;
        $sumLP = 0;

        foreach ($ringkasan as $dusun => $data):
            $sumL += $data['l'];
            $sumP += $data['p'];
            $sumLP += $data['jml_lp'];
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($data['desa']) ?></td>
                <td><?= htmlspecialchars($dusun) ?></td>
                <td><?= $data['l'] ?></td>
                <td><?= $data['p'] ?></td>
                <td><?= $data['jml_lp'] ?></td>
            </tr>
        <?php endforeach; ?>
        <?php
        if (empty($ringkasan)):
        ?>
            <tr>
                <td colspan="6">Tidak ada data penduduk untuk <?= isset($targetDusun) ? htmlspecialchars($targetDusun) : 'Desa Sebayan' ?>.</td>
            </tr>
        <?php endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3">JUMLAH</th>
            <th><?= $sumL ?></th>
            <th><?= $sumP ?></th>
            <th><?= $sumLP ?></th>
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