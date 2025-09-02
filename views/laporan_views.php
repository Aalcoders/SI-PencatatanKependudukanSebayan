<?php
$koneksi = new mysqli("localhost", "root", "", "penduduk_sebayan");

// Total Penduduk
$total_penduduk = $koneksi->query("SELECT COUNT(*) AS jumlah FROM penduduk")->fetch_assoc()['jumlah'];

// Total Keluarga
$total_keluarga = $koneksi->query("SELECT COUNT(*) AS jumlah FROM keluarga")->fetch_assoc()['jumlah'];

// Jumlah Penduduk Laki-laki
$jumlah_laki = $koneksi->query("SELECT COUNT(*) AS jumlah FROM penduduk WHERE jenis_kelamin = 'Laki-laki'")->fetch_assoc()['jumlah'];

// Jumlah Penduduk Perempuan
$jumlah_perempuan = $koneksi->query("SELECT COUNT(*) AS jumlah FROM penduduk WHERE jenis_kelamin = 'Perempuan'")->fetch_assoc()['jumlah'];

// Jumlah Penduduk per Dusun
$senyawan = $koneksi->query("SELECT COUNT(*) AS jumlah FROM penduduk 
    INNER JOIN dusun ON penduduk.id_dusun = dusun.id_dusun 
    WHERE dusun.nama_dusun = 'Senyawan'")->fetch_assoc()['jumlah'];

$sebambang = $koneksi->query("SELECT COUNT(*) AS jumlah FROM penduduk 
    INNER JOIN dusun ON penduduk.id_dusun = dusun.id_dusun 
    WHERE dusun.nama_dusun = 'Sebambang'")->fetch_assoc()['jumlah'];

$sadayan = $koneksi->query("SELECT COUNT(*) AS jumlah FROM penduduk 
    INNER JOIN dusun ON penduduk.id_dusun = dusun.id_dusun 
    WHERE dusun.nama_dusun = 'Sadayan'")->fetch_assoc()['jumlah'];

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <title>Sistem Pencatatan Kependudukan Sebayan</title>
    <!-- HTML5 Shim and Respond.js IE9 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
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
      <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600" rel="stylesheet">
      <!-- Required Fremwork -->
      <link rel="stylesheet" type="text/css" href="../assets/guruable-master/assets/css/bootstrap/css/bootstrap.min.css">
      <!-- themify-icons line icon -->
      <link rel="stylesheet" type="text/css" href="../assets/guruable-master/assets/icon/themify-icons/themify-icons.css">
      <!-- ico font -->
      <link rel="stylesheet" type="text/css" href="../assets/guruable-master/assets/icon/icofont/css/icofont.css">
      <!-- Style.css -->
      <link rel="stylesheet" type="text/css" href="../assets/guruable-master/assets/css/style.css">
      <link rel="stylesheet" type="text/css" href="../assets/guruable-master/assets/css/jquery.mCustomScrollbar.css">
      <style>
          .navbar-logo {
              display: flex;
              align-items: center;
          }
          .navbar-logo img {
              max-height: 40px; /* Adjust logo height */
              width: auto; /* Maintain aspect ratio */
              margin-right: 15px; /* Space between logo and text */
          }
          .navbar-logo h3 {
              margin: 0;
              font-size: 1.2rem; /* Adjust font size for balance */
              color: #fff; /* Ensure text color matches navbar theme */
              font-weight: 600;
          }
          .dashboard-card {
    border: none;
    border-radius: 15px;
    background: linear-gradient(145deg, #ffffff, #e6e6e6);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
    padding: 15px;
    text-align: center;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.dashboard-card .btn {
    border-radius: 10px;
    padding: 20px;
    font-size: 1.1rem;
    font-weight: 600;
    text-transform: uppercase;
    transition: background 0.3s ease, color 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}

.btn-warning {
    background: #f1c40f;
    color: #fff;
    border: none;
}

.btn-warning:hover {
    background: #e67e22;
    color: #fff;
}

.btn-success {
    background: #2ecc71;
    color: #fff;
    border: none;
}

.btn-success:hover {
    background: #27ae60;
    color: #fff;
}

.btn-primary {
    background: #3498db;
    color: #fff;
    border: none;
}

.btn-primary:hover {
    background: #2980b9;
    color: #fff;
}

@media (max-width: 768px) {
    .dashboard-card .btn {
        font-size: 0.9rem;
        padding: 15px;
    }
}
      </style>
  </head>

  <body>
    <!-- Pre-loader start -->
    <div class="theme-loader">
        <div class="ball-scale">
            <div class='contain'>
                <div class="ring">
                    <div class="frame"></div>
                </div>
                <div class="ring">
                    <div class="frame"></div>
                </div>
                <div class="ring">
                    <div class="frame"></div>
                </div>
                <div class="ring">
                    <div class="frame"></div>
                </div>
                <div class="ring">
                    <div class="frame"></div>
                </div>
                <div class="ring">
                    <div class="frame"></div>
                </div>
                <div class="ring">
                    <div class="frame"></div>
                </div>
                <div class="ring">
                    <div class="frame"></div>
                </div>
                <div class="ring">
                    <div class="frame"></div>
                </div>
                <div class="ring">
                    <div class="frame"></div>
                </div>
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
                            <!-- <li class="header-notification">
                                <a href="#!">
                                    <i class="ti-bell"></i>
                                    <span class="badge bg-c-pink"></span>
                                </a>
                            </li> -->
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
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <div class="page-body">
                                        <div class="row">
                                            <!-- Button 1: Cetak Semua Penduduk -->
                                            <div class="col-md-6 col-xl-4 mb-4">
                                                <div class="card dashboard-card">
                                                    <a href="printPenduduk.php" class="btn btn-warning btn-block">
                                                        <i class="icofont icofont-users icofont-2x"></i><br>Cetak Data Penduduk Sebayan
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-xl-4 mb-4">
                                                <div class="card dashboard-card">
                                                    <a href="printAnak.php" class="btn btn-success btn-block">
                                                        <i class="icofont icofont-male icofont-2x"></i><br>Cetak Data Anak-Anak
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-xl-4 mb-4">
                                                <div class="card dashboard-card">
                                                    <a href="printLansia.php" class="btn btn-success btn-block">
                                                        <i class="icofont icofont-male icofont-2x"></i><br>Cetak Data Lansia
                                                    </a>
                                                </div>
                                            </div>
                                            <!-- Button 5: Cetak Penduduk Laki-laki -->
                                            <!-- <div class="col-md-6 col-xl-4 mb-4">
                                                <div class="card dashboard-card">
                                                    <a href="printLaki.php" class="btn btn-success btn-block">
                                                        <i class="icofont icofont-male icofont-2x"></i><br>Cetak Data Penduduk Laki-laki
                                                    </a>
                                                </div>
                                            </div> -->
                                            <!-- Button 6: Cetak Penduduk Perempuan -->
                                            <!-- <div class="col-md-6 col-xl-4 mb-4">
                                                <div class="card dashboard-card">
                                                    <a href="printPerempuan.php" class="btn btn-warning btn-block">
                                                        <i class="icofont icofont-female icofont-2x"></i><br>Cetak Data Penduduk Perempuan
                                                    </a>
                                                </div>
                                            </div> -->
                                            <!-- Button 2: Cetak Data Penduduk Dusun -->
                                            <div class="col-md-6 col-xl-4 mb-4">
                                                <div class="card dashboard-card">
                                                    <a href="printSenyawan.php" class="btn btn-primary btn-block">
                                                         <i class="icofont icofont-users icofont-2x"></i><br>Cetak Data Penduduk Senyawan
                                                    </a>
                                                </div>
                                            </div>
                                            <!-- Button 3: Cetak Data Keluarga -->
                                            <div class="col-md-6 col-xl-4 mb-4">
                                                <div class="card dashboard-card">
                                                    <a href="printSebambang.php" class="btn btn-primary btn-block">
                                                        <i class="icofont icofont-users icofont-2x"></i><br>Cetak Data Penduduk Sebambang
                                                    </a>
                                                </div>
                                            </div>
                                            <!-- Button 4: Cetak Data Keluarga -->
                                            <div class="col-md-6 col-xl-4 mb-4">
                                                <div class="card dashboard-card">
                                                    <a href="printSadayan.php" class="btn btn-primary btn-block">
                                                        <i class="icofont icofont-users icofont-2x"></i><br>Cetak Data Penduduk Sadayan
                                                    </a>
                                                </div>
                                            </div>
                                             <p class="card-hint">*KLIK SALAH SATU TOMBOL DI ATAS UNTUK MENCETAK DATA/LAPORAN SESUAI YANG DIPERLUKAN!</p>
                                        </div>
                                    </div>

                                    <div id="styleSelector"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>

        
<!-- Required Jquery -->
<script type="text/javascript" src="../assets/guruable-master/assets/js/jquery/jquery.min.js"></script>
<script type="text/javascript" src="../assets/guruable-master/assets/js/jquery-ui/jquery-ui.min.js"></script>
<script type="text/javascript" src="../assets/guruable-master/assets/js/popper.js/popper.min.js"></script>
<script type="text/javascript" src="../assets/guruable-master/assets/js/bootstrap/js/bootstrap.min.js"></script>
<!-- jquery slimscroll js -->
<script type="text/javascript" src="../assets/guruable-master/assets/js/jquery-slimscroll/jquery.slimscroll.js"></script>
<!-- modernizr js -->
<script type="text/javascript" src="../assets/guruable-master/assets/js/modernizr/modernizr.js"></script>
<!-- am chart -->
<script src="../assets/guruable-master/assets/pages/widget/amchart/amcharts.min.js"></script>
<script src="../assets/guruable-master/assets/pages/widget/amchart/serial.min.js"></script>
<!-- Todo js -->
<script type="text/javascript " src="../assets/guruable-master/assets/pages/todo/todo.js "></script>
<!-- Custom js -->
<script type="text/javascript" src="../assets/guruable-master/assets/pages/dashboard/custom-dashboard.js"></script>
<script type="text/javascript" src="../assets/guruable-master/assets/js/script.js"></script>
<script type="text/javascript " src="../assets/guruable-master/assets/js/SmoothScroll.js"></script>
<script src="../assets/guruable-master/assets/js/pcoded.min.js"></script>
<script src="../assets/guruable-master/assets/js/demo-12.js"></script>
<script src="../assets/guruable-master/assets/js/jquery.mCustomScrollbar.concat.min.js"></script>
<script>
var $window = $(window);
var nav = $('.fixed-button');
    $window.scroll(function(){
        if ($window.scrollTop() >= 200) {
         nav.addClass('active');
     }
     else {
         nav.removeClass('active');
     }
 });
</script>
</body>

</html>