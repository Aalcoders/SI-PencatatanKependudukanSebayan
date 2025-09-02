<?php
include_once __DIR__ . '/../controller/db.php';

class Penduduk
{
    private $db;
    private $table = "penduduk";

    public function __construct($db)
    {
        $this->db = $db->connection;
    }

    public function tambahPenduduk($nik, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $agama, $id_pendidikan, $id_pekerjaan, $id_dusun, $alamat, $rt, $rw, $status_perkawinan, $umur, $status_kependudukan)
    {
        $query = "INSERT INTO penduduk (nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, id_pendidikan, id_pekerjaan, id_dusun, alamat, rt, rw, status_perkawinan, umur, status_kependudukan)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($query);

        if (!$stmt) {
            die("Prepare gagal: " . $this->db->error);
        }

        $stmt->bind_param(
            "ssssssiiissssis",
            $nik,
            $nama,
            $tempat_lahir,
            $tanggal_lahir,
            $jenis_kelamin,
            $agama,
            $id_pendidikan,
            $id_pekerjaan,
            $id_dusun,
            $alamat,
            $rt,
            $rw,
            $status_perkawinan,
            $umur,
            $status_kependudukan
        );

        if ($stmt->execute()) {
            return true;
        } else {
            echo "<div style='color: red; font-weight: bold;'>Gagal menambahkan data penduduk: " . $stmt->error . "</div>";
            return false;
        }
    }




    public function editPenduduk(
        $nik,
        $nama,
        $tempat_lahir,
        $tanggal_lahir,
        $jenis_kelamin,
        $agama,
        $id_pendidikan,
        $id_pekerjaan,
        $id_dusun,
        $alamat,
        $rt,
        $rw,
        $status_perkawinan,
        $umur,
        $status_kependudukan
    ) {
        $query = "UPDATE penduduk SET 
        nama = ?, tempat_lahir = ?, tanggal_lahir = ?, jenis_kelamin = ?, agama = ?, 
        id_pendidikan = ?, id_pekerjaan = ?, id_dusun = ?, alamat = ?, rt = ?, rw = ?, 
        status_perkawinan = ?, umur = ?, status_kependudukan = ?
        WHERE nik = ?";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param(
            'sssssiiissssiss', // 15 huruf: cocok untuk 15 parameter
            $nama,                // s
            $tempat_lahir,        // s
            $tanggal_lahir,       // s
            $jenis_kelamin,       // s
            $agama,               // s
            $id_pendidikan,       // i
            $id_pekerjaan,        // i
            $id_dusun,            // i
            $alamat,              // s
            $rt,                  // s
            $rw,                  // s
            $status_perkawinan,   // s
            $umur,                // i
            $status_kependudukan, // s
            $nik                  // s
        );





