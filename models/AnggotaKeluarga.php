<?php
include_once __DIR__ . '/../controller/db.php';

class AnggotaKeluarga
{
    private $db;
    private $table = "anggotakeluarga";

    public function __construct($db)
    {
        $this->db = $db->connection;
    }

    public function getAllAnggotaKeluarga(): array
    {
        $query = "SELECT ak.id, ak.no_kk, ak.nik, p.nama, ak.hubungan 
                  FROM {$this->table} ak 
                  JOIN penduduk p ON ak.nik = p.nik 
                  ORDER BY ak.id ASC";
        $result = $this->db->query($query);

        if (!$result) {
            throw new Exception("Gagal mengambil data anggota keluarga: " . $this->db->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function tambahAnggotaKeluarga($no_kk, $nik, $hubungan)
    {
        $query = "INSERT INTO {$this->table} (no_kk, nik, hubungan) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('sss', $no_kk, $nik, $hubungan);
        return $stmt->execute();
    }

    public function editAnggotaKeluarga($id, $no_kk, $nik, $hubungan)
    {
        $query = "UPDATE {$this->table} SET no_kk = ?, nik = ?, hubungan = ? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('sssi', $no_kk, $nik, $hubungan, $id);
        return $stmt->execute();
    }

    public function hapusAnggotaKeluarga($id)
    {
        $query = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAnggotaKeluargaById($id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function printAnggota(): void
{
    $anggota = $this->getAllAnggotaKeluarga();

    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Cetak Data Anggota Keluarga</title>
        <style>
            @media print {
                header, footer, nav, .sidebar, .menu {
                    display: none;
                }
                body {
                    margin: 0;
                    padding: 0;
                    font-size: 12pt;
                }
                .no-print {
                    display: none;
                }
            }
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
            }
            .header {
                text-align: center;
                margin-bottom: 20px;
            }
            .header h1 {
                margin: 0;
                font-size: 24pt;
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
            }
            th, td {
                border: 1px solid #000;
                padding: 8px;
                text-align: left;
                font-size: 12pt;
            }
            th {
                background-color: #3498db;
                color: white;
            }
            .no-data {
                text-align: center;
                font-style: italic;
                color: #777;
            }
        </style>
    </head>
    <body>

    <div class="header">
        <h1>Data Anggota Keluarga</h1>
        <p>Tanggal Cetak: <?= date('d-m-Y') ?></p>
    </div>

    <table>
        <tr>
            <th>No. KK</th>
            <th>NIK</th>
            <th>Nama</th>
            <th>Hubungan</th>
        </tr>
        <?php if (empty($anggota)): ?>
            <tr>
                <td colspan="4" class="no-data">Tidak ada data anggota keluarga.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($anggota as $a): ?>
                <tr>
                    <td><?= htmlspecialchars($a['no_kk']) ?></td>
                    <td><?= htmlspecialchars($a['nik']) ?></td>
                    <td><?= htmlspecialchars($a['nama']) ?></td>
                    <td><?= htmlspecialchars($a['hubungan']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <script type="text/javascript">
        window.print();
    </script>

    </body>
    </html>
    <?php
}

}
?>
