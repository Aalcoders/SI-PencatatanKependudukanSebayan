<?php
include_once __DIR__ . '/../controller/db.php';

class Keluarga
{
    private $db;
    private $table = "keluarga";

    public function __construct($db)
    {
        $this->db = $db->connection;
    }

    public function getAllKeluarga(): array
{
    $query = "SELECT k.*, d.nama_dusun, p.nama AS nama_kepala 
              FROM {$this->table} k 
              JOIN dusun d ON k.id_dusun = d.id_dusun 
              JOIN penduduk p ON k.kepala_keluarga = p.nik
              ORDER BY k.no_kk ASC";
    $result = $this->db->query($query);
    if (!$result) {
        throw new Exception("Gagal mengambil data keluarga: " . $this->db->error);
    }
    return $result->fetch_all(MYSQLI_ASSOC);
}


    public function tambahKeluarga($no_kk, $id_dusun, $alamat, $rt, $rw, $kepala_keluarga)
    {
        $query = "INSERT INTO keluarga (no_kk, id_dusun, alamat, rt, rw, kepala_keluarga) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('sissss', $no_kk, $id_dusun, $alamat, $rt, $rw, $kepala_keluarga);
        return $stmt->execute();
    }

    public function editKeluarga($no_kk, $id_dusun, $alamat, $rt, $rw, $kepala_keluarga)
{
    $query = "UPDATE keluarga SET id_dusun = ?, alamat = ?, rt = ?, rw = ?, kepala_keluarga = ? WHERE no_kk = ?";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param('isssss', $id_dusun, $alamat, $rt, $rw, $kepala_keluarga, $no_kk);
    return $stmt->execute();
}


    public function deleteKeluarga($no_kk)
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE no_kk = ?");
        $stmt->bind_param("s", $no_kk);
        return $stmt->execute();
    }

    public function getKeluargaByNoKK($no_kk): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE no_kk = ?");
        $stmt->bind_param("s", $no_kk);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function printKeluarga(): void
{
    $list = $this->getAllKeluarga();

    echo "<h1 style='text-align: center; margin-bottom: 20px;'>Data Keluarga</h1>";
    echo "<table border='1' cellpadding='10' cellspacing='0' style='width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;'>";
    echo "<thead style='background-color: #3498db; color: white;'>
            <tr>
                <th>No. KK</th>
                <th>Nama Kepala Keluarga</th>
                <th>Dusun</th>
                <th>Alamat</th>
                <th>RT/RW</th>
            </tr>
          </thead>";
    echo "<tbody>";

    if (empty($list)) {
        echo "<tr><td colspan='5' style='text-align: center; font-style: italic; color: #777;'>Tidak ada data keluarga.</td></tr>";
    } else {
        foreach ($list as $k) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($k['no_kk']) . "</td>";
            echo "<td>" . htmlspecialchars($k['nama_kepala']) . "</td>";
            echo "<td>" . htmlspecialchars($k['nama_dusun']) . "</td>";
            echo "<td>" . htmlspecialchars($k['alamat']) . "</td>";
            echo "<td>" . htmlspecialchars($k['rt']) . "/" . htmlspecialchars($k['rw']) . "</td>";
            echo "</tr>";
        }
    }

    echo "</tbody>";
    echo "</table>";
}

}
?>
