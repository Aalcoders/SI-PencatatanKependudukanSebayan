<?php
header('Content-Type: text/html; charset=utf-8');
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
    echo "<html><head><title>Error</title>";
    echo "<link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap' rel='stylesheet'>";
    echo "<style>
            body { font-family: 'Poppins', Arial, sans-serif; background: linear-gradient(145deg, #f5f7fa, #c3cfe2); padding: 20px; }
            .error { color: #e74c3c; text-align: center; font-size: 1.2rem; }
          </style>";
    echo "</head><body>";
    echo "<div class='error'>Terjadi kesalahan saat mengambil data penduduk: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "</body></html>";
    exit;
}

// Filter data for Perempuan
$dataPerempuan = array_filter($dataPenduduk, function ($p) {
    return isset($p['jenis_kelamin']) && strcasecmp($p['jenis_kelamin'], 'Perempuan') === 0;
});
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Data Penduduk Perempuan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        @media print {
            header, footer, nav, .sidebar, .menu, .no-print {
                display: none;
            }
            body {
                margin: 0;
                padding: 0;
                font-size: 10pt;
                background: #fff;
            }
            .container {
                box-shadow: none;
            }
            table {
                width: 100%;
                table-layout: fixed;
            }
            th, td {
                word-wrap: break-word;
                overflow: hidden;
                text-overflow: ellipsis;
            }
        }
        body {
            font-family: 'Poppins', Arial, sans-serif;
            margin: 20px;
            background: linear-gradient(145deg, #f5f7fa, #c3cfe2);
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24pt;
            color: #2c3e50;
        }
        .header p {
            margin: 5px 0;
            font-size: 12pt;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            table-layout: fixed;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 10pt;
            word-wrap: break-word;
        }
        th {
            background: linear-gradient(145deg, #3498db, #2980b9);
            color: white;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #e6e6e6;
        }
        .no-data {
            text-align: center;
            font-style: italic;
            color: #777;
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
        .jumlah-data {
            text-align: right;
            font-weight: 600;
            color: #2c3e50;
            font-size: 12pt;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Data Penduduk Perempuan</h1>
        <p>Tanggal Cetak: <?= date('d-m-Y') ?></p>
    </div>
        <div class="jumlah-data">Jumlah: <?= count($dataPerempuan) ?> orang</div>
    <table>
        <tr>
            <th scope="col">NIK</th>
            <th scope="col">Nama</th>
            <th scope="col">TTL</th>
            <th scope="col">Jenis Kelamin</th>
            <th scope="col">Agama</th>
            <th scope="col">Pendidikan</th>
            <th scope="col">Pekerjaan</th>
            <th scope="col">Dusun</th>
            <th scope="col">Alamat</th>
            <th scope="col">RT/RW</th>
            <th scope="col">Status</th>
        </tr>
        <?php if (empty($dataPerempuan)): ?>
            <tr>
                <td colspan="11" class="no-data">Tidak ada data penduduk perempuan. Silakan tambahkan data di sistem.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($dataPerempuan as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['nik'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($p['nama'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($p['tempat_lahir'] ?? 'N/A') ?>, <?= htmlspecialchars($p['tanggal_lahir'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($p['jenis_kelamin'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($p['agama'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($p['pendidikan_terakhir'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($p['nama_pekerjaan'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($p['nama_dusun'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($p['alamat'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($p['rt'] ?? 'N/A') ?>/<?= htmlspecialchars($p['rw'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($p['status_perkawinan'] ?? 'N/A') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <div class="no-print">
        <button onclick="window.print()">Cetak Sekarang</button>
    </div>
</div>

<script type="text/javascript">
    window.print();
</script>
</body>
</html>