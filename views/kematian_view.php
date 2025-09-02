<?php
require_once '../controller/db.php';
require_once '../models/Kematian.php';

$db = new Database();
$kematianModel = new Kematian($db);
$dataKematian = $kematianModel->getAllKematian();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="CodedThemes">
    <meta name="keywords" content="Admin, Responsive, Landing, Bootstrap, App, Template, Mobile, iOS, Android, apple, creative app">
    <meta name="author" content="CodedThemes">
    <title>Sistem Pencatatan Kependudukan Sebayan</title>

    <!-- Favicon -->
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">

    <!-- CSS Frameworks -->
    <link rel="stylesheet" href="../assets/guruable-master/assets/css/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/guruable-master/assets/icon/themify-icons/themify-icons.css">
    <link rel="stylesheet" href="../assets/guruable-master/assets/icon/icofont/css/icofont.css">
    <link rel="stylesheet" href="../assets/guruable-master/assets/css/style.css">
    <link rel="stylesheet" href="../assets/guruable-master/assets/css/jquery.mCustomScrollbar.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">

    <!-- Custom Styles -->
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
    

    <!-- Pre-loader -->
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

    <div id="pcoded" class="pcoded">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">
            <!-- Navbar -->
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
                    <!-- Sidebar -->
                    <nav class="pcoded-navbar">
                        <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
                        <div class="pcoded-inner-navbar main-menu">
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
                               <li class="active">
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

                    <!-- Main Content -->
                    <div class="pcoded-content">
                        <div class="pcoded-inner-content">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Data Kematian</h5>
                                    <span>Manajemen data kematian Desa Sebayan</span>
                                    <div class="card-header-right">
                                        <a class="btn btn-success btn-sm" href="printKematian.php" >
                                            <i class="ti-printer"></i> Cetak Data
                                        </a>
                                    </div>
                                </div>
                                <div class="card-block table-border-style">
                                    <div class="table-responsive" id="print-area">
                                        <table id="kematianTable" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>NIK</th>
                                                    <th>Nama</th>
                                                    <th>TANGGAL LAHIR</th>
                                                    <th>TANGGAL MENINGGAL</th>
                                                    <th>TEMPAT MENINGGAL</th>
                                                    <th>SEBAB KEMATIAN</th>
                                                    <th>KETERANGAN</th>
                                                    <th>DI INPUT PADA</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($dataKematian as $index => $row): ?>
                                                    <tr>
                                                        <td><?= $index + 1 ?></td>
                                                        <td><?= htmlspecialchars($row['nik']) ?></td>
                                                        <td><?= htmlspecialchars($row['nama']) ?></td>
                                                        <td><?= htmlspecialchars($row['tanggal_lahir']) ?></td>
                                                        <td><?= htmlspecialchars($row['tanggal_meninggal']) ?></td>
                                                        <td><?= htmlspecialchars($row['tempat_meninggal']) ?></td>
                                                        <td><?= htmlspecialchars($row['sebab_kematian']) ?></td>
                                                        <td><?= htmlspecialchars($row['keterangan']) ?></td>
                                                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                                                        <td class="action-buttons">
                                                            <!-- Tombol Edit -->
                                                            <button
                                                                class="btn btn-primary btn-sm"
                                                                data-toggle="modal"
                                                                data-target="#editModal"
                                                                data-nik="<?= htmlspecialchars($row['nik']) ?>"
                                                                data-nama="<?= htmlspecialchars($row['nama']) ?>"
                                                                data-tanggal-lahir="<?= htmlspecialchars($row['tanggal_lahir']) ?>"
                                                                data-tanggal-meninggal="<?= htmlspecialchars($row['tanggal_meninggal']) ?>"
                                                                data-tempat-meninggal="<?= htmlspecialchars($row['tempat_meninggal']) ?>"
                                                                data-sebab-kematian="<?= htmlspecialchars($row['sebab_kematian']) ?>"
                                                                data-keterangan="<?= htmlspecialchars($row['keterangan']) ?>"
                                                                data-created-at="<?= htmlspecialchars($row['created_at']) ?>"
                                                            >
                                                                Edit
                                                            </button>

                                                            <!-- Tombol Hapus -->
                                                            <form id="form-hapus-<?= $row['id'] ?>" action="../controller/hapusKematian.php" method="POST" style="display:inline;">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <button type="button" class="btn btn-danger btn-sm" onclick="confirmHapus('<?= $row['id'] ?>', '<?= $row['nama'] ?>')">
        <i class="ti-trash"></i> Hapus
    </button>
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
    <!-- Modal Edit Kematian -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="POST" action="../controller/editKematian.php">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Data Kematian</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="nik" id="edit-nik-kematian">
          
          <div class="form-group">
            <label>NIK</label>
            <input type="text" class="form-control" id="edit-nik-display" disabled>
          </div>

          <div class="form-group">
            <label>Nama</label>
            <input type="text" class="form-control" id="edit-nama-kematian" disabled>
          </div>

          <div class="form-group">
            <label>Tanggal Meninggal</label>
            <input type="date" class="form-control" name="tanggal_meninggal" id="edit-tanggal-meninggal" required>
          </div>

          <div class="form-group">
            <label>Tempat Meninggal</label>
            <input type="text" class="form-control" name="tempat_meninggal" id="edit-tempat-meninggal" required>
          </div>

          <div class="form-group">
            <label>Sebab Kematian</label>
            <input type="text" class="form-control" name="sebab_kematian" id="edit-sebab-kematian">
          </div>

          <div class="form-group">
            <label>Keterangan</label>
            <textarea class="form-control" name="keterangan" id="edit-keterangan"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

    <!-- JavaScript Libraries -->
    <script src="../assets/guruable-master/assets/js/jquery/jquery.min.js"></script>
    <script src="../assets/guruable-master/assets/js/jquery-ui/jquery-ui.min.js"></script>
    <script src="../assets/guruable-master/assets/js/popper.js/popper.min.js"></script>
    <script src="../assets/guruable-master/assets/js/bootstrap/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
    <script src="../assets/guruable-master/assets/js/jquery-slimscroll/jquery.slimscroll.js"></script>
    <script src="../assets/guruable-master/assets/js/modernizr/modernizr.js"></script>
    <script src="../assets/guruable-master/assets/pages/widget/amchart/amcharts.min.js"></script>
    <script src="../assets/guruable-master/assets/pages/widget/amchart/serial.min.js"></script>
    <script src="../assets/guruable-master/assets/pages/todo/todo.js"></script>
    <script src="../assets/guruable-master/assets/pages/dashboard/custom-dashboard.js"></script>
    <script src="../assets/guruable-master/assets/js/script.js"></script>
    <script src="../assets/guruable-master/assets/js/SmoothScroll.js"></script>
    <script src="../assets/guruable-master/assets/js/pcoded.min.js"></script>
    <script src="../assets/guruable-master/assets/js/demo-12.js"></script>
    <script src="../assets/guruable-master/assets/js/jquery.mCustomScrollbar.concat.min.js"></script>
    
    <script>
    // Fungsi untuk menampilkan modal edit dengan data terisi
    function showEditModal(nik, nama, jabatan, status) {
        document.getElementById('edit-nik').value = nik; // Untuk input hidden
        document.getElementById('edit-nik-display').value = nik; // Untuk input readonly
        document.getElementById('edit-nama-display').value = nama; // Nama penduduk
        document.getElementById('edit-jabatan').value = jabatan;
        document.getElementById('edit-status').value = status;
        $('#editModal').modal('show');
    }