        return $stmt->execute();
    }



    public function deletePenduduk($nik)
    {
        $stmt = $this->db->prepare("DELETE FROM penduduk WHERE nik = ?");
        $stmt->bind_param("s", $nik);
        return $stmt->execute();
    }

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

    public function getPendudukByNik($nik): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM penduduk WHERE nik = ?");
        $stmt->bind_param("s", $nik);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function printPenduduk(): void
    {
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

    public function printSenyawan(): void
    {
        echo "<h1 style='text-align: center; margin-bottom: 20px;'>Data Penduduk - Dusun Senyawan</h1>";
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
        $adaData = false;

        foreach ($list as $p) {
            if (isset($p['nama_dusun']) && strtolower($p['nama_dusun']) === 'senyawan') {
                $adaData = true;
                echo "<tr>";
                echo "<td>" . htmlspecialchars($p['nik']) . "</td>";
                echo "<td>" . htmlspecialchars($p['nama']) . "</td>";
                echo "<td>" . htmlspecialchars($p['tempat_lahir']) . ", " . htmlspecialchars($p['tanggal_lahir']) . "</td>";
                echo "<td>" . htmlspecialchars($p['jenis_kelamin']) . "</td>";
                echo "<td>" . htmlspecialchars($p['agama']) . "</td>";
                echo "<td>" . htmlspecialchars($p['pendidikan_terakhir'] ?? 'N/A') . "</td>";
                echo "<td>" . htmlspecialchars($p['nama_pekerjaan'] ?? 'N/A') . "</td>";
                echo "<td>" . htmlspecialchars($p['nama_dusun']) . "</td>";
                echo "<td>" . htmlspecialchars($p['alamat']) . "</td>";
                echo "<td>" . htmlspecialchars($p['rt']) . "/" . htmlspecialchars($p['rw']) . "</td>";
                echo "<td>" . htmlspecialchars($p['status_perkawinan']) . "</td>";
                echo "</tr>";
            }
        }

        if (!$adaData) {
            echo "<tr><td colspan='11' style='text-align: center; font-style: italic; color: #777;'>Tidak ada data penduduk di dusun Senyawan.</td></tr>";
        }

        echo "</table>";
    }

    public function printSebambang(): void
    {
        echo "<h1 style='text-align: center; margin-bottom: 20px;'>Data Penduduk - Dusun Sebambang</h1>";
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
        $adaData = false;

        foreach ($list as $p) {
            if (isset($p['nama_dusun']) && strtolower($p['nama_dusun']) === 'sebambang') {
                $adaData = true;
                echo "<tr>";
                echo "<td>" . htmlspecialchars($p['nik']) . "</td>";
                echo "<td>" . htmlspecialchars($p['nama']) . "</td>";
                echo "<td>" . htmlspecialchars($p['tempat_lahir']) . ", " . htmlspecialchars($p['tanggal_lahir']) . "</td>";
                echo "<td>" . htmlspecialchars($p['jenis_kelamin']) . "</td>";
                echo "<td>" . htmlspecialchars($p['agama']) . "</td>";
                echo "<td>" . htmlspecialchars($p['pendidikan_terakhir'] ?? 'N/A') . "</td>";
                echo "<td>" . htmlspecialchars($p['nama_pekerjaan'] ?? 'N/A') . "</td>";
                echo "<td>" . htmlspecialchars($p['nama_dusun']) . "</td>";
                echo "<td>" . htmlspecialchars($p['alamat']) . "</td>";
                echo "<td>" . htmlspecialchars($p['rt']) . "/" . htmlspecialchars($p['rw']) . "</td>";
                echo "<td>" . htmlspecialchars($p['status_perkawinan']) . "</td>";
                echo "</tr>";
            }
        }

        if (!$adaData) {
            echo "<tr><td colspan='11' style='text-align: center; font-style: italic; color: #777;'>Tidak ada data penduduk di dusun Sebambang.</td></tr>";
        }

        echo "</table>";
    }

    public function printSadayan(): void
    {
        echo "<h1 style='text-align: center; margin-bottom: 20px;'>Data Penduduk - Dusun Sadayan</h1>";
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
        $adaData = false;

        foreach ($list as $p) {
            if (isset($p['nama_dusun']) && strtolower($p['nama_dusun']) === 'sadayan') {
                $adaData = true;
                echo "<tr>";
                echo "<td>" . htmlspecialchars($p['nik']) . "</td>";
                echo "<td>" . htmlspecialchars($p['nama']) . "</td>";
                echo "<td>" . htmlspecialchars($p['tempat_lahir']) . ", " . htmlspecialchars($p['tanggal_lahir']) . "</td>";
                echo "<td>" . htmlspecialchars($p['jenis_kelamin']) . "</td>";
                echo "<td>" . htmlspecialchars($p['agama']) . "</td>";
                echo "<td>" . htmlspecialchars($p['pendidikan_terakhir'] ?? 'N/A') . "</td>";
                echo "<td>" . htmlspecialchars($p['nama_pekerjaan'] ?? 'N/A') . "</td>";
                echo "<td>" . htmlspecialchars($p['nama_dusun']) . "</td>";
                echo "<td>" . htmlspecialchars($p['alamat']) . "</td>";
                echo "<td>" . htmlspecialchars($p['rt']) . "/" . htmlspecialchars($p['rw']) . "</td>";
                echo "<td>" . htmlspecialchars($p['status_perkawinan']) . "</td>";
                echo "</tr>";
            }
        }

        if (!$adaData) {
            echo "<tr><td colspan='11' style='text-align: center; font-style: italic; color: #777;'>Tidak ada data penduduk di dusun Sadayan.</td></tr>";
        }

        echo "</table>";
    }

    public function printLakiLaki(): void
    {
        echo "<h1 style='text-align: center; margin-bottom: 20px;'>Data Penduduk - Jenis Kelamin Laki-laki</h1>";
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
        $adaData = false;

        foreach ($list as $p) {
            if (isset($p['jenis_kelamin']) && strtolower($p['jenis_kelamin']) === 'laki-laki') {
                $adaData = true;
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

        if (!$adaData) {
            echo "<tr><td colspan='11' style='text-align: center; font-style: italic; color: #777;'>Tidak ada data penduduk laki-laki.</td></tr>";
        }

        echo "</table>";
    }

    public function printPerempuan(): void
    {
        echo "<h1 style='text-align: center; margin-bottom: 20px;'>Data Penduduk - Jenis Kelamin Perempuan</h1>";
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
        $adaData = false;

        foreach ($list as $p) {
            if (isset($p['jenis_kelamin']) && strtolower($p['jenis_kelamin']) === 'perempuan') {
                $adaData = true;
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

        if (!$adaData) {
            echo "<tr><td colspan='11' style='text-align: center; font-style: italic; color: #777;'>Tidak ada data penduduk perempuan.</td></tr>";
        }

        echo "</table>";
    }
    public function getVillagePopulationReport()
    {
        try {
            $stmt = $this->db->prepare("
                     SELECT 
                         d.nama_desa,
                         du.nama_dusun AS dusun,
                         COALESCE(SUM(p.bulan_lalu), 0) AS bulan_lalu,
                         COALESCE(SUM(CASE WHEN p.jenis_kelamin = 'L' THEN 1 ELSE 0 END), 0) AS l,
                         COALESCE(SUM(CASE WHEN p.jenis_kelamin = 'P' THEN 1 ELSE 0 END), 0) AS p,
                         COALESCE(COUNT(p.nik), 0) AS jml,
                         COALESCE(COUNT(DISTINCT p.kk_id), 0) AS jml_kk,
                         COALESCE(SUM(CASE WHEN p.keadaan = 'Lahir' THEN 1 ELSE 0 END), 0) AS lahir,
                         COALESCE(SUM(CASE WHEN p.keadaan = 'Mati' THEN 1 ELSE 0 END), 0) AS mati
                     FROM desa d
                     LEFT JOIN dusun du ON d.id = du.desa_id
                     LEFT JOIN penduduk p ON du.id = p.dusun_id
                     GROUP BY d.nama_desa, du.nama_dusun
                     ORDER BY d.nama_desa
                 ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error fetching village population report: " . $e->getMessage());
        }
    }
}
