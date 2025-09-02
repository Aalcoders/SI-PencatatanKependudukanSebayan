<?php
session_start();
if (!isset($_SESSION['user_id'])) {
       header('Location: ../controller/login.php'); // arahkan login ke luar folder controller

}

require_once __DIR__ . '/../controller/db.php';
require_once __DIR__ . '/../models/Penduduk.php';
require_once __DIR__ . '/../models/Pendidikan.php';
require_once __DIR__ . '/../models/Pekerjaan.php';
require_once __DIR__ . '/../models/Dusun.php';




// Arahkan ke tampilan (view)
include __DIR__ . '/../views/laporan_viewsAdmin.php';