</script>

<?php if (isset($_SESSION['status'])): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($_SESSION['status'] == 'tambah_sukses'): ?>
        Swal.fire('Berhasil!', 'Data Kematian berhasil ditambahkan.', 'success');
    <?php elseif ($_SESSION['status'] == 'tambah_gagal'): ?>
        Swal.fire('Gagal!', 'Gagal menambahkan data Kematian.', 'error');
    <?php elseif ($_SESSION['status'] == 'tambah_kosong'): ?>
        Swal.fire('Peringatan!', 'Form tidak boleh kosong.', 'warning');
    <?php elseif ($_SESSION['status'] == 'edit_sukses'): ?>
        Swal.fire('Berhasil!', 'Data kematian berhasil diperbarui.', 'success');
    <?php elseif ($_SESSION['status'] == 'edit_gagal'): ?>
        Swal.fire('Gagal!', 'Gagal memperbarui data kematian.', 'error');
    <?php elseif ($_SESSION['status'] == 'edit_kosong'): ?>
        Swal.fire('Peringatan!', 'Form tidak boleh kosong.', 'warning');
    <?php elseif ($_SESSION['status'] == 'hapus_sukses'): ?>
        Swal.fire('Berhasil!', 'Data kematian berhasil dihapus.', 'success');
    <?php elseif ($_SESSION['status'] == 'hapus_gagal'): ?>
        Swal.fire('Gagal!', 'Gagal menghapus data kematian.', 'error');
    <?php elseif ($_SESSION['status'] == 'unauthorized'): ?>
        Swal.fire('Peringatan!', 'Akses tidak sah!', 'warning');
    <?php endif; ?>
});
</script>
<?php unset($_SESSION['status']); ?>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmHapus(nik, nama) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        html: `Data Pegawai dengan NIK <b>${nik}</b> (${nama}) akan dihapus!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('form-hapus-' + nik).submit();
        }
    });
}
</script>

    <!-- JavaScript Initialization -->
    <script>
        $(document).ready(function() {
            $('#pendudukTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ entri",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    }
                }
            });
        });
        const $window = $(window);
        const nav = $('.fixed-button');
        $window.scroll(function() {
            if ($window.scrollTop() >= 200) {
                nav.addClass('active');
            } else {
                nav.removeClass('active');
            }
        });

       

    </script>

  <script>
   $('#editModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var nik = button.data('nik');
    var nama = button.data('nama');
    var tanggalLahir = button.data('tanggal-lahir');
    var tanggalMeninggal = button.data('tanggal-meninggal');
    var tempatMeninggal = button.data('tempat-meninggal');
    var sebabKematian = button.data('sebab-kematian');
    var keterangan = button.data('keterangan');

    var modal = $(this);
    modal.find('#edit-nik-kematian').val(nik);
    modal.find('#edit-nik-display').val(nik);
    modal.find('#edit-nama-kematian').val(nama);
    modal.find('#edit-tanggal-meninggal').val(tanggalMeninggal);
    modal.find('#edit-tempat-meninggal').val(tempatMeninggal);
    modal.find('#edit-sebab-kematian').val(sebabKematian);
    modal.find('#edit-keterangan').val(keterangan);
});

</script>

</body>
</html>