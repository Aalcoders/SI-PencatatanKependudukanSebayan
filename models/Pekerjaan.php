<?php
include_once __DIR__ . '/../controller/db.php'; // Sesuaikan path jika perlu

class Pekerjaan
{
    private $db;
    private $table = "pekerjaan";

    public function __construct($db)
    {
        $this->db = $db->connection;
    }

    public function tambahPekerjaan($nama_pekerjaan){
    $query = "INSERT INTO pekerjaan (nama_pekerjaan) VALUES (?)";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param('s', $nama_pekerjaan);
    return $stmt->execute();
}


    public function editPekerjaan($id, $nama_pekerjaan)
    {
        $query = "UPDATE pekerjaan SET nama_pekerjaan = ? WHERE id_pekerjaan = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('si', $nama_pekerjaan, $id);
        return $stmt->execute();
    }

    public function deletePekerjaan($id_pekerjaan)
    {
        $stmt = $this->db->prepare("DELETE FROM pekerjaan WHERE id_pekerjaan = ?");
        $stmt->bind_param("i", $id_pekerjaan);
        return $stmt->execute();
    }

    public function getAllPekerjaan(): array
    {
        $query = "SELECT * FROM {$this->table} ORDER BY id_pekerjaan ASC";
        $result = $this->db->query($query);

        if (!$result) {
            throw new Exception("Gagal mengambil data pekerjaan: " . $this->db->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getPekerjaanById(int $id_pekerjaan): array
    {
        $query = "SELECT * FROM {$this->table} WHERE id_pekerjaan = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id_pekerjaan);
        $stmt->execute();
        $result = $stmt->get_result();

        if (!$result) {
            throw new Exception("Gagal mengambil pekerjaan berdasarkan ID: " . $stmt->error);
        }

        return $result->fetch_assoc();
    }

    public function printPekerjaan(): void
    {
        $data = $this->getAllPekerjaan();

        echo "<html><head><title>Cetak Data Pekerjaan</title>";
        echo "<style>
                body { font-family: Arial, sans-serif; }
                table { border-collapse: collapse; width: 100%; margin-top: 20px; }
                th, td { border: 1px solid black; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
              </style>";
        echo "</head><body>";
        echo "<h2>Data Pekerjaan Desa Sebayan</h2>";
        echo "<table><tr><th>No</th><th>ID Pekerjaan</th><th>Nama Pekerjaan</th></tr>";

        foreach ($data as $index => $row) {
            echo "<tr>
                    <td>" . ($index + 1) . "</td>
                    <td>" . htmlspecialchars($row['id_pekerjaan']) . "</td>
                    <td>" . htmlspecialchars($row['nama_pekerjaan']) . "</td>
                  </tr>";
        }

        echo "</table>";
        echo "<script>window.print(); setTimeout(() => window.close(), 1000);</script>";
        echo "</body></html>";
    }
}
?>
