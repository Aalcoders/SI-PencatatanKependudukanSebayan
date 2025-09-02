<?php
require_once '../controller/db.php';
require_once '../models/Penduduk.php';

$db = new Database();
$pendudukModel = new Penduduk($db);
$dataPenduduk = $pendudukModel->getAllPenduduk();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sistem Pencatatan Kependudukan Sebayan</title>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="CodedThemes">
    <meta name="keywords" content=" Admin , Responsive, Landing, Bootstrap, App, Template, Mobile, iOS, Android, apple, creative app">
    <meta name="author" content="CodedThemes">
    <!-- Favicon icon -->
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
    <!-- Google font-->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">
    <!-- Required Framework -->
    <link rel="stylesheet" type="text/css" href="../assets/guruable-master/assets/css/bootstrap/css/bootstrap.min.css">
    <!-- themify-icons line icon -->
    <link rel="stylesheet" type="text/css" href="../assets/guruable-master/assets/icon/themify-icons/themify-icons.css">
    <!-- ico font -->
    <link rel="stylesheet" type="text/css" href="../assets/guruable-master/assets/icon/icofont/css/icofont.css">
    <!-- Style.css -->
    <link rel="stylesheet" type="text/css" href="../assets/guruable-master/assets/css/style.css">
    <link rel="stylesheet" type="text/css" href="../assets/guruable-master/assets/css/jquery.mCustomScrollbar.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
    <style>
 @media print {
            body * {
                visibility: hidden;
            }
            #print-area, #print-area * {
                visibility: visible;
            }
            #print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .aksi,
            .dataTables_filter,
            .dataTables_length,
            .dataTables_info,
            .dataTables_paginate,
            h2,
            .btn,
            .card-header,
            .pcoded-header,
            .pcoded-navbar,
            .pcoded-navigatio-lavel,
            .pcoded-inner-navbar,
            .user-profile,
            .card-header-right,
            .d-print-none {
                display: none !important;
            }
        }
        .table th, .table td {
            vertical-align: middle !important;
        }
/* batas */
        .navbar-logo {
            display: flex;
            align-items: center;
        }
        .navbar-logo img {
            max-height: 40px;
            width: auto;
            margin-right: 15px;
        }
        .navbar-logo h3 {
            margin: 0;
            font-size: 1.2rem;
            color: #fff;
            font-weight: 600;
        }
        .card {
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            padding: 15px 20px;
        }
        .card-header h5 {
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }
        .card-header span {
            color: #6c757d;
        }
        .card-header-right .btn {
            margin-left: 10px;
            border-radius: 4px;
            font-size: 0.9rem;
            padding: 6px 12px;
        }
        .table-responsive {
            margin-top: 20px;
            padding: 0 15px;
        }
        .table {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            overflow: hidden;
        }
        .table th, .table td {
            border: 1px solid #dee2e6 !important;
            padding: 12px;
            vertical-align: middle;
            font-size: 0.9rem;
        }
        .table thead th {
            background-color: #e9ecef;
            color: #343a40;
            font-weight: 600;
            text-align: center;
        }
        .table tbody tr:hover {
            background-color: #f1f3f5;
        }
        .action-buttons .btn {
            margin-right: 5px;
            padding: 5px 10px;
            font-size: 0.85rem;
            border-radius: 4px;
        }
        .modal-content {
            border-radius: 8px;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .modal-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }
        .modal-body .form-group {
            margin-bottom: 15px;
        }
        .modal-body label {
            font-weight: 500;
            color: #495057;
        }
        .modal-body .form-control, .modal-body .form-select {
            border-radius: 4px;
            border: 1px solid #ced4da;
            padding: 8px;
        }
        .modal-footer .btn {
            border-radius: 4px;
            padding: 8px 15px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 4px;
            margin: 2px;
            padding: 5px 10px;
        }
        .dataTables_wrapper .dataTables_filter input {
            border-radius: 4px;
            border: 1px solid #ced4da;
            padding: 6px;
        }
        .filter-section {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 6px;
            border: 1px solid #dee2e6;
        }
        .filter-section .form-group {
            margin-bottom: 10px;
        }
        .filter-section label {
            font-weight: 500;
            margin-bottom: 5px;
        }
        .filter-section select {
            width: 100%;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ced4da;
        }
    </style>
