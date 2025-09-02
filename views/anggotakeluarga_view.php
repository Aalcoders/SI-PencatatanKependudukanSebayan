<?php
require_once '../controller/db.php';
require_once '../models/AnggotaKeluarga.php';

$db = new Database();
$anggotakeluargaModel = new AnggotaKeluarga($db);
$dataAnggotaKeluarga = $anggotakeluargaModel->getAllAnggotaKeluarga();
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
                                <li>
                                    <a href="penduduk.php">
                                        <span class="pcoded-micon"><i class="ti-id-badge"></i></span>
                                        <span class="pcoded-mtext">Data Penduduk</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="active">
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
                                    <h5>Data Anggota Keluarga</h5>
                                    <span>Manajemen data anggota Desa Sebayan</span>
                                    <div class="card-header-right">
                                        <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addModal">
                                            <i class="ti-plus"></i> Tambah Anggota Keluarga
                                        </button>
                                        <a class="btn btn-success btn-sm" href="printAnggota.php" >
                                            <i class="ti-printer"></i> Cetak Data
                                        </a>


                                    </div>
                                </div>
                                <div class="card-block table-border-style">
                                    <div class="table-responsive" id="print-area">
                                        <table id="anggotakeluargaTable" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>ID</th>
                                                    <th>No KK</th>
                                                    <th>NIK</th>
                                                    <th>Nama</th>
                                                    <th>Hubungan</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($dataAnggotaKeluarga as $index => $row): ?>
                                                <tr>
                                                    <td><?= $index + 1 ?></td>
                                                    <td><?= htmlspecialchars($row['id']) ?></td>
                                                    <td><?= htmlspecialchars($row['no_kk']) ?></td>
                                                    <td><?= htmlspecialchars($row['nik']) ?></td>
                                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                                    <td><?= htmlspecialchars($row['hubungan']) ?></td>
                                                    <td class="action-buttons">
                                                        <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#editModal"
                                                            data-id="<?= $row['id'] ?>"
                                                            data-no_kk="<?= $row['no_kk'] ?>"
                                                            data-nik="<?= $row['nik'] ?>"
                                                            data-hubungan="<?= $row['hubungan'] ?>">
                                                            Edit
                                                        </button>
                                                            <form id="form-hapus-<?= $row['id'] ?>" action="../controller/hapusAnggotaKeluarga.php" method="POST" style="display:inline;">
                                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                                <button type="button" class="btn btn-danger btn-sm" onclick="confirmHapus(<?= $row['id'] ?>)">Hapus</button>
                                                            </form>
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
        <div class="modal-dialog" role="document">
            <form method="POST" action="../controller/tambahAnggotaKeluarga.php">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Anggota Keluarga</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>No KK</label>
                            <select class="form-control" name="no_kk" required>
                                <option value="">-- Pilih No KK --</option>
                                <?php foreach ($dataKeluarga as $k): ?>
                                    <option value="<?= $k['no_kk'] ?>"><?= $k['no_kk'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>NIK</label>
                            <select class="form-control" name="nik" required>
                                <option value="">-- Pilih NIK dan Nama Penduduk --</option>
                                <?php foreach ($dataPenduduk as $p): ?>
                                    <option value="<?= $p['nik'] ?>"><?= $p['nama'] ?>-<?= $p['nik'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Hubungan dalam Keluarga</label>
                            <select class="form-control" name="hubungan" required>
                                <option value="">-- Pilih Hubungan --</option>
                                <option value="Kepala Keluarga">Kepala Keluarga</option>
                                <option value="Istri">Istri</option>
                                <option value="Anak">Anak</option>
                                <option value="Orang Tua">Orang Tua</option>
                                <option value="Anak">Anak Tiri</option>
                                <option value="Orang Tua">Orang Tua</option>
                                <option value="Anak">Mertua</option>
                                <option value="Orang Tua">Menantu</option>
                                <option value="Anak">Cucu</option>
                                <option value="Orang Tua">Famili Lain</option>
                                <option value="Anak">Pembantu</option>
                                <option value="Lainnya">Lainnya</option>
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
        <div class="modal-dialog" role="document">
            <form method="POST" action="../controller/editAnggotaKeluarga.php">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Anggota Keluarga</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit-id">
                        
                        <div class="form-group">
                            <label>No KK</label>
                            <select class="form-control" name="no_kk" id="edit-no_kk" required>
                                <option value="">-- Pilih No KK --</option>
                                <?php foreach ($dataKeluarga as $k): ?>
                                    <option value="<?= $k['no_kk'] ?>"><?= $k['no_kk'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>NIK</label>
                            <select class="form-control" name="nik" id="edit-nik" required>
                                <option value="">-- Pilih NIK dan Nama Penduduk --</option>
                                <?php foreach ($dataPenduduk as $p): ?>
                                    <option value="<?= $p['nik'] ?>"><?= $p['nik'] ?> - <?= $p['nama'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Hubungan dalam Keluarga</label>
                            <select class="form-control" name="hubungan" id="edit-hubungan" required>
                                <option value="">-- Pilih Hubungan --</option>
                                <option value="Kepala Keluarga">Kepala Keluarga</option>
                                <option value="Istri">Istri</option>
                                <option value="Anak">Anak</option>
                                <option value="Orang Tua">Orang Tua</option>
                                <option value="Anak">Anak Tiri</option>
                                <option value="Orang Tua">Orang Tua</option>
                                <option value="Anak">Mertua</option>
                                <option value="Orang Tua">Menantu</option>
                                <option value="Anak">Cucu</option>
                                <option value="Orang Tua">Famili Lain</option>
                                <option value="Anak">Pembantu</option>
                                <option value="Lainnya">Lainnya</option>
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
                    "lengthMenu": "Tampilkan MENU entri",
                    "info": "Menampilkan START sampai END dari TOTAL entri",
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
        $('#anggotakeluargaTable').DataTable();
    });
</script>

<script>
    $('#editModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);  // Tombol yang ditekan
        const modal = $(this);

        // Ambil data dari data-attribute tombol Edit
        const id = button.data('id');
        const no_kk = button.data('no_kk');
        const nik = button.data('nik');
        const hubungan = button.data('hubungan');

        // Isi form di modal edit
        modal.find('#edit-id').val(id);
        modal.find('#edit-no_kk').val(no_kk).change();
        modal.find('#edit-nik').val(nik).change();
        modal.find('#edit-hubungan').val(hubungan);
    });
</script>

    <script>
    // SweetAlert untuk Konfirmasi Hapus
    function confirmHapus(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data ini akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-hapus-' + id).submit();
            }
        });
    }

    // SweetAlert untuk Notifikasi Tambah/Edit/Hapus
    <?php if (isset($_SESSION['status'])): ?>
    $(document).ready(function() {
        <?php if ($_SESSION['status'] == 'tambah_sukses'): ?>
            Swal.fire('Berhasil!', 'Data anggota keluarga berhasil ditambahkan.', 'success');
        <?php elseif ($_SESSION['status'] == 'tambah_gagal'): ?>
            Swal.fire('Gagal!', 'Gagal menambahkan data anggota keluarga.', 'error');
        <?php elseif ($_SESSION['status'] == 'edit_sukses'): ?>
            Swal.fire('Berhasil!', 'Data anggota keluarga berhasil diperbarui.', 'success');
        <?php elseif ($_SESSION['status'] == 'edit_gagal'): ?>
            Swal.fire('Gagal!', 'Gagal memperbarui data anggota keluarga.', 'error');
        <?php elseif ($_SESSION['status'] == 'hapus_sukses'): ?>
            Swal.fire('Berhasil!', 'Data anggota keluarga berhasil dihapus.', 'success');
        <?php elseif ($_SESSION['status'] == 'hapus_gagal'): ?>
            Swal.fire('Gagal!', 'Gagal menghapus data anggota keluarga.', 'error');
        <?php endif; ?>
    });
    <?php unset($_SESSION['status']); ?>
    <?php endif; ?>
    </script>

</body>
</html>