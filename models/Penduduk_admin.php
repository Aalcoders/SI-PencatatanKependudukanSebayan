<?php
include_once __DIR__ . '/../controller/db.php';

class Pendudukk
{
    private $db;
    private $table = "penduduk";

    public function __construct($db)
    {
        $this->db = $db->connection;
    }

// public function tambahPenduduk($nik, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $agama, $id_pendidikan, $id_pekerjaan, $id_dusun, $alamat, $rt, $rw, $status_perkawinan) {
//     $query = "INSERT INTO penduduk (nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, id_pendidikan, id_pekerjaan, id_dusun, alamat, rt, rw, status_perkawinan)
//               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
//     $stmt = $this->db->prepare($query);
//     $stmt->bind_param(
//         "ssssssiiissis", // s=string, i=integer (harus sesuai urutan dan tipe data)
//         $nik,
//         $nama,
//         $tempat_lahir,
//         $tanggal_lahir,
//         $jenis_kelamin,
//         $agama,
//         $id_pendidikan,
//         $id_pekerjaan,
//         $id_dusun,
//         $alamat,
//         $rt,
//         $rw,
//         $status_perkawinan
// //     );

//     return $stmt->execute();
// }



//    public function editPenduduk($nik, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $agama,
//     $id_pendidikan, $id_pekerjaan, $id_dusun, $alamat, $rt, $rw, $status_perkawinan)
// {
//     $query = "UPDATE penduduk SET 
//         nama = ?, tempat_lahir = ?, tanggal_lahir = ?, jenis_kelamin = ?, agama = ?, 
//         id_pendidikan = ?, id_pekerjaan = ?, id_dusun = ?, alamat = ?, rt = ?, rw = ?, status_perkawinan = ?
//         WHERE nik = ?";

//     $stmt = $this->db->prepare($query);
//     $stmt->bind_param(
//         'sssssiisssiss',
//         $nama,
//         $tempat_lahir,
//         $tanggal_lahir,
//         $jenis_kelamin,
//         $agama,
//         $id_pendidikan,
//         $id_pekerjaan,
//         $id_dusun,
//         $alamat,
//         $rt,
//         $rw,
//         $status_perkawinan,
//         $nik
//     );

//     return $stmt->execute();
// }



// public function deletePenduduk($nik) {
//     $stmt = $this->db->prepare("DELETE FROM penduduk WHERE nik = ?");
//     $stmt->bind_param("s", $nik);
//     return $stmt->execute();
// }


    public function getAllPenduduk(): array
    {
        $query = "SELECT p.*, 
                         pd.pendidikan_terakhir, 
                         pk.nama_pekerjaan, 
                         d.nama_dusun 
                  FROM {$this->table} p
                  LEFT JOIN pendidikan pd ON p.id_pendidikan = pd.id_pendidikan
                  LEFT JOIN pekerjaan pk ON p.id_pekerjaan = pk.id_pekerjaan
                  LEFT JOIN dusun d ON p.id_dusun = d.id_dusun
                  ORDER BY p.nama ASC";

        $result = $this->db->query($query);

        if (!$result) {
            throw new Exception("Gagal mengambil data penduduk: " . $this->db->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

  public function getPendudukByNik($nik) {
    $stmt = $this->db->prepare("SELECT * FROM penduduk WHERE nik = ?");
    $stmt->bind_param("s", $nik);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

    public function printPenduduk(): void {
            echo "<h1 style='text-align: center; margin-bottom: 20px;'>Data Penduduk</h1>";
            echo "<table border='1' cellpadding='10' style='width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;'>";
            echo "<tr style='background-color: #f2f2f2; font-weight: bold;'>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Tempat, Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Agama</th>
                    <th>Pendidikan</th>
                    <th>Pekerjaan</th>
                    <th>Dusun</th>
                    <th>Alamat</th>
                    <th>RT/RW</th>
                    <th>Status Perkawinan</th>
                </tr>";

            $list = $this->getAllPenduduk();
            if (empty($list)) {
                echo "<tr><td colspan='11' style='text-align: center; font-style: italic; color: #777;'>Tidak ada data penduduk.</td></tr>";
            } else {
                foreach ($list as $p) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($p['nik']) . "</td>";
                    echo "<td>" . htmlspecialchars($p['nama']) . "</td>";
                    echo "<td>" . htmlspecialchars($p['tempat_lahir']) . ", " . htmlspecialchars($p['tanggal_lahir']) . "</td>";
                    echo "<td>" . htmlspecialchars($p['jenis_kelamin']) . "</td>";
                    echo "<td>" . htmlspecialchars($p['agama']) . "</td>";
                    echo "<td>" . htmlspecialchars($p['pendidikan_terakhir'] ?? 'N/A') . "</td>";
                    echo "<td>" . htmlspecialchars($p['nama_pekerjaan'] ?? 'N/A') . "</td>";
                    echo "<td>" . htmlspecialchars($p['nama_dusun'] ?? 'N/A') . "</td>";
                    echo "<td>" . htmlspecialchars($p['alamat']) . "</td>";
                    echo "<td>" . htmlspecialchars($p['rt']) . "/" . htmlspecialchars($p['rw']) . "</td>";
                    echo "<td>" . htmlspecialchars($p['status_perkawinan']) . "</td>";
                    echo "</tr>";
                }
            }

            echo "</table>";
        }
}
?>
