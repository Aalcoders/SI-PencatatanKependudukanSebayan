<?php
class Kematian
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db->connection;
    }

    public function tambahKematian($nik, $nama, $tgl_lahir, $tgl_meninggal, $tempat, $sebab, $keterangan)
    {
        $stmt = $this->db->prepare("INSERT INTO kematian 
        (nik, nama, tanggal_lahir, tanggal_meninggal, tempat_meninggal, sebab_kematian, keterangan)
        VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $nik, $nama, $tgl_lahir, $tgl_meninggal, $tempat, $sebab, $keterangan);
        return $stmt->execute();
    }

public function getAllKematian(): array
{
    $query = "SELECT * FROM kematian ORDER BY tanggal_meninggal DESC";
    $result = $this->db->query($query);

    if (!$result) {
        throw new Exception("Gagal mengambil data kematian: " . $this->db->error);
    }

    return $result->fetch_all(MYSQLI_ASSOC);
}

public function editKematian($nik, $tanggal_meninggal, $tempat_meninggal, $sebab_kematian, $keterangan) {
        $query = "UPDATE kematian SET 
                  tanggal_meninggal = ?, 
                  tempat_meninggal = ?, 
                  sebab_kematian = ?, 
                  keterangan = ? 
                  WHERE nik = ?";

        $stmt = $this->db->prepare($query);
        
        // Pastikan Anda membind parameter dalam urutan yang benar
        $stmt->bind_param('ssssi', $tanggal_meninggal, $tempat_meninggal, $sebab_kematian, $keterangan, $nik);

        return $stmt->execute();
    }




    public function getKematianByNik($nik): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM kematian WHERE nik = ?");
        $stmt->bind_param("s", $nik);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function deleteKematianByNik(string $nik): bool
    {
        $query = "DELETE FROM kematian WHERE nik = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('s', $nik);
        return $stmt->execute();
    }

    public function getKematianById(int $id): array
    {
        $query = "SELECT * FROM kematian WHERE id_kematian = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function deleteKematian(int $id): bool {
    $query = "DELETE FROM kematian WHERE id = ?";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param('i', $id);
    return $stmt->execute();
}



    public function printKematian(): void
    {
        try {
            $data = $this->getAllKematian();
        } catch (Exception $e) {
            echo "<html><head><title>Error</title>";
            echo "<style>
                    body { font-family: Arial, sans-serif; padding: 20px; }
                    .error { color: red; text-align: center; font-size: 16px; }
                  </style>";
            echo "</head><body>";
            echo "<div class='error'>Terjadi kesalahan saat mengambil data kematian: " . htmlspecialchars($e->getMessage()) . "</div>";
            echo "</body></html>";
            exit;
        }

        echo "<html><head><title>Cetak Data Kematian</title>";
        echo "<style>
                body { font-family: Arial, sans-serif; }
                table { border-collapse: collapse; width: 100%; margin-top: 20px; }
                th, td { border: 1px solid black; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
              </style>";
        echo "</head><body>";
        echo "<h2>Data Kematian Penduduk Desa Sebayan</h2>";

        if (empty($data)) {
            echo "<p>Tidak ada data kematian.</p>";
        } else {
            echo "<table>
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Tempat, Tanggal Lahir</th>
                        <th>Tanggal Meninggal</th>
                        <th>Tempat Meninggal</th>
                        <th>Sebab</th>
                        <th>Keterangan</th>
                    </tr>";
            foreach ($data as $index => $row) {
                echo "<tr>
                        <td>" . ($index + 1) . "</td>
                        <td>" . htmlspecialchars($row['nik']) . "</td>
                        <td>" . htmlspecialchars($row['nama']) . "</td>
                        <td>" . htmlspecialchars($row['tempat_lahir'] . ', ' . $row['tanggal_lahir']) . "</td>
                        <td>" . htmlspecialchars($row['tanggal_meninggal']) . "</td>
                        <td>" . htmlspecialchars($row['tempat_meninggal']) . "</td>
                        <td>" . htmlspecialchars($row['sebab_kematian']) . "</td>
                        <td>" . htmlspecialchars($row['keterangan']) . "</td>
                      </tr>";
            }
            echo "</table>";
        }

        echo "<script>window.print(); setTimeout(() => window.close(), 1000);</script>";
        echo "</body></html>";
    }    
}
