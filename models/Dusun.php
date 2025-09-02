<?php
include_once __DIR__ . '/../controller/db.php';

class Dusun
{
    private $db;
    private $table = "dusun";

    public function __construct($db)
    {
        $this->db = $db->connection;
    }

    public function tambahDusun($nama_dusun, $kepala_dusun)
    {
        $query = "INSERT INTO dusun (nama_dusun, kepala_dusun) VALUES (?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ss', $nama_dusun, $kepala_dusun);
        return $stmt->execute();
    }

    public function editDusun($id, $nama_dusun, $kepala_dusun)
    {
        $query = "UPDATE dusun SET nama_dusun = ?, kepala_dusun = ? WHERE id_dusun = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ssi', $nama_dusun, $kepala_dusun, $id);
        return $stmt->execute();
    }

    // public function deleteDusun($id_dusun)
    // {
    //     $stmt = $this->db->prepare("DELETE FROM dusun WHERE id_dusun = ?");
    //     $stmt->bind_param("i", $id_dusun);
    //     return $stmt->execute();
    // }
    public function deleteDusun($id)
{
    // Cek apakah dusun masih dipakai di tabel penduduk
    $checkQuery = "SELECT COUNT(*) as total FROM penduduk WHERE id_dusun = ?";
    $stmt = $this->db->prepare($checkQuery);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result['total'] > 0) {
        // Menampilkan alert JS dan kembali ke halaman sebelumnya
        echo "<script>
                alert('Maaf, data dusun ini tidak bisa dihapus karena masih terkait dengan data penduduk.');
                window.history.back();
              </script>";
        exit;
    }

    // Jika tidak ada relasi, lanjut hapus
    $query = "DELETE FROM dusun WHERE id_dusun = ?";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}


    public function getAllDusun(): array
    {
        $query = "SELECT * FROM {$this->table} ORDER BY id_dusun ASC";
        $result = $this->db->query($query);

        if (!$result) {
            throw new Exception("Gagal mengambil data dusun: " . $this->db->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getDusunById(int $id_dusun): array
    {
        $query = "SELECT * FROM {$this->table} WHERE id_dusun = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id_dusun);
        $stmt->execute();
        $result = $stmt->get_result();

        if (!$result) {
            throw new Exception("Gagal mengambil dusun berdasarkan ID: " . $stmt->error);
        }

        return $result->fetch_assoc();
    }

    public function printDusun(): void
    {
        $data = $this->getAllDusun();

        echo "<html><head><title>Cetak Data Dusun</title>";
        echo "<style>
                body { font-family: Arial, sans-serif; }
                table { border-collapse: collapse; width: 100%; margin-top: 20px; }
                th, td { border: 1px solid black; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
              </style>";
        echo "</head><body>";
        echo "<h2>Data Dusun Desa Sebayan</h2>";
        echo "<table><tr><th>No</th><th>ID Dusun</th><th>Nama Dusun</th><th>Kepala Dusun</th></tr>";

        foreach ($data as $index => $row) {
            echo "<tr>
                    <td>" . ($index + 1) . "</td>
                    <td>" . htmlspecialchars($row['id_dusun']) . "</td>
                    <td>" . htmlspecialchars($row['nama_dusun']) . "</td>
                    <td>" . htmlspecialchars($row['kepala_dusun']) . "</td>
                  </tr>";
        }

        echo "</table>";
        echo "<script>window.print(); setTimeout(() => window.close(), 1000);</script>";
        echo "</body></html>";
    }
}
?>
