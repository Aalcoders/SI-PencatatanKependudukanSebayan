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
    WHERE dusun.nama_dusun = 'Dusun Senyawan'")->fetch_assoc()['jumlah'];

$sebambang = $koneksi->query("SELECT COUNT(*) AS jumlah FROM penduduk 
    INNER JOIN dusun ON penduduk.id_dusun = dusun.id_dusun 
    WHERE dusun.nama_dusun = 'Dusun Sebambang'")->fetch_assoc()['jumlah'];

$sadayan = $koneksi->query("SELECT COUNT(*) AS jumlah FROM penduduk 
    INNER JOIN dusun ON penduduk.id_dusun = dusun.id_dusun 
    WHERE dusun.nama_dusun = 'Dusun Sadayan'")->fetch_assoc()['jumlah'];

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
                                            <!-- Card 1: Jumlah Penduduk -->
                                            <div class="col-md-6 col-xl-3">
                                                <div class="card widget-card-1">
                                                    <div class="card-block-small">
                                                        <i class="icofont icofont-users bg-c-blue card1-icon"></i>
                                                        <span class="text-c-blue f-w-600">Jumlah Penduduk</span>
                                                        <h4><?= number_format($total_penduduk, 0, ',', '.') ?> jiwa</h4>
                                                        <div>
                                                            <span class="f-left m-t-10 text-muted">
                                                                <i class="text-c-blue f-16 icofont icofont-info-circle m-r-10"></i>Data Real-time
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Card 2: Jumlah Keluarga -->
                                            <div class="col-md-6 col-xl-3">
                                                <div class="card widget-card-1">
                                                    <div class="card-block-small">
                                                        <i class="icofont icofont-home bg-c-pink card1-icon"></i>
                                                        <span class="text-c-pink f-w-600">Jumlah Keluarga</span>
                                                        <h4><?= number_format($total_keluarga, 0, ',', '.') ?> Keluarga</h4>
                                                        <div>
                                                            <span class="f-left m-t-10 text-muted">
                                                                <i class="text-c-pink f-16 icofont icofont-calendar m-r-10"></i>Data Real-time
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Card 3: Jumlah Penduduk Laki-laki -->
                                            <div class="col-md-6 col-xl-3">
                                                <div class="card widget-card-1">
                                                    <div class="card-block-small">
                                                        <i class="icofont icofont-male bg-c-green card1-icon"></i>
                                                        <span class="text-c-green f-w-600">Jumlah Penduduk Laki-laki</span>
                                                        <h4><?= number_format($jumlah_laki, 0, ',', '.') ?></h4>
                                                        <div>
                                                            <span class="f-left m-t-10 text-muted">
                                                                <i class="text-c-green f-16 icofont icofont-check-alt m-r-10"></i>Data Real-time
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Card 4: Jumlah Penduduk Perempuan -->
                                            <div class="col-md-6 col-xl-3">
                                                <div class="card widget-card-1">
                                                    <div class="card-block-small">
                                                        <i class="icofont icofont-female bg-c-yellow card1-icon"></i>
                                                        <span class="text-c-yellow f-w-800">Jumlah Penduduk Perempuan</span>
                                                        <h4><?= number_format($jumlah_perempuan, 0, ',', '.') ?></h4>
                                                        <div>
                                                            <span class="f-left m-t-10 text-muted">
                                                                <i class="text-c-green f-16 icofont icofont-check-alt m-r-10"></i>Data Real-time
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card: Senyawan -->
                                            <div class="col-md-6 col-xl-4">
                                                <div class="card widget-card-1">
                                                    <div class="card-block-small">
                                                        <i class="icofont icofont-users bg-c-blue card1-icon"></i>
                                                        <span class="text-c-black f-w-600">Jumlah Penduduk Dusun Senyawan</span>
                                                        <h4><?= number_format($senyawan, 0, ',', '.') ?> Jiwa</h4>
                                                        <div>
                                                            <span class="f-left m-t-10 text-muted">
                                                                <i class="text-c-green f-16 icofont icofont-check-alt m-r-10"></i>Data Real-time
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card: Sebambang -->
                                            <div class="col-md-6 col-xl-4">
                                                <div class="card widget-card-1">
                                                    <div class="card-block-small">
                                                       <i class="icofont icofont-users bg-c-blue card1-icon"></i>
                                                        <span class="text-c-blue f-w-600">Jumlah Penduduk Dusun Sebambang</span>
                                                        <h4><?= number_format($sebambang, 0, ',', '.') ?> Jiwa</h4>
                                                        <div>
                                                            <span class="f-left m-t-10 text-muted">
                                                                <i class="text-c-green f-16 icofont icofont-check-alt m-r-10"></i>Data Real-time
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Card: Sadayan -->
                                            <div class="col-md-6 col-xl-4">
                                                <div class="card widget-card-1">
                                                    <div class="card-block-small">
                                                        <i class="icofont icofont-users bg-c-blue card1-icon"></i>
                                                        <span class="text-c-orange f-w-600">Jumlah Penduduk Dusun Sadayan</span>
                                                        <h4><?= number_format($sadayan, 0, ',', '.') ?> Jiwa</h4>
                                                        <div>
                                                            <span class="f-left m-t-10 text-muted">
                                                                <i class="text-c-green f-16 icofont icofont-check-alt m-r-10"></i>Data Real-time
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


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