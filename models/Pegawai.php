<?php
require_once __DIR__ . '/../controller/db.php'; // Adjusted to match provided path

class Pegawai
{
    private $db;
    private $table = "pegawai";

    public function __construct($db)
    {
        $this->db = $db->connection;
    }

    public function getAllPegawai(): array
    {
        $query = "SELECT pegawai.nik, penduduk.nama, pegawai.jabatan, pegawai.status 
                  FROM pegawai 
                  JOIN penduduk ON pegawai.nik = penduduk.nik 
                  ORDER BY pegawai.nik ASC";
        $result = $this->db->query($query);

        if (!$result) {
            throw new Exception("Gagal mengambil data pegawai: " . $this->db->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

   public function editPegawai($nik, $jabatan, $status)
{
    $query = "UPDATE pegawai SET jabatan = ?, status = ? WHERE nik = ?";
    $stmt = $this->db->prepare($query);
    if (!$stmt) {
        die("Prepare failed: " . $this->db->error);
    }

    $stmt->bind_param("sss", $jabatan, $status, $nik);
    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }

    // Tambahkan log affected rows
    if ($stmt->affected_rows > 0) {
        return $stmt->affected_rows; // Berhasil update
    } else {
        return 0; // Tidak ada data yang terupdate (mungkin NIK tidak ditemukan)
    }
}



    

    public function tambahPegawai($nik, $nama, $jabatan, $status)
    {
        $query = "INSERT INTO pegawai (nik, nama, jabatan, status) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ssss', $nik, $nama, $jabatan, $status);
        return $stmt->execute();
    }

    public function getPegawaiByNik($nik): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM pegawai WHERE nik = ?");
        $stmt->bind_param("s", $nik);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function deletePegawaiByNik(string $nik): bool
    {
        $query = "DELETE FROM {$this->table} WHERE nik = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('s', $nik);
        return $stmt->execute();
    }


    public function deletePegawai($id): bool
    {
        $query = "DELETE FROM {$this->table} WHERE id_pegawai = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function getPegawaiById(int $id): array
    {
        $query = "SELECT * FROM {$this->table} WHERE id_pegawai = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    
    public function printPegawai(): void
    {
        try {
            $data = $this->getAllPegawai();
        } catch (Exception $e) {
            echo "<html><head><title>Error</title>";
            echo "<style>
                    body { font-family: Arial, sans-serif; padding: 20px; }
                    .error { color: red; text-align: center; font-size: 16px; }
                  </style>";
            echo "</head><body>";
            echo "<div class='error'>Terjadi kesalahan saat mengambil data pegawai: " . htmlspecialchars($e->getMessage()) . "</div>";
            echo "</body></html>";
            exit;
        }

        echo "<html><head><title>Cetak Data Pegawai</title>";
        echo "<style>
                body { font-family: Arial, sans-serif; }
                table { border-collapse: collapse; width: 100%; margin-top: 20px; }
                th, td { border: 1px solid black; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
              </style>";
        echo "</head><body>";
        echo "<h2>Data Pegawai Desa Sebayan</h2>";

        if (empty($data)) {
            echo "<p>Tidak ada data pegawai.</p>";
        } else {
            echo "<table><tr><th>No</th><th>NIK</th><th>Nama</th><th>Jabatan</th><th>Status</th></tr>";
            foreach ($data as $index => $row) {
                echo "<tr>
                        <td>" . ($index + 1) . "</td>
                        <td>" . htmlspecialchars($row['nik'] ?? 'N/A') . "</td>
                        <td>" . htmlspecialchars($row['nama'] ?? 'N/A') . "</td>
                        <td>" . htmlspecialchars($row['jabatan'] ?? 'N/A') . "</td>
                        <td>" . htmlspecialchars($row['status'] ?? 'N/A') . "</td>
                      </tr>";
            }
            echo "</table>";
        }

        echo "<script>window.print(); setTimeout(() => window.close(), 1000);</script>";
        echo "</body></html>";
    }
   
}
?>