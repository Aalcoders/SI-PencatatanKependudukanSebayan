<?php
session_start();
include 'db.php'; // Koneksi ke database
include '../models/User.php'; // Model User

$db = new Database();
$user = new User($db);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi sederhana
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $_SESSION['register_error'] = "Semua field harus diisi.";
    } elseif ($password !== $confirm_password) {
        $_SESSION['register_error'] = "Password dan konfirmasi password tidak sama.";
    } else {
        // Cek apakah username sudah dipakai
        if ($user->getByUsername($username)) {
            $_SESSION['register_error'] = "Username sudah digunakan, coba yang lain.";
        } else {
            // Simpan user baru dengan role 'staf' otomatis
            $registerSuccess = $user->register($username, $password, 'staf');
            if ($registerSuccess) {
                $_SESSION['register_success'] = "Registrasi berhasil! Silakan login.";
            } else {
                $_SESSION['register_error'] = "Registrasi gagal, coba lagi.";
            }
        }
    }

    // Redirect kembali ke register.php untuk menampilkan SweetAlert
    header("Location: login.php");
    exit;
}

// Tampilkan halaman registrasi
include '../views/register_form.php';
?>