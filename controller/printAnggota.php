<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
setlocale(LC_TIME, 'id_ID', 'Indonesian', 'id'); // Ensure this is set for Indonesian date format

// Include your database connection. Adjust path if necessary.
// This assumes db.php connects to 'penduduk_sebayan'
require_once __DIR__ . '/db.php'; 

try {
    $db = new Database(); // Assuming your Database class is in db.php
    $conn = $db->getConnection(); // Get the mysqli connection object from your Database class
} catch (Exception $e) {
    echo "<html><head><title>Error</title>";
    echo "<style>
            body { font-family: 'Times New Roman', Times, serif; background: #f5f5f5; padding: 20px; }
            .error { color: red; text-align: center; font-size: 1.2rem; }
          </style>";
    echo "</head><body>";
    echo "<div class='error'>Terjadi kesalahan saat koneksi database: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "</body></html>";
    exit;
}

// Ensure $conn is a mysqli object before proceeding
if (!$conn instanceof mysqli) {
    die("Database connection object is not valid.");
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Data Anggota Keluarga</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            margin: 20px;
            background: white;
            color: black;
        }

        @page {
            margin: 20mm;
        }

        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 2mm;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .header {
                padding-top: 0px;
                margin-top: 0px;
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
            padding-bottom: 10px;
            margin-bottom: 10px;
            padding-top: 5px;
            margin-top: 0px;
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
            margin-top: 10px;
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
            font-size: 11pt;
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
            margin-right: 10px; /* Add some space between buttons */
        }

        .no-print button:hover {
            background: #2980b9;
        }

        .btn-kembali {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            color: white;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            text-align: center;
        }
        .btn-kembali:hover {
            background-color: #0056b3;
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

    <div class="container">
        <div class="judul-laporan">LAPORAN DATA ANGGOTA KELUARGA</div>
        <div class="tanggal-cetak">Tanggal Cetak: <?= strftime('%d %B %Y', strtotime('now')) ?></div>

        <div class="no-print">
            <form action="" method="GET" style="display: inline-block;">
                <label for="search">Cari NIK/No. KK/Hubungan:</label>
                <input type="text" id="search" name="search" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit">Cari</button>
            </form>
            <button type="button" onclick="printFilteredData()">Cetak Hasil Pencarian</button>
             <a href="anggotakeluarga.php" class="btn-kembali">Kembali</a>
        </div>

        <div id="printableArea">
            <?php
            $search_query = "";
            if (isset($_GET['search']) && !empty($_GET['search'])) {
                $search_query = $conn->real_escape_string($_GET['search']);
            }

          $sql = "SELECT ak.id, ak.no_kk, ak.nik, p.nama, ak.hubungan 
        FROM anggotakeluarga ak
        LEFT JOIN penduduk p ON ak.nik = p.nik";


            if (!empty($search_query)) {
                $sql .= " WHERE no_kk LIKE '%$search_query%' OR nik LIKE '%$search_query%' OR hubungan LIKE '%$search_query%'";
            }

            $result = $conn->query($sql);
            $anggotaKeluargaData = [];
            if ($result) {
                while($row = $result->fetch_assoc()) {
                    $anggotaKeluargaData[] = $row;
                }
            }
            ?>
            
            <div class="jumlah-data">Jumlah: <?= count($anggotaKeluargaData) ?> orang</div>
            
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 20%;">No. KK</th>
                        <th style="width: 25%;">NIK</th>
                        <th style="width: 25%;">Nama</th>
                        <th style="width: 25%;">Hubungan</th>
                        <th style="width: 25%;">ID</th> </tr>
                </thead>
                <tbody>
                    <?php if (empty($anggotaKeluargaData)): ?>
                        <tr>
                            <td colspan="5" class="no-data">Tidak ada data anggota keluarga.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($anggotaKeluargaData as $index => $row): ?>
                            <tr>
                                <td style="text-align: center;"><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($row['no_kk'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['nik'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['nama'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['hubungan'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['id'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="footer">
        <div class="kanan">
            <p>Sambas, <?= strftime('%d %B %Y', strtotime('now')) ?></p>
            <p class="jabatan">Kepala Desa Sebayan</p>
            <br><br><br>
            <p class="nama-kades"><strong><u>AL INSAN, A.Md, S.H</u></strong></p>
        </div>
    </div>

    <script>
        function printFilteredData() {
            var searchInput = document.getElementById('search').value;
            // The URL to open for printing should be this same page, with the search parameter
            var url = 'printAnggota.php?search=' + encodeURIComponent(searchInput);
            
            // Open a new window with the filtered data for printing
            var printWindow = window.open(url, '_blank');
            
            // Wait for the window to load, then trigger print
            printWindow.onload = function() {
                printWindow.print();
            };
        }
    </script>
</body>
</html>
<?php
// Close the database connection if it's still open
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>