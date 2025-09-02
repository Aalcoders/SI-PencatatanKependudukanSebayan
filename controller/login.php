<?php
session_start();

// Redirect jika sudah login
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    $redirect_url = match ($_SESSION['role']) {
        'admin' => '../controller/dashboard_admin.php',
        'staf'  => '../controller/dashboard_pegawai.php',
        default => '../controller/dashboard.php',
    };
    header("Location: $redirect_url");
    exit;
}

include 'db.php';
include '../models/User.php';

$db = new Database();
$user = new User($db);

// Proses login jika method POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $loggedInUser = $user->login($username, $password);

    // login.php (controller)
if ($loggedInUser) {
    $_SESSION['user_id'] = $loggedInUser['id'];
    $_SESSION['role'] = $loggedInUser['role'];
    $_SESSION['username'] = $loggedInUser['username']; // ⬅️ INI YANG WAJIB DITAMBAHKAN
    $_SESSION['login_success'] = "Selamat datang, " . htmlspecialchars($username) . "!";

    $_SESSION['redirect_url'] = match ($loggedInUser['role']) {
        'admin' => '../controller/dashboard_admin.php',
        'staf'  => '../controller/dashboard_pegawai.php',
        default => '../controller/dashboard.php',
    };

    header("Location: login.php");
    exit;
}


}

// Jika bukan POST, tampilkan form login
include '../views/login_form.php';
