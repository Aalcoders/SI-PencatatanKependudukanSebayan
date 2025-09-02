<?php
session_start();
require_once '../controller/db.php';
require_once '../models/User.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? '');

    if ($username && $password && $role) {
        $db = new Database();
        $userModel = new User($db);

        // Cek duplikat username
        if ($userModel->getByUsername($username)) {
            $_SESSION['status'] = 'username_terpakai';
        } else {
            $berhasil = $userModel->register($username, $password, $role);
            $_SESSION['status'] = $berhasil ? 'tambah_sukses' : 'tambah_gagal';
        }
    } else {
        $_SESSION['status'] = 'tambah_kosong';
    }

    header('Location: ../controller/pengguna.php');
    exit;
}
