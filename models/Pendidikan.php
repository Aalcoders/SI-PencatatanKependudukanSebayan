<?php
include_once __DIR__ . '/../controller/db.php'; // Sesuaikan path jika perlu

class Pendidikan
{
    private $db;
    private $table = "pendidikan";

    public function __construct($db)
    {
        $this->db = $db->connection;
    }

   public function tambahPendidikan($pendidikan_terakhir) {
    $query = "INSERT INTO pendidikan (pendidikan_terakhir) VALUES (?)";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param('s', $pendidikan_terakhir);
    return $stmt->execute();
}


public function editPendidikan($id, $pendidikan)
{
    $query = "UPDATE pendidikan SET pendidikan_terakhir = ? WHERE id_pendidikan = ?";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param('si', $pendidikan, $id); // 's' = string, 'i' = integer
    return $stmt->execute();
}



public function deletePendidikan($id_pendidikan) {
    $stmt = $this->db->prepare("DELETE FROM pendidikan WHERE id_pendidikan = ?");
    $stmt->bind_param("i", $id_pendidikan);
    return $stmt->execute();
}


    public function getAllPendidikan(): array
    {
        $query = "SELECT * FROM {$this->table} ORDER BY id_pendidikan ASC";
        $result = $this->db->query($query);

        if (!$result) {
            throw new Exception("Gagal mengambil data pendidikan: " . $this->db->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getPendidikanById(int $id_pendidikan): array
    {
        $query = "SELECT * FROM {$this->table} WHERE id_pendidikan = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id_pendidikan);
        $stmt->execute();
        $result = $stmt->get_result();

        if (!$result) {
            throw new Exception("Gagal mengambil pendidikan berdasarkan ID: " . $stmt->error);
        }

        return $result->fetch_assoc();
    }

    public function printPendidikan(): void
    {
        $data = $this->getAllPendidikan();

        echo "<html><head><title>Cetak Data Pendidikan</title>";
        echo "<style>
                body { font-family: Arial, sans-serif; }
                table { border-collapse: collapse; width: 100%; margin-top: 20px; }
                th, td { border: 1px solid black; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
              </style>";
        echo "</head><body>";
        echo "<h2>Data Pendidikan Desa Sebayan</h2>";
        echo "<table><tr><th>No</th><th>ID Pendidikan</th><th>Pendidikan Terakhir</th></tr>";

        foreach ($data as $index => $row) {
            echo "<tr>
                    <td>" . ($index + 1) . "</td>
                    <td>" . htmlspecialchars($row['id_pendidikan']) . "</td>
                    <td>" . htmlspecialchars($row['pendidikan_terakhir']) . "</td>
                  </tr>";
        }

        echo "</table>";
        echo "<script>window.print(); setTimeout(() => window.close(), 1000);</script>";
        echo "</body></html>";
    }
}
?>