</head>
<body>
    <!-- Pre-loader start -->
    <div class="theme-loader">
        <div class="ball-scale">
            <div class='contain'>
                <div class="ring"><div class="frame"></div></div>
                <div class="ring"><div class="frame"></div></div>
                <div class="ring"><div class="frame"></div></div>
                <div class="ring"><div class="frame"></div></div>
                <div class="ring"><div class="frame"></div></div>
                <div class="ring"><div class="frame"></div></div>
                <div class="ring"><div class="frame"></div></div>
                <div class="ring"><div class="frame"></div></div>
                <div class="ring"><div class="frame"></div></div>
                <div class="ring"><div class="frame"></div></div>
            </div>
        </div>
    </div>
    <!-- Pre-loader end -->
    <div id="pcoded" class="pcoded">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">
            <nav class="navbar header-navbar pcoded-header">
                <div class="navbar-wrapper">
                    <div class="navbar-logo">
                        <a class="mobile-menu" id="mobile-collapse" href="#!">
                            <i class="ti-menu"></i>
                        </a>
                        <a class="mobile-search morphsearch-search" href="#">
                            <i class="ti-search"></i>
                        </a>
                        <div style="display: flex; align-items: center; padding: 10px 15px;">
                            <img src="../assets/guruable-master/assets/images/logosambas.png" alt="Sambas Logo" style="height: 40px; margin-right: 10px;">
                            <span style="font-size: 16px; font-weight: bold; color: white;">DESA SEBAYAN</span>
                        </div>
                        <a class="mobile-options">
                            <i class="ti-more"></i>
                        </a>
                    </div>
                    <div class="navbar-container container-fluid">
                        <ul class="nav-left">
                            <li>
                                <div class="sidebar_toggle"><a href="javascript:void(0)"><i class="ti-menu"></i></a></div>
                            </li>
                            <li>
                                <a href="#!" onclick="javascript:toggleFullScreen()">
                                    <i class="ti-fullscreen"></i>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav-right">
                            <li class="header-notification">
                                <a href="#!">
                                </a>
                            </li>
                            <li class="user-profile header-notification">
                               <li class="user-profile header-notification">
                                <a href="#!">
                                    <span><?= ucfirst($_SESSION['role'] ?? 'Guest') ?></span>
                                    <i class="ti-angle-down"></i>
                                </a>
                                <ul class="show-notification profile-notification">
                                    <li>
                                        <a href="logout.php">
                                            <i class="ti-layout-sidebar-left"></i> Logout
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            <div class="pcoded-main-container">
                <div class="pcoded-wrapper">
                  <nav class="pcoded-navbar">
                        <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
                        <div class="pcoded-inner-navbar main-menu">
                            <!-- <div class="pcoded-search">
                                <span class="searchbar-toggle"></span>
                                <div class="pcoded-search-box">
                                    <input type="text" placeholder="Search">
                                    <span class="search-icon"><i class="ti-search" aria-hidden="true"></i></span>
                                </div>
                            </div> -->
                            <div class="pcoded-navigatio-lavel" data-i18n="nav.category.navigation">Menu</div>
                             <ul class="pcoded-item pcoded-left-item">
                                <li class="active">
                                    <a href="dashboard_pegawai.php">
                                        <span class="pcoded-micon"><i class="ti-dashboard"></i><b>D</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.dash.main">Dashboard</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <!-- <li>
                                    <a href="dusun.php">
                                        <span class="pcoded-micon"><i class="ti-map-alt"></i></span>
                                        <span class="pcoded-mtext">Data Dusun</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="pekerjaan.php">
                                        <span class="pcoded-micon"><i class="ti-bag"></i></span>
                                        <span class="pcoded-mtext">Data Pekerjaan</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="pendidikan.php">
                                        <span class="pcoded-micon"><i class="ti-book"></i></span>
                                        <span class="pcoded-mtext">Data Pendidikan</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li> -->
                                <li class="active">
                                    <a href="penduduk.php">
                                        <span class="pcoded-micon"><i class="ti-id-badge"></i></span>
                                        <span class="pcoded-mtext">Data Penduduk</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="anggotakeluarga.php">
                                        <span class="pcoded-micon"><i class="ti-pencil-alt"></i></span>
                                        <span class="pcoded-mtext">Data Anggota Keluarga</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="keluarga.php">
                                        <span class="pcoded-micon"><i class="ti-id-badge"></i></span>
                                        <span class="pcoded-mtext">Data Keluarga</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li>
                                        <a href="kematian.php">
                                            <span class="pcoded-micon"><i class="ti-map-alt"></i></span>
                                            <span class="pcoded-mtext">Data Kematian</span>
                                            <span class="pcoded-mcaret"></span>
                                        </a>
                                    </li>
                                <li>
                                    <a href="laporan.php">
                                        <span class="pcoded-micon"><i class="ti-bag"></i></span>
                                        <span class="pcoded-mtext">Laporan Data Penduduk</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </nav>
                    <div class="pcoded-content">
                        <div class="pcoded-inner-content">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Data Penduduk</h5>
                                    <span>Manajemen data penduduk Desa Sebayan</span>
                                    <div class="card-header-right">
                                        <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addModal">
                                            <i class="ti-plus"></i> Tambah Penduduk
                                        </button>
                                       <!-- <a class="btn btn-success btn-sm" href="printPenduduk.php" >
                                            <i class="ti-printer"></i> Cetak Data
                                        </a> -->
                                        <form action="importPenduduk.php" method="POST" enctype="multipart/form-data" style="display: inline-flex; gap: 0.5rem;">
                                            <input type="file" name="csv_file" accept=".csv" required class="btn btn-light btn-sm">
                                            <button type="submit" class="btn btn-warning btn-sm">
                                                <i class="ti-import"></i> Import CSV
                                            </button>
                                        </form>

                                    </div>
                                </div>
                                <div class="card-block table-border-style">
                                    <!-- Table -->
                                <div class="table-responsive" id="print-area">
                                    <table id="pendudukTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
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
                                                <th>Status Kependudukan</th>
                                                <th>Umur</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($dataPenduduk as $index => $row): ?>
                                            <tr>
                                                <td><?= $index + 1 ?></td>
                                                <td><?= htmlspecialchars($row['nik']) ?></td>
                                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                                <td><?= htmlspecialchars($row['tempat_lahir']) . ', ' . htmlspecialchars($row['tanggal_lahir']) ?></td>
                                                <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
                                                <td><?= htmlspecialchars($row['agama']) ?></td>
                                                <td><?= htmlspecialchars($row['pendidikan_terakhir']) ?></td>
                                                <td><?= htmlspecialchars($row['nama_pekerjaan']) ?></td>
                                                <td><?= htmlspecialchars($row['nama_dusun']) ?></td>
                                                <td><?= htmlspecialchars($row['alamat']) ?></td>
                                                <td><?= 'RT ' . $row['rt'] . '/RW ' . $row['rw'] ?></td>
                                                <td><?= htmlspecialchars($row['status_perkawinan']) ?></td>
                                                <td><?= htmlspecialchars($row['status_kependudukan'] ?? '-') ?></td>
                                                <td>
                                                    <?php
                                                    if (!empty($row['tanggal_lahir'])) {
                                                        $umur = date_diff(date_create($row['tanggal_lahir']), date_create('today'))->y;
                                                        echo $umur . ' tahun';
                                                    } else {
                                                        echo 'N/A';
                                                    }
                                                    ?>
                                                </td>

                                                <td class="action-buttons">
                                                <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#editModal"
                                    data-nik="<?= $row['nik'] ?>"
                                    data-nama="<?= htmlspecialchars($row['nama']) ?>"
                                    data-tempat="<?= htmlspecialchars($row['tempat_lahir']) ?>"
                                    data-tanggal="<?= $row['tanggal_lahir'] ?>"
                                    data-jk="<?= $row['jenis_kelamin'] ?>"
                                    data-agama="<?= $row['agama'] ?>"
                                    data-pendidikan="<?= $row['id_pendidikan'] ?>"
                                    data-pekerjaan="<?= $row['id_pekerjaan'] ?>"
                                    data-dusun="<?= $row['id_dusun'] ?>"
                                    data-alamat="<?= htmlspecialchars($row['alamat']) ?>"
                                    data-rt="<?= $row['rt'] ?>"
                                    data-rw="<?= $row['rw'] ?>"
                                    data-status="<?= $row['status_perkawinan'] ?>">
                                    Edit
                                </button>
                                       <form id="form-hapus-<?= $row['nik'] ?>" action="../controller/hapusPenduduk.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="nik" value="<?= htmlspecialchars($row['nik']) ?>">
                                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmHapus(<?= $row['nik'] ?>)">
                                                 <i class="ti-trash"></i> Hapus
                                            </button>
                                        </form>
                                        <!-- batas -->
                                        
                                        <button type="button" class="btn btn-dark btn-sm"
                                            data-toggle="modal" 
                                            data-target="#meninggalModal"
                                            data-nik="<?= $row['nik'] ?>"
                                            data-nama="<?= $row['nama'] ?>"
                                            data-tgllahir="<?= $row['tanggal_lahir'] ?>">
                                            <i class="ti-na"></i> Meninggal
                                        </button>


                                        </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah -->
                <div class="modal fade" id="addModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-lg" role="document">
                        <form method="POST" action="../controller/tambahPenduduk.php">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Tambah Penduduk</h5>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label>NIK</label>
                                        <input type="text" class="form-control" name="nik" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Nama</label>
                                        <input type="text" class="form-control" name="nama" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Tempat Lahir</label>
                                        <input type="text" class="form-control" name="tempat_lahir" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Tanggal Lahir</label>
                                        <input type="date" class="form-control" name="tanggal_lahir" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Jenis Kelamin</label>
                                        <select class="form-control" name="jenis_kelamin" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="Laki-laki">Laki-laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="edit-agama">Agama</label>
                                        <select class="form-control" name="agama" id="edit-agama" required>
                                            <option value="">-- Pilih Agama --</option>
                                            <?php
                                            $daftar_agama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu'];
                                            foreach ($daftar_agama as $ag) {
                                                echo '<option value="' . $ag . '">' . $ag . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Pendidikan Terakhir</label>
                                        <select class="form-control" name="id_pendidikan" required>
                                            <option value="">-- Pilih --</option>
                                            <?php foreach ($dataPendidikan as $p): ?>
                                                <option value="<?= $p['id_pendidikan'] ?>"><?= $p['pendidikan_terakhir'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Pekerjaan</label>
                                        <select class="form-control" name="id_pekerjaan" required>
                                            <option value="">-- Pilih --</option>
                                            <?php foreach ($dataPekerjaan as $p): ?>
                                                <option value="<?= $p['id_pekerjaan'] ?>"><?= $p['nama_pekerjaan'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Dusun</label>
                                        <select class="form-control" name="id_dusun" required>
                                            <option value="">-- Pilih --</option>
                                            <?php foreach ($dataDusun as $d): ?>
                                                <option value="<?= $d['id_dusun'] ?>"><?= $d['nama_dusun'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Alamat</label>
                                        <textarea class="form-control" name="alamat" required></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label>RT</label>
                                        <input type="text" class="form-control" name="rt" required>
                                    </div>
                                    <div class="form-group">
                                        <label>RW</label>
                                        <input type="text" class="form-control" name="rw" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Status Perkawinan</label>
                                        <select class="form-control" name="status_perkawinan" id="edit-status" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Belum Kawin">Belum Kawin</option>
                                            <option value="Kawin">Kawin</option>
                                            <option value="Cerai Hidup">Cerai Hidup</option>
                                            <option value="Cerai Mati">Cerai Mati</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Status Kependudukan</label>
                                        <select class="form-control" name="status_kependudukan" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Asli">Asli</option>
                                            <option value="Pindah">Pindah</option>
                                            <option value="Pendatang">Pendatang</option>
                                        </select>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>


                <!-- Modal Edit -->
                <div class="modal fade" id="editModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-lg" role="document">
                        <form method="POST" action="../controller/editPenduduk.php">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Penduduk</h5>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input type="text" class="form-control" name="nik" id="edit-nik" readonly>
                                    <div class="form-group">
                                        <label>Nama</label>
                                        <input type="text" class="form-control" name="nama" id="edit-nama" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Tempat Lahir</label>
                                        <input type="text" class="form-control" name="tempat_lahir" id="edit-tempat-lahir" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Tanggal Lahir</label>
                                        <input type="date" class="form-control" name="tanggal_lahir" id="edit-tanggal-lahir" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Jenis Kelamin</label>
                                        <select class="form-control" name="jenis_kelamin" id="edit-jenis-kelamin" required>
                                            <option value="Laki-laki">Laki-laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="edit-agama">Agama</label>
                                        <select class="form-control" name="agama" id="edit-agama" required>
                                            <option value="">-- Pilih Agama --</option>
                                            <?php
                                            foreach ($daftar_agama as $ag) {
                                                echo '<option value="' . $ag . '">' . $ag . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Pendidikan Terakhir</label>
                                        <select class="form-control" name="id_pendidikan" id="edit-id-pendidikan" required>
                                            <?php foreach ($dataPendidikan as $p): ?>
                                                <option value="<?= $p['id_pendidikan'] ?>"><?= $p['pendidikan_terakhir'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Pekerjaan</label>
                                        <select class="form-control" name="id_pekerjaan" id="edit-id-pekerjaan" required>
                                            <?php foreach ($dataPekerjaan as $pk): ?>
                                                <option value="<?= $pk['id_pekerjaan'] ?>"><?= $pk['nama_pekerjaan'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Dusun</label>
                                        <select class="form-control" name="id_dusun" id="edit-id-dusun" required>
                                            <?php foreach ($dataDusun as $d): ?>
                                                <option value="<?= $d['id_dusun'] ?>"><?= $d['nama_dusun'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Alamat</label>
                                    <textarea class="form-control" name="alamat" id="edit-alamat" required></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label>RT</label>
                                        <input type="text" class="form-control" name="rt" id="edit-rt" required>
                                    </div>
                                    <div class="form-group">
                                        <label>RW</label>
                                        <input type="text" class="form-control" name="rw" id="edit-rw" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Status Perkawinan</label>
                                        <select class="form-control" name="status_perkawinan" id="edit-status" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Belum Kawin">Belum Kawin</option>
                                            <option value="Kawin">Kawin</option>
                                            <option value="Cerai Hidup">Cerai Hidup</option>
                                            <option value="Cerai Mati">Cerai Mati</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Status Kependudukan</label>
                                        <select class="form-control" name="status_kependudukan" id="edit-status-kependudukan" required>
                                            <option value="Asli">Asli</option>
                                            <option value="Pindah">Pindah</option>
                                            <option value="Pendatang">Pendatang</option>
                                        </select>
                                    </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>


<!-- Modal Meninggal -->
<div class="modal fade" id="meninggalModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="POST" action="../controller/prosesMeninggal.php">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Form Penduduk Meninggal</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="nik" id="meninggal-nik">
          <input type="hidden" name="nama" id="meninggal-nama">
          <input type="hidden" name="tanggal_lahir" id="meninggal-tgllahir">

          <div class="form-group">
            <label>Tanggal Meninggal</label>
            <input type="date" name="tanggal_meninggal" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Tempat Meninggal</label>
            <input type="text" name="tempat_meninggal" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Sebab Kematian</label>
            <input type="text" name="sebab_kematian" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-danger">Simpan & Pindahkan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

                    


    <!-- Required Jquery -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src="../assets/guruable-master/assets/js/jquery/jquery.min.js"></script>
    <script type="text/javascript" src="../assets/guruable-master/assets/js/jquery-ui/jquery-ui.min.js"></script>
    <script type="text/javascript" src="../assets/guruable-master/assets/js/popper.js/popper.min.js"></script>
    <script type="text/javascript" src="../assets/guruable-master/assets/js/bootstrap/js/bootstrap.min.js"></script>
    <!-- DataTables JS -->
    <script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
    <!-- Other existing scripts -->
    <script type="text/javascript" src="../assets/guruable-master/assets/js/jquery-slimscroll/jquery.slimscroll.js"></script>
    <script type="text/javascript" src="../assets/guruable-master/assets/js/modernizr/modernizr.js"></script>
    <script src="../assets/guruable-master/assets/pages/widget/amchart/amcharts.min.js"></script>
    <script src="../assets/guruable-master/assets/pages/widget/amchart/serial.min.js"></script>
    <script type="text/javascript" src="../assets/guruable-master/assets/pages/todo/todo.js"></script>
    <script type="text/javascript" src="../assets/guruable-master/assets/pages/dashboard/custom-dashboard.js"></script>
    <script type="text/javascript" src="../assets/guruable-master/assets/js/script.js"></script>
    <script type="text/javascript" src="../assets/guruable-master/assets/js/SmoothScroll.js"></script>
    <script src="../assets/guruable-master/assets/js/pcoded.min.js"></script>
    <script src="../assets/guruable-master/assets/js/demo-12.js"></script>
    <script src="../assets/guruable-master/assets/js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script>
        $(document).ready(function() {
            var table = $('#pendudukTable').DataTable({
                "paging": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "language": {
                    "search": "Cari:",
                    "lengthMenu": "Tampilkan _MENU_ entri",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                }
            });
        });
        var $window = $(window);
        var nav = $('.fixed-button');
        $window.scroll(function(){
            if ($window.scrollTop() >= 200) {
                nav.addClass('active');
            } else {
                nav.removeClass('active');
            }
        });
    </script>
    

<script>
    $(document).ready(function () {
        $('#pendudukTable').DataTable();
    });
</script>
<script>
   $('#editModal').on('show.bs.modal', function (event) {
    const button = $(event.relatedTarget);
    const modal = $(this);

    // Ambil data dari atribut data-*
    const nik = button.data('nik');
    const nama = button.data('nama');
    const tempatLahir = button.data('tempat');
    const tanggalLahir = button.data('tanggal');
    const jenisKelamin = button.data('jk');
    const agama = button.data('agama');
    const pendidikan = button.data('pendidikan');
    const pekerjaan = button.data('pekerjaan');
    const dusun = button.data('dusun');
    const alamat = button.data('alamat');
    const rt = button.data('rt');
    const rw = button.data('rw');
    const statusPerkawinan = button.data('status');

    // Isi nilai input di dalam modal edit
    modal.find('#edit-nik').val(nik);
    modal.find('#edit-nama').val(nama);
    modal.find('#edit-tempat-lahir').val(tempatLahir);
    modal.find('#edit-tanggal-lahir').val(tanggalLahir);
    modal.find('#edit-jenis-kelamin').val(jenisKelamin).trigger('change');
    modal.find('#edit-agama').val(agama).trigger('change');
    modal.find('#edit-id-pendidikan').val(pendidikan).trigger('change');
    modal.find('#edit-id-pekerjaan').val(pekerjaan).trigger('change');
    modal.find('#edit-id-dusun').val(dusun).trigger('change');
    modal.find('#edit-alamat').val(alamat);
    modal.find('#edit-rt').val(rt);
    modal.find('#edit-rw').val(rw);
    modal.find('#edit-status').val(statusPerkawinan).trigger('change');
});

</script>

<script>
function confirmHapus(nik) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data Penduduk dengan No NIK " + nik + " akan dihapus!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Kirim form hapus secara otomatis
            document.getElementById('form-hapus-' + nik).submit();
        }
    });
}
<?php if (isset($_SESSION['status'])): ?>
         document.addEventListener('DOMContentLoaded', function() {
        <?php if ($_SESSION['status'] == 'tambah_sukses'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data penduduk berhasil ditambahkan.',
            timer: 2000,
            confirmButtonText: 'Tutup Sekarang'
        });
        <?php elseif ($_SESSION['status'] == 'tambah_gagal'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal menambahkan data penduduk.',
            timer: 2000,
             confirmButtonText: 'Tutup Sekarang'
        });
        <?php elseif ($_SESSION['status'] == 'tambah_kosong'): ?>
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian!',
            text: 'Form tidak boleh kosong.',
            timer: 2000,
             confirmButtonText: 'Tutup Sekarang'
        });
        <?php elseif ($_SESSION['status'] == 'edit_sukses'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data penduduk berhasil diperbarui.',
            timer: 2000,
            confirmButtonText: 'Tutup Sekarang'
        });
        <?php elseif ($_SESSION['status'] == 'edit_gagal'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal memperbarui data penduduk.',
            timer: 2000,
             confirmButtonText: 'Tutup Sekarang'
        });
        <?php elseif ($_SESSION['status'] == 'edit_kosong'): ?>
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian!',
            text: 'Form tidak boleh kosong.',
            timer: 2000,
             confirmButtonText: 'Tutup Sekarang'
        });
        <?php elseif ($_SESSION['status'] == 'hapus_sukses'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data penduduk berhasil dihapus.',
            timer: 2000,
             confirmButtonText: 'Tutup Sekarang'
        });
        <?php elseif ($_SESSION['status'] == 'hapus_gagal'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal menghapus data pendudukan.',
            timer: 2000,
             confirmButtonText: 'Tutup Sekarang'
        });
        <?php elseif ($_SESSION['status'] == 'hapus_kosong'): ?>
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian!',
            text: 'Data tidak ditemukan.',
            timer: 2000,
            confirmButtonText: 'Tutup Sekarang'
        });
        <?php endif; ?>
    });
    <?php unset($_SESSION['status']); ?>
<?php endif; ?>

// meninggal
$('#meninggalModal').on('show.bs.modal', function (event) {
    const button = $(event.relatedTarget);
    $('#meninggal-nik').val(button.data('nik'));
    $('#meninggal-nama').val(button.data('nama'));
    $('#meninggal-tgllahir').val(button.data('tgllahir'));
});
const statusKependudukan = button.data('status_kependudukan');
modal.find('#edit-status-kependudukan').val(statusKependudukan).trigger('change');

</script>
</body>
</html>